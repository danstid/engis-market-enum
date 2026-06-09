<?php

namespace App\Livewire\Admin\Enumerators;

use App\Models\Enumerator;
use App\Models\EnumeratorAssignment;
use App\Models\Market;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Enumerators')]
class Index extends Component
{
    use WithPagination;

    // ── Tabs ───────────────────────────────────────────────────────────────────
    #[Url] public string $tab = 'assignments';

    // ── Date filter ────────────────────────────────────────────────────────────
    #[Url] public string $viewDate = '';

    // ── Enumerators tab filters ────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterStatus = '';
    #[Url] public string $sortBy       = 'created_at';
    #[Url] public string $sortDir      = 'desc';
    #[Url] public int    $perPage      = 20;

    // ── Delete confirm ─────────────────────────────────────────────────────────
    public ?int    $deleteId        = null;
    public ?string $deleteClusterId = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->viewDate = today()->toDateString();
    }

    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets(): Collection
    {
        return Market::active()->orderBy('name')->get(['id', 'name', 'code', 'lga']);
    }

    #[Computed]
    public function viewDateLabel(): string
    {
        return Carbon::parse($this->viewDate)->isToday()
            ? 'Today — ' . Carbon::parse($this->viewDate)->format('d M Y')
            : Carbon::parse($this->viewDate)->format('l, d M Y');
    }

    private function getAssignmentsByCluster(): Collection
    {
        return EnumeratorAssignment::with([
                'enumerator.user:id,name',
                'market:id,name,code',
                'line:id,name,code',
            ])
            ->forDate($this->viewDate)
            ->get()
            ->groupBy(fn ($a) => $a->cluster_id ?? 'ungrouped_' . $a->id);
    }

    // ── Date navigation ────────────────────────────────────────────────────────
    public function prevDay(): void { $this->viewDate = Carbon::parse($this->viewDate)->subDay()->toDateString(); }
    public function nextDay(): void { $this->viewDate = Carbon::parse($this->viewDate)->addDay()->toDateString(); }
    public function goToday(): void { $this->viewDate = today()->toDateString(); }

    // ── Delete ─────────────────────────────────────────────────────────────────
    public function confirmDelete(int $id): void { $this->deleteId = $id; }
    public function cancelDelete(): void         { $this->deleteId = null; }

    public function deleteAssignment(): void
    {
        EnumeratorAssignment::findOrFail($this->deleteId)->delete();
        $this->deleteId = null;
        $this->dispatch('notify', type: 'success', message: 'Assignment removed.');
    }

    public function confirmDeleteCluster(string $clusterId): void
    {
        $this->deleteClusterId = $clusterId;
    }

    public function clearCluster(): void
    {
        if (! $this->deleteClusterId) return;

        if (str_starts_with($this->deleteClusterId, 'ungrouped_')) {
            $id = (int) str_replace('ungrouped_', '', $this->deleteClusterId);
            EnumeratorAssignment::where('id', $id)->delete();
        } else {
            EnumeratorAssignment::where('cluster_id', $this->deleteClusterId)->delete();
        }

        $this->deleteClusterId = null;
        $this->dispatch('notify', type: 'success', message: 'Cluster removed.');
    }

    // ── Enumerators tab ────────────────────────────────────────────────────────
    private function enumeratorsQuery(): Builder
    {
        return Enumerator::with('user:id,name,email')
            ->withCount('shops')
            ->when($this->search, fn ($q) =>
                $q->whereHas('user', fn ($u) =>
                    $u->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                )->orWhere('phone', 'like', "%{$this->search}%")
                 ->orWhere('staff_id', 'like', "%{$this->search}%")
            )
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col ? ($this->sortDir === 'asc' ? 'desc' : 'asc') : 'asc';
        $this->sortBy  = $col;
        $this->resetPage();
    }

    public function toggleStatus(int $id): void
    {
        $e = Enumerator::findOrFail($id);
        $e->update(['status' => $e->status === 'active' ? 'inactive' : 'active']);
        $this->dispatch('notify', type: 'success', message: 'Status updated.');
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.enumerators.index', [
            'enumerators'             => $this->tab === 'enumerators'
                ? $this->enumeratorsQuery()->paginate($this->perPage)
                : null,
            'viewDateLabel'           => $this->viewDateLabel,
            'markets'                 => $this->markets,
            'assignmentsByCluster'    => $this->tab === 'assignments' ? $this->getAssignmentsByCluster() : collect(),
            'assignmentCount'         => $this->tab === 'assignments' ? EnumeratorAssignment::forDate($this->viewDate)->count() : 0,
            'enumeratorCount'         => $this->tab === 'assignments' ? EnumeratorAssignment::forDate($this->viewDate)->distinct('enumerator_id')->count('enumerator_id') : 0,
        ]);
    }
}
