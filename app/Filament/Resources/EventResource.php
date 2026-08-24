<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers\ImagesRelationManager;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?string $modelLabel = 'Мероприятие';
    protected static ?string $pluralModelLabel = 'Мероприятия';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Основное')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('price')
                    ->label('Цена (₽)')
                    ->numeric()
                    ->required()
                    ->default(0)
                    ->minValue(0)
                    ->prefix('От')
                    ->helperText('На сайте отображается как «От … ₽». Укажите минимальную цену.'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Опубликовано')
                    ->helperText('Общий выключатель услуги — выключите, чтобы убрать её отовсюду (и с сайта, и с кассы ресепшена).')
                    ->default(true),

                Forms\Components\Toggle::make('show_on_site')
                    ->label('Показывать на сайте')
                    ->helperText('Выключите для услуг, которые продаются только на кассе ресепшена (вход, экскурсовод и т.п.) — на сайте для онлайн-брони показываться не будет, но останется доступна на кассе.')
                    ->default(true),

                Forms\Components\TextInput::make('order')
                    ->label('Порядок')
                    ->numeric()
                    ->helperText('Заполнится автоматически. Можно изменить вручную или перетаскиванием в таблице.')
                    ->required()
                    ->default(fn () => (int) (Event::max('order') ?? 0) + 1),
            ])->columns(2),

            Forms\Components\Section::make('Описание')->schema([
                Forms\Components\Textarea::make('short_description')
                    ->label('Короткое описание')
                    ->rows(3)
                    ->maxLength(500)
                    ->required(),

                Forms\Components\RichEditor::make('full_description')
                    ->label('Полное описание')
                    ->toolbarButtons([
                        'bold', 'italic', 'underline', 'strike',
                        'h2', 'h3',
                        'bulletList', 'orderedList',
                        'blockquote', 'link', 'undo', 'redo',
                    ])
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Главное фото')->schema([
                Forms\Components\FileUpload::make('image')
                    ->label('Изображение')
                    ->image()
                    ->disk('public')
                    ->directory('events')
                    ->imageEditor()
                    ->imagePreviewHeight('220')
                    ->maxSize(5120),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Фото')
                    ->disk('public')
                    ->circular()
                    ->size(48),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Цена')
                    ->money('RUB', divideBy: 1)
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Активно')
                    ->boolean(),

                Tables\Columns\IconColumn::make('show_on_site')
                    ->label('На сайте')
                    ->boolean(),

                Tables\Columns\TextColumn::make('order')
                    ->label('№')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Активно'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit'   => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
