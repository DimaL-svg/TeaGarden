<?php

namespace App\Filament\Resources\Articles;

use App\Models\Article;
use Filament\Resources\Resource;
use Filament\Forms\Form; 
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationLabel = 'Часопис';
    protected static ?string $pluralModelLabel = 'Статті';
    protected static ?string $modelLabel = 'Стаття';

    // 🔥 Сувора типізація Filament v3 (?string) замість v5
    protected static ?string $navigationGroup = 'Вміст';
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return \App\Filament\Resources\Articles\Schemas\ArticleForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return \App\Filament\Resources\Articles\Tables\ArticlesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}