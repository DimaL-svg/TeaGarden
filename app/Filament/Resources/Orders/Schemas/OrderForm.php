<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;

class OrderForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Дані клієнта')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Ім\'я покупця')
                            ->readOnly(), 

                        TextInput::make('customer_email')
                            ->label('Email')
                            ->readOnly(),

                        TextInput::make('customer_phone')
                            ->label('Телефон')
                            ->readOnly(),
                    ])->columns(3),

                Section::make('Доставка (Нова Пошта)')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        TextInput::make('city_name')
                            ->label('Місто')
                            ->readOnly()
                            ->columnSpan(1),

                        TextInput::make('warehouse_name')
                            ->label('Відділення / Поштомат')
                            ->readOnly()
                            ->columnSpan(1),
                    ])->columns(2),

                Section::make('Товари в замовленні')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->label('')
                            ->addable(false) 
                            ->deletable(false)
                            ->reorderable(false)
                            ->schema([
                                Select::make('product_id')
                                    ->label('Товар')
                                    ->relationship('product', 'name')
                                    ->disabled() 
                                    ->columnSpan(1),

                                Select::make('variant_id')
                                    ->label('Фасовка')
                                    ->relationship('variant', 'weight')
                                    ->disabled()
                                    ->columnSpan(1),

                                TextInput::make('quantity')
                                    ->label('Кількість')
                                    ->readOnly()
                                    ->columnSpan(1),

                                TextInput::make('price')
                                    ->label('Ціна (грн)')
                                    ->readOnly()
                                    ->columnSpan(1),
                            ])
                            ->columns(4),
                    ]),

                Section::make('Фінанси та управління')
                    ->schema([
                        TextInput::make('order_reference')
                            ->label('№ Замовлення')
                            ->readOnly(),

                        TextInput::make('total_amount')
                            ->label('Загальна сума (грн)')
                            ->prefix('₴')
                            ->readOnly(),

                        TextInput::make('tracking_number')
                            ->label('Номер ТТН (Нова Пошта)')
                            ->placeholder('Введіть ТТН після відправки'),

                        Select::make('status')
                            ->label('Статус замовлення')
                            ->options([
                                'pending'   => 'Очікує оплати',
                                'paid'      => 'Оплачено',
                                'shipped'   => 'Відправлено',
                                'completed' => 'Виконано',
                                'canceled'  => 'Скасовано',
                            ])
                            ->required(),
                    ])->columns(2),
            ]);
    }
}