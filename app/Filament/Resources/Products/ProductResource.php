<?php

namespace App\Filament\Resources\Products;

use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\Products\Pages;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'Товари';
    protected static ?string $pluralModelLabel = 'Товари';
    protected static ?string $modelLabel = 'Товар';

    protected static ?string $navigationGroup = 'Управління каталогом';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return \App\Filament\Resources\Products\Schemas\ProductForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return \App\Filament\Resources\Products\Tables\ProductsTable::configure($table);
    }

    // 🔥 ЛОГІКА ЗБЕРЕЖЕННЯ АТРИБУТІВ
    public static function afterCreate($record, array $data): void
    {
        static::syncAttributes($record, $data);
    }

    public static function afterUpdate($record, array $data): void
    {
        static::syncAttributes($record, $data);
    }

    protected static function syncAttributes(Product $record, array $data): void
    {
        if (isset($data['attributes'])) {
            $syncData = [];
            foreach ($data['attributes'] as $item) {
                // attribute_id — це ключ, value — це значення з півота
                $syncData[$item['attribute_id']] = ['value' => $item['value']];
            }
            // Синхронізуємо зв'язок Many-to-Many
            $record->attributes()->sync($syncData);
        } else {
            // Якщо масив порожній, видаляємо всі характеристики
            $record->attributes()->sync([]);
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}