<?php

namespace App\Livewire\Admin\Payments;

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Market;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Payments')]
class Index extends Component
{
    use WithPagination;

    // ── Filters ────────────────────────────────────────────────────────────────
    #[Url] public string $search        = '';
    #[Url] public string $filterStatus  = '';
    #[Url] public string $filterMethod  = '';
    #[Url] public string $filterMarket  = '';
    #[Url] public string $filterFrom    = '';
    #[Url] public string $filterTo      = '';
    #[Url] public string $sortBy        = 'created_at';
    #[Url] public string $sortDir       = 'desc';
    #[Url] public int    $perPage       = 25;

    // ── Detail slide-over ──────────────────────────────────────────────────────
    public bool $showDetail    = false;
    public ?int $detailId      = null;

    // ── Offline payment modal ──────────────────────────────────────────────────
    public bool   $showOfflineForm  = false;
    public string $form_bill_search = '';
    public ?int   $form_bill_id     = null;
    public string $form_amount      = '';
    public string $form_method      = 'cash';
    public string $form_bank_ref    = '';
    public string $form_paid_at     = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->form_paid_at = today()->toDateString();
    }

    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedFilterMethod(): void { $this->resetPage(); }
    public function updatedFilterMarket(): void { $this->resetPage(); }
    public function updatedFilterFrom(): void   { $this->resetPage(); }
    public function updatedFilterTo(): void     { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets(): Collection
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function detailPayment(): ?Payment
    {
        if (! $this->detailId) return null;
        return Payment::with(['bill.shop.market', 'bill.shop.line', 'bill.billType', 'receipt', 'paidBy', 'collectedBy'])
            ->find($this->detailId);
    }

    #[Computed]
    public function billSearchResults(): Collection
    {
        if (strlen($this->form_bill_search) < 3) return collect();
        return Bill::with(['shop:id,shop_number,owner_name,owner_phone,market_id', 'shop.market:id,name'])
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->where(function ($q) {
                $q->whereHas('shop', fn ($s) =>
                    $s->where('shop_number', 'like', "%{$this->form_bill_search}%")
                      ->orWhere('owner_name',  'like', "%{$this->form_bill_search}%")
                      ->orWhere('owner_phone', 'like', "%{$this->form_bill_search}%")
                )->orWhere('bill_number', 'like', "%{$this->form_bill_search}%");
            })
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function selectedBill(): ?Bill
    {
        if (! $this->form_bill_id) return null;
        return Bill::with(['shop:id,shop_number,owner_name,owner_phone', 'billType:id,name'])->find($this->form_bill_id);
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return Payment::with(['bill.shop.market', 'bill.billType', 'paidBy', 'collectedBy', 'receipt'])
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('transaction_ref', 'like', "%{$this->search}%")
                   ->orWhereHas('bill.shop', fn ($s) =>
                        $s->where('shop_number', 'like', "%{$this->search}%")
                          ->orWhere('owner_name',  'like', "%{$this->search}%")
                          ->orWhere('owner_phone', 'like', "%{$this->search}%")
                   )
            ))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterMethod, fn ($q) => $q->where('payment_channel', $this->filterMethod))
            ->when($this->filterMarket, fn ($q) => $q->whereHas('bill.shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('created_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('created_at', '<=', $this->filterTo))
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
        $this->detailId    = $id;
        $this->showDetail  = true;
    }

    // ── Offline payment ────────────────────────────────────────────────────────
    public function openOfflineForm(): void
    {
        $this->resetOfflineForm();
        $this->showOfflineForm = true;
    }

    public function selectBill(int $id): void
    {
        $this->form_bill_id     = $id;
        $this->form_bill_search = '';
        $bill = Bill::find($id);
        if ($bill) {
            $this->form_amount = (string) $bill->balance;
        }
        unset($this->billSearchResults, $this->selectedBill);
    }

    public function saveOfflinePayment(): void
    {
        $this->validate([
            'form_bill_id' => 'required|exists:bills,id',
            'form_amount'  => 'required|numeric|min:1',
            'form_method'  => 'required|in:cash,bank_transfer,pos',
            'form_bank_ref'=> 'nullable|string|max:100',
            'form_paid_at' => 'required|date',
        ]);

        $bill = Bill::findOrFail($this->form_bill_id);

        if ($bill->balance <= 0) {
            $this->addError('form_bill_id', 'This bill has no outstanding balance.');
            return;
        }

        $amount = min((float) $this->form_amount, $bill->balance);

        app(PaymentService::class)->recordOffline($bill, [
            'idempotency_key' => 'OFFLINE-' . Str::uuid(),
            'amount'          => $amount,
            'payment_method'  => $this->form_method,
            'bank_ref'        => $this->form_bank_ref ?: null,
            'paid_at'         => $this->form_paid_at,
        ], auth()->id());

        $this->showOfflineForm = false;
        $this->resetOfflineForm();
        $this->dispatch('notify', type: 'success', message: '₦' . number_format($amount, 2) . ' payment recorded.');
    }

    private function resetOfflineForm(): void
    {
        $this->form_bill_search = '';
        $this->form_bill_id     = null;
        $this->form_amount      = '';
        $this->form_method      = 'cash';
        $this->form_bank_ref    = '';
        $this->form_paid_at     = today()->toDateString();
        unset($this->billSearchResults, $this->selectedBill);
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $payments = $this->baseQuery()->paginate($this->perPage);

        $stats = [
            'total'     => Payment::completed()->count(),
            'today'     => Payment::completed()->whereDate('paid_at', today())->count(),
            'online'    => Payment::completed()->online()->count(),
            'offline'   => Payment::completed()->offline()->count(),
            'revenue'   => Payment::completed()->sum('amount'),
            'pending'   => Payment::where('status', 'pending')->count(),
        ];

        return view('livewire.admin.payments.index', compact('payments', 'stats'));
    }
}
