<?php

namespace App\Filament\Resources\Orders;

use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Forms\Form; 
use Filament\Tables\Table;

class OrderResource extends Resource
{
    public static function canCreate(): bool
    {
        return false;
    }
    protected static ?string $model = Order::class;

    protected static ?string $navigationLabel = 'Замовлення';
    protected static ?string $pluralModelLabel = 'Замовлення';
    protected static ?string $modelLabel = 'Замовлення';
    protected static ?string $recordTitleAttribute = 'id';


    protected static ?string $navigationGroup = 'Логістика та продажі';
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    public static function form(Form $form): Form
    {
        return \App\Filament\Resources\Orders\Schemas\OrderForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return \App\Filament\Resources\Orders\Tables\OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}