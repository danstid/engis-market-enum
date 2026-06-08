<?php

namespace App\Exports;

use App\Models\Shop;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ShopsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query->with(['market', 'line', 'category']);
    }

    public function headings(): array
    {
        return [
            'Shop Number', 'Owner Name', 'Phone', 'Email',
            'Business Name', 'Market', 'Line', 'Category',
            'Length (m)', 'Width (m)', 'Floor Area (m²)',
            'Status', 'Enumeration Date', 'Registered',
        ];
    }

    public function map($shop): array
    {
        return [
            $shop->shop_number,
            $shop->owner_name,
            $shop->owner_phone,
            $shop->owner_email ?? '',
            $shop->business_name ?? '',
            $shop->market?->name ?? '',
            $shop->line?->name ?? '',
            $shop->category?->name ?? '',
            $shop->dimensions_length,
            $shop->dimensions_width,
            $shop->floor_area,
            strtoupper($shop->status),
            $shop->enumeration_date?->format('Y-m-d') ?? '',
            $shop->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
