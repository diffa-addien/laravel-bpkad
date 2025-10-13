<?php

namespace App\Filament\Widgets;

use App\Models\VisitorStat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalVisitors = VisitorStat::count();
        $todayVisitors = VisitorStat::where('visit_date', today())->count();

        return [
            Stat::make('Total Pengunjung Unik', $totalVisitors)
                ->description('Keseluruhan kunjungan sejak awal')
                ->color('success'),
            Stat::make('Pengunjung Hari Ini', $todayVisitors)
                ->description('Kunjungan unik hari ini')
                ->color('info'),
        ];
    }
}