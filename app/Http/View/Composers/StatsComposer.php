<?php

namespace App\Http\View\Composers;

use App\Models\VisitorStat;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatsComposer
{
    public function compose(View $view)
    {
        // Data Total Pengunjung
        $totalVisitors = VisitorStat::count();

        // Data untuk Chart
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        $data = VisitorStat::query()
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->groupBy('visit_date')
            ->select(DB::raw('DATE(visit_date) as date'), DB::raw('COUNT(*) as count'))
            ->pluck('count', 'date');

        $chartLabels = [];
        $chartValues = [];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $chartLabels[] = $date->format('d');
            $chartValues[] = $data[$date->format('Y-m-d')] ?? 0;
        }

        $view->with('totalVisitors', $totalVisitors)
             ->with('visitorChartLabels', json_encode($chartLabels))
             ->with('visitorChartValues', json_encode($chartValues));
    }
}