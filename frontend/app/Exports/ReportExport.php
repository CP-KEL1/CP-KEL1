<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $salesChart;

    public function __construct($salesChart)
    {
        $this->salesChart = $salesChart;
    }

    public function collection(): Collection
    {
        return collect($this->salesChart)->map(function ($sale) {
            return [
                'Tanggal' => $sale['date'],
                'Pendapatan' => $sale['total'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Total Pendapatan (Rp)',
        ];
    }
}
