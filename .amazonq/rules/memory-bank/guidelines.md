# Development Guidelines — NGIS Market Management System

## Livewire Component Conventions

### Class Structure (always in this order)
```php
#[Layout('layouts.admin')]
#[Title('Module Name')]
class Index extends Component
{
    use WithPagination, WithFileUploads; // traits first

    // ── Active panel / view mode ───────────────────────────────────────────
    public string $panel = 'table';

    // ── URL-persisted filters ──────────────────────────────────────────────
    #[Url] public string $search      = '';
    #[Url] public string $filterX     = '';
    #[Url] public string $sortBy      = 'created_at';
    #[Url] public string $sortDir     = 'desc';
    #[Url] public int    $perPage     = 25;

    // ── Non-URL state ──────────────────────────────────────────────────────
    public array  $selected    = [];
    public bool   $selectAll   = false;
    public string $bulkAction  = '';

    // ── Modal state ────────────────────────────────────────────────────────
    public bool $showDetail        = false;
    public ?int $detailModelId     = null;
    public bool $showDeleteConfirm = false;
    public ?int $deleteModelId     = null;

    // ── Form fields (prefixed form_) ───────────────────────────────────────
    public string $form_field = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────
    public function mount(): void { ... }
    public function updatedSearch(): void { $this->resetPage(); }

    // ── Computed ───────────────────────────────────────────────────────────
    #[Computed]
    public function markets() { ... }

    // ── Base query ─────────────────────────────────────────────────────────
    private function baseQuery(): Builder { ... }

    // ── Actions (grouped by feature) ───────────────────────────────────────
    public function sort(string $col): void { ... }
    public function openDetail(int $id): void { ... }
    public function saveModel(): void { ... }
    public function confirmDelete(int $id): void { ... }
    public function deleteModel(): void { ... }
    public function applyBulkAction(): void { ... }
    public function exportCsv(): BinaryFileResponse { ... }

    // ── Render ─────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View { ... }
}
```

### URL State
Filters, sort, and perPage that should survive page refresh use `#[Url]`. Modal state, form fields, and bulk selection do NOT use `#[Url]`.

### Filter → resetPage pattern
Every `updatedX` filter method calls `$this->resetPage()`:
```php
public function updatedSearch(): void        { $this->resetPage(); }
public function updatedFilterMarket(): void  { $this->resetPage(); }
```
Cascading filters also reset dependent values:
```php
public function updatedFilterMarket(): void  { $this->filterLine = ''; $this->resetPage(); }
```

### Computed Properties
Use `#[Computed]` for derived data (dropdown options, detail models). Never put queries directly in `render()` unless they are the paginated main list.
```php
#[Computed]
public function markets(): Collection
{
    return Market::active()->orderBy('name')->get(['id', 'name', 'code']);
}
```

### Base Query Pattern
All list components have a private `baseQuery(): Builder` method that applies all filters and sorting. Both `render()` and `updatedSelectAll()` use it:
```php
private function baseQuery(): Builder
{
    return Model::query()
        ->with([...])
        ->when($this->search, fn ($q) => $q->where(...))
        ->when($this->filterX, fn ($q) => $q->where('x', $this->filterX))
        ->orderBy($this->sortBy, $this->sortDir);
}
```

### Sort Toggle
```php
public function sort(string $col): void
{
    $this->sortDir = $this->sortBy === $col
        ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
        : 'asc';
    $this->sortBy = $col;
    $this->resetPage();
}
```

### Select All
```php
public function updatedSelectAll(bool $val): void
{
    $this->selected = $val
        ? $this->baseQuery()->pluck('id')->map(fn ($id) => (string) $id)->toArray()
        : [];
}
```
IDs are cast to strings in the `$selected` array to match Livewire checkbox binding.

### Bulk Actions
Use `match` expression, reset state after non-export actions:
```php
public function applyBulkAction(): void
{
    if (empty($this->selected) || ! $this->bulkAction) return;

    match ($this->bulkAction) {
        'activate' => ...,
        'export'   => $this->exportCsv(),
        default    => null,
    };

    if ($this->bulkAction !== 'export') {
        $this->selected = [];
        $this->selectAll = false;
        $this->bulkAction = '';
    }
}
```

### Notifications
Always dispatch via `$this->dispatch('notify', type: 'success'|'error'|'warning', message: '...')`. The Alpine toast listener on the layout handles display.

### Form Fields Naming
All form input properties are prefixed `form_` (e.g. `form_owner_name`, `form_market_id`). This avoids collision with filter properties.

### Edit Modal Population
```php
public function openEdit(int $id): void
{
    $model = Model::findOrFail($id);
    $this->editingId    = $id;
    $this->form_field   = $model->field;
    $this->showForm     = true;
}
```

### Reset Form Helper
Every component with a create/edit form has a private `resetForm()` method that zeroes all `form_*` properties and sets `$this->editingId = null`.

---

## Model Conventions

### Standard Traits
```php
use HasFactory, SoftDeletes;
```
All domain models use `SoftDeletes`. Jetstream pivot models (Membership) do not.

### Fillable + Casts
Always declare both `$fillable` and `$casts`. Monetary values cast to `'decimal:2'`. Dates cast to `'date'` or `'datetime'`. Enums cast to `'string'`.

### Relationship Return Types
Always declare return types on relationship methods:
```php
public function market(): BelongsTo { ... }
public function bills(): HasMany { ... }
public function activeInsurance(): HasOne { ... }
```

### Scopes
Scopes are short and named after the filter concept:
```php
public function scopeActive($query) { return $query->where('status', 'active'); }
public function scopeForYear($query, int $year) { return $query->where('year', $year); }
```

### Computed Attributes
Use `get{Name}Attribute()` for derived values. Always return typed values:
```php
public function getBalanceAttribute(): float { ... }
public function getIsOverdueAttribute(): bool { ... }
```

### Geometry (Spatial)
MySQL spatial columns are NOT mapped as Eloquent attributes. Use raw DB calls:
```php
// Write
DB::statement("UPDATE shops SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?", [$lng, $lat, $id]);

// Read
DB::selectOne('SELECT ST_X(geometry) as lng, ST_Y(geometry) as lat FROM shops WHERE id = ?', [$id]);
```

---

## Service Layer Conventions

### Constructor Injection
Services declare dependencies via constructor with `readonly`:
```php
public function __construct(
    private readonly PaystackService    $paystack,
    private readonly FlutterwaveService $flutterwave,
) {}
```

### DB Transactions
Wrap multi-model writes in `DB::transaction(function () use (...) { ... })`.

### Idempotency
Operations that may be retried check for existing records first:
```php
$existing = Payment::where('idempotency_key', $key)->first();
if ($existing) return $existing;
```

### AuditLog on Every Mutation
Call `AuditLog::record($action, $model, $oldValues, $newValues)` after every significant create/update/delete:
```php
AuditLog::record('shop_updated', $shop, $old, $data);
AuditLog::record('bill_generated', $bill, [], ['year' => $year, ...]);
```

---

## Job Conventions

### Queue Assignment
Jobs assign their queue in the constructor:
```php
public function __construct(...) {
    $this->onQueue('bills');
}
```

### Timeout & Tries
Declare explicitly on the class:
```php
public int $timeout = 600;
public int $tries   = 1; // idempotent — no retries
```

### Progress Tracking
Long-running jobs update a batch record (`BillGenerationBatch`) with `status`, `processed_count`, `created_count`, `failed_count`. Livewire polls via `wire:poll` and `#[On('poll-batch')]`.

### Failed Handler
Always implement `failed(Throwable $e)` to mark the batch as failed:
```php
public function failed(\Throwable $e): void
{
    $batch = BillGenerationBatch::where('batch_id', $this->batchId)->first();
    $batch?->markFailed($e->getMessage());
}
```

---

## Blade / UI Conventions

### Layout
All admin pages use `#[Layout('layouts.admin')]` on the Livewire component. No `@extends` in blade views.

### Dark Mode
All Tailwind classes include dark mode variants: `bg-white dark:bg-gray-800`, `text-gray-900 dark:text-gray-100`.

### No Inline Styles
Tailwind utility classes only. No `style=""` attributes.

### Alpine.js for Local UI State
Modals open/close, toast display, and tab toggles use Alpine `x-data` / `x-show` / `x-on`. Livewire handles server state; Alpine handles client-only UI state.

### Toast Notifications
The admin layout listens for the `notify` Livewire event via Alpine:
```html
<div x-on:notify.window="show(event.detail)">...</div>
```
Dispatch from Livewire: `$this->dispatch('notify', type: 'success', message: 'Done.')`.

### Eager Loading in Render
Always eager-load relations needed in the view inside `baseQuery()` or the `#[Computed]` detail property. Never lazy-load in blade loops.

### Export Pattern
```php
public function exportCsv(): \Symfony\Component\HttpFoundation\BinaryFileResponse
{
    $query = ! empty($this->selected)
        ? Model::whereIn('id', $this->selected)
        : $this->baseQuery();

    return Excel::download(new ModelExport($query), 'filename-' . now()->format('Y-m-d') . '.xlsx');
}
```

---

## Code Style

### Section Comments
Use `// ── Section Name ──────────────────────────────────────────────────────────` to separate logical sections within long classes. This is the established codebase convention.

### Alignment
Align assignment operators and array values vertically when declaring multiple related properties:
```php
public string $wiz_year      = '';
public string $wiz_bill_type = '';
public string $wiz_due_date  = '';
```

### Null Coalescing in Views
Use `?->` and `?? ''` / `?? 0` consistently. Never assume a relation is loaded.

### Validation Messages
Always provide custom messages for non-obvious rules:
```php
$this->validate($rules, [
    'form_owner_phone.regex' => 'Phone must be in format: +234XXXXXXXXXX',
    'editReason.min'         => 'Reason must be at least 10 characters.',
]);
```

### Guard Clauses
Use early returns and `abort_if` to guard against invalid states before business logic:
```php
abort_if($bill->balance <= 0, 422, 'This bill has no outstanding balance.');
if ($bill->status === 'paid') { $this->addError(...); return; }
```
