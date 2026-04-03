<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;
use App\Models\Pemesanan;

class PesananLineChart extends LineChartWidget
{
    protected static ?string $heading = 'Tren Pemesanan';

    protected function getData(): array
    {
        $data = Pemesanan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pesanan',
                    'data' => array_values($data),
                    'borderColor' => '#3b82f6', // garis biru
                    'backgroundColor' => 'rgba(59,130,246,0.2)', // area transparan
                    'tension' => 0.4, // garis melengkung (smooth)
                    'fill' => true,   // isi area di bawah garis
                ],
            ],
            'labels' => array_map(
                fn ($bulan) => date('F', mktime(0, 0, 0, $bulan, 10)),
                array_keys($data)
            ),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'labels' => [
                        'color' => '#374151',
                        'font' => [
                            'size' => 14,
                            'weight' => 'bold',
                        ],
                    ],
                ],
            ],
        ];
    }
}
