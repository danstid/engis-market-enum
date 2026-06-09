<?php

namespace App\Livewire\Admin\AuditLogs;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Audit Logs')]
class Index extends Component
{
    use WithPagination;

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search      = '';
    #[Url] public string $filterUser  = '';
    #[Url] public string $filterAction = '';
    #[Url] public string $filterModel = '';
    #[Url] public string $filterFrom  = '';
    #[Url] public string $filterTo    = '';
    #[Url] public string $sortBy      = 'created_at';
    #[Url] public string $sortDir     = 'desc';
    #[Url] public int    $perPage     = 25;

    // ── Detail modal ───────────────────────────────────────────────────────────
    public bool $showDetail    = false;
    public ?int $detailLogId   = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedFilterUser(): void    { $this->resetPage(); }
    public function updatedFilterAction(): void  { $this->resetPage(); }
    public function updatedFilterModel(): void   { $this->resetPage(); }
    public function updatedFilterFrom(): void    { $this->resetPage(); }
    public function updatedFilterTo(): void      { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function users(): Collection
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function actions(): Collection
    {
        return AuditLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');
    }

    #[Computed]
    public function modelTypes(): Collection
    {
        return AuditLog::select('model_type')
            ->distinct()
            ->orderBy('model_type')
            ->pluck('model_type')
            ->map(fn ($t) => class_basename($t));
    }

    #[Computed]
    public function detailLog(): ?AuditLog
    {
        return $this->detailLogId
            ? AuditLog::with('user')->find($this->detailLogId)
            : null;
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return AuditLog::with('user')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('action', 'like', "%{$this->search}%")
                  ->orWhere('model_type', 'like', "%{$this->search}%")
                  ->orWhere('model_id', $this->search)
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$this->search}%"));
            }))
            ->when($this->filterUser,   fn ($q) => $q->where('user_id', $this->filterUser))
            ->when($this->filterAction, fn ($q) => $q->where('action', $this->filterAction))
            ->when($this->filterModel,  fn ($q) => $q->where('model_type', 'like', "%{$this->filterModel}%"))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('created_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('created_at', '<=', $this->filterTo))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Actions ────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col
            ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
            : 'desc';
        $this->sortBy = $col;
        $this->resetPage();
    }

    public function openDetail(int $id): void
    {
        $this->detailLogId = $id;
        $this->showDetail  = true;
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $logs = $this->baseQuery()->paginate($this->perPage);

        return view('livewire.admin.auditlogs.index', compact('logs'));
    }
}
