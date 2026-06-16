<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Forms;
use App\Models\Order;
use App\Models\ProductVariant;
use Carbon\Carbon;

class TeaOrdersOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '15s';

    public ?string $filter = 'month';
    public ?string $fromDate = null;
    public ?string $toDate = null;

    protected function getFilters(): ?array
    {
        $years = [];

        for ($i = 2024; $i <= 2035; $i++) {
            $years["year_$i"] = "Рік $i";
        }

        return array_merge([
            'today'  => 'За сьогодні',
            'week'   => 'За тиждень',
            'month'  => 'За місяць',
            'year'   => 'За поточний рік',
            'custom' => 'Кастомний період',
        ], $years);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('filter')
                ->options($this->getFilters())
                ->reactive(),

            Forms\Components\DatePicker::make('fromDate')
                ->label('Від')
                ->visible(fn ($get) => $get('filter') === 'custom'),

            Forms\Components\DatePicker::make('toDate')
                ->label('До')
                ->visible(fn ($get) => $get('filter') === 'custom'),
        ];
    }

    public function getDefaultFilter(): ?string
    {
        return 'month';
    }

    protected function getStats(): array
    {
        $filter = $this->filter;

        $startDate = null;
        $endDate = Carbon::now();

        if ($filter === 'today') {
            $startDate = Carbon::now()->startOfDay();
        }

        elseif ($filter === 'week') {
            $startDate = Carbon::now()->subDays(7);
        }

        elseif ($filter === 'month') {
            $startDate = Carbon::now()->startOfMonth();
        }

        elseif ($filter === 'year') {
            $startDate = Carbon::now()->startOfYear();
        }

        elseif (str_starts_with($filter, 'year_')) {
            $year = (int) str_replace('year_', '', $filter);
            $startDate = Carbon::create($year, 1, 1)->startOfYear();
            $endDate = Carbon::create($year, 12, 31)->endOfYear();
        }

        elseif ($filter === 'custom') {
            $startDate = $this->fromDate
                ? Carbon::parse($this->fromDate)
                : Carbon::now()->startOfMonth();

            $endDate = $this->toDate
                ? Carbon::parse($this->toDate)
                : Carbon::now();
        }

        $label = match (true) {
            $filter === 'today' => 'за сьогодні',
            $filter === 'week' => 'за тиждень',
            $filter === 'year' => 'за рік',
            str_starts_with($filter, 'year_') => 'за ' . str_replace('year_', '', $filter) . ' рік',
            default => 'за період',
        };


        $revenue = Order::whereIn('status', ['completed'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        // ===== GROWTH =====
        $thisPeriod = Order::whereIn('status', ['completed'])
            ->whereBetween('created_at', [
                Carbon::now()->subDays(7),
                Carbon::now()
            ])
            ->sum('total_amount');

        $lastPeriod = Order::whereIn('status', ['completed'])
            ->whereBetween('created_at', [
                Carbon::now()->subDays(14),
                Carbon::now()->subDays(7)
            ])
            ->sum('total_amount');

        $growth = $lastPeriod > 0
            ? (($thisPeriod - $lastPeriod) / $lastPeriod) * 100
            : 0;

        // ===== PENDING =====
        $pending = Order::where('status', 'pending')->count();

        // ===== STOCK =====
        $stock = ProductVariant::sum('stock');

        return [
            Stat::make('Доходи ' . $label, number_format($revenue, 2, '.', ' ') . ' грн')
                ->description(($growth >= 0 ? '+' : '') . number_format($growth, 1) . '% динаміка')
                ->descriptionIcon($growth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($growth >= 0 ? 'success' : 'danger'),

            Stat::make('Очікуючі замовлення', $pending)
                ->description('Потребують обробки')
                ->icon('heroicon-o-shopping-bag')
                ->color('warning'),

            Stat::make('Запаси чаю', number_format($stock, 0, '.', ' ') . ' шт')
                ->description('На складі')
                ->icon('heroicon-o-archive-box')
                ->color('primary'),
        ];
    }
}