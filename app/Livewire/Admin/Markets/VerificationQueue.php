<?php

namespace App\Livewire\Admin\Markets;

use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Stall;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Verification Queue')]
class VerificationQueue extends Component
{
    use WithPagination;

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search        = '';
    #[Url] public string $filterMarket  = '';
    #[Url] public string $filterLine    = '';
    #[Url] public string $sortBy        = 'enumerated_at';
    #[Url] public string $sortDir       = 'desc';
    #[Url] public int    $perPage       = 25;

    // ── Bulk selection ─────────────────────────────────────────────────────────
    public array  $selected   = [];
    public bool   $selectAll  = false;
    public string $bulkAction = '';

    // ── Detail slide-over ──────────────────────────────────────────────────────
    public bool $showDetail   = false;
    public ?int $detailStallId = null;

    // ── Reject modal ───────────────────────────────────────────────────────────
    public bool   $showRejectForm = false;
    public ?int   $rejectStallId  = null;
    public string $rejectReason   = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterMarket(): void { $this->filterLine = ''; $this->resetPage(); }
    public function updatedFilterLine(): void   { $this->resetPage(); }
    public function updatedPerPage(): void      { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets()
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function lines()
    {
        if (! $this->filterMarket) return collect();
        return MarketLine::where('market_id', $this->filterMarket)->orderBy('line_number')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function detailStall(): ?Stall
    {
        if (! $this->detailStallId) return null;
        return Stall::with(['market', 'line', 'enumerator'])->find($this->detailStallId);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total_pending'          => Stall::where('verification_status', 'pending')->count(),
            'approved_today'         => Stall::where('verification_status', 'approved')->whereDate('updated_at', today())->count(),
            'rejected_today'         => Stall::where('verification_status', 'rejected')->whereDate('updated_at', today())->count(),
            'markets_with_pending'   => Stall::where('verification_status', 'pending')->distinct('market_id')->count('market_id'),
        ];
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return Stall::with(['market', 'line', 'enumerator'])
            ->where('verification_status', 'pending')
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('stall_number', 'like', "%{$this->search}%")
                   ->orWhere('lessee_name', 'like', "%{$this->search}%")
                   ->orWhere('lessee_phone', 'like', "%{$this->search}%")
            ))
            ->when($this->filterMarket, fn ($q) => $q->where('market_id', $this->filterMarket))
            ->when($this->filterLine,   fn ($q) => $q->where('market_line_id', $this->filterLine))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Sort ───────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col
            ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
            : 'desc';
        $this->sortBy = $col;
        $this->resetPage();
    }

    // ── Select all ─────────────────────────────────────────────────────────────
    public function updatedSelectAll(bool $val): void
    {
        $this->selected = $val
            ? $this->baseQuery()->pluck('id')->map(fn ($id) => (string) $id)->toArray()
            : [];
    }

    // ── Detail ─────────────────────────────────────────────────────────────────
    public function openDetail(int $id): void
    {
        $this->detailStallId = $id;
        $this->showDetail    = true;
    }

    // ── Approve single ─────────────────────────────────────────────────────────
    public function approve(int $id): void
    {
        $stall = Stall::findOrFail($id);
        $old   = $stall->only(['verification_status']);
        $stall->update(['verification_status' => 'approved']);
        AuditLog::record('stall_approved', $stall, $old, ['verification_status' => 'approved']);
        $this->dispatch('notify', type: 'success', message: "Stall {$stall->stall_number} approved.");
    }

    // ── Reject single ──────────────────────────────────────────────────────────
    public function openReject(int $id): void
    {
        $this->rejectStallId  = $id;
        $this->rejectReason   = '';
        $this->showRejectForm = true;
    }

    public function submitReject(): void
    {
        $this->validate([
            'rejectReason' => 'required|string|min:10',
        ], [
            'rejectReason.required' => 'Please provide a reason for rejection.',
            'rejectReason.min'      => 'Reason must be at least 10 characters.',
        ]);

        $stall = Stall::findOrFail($this->rejectStallId);
        $old   = $stall->only(['verification_status']);
        $stall->update(['verification_status' => 'rejected']);
        AuditLog::record('stall_rejected', $stall, $old, [
            'verification_status' => 'rejected',
            'reason'              => $this->rejectReason,
        ]);

        $this->showRejectForm = false;
        $this->rejectStallId  = null;
        $this->rejectReason   = '';
        $this->dispatch('notify', type: 'success', message: "Stall {$stall->stall_number} rejected.");
    }

    // ── Bulk actions ───────────────────────────────────────────────────────────
    public function applyBulkAction(): void
    {
        if (empty($this->selected) || ! $this->bulkAction) return;

        match ($this->bulkAction) {
            'approve' => $this->bulkApprove(),
            default   => null,
        };

        $this->selected   = [];
        $this->selectAll  = false;
        $this->bulkAction = '';
    }

    private function bulkApprove(): void
    {
        $stalls = Stall::whereIn('id', $this->selected)->get();

        foreach ($stalls as $stall) {
            $old = $stall->only(['verification_status']);
            $stall->update(['verification_status' => 'approved']);
            AuditLog::record('stall_approved', $stall, $old, ['verification_status' => 'approved']);
        }

        $this->dispatch('notify', type: 'success', message: "{$stalls->count()} stalls approved.");
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $stalls = $this->baseQuery()->paginate($this->perPage);

        return view('livewire.admin.markets.verification-queue', compact('stalls'));
    }
}
