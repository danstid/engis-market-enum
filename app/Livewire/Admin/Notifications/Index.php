<?php

namespace App\Livewire\Admin\Notifications;

use App\Jobs\SendSmsJob;
use App\Models\ImermsNotification;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Shop;
use App\Models\SmsLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Notifications')]
class Index extends Component
{
    use WithPagination;

    // ── Tabs ───────────────────────────────────────────────────────────────────
    #[Url] public string $tab = 'send';

    // ── Compose form ───────────────────────────────────────────────────────────
    public string $form_market   = '';
    public string $form_line     = '';
    public string $form_status   = '';
    public string $form_message  = '';
    public bool   $sending       = false;
    public ?int   $sentCount     = null;

    // ── SMS Log filters ────────────────────────────────────────────────────────
    #[Url] public string $logSearch     = '';
    #[Url] public string $logStatus     = '';
    #[Url] public string $logEvent      = '';
    #[Url] public string $sortBy        = 'created_at';
    #[Url] public string $sortDir       = 'desc';
    #[Url] public int    $perPage       = 25;

    // ── Detail slide-over ──────────────────────────────────────────────────────
    public bool $showDetail = false;
    public ?int $detailId   = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedFormMarket(): void { $this->form_line = ''; }
    public function updatedLogSearch(): void  { $this->resetPage(); }
    public function updatedLogStatus(): void  { $this->resetPage(); }
    public function updatedLogEvent(): void   { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets(): Collection
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function lines(): Collection
    {
        if (! $this->form_market) return collect();
        return MarketLine::where('market_id', $this->form_market)
            ->orderBy('line_number')
            ->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function recipientCount(): int
    {
        return $this->recipientQuery()->count();
    }

    #[Computed]
    public function detailLog(): ?SmsLog
    {
        if (! $this->detailId) return null;
        return SmsLog::find($this->detailId);
    }

    // ── Recipient query ────────────────────────────────────────────────────────
    private function recipientQuery(): Builder
    {
        return Shop::whereNotNull('owner_phone')
            ->when($this->form_market, fn ($q) => $q->where('market_id', $this->form_market))
            ->when($this->form_line,   fn ($q) => $q->where('market_line_id', $this->form_line))
            ->when($this->form_status, fn ($q) => $q->where('status', $this->form_status));
    }

    // ── Send ───────────────────────────────────────────────────────────────────
    public function send(): void
    {
        $this->validate([
            'form_message' => 'required|string|min:10|max:160',
        ], [
            'form_message.min' => 'Message must be at least 10 characters.',
            'form_message.max' => 'SMS messages cannot exceed 160 characters.',
        ]);

        $shops = $this->recipientQuery()->get(['id', 'owner_name', 'owner_phone', 'market_id']);

        if ($shops->isEmpty()) {
            $this->addError('form_message', 'No recipients match the selected filters.');
            return;
        }

        $message = $this->form_message;

        foreach ($shops as $shop) {
            SendSmsJob::dispatch($shop, 'custom', ['message' => $message]);
        }

        $this->sentCount   = $shops->count();
        $this->form_message = '';
        $this->dispatch('notify', type: 'success', message: "Queued {$this->sentCount} SMS messages.");
    }

    // ── Log detail ─────────────────────────────────────────────────────────────
    public function openDetail(int $id): void
    {
        $this->detailId   = $id;
        $this->showDetail = true;
    }

    // ── Sort ───────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col ? ($this->sortDir === 'asc' ? 'desc' : 'asc') : 'desc';
        $this->sortBy  = $col;
        $this->resetPage();
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $logs = SmsLog::when($this->logSearch, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('recipient', 'like', "%{$this->logSearch}%")
                   ->orWhere('message',   'like', "%{$this->logSearch}%")
            ))
            ->when($this->logStatus, fn ($q) => $q->where('status', $this->logStatus))
            ->when($this->logEvent,  fn ($q) => $q->where('event_type', $this->logEvent))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate($this->perPage);

        $stats = [
            'total'   => SmsLog::count(),
            'sent'    => SmsLog::where('status', 'sent')->count(),
            'failed'  => SmsLog::where('status', 'failed')->count(),
            'pending' => SmsLog::where('status', 'pending')->count(),
            'today'   => SmsLog::whereDate('created_at', today())->count(),
        ];

        $eventTypes = SmsLog::distinct()->pluck('event_type')->filter()->sort()->values();

        return view('livewire.admin.notifications.index', compact('logs', 'stats', 'eventTypes'));
    }
}
