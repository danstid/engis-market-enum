<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BillsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query->with(['shop.market', 'shop.line', 'shop.category', 'billType']);
    }

    public function headings(): array
    {
        return [
            'Bill Number', 'Shop Number', 'Owner Name', 'Phone',
            'Market', 'Line', 'Category', 'Bill Type',
            'Year', 'Amount (₦)', 'Penalty (₦)', 'Total (₦)',
            'Amount Paid (₦)', 'Balance (₦)', 'Status',
            'Due Date', 'Paid At', 'Generated',
        ];
    }

    public function map($bill): array
    {
        return [
            $bill->bill_number,
            $bill->shop?->shop_number ?? '',
            $bill->shop?->owner_name ?? '',
            $bill->shop?->owner_phone ?? '',
            $bill->shop?->market?->name ?? '',
            $bill->shop?->line?->name ?? '',
            $bill->shop?->category?->name ?? '',
            $bill->billType?->name ?? '',
            $bill->year,
            number_format($bill->amount, 2),
            number_format($bill->penalty_amount, 2),
            number_format($bill->total_amount, 2),
            number_format($bill->amount_paid, 2),
            number_format($bill->balance, 2),
            strtoupper($bill->status),
            $bill->due_date?->format('Y-m-d') ?? '',
            $bill->paid_at?->format('Y-m-d H:i') ?? '',
            $bill->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
