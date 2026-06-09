<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RevenueExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query->with(['bill.shop.market', 'bill.billType', 'collectedBy', 'paidBy']);
    }

    public function headings(): array
    {
        return [
            'Reference', 'Shop Number', 'Owner Name', 'Phone',
            'Market', 'Bill Type', 'Year',
            'Amount (₦)', 'Method', 'Channel', 'Status',
            'Paid At', 'Recorded By', 'Gateway Ref',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->transaction_ref,
            $payment->bill?->shop?->shop_number ?? '',
            $payment->bill?->shop?->owner_name ?? '',
            $payment->bill?->shop?->owner_phone ?? '',
            $payment->bill?->shop?->market?->name ?? '',
            $payment->bill?->billType?->name ?? '',
            $payment->bill?->year ?? '',
            number_format($payment->amount, 2),
            ucfirst($payment->payment_method),
            ucfirst($payment->payment_channel),
            strtoupper($payment->status),
            $payment->paid_at?->format('Y-m-d H:i') ?? '',
            $payment->collectedBy?->name ?? $payment->paidBy?->name ?? '',
            $payment->gateway_ref ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
