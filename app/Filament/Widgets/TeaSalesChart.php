<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TeaSalesChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected static ?string $heading = 'Щотижневі продажі чаю';
    protected static ?string $pollingInterval = '30s';
    protected static ?string $maxHeight = '300px';
    protected int | array | string $columnSpan = 'full'; 

    protected function getData(): array
    {
        $salesData = Order::whereIn('status', [ 'completed'])
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->translatedFormat('D'); 
            $data[] = $salesData[$date] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Продажі чаю (грн)',
                    'data' => $data,
                    'borderColor' => '#10b981', 
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)', 
                    'fill' => 'start',
                    'tension' => 0.4, 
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