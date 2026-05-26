<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 20px; }
  .header { text-align: center; border-bottom: 2px solid #1a5276; padding-bottom: 12px; margin-bottom: 16px; }
  .header h1 { font-size: 20px; color: #1a5276; margin: 4px 0; }
  .header p { margin: 2px 0; font-size: 11px; color: #555; }
  .receipt-title { text-align: center; font-size: 16px; font-weight: bold; color: #1a5276; margin: 10px 0; letter-spacing: 1px; }
  .receipt-number { text-align: center; font-size: 13px; color: #888; margin-bottom: 16px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  td { padding: 6px 8px; vertical-align: top; }
  .label { font-weight: bold; color: #555; width: 40%; }
  .section-title { background: #1a5276; color: #fff; padding: 5px 8px; font-weight: bold; font-size: 11px; }
  .amount-row td { font-size: 14px; font-weight: bold; }
  .footer { text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 16px; }
  .qr-block { text-align: center; margin: 12px 0; }
  .qr-block img { width: 100px; height: 100px; }
  .qr-block p { font-size: 9px; color: #aaa; margin: 4px 0 0; }
  .status-paid { color: #1e8449; font-weight: bold; }
</style>
</head>
<body>

<div class="header">
  <h1>ENGIS — IMERMS</h1>
  <p>Imo State Market Revenue Management System</p>
  <p>Official Payment Receipt</p>
</div>

<div class="receipt-title">PAYMENT RECEIPT</div>
<div class="receipt-number">{{ $receipt->receipt_number }}</div>

<table>
  <tr><td colspan="2" class="section-title">SHOP DETAILS</td></tr>
  <tr><td class="label">Shop Number</td><td>{{ $shop->shop_number }}</td></tr>
  <tr><td class="label">Owner Name</td><td>{{ $shop->owner_name }}</td></tr>
  <tr><td class="label">Phone</td><td>{{ $shop->owner_phone }}</td></tr>
  <tr><td class="label">Market</td><td>{{ $shop->market?->name }}</td></tr>
  <tr><td class="label">Line</td><td>{{ $shop->line?->name }}</td></tr>
  <tr><td class="label">Category</td><td>{{ $shop->category?->name }}</td></tr>
</table>

<table>
  <tr><td colspan="2" class="section-title">BILL DETAILS</td></tr>
  <tr><td class="label">Bill Number</td><td>{{ $bill->bill_number }}</td></tr>
  <tr><td class="label">Billing Year</td><td>{{ $bill->year }}</td></tr>
  <tr><td class="label">Bill Type</td><td>{{ $bill->billType?->name }}</td></tr>
  <tr><td class="label">Total Bill</td><td>NGN {{ number_format($bill->total_amount, 2) }}</td></tr>
  @if($bill->penalty_amount > 0)
  <tr><td class="label">Penalty</td><td>NGN {{ number_format($bill->penalty_amount, 2) }}</td></tr>
  @endif
  <tr><td class="label">Balance After Payment</td><td>NGN {{ number_format($bill->balance, 2) }}</td></tr>
  <tr><td class="label">Bill Status</td><td class="status-paid">{{ strtoupper($bill->status) }}</td></tr>
</table>

<table>
  <tr><td colspan="2" class="section-title">PAYMENT DETAILS</td></tr>
  <tr class="amount-row"><td class="label">Amount Paid</td><td>NGN {{ number_format($payment->amount, 2) }}</td></tr>
  <tr><td class="label">Payment Method</td><td>{{ strtoupper($payment->payment_method) }}</td></tr>
  <tr><td class="label">Transaction Ref</td><td>{{ $payment->transaction_ref }}</td></tr>
  <tr><td class="label">Date Paid</td><td>{{ $payment->paid_at?->format('d M Y, H:i') }}</td></tr>
  <tr><td class="label">Receipt Date</td><td>{{ $receipt->generated_at?->format('d M Y, H:i') }}</td></tr>
</table>

<div class="qr-block">
  <img src="{{ $qrPng }}" alt="QR Code">
  <p>Scan to verify this receipt</p>
  <p>{{ $verifyUrl }}</p>
</div>

<div class="footer">
  This is a computer-generated receipt and is valid without a signature.<br>
  For enquiries, contact your market office or visit imerms.gov.ng
</div>

</body>
</html>
