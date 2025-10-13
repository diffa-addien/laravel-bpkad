<?php

namespace App\Filament\Widgets;

use App\Models\VisitorStat;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VisitorChart extends ChartWidget
{
    protected static ?string $heading = 'Pengunjung Bulan Ini';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        
        $data = VisitorStat::query()
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->groupBy('visit_date')
            ->select(DB::raw('DATE(visit_date) as date'), DB::raw('COUNT(*) as count'))
            ->pluck('count', 'date');

        $labels = [];
        $values = [];
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $labels[] = $date->format('d M');
            $values[] = $data[$date->format('Y-m-d')] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pengunjung',
                    'data' => $values,
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#36A2EB',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}