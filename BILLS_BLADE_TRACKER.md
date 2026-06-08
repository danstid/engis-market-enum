# Bills Blade View — Build Tracker

## File: `resources/views/livewire/admin/bills/index.blade.php`

---

## Progress

| # | Section | Status |
|---|---------|--------|
| 1 | Page shell — stat cards + panel toggle + toast | ✅ Done |
| 2 | Wizard — Step indicator | ✅ Done |
| 3 | Wizard — Step 1: Select Criteria | ✅ Done |
| 4 | Wizard — Step 2: Review & Configure | ✅ Done |
| 5 | Wizard — Step 3: Confirm & Generate + Progress bar | ✅ Done |
| 6 | Bills Table — Toolbar + Filters + Bulk bar | ✅ Done |
| 7 | Bills Table — Table columns + rows + pagination | ✅ Done |
| 8 | Bill Detail Modal | ✅ Done |
| 9 | Edit Bill Modal | ✅ Done |
| 10 | Delete Confirm Modal | ✅ Done |
| 11 | SMS Confirm Modal | ✅ Done |

---

## Section Details

### 1 — Page Shell
- `@section('page-title', 'Bills Management')`
- 5 stat cards: Total Bills, Unpaid, Partial, Paid, Overdue
- 2 amount cards: Total Billed (₦), Total Collected (₦)
- Panel toggle: [Bills Table] [Generate Bills]
- Alpine toast listener for `notify` events

### 2 — Wizard Step Indicator
- 3 steps: Select Criteria → Review & Configure → Confirm & Generate
- Active step highlighted, completed steps checked
- Connected by line

### 3 — Wizard Step 1
- Markets: checkbox list (multi-select)
- Lines: cascading checkbox list (loads on market select)
- Categories: checkbox list (multi-select)
- Year: dropdown (2020–next year)
- Bill Type: dropdown
- Due Date: date input
- Penalty %: number input
- Preview count badge: "X shops will be billed"
- [Next →] button

### 4 — Wizard Step 2
- Table: Shop # | Owner | Market | Line | Category | Amount (editable)
- Each amount row bound to `wiz_overrides[shop_id]`
- Footer: Total shops count + Total amount sum
- [← Back] [Confirm & Continue →] buttons

### 5 — Wizard Step 3
- Summary card: Year, Bill Type, Due Date, Total Shops, Total Amount
- [← Back] [🚀 Generate Bills] dispatch button
- Progress section (wire:poll.2000ms when wiz_processing):
  - Progress bar (percentage)
  - Stats row: Processed | Created | Skipped | Failed
  - Error accordion (if failed_count > 0)
- Completion section (when batch done):
  - Success/failure summary with icons
  - [View Bills] → panel = 'table'
  - [Start New] → resetWizard()

### 6 — Bills Table Toolbar
- Search input (wire:model.live.debounce.300ms)
- Market dropdown filter
- Status dropdown filter (unpaid/partial/paid/overdue/waived/cancelled)
- Year dropdown filter
- Bill Type dropdown filter
- Date range: From / To
- [Export] button
- [Generate Bills] shortcut button

### 7 — Bills Table
- Checkbox column (select all + individual)
- Bulk action bar (shown when selected.length > 0):
  - Mark as Paid | Send Reminders | Export | Delete
- Columns: Bill # | Shop | Owner | Market | Year | Amount | Penalty | Total | Paid | Balance | Status | Due Date | Actions
- Sortable columns with direction indicator
- Status badges (color-coded)
- Actions: View | Edit | SMS | Delete
- Pagination + per-page selector (25/50/100)

### 8 — Bill Detail Modal
- Full-width slide-over or centered modal
- Shop info card
- Bill breakdown table
- Payment status + paid_at
- Payment history table (if payments exist)
- Audit trail (last 10 entries)
- Quick actions: Edit | SMS | Receipt

### 9 — Edit Bill Modal
- Amount input
- Due date picker
- Reason textarea (required)
- [Save] [Cancel]

### 10 — Delete Confirm Modal
- Warning icon + message
- Bill number shown
- [Delete] [Cancel]

### 11 — SMS Confirm Modal
- Owner name + phone shown
- Message preview
- [Send SMS] [Cancel]

---

## Build Order
Build sections 1 → 11 sequentially.
Each section is confirmed complete before moving to the next.

## Notes
- All Livewire wire: directives use Livewire 4 syntax
- Alpine.js used for local UI state (modals open/close, toast)
- Tailwind dark mode classes included on all elements
- No inline styles — Tailwind only
