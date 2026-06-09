<?php

namespace App\Livewire\Admin\Insurance;

use App\Models\AuditLog;
use App\Models\InsuranceRecord;
use App\Models\Market;
use App\Services\InsuranceService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Insurance')]
class Index extends Component
{
    use WithPagination;

    // ── Filters ────────────────────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterStatus = '';
    #[Url] public string $filterMarket = '';
    #[Url] public string $filterYear   = '';
    #[Url] public string $sortBy       = 'created_at';
    #[Url] public string $sortDir      = 'desc';
    #[Url] public int    $perPage      = 25;

    // ── Detail slide-over ──────────────────────────────────────────────────────
    public bool $showDetail = false;
    public ?int $detailId   = null;

    // ── Edit modal ─────────────────────────────────────────────────────────────
    public bool   $showEditForm     = false;
    public ?int   $editingId        = null;
    public string $form_provider    = '';
    public string $form_policy_no   = '';
    public string $form_start_date  = '';
    public string $form_expiry_date = '';
    public string $form_status      = 'active';

    // ── Cancel confirm ─────────────────────────────────────────────────────────
    public ?int $cancelId = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedFilterMarket(): void { $this->resetPage(); }
    public function updatedFilterYear(): void   { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets(): Collection
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function years(): array
    {
        return range(date('Y'), 2020);
    }

    #[Computed]
    public function detailRecord(): ?InsuranceRecord
    {
        if (! $this->detailId) return null;
        return InsuranceRecord::with(['shop.market', 'shop.line', 'bill', 'payment'])->find($this->detailId);
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return InsuranceRecord::with(['shop.market', 'shop.line', 'bill'])
            ->when($this->search, fn ($q) => $q->whereHas('shop', fn ($s) =>
                $s->where('shop_number', 'like', "%{$this->search}%")
                  ->orWhere('owner_name',  'like', "%{$this->search}%")
                  ->orWhere('owner_phone', 'like', "%{$this->search}%")
            )->orWhere('policy_number', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterYear,   fn ($q) => $q->where('year', $this->filterYear))
            ->when($this->filterMarket, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Sort ───────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col ? ($this->sortDir === 'asc' ? 'desc' : 'asc') : 'desc';
        $this->sortBy  = $col;
        $this->resetPage();
    }

    // ── Detail ─────────────────────────────────────────────────────────────────
    public function openDetail(int $id): void
    {
        $this->detailId   = $id;
        $this->showDetail = true;
    }

    // ── Edit ───────────────────────────────────────────────────────────────────
    public function openEdit(int $id): void
    {
        $r = InsuranceRecord::findOrFail($id);
        $this->editingId        = $id;
        $this->form_provider    = $r->provider_name ?? '';
        $this->form_policy_no   = $r->policy_number ?? '';
        $this->form_start_date  = $r->start_date->toDateString();
        $this->form_expiry_date = $r->expiry_date->toDateString();
        $this->form_status      = $r->status;
        $this->showEditForm     = true;
    }

    public function saveRecord(): void
    {
        $this->validate([
            'form_provider'    => 'nullable|string|max:100',
            'form_policy_no'   => 'nullable|string|max:80|unique:insurance_records,policy_number,' . $this->editingId,
            'form_start_date'  => 'required|date',
            'form_expiry_date' => 'required|date|after:form_start_date',
            'form_status'      => 'required|in:active,expired,pending,cancelled',
        ], [
            'form_expiry_date.after' => 'Expiry date must be after the start date.',
        ]);

        $record = InsuranceRecord::findOrFail($this->editingId);
        $old    = $record->only(['provider_name', 'policy_number', 'start_date', 'expiry_date', 'status']);

        $record->update([
            'provider_name' => $this->form_provider ?: null,
            'policy_number' => $this->form_policy_no ?: null,
            'start_date'    => $this->form_start_date,
            'expiry_date'   => $this->form_expiry_date,
            'status'        => $this->form_status,
        ]);

        AuditLog::record('insurance_updated', $record, $old, $record->fresh()->toArray());

        $this->showEditForm = false;
        $this->resetForm();
        $this->dispatch('notify', type: 'success', message: 'Insurance record updated.');
    }

    // ── Cancel ─────────────────────────────────────────────────────────────────
    public function confirmCancel(int $id): void
    {
        $this->cancelId = $id;
    }

    public function cancelRecord(): void
    {
        $record = InsuranceRecord::findOrFail($this->cancelId);
        $old    = $record->only(['status']);

        app(InsuranceService::class)->cancel($record);

        AuditLog::record('insurance_cancelled', $record, $old, ['status' => 'cancelled']);

        $this->cancelId = null;
        $this->dispatch('notify', type: 'success', message: 'Insurance record cancelled.');
    }

    // ── Bulk expire ────────────────────────────────────────────────────────────
    public function expireOverdue(): void
    {
        $count = app(InsuranceService::class)->expireOldRecords();
        $this->dispatch('notify', type: 'success', message: "{$count} expired records updated.");
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId        = null;
        $this->form_provider    = '';
        $this->form_policy_no   = '';
        $this->form_start_date  = '';
        $this->form_expiry_date = '';
        $this->form_status      = 'active';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $records = $this->baseQuery()->paginate($this->perPage);

        $stats = [
            'total'          => InsuranceRecord::count(),
            'active'         => InsuranceRecord::where('status', 'active')->count(),
            'expired'        => InsuranceRecord::where('status', 'expired')->count(),
            'pending'        => InsuranceRecord::where('status', 'pending')->count(),
            'cancelled'      => InsuranceRecord::where('status', 'cancelled')->count(),
            'expiring_soon'  => InsuranceRecord::expiringSoon(30)->count(),
            'total_value'    => InsuranceRecord::where('status', 'active')->sum('amount'),
        ];

        return view('livewire.admin.insurance.index', compact('records', 'stats'));
    }
}
