<?php

namespace App\Livewire\Admin\Markets;

use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Stall;
use App\Services\EnumerationProgressService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Market Detail')]
class Show extends Component
{
    use WithPagination;

    // ── Route model ────────────────────────────────────────────────────────────
    public Market $market;

    // ── Active tab ─────────────────────────────────────────────────────────────
    #[Url] public string $tab = 'overview';

    // ── Stalls tab filters ─────────────────────────────────────────────────────
    #[Url] public string $stallSearch      = '';
    #[Url] public string $stallFilterLine  = '';
    #[Url] public string $stallFilterStatus = '';
    #[Url] public string $stallSortBy      = 'stall_number';
    #[Url] public string $stallSortDir     = 'asc';
    #[Url] public int    $stallPerPage     = 25;

    // ── Lines tab modal state ──────────────────────────────────────────────────
    public bool  $showLineForm      = false;
    public ?int  $editingLineId     = null;
    public bool  $showLineDelete    = false;
    public ?int  $deleteLineId      = null;

    // ── Line form fields ───────────────────────────────────────────────────────
    public string $form_line_name        = '';
    public string $form_line_code        = '';
    public string $form_line_number      = '';
    public string $form_line_description = '';
    public string $form_line_capacity    = '';
    public string $form_line_status      = 'active';

    // ── Stall detail modal ─────────────────────────────────────────────────────
    public bool $showStallDetail  = false;
    public ?int $detailStallId    = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedStallSearch(): void       { $this->resetPage(); }
    public function updatedStallFilterLine(): void   { $this->resetPage(); }
    public function updatedStallFilterStatus(): void { $this->resetPage(); }
    public function updatedStallPerPage(): void      { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function lines()
    {
        return $this->market->lines()
            ->withCount(['stalls', 'stalls as pending_count' => fn ($q) => $q->where('verification_status', 'pending')])
            ->orderBy('line_number')
            ->get();
    }

    #[Computed]
    public function progress(): array
    {
        return app(EnumerationProgressService::class)->getMarketProgress($this->market);
    }

    #[Computed]
    public function auditLogs()
    {
        return AuditLog::forModel(Market::class, $this->market->id)
            ->with('user')
            ->latest()
            ->paginate(20, pageName: 'auditPage');
    }

    #[Computed]
    public function detailStall(): ?Stall
    {
        if (! $this->detailStallId) return null;
        return Stall::with(['line', 'enumerator'])->find($this->detailStallId);
    }

    // ── Base stalls query ──────────────────────────────────────────────────────
    private function stallsQuery(): Builder
    {
        return Stall::where('market_id', $this->market->id)
            ->with(['line'])
            ->when($this->stallSearch, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('stall_number', 'like', "%{$this->stallSearch}%")
                   ->orWhere('lessee_name', 'like', "%{$this->stallSearch}%")
                   ->orWhere('lessee_phone', 'like', "%{$this->stallSearch}%")
            ))
            ->when($this->stallFilterLine,   fn ($q) => $q->where('market_line_id', $this->stallFilterLine))
            ->when($this->stallFilterStatus, fn ($q) => $q->where('verification_status', $this->stallFilterStatus))
            ->orderBy($this->stallSortBy, $this->stallSortDir);
    }

    // ── Sort stalls ────────────────────────────────────────────────────────────
    public function sortStalls(string $col): void
    {
        $this->stallSortDir = $this->stallSortBy === $col
            ? ($this->stallSortDir === 'asc' ? 'desc' : 'asc')
            : 'asc';
        $this->stallSortBy = $col;
        $this->resetPage();
    }

    // ── Stall detail ───────────────────────────────────────────────────────────
    public function openStallDetail(int $id): void
    {
        $this->detailStallId = $id;
        $this->showStallDetail = true;
    }

    // ── Line create / edit ─────────────────────────────────────────────────────
    public function openLineCreate(): void
    {
        $this->resetLineForm();
        $this->showLineForm = true;
    }

    public function openLineEdit(int $id): void
    {
        $line = MarketLine::findOrFail($id);
        $this->editingLineId        = $id;
        $this->form_line_name        = $line->name;
        $this->form_line_code        = $line->code;
        $this->form_line_number      = (string) $line->line_number;
        $this->form_line_description = $line->description ?? '';
        $this->form_line_capacity    = (string) $line->stall_count_capacity;
        $this->form_line_status      = $line->status;
        $this->showLineForm          = true;
    }

    public function saveLine(): void
    {
        $this->validate([
            'form_line_name'     => 'required|string|max:100',
            'form_line_code'     => 'required|string|max:20',
            'form_line_number'   => 'required|integer|min:1',
            'form_line_capacity' => 'nullable|integer|min:0',
            'form_line_status'   => 'required|in:active,inactive',
        ]);

        $data = [
            'market_id'            => $this->market->id,
            'name'                 => $this->form_line_name,
            'code'                 => strtoupper($this->form_line_code),
            'line_number'          => $this->form_line_number,
            'description'          => $this->form_line_description ?: null,
            'stall_count_capacity' => $this->form_line_capacity ?: 0,
            'status'               => $this->form_line_status,
        ];

        if ($this->editingLineId) {
            $line = MarketLine::findOrFail($this->editingLineId);
            $old  = $line->toArray();
            $line->update($data);
            AuditLog::record('line_updated', $line, $old, $data);
            $msg = 'Line updated.';
        } else {
            $line = MarketLine::create($data);
            AuditLog::record('line_created', $line, [], $data);
            $msg = 'Line created.';
        }

        $this->showLineForm = false;
        $this->resetLineForm();
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    // ── Line delete ────────────────────────────────────────────────────────────
    public function confirmLineDelete(int $id): void
    {
        $this->deleteLineId   = $id;
        $this->showLineDelete = true;
    }

    public function deleteLine(): void
    {
        $line = MarketLine::findOrFail($this->deleteLineId);

        if ($line->stalls()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Cannot delete a line with enumerated stalls.');
            $this->showLineDelete = false;
            return;
        }

        AuditLog::record('line_deleted', $line, $line->toArray(), []);
        $line->delete();

        $this->showLineDelete = false;
        $this->deleteLineId   = null;
        $this->dispatch('notify', type: 'success', message: 'Line deleted.');
    }

    // ── Verify market ──────────────────────────────────────────────────────────
    public function verifyMarket(): void
    {
        $old = $this->market->only(['status', 'verified_by', 'verified_at']);
        $this->market->update([
            'status'      => 'active',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);
        AuditLog::record('market_verified', $this->market, $old, []);
        $this->dispatch('notify', type: 'success', message: "Market '{$this->market->name}' verified.");
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetLineForm(): void
    {
        $this->editingLineId        = null;
        $this->form_line_name        = '';
        $this->form_line_code        = '';
        $this->form_line_number      = '';
        $this->form_line_description = '';
        $this->form_line_capacity    = '';
        $this->form_line_status      = 'active';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $stalls = $this->tab === 'stalls' ? $this->stallsQuery()->paginate($this->stallPerPage) : null;

        return view('livewire.admin.markets.show', compact('stalls'));
    }
}
