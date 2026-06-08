# Market Module Tracker
> Auto-generated from codebase audit — BUILD_MARKET.md implementation status
> Update this file as each item is completed.

---

## SECTION 1 — DATABASE MIGRATIONS

| # | Item | File | Status |
|---|------|------|--------|
| 1.1 | `markets` base table (id, name, code, lga, address, status, geometry) | `2026_01_01_000010_create_markets_table.php` | ✅ Ran |
| 1.2 | `market_lines` base table (id, market_id, name, code, line_number, status) | `2026_01_01_000011_create_market_lines_table.php` | ✅ Ran |
| 1.3 | Extend `markets` — zone, boundary_geojson, estimated/enumerated_stall_count, created_by, verified_by, verified_at, status enum update | `2026_06_01_000001_extend_markets_table.php` | ✅ Ran |
| 1.4 | Extend `market_lines` — stall_count_capacity, current_stall_count, category_tags | `2026_06_01_000002_extend_market_lines_table.php` | ✅ Ran |
| 1.5 | `stalls` table — full schema (stall_number, dimensions, lessee, status, qr_code, gps, media_photos, offline sync fields) | `2026_06_01_000003_create_stalls_table.php` | ✅ Ran |

---

## SECTION 2 — MODELS & RELATIONSHIPS

| # | Item | File | Status |
|---|------|------|--------|
| 2.1 | `Market` model — fillable, casts, scopes (active, byLga, pendingEnumeration), accessors (completion_percentage, is_verified, boundary) | `app/Models/Market.php` | ✅ Done |
| 2.2 | `MarketLine` model — fillable, casts, category_tags, scopes, accessors (occupancy_rate, available_slots) | `app/Models/MarketLine.php` | ✅ Done |
| 2.3 | `Stall` model — fillable, casts, scopes (pendingVerification, approved, byLga, active), accessors (squareFootage, fullAddress, rentStatus) | `app/Models/Stall.php` | ✅ Done |

---

## SECTION 3 — SERVICES

| # | Item | File | Status |
|---|------|------|--------|
| 3.1 | `GeofencingService` — isPointInMarket, assertPointInMarket, validateBoundary, ray-casting algorithm | `app/Services/GeofencingService.php` | ✅ Done |
| 3.2 | `GeofenceViolationException` | `app/Exceptions/GeofenceViolationException.php` | ✅ Done |
| 3.3 | `StallNumberGeneratorService` — generate(), format LINE_CODE-SEQUENCE, no reuse after delete | `app/Services/StallNumberGeneratorService.php` | ✅ Done |
| 3.4 | `QrCodeGenerationService` — generate() HMAC-SHA256, verify() | `app/Services/QrCodeGenerationService.php` | ✅ Done |
| 3.5 | `EnumerationProgressService` — getMarketProgress() returns full stats per line | `app/Services/EnumerationProgressService.php` | ✅ Done |

---

## SECTION 4 — API CONTROLLERS & ROUTES

| # | Item | File | Status |
|---|------|------|--------|
| 4.1 | `MarketController` — index, store, show, update, destroy, verify | `app/Http/Controllers/Api/MarketController.php` | ✅ Done |
| 4.2 | `MarketLineController` — index, store, update, destroy, bulkStore | `app/Http/Controllers/Api/MarketLineController.php` | ✅ Done |
| 4.3 | `StallController` — index, store, show, update, destroy, verify, bulkVerify, bulkStore | `app/Http/Controllers/Api/StallController.php` | ✅ Done |
| 4.4 | `MarketRequest` form request — Enugu bounds, GeoJSON validation | `app/Http/Requests/Market/MarketRequest.php` | ✅ Done |
| 4.5 | `LineRequest` form request — unique name per market | `app/Http/Requests/Market/LineRequest.php` | ✅ Done |
| 4.6 | `StallRequest` form request — geofence validation, offline sync fields | `app/Http/Requests/Stall/StallRequest.php` | ✅ Done |
| 4.7 | API routes — 19 v1 endpoints registered | `routes/api.php` | ✅ Done |

---

## SECTION 5 — WEB ROUTES

| # | Item | Route | Status |
|---|------|-------|--------|
| 5.1 | Markets index | `GET /admin/markets` → `Markets\Index` | ✅ Done |
| 5.2 | Market detail page | `GET /admin/markets/{market}` → `Markets\Show` | ✅ Done |
| 5.3 | Stall verification queue | `GET /admin/verification-queue` → `Markets\VerificationQueue` | ✅ Done |

---

## SECTION 6 — LIVEWIRE COMPONENTS

| # | Item | PHP Class | Blade View | Status |
|---|------|-----------|------------|--------|
| 6.1 | Markets Index — DataTable, filters, sort, stats, create/edit modal, delete confirm, verify action | `app/Livewire/Admin/Markets/Index.php` | `resources/views/livewire/admin/markets/index.blade.php` | PHP ✅ / Blade ❌ placeholder |
| 6.2 | Markets Show — 5-tab detail page (Overview, Lines, Stalls, Progress, Audit) | `app/Livewire/Admin/Markets/Show.php` | `resources/views/livewire/admin/markets/show.blade.php` | ❌ Both missing |
| 6.3 | Stall Verification Queue — cards, approve/reject, bulk select, map pin | `app/Livewire/Admin/Markets/VerificationQueue.php` | `resources/views/livewire/admin/markets/verification-queue.blade.php` | ❌ Both missing |

---

## SECTION 7 — SEEDERS

| # | Item | File | Status |
|---|------|------|--------|
| 7.1 | `MarketHierarchySeeder` — 5 LGAs, 3 markets each, 5-8 lines, 20-40 stalls with Nigerian names | `database/seeders/MarketHierarchySeeder.php` | ✅ Done |
| 7.2 | Wire `MarketHierarchySeeder` into `DatabaseSeeder` | `database/seeders/DatabaseSeeder.php` | ❌ Not wired |

---

## SECTION 8 — TESTS

| # | Item | File | Status |
|---|------|------|--------|
| 8.1 | Market creation with valid/invalid GeoJSON | `tests/Feature/MarketCreationTest.php` | ❌ Missing |
| 8.2 | Geofence enforcement — stall outside boundary fails | `tests/Feature/GeofenceTest.php` | ❌ Missing |
| 8.3 | Stall number uniqueness — no reuse after delete | `tests/Feature/StallNumberTest.php` | ❌ Missing |
| 8.4 | QR code verifiability — HMAC round-trip | `tests/Unit/QrCodeTest.php` | ❌ Missing |
| 8.5 | Bulk operations atomicity — all succeed or all fail | `tests/Feature/BulkStallTest.php` | ❌ Missing |
| 8.6 | RBAC — enumerator cannot verify, admin cannot enumerate | `tests/Feature/MarketRbacTest.php` | ❌ Missing |

---

## BUILD ORDER (next steps)

```
STEP 1  Fix broken routes — create Show.php + VerificationQueue.php stubs   [DONE ✅]
STEP 2  Markets/Index blade view                                              [UI]
STEP 3  Markets/Show Livewire component (PHP class)                          [Logic]
STEP 4  Markets/Show blade view — 5 tabs                                     [UI]
STEP 5  VerificationQueue Livewire component (PHP class)                     [Logic]
STEP 6  VerificationQueue blade view                                         [UI]
STEP 7  Wire MarketHierarchySeeder into DatabaseSeeder                       [Data]
STEP 8  PHPUnit tests (6 test files)                                         [Tests]
```

---

## PROGRESS SUMMARY

| Section | Done | Pending | Total |
|---------|------|---------|-------|
| Migrations | 5 | 0 | 5 |
| Models | 3 | 0 | 3 |
| Services | 5 | 0 | 5 |
| API Controllers & Routes | 7 | 0 | 7 |
| Web Routes | 1 | 2 | 3 |
| Livewire Components | 0 | 3 | 3 |
| Seeders | 1 | 1 | 2 |
| Tests | 0 | 6 | 6 |
| **Total** | **22** | **12** | **34** |
