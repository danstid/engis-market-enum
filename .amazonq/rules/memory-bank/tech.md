# Technology Stack — NGIS Market Management System

## Runtime Requirements
- PHP 8.3+
- Node.js (for Vite asset compilation)
- SQLite (default dev) or MySQL 8+ (production — required for spatial ST_GeomFromText)
- Redis (optional — for cache/queue in production)

## Backend Stack

| Package | Version | Role |
|---|---|---|
| Laravel Framework | ^13.8 | Core MVC framework |
| Livewire | ^3.6.4 | Full-stack reactive UI components |
| Laravel Jetstream | ^5.5 | Auth scaffolding (teams, 2FA, passkeys) |
| Laravel Fortify | (via Jetstream) | Auth backend (login, registration, 2FA) |
| Laravel Sanctum | ^4.0 | API token auth + session auth |
| Spatie Laravel Permission | ^7.4 | Role & permission management |
| Maatwebsite Excel | ^3.1 | Excel/CSV export (bills, shops) |
| barryvdh/laravel-dompdf | ^3.1 | PDF receipt generation |
| endroid/qr-code | ^6.0 | QR code generation per shop |
| predis/predis | ^3.4 | Redis client |

## Frontend Stack

| Package | Version | Role |
|---|---|---|
| Tailwind CSS | ^3.4.0 | Utility-first CSS |
| @tailwindcss/forms | ^0.5.7 | Form element reset/styling |
| @tailwindcss/typography | ^0.5.10 | Prose content styling |
| Alpine.js | (via Livewire) | Local UI state (modals, toggles, toast) |
| Vite | ^8.0.0 | Asset bundler |
| laravel-vite-plugin | ^3.1 | Laravel/Vite integration |

## Custom Theme
Brand colour `engis` (blue scale, primary `#0066CC`) defined in `tailwind.config.js`. Font: Figtree (sans-serif). Dark mode via `class` strategy.

## Database
- Default: SQLite (`database/database.sqlite`) for local development
- Production target: MySQL 8+ (spatial columns use `ST_GeomFromText` / `ST_X` / `ST_Y`)
- Geometry stored as MySQL spatial type; accessed via raw `DB::statement` / `DB::selectOne`

## Queue
- Driver: `database` (default), configurable to Redis
- Named queue: `bills` for `GenerateBillsJob`
- Job timeout: 600s, tries: 1 (idempotent design)

## Key Development Commands

```bash
# Full setup from scratch
composer run setup

# Start all dev processes (server + queue + logs + vite)
composer run dev

# Run tests
composer run test

# Individual processes
php artisan serve
php artisan queue:listen --queue=bills --tries=1 --timeout=0
npm run dev          # Vite HMR
npm run build        # Production assets

# Database
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed --class=RolesAndPermissionsSeeder

# Code style (Laravel Pint)
./vendor/bin/pint
```

## Auth & Security
- Jetstream with Teams enabled
- Two-factor authentication (TOTP via pragmarx/google2fa)
- Passkey support (web-auth/webauthn-lib)
- Sanctum for API tokens
- Spatie Permission for role-based access (roles seeded via `RolesAndPermissionsSeeder`)

## File Storage
- Default disk: `local`
- Shop photos stored via `ShopPhotoService`
- QR code images stored and path saved on `Shop.qr_code_path`
- PDF receipts generated on-demand via `ReceiptService`

## Testing
- PHPUnit ^12.5
- Feature tests cover Jetstream auth flows (registration, 2FA, teams, API tokens)
- Test database: SQLite in-memory (configured in `phpunit.xml`)
