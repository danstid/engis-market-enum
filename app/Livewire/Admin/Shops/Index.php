<?php

namespace App\Livewire\Admin\Shops;

use App\Exports\ShopsExport;
use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\ShopPhoto;
use App\Services\QrCodeService;
use App\Services\ShopNumberGenerator;
use App\Services\ShopPhotoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('layouts.admin')]
#[Title('Shop Registry')]
class Index extends Component
{
    use WithPagination, WithFileUploads;

    // ── View mode ──────────────────────────────────────────────────────────────
    #[Url] public string $view = 'table';

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search         = '';
    #[Url] public string $filterMarket   = '';
    #[Url] public string $filterLine     = '';
    #[Url] public string $filterCategory = '';
    #[Url] public string $filterStatus   = '';
    #[Url] public string $sortBy         = 'created_at';
    #[Url] public string $sortDir        = 'desc';
    #[Url] public int    $perPage        = 25;

    // ── Non-URL state ──────────────────────────────────────────────────────────
    public string $filterDateFrom = '';
    public string $filterDateTo   = '';
    public array  $selected       = [];
    public bool   $selectAll      = false;
    public string $bulkAction     = '';

    // ── Stats (loaded once in mount, refreshed after mutations) ───────────────
    public array $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'closed' => 0, 'enumerated' => 0];

    // ── Modal state ────────────────────────────────────────────────────────────
    public bool $showDetail        = false;
    public ?int $detailShopId      = null;
    public bool $showDeleteConfirm = false;
    public ?int $deleteShopId      = null;

    // ── Edit modal (admin edits only — no create, enumeration is mobile-only) ──
    public bool  $showForm  = false;
    public ?int  $editingId = null;

    // ── Form fields ────────────────────────────────────────────────────────────
    public string $form_market_id     = '';
    public string $form_line_id       = '';
    public string $form_category_id   = '';
    public string $form_owner_name    = '';
    public string $form_owner_phone   = '';
    public string $form_owner_email   = '';
    public string $form_owner_nin     = '';
    public string $form_business_name = '';
    public string $form_length        = '';
    public string $form_width         = '';
    public string $form_status        = 'active';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->refreshStats();
    }

    public function updatedSearch(): void         { $this->resetPage(); }
    public function updatedFilterMarket(): void   { $this->filterLine = ''; $this->resetPage(); }
    public function updatedFilterLine(): void     { $this->resetPage(); }
    public function updatedFilterCategory(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void   { $this->resetPage(); }
    public function updatedPerPage(): void        { $this->resetPage(); }

    public function updatedSelectAll(bool $val): void
    {
        $this->selected = $val
            ? $this->baseQuery()->pluck('id')->map(fn ($id) => (string) $id)->toArray()
            : [];
    }

    // ── Stats ──────────────────────────────────────────────────────────────────
    private function refreshStats(): void
    {
        $this->stats = [
            'total'      => Shop::count(),
            'active'     => Shop::where('status', 'active')->count(),
            'inactive'   => Shop::where('status', 'inactive')->count(),
            'closed'     => Shop::where('status', 'closed')->count(),
            'enumerated' => Shop::whereNotNull('enumeration_date')->count(),
        ];
    }

    // ── Private data helpers ───────────────────────────────────────────────────
    private function markets()
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    private function filterLines()
    {
        if (! $this->filterMarket) return collect();
        return MarketLine::where('market_id', $this->filterMarket)
            ->where('status', 'active')->orderBy('line_number')->get(['id', 'name', 'code']);
    }

    private function formLines()
    {
        if (! $this->form_market_id) return collect();
        return MarketLine::where('market_id', $this->form_market_id)
            ->where('status', 'active')->orderBy('line_number')->get(['id', 'name']);
    }

    private function categories()
    {
        return ShopCategory::where('status', 'active')->orderBy('name')->get(['id', 'name', 'code']);
    }

    private function detailShop(): ?Shop
    {
        if (! $this->detailShopId) return null;
        return Shop::with([
            'market:id,name,code',
            'line:id,name,code',
            'category:id,name,code',
            'photos',
            'enumerator.user',
            'activeInsurance',
            'bills' => fn ($q) => $q->latest()->limit(5),
            'payments' => fn ($q) => $q->latest()->limit(5),
        ])->find($this->detailShopId);
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return Shop::query()
            ->with(['market:id,name,code', 'line:id,name,code', 'category:id,name,code'])
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('shop_number', 'like', "%{$this->search}%")
                   ->orWhere('owner_name', 'like', "%{$this->search}%")
                   ->orWhere('owner_phone', 'like', "%{$this->search}%")
                   ->orWhere('business_name', 'like', "%{$this->search}%")
            ))
            ->when($this->filterMarket,   fn ($q) => $q->where('market_id', $this->filterMarket))
            ->when($this->filterLine,     fn ($q) => $q->where('market_line_id', $this->filterLine))
            ->when($this->filterCategory, fn ($q) => $q->where('shop_category_id', $this->filterCategory))
            ->when($this->filterStatus,   fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterDateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->filterDateFrom))
            ->when($this->filterDateTo,   fn ($q) => $q->whereDate('created_at', '<=', $this->filterDateTo))
            ->orderBy($this->sortBy, $this->sortDir);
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
        $this->detailShopId = $id;
        $this->showDetail   = true;
    }

    // ── Edit (admin corrections only — no create) ──────────────────────────────
    public function openEdit(int $id): void
    {
        $shop = Shop::findOrFail($id);
        $this->editingId          = $id;
        $this->form_market_id     = (string) $shop->market_id;
        $this->form_line_id       = (string) $shop->market_line_id;
        $this->form_category_id   = (string) $shop->shop_category_id;
        $this->form_owner_name    = $shop->owner_name;
        $this->form_owner_phone   = $shop->owner_phone;
        $this->form_owner_email   = $shop->owner_email ?? '';
        $this->form_owner_nin     = $shop->owner_nin ?? '';
        $this->form_business_name = $shop->business_name ?? '';
        $this->form_length        = (string) $shop->dimensions_length;
        $this->form_width         = (string) $shop->dimensions_width;
        $this->form_status        = $shop->status;
        $this->showForm           = true;
    }

    public function saveShop(): void
    {
        $this->validate([
            'form_market_id'     => 'required|exists:markets,id',
            'form_line_id'       => 'required|exists:market_lines,id',
            'form_category_id'   => 'required|exists:shop_categories,id',
            'form_owner_name'    => 'required|string|max:255',
            'form_owner_phone'   => 'required|string|max:20',
            'form_owner_email'   => 'nullable|email',
            'form_owner_nin'     => 'nullable|string|max:20',
            'form_business_name' => 'nullable|string|max:255',
            'form_length'        => 'required|numeric|min:0.1',
            'form_width'         => 'required|numeric|min:0.1',
            'form_status'        => 'required|in:active,inactive,closed',
        ]);

        $shop = Shop::findOrFail($this->editingId);
        $old  = $shop->only([
            'market_id', 'market_line_id', 'shop_category_id',
            'owner_name', 'owner_phone', 'owner_email', 'status',
        ]);

        $shop->update([
            'market_id'         => $this->form_market_id,
            'market_line_id'    => $this->form_line_id,
            'shop_category_id'  => $this->form_category_id,
            'owner_name'        => $this->form_owner_name,
            'owner_phone'       => $this->form_owner_phone,
            'owner_email'       => $this->form_owner_email ?: null,
            'owner_nin'         => $this->form_owner_nin ?: null,
            'business_name'     => $this->form_business_name ?: null,
            'dimensions_length' => $this->form_length,
            'dimensions_width'  => $this->form_width,
            'status'            => $this->form_status,
        ]);

        AuditLog::record('shop_updated', $shop, $old, $shop->fresh()->toArray());
        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', type: 'success', message: 'Shop updated.');
    }

    // ── Delete ─────────────────────────────────────────────────────────────────
    public function confirmDelete(int $id): void
    {
        $this->deleteShopId      = $id;
        $this->showDeleteConfirm = true;
    }

    public function deleteShop(): void
    {
        $shop = Shop::findOrFail($this->deleteShopId);

        if ($shop->payments()->exists()) {
            $this->showDeleteConfirm = false;
            $this->dispatch('notify', type: 'error', message: 'Cannot delete a shop with payment records.');
            return;
        }

        AuditLog::record('shop_deleted', $shop, $shop->only(['shop_number', 'owner_name']), []);
        $shop->delete();
        $this->showDeleteConfirm = false;
        $this->deleteShopId      = null;
        $this->refreshStats();
        $this->dispatch('notify', type: 'success', message: 'Shop deleted.');
    }

    // ── Photo management ───────────────────────────────────────────────────────
    public function deletePhoto(int $photoId): void
    {
        $photo = ShopPhoto::findOrFail($photoId);
        app(ShopPhotoService::class)->delete($photo);
        $this->dispatch('notify', type: 'success', message: 'Photo removed.');
    }

    // ── Bulk actions ───────────────────────────────────────────────────────────
    public function applyBulkAction(): void
    {
        if (empty($this->selected) || ! $this->bulkAction) return;

        match ($this->bulkAction) {
            'activate'   => Shop::whereIn('id', $this->selected)->update(['status' => 'active']),
            'deactivate' => Shop::whereIn('id', $this->selected)->update(['status' => 'inactive']),
            'export'     => $this->exportCsv(),
            default      => null,
        };

        if ($this->bulkAction !== 'export') {
            $this->selected   = [];
            $this->selectAll  = false;
            $this->bulkAction = '';
            $this->refreshStats();
            $this->dispatch('notify', type: 'success', message: 'Bulk action applied.');
        }
    }

    public function exportCsv(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = ! empty($this->selected)
            ? Shop::whereIn('id', $this->selected)
            : $this->baseQuery();

        return Excel::download(new ShopsExport($query), 'shops-' . now()->format('Y-m-d') . '.xlsx');
    }

    // ── Map data ───────────────────────────────────────────────────────────────
    public function getMapData(): array
    {
        // SQLite doesn't support ST_X/ST_Y — return empty on non-MySQL
        try {
            $shops = DB::select("
                SELECT s.id, s.shop_number, s.owner_name, s.status,
                       sc.name as category_name, m.code as market_code, ml.name as line_name,
                       ST_X(s.geometry) as lng, ST_Y(s.geometry) as lat
                FROM shops s
                LEFT JOIN shop_categories sc ON sc.id = s.shop_category_id
                LEFT JOIN markets m ON m.id = s.market_id
                LEFT JOIN market_lines ml ON ml.id = s.market_line_id
                WHERE s.deleted_at IS NULL AND s.geometry IS NOT NULL
                " . ($this->filterMarket   ? "AND s.market_id = {$this->filterMarket}" : '') . "
                " . ($this->filterStatus   ? "AND s.status = '{$this->filterStatus}'" : '') . "
                LIMIT 2000
            ");

            return array_map(fn ($s) => [
                'id'          => $s->id,
                'shop_number' => $s->shop_number,
                'owner_name'  => $s->owner_name,
                'status'      => $s->status,
                'category'    => $s->category_name,
                'market'      => $s->market_code,
                'lat'         => (float) $s->lat,
                'lng'         => (float) $s->lng,
            ], $shops);
        } catch (\Exception $e) {
            return [];
        }
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId          = null;
        $this->form_market_id     = '';
        $this->form_line_id       = '';
        $this->form_category_id   = '';
        $this->form_owner_name    = '';
        $this->form_owner_phone   = '';
        $this->form_owner_email   = '';
        $this->form_owner_nin     = '';
        $this->form_business_name = '';
        $this->form_length        = '';
        $this->form_width         = '';
        $this->form_status        = 'active';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.shops.index', [
            'shops'       => $this->baseQuery()->paginate($this->perPage),
            'markets'     => $this->markets(),
            'filterLines' => $this->filterLines(),
            'formLines'   => $this->formLines(),
            'categories'  => $this->categories(),
            'detailShop'  => $this->detailShop(),
            'mapData'     => $this->view === 'map' ? $this->getMapData() : [],
        ]);
    }
}
