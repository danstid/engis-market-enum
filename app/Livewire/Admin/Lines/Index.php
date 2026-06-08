<?php

namespace App\Livewire\Admin\Lines;

use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Lines / Sections')]
class Index extends Component
{
    use WithPagination;

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterMarket = '';
    #[Url] public string $filterStatus = '';
    #[Url] public string $sortBy       = 'market_id';
    #[Url] public string $sortDir      = 'asc';
    #[Url] public int    $perPage      = 25;

    // ── Stats (loaded once in mount, refreshed after mutations) ───────────────
    public array $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'byMarket' => []];

    // ── Modal state ────────────────────────────────────────────────────────────
    public bool $showForm          = false;
    public ?int $editingId         = null;
    public bool $showDeleteConfirm = false;
    public ?int $deleteId          = null;
    public bool $showDetail        = false;
    public ?int $detailId          = null;

    // ── Form fields ────────────────────────────────────────────────────────────
    public string $form_name        = '';
    public string $form_code        = '';
    public string $form_market_id   = '';
    public int    $form_line_number = 0;
    public string $form_description = '';
    public int    $form_capacity    = 0;
    public string $form_status      = 'active';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->refreshStats();
    }

    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterMarket(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedPerPage(): void      { $this->resetPage(); }

    // ── Stats ──────────────────────────────────────────────────────────────────
    private function refreshStats(): void
    {
        $this->stats = [
            'total'    => MarketLine::count(),
            'active'   => MarketLine::where('status', 'active')->count(),
            'inactive' => MarketLine::where('status', '!=', 'active')->count(),
            'byMarket' => Market::withCount('lines')->orderBy('name')
                              ->get(['id', 'name', 'code', 'lines_count'])
                              ->toArray(),
        ];
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return MarketLine::query()
            ->with('market')
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('name', 'like', "%{$this->search}%")
                   ->orWhere('code', 'like', "%{$this->search}%")
                   ->orWhere('description', 'like', "%{$this->search}%")
            ))
            ->when($this->filterMarket, fn ($q) => $q->where('market_id', $this->filterMarket))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Private data helpers ───────────────────────────────────────────────────
    private function markets()
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    private function detailLine(): ?MarketLine
    {
        if (! $this->detailId) return null;
        return MarketLine::with('market')->find($this->detailId);
    }

    // ── Sort ───────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col
            ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
            : 'asc';
        $this->sortBy = $col;
        $this->resetPage();
    }

    // ── Detail ─────────────────────────────────────────────────────────────────
    public function openDetail(int $id): void
    {
        $this->detailId   = $id;
        $this->showDetail = true;
    }

    // ── Create / Edit ──────────────────────────────────────────────────────────
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $line = MarketLine::findOrFail($id);
        $this->editingId        = $id;
        $this->form_name        = $line->name;
        $this->form_code        = $line->code ?? '';
        $this->form_market_id   = (string) $line->market_id;
        $this->form_line_number = $line->line_number ?? 0;
        $this->form_description = $line->description ?? '';
        $this->form_capacity    = $line->stall_count_capacity ?? 0;
        $this->form_status      = $line->status;
        $this->showForm         = true;
    }

    public function saveLine(): void
    {
        $this->validate([
            'form_name'        => 'required|string|max:100',
            'form_code'        => 'required|string|max:20',
            'form_market_id'   => 'required|exists:markets,id',
            'form_line_number' => 'integer|min:0',
            'form_description' => 'nullable|string|max:255',
            'form_capacity'    => 'integer|min:0',
            'form_status'      => 'required|in:active,inactive,closed',
        ]);

        $data = [
            'name'                 => $this->form_name,
            'code'                 => strtoupper($this->form_code),
            'market_id'            => $this->form_market_id,
            'line_number'          => $this->form_line_number,
            'description'          => $this->form_description ?: null,
            'stall_count_capacity' => $this->form_capacity,
            'status'               => $this->form_status,
        ];

        if ($this->editingId) {
            $line = MarketLine::findOrFail($this->editingId);
            $old  = $line->only(['name', 'code', 'market_id', 'status']);
            $line->update($data);
            AuditLog::record('line_updated', $line, $old, $data);
            $msg = 'Line updated.';
        } else {
            $line = MarketLine::create($data);
            AuditLog::record('line_created', $line, [], $data);
            $msg = 'Line created.';
        }

        $this->showForm = false;
        $this->resetForm();
        $this->refreshStats();
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    // ── Delete ─────────────────────────────────────────────────────────────────
    public function confirmDelete(int $id): void
    {
        $this->deleteId          = $id;
        $this->showDeleteConfirm = true;
    }

    public function deleteLine(): void
    {
        $line = MarketLine::findOrFail($this->deleteId);
        AuditLog::record('line_deleted', $line, $line->only(['name', 'code', 'market_id']), []);
        $line->delete();
        $this->showDeleteConfirm = false;
        $this->deleteId          = null;
        $this->refreshStats();
        $this->dispatch('notify', type: 'success', message: 'Line deleted.');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId        = null;
        $this->form_name        = '';
        $this->form_code        = '';
        $this->form_market_id   = '';
        $this->form_line_number = 0;
        $this->form_description = '';
        $this->form_capacity    = 0;
        $this->form_status      = 'active';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.lines.index', [
            'lines'      => $this->baseQuery()->paginate($this->perPage),
            'markets'    => $this->markets(),
            'detailLine' => $this->detailLine(),
        ]);
    }
}
