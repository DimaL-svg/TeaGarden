<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use App\Models\Attribute;
class ProductForm
{
    public static function configure(Form $form): Form
    {
        return $form->schema([
            Grid::make(3)->schema([

                // ================= ЛІВА ЧАСТИНА (2/3) =================
                Grid::make(1)
                    ->schema([

                        Section::make('Основна інформація про чай')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Назва чаю')
                                    ->required()
                                    ->maxLength(255),

                                Textarea::make('description')
                                    ->label('Опис')
                                    ->rows(5),
                            ]),

                        Section::make('Ціни та склад')
                            ->description('Редагування існуючих варіантів фасовки, цін та залишків')
                            ->schema([
                                Repeater::make('variants')
                                    ->relationship('variants')
                                    ->label('Варіанти товару')
                                    ->addable(false) 
                                    ->deletable(false) 
                                    ->reorderable(false) 
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('weight')
                                                ->label('Вага / Об\'єм')
                                                ->placeholder('50г, 100г, 1 шт')
                                                ->required(),

                                            TextInput::make('price')
                                                ->label('Ціна (грн)')
                                                ->numeric()
                                                ->required(),

                                            TextInput::make('stock')
                                                ->label('Залишок')
                                                ->numeric()
                                                ->default(0)
                                                ->required(),
                                        ]),
                                    ]),
                            ]),

                

                    ])
                    ->columnSpan(2), 

                // ================= ПРАВА ЧАСТИНА (1/3) =================
                Section::make('Медіа та Категоризація')
                    ->schema([

                        FileUpload::make('image')
                            ->label('Фото товару')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->imageEditor()
                            ->previewable(true)
                            ->openable()
                            ->downloadable(),

                        Select::make('category_id')
                            ->label('Головна категорія')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        // 🔥 ТВІЙ "КОСТИЛЬ": Жорстко прописаний список, який пише текст у БД
                        Select::make('sub_category')
                            ->label('Підкатегорія / Тип')
                            ->options([
                                'Пуери' => [
                                    'Шу Пуер (Чорний пуер)' => 'Шу Пуер (Чорний пуер)',
                                    'Шен Пуер (Зелений пуер)' => 'Шен Пуер (Зелений пуер)',
                                    'Габа Шу Пуер' => 'Габа Шу Пуер',
                                    'Смола пуера (Ча Гао)' => 'Смола пуера (Ча Гао)',
                                ],
                                'Улуни' => [
                                    'Те Гуань Інь' => 'Те Гуань Інь',
                                    'Да Хун Пао' => 'Да Хун Пао',
                                    'Габа' => 'Габа',
                                    'Молочний улун' => 'Молочний улун',
                                    'Жоу Гуй' => 'Жоу Гуй',
                                    'Дань Цун' => 'Дань Цун',
                                ],
                                'Зелений чай' => [
                                    'Лун Цзин' => 'Лун Цзин',
                                    'Жасміновий' => 'Жасміновий',
                                    'Мао Фен' => 'Мао Фен',
                                    'Бі Ло Чунь' => 'Бі Ло Чунь',
                                ],
                                'Червоний чай' => [
                                    'Дянь Хун' => 'Дянь Хун',
                                    'Лапсанг Сушонг' => 'Лапсанг Сушонг',
                                    'Цзінь Цзюнь Мей' => 'Цзінь Цзюнь Мей',
                                    'Хей Ча' => 'Хей Ча',
                                ],
                                'Білий чай' => [
                                    'Палацові брови' => 'Палацові брови',
                                    'Білий піон' => 'Білий піон',
                                    'Брови старця' => 'Брови старця',
                                    'Срібні голки' => 'Срібні голки',
                                ],
                                'Посуд та Аксесуари' => [
                                    'Заварники для чаю' => 'Заварники для чаю',
                                    'Ісинські чайники' => 'Ісинські чайники',
                                    'Чайні набори' => 'Чайні набори',
                                    'Піали для чаю' => 'Піали для чаю',
                                    'Гайвані' => 'Гайвані',
                                    'Чахаї' => 'Чахаї',
                                    'Чабань' => 'Чабань',
                                    'Чайні фігурки' => 'Чайні фігурки',
                                ],
                            ])
                            ->searchable()
                            ->required(),

                    ])
                    ->columnSpan(1), 
            ]),
        ]);
    }
}