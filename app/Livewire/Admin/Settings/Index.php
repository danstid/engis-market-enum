<?php

namespace App\Livewire\Admin\Settings;

use App\Models\AuditLog;
use App\Models\BillType;
use App\Models\FeatureFlag;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Settings')]
class Index extends Component
{
    // ── Active tab ─────────────────────────────────────────────────────────────
    #[Url] public string $tab = 'general';

    // ── General settings ───────────────────────────────────────────────────────
    public string $form_app_name     = '';
    public string $form_app_url      = '';
    public string $form_app_timezone = '';

    // ── SMS settings ───────────────────────────────────────────────────────────
    public string $form_sms_provider        = 'termii';
    public string $form_termii_api_key      = '';
    public string $form_termii_sender_id    = '';
    public string $form_at_username         = '';
    public string $form_at_api_key          = '';

    // ── Payment settings ───────────────────────────────────────────────────────
    public string $form_paystack_public_key    = '';
    public string $form_paystack_secret_key    = '';
    public string $form_flutterwave_public_key = '';
    public string $form_flutterwave_secret_key = '';

    // ── Bill Type form ─────────────────────────────────────────────────────────
    public bool    $showBillTypeForm  = false;
    public ?int    $editingBillTypeId = null;
    public string  $form_bt_name        = '';
    public string  $form_bt_code        = '';
    public string  $form_bt_description = '';
    public string  $form_bt_frequency   = 'annual';
    public string  $form_bt_status      = 'active';

    // ── Delete confirm ─────────────────────────────────────────────────────────
    public bool $showDeleteConfirm  = false;
    public ?int $deleteBillTypeId   = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->form_app_name     = env('APP_NAME', config('app.name'));
        $this->form_app_url      = env('APP_URL', config('app.url'));
        $this->form_app_timezone = env('APP_TIMEZONE', config('app.timezone', 'UTC'));

        $this->form_sms_provider     = env('SMS_PROVIDER', 'termii');
        $this->form_termii_api_key   = env('TERMII_API_KEY', '');
        $this->form_termii_sender_id = env('TERMII_SENDER_ID', 'IMERMS');
        $this->form_at_username      = env('AFRICA_TALKING_USERNAME', 'sandbox');
        $this->form_at_api_key       = env('AFRICA_TALKING_API_KEY', '');

        $this->form_paystack_public_key    = env('PAYSTACK_PUBLIC_KEY', '');
        $this->form_paystack_secret_key    = env('PAYSTACK_SECRET_KEY', '');
        $this->form_flutterwave_public_key = env('FLUTTERWAVE_PUBLIC_KEY', '');
        $this->form_flutterwave_secret_key = env('FLUTTERWAVE_SECRET_KEY', '');
    }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function billTypes(): Collection
    {
        return BillType::orderBy('name')->get();
    }

    #[Computed]
    public function featureFlags(): Collection
    {
        return FeatureFlag::orderBy('key')->get();
    }

    #[Computed]
    public function timezones(): array
    {
        return \DateTimeZone::listIdentifiers();
    }

    // ── General ────────────────────────────────────────────────────────────────
    public function saveGeneral(): void
    {
        $this->validate([
            'form_app_name'     => 'required|string|max:80',
            'form_app_url'      => 'required|url',
            'form_app_timezone' => 'required|timezone',
        ]);

        $this->writeEnv([
            'APP_NAME'     => $this->form_app_name,
            'APP_URL'      => $this->form_app_url,
            'APP_TIMEZONE' => $this->form_app_timezone,
        ]);

        Artisan::call('config:clear');
        $this->dispatch('notify', type: 'success', message: 'General settings saved.');
    }

    // ── SMS ────────────────────────────────────────────────────────────────────
    public function saveSms(): void
    {
        $this->validate([
            'form_sms_provider'     => 'required|in:termii,africa_talking',
            'form_termii_sender_id' => 'nullable|string|max:20',
        ]);

        $this->writeEnv([
            'SMS_PROVIDER'            => $this->form_sms_provider,
            'TERMII_API_KEY'          => $this->form_termii_api_key,
            'TERMII_SENDER_ID'        => $this->form_termii_sender_id,
            'AFRICA_TALKING_USERNAME' => $this->form_at_username,
            'AFRICA_TALKING_API_KEY'  => $this->form_at_api_key,
        ]);

        Artisan::call('config:clear');
        $this->dispatch('notify', type: 'success', message: 'SMS settings saved.');
    }

    // ── Payments ───────────────────────────────────────────────────────────────
    public function savePayments(): void
    {
        $this->writeEnv([
            'PAYSTACK_PUBLIC_KEY'    => $this->form_paystack_public_key,
            'PAYSTACK_SECRET_KEY'    => $this->form_paystack_secret_key,
            'FLUTTERWAVE_PUBLIC_KEY' => $this->form_flutterwave_public_key,
            'FLUTTERWAVE_SECRET_KEY' => $this->form_flutterwave_secret_key,
        ]);

        Artisan::call('config:clear');
        $this->dispatch('notify', type: 'success', message: 'Payment gateway settings saved.');
    }

    // ── Feature Flags ──────────────────────────────────────────────────────────
    public function toggleFeature(int $id): void
    {
        $flag = FeatureFlag::findOrFail($id);
        $flag->update(['enabled' => ! $flag->enabled]);
        Cache::forget("feature_flag:{$flag->key}");

        $this->dispatch('notify', type: 'success',
            message: "Feature '{$flag->key}' " . ($flag->enabled ? 'enabled' : 'disabled') . '.');
    }

    // ── Bill Types ─────────────────────────────────────────────────────────────
    public function openCreateBillType(): void
    {
        $this->resetBillTypeForm();
        $this->showBillTypeForm = true;
    }

    public function openEditBillType(int $id): void
    {
        $bt = BillType::findOrFail($id);
        $this->editingBillTypeId  = $id;
        $this->form_bt_name        = $bt->name;
        $this->form_bt_code        = $bt->code;
        $this->form_bt_description = $bt->description ?? '';
        $this->form_bt_frequency   = $bt->frequency;
        $this->form_bt_status      = $bt->status;
        $this->showBillTypeForm    = true;
    }

    public function saveBillType(): void
    {
        $this->validate([
            'form_bt_name'      => 'required|string|max:80',
            'form_bt_code'      => 'required|string|max:30|regex:/^[A-Z0-9_]+$/|unique:bill_types,code' . ($this->editingBillTypeId ? ",{$this->editingBillTypeId}" : ''),
            'form_bt_frequency' => 'required|in:annual,quarterly,monthly',
            'form_bt_status'    => 'required|in:active,inactive',
        ], [
            'form_bt_code.regex' => 'Code must be uppercase letters, numbers, or underscores only.',
        ]);

        $data = [
            'name'        => $this->form_bt_name,
            'code'        => $this->form_bt_code,
            'description' => $this->form_bt_description ?: null,
            'frequency'   => $this->form_bt_frequency,
            'status'      => $this->form_bt_status,
        ];

        if ($this->editingBillTypeId) {
            $bt  = BillType::findOrFail($this->editingBillTypeId);
            $old = $bt->toArray();
            $bt->update($data);
            AuditLog::record('bill_type_updated', $bt, $old, $data);
            $this->dispatch('notify', type: 'success', message: 'Bill type updated.');
        } else {
            $bt = BillType::create($data);
            AuditLog::record('bill_type_created', $bt, [], $data);
            $this->dispatch('notify', type: 'success', message: 'Bill type created.');
        }

        $this->showBillTypeForm = false;
        $this->resetBillTypeForm();
    }

    public function confirmDeleteBillType(int $id): void
    {
        $this->deleteBillTypeId  = $id;
        $this->showDeleteConfirm = true;
    }

    public function deleteBillType(): void
    {
        $bt = BillType::findOrFail($this->deleteBillTypeId);
        AuditLog::record('bill_type_deleted', $bt, $bt->toArray(), []);
        $bt->delete();

        $this->showDeleteConfirm = false;
        $this->deleteBillTypeId  = null;
        $this->dispatch('notify', type: 'success', message: 'Bill type deleted.');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetBillTypeForm(): void
    {
        $this->editingBillTypeId  = null;
        $this->form_bt_name        = '';
        $this->form_bt_code        = '';
        $this->form_bt_description = '';
        $this->form_bt_frequency   = 'annual';
        $this->form_bt_status      = 'active';
    }

    private function writeEnv(array $values): void
    {
        $path    = base_path('.env');
        $content = file_get_contents($path);

        foreach ($values as $key => $value) {
            $escaped = str_contains($value, ' ') ? "\"{$value}\"" : $value;

            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$escaped}", $content);
            } else {
                $content .= "\n{$key}={$escaped}";
            }
        }

        file_put_contents($path, $content);
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.settings.index');
    }
}
