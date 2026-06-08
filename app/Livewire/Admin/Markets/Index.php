<?php

namespace App\Livewire\Admin\Markets;

use App\Models\AuditLog;
use App\Models\Market;
use App\Services\GeofencingService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Markets')]
class Index extends Component
{
    use WithPagination;

    // ── View / filters ─────────────────────────────────────────────────────────
    #[Url] public string $view        = 'table';
    #[Url] public string $search      = '';
    #[Url] public string $filterLga   = '';
    #[Url] public string $filterZone  = '';
    #[Url] public string $filterStatus= '';
    #[Url] public string $sortBy      = 'name';
    #[Url] public string $sortDir     = 'asc';
    #[Url] public int    $perPage     = 25;

    // ── Modal state ────────────────────────────────────────────────────────────
    public bool  $showForm         = false;
    public ?int  $editingId        = null;
    public bool  $showDeleteConfirm= false;
    public ?int  $deleteId         = null;
    public bool  $showDetail       = false;
    public ?int  $detailId         = null;

    // ── Form fields ────────────────────────────────────────────────────────────
    public string $form_name                  = '';
    public string $form_code                  = '';
    public string $form_lga                   = '';
    public string $form_zone                  = '';
    public string $form_address               = '';
    public string $form_status                = 'pending_enumeration';
    public string $form_estimated_stall_count = '';
    public string $form_boundary_geojson      = '';
    public string $form_lat                   = '';
    public string $form_lng                   = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterLga(): void    { $this->resetPage(); }
    public function updatedFilterZone(): void   { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedPerPage(): void      { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function lgas(): array
    {
        return [
            'Enugu North', 'Enugu South', 'Enugu East',
            'Nsukka', 'Igbo-Eze North', 'Igbo-Eze South',
            'Udenu', 'Udi', 'Ezeagu', 'Awgu',
            'Aninri', 'Oji River', 'Nkanu East', 'Nkanu West',
        ];
    }

    #[Computed]
    public function detailMarket(): ?Market
    {
        if (! $this->detailId) return null;
        return Market::withCount(['lines', 'stalls', 'shops'])
            ->with(['lines' => fn ($q) => $q->withCount('stalls')->orderBy('line_number')])
            ->find($this->detailId);
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return Market::withCount(['lines', 'stalls', 'shops'])
            ->when($this->search,       fn ($q) => $q->where(fn ($q2) =>
                $q2->where('name', 'like', "%{$this->search}%")
                   ->orWhere('code', 'like', "%{$this->search}%")
                   ->orWhere('lga',  'like', "%{$this->search}%")
            ))
            ->when($this->filterLga,    fn ($q) => $q->where('lga', $this->filterLga))
            ->when($this->filterZone,   fn ($q) => $q->where('zone', $this->filterZone))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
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
        $market = Market::findOrFail($id);
        $this->editingId                  = $id;
        $this->form_name                  = $market->name;
        $this->form_code                  = $market->code;
        $this->form_lga                   = $market->lga;
        $this->form_zone                  = $market->zone ?? '';
        $this->form_address               = $market->address;
        $this->form_status                = $market->status;
        $this->form_estimated_stall_count = (string) $market->estimated_stall_count;
        $this->form_boundary_geojson      = $market->boundary_geojson ?? '';
        $this->showForm                   = true;
    }

    public function saveMarket(): void
    {
        $rules = [
            'form_name'    => 'required|string|max:100',
            'form_code'    => 'required|string|max:20|unique:markets,code' . ($this->editingId ? ",{$this->editingId}" : ''),
            'form_lga'     => 'required|string',
            'form_zone'    => 'nullable|string|max:60',
            'form_address' => 'required|string|max:255',
            'form_status'  => 'required|in:pending_enumeration,active,inactive',
            'form_estimated_stall_count' => 'nullable|integer|min:0',
            'form_boundary_geojson' => [
                'nullable', 'string',
                function ($attr, $val, $fail) {
                    if ($val && ! app(GeofencingService::class)->validateBoundary($val)) {
                        $fail('Boundary must be a valid GeoJSON polygon with at least 4 points.');
                    }
                },
            ],
            'form_lat' => 'nullable|numeric|between:-90,90',
            'form_lng' => 'nullable|numeric|between:-180,180',
        ];

        $this->validate($rules);

        $data = [
            'name'                  => $this->form_name,
            'code'                  => strtoupper($this->form_code),
            'lga'                   => $this->form_lga,
            'zone'                  => $this->form_zone ?: null,
            'address'               => $this->form_address,
            'status'                => $this->form_status,
            'estimated_stall_count' => $this->form_estimated_stall_count ?: 0,
            'boundary_geojson'      => $this->form_boundary_geojson ?: null,
        ];

        if ($this->editingId) {
            $market = Market::findOrFail($this->editingId);
            $old    = $market->only(['name', 'code', 'lga', 'zone', 'address', 'status', 'estimated_stall_count', 'boundary_geojson']);
            $market->update($data);
            if ($this->form_lat && $this->form_lng) {
                \Illuminate\Support\Facades\DB::statement(
                    "UPDATE markets SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?",
                    [$this->form_lng, $this->form_lat, $market->id]
                );
            }
            AuditLog::record('market_updated', $market, $old, $data);
            $msg = 'Market updated.';
        } else {
            $market = Market::create(array_merge($data, ['created_by' => auth()->id()]));
            if ($this->form_lat && $this->form_lng) {
                \Illuminate\Support\Facades\DB::statement(
                    "UPDATE markets SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?",
                    [$this->form_lng, $this->form_lat, $market->id]
                );
            }
            AuditLog::record('market_created', $market, [], $data);
            $msg = 'Market created.';
        }

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    // ── Verify ─────────────────────────────────────────────────────────────────
    public function verifyMarket(int $id): void
    {
        $market = Market::findOrFail($id);
        $old    = $market->only(['status', 'verified_by', 'verified_at']);
        $market->update(['status' => 'active', 'verified_by' => auth()->id(), 'verified_at' => now()]);
        AuditLog::record('market_verified', $market, $old, []);
        $this->dispatch('notify', type: 'success', message: "Market '{$market->name}' verified.");
    }

    // ── Delete ─────────────────────────────────────────────────────────────────
    public function confirmDelete(int $id): void
    {
        $this->deleteId          = $id;
        $this->showDeleteConfirm = true;
    }

    public function deleteMarket(): void
    {
        $market = Market::findOrFail($this->deleteId);

        if ($market->stalls()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Cannot delete a market with enumerated stalls.');
            $this->showDeleteConfirm = false;
            return;
        }

        AuditLog::record('market_deleted', $market, $market->only(['name', 'code', 'lga', 'zone', 'address', 'status']), []);
        $market->delete();

        $this->showDeleteConfirm = false;
        $this->deleteId          = null;
        $this->dispatch('notify', type: 'success', message: 'Market deleted.');
    }

    // ── Map data ───────────────────────────────────────────────────────────────
    public function getMapData(): array
    {
        return \Illuminate\Support\Facades\DB::select("
            SELECT m.id, m.name, m.code, m.lga, m.status,
                   m.estimated_stall_count, m.enumerated_stall_count,
                   m.boundary_geojson,
                   ST_X(m.geometry) as lng,
                   ST_Y(m.geometry) as lat,
                   COUNT(DISTINCT ml.id) as lines_count,
                   COUNT(DISTINCT s.id)  as stalls_count
            FROM markets m
            LEFT JOIN market_lines ml ON ml.market_id = m.id AND ml.deleted_at IS NULL
            LEFT JOIN stalls s ON s.market_id = m.id AND s.deleted_at IS NULL
            WHERE m.deleted_at IS NULL
            GROUP BY m.id
        ");
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId                  = null;
        $this->form_name                  = '';
        $this->form_code                  = '';
        $this->form_lga                   = '';
        $this->form_zone                  = '';
        $this->form_address               = '';
        $this->form_status                = 'pending_enumeration';
        $this->form_estimated_stall_count = '';
        $this->form_boundary_geojson      = '';
        $this->form_lat                   = '';
        $this->form_lng                   = '';
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $markets = $this->baseQuery()->paginate($this->perPage);
        $mapData = $this->view === 'map' ? $this->getMapData() : [];
        $stats   = [
            'total'               => Market::count(),
            'active'              => Market::where('status', 'active')->count(),
            'pending_enumeration' => Market::where('status', 'pending_enumeration')->count(),
            'inactive'            => Market::where('status', 'inactive')->count(),
        ];

        return view('livewire.admin.markets.index', compact('markets', 'mapData', 'stats'));
    }
}
