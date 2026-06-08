# Project Structure — NGIS Market Management System

## Directory Layout

```
ngismarket/
├── app/
│   ├── Actions/           # Jetstream/Fortify action overrides
│   ├── Events/            # Laravel events
│   ├── Exports/           # Maatwebsite Excel export classes
│   │   ├── BillsExport.php
│   │   └── ShopsExport.php
│   ├── Http/
│   │   ├── Controllers/   # Thin controllers (mostly API)
│   │   ├── Middleware/
│   │   ├── Requests/      # Form request validation
│   │   └── Resources/     # API resources
│   ├── Jobs/              # Queued jobs
│   │   ├── GenerateBillsJob.php   # Async bulk bill generation
│   │   ├── SendPaymentReceiptJob.php
│   │   └── SendSmsJob.php
│   ├── Livewire/Admin/    # All admin UI components (one per module)
│   │   ├── Dashboard.php
│   │   ├── Bills/Index.php
│   │   ├── Shops/Index.php
│   │   ├── Markets/Index.php
│   │   ├── Payments/Index.php
│   │   └── ... (one Index.php per module)
│   ├── Models/            # Eloquent models
│   ├── Policies/          # Gate/policy classes
│   ├── Providers/         # AppServiceProvider, Fortify, Jetstream
│   ├── Services/          # Business logic services
│   └── View/Components/   # Blade view components
├── database/
│   ├── factories/         # Model factories for testing/seeding
│   ├── migrations/        # Chronological schema migrations
│   └── seeders/           # Data seeders per domain
├── resources/
│   ├── css/app.css        # Tailwind entry point
│   ├── js/app.js          # Vite JS entry (Livewire + Alpine)
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php   # Main admin shell layout
│       │   ├── app.blade.php     # Jetstream app layout
│       │   └── guest.blade.php   # Auth pages layout
│       ├── livewire/admin/       # Blade views for Livewire components
│       ├── components/           # Reusable Blade components
│       ├── emails/               # Mail templates
│       └── receipts/             # PDF receipt templates
├── routes/
│   ├── web.php            # All web routes (admin prefix group)
│   ├── api.php            # API routes
│   └── console.php        # Artisan scheduled commands
└── temp/                  # Design assets / prototypes (not deployed)
```

## Core Domain Models

| Model | Purpose | Key Relations |
|---|---|---|
| `Market` | Top-level market entity | hasMany Lines, Shops |
| `MarketLine` | Row/section within a market | belongsTo Market, hasMany Shops |
| `ShopCategory` | Category defining base rent | hasMany Shops |
| `Shop` | Central entity — a registered stall | belongsTo Market/Line/Category, hasMany Bills/Payments |
| `Enumerator` | Field agent who registers shops | hasMany Shops |
| `Bill` | Annual/periodic levy for a shop | belongsTo Shop/BillType, hasMany Payments |
| `BillType` | Template defining billing frequency | hasMany Bills |
| `BillGenerationBatch` | Tracks async bulk generation progress | — |
| `Payment` | Individual payment against a bill | belongsTo Bill/Shop |
| `Receipt` | PDF receipt record | belongsTo Payment/Bill |
| `InsuranceRecord` | Insurance coverage per shop | belongsTo Shop |
| `AuditLog` | Immutable action log | belongsTo User |
| `SmsLog` | SMS dispatch record | — |
| `FeatureFlag` | Runtime feature toggles | — |

## Architectural Patterns

### Full-Page Livewire Components
Every admin module is a single full-page Livewire component (`#[Layout('layouts.admin')]`) with a matching blade view. No separate controller needed — the component handles all state, queries, and actions.

### Service Layer
Business logic lives in `app/Services/`. Livewire components call services; services never call Livewire. Key services:
- `BillingService` — bill generation and penalty logic
- `PaymentService` — payment recording and status updates
- `SmsService` — SMS dispatch abstraction
- `ReceiptService` — PDF receipt generation
- `QrCodeService` — QR code generation per shop

### Async Job Processing
Heavy operations (bulk bill generation, SMS blasts, receipt emails) are dispatched as queued jobs. The `bills` queue handles `GenerateBillsJob`. Progress is tracked via `BillGenerationBatch` and polled by Livewire using `wire:poll`.

### Audit Trail
`AuditLog::record($action, $model, $old, $new)` is called on every significant mutation. The static helper captures user, IP, user agent, and before/after values automatically.

### Route Structure
All admin routes are under `/admin` prefix with `auth:sanctum + verified` middleware. Each route maps directly to a Livewire component class. No resource controllers.

```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('bills', \App\Livewire\Admin\Bills\Index::class)->name('bills');
    // ...
});
```
