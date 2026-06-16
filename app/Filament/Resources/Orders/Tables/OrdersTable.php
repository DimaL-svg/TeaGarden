<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_reference')
                    ->label('№ Замовлення')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('customer_name')
                    ->label('Клієнт')
                    ->searchable()
                    ->description(fn (Order $record): string => $record->customer_phone ?? ''), 

                TextColumn::make('warehouse_name')
                    ->label('Відділення / Поштомат')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('city_name')
                    ->label('Місто доставки')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('tracking_number')
                    ->label('ТТН')
                    ->searchable()
                    ->copyable() 
                    ->copyMessage('ТТН скопійовано!'),

                TextColumn::make('total_amount')
                    ->label('Сума')
                    ->money('UAH', locale: 'uk') 
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending'   => 'Очікує оплати',
                        'paid'      => 'Оплачено',
                        'shipped'   => 'Відправлено',
                        'completed' => 'Виконано',
                        'canceled'  => 'Скасовано',
                        default     => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'paid'      => 'primary',
                        'shipped'   => 'success',
                        'completed' => 'info',
                        'canceled'  => 'danger',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Створено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc') 
            
            // 🔥 Рядки повністю неклікабельні
            ->recordUrl(null)
            
            ->filters([
                //
            ])
            ->actions([
                // Кнопку перегляду повністю прибрано

                Action::make('ship')
                    ->label('Відправити')
                    ->icon('heroicon-o-truck')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Згенерувати ТТН?')
                    ->modalDescription('Після підтвердження статус зміниться на "Відправлено".')
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => 'shipped',
                            'tracking_number' => Order::generateFakeTtn(), 
                        ]);

                        Notification::make()
                            ->title('ТТН створено: ' . $record->tracking_number)
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Order $record) => $record->status === 'paid'),

                Action::make('complete')
                    ->label('Виконано')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Закрити замовлення?')
                    ->modalDescription('Підтвердіть, що клієнт отримав посилку.')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'completed']);
                        
                        Notification::make()
                            ->title('Замовлення завершено')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Order $record) => $record->status === 'shipped'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}