<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Головне фото товару
                ImageColumn::make('image')
                    ->label('Фото')
                    ->circular()
                    ->disk('public'),

                // 2. Назва товару
                TextColumn::make('name')
                    ->label('Назва чаю')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // 3. Динамічні ціни чаю з таблиці варіантів (ProductVariant)
                TextColumn::make('variants.price')
                    ->label('Ціни (Вага)')
                    ->state(function ($record) {
                        // Якщо у товару немає варіантів, повертаємо порожнє значення
                        if (!$record->variants || $record->variants->isEmpty()) {
                            return null;
                        }

                        // Мапимо кожен варіант у рядок "Вага: Ціна грн (Склад: X шт)"
                        return $record->variants
                            ->map(function ($variant) {
                                return "{$variant->weight}: {$variant->price} грн";
                            })
                            ->toArray();
                    })
                    ->badge()
                    ->color('success')
                    ->separator(','),

                // 4. Зв'язок з категорією
                TextColumn::make('category.name')
                    ->label('Категорія')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                // 5. Підкатегорія (напр. Шу Пуер, Габа)
                TextColumn::make('sub_category')
                    ->label('Тип/Сорт')
                    ->searchable()
                    ->placeholder('—'),
                

                // 7. Дата створення (прихована за замовчуванням)
                TextColumn::make('created_at')
                    ->label('Додано')
                    ->dateTime('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Тут можна буде додати фільтри за категоріями або сортами
            ])
            ->actions([
                EditAction::make()
                    ->label('Змінити'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}