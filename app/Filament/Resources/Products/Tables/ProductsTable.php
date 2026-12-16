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
                ImageColumn::make('image')
                    ->label('Фото')
                    ->circular()
                    ->disk('public'),

                TextColumn::make('name')
                    ->label('Назва чаю')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('variants.price')
                    ->label('Ціни (Вага)')
                    ->state(function ($record) {
                        if (!$record->variants || $record->variants->isEmpty()) {
                            return null;
                        }

                        return $record->variants
                            ->map(function ($variant) {
                                return "{$variant->weight}: {$variant->price} грн";
                            })
                            ->toArray();
                    })
                    ->badge()
                    ->color('success')
                    ->separator(','),

                TextColumn::make('category.name')
                    ->label('Категорія')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('sub_category')
                    ->label('Тип/Сорт')
                    ->searchable()
                    ->placeholder('—'),
                
                TextColumn::make('created_at')
                    ->label('Додано')
                    ->dateTime('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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