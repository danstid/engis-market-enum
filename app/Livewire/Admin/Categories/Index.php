<?php

namespace App\Livewire\Admin\Categories;

use App\Models\AuditLog;
use App\Models\ShopCategory;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Shop Categories')]
class Index extends Component
{
    use WithPagination;

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterStatus = '';
    #[Url] public string $sortBy       = 'name';
    #[Url] public string $sortDir      = 'asc';
    #[Url] public int    $perPage      = 25;

    // ── Stats (loaded once, refreshed after mutations) ─────────────────────────
    public array $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'totalShops' => 0];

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
    public string $form_description = '';
    public string $form_base_rent   = '';
    public string $form_base_ins    = '';
    public string $form_status      = 'active';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->refreshStats();
    }

    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedPerPage(): void      { $this->resetPage(); }

    // ── Stats ──────────────────────────────────────────────────────────────────
    private function refreshStats(): void
    {
        $this->stats = [
            'total'      => ShopCategory::count(),
            'active'     => ShopCategory::where('status', 'active')->count(),
            'inactive'   => ShopCategory::where('status', '!=', 'active')->count(),
            'totalShops' => \App\Models\Shop::count(),
        ];
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return ShopCategory::query()
            ->withCount('shops')
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('name', 'like', "%{$this->search}%")
                   ->orWhere('code', 'like', "%{$this->search}%")
                   ->orWhere('description', 'like', "%{$this->search}%")
            ))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Detail ─────────────────────────────────────────────────────────────────
    private function detailCategory(): ?ShopCategory
    {
        if (! $this->detailId) return null;
        return ShopCategory::withCount('shops')->find($this->detailId);
    }

    public function openDetail(int $id): void
    {
        $this->detailId   = $id;
        $this->showDetail = true;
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

    // ── Create / Edit ──────────────────────────────────────────────────────────
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $cat = ShopCategory::findOrFail($id);
        $this->editingId        = $id;
        $this->form_name        = $cat->name;
        $this->form_code        = $cat->code;
        $this->form_description = $cat->description ?? '';
        $this->form_base_rent   = (string) $cat->base_rent_amount;
        $this->form_base_ins    = (string) $cat->base_insurance_amount;
        $this->form_status      = $cat->status;
        $this->showForm         = true;
    }

    public function saveCategory(): void
    {
        $this->validate([
            'form_name'      => 'required|string|max:100',
            'form_code'      => 'required|string|max:20',
            'form_base_rent' => 'required|numeric|min:0',
            'form_base_ins'  => 'required|numeric|min:0',
            'form_status'    => 'required|in:active,inactive',
        ], [
            'form_base_rent.required' => 'Base rent amount is required.',
            'form_base_ins.required'  => 'Base insurance amount is required.',
        ]);

        $data = [
            'name'                  => $this->form_name,
            'code'                  => strtoupper($this->form_code),
            'description'           => $this->form_description ?: null,
            'base_rent_amount'      => $this->form_base_rent,
            'base_insurance_amount' => $this->form_base_ins,
            'status'                => $this->form_status,
        ];

        if ($this->editingId) {
            $cat = ShopCategory::findOrFail($this->editingId);
            $old = $cat->only(['name', 'code', 'base_rent_amount', 'base_insurance_amount', 'status']);
            $cat->update($data);
            AuditLog::record('category_updated', $cat, $old, $data);
            $msg = 'Category updated.';
        } else {
            $cat = ShopCategory::create($data);
            AuditLog::record('category_created', $cat, [], $data);
            $msg = 'Category created.';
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

    public function deleteCategory(): void
    {
        $cat = ShopCategory::findOrFail($this->deleteId);

        if ($cat->shops()->exists()) {
            $this->showDeleteConfirm = false;
            $this->dispatch('notify', type: 'error', message: 'Cannot delete — category has assigned shops.');
            return;
        }

        AuditLog::record('category_deleted', $cat, $cat->only(['name', 'code']), []);
        $cat->delete();
        $this->showDeleteConfirm = false;
        $this->deleteId          = null;
        $this->refreshStats();
        $this->dispatch('notify', type: 'success', message: 'Category deleted.');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId        = null;
        $this->form_name        = '';
        $this->form_code        = '';
        $this->form_description = '';
        $this->form_base_rent   = '';
        $this->form_base_ins    = '';
        $this->form_status      = 'active';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.categories.index', [
            'categories'     => $this->baseQuery()->paginate($this->perPage),
            'detailCategory' => $this->detailCategory(),
        ]);
    }
}
