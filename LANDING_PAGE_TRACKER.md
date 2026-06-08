# Landing Page — Build Tracker

## File: `resources/views/welcome.blade.php`

---

## Progress

| # | Section | Status |
|---|---------|--------|
| 1 | Page shell — HTML head, meta, Vite assets, Alpine/dark mode init | ✅ Done |
| 2 | Navbar — logo, nav links, Login + Go to Dashboard buttons | ✅ Done |
| 3 | Hero — headline, subheadline, CTA buttons, hero illustration/badge | ✅ Done |
| 4 | Stats bar — Total Markets, Shops Enumerated, Bills Generated, Revenue Collected | ✅ Done |
| 5 | Features Grid — 6 feature cards (Enumeration, Billing, Payments, GIS, Reports, SMS) | ✅ Done |
| 6 | How It Works — 3-step process (Enumerate → Bill → Collect) | ✅ Done |
| 7 | Modules Showcase — tabbed preview of key admin modules | ✅ Done |
| 8 | Testimonials / Quotes — 3 cards from market authority staff | ✅ Done |
| 9 | CTA Banner — "Ready to digitise your market?" + Login button | ✅ Done |
| 10 | Footer — logo, links, copyright | ✅ Done |

---

## Section Details

### 1 — Page Shell
- Full standalone HTML (no `@extends`, no layout)
- `<meta>` tags: charset, viewport, CSRF, OG title/description
- Figtree font from bunny.net
- `@vite(['resources/css/app.css', 'resources/js/app.js'])`
- Alpine dark mode via `x-data` on `<html>` — reads `localStorage.darkMode`
- Dark mode toggle button in navbar
- Smooth scroll CSS

### 2 — Navbar
- Fixed top, blur backdrop (`backdrop-blur-md`)
- Left: ENGIS logo mark + "IMERMS" wordmark
- Centre: nav links — Features, How It Works, Modules (smooth scroll anchors)
- Right: dark mode toggle + Login button + (if auth) "Go to Dashboard" button
- Mobile: hamburger menu with Alpine `x-show` drawer
- Scrolled state: adds shadow + solid bg

### 3 — Hero Section
- Full-height (`min-h-screen`) with `engis` gradient background
- Large headline: "Digitising Market Governance in Nigeria"
- Subheadline: brief description of IMERMS purpose
- Two CTA buttons: "Get Started" (→ login) + "Learn More" (→ features anchor)
- Floating badge: "Powered by ENGIS GIS Platform"
- Background: subtle grid pattern or map-dot SVG decoration
- Dark mode aware

### 4 — Stats Bar
- Full-width band, `engis-900` bg (dark) / white (light)
- 4 animated counters (Alpine `x-intersect` or CSS):
  - Markets Managed
  - Shops Enumerated
  - Bills Generated
  - Revenue Collected (₦)
- Each stat: large number + label + icon

### 5 — Features Grid
- Section heading: "Everything you need to manage formal markets"
- 6 cards in `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`
- Each card: icon, title, description
  1. Shop Enumeration — GPS, QR codes, photo capture
  2. Automated Billing — dimension-based rent, bulk generation
  3. Payment Collection — Paystack, Flutterwave, cash
  4. GIS Mapping — spatial shop registry, heatmaps
  5. Reports & Exports — Excel, PDF receipts, audit trail
  6. SMS Notifications — bill reminders, payment receipts

### 6 — How It Works
- Section heading: "Simple 3-step process"
- Horizontal stepper (desktop) / vertical (mobile):
  1. Enumerate — field agents register shops with GPS + QR
  2. Generate Bills — bulk wizard creates bills per market/category/year
  3. Collect & Track — payments recorded, receipts issued, reports generated
- Each step: number circle, title, description, icon

### 7 — Modules Showcase
- Section heading: "A complete admin platform"
- Alpine tab switcher: Dashboard | Bills | Shops | Payments | Reports
- Each tab shows a styled mock screenshot card (Tailwind-drawn UI preview, no real images needed)
- Subtle shadow + border on the preview card

### 8 — Testimonials
- Section heading: "Trusted by market authorities"
- 3 quote cards in a grid
- Each card: quote text, avatar initials, name, role, market name
- `engis-50` bg with left border accent

### 9 — CTA Banner
- Full-width `engis-600` bg section
- Headline: "Ready to digitise your market operations?"
- Subtext: "Join market authorities already using IMERMS"
- Button: "Login to Dashboard" → `route('login')`
- Dark/light aware

### 10 — Footer
- 3-column grid: Brand + tagline | Quick Links | Contact/Support
- Bottom bar: copyright + "Built by ENGIS"
- Dark bg (`gray-900`) always

---

## Build Order
Build sections 1 → 10 sequentially, confirm each before moving on.

## Notes
- Standalone blade — no `@extends`, no Livewire components
- Tailwind only — no inline styles
- Alpine.js for dark mode toggle, mobile menu, tab switcher, scroll effects
- All links use `route()` helpers where applicable
- Fully responsive: mobile-first
- Dark mode supported on all sections
