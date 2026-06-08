# Dashboard Blade View — Build Tracker

## File: `resources/views/livewire/admin/dashboard.blade.php`

---

## Progress

| # | Section | Status |
|---|---------|--------|
| 1 | Page shell — `@section('page-title')` + outer wrapper | ✅ Done |
| 2 | Date Range Filter bar — presets + custom date inputs | ✅ Done |
| 3 | KPI Stat Cards (6 cards: Revenue, Outstanding, Collection Rate, Shops, Enumerators, Insurance) | ✅ Done |
| 4 | Chart Row 1 — Monthly Revenue Trend (line) + Revenue by Market (bar) | ✅ Done |
| 5 | Chart Row 2 — Revenue by Category (pie) + Payment Method Distribution (doughnut) | ✅ Done |
| 6 | Chart Row 3 — Enumeration Progress by Market (horizontal bar) + Bill Status Breakdown (stacked bar) | ✅ Done |
| 7 | Geospatial Heatmap — Leaflet map with layer toggle (All / Active / Overdue) | ✅ Done |
| 8 | Activity Feed — Latest Payments tab | ✅ Done |
| 9 | Activity Feed — Latest Enumerations tab | ✅ Done |
| 10 | Activity Feed — Latest SMS tab | ✅ Done |
| 11 | Chart.js initialisation script — all 6 charts wired to Livewire computed data | ✅ Done |
| 12 | Leaflet + leaflet-heat initialisation script — heatmap + layer toggle logic | ✅ Done |

---

## Section Details

### 1 — Page Shell
- `@section('page-title', 'Dashboard')`
- Single root `<div>` with Alpine toast listener (reuse pattern from bills)
- Page heading: "Analytics Dashboard" + last-updated timestamp

### 2 — Date Range Filter Bar
- Pill button group: Today | This Week | This Month | This Quarter | This Year | Custom
- Active preset highlighted in `engis` colour
- Custom: two date inputs (From / To) shown only when preset = 'custom'
- `wire:model.live` on all inputs, `wire:click` on preset buttons
- Triggers Livewire re-render → charts re-initialise via `@this.on('updated')`

### 3 — KPI Stat Cards
- 6 cards in a responsive grid: `grid-cols-2 sm:grid-cols-3 xl:grid-cols-6`
- Each card: icon, label, large value, trend badge (↑ green / ↓ red), sub-label
- Colour-coded icon backgrounds per card (engis, yellow, green, blue, purple, emerald)
- Uses `$this->kpis` computed array

### 4 — Chart Row 1
- 2-column grid (`lg:grid-cols-2`)
- Left: Monthly Revenue Trend — `<canvas id="chartMonthlyRevenue">` — line chart, filled, engis colour
- Right: Revenue by Market — `<canvas id="chartRevenueByMarket">` — vertical bar chart

### 5 — Chart Row 2
- 2-column grid (`lg:grid-cols-2`)
- Left: Revenue by Category — `<canvas id="chartRevenueByCategory">` — pie chart
- Right: Payment Method Distribution — `<canvas id="chartPaymentMethods">` — doughnut chart

### 6 — Chart Row 3
- 2-column grid (`lg:grid-cols-2`)
- Left: Enumeration by Market — `<canvas id="chartEnumeration">` — horizontal bar (`indexAxis: 'y'`)
- Right: Bill Status Breakdown — `<canvas id="chartBillStatus">` — stacked bar (paid/unpaid/partial/overdue/waived/cancelled)

### 7 — Geospatial Heatmap
- Full-width card, map height `h-96`
- `<div id="dashMap">` — Leaflet map centred on Enugu (6.4698, 7.5093), zoom 13
- Leaflet.heat plugin for heatmap layer
- Layer toggle buttons: All Shops | Active Only | Overdue Bills
- `wire:click="$set('heatmapLayer', 'all|active|overdue')"` → JS re-fetches `/api/dashboard/heatmap?layer=X`
- Click on map area → Livewire drill-down (future hook, placeholder for now)

### 8 — Activity Feed: Latest Payments
- Tab panel inside a 3-tab card (Payments | Enumerations | SMS)
- List of 8 rows: shop number, owner name, amount (bold green), method badge, time ago
- Uses `$this->recentPayments` computed array

### 9 — Activity Feed: Latest Enumerations
- List of 8 rows: shop number, owner, enumerator name, market, time ago
- Uses `$this->recentEnumerations` computed array

### 10 — Activity Feed: Latest SMS
- List of 8 rows: recipient phone, event type badge, status badge (sent/failed), time ago
- Uses `$this->recentSms` computed array

### 11 — Chart.js Init Script
- CDN: `https://cdn.jsdelivr.net/npm/chart.js`
- All 6 charts initialised in a single `<script>` block
- `document.addEventListener('livewire:updated', reinitCharts)` to re-draw on filter change
- Shared colour palette array for consistency
- Each chart destroys previous instance before re-creating (avoid canvas reuse error)

### 12 — Leaflet Init Script
- CDN: Leaflet CSS + JS + leaflet-heat plugin
- Map initialised after DOM ready
- `fetchHeatmap(layer)` function: calls `/api/dashboard/heatmap?layer=X` with CSRF/Bearer token, updates heat layer
- Layer toggle buttons call `fetchHeatmap()` with the selected layer
- `window.addEventListener('livewire:updated', () => map.invalidateSize())` to handle layout shifts

---

## Build Order
Build sections 1 → 12 sequentially, confirm each before moving on.

## Notes
- Chart.js and Leaflet loaded via CDN in the blade (no npm install needed)
- All Livewire `wire:` directives use Livewire 3 syntax
- Alpine.js used for tab switching in activity feed
- Tailwind dark mode classes on all elements
- No inline styles — Tailwind only
- Charts use `engis` brand colours where possible
