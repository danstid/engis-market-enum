<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ucfirst($report) }} Report — ENGIS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Figtree', Arial, sans-serif; font-size: 13px; color: #111; background: #fff; padding: 24px; }
        h1 { font-size: 20px; font-weight: 700; color: #0066CC; margin-bottom: 2px; }
        .meta { font-size: 11px; color: #6b7280; margin-bottom: 16px; }
        .stats { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .stat { border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px 14px; min-width: 120px; }
        .stat-label { font-size: 10px; text-transform: uppercase; letter-spacing: .05em; color: #6b7280; }
        .stat-value { font-size: 18px; font-weight: 700; color: #0066CC; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead tr { background: #f3f4f6; }
        th { padding: 8px 10px; text-align: left; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #374151; border-bottom: 2px solid #d1d5db; }
        td { padding: 7px 10px; border-bottom: 1px solid #f3f4f6; color: #374151; }
        tr:last-child td { border-bottom: none; }
        .badge-green { color: #16a34a; font-weight: 600; }
        .badge-red   { color: #dc2626; }
        .badge-yellow{ color: #ca8a04; }
        .footer { margin-top: 24px; font-size: 10px; color: #9ca3af; border-top: 1px solid #f3f4f6; padding-top: 8px; display: flex; justify-content: space-between; }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px;">
    <div>
        <h1>{{ ucfirst($report) }} Report</h1>
        <div class="meta">
            {{ $marketName }}
            @if($year) · {{ $year }} @endif
            @if($from || $to) · {{ $from ?? '—' }} to {{ $to ?? '—' }} @endif
            · Generated {{ now()->format('d M Y, H:i') }}
        </div>
    </div>
    <button onclick="window.print()" class="no-print"
        style="padding:8px 16px;background:#0066CC;color:#fff;border:none;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;">
        🖨 Print
    </button>
</div>

{{-- ── REVENUE ── --}}
@if($report === 'revenue')
<div class="stats">
    <div class="stat"><div class="stat-label">Total Revenue</div><div class="stat-value">₦{{ number_format($stats['total_revenue'], 2) }}</div></div>
    <div class="stat"><div class="stat-label">Total Payments</div><div class="stat-value">{{ number_format($stats['total_payments']) }}</div></div>
    <div class="stat"><div class="stat-label">Online</div><div class="stat-value">₦{{ number_format($stats['online_revenue'], 2) }}</div></div>
    <div class="stat"><div class="stat-label">Offline</div><div class="stat-value">₦{{ number_format($stats['offline_revenue'], 2) }}</div></div>
</div>
<table>
    <thead><tr><th>Market</th><th>Payments</th><th>Total Revenue</th></tr></thead>
    <tbody>
        @forelse($rows as $r)
        <tr>
            <td>{{ $r['market'] }}</td>
            <td>{{ number_format($r['count']) }}</td>
            <td style="font-weight:600;">₦{{ number_format($r['total'], 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="3" style="text-align:center;padding:16px;color:#9ca3af;">No data.</td></tr>
        @endforelse
    </tbody>
</table>
@endif

{{-- ── BILLS ── --}}
@if($report === 'bills')
<div class="stats">
    <div class="stat"><div class="stat-label">Total Bills</div><div class="stat-value">{{ number_format($stats['total']) }}</div></div>
    <div class="stat"><div class="stat-label">Paid</div><div class="stat-value" style="color:#16a34a;">{{ number_format($stats['paid']) }}</div></div>
    <div class="stat"><div class="stat-label">Unpaid</div><div class="stat-value" style="color:#dc2626;">{{ number_format($stats['unpaid']) }}</div></div>
    <div class="stat"><div class="stat-label">Partial</div><div class="stat-value" style="color:#ca8a04;">{{ number_format($stats['partial']) }}</div></div>
    <div class="stat"><div class="stat-label">Overdue</div><div class="stat-value" style="color:#ea580c;">{{ number_format($stats['overdue']) }}</div></div>
    <div class="stat"><div class="stat-label">Total Billed</div><div class="stat-value">₦{{ number_format($stats['billed'], 2) }}</div></div>
    <div class="stat"><div class="stat-label">Collected</div><div class="stat-value">₦{{ number_format($stats['collected'], 2) }}</div></div>
</div>
<table>
    <thead><tr><th>Market</th><th>Total</th><th>Paid</th><th>Billed (₦)</th><th>Collected (₦)</th><th>Rate</th></tr></thead>
    <tbody>
        @forelse($rows as $r)
        <tr>
            <td>{{ $r['market'] }}</td>
            <td>{{ number_format($r['total']) }}</td>
            <td class="badge-green">{{ number_format($r['paid']) }}</td>
            <td>₦{{ number_format($r['billed'], 0) }}</td>
            <td style="font-weight:600;">₦{{ number_format($r['collected'], 0) }}</td>
            <td class="{{ $r['rate'] >= 80 ? 'badge-green' : ($r['rate'] >= 50 ? 'badge-yellow' : 'badge-red') }}">{{ $r['rate'] }}%</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:16px;color:#9ca3af;">No data.</td></tr>
        @endforelse
    </tbody>
</table>
@endif

{{-- ── SHOPS ── --}}
@if($report === 'shops')
<div class="stats">
    <div class="stat"><div class="stat-label">Total Shops</div><div class="stat-value">{{ number_format($stats['total']) }}</div></div>
    <div class="stat"><div class="stat-label">Active</div><div class="stat-value" style="color:#16a34a;">{{ number_format($stats['active']) }}</div></div>
    <div class="stat"><div class="stat-label">Inactive</div><div class="stat-value" style="color:#ca8a04;">{{ number_format($stats['inactive']) }}</div></div>
    <div class="stat"><div class="stat-label">Enumerated</div><div class="stat-value">{{ number_format($stats['enumerated']) }}</div></div>
</div>
<table>
    <thead><tr><th>Market</th><th>Total</th><th>Active</th><th>Enumerated</th><th>Coverage</th></tr></thead>
    <tbody>
        @forelse($rows as $r)
        <tr>
            <td>{{ $r['market'] }}</td>
            <td>{{ number_format($r['total']) }}</td>
            <td class="badge-green">{{ number_format($r['active']) }}</td>
            <td>{{ number_format($r['enumerated']) }}</td>
            <td class="{{ $r['coverage'] >= 80 ? 'badge-green' : ($r['coverage'] >= 50 ? 'badge-yellow' : 'badge-red') }}">{{ $r['coverage'] }}%</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:16px;color:#9ca3af;">No data.</td></tr>
        @endforelse
    </tbody>
</table>
@endif

{{-- ── INSURANCE ── --}}
@if($report === 'insurance')
<div class="stats">
    <div class="stat"><div class="stat-label">Total Policies</div><div class="stat-value">{{ number_format($stats['total']) }}</div></div>
    <div class="stat"><div class="stat-label">Active</div><div class="stat-value" style="color:#16a34a;">{{ number_format($stats['active']) }}</div></div>
    <div class="stat"><div class="stat-label">Expired</div><div class="stat-value" style="color:#dc2626;">{{ number_format($stats['expired']) }}</div></div>
    <div class="stat"><div class="stat-label">Pending</div><div class="stat-value" style="color:#ca8a04;">{{ number_format($stats['pending']) }}</div></div>
    <div class="stat"><div class="stat-label">Active Premium</div><div class="stat-value">₦{{ number_format($stats['total_premium'], 2) }}</div></div>
</div>
<table>
    <thead><tr><th>Market</th><th>Total</th><th>Active</th><th>Active Premium (₦)</th></tr></thead>
    <tbody>
        @forelse($rows as $r)
        <tr>
            <td>{{ $r['market'] }}</td>
            <td>{{ number_format($r['total']) }}</td>
            <td class="badge-green">{{ number_format($r['active']) }}</td>
            <td style="font-weight:600;">₦{{ number_format($r['premium'], 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center;padding:16px;color:#9ca3af;">No data.</td></tr>
        @endforelse
    </tbody>
</table>
@endif

<div class="footer">
    <span>IMERMS — ENGIS Market Management System</span>
    <span>Printed: {{ now()->format('d M Y H:i') }}</span>
</div>

<script>
    // Auto-trigger browser print dialog after page loads
    window.addEventListener('load', () => setTimeout(() => window.print(), 400));
</script>
</body>
</html>
