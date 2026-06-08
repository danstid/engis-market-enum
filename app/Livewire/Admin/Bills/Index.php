<?php

namespace App\Livewire\Admin\Bills;

use App\Exports\BillsExport;
use App\Jobs\GenerateBillsJob;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillGenerationBatch;
use App\Models\BillType;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Services\BillingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('layouts.admin')]
#[Title('Bills Management')]
class Index extends Component
{
    use WithPagination;

    // ── Active panel ───────────────────────────────────────────────────────────
    public string $panel = 'table'; // table | wizard

    // ── Wizard state ───────────────────────────────────────────────────────────
    public int    $wizardStep    = 1;
    public array  $wiz_markets   = [];
    public array  $wiz_lines     = [];
    public array  $wiz_categories= [];
    public string $wiz_year      = '';
    public string $wiz_bill_type = '';
    public string $wiz_due_date  = '';
    public float  $wiz_penalty   = 0;
    public array  $wiz_preview   = [];   // [{shop_id, shop_number, owner, market, line, category, amount}]
    public array  $wiz_overrides = [];   // [shop_id => amount]
    public string $wiz_batch_id  = '';
    public bool   $wiz_processing= false;

    // ── Table filters ──────────────────────────────────────────────────────────
    #[Url] public string $search         = '';
    #[Url] public string $filterMarket   = '';
    #[Url] public string $filterStatus   = '';
    #[Url] public string $filterYear     = '';
    #[Url] public string $filterBillType = '';
    public string $filterDateFrom = '';
    public string $filterDateTo   = '';
    #[Url] public string $sortBy  = 'created_at';
    #[Url] public string $sortDir = 'desc';
    #[Url] public int    $perPage = 25;

    // ── Bulk ───────────────────────────────────────────────────────────────────
    public array  $selected   = [];
    public bool   $selectAll  = false;
    public string $bulkAction = '';

    // ── Detail modal ───────────────────────────────────────────────────────────
    public bool $showDetail  = false;
    public ?int $detailBillId = null;

    // ── Edit modal ─────────────────────────────────────────────────────────────
    public bool   $showEdit      = false;
    public ?int   $editBillId    = null;
    public string $editAmount    = '';
    public string $editDueDate   = '';
    public string $editReason    = '';

    // ── Delete confirm ─────────────────────────────────────────────────────────
    public bool $showDeleteConfirm = false;
    public ?int $deleteBillId      = null;

    // ── SMS confirm ────────────────────────────────────────────────────────────
    public bool $showSmsConfirm = false;
    public ?int $smsBillId      = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->wiz_year     = (string) now()->year;
        $this->wiz_due_date = now()->endOfYear()->format('Y-m-d');
    }

    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedFilterMarket(): void  { $this->resetPage(); }
    public function updatedFilterStatus(): void  { $this->resetPage(); }
    public function updatedFilterYear(): void    { $this->resetPage(); }
    public function updatedFilterBillType(): void{ $this->resetPage(); }
    public function updatedPerPage(): void       { $this->resetPage(); }

    public function updatedSelectAll(bool $val): void
    {
        $this->selected = $val
            ? $this->baseQuery()->pluck('id')->map(fn ($id) => (string) $id)->toArray()
            : [];
    }

    public function updatedWizMarkets(): void { $this->wiz_lines = []; }

    // ── Computed ───────────────────────────────────────────────────────────────

    #[Computed]
    public function markets()
    {
        return Market::active()->orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function availableLines()
    {
        if (empty($this->wiz_markets)) return collect();
        return MarketLine::whereIn('market_id', $this->wiz_markets)
            ->active()->orderBy('line_number')
            ->get(['id', 'name', 'code', 'market_id']);
    }

    #[Computed]
    public function categories()
    {
        return ShopCategory::active()->orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function billTypes()
    {
        return BillType::active()->orderBy('name')->get(['id', 'name', 'code', 'frequency']);
    }

    #[Computed]
    public function detailBill(): ?Bill
    {
        if (! $this->detailBillId) return null;
        return Bill::with([
            'shop.market', 'shop.line', 'shop.category',
            'billType', 'generatedBy',
            'payments.collectedBy',
            'receipt',
        ])->find($this->detailBillId);
    }

    #[Computed]
    public function activeBatch(): ?BillGenerationBatch
    {
        if (! $this->wiz_batch_id) return null;
        return BillGenerationBatch::where('batch_id', $this->wiz_batch_id)->first();
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total'   => Bill::count(),
            'unpaid'  => Bill::where('status', 'unpaid')->count(),
            'partial' => Bill::where('status', 'partial')->count(),
            'paid'    => Bill::where('status', 'paid')->count(),
            'overdue' => Bill::where('status', 'overdue')->count(),
            'total_amount' => Bill::sum('total_amount'),
            'total_paid'   => Bill::sum('amount_paid'),
        ];
    }

    // ── Wizard: Step 1 → 2 ────────────────────────────────────────────────────

    public function wizardNext(): void
    {
        if ($this->wizardStep === 1) {
            $this->validate([
                'wiz_markets'   => 'required|array|min:1',
                'wiz_year'      => 'required|integer|min:2020|max:2099',
                'wiz_bill_type' => 'required|exists:bill_types,id',
                'wiz_due_date'  => 'required|date|after:today',
            ], [
                'wiz_markets.required'   => 'Select at least one market.',
                'wiz_bill_type.required' => 'Select a bill type.',
                'wiz_due_date.after'     => 'Due date must be in the future.',
            ]);

            $this->buildPreview();
            $this->wizardStep = 2;
            return;
        }

        if ($this->wizardStep === 2) {
            if (empty($this->wiz_preview)) {
                $this->addError('wiz_preview', 'No shops found for the selected criteria.');
                return;
            }
            $this->wizardStep = 3;
        }
    }

    public function wizardBack(): void
    {
        $this->wizardStep = max(1, $this->wizardStep - 1);
    }

    private function buildPreview(): void
    {
        $billType = BillType::find($this->wiz_bill_type);

        $shops = Shop::with(['market:id,name,code', 'line:id,name,code', 'category'])
            ->where('status', 'active')
            ->whereIn('market_id', $this->wiz_markets)
            ->when(! empty($this->wiz_lines),      fn ($q) => $q->whereIn('market_line_id', $this->wiz_lines))
            ->when(! empty($this->wiz_categories), fn ($q) => $q->whereIn('shop_category_id', $this->wiz_categories))
            ->whereDoesntHave('bills', fn ($q) =>
                $q->where('year', $this->wiz_year)->where('bill_type_id', $this->wiz_bill_type)
            )
            ->limit(500)
            ->get();

        $billingService = app(BillingService::class);

        $this->wiz_preview = $shops->map(function (Shop $shop) use ($billType, $billingService) {
            $amount = $billType->calculateAmount($shop);
            return [
                'shop_id'     => $shop->id,
                'shop_number' => $shop->shop_number,
                'owner_name'  => $shop->owner_name,
                'market'      => $shop->market?->name,
                'line'        => $shop->line?->name,
                'category'    => $shop->category?->name,
                'amount'      => $amount,
            ];
        })->toArray();

        // Initialise overrides with calculated amounts
        $this->wiz_overrides = collect($this->wiz_preview)
            ->pluck('amount', 'shop_id')
            ->map(fn ($a) => (string) $a)
            ->toArray();
    }

    // ── Wizard: Step 3 — Dispatch job ─────────────────────────────────────────

    public function dispatchGeneration(): void
    {
        if (empty($this->wiz_preview)) return;

        $shopIds  = array_column($this->wiz_preview, 'shop_id');
        $batchId  = 'BATCH-' . strtoupper(Str::random(12));

        // Persist batch record
        BillGenerationBatch::create([
            'batch_id'     => $batchId,
            'created_by'   => auth()->id(),
            'year'         => (int) $this->wiz_year,
            'bill_type_id' => (int) $this->wiz_bill_type,
            'due_date'     => $this->wiz_due_date,
            'criteria'     => [
                'markets'    => $this->wiz_markets,
                'lines'      => $this->wiz_lines,
                'categories' => $this->wiz_categories,
            ],
            'total_shops' => count($shopIds),
            'status'      => 'pending',
        ]);

        // Build overrides map [shop_id => float]
        $overrides = collect($this->wiz_overrides)
            ->mapWithKeys(fn ($v, $k) => [(int) $k => (float) $v])
            ->toArray();

        GenerateBillsJob::dispatch(
            $batchId,
            $shopIds,
            (int) $this->wiz_year,
            (int) $this->wiz_bill_type,
            $this->wiz_due_date,
            auth()->id(),
            $overrides
        );

        $this->wiz_batch_id   = $batchId;
        $this->wiz_processing = true;
    }

    // ── Poll batch progress (called by Livewire polling) ──────────────────────

    #[On('poll-batch')]
    public function pollBatch(): void
    {
        // Computed property re-evaluates automatically
        if ($this->activeBatch && ! $this->activeBatch->is_running) {
            $this->wiz_processing = false;
            $this->dispatch('notify', type: 'success', message: 'Bill generation completed.');
        }
    }

    public function resetWizard(): void
    {
        $this->wizardStep     = 1;
        $this->wiz_markets    = [];
        $this->wiz_lines      = [];
        $this->wiz_categories = [];
        $this->wiz_year       = (string) now()->year;
        $this->wiz_bill_type  = '';
        $this->wiz_due_date   = now()->endOfYear()->format('Y-m-d');
        $this->wiz_penalty    = 0;
        $this->wiz_preview    = [];
        $this->wiz_overrides  = [];
        $this->wiz_batch_id   = '';
        $this->wiz_processing = false;
        $this->panel          = 'table';
        $this->resetValidation();
    }

    // ── Table ──────────────────────────────────────────────────────────────────

    private function baseQuery(): Builder
    {
        return Bill::query()
            ->with(['shop:id,shop_number,owner_name,owner_phone,market_id', 'shop.market:id,name', 'billType:id,name,code'])
            ->when($this->search, fn ($q) =>
                $q->whereHas('shop', fn ($s) =>
                    $s->where('shop_number', 'like', "%{$this->search}%")
                      ->orWhere('owner_name', 'like', "%{$this->search}%")
                      ->orWhere('owner_phone', 'like', "%{$this->search}%")
                )->orWhere('bill_number', 'like', "%{$this->search}%")
            )
            ->when($this->filterMarket,   fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->when($this->filterStatus,   fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterYear,     fn ($q) => $q->where('year', $this->filterYear))
            ->when($this->filterBillType, fn ($q) => $q->where('bill_type_id', $this->filterBillType))
            ->when($this->filterDateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->filterDateFrom))
            ->when($this->filterDateTo,   fn ($q) => $q->whereDate('created_at', '<=', $this->filterDateTo))
            ->orderBy($this->sortBy, $this->sortDir);
    }

    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col
            ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
            : 'asc';
        $this->sortBy = $col;
        $this->resetPage();
    }

    // ── Detail ─────────────────────────────────────────────────────────────────

    public function openDetail(int $billId): void
    {
        $this->detailBillId = $billId;
        $this->showDetail   = true;
    }

    // ── Edit ───────────────────────────────────────────────────────────────────

    public function openEdit(int $billId): void
    {
        $bill = Bill::findOrFail($billId);
        $this->editBillId  = $billId;
        $this->editAmount  = (string) $bill->amount;
        $this->editDueDate = $bill->due_date?->format('Y-m-d') ?? '';
        $this->editReason  = '';
        $this->showEdit    = true;
    }

    public function saveBillEdit(): void
    {
        $this->validate([
            'editAmount'  => 'required|numeric|min:1',
            'editDueDate' => 'required|date',
            'editReason'  => 'required|string|min:10|max:500',
        ], [
            'editReason.required' => 'An audit reason is required for bill edits.',
            'editReason.min'      => 'Reason must be at least 10 characters.',
        ]);

        $bill = Bill::findOrFail($this->editBillId);

        if ($bill->status === 'paid') {
            $this->addError('editAmount', 'Cannot edit a fully paid bill.');
            return;
        }

        $old = ['amount' => $bill->amount, 'due_date' => $bill->due_date?->toDateString()];

        $bill->update([
            'amount'       => $this->editAmount,
            'total_amount' => (float) $this->editAmount + (float) $bill->penalty_amount,
            'due_date'     => $this->editDueDate,
        ]);

        AuditLog::record('bill_edited', $bill, $old, [
            'amount'   => $this->editAmount,
            'due_date' => $this->editDueDate,
            'reason'   => $this->editReason,
        ]);

        $this->showEdit = false;
        $this->dispatch('notify', type: 'success', message: 'Bill updated.');
    }

    // ── Delete ─────────────────────────────────────────────────────────────────

    public function confirmDelete(int $billId): void
    {
        $this->deleteBillId      = $billId;
        $this->showDeleteConfirm = true;
    }

    public function deleteBill(): void
    {
        $bill = Bill::findOrFail($this->deleteBillId);

        if ($bill->status !== 'unpaid') {
            $this->dispatch('notify', type: 'error', message: 'Only unpaid bills can be deleted.');
            $this->showDeleteConfirm = false;
            return;
        }

        AuditLog::record('bill_deleted', $bill, $bill->toArray(), []);
        $bill->delete();

        $this->showDeleteConfirm = false;
        $this->dispatch('notify', type: 'success', message: 'Bill deleted.');
    }

    // ── SMS ────────────────────────────────────────────────────────────────────

    public function confirmSms(int $billId): void
    {
        $this->smsBillId      = $billId;
        $this->showSmsConfirm = true;
    }

    public function sendSmsReminder(): void
    {
        $bill = Bill::with('shop')->findOrFail($this->smsBillId);

        \App\Jobs\SendSmsJob::dispatch($bill->shop, 'bill_reminder', [
            'year'     => $bill->year,
            'amount'   => $bill->balance,
            'due_date' => $bill->due_date?->format('d M Y'),
        ]);

        AuditLog::record('sms_reminder_sent', $bill, [], ['phone' => $bill->shop->owner_phone]);

        $this->showSmsConfirm = false;
        $this->dispatch('notify', type: 'success', message: 'SMS reminder queued.');
    }

    // ── Bulk ───────────────────────────────────────────────────────────────────

    public function applyBulkAction(): void
    {
        if (empty($this->selected) || ! $this->bulkAction) return;

        match ($this->bulkAction) {
            'mark_paid'      => $this->bulkMarkPaid(),
            'send_reminders' => $this->bulkSendReminders(),
            'export'         => $this->exportBills(),
            'delete'         => $this->bulkDelete(),
            default          => null,
        };

        if ($this->bulkAction !== 'export') {
            $this->selected   = [];
            $this->selectAll  = false;
            $this->bulkAction = '';
        }
    }

    private function bulkMarkPaid(): void
    {
        $bills = Bill::whereIn('id', $this->selected)
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->get();

        foreach ($bills as $bill) {
            $bill->update([
                'status'      => 'paid',
                'amount_paid' => $bill->total_amount,
                'paid_at'     => now(),
            ]);
            AuditLog::record('bill_marked_paid_offline', $bill, [], ['by' => auth()->id()]);
        }

        $this->dispatch('notify', type: 'success', message: count($bills) . ' bills marked as paid.');
    }

    private function bulkSendReminders(): void
    {
        $bills = Bill::with('shop')
            ->whereIn('id', $this->selected)
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->get();

        foreach ($bills as $bill) {
            \App\Jobs\SendSmsJob::dispatch($bill->shop, 'bill_reminder', [
                'year'     => $bill->year,
                'amount'   => $bill->balance,
                'due_date' => $bill->due_date?->format('d M Y'),
            ]);
        }

        $this->dispatch('notify', type: 'success', message: count($bills) . ' SMS reminders queued.');
    }

    private function bulkDelete(): void
    {
        $bills = Bill::whereIn('id', $this->selected)->where('status', 'unpaid')->get();
        foreach ($bills as $bill) {
            AuditLog::record('bill_deleted', $bill, $bill->toArray(), []);
            $bill->delete();
        }
        $this->dispatch('notify', type: 'success', message: count($bills) . ' bills deleted.');
    }

    public function exportBills(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = ! empty($this->selected)
            ? Bill::whereIn('id', $this->selected)
            : $this->baseQuery();

        return Excel::download(
            new BillsExport($query),
            'bills-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    // ── Render ─────────────────────────────────────────────────────────────────

    public function render(): \Illuminate\View\View
    {
        $bills = $this->baseQuery()->paginate($this->perPage);

        return view('livewire.admin.bills.index', [
            'bills'      => $bills,
            'stats'      => $this->stats,
            'years'      => range(now()->year + 1, 2020),
        ]);
    }
}
