<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InsuranceExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query->with(['shop.market', 'shop.line', 'bill']);
    }

    public function headings(): array
    {
        return [
            'Policy Number', 'Shop Number', 'Owner Name', 'Phone',
            'Market', 'Line', 'Year',
            'Provider', 'Premium (₦)', 'Start Date', 'Expiry Date', 'Status',
        ];
    }

    public function map($record): array
    {
        return [
            $record->policy_number ?? '',
            $record->shop?->shop_number ?? '',
            $record->shop?->owner_name ?? '',
            $record->shop?->owner_phone ?? '',
            $record->shop?->market?->name ?? '',
            $record->shop?->line?->name ?? '',
            $record->year,
            $record->provider_name ?? '',
            number_format($record->amount, 2),
            $record->start_date->format('Y-m-d'),
            $record->expiry_date->format('Y-m-d'),
            strtoupper($record->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
