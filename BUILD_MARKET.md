# Build the IMERMS Market Creation & Line Management Module

## Your Mission
Implement the complete Market + Line + Stall hierarchy with full CRUD, 
geospatial binding, and enumeration-ready workflows.

---

## 1. DATABASE SCHEMA (Migration Files)

Create migrations for:

### markets
- id, name, code (unique, e.g., "ENU-OBW-001")
- lga (Local Government Area), zone, address
- gps_lat, gps_lng, boundary_geojson (polygon for geofencing)
- status: enum ['pending_enumeration', 'active', 'inactive']
- estimated_stall_count, enumerated_stall_count
- created_by (user_id), verified_by (user_id), verified_at
- timestamps, softDeletes

### market_lines  (aka "Blocks")
- id, market_id, name (e.g., "Line A", "Block 3")
- code (unique within market, e.g., "LINE-A")
- gps_lat, gps_lng (line start point)
- stall_count_capacity, current_stall_count
- category_tags (JSON: ["textiles", "electronics"])
- timestamps

### stalls
- id, market_id, market_line_id
- stall_number (e.g., "A-001", unique per market)
- dimensions_length, dimensions_width, dimensions_unit
- business_category (enum or string)
- operational_status: enum ['active', 'vacant', 'under_renovation', 'closed']
- lessee_name, lessee_phone, lessee_email
- annual_rent_amount, rent_tier ('standard', 'premium', 'corner')
- qr_code_string (unique hash), barcode_string
- gps_lat, gps_lng
- media_photos (JSON array of URLs)
- enumerated_by (user_id), enumerated_at
- verification_status: enum ['pending', 'approved', 'rejected']
- timestamps, softDeletes

---

## 2. MODELS & RELATIONSHIPS (Eloquent)

- Market hasMany MarketLine, hasMany Stall
- MarketLine belongsTo Market, hasMany Stall
- Stall belongsTo Market, belongsTo MarketLine
- User (enumerator) hasMany Stall (as enumerated_by)

Add these model features:
- Auto-generate `stall_number` based on line prefix + sequence
- Auto-generate `qr_code_string` as signed hash of stall id + market code
- Scope: `pendingVerification()`, `approved()`, `byLga($lga)`
- Accessors: `squareFootage()`, `fullAddress()`, `rentStatus()`

---

## 3. API ENDPOINTS (RESTful, JSON)

### Markets
POST   /api/v1/markets              → Create market (admin only)
GET    /api/v1/markets              → List with filters: ?lga=&zone=&status=
GET    /api/v1/markets/{id}         → Show with lines + stall stats
PUT    /api/v1/markets/{id}         → Update market details
DELETE /api/v1/markets/{id}         → Soft delete (admin only)
POST   /api/v1/markets/{id}/verify  → Admin verifies market boundaries

### Market Lines
POST   /api/v1/markets/{id}/lines        → Create line within market
GET    /api/v1/markets/{id}/lines        → List lines with stall counts
PUT    /api/v1/markets/{id}/lines/{line} → Update line
DELETE /api/v1/markets/{id}/lines/{line} → Delete if no stalls assigned

### Stalls (Enumeration Core)
POST   /api/v1/stalls               → Create stall (enumerator mobile)
GET    /api/v1/stalls               → Index with heavy filtering
GET    /api/v1/stalls/{id}          → Show with full media + audit trail
PUT    /api/v1/stalls/{id}          → Update (enumerator or admin)
PUT    /api/v1/stalls/{id}/verify   → Admin verification workflow
DELETE /api/v1/stalls/{id}          → Soft delete

### Bulk Operations
POST /api/v1/markets/{id}/lines/bulk      → Create multiple lines
POST /api/v1/markets/{id}/stalls/bulk     → Bulk stall creation from template
POST /api/v1/stalls/bulk-verify           → Mass approve/reject stalls

---

## 4. VALIDATION RULES

Market creation:
- name: required, string, max:100
- lga: required, must exist in Enugu LGAs config
- gps_lat/lng: required, valid coordinates, must be within Enugu State bounds
- boundary_geojson: required, valid GeoJSON polygon, min 4 points

Line creation:
- name: required, unique per market (case-insensitive)
- stall_count_capacity: integer, min:1, max:500

Stall creation (enumerator mobile):
- market_id, market_line_id: required, must exist
- gps_lat/lng: required, must fall INSIDE market's boundary_geojson (geofence check)
- lessee_name: required if operational_status == 'active'
- dimensions: required, numeric, &gt; 0
- media_photos: array, max 5 images, max 2MB each, store to S3/digital ocean

---

## 5. BUSINESS LOGIC & SERVICES

### GeofencingService
- `isPointInMarket(float $lat, float $lng, Market $market): bool`
- Use GeoJSON polygon point-in-polygon algorithm
- Throw GeofenceViolationException if stall GPS is outside market boundary

### StallNumberGeneratorService
- `generate(MarketLine $line): string`
- Format: {LINE_CODE}-{SEQUENCE} → "A-001", "A-002"
- Sequence persists even if stall deleted (no reuse to prevent fraud)

### QrCodeGenerationService  
- `generate(Stall $stall): string`
- Hash: HMAC-SHA256 of "STALL|{id}|{market_code}|{created_at}" with app secret
- Returns verifiable string used for field validation scans

### EnumerationProgressService
- `getMarketProgress(Market $market): array`
- Returns: { total_lines, total_stalls_estimated, stalls_enumerated, 
             stalls_pending, stalls_approved, completion_percentage }

---

## 6. WEB DASHBOARD VIEWS (Blade + Livewire/Alpine)

### Market Management Index
- DataTable: markets with sortable columns
- Filters: LGA dropdown, Zone dropdown, Status pills
- Action buttons: View | Edit | Verify | Delete
- Map view toggle: Leaflet.js showing market boundaries as colored polygons
- "Create Market" modal with map-draw boundary tool

### Market Detail Page
- Header: Market name, code badge, status badge, verification toggle
- Tab 1: Overview (map, address, enumerator assignment)
- Tab 2: Lines/Blocks (table with stall counts, "Add Line" inline form)
- Tab 3: Stalls (full registry with search, filter by line/status)
- Tab 4: Enumeration Progress (progress bars per line, pie chart)
- Tab 5: Audit Log (who created/modified what and when)

### Line Management Inline
- Within Market Detail → Tab 2
- Each line row: name, code, capacity, current count, category tags
- Click to expand: mini stall grid (A-001, A-002...) with color coding:
  - Green: active/approved
  - Yellow: pending verification  
  - Gray: vacant
  - Red: flagged/issue
- Inline "Generate Stalls" button: auto-create stall slots up to capacity

### Stall Verification Queue
- Dedicated page: `/admin/verification-queue`
- Cards showing pending stalls with photo thumbnails, GPS map pin, enumerator name
- Quick actions: Approve (with optional note) | Reject (with reason) | Merge Duplicate
- Bulk select for mass approval

---

## 7. MOBILE API SPECIFIC (For Android Sync)

The POST /api/v1/stalls endpoint must handle:
- Offline-first sync: accept `sync_batch_id`, `client_timestamp` to handle delayed submissions
- Idempotency: if `client_uuid` already exists, return existing stall (prevent duplicates)
- Media handling: accept base64 encoded images with metadata (gps_stamp, date_stamp, device_id)
- Response includes: generated stall_number, qr_code_url, verification_status

---

## 8. SEEDERS & FACTORIES

Create realistic seed data:
- 5 LGAs (Enugu North, Enugu South, Nsukka, Udi, Awgu)
- 3 Markets per LGA with realistic names ("Ogbete Main Market", "Kenya Market")
- 5-10 Lines per Market
- 20-50 Stalls per Line with mixed statuses
- Use Faker for Nigerian names, phone formats

---

## 9. TESTS (PHPUnit)

Write tests for:
- Market creation with valid/invalid GeoJSON
- Geofence enforcement (stall outside boundary fails)
- Stall number auto-generation uniqueness
- QR code verifiability (can be decoded and validated)
- Bulk operations atomicity (all succeed or all fail)
- RBAC: enumerator cannot verify stalls, admin cannot enumerate (403 checks)

---

## Vibe Checklist
✅ Use Laravel 10/11 with API resources for consistent JSON shapes
✅ Use Spatie Laravel Permission for RBAC (roles: super_admin, engis_official, revenue_officer, auditor, field_enumerator)
✅ Use Laravel Scout + Meilisearch for stall search if possible, otherwise Eloquent whereLike
✅ Use Intervention Image for photo watermarking (GPS + date + user metadata stamp)
✅ Use maatwebsite/excel for CSV/Excel export of registry
✅ Keep everything type-hinted, use DTOs for complex request data
✅ Add comprehensive PHPDoc blocks
✅ Make it look clean with Tailwind, not Bootstrap

Build the migrations first, then models, then API controllers with FormRequest validation, 
then the web dashboard views. Test each layer before moving to the next. 
The geofencing and QR generation are critical — get those right.
