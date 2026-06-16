<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Заголовок')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true) // Спрацьовує, коли перемикаєшся на інше поле
                    ->afterStateUpdated(function (Set $set, $state) {
                        // Автоматично генеруємо slug. Оскільки заголовок українською, 
                        // використовуємо Str::slug, який підтримує кодування
                        $set('slug', Str::slug($state, '-', 'uk'));
                    }),

                TextInput::make('slug')
                    ->label('Посилання (Slug)')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true) // Захист від однакових посилань
                    ->helperText('Генерується автоматично з заголовка, але можна відредагувати'),

                Select::make('tag')
                    ->label('Тег')
                    ->options(function () {
                        return Article::pluck('tag', 'tag')
                            ->filter()
                            ->toArray();
                    })
                    ->searchable()
                    ->createOptionUsing(function (string $data) {
                        return $data;
                    })
                    ->required(),

                FileUpload::make('image')
                    ->label('Обкладинка')
                    ->image()
                    ->disk('public')
                    ->directory('articles'),

                TextInput::make('excerpt')
                    ->label('Короткий опис (Excerpt)')
                    ->maxLength(255)
                    ->columnSpanFull(),

                RichEditor::make('content')
                    ->label('Контент')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Опубліковано')
                    ->default(true)
                    ->required(),
            ]);
    }
}