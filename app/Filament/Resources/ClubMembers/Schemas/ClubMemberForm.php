<?php

namespace App\Filament\Resources\ClubMembers\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Illuminate\Support\Facades\Hash;

class ClubMemberForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Дані користувача')
                    ->schema([
                        TextInput::make('name')
                            ->label('Ім\'я')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabledOn('edit') 
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('Телефон')
                            ->tel()
                            ->maxLength(255),

                        Select::make('role')
    ->label('Роль')
    ->options([
        'admin' => 'Адміністратор',
        'user' => 'Користувач',
    ])
    ->default('user')
    ->required()
    ->disabled(fn ($record) => $record !== null && $record->id === auth()->id())
    ->dehydrated(),

                        TextInput::make('password')
                            ->label('Пароль')
                            ->password()
                            ->revealable() 
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255),
                    ])->columns(2)
            ]);
    }
}