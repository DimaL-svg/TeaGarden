<?php

namespace App\Filament\Resources\ClubMembers;

use App\Models\User;
use Filament\Resources\Resource;
use Filament\Forms\Form; // 🔥 Використовуємо суворо Form замість Schema
use Filament\Tables\Table;

class ClubMemberResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Користувачі';
    protected static ?string $pluralModelLabel = 'Користувачі';
    protected static ?string $modelLabel = 'Користувачі';

    // 🔥 Рідний, чистий тип ?string, якого вимагає трійка
    protected static ?string $navigationGroup = 'Користувачі';
    protected static ?int $navigationSort = 2;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return \App\Filament\Resources\ClubMembers\Schemas\ClubMemberForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return \App\Filament\Resources\ClubMembers\Tables\ClubMembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClubMembers::route('/'),
            'create' => Pages\CreateClubMember::route('/create'),
            'edit' => Pages\EditClubMember::route('/{record}/edit'),
        ];
    }
}