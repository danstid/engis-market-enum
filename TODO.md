# IMERMS — Build TODO

> Last updated: auto-generated from codebase audit  
> Legend: ✅ Done · 🔨 Partial · ❌ Not started

---

## 1. LANDING PAGE

| # | Item | Status | Notes |
|---|------|--------|-------|
| 1.1 | `welcome.blade.php` — IMERMS branded landing page | ❌ | Still Laravel default page |
| 1.2 | Hero section — headline, subheadline, CTA buttons (Login / Learn More) | ❌ | |
| 1.3 | Features section — 6 feature cards (Enumeration, Billing, Payments, GIS, Reports, SMS) | ❌ | |
| 1.4 | Stats bar — total markets, shops enumerated, revenue collected | ❌ | |
| 1.5 | How it works — 3-step process section | ❌ | |
| 1.6 | Footer — links, contact, copyright | ❌ | |
| 1.7 | Responsive navbar with Login / Dashboard links | ❌ | |

---

## 2. MIGRATIONS

| # | Item | Status | Notes |
|---|------|--------|-------|
| 2.1 | `markets` base table | ✅ | |
| 2.2 | `market_lines` base table | ✅ | |
| 2.3 | `shops` table | ✅ | |
| 2.4 | `bills` table | ✅ | |
| 2.5 | `payments` table | ✅ | |
| 2.6 | `receipts` table | ✅ | |
| 2.7 | `audit_logs` table | ✅ | |
| 2.8 | `shop_photos` table | ✅ | |
| 2.9 | `stalls` table (BUILD_MARKET spec) | ✅ | |
| 2.10 | Extend `markets` — zone, boundary_geojson, verified_by, verified_at, stall counts | ✅ | |
| 2.11 | Extend `market_lines` — stall_count_capacity, current_stall_count, category_tags | ✅ | |
| 2.12 | Run all pending migrations | ❌ | Run: `php artisan migrate` |

---

## 3. MODELS

| # | Item | Status | Notes |
|---|------|--------|-------|
| 3.1 | `Market` model — full fillable, casts, scopes, relationships | ✅ | |
| 3.2 | `MarketLine` model — capacity, category_tags, occupancy accessors | ✅ | |
| 3.3 | `Stall` model — full scopes, accessors, relationships | ✅ | |
| 3.4 | `Shop` model | ✅ | |
| 3.5 | `Bill` model | ✅ | |
| 3.6 | `Payment` model | ✅ | |
| 3.7 | `Receipt` model | ✅ | |
| 3.8 | `AuditLog` model | ✅ | |
| 3.9 | `BillType` model | ✅ | |
| 3.10 | `InsuranceRecord` model | ✅ | |
| 3.11 | `Enumerator` model | ✅ | |
| 3.12 | `ShopPhoto` model | ✅ | |
| 3.13 | `User` model — `getAssignedMarketIds()`, `isSuperAdmin()` methods | 🔨 | Verify these methods exist |

---

## 4. SERVICES

| # | Item | Status | Notes |
|---|------|--------|-------|
| 4.1 | `BillingService` — dimension-adjusted formula, idempotency | ✅ | |
| 4.2 | `PaymentService` — initialize/verify/offline, post-payment logic | ✅ | |
| 4.3 | `PaystackService` — initialize + verify | ✅ | |
| 4.4 | `FlutterwaveService` — initialize + verify | ✅ | |
| 4.5 | `ReceiptService` — PDF generation, QR embed, storage | ✅ | |
| 4.6 | `EnumerationService` — createShop, updateShop, bulkSync | ✅ | |
| 4.7 | `ShopNumberGenerator` — OGB-L05-00234 format | ✅ | |
| 4.8 | `ShopPhotoService` — store, delete, deleteAll | ✅ | |
| 4.9 | `QrCodeService` — shop QR PNG generation | ✅ | |
| 4.10 | `SmsService` — SMS dispatch abstraction | ✅ | |
| 4.11 | `InsuranceService` — activateForBill | ✅ | |
| 4.12 | `GeofencingService` — point-in-polygon, boundary validation | ✅ | |
| 4.13 | `StallNumberGeneratorService` — A-001 format, no reuse | ✅ | |
| 4.14 | `QrCodeGenerationService` — HMAC-SHA256 stall QR | ✅ | |
| 4.15 | `EnumerationProgressService` — market progress stats | ✅ | |

---

## 5. API CONTROLLERS & ROUTES

| # | Item | Status | Notes |
|---|------|--------|-------|
| 5.1 | `AuthController` — login, me, logout, refresh | ✅ | |
| 5.2 | `MarketController` — CRUD + verify | ✅ | |
| 5.3 | `MarketLineController` — CRUD + bulk create | ✅ | |
| 5.4 | `StallController` — CRUD + verify + bulk + offline sync | ✅ | |
| 5.5 | `EnumeratorController` — markets, lines, shop CRUD, bulk sync | ✅ | |
| 5.6 | `BillController` — generate, list, show, update, delete, penalty | ✅ | |
| 5.7 | `PaymentController` — initialize, verify, offline, list, receipt | ✅ | |
| 5.8 | `ShopController` — CRUD + QR generate + verify by token | 🔨 | Stub — needs full implementation |
| 5.9 | `InsuranceController` — CRUD | 🔨 | Stub only |
| 5.10 | `NotificationController` — send, sendBulk | 🔨 | Stub only |
| 5.11 | `ReportController` — summary, revenue, insurance | 🔨 | Stub only |
| 5.12 | `AuditLogController` — index with filters | 🔨 | Stub only |
| 5.13 | `UserController` — CRUD + assignRole + toggleActive | 🔨 | Stub only |
| 5.14 | `WebhookController` — Paystack + Flutterwave signature verify | 🔨 | Stub only |
| 5.15 | `ShopOwnerController` — shop, bills, payments, receipts, pay | 🔨 | Stub only |
| 5.16 | `SyncController` — push, pull | 🔨 | Stub only |
| 5.17 | `DashboardController` — chart data endpoints | 🔨 | Stub only |
| 5.18 | `ShopCategoryController` — CRUD | 🔨 | Stub only |
| 5.19 | API routes — v1 Market/Line/Stall routes | ✅ | |
| 5.20 | API routes — enumerator endpoints | ✅ | |
| 5.21 | API routes — billing + payment endpoints | ✅ | |

---

## 6. FORM REQUESTS

| # | Item | Status | Notes |
|---|------|--------|-------|
| 6.1 | `Enumerator/CreateShopRequest` | ✅ | |
| 6.2 | `Enumerator/UpdateShopRequest` | ✅ | |
| 6.3 | `Enumerator/BulkSyncRequest` | ✅ | |
| 6.4 | `Admin/GenerateBillsRequest` | ✅ | |
| 6.5 | `Admin/UpdateBillRequest` | ✅ | |
| 6.6 | `Payment/InitializePaymentRequest` | ✅ | |
| 6.7 | `Payment/OfflinePaymentRequest` | ✅ | |
| 6.8 | `Market/MarketRequest` — Enugu bounds + GeoJSON validation | ✅ | |
| 6.9 | `Market/LineRequest` — unique name per market | ✅ | |
| 6.10 | `Stall/StallRequest` — geofence validation, offline fields | ✅ | |

---

## 7. LIVEWIRE ADMIN DASHBOARD — VIEWS

| # | Module | PHP Class | Blade View | Status |
|---|--------|-----------|------------|--------|
| 7.1 | Dashboard | ✅ Full | ✅ Full | ✅ Done |
| 7.2 | Markets/Index | ✅ Full | ❌ Placeholder | ❌ Blade needed |
| 7.3 | Markets/Show (detail + 5 tabs) | ❌ Missing | ❌ Missing | ❌ Both needed |
| 7.4 | Lines/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.5 | Categories/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.6 | Shops/Index | ✅ Full | ❌ Placeholder | ❌ Blade needed |
| 7.7 | Enumerators/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.8 | Bills/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.9 | Payments/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.10 | Insurance/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.11 | Notifications/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.12 | Reports/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.13 | AuditLogs/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.14 | Users/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.15 | Settings/Index | ❌ Placeholder | ❌ Placeholder | ❌ Both needed |
| 7.16 | Stall Verification Queue (`/admin/verification-queue`) | ❌ Missing | ❌ Missing | ❌ Both needed |

---

## 8. BLADE COMPONENTS

| # | Item | Status | Notes |
|---|------|--------|-------|
| 8.1 | `admin/nav-item.blade.php` | ✅ | |
| 8.2 | `admin/topbar.blade.php` | ✅ | |
| 8.3 | `layouts/admin.blade.php` | ✅ | |
| 8.4 | `layouts/guest.blade.php` | ✅ | |
| 8.5 | `receipts/pdf.blade.php` | ✅ | |
| 8.6 | Toast notification listener in admin layout | ✅ | Alpine `notify` event |
| 8.7 | Reusable `admin/stat-card` component | ❌ | Extract from dashboard |
| 8.8 | Reusable `admin/data-table` component | ❌ | Shared table shell |
| 8.9 | Reusable `admin/modal` component | ❌ | Shared modal wrapper |
| 8.10 | Reusable `admin/badge` component | ❌ | Status badges |

---

## 9. JAVASCRIPT / FRONTEND

| # | Item | Status | Notes |
|---|------|--------|-------|
| 9.1 | Tailwind config — ENGIS color palette | ✅ | |
| 9.2 | Alpine.js `adminShell()` — sidebar, dark mode | ✅ | |
| 9.3 | Leaflet.js map — Shops map view | ❌ | Needs blade + JS |
| 9.4 | Leaflet.js map — Markets map view with boundary polygons | ❌ | Needs blade + JS |
| 9.5 | Leaflet.js map — GPS picker in shop/stall form | ❌ | Click-to-set coords |
| 9.6 | Leaflet.js map — Stall verification queue map pins | ❌ | |
| 9.7 | Marker clustering (Leaflet.markercluster) | ❌ | Dense area clusters |
| 9.8 | Chart.js / ApexCharts — Dashboard revenue chart | ❌ | Monthly bar chart |
| 9.9 | Chart.js / ApexCharts — Bill status pie chart | ❌ | |
| 9.10 | Chart.js / ApexCharts — Enumeration progress per market | ❌ | |
| 9.11 | Photo upload preview + delete in shop form | ❌ | Alpine.js |
| 9.12 | QR code preview in shop/stall form | ❌ | |
| 9.13 | Node.js upgrade (currently 20.11.1, Vite needs 20.19+) | ❌ | Blocks `npm run build` |

---

## 10. SEEDERS & FACTORIES

| # | Item | Status | Notes |
|---|------|--------|-------|
| 10.1 | `MarketSeeder` (old) | ✅ | Basic |
| 10.2 | `MarketHierarchySeeder` — 5 LGAs, 3 markets, lines, stalls | ✅ | Full Nigerian data |
| 10.3 | `MarketLineSeeder` (old) | ✅ | Basic |
| 10.4 | `ShopSeeder` | ✅ | |
| 10.5 | `ShopCategorySeeder` | ✅ | |
| 10.6 | `EnumeratorSeeder` | ✅ | |
| 10.7 | `BillSeeder` | ✅ | |
| 10.8 | `PaymentSeeder` | ✅ | |
| 10.9 | `InsuranceSeeder` | ✅ | |
| 10.10 | `RolesAndPermissionsSeeder` | ✅ | |
| 10.11 | `FeatureFlagSeeder` | ✅ | |
| 10.12 | `DatabaseSeeder` — wire `MarketHierarchySeeder` in | ❌ | Add to DatabaseSeeder |
| 10.13 | `StallFactory` | ❌ | For tests |
| 10.14 | `MarketFactory` | ❌ | For tests |

---

## 11. TESTS

| # | Item | Status | Notes |
|---|------|--------|-------|
| 11.1 | Jetstream auth flow tests | ✅ | Existing |
| 11.2 | `MarketCreationTest` — valid/invalid GeoJSON | ❌ | |
| 11.3 | `GeofenceTest` — stall outside boundary fails | ❌ | |
| 11.4 | `StallNumberUniquenessTest` — no reuse after delete | ❌ | |
| 11.5 | `QrCodeVerificationTest` — HMAC verify round-trip | ❌ | |
| 11.6 | `BulkOperationsAtomicityTest` — all succeed or all fail | ❌ | |
| 11.7 | `RbacTest` — enumerator cannot verify, admin cannot enumerate | ❌ | |
| 11.8 | `BillingServiceTest` — dimension formula correctness | ❌ | |
| 11.9 | `PaymentIdempotencyTest` — same key returns same payment | ❌ | |
| 11.10 | `ReceiptGenerationTest` — PDF created and stored | ❌ | |

---

## 12. INFRASTRUCTURE & CONFIG

| # | Item | Status | Notes |
|---|------|--------|-------|
| 12.1 | `.env` — Paystack/Flutterwave keys | ❌ | Add real keys |
| 12.2 | `.env` — SMS provider keys (Termii / Africa's Talking) | ❌ | |
| 12.3 | Queue worker setup — `bills`, `receipts`, `sms` queues | ❌ | |
| 12.4 | Storage symlink — `php artisan storage:link` | ❌ | |
| 12.5 | `market.access` middleware — verify enumerator market assignment | ❌ | Referenced in routes, not created |
| 12.6 | `shop.owner` middleware | ❌ | Referenced in routes, not created |
| 12.7 | Node.js upgrade to 20.19+ or 22.x | ❌ | Required for Vite build |
| 12.8 | `php artisan migrate` — run all pending migrations | ❌ | 3 new migrations pending |
| 12.9 | `php artisan db:seed --class=MarketHierarchySeeder` | ❌ | After migration |
| 12.10 | `php artisan storage:link` | ❌ | For photo serving |

---

## PRIORITY BUILD ORDER

```
1. php artisan migrate                          ← unblock everything
2. Landing page (welcome.blade.php)             ← visible gap
3. Markets/Index blade view                     ← PHP class is ready
4. Shops/Index blade view                       ← PHP class is ready
5. market.access + shop.owner middleware        ← routes broken without these
6. Markets/Show detail page (5 tabs)            ← core feature
7. Bills/Index + Payments/Index blade views     ← finance module
8. Leaflet.js map integration                   ← shops + markets views
9. Remaining stub controllers (Insurance, Reports, Users, etc.)
10. Tests (GeofenceTest, StallNumberTest, QrVerifyTest)
```

---

## QUICK STATS

| Category | Done | Partial | Not Started | Total |
|----------|------|---------|-------------|-------|
| Migrations | 11 | 0 | 1 (run) | 12 |
| Models | 12 | 1 | 0 | 13 |
| Services | 15 | 0 | 0 | 15 |
| API Controllers | 5 | 11 | 2 | 18 |
| Form Requests | 10 | 0 | 0 | 10 |
| Livewire Views | 1 | 0 | 15 | 16 |
| Blade Components | 6 | 0 | 4 | 10 |
| JS / Frontend | 2 | 0 | 11 | 13 |
| Seeders | 11 | 0 | 3 | 14 |
| Tests | 1 | 0 | 9 | 10 |
| Infrastructure | 0 | 0 | 10 | 10 |
| **Total** | **74** | **12** | **55** | **141** |
