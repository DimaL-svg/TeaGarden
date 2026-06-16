<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\ProductVariant;

class LowStockAlerts extends Widget
{
protected static ?int $sort = 3;
    protected int | array | string $columnSpan = 'full';

    protected static string $view = 'filament.widgets.low-stock-alerts';

    public function getLowStockProducts()
    {
        return ProductVariant::with('product')
            ->where('stock', '<=', 10) 
            ->orderBy('stock', 'ASC')   
            ->get();
    }
}