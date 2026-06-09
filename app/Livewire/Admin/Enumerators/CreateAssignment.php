<?php

namespace App\Livewire\Admin\Enumerators;

use App\Models\Enumerator;
use App\Models\EnumeratorAssignment;
use App\Models\Market;
use App\Models\MarketLine;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('New Assignment')]
class CreateAssignment extends Component
{
    // ── Date ───────────────────────────────────────────────────────────────────
    public string $form_date  = '';
    public string $form_notes = '';

    // ── Current selection (what's being built before adding to a cluster) ──────
    public array $sel_enumerators   = [];
    public array $sel_markets       = [];
    public array $sel_lines         = [];
    public array $availableLines    = [];

    // ── Clusters: each = { enumerators: [...ids], markets: [...ids], lines: [...ids] }
    public array $clusters = [];

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->form_date = today()->toDateString();
    }

    public function updatedSelMarkets(): void
    {
        $this->loadLines();
        $valid = collect($this->availableLines)->pluck('id')->toArray();
        $this->sel_lines = array_values(
            array_filter($this->sel_lines, fn ($id) => in_array($id, $valid))
        );
    }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function allEnumerators(): Collection
    {
        return Enumerator::active()->with('user:id,name')->orderBy('id')->get();
    }

    #[Computed]
    public function allMarkets(): Collection
    {
        return Market::active()->orderBy('name')->get(['id', 'name', 'code', 'lga']);
    }

    // ── Load lines for selected markets ────────────────────────────────────────
    private function loadLines(): void
    {
        if (empty($this->sel_markets)) {
            $this->availableLines = [];
            return;
        }

        $this->availableLines = MarketLine::whereIn('market_id', $this->sel_markets)
            ->active()
            ->orderBy('market_id')
            ->orderBy('line_number')
            ->get(['id', 'market_id', 'name', 'code'])
            ->map(fn ($l) => [
                'id'        => $l->id,
                'market_id' => $l->market_id,
                'label'     => $l->code . ' — ' . $l->name,
            ])
            ->toArray();
    }

    // ── Selection toggles ──────────────────────────────────────────────────────
    public function toggleEnumerator(int $id): void
    {
        $this->sel_enumerators = in_array($id, $this->sel_enumerators)
            ? array_values(array_filter($this->sel_enumerators, fn ($v) => $v !== $id))
            : [...$this->sel_enumerators, $id];
    }

    public function selectAllEnumerators(): void
    {
        $this->sel_enumerators = $this->allEnumerators->pluck('id')->map(fn ($id) => (int) $id)->toArray();
    }

    public function clearEnumerators(): void { $this->sel_enumerators = []; }

    public function toggleMarket(int $id): void
    {
        $this->sel_markets = in_array($id, $this->sel_markets)
            ? array_values(array_filter($this->sel_markets, fn ($v) => $v !== $id))
            : [...$this->sel_markets, $id];

        $this->updatedSelMarkets();
    }

    public function selectAllMarkets(): void
    {
        $this->sel_markets = $this->allMarkets->pluck('id')->map(fn ($id) => (int) $id)->toArray();
        $this->updatedSelMarkets();
    }

    public function clearMarkets(): void
    {
        $this->sel_markets    = [];
        $this->sel_lines      = [];
        $this->availableLines = [];
    }

    public function toggleLine(int $id): void
    {
        $this->sel_lines = in_array($id, $this->sel_lines)
            ? array_values(array_filter($this->sel_lines, fn ($v) => $v !== $id))
            : [...$this->sel_lines, $id];
    }

    public function selectAllLines(int $marketId): void
    {
        $ids = collect($this->availableLines)->where('market_id', $marketId)->pluck('id')->toArray();
        $this->sel_lines = array_values(array_unique(array_merge($this->sel_lines, $ids)));
    }

    public function clearLinesByMarket(int $marketId): void
    {
        $ids = collect($this->availableLines)->where('market_id', $marketId)->pluck('id')->toArray();
        $this->sel_lines = array_values(array_filter($this->sel_lines, fn ($v) => !in_array($v, $ids)));
    }

    // ── Add current selection as a cluster ─────────────────────────────────────
    public function addCluster(): void
    {
        if (empty($this->sel_enumerators)) {
            $this->addError('sel_enumerators', 'Select at least one enumerator.');
            return;
        }
        if (empty($this->sel_markets)) {
            $this->addError('sel_markets', 'Select at least one market.');
            return;
        }

        $this->clusters[] = [
            'enumerators' => $this->sel_enumerators,
            'markets'     => $this->sel_markets,
            'lines'       => $this->sel_lines,
        ];

        // Reset selection for next cluster
        $this->sel_enumerators = [];
        $this->sel_markets     = [];
        $this->sel_lines       = [];
        $this->availableLines  = [];
        $this->resetValidation();
    }

    // ── Remove enumerator from a cluster ───────────────────────────────────────
    public function removeEnumeratorFromCluster(int $clusterIdx, int $enumeratorId): void
    {
        $this->clusters[$clusterIdx]['enumerators'] = array_values(
            array_filter($this->clusters[$clusterIdx]['enumerators'], fn ($v) => $v !== $enumeratorId)
        );

        // Drop empty cluster
        if (empty($this->clusters[$clusterIdx]['enumerators'])) {
            $this->removeCluster($clusterIdx);
        }
    }

    // ── Remove line from a cluster ─────────────────────────────────────────────
    public function removeLineFromCluster(int $clusterIdx, int $lineId): void
    {
        $this->clusters[$clusterIdx]['lines'] = array_values(
            array_filter($this->clusters[$clusterIdx]['lines'], fn ($v) => $v !== $lineId)
        );
    }

    // ── Remove market from a cluster ───────────────────────────────────────────
    public function removeMarketFromCluster(int $clusterIdx, int $marketId): void
    {
        $this->clusters[$clusterIdx]['markets'] = array_values(
            array_filter($this->clusters[$clusterIdx]['markets'], fn ($v) => $v !== $marketId)
        );

        // Also drop lines that belonged to this market
        $lineIds = collect($this->allLinesForClusters())
            ->where('market_id', $marketId)
            ->pluck('id')
            ->toArray();

        $this->clusters[$clusterIdx]['lines'] = array_values(
            array_filter($this->clusters[$clusterIdx]['lines'], fn ($v) => !in_array($v, $lineIds))
        );

        if (empty($this->clusters[$clusterIdx]['markets'])) {
            $this->removeCluster($clusterIdx);
        }
    }

    // ── Remove whole cluster ───────────────────────────────────────────────────
    public function removeCluster(int $idx): void
    {
        array_splice($this->clusters, $idx, 1);
    }

    // ── All lines referenced across clusters (for label lookup) ───────────────
    private function allLinesForClusters(): array
    {
        $allLineIds = collect($this->clusters)->flatMap(fn ($c) => $c['lines'])->unique()->values()->toArray();
        if (empty($allLineIds)) return [];

        return MarketLine::whereIn('id', $allLineIds)
            ->get(['id', 'market_id', 'name', 'code'])
            ->map(fn ($l) => [
                'id'        => $l->id,
                'market_id' => $l->market_id,
                'label'     => $l->code . ' — ' . $l->name,
            ])
            ->toArray();
    }

    // ── Save all clusters ──────────────────────────────────────────────────────
    public function save(): void
    {
        if (empty($this->clusters)) {
            $this->addError('clusters', 'Add at least one cluster before saving.');
            return;
        }

        $this->validate(['form_date' => 'required|date']);

        $rows = [];
        $now  = now();

        // Fetch lines for all clusters at once
        $allLineIds = collect($this->clusters)->flatMap(fn ($c) => $c['lines'])->unique()->values()->toArray();
        $lineMarketMap = empty($allLineIds) ? [] :
            MarketLine::whereIn('id', $allLineIds)->pluck('market_id', 'id')->toArray();

        foreach ($this->clusters as $cluster) {
            $clusterId = (string) Str::uuid();

            foreach ($cluster['enumerators'] as $enumeratorId) {
                foreach ($cluster['markets'] as $marketId) {
                    $lineIds = array_values(
                        array_filter($cluster['lines'], fn ($lid) => ($lineMarketMap[$lid] ?? null) === $marketId)
                    );

                    if (!empty($lineIds)) {
                        foreach ($lineIds as $lineId) {
                            $rows[] = [
                                'enumerator_id'  => $enumeratorId,
                                'market_id'      => $marketId,
                                'market_line_id' => $lineId,
                                'assigned_date'  => $this->form_date,
                                'assigned_by'    => Auth::id(),
                                'notes'          => $this->form_notes ?: null,
                                'cluster_id'     => $clusterId,
                                'created_at'     => $now,
                                'updated_at'     => $now,
                            ];
                        }
                    } else {
                        $rows[] = [
                            'enumerator_id'  => $enumeratorId,
                            'market_id'      => $marketId,
                            'market_line_id' => null,
                            'assigned_date'  => $this->form_date,
                            'assigned_by'    => Auth::id(),
                            'notes'          => $this->form_notes ?: null,
                            'cluster_id'     => $clusterId,
                            'created_at'     => $now,
                            'updated_at'     => $now,
                        ];
                    }
                }
            }
        }

        DB::table('enumerator_assignments')->insertOrIgnore($rows);

        $clusterCount    = count($this->clusters);
        $enumeratorCount = collect($this->clusters)->flatMap(fn ($c) => $c['enumerators'])->unique()->count();

        session()->flash('assignment_success',
            "{$clusterCount} cluster" . ($clusterCount > 1 ? 's' : '') .
            " saved — {$enumeratorCount} enumerator" . ($enumeratorCount > 1 ? 's' : '') .
            " assigned for " . Carbon::parse($this->form_date)->format('d M Y') . '.'
        );

        $this->redirectRoute('admin.enumerators', ['viewDate' => $this->form_date]);
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        // Build cluster display data (resolve names for the review cards)
        $enumeratorMap = $this->allEnumerators->keyBy('id');
        $marketMap     = $this->allMarkets->keyBy('id');

        $allLineIds = collect($this->clusters)->flatMap(fn ($c) => $c['lines'])->unique()->values()->toArray();
        $lineMap = empty($allLineIds) ? collect() :
            MarketLine::whereIn('id', $allLineIds)->get(['id', 'name', 'code', 'market_id'])->keyBy('id');

        return view('livewire.admin.enumerators.create-assignment', [
            'allEnumerators'   => $this->allEnumerators,
            'allMarkets'       => $this->allMarkets,
            'enumeratorMap'    => $enumeratorMap,
            'marketMap'        => $marketMap,
            'lineMap'          => $lineMap,
        ]);
    }
}
