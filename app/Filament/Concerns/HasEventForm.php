<?php

namespace App\Filament\Concerns;

use App\Models\Event;
use Filament\Forms;
use Filament\Tables;

/**
 * Общая форма/таблица услуги (Event) — используется и «Мероприятиями»
 * (главная страница сайта), и «Услугами ресепшена» (касса). Это один и тот
 * же Event с двумя независимыми флагами видимости (show_on_site,
 * show_on_reception); разные Resource-классы лишь по-разному фильтруют
 * список (см. getEloquentQuery()) и по-разному подставляют дефолты для
 * этих флагов при создании новой записи из своего раздела.
 */
trait HasEventForm
{
    /**
     * @return array<\Filament\Forms\Components\Component>
     */
    protected static function eventFormSchema(bool $defaultShowOnSite = true, bool $defaultShowOnReception = true): array
    {
        return [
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
                    ->helperText('Онлайн-бронирование на главной странице сайта.')
                    ->default($defaultShowOnSite),

                Forms\Components\Toggle::make('show_on_reception')
                    ->label('Показывать на кассе ресепшена')
                    ->helperText('Доступна для выбора в кассе на /reception.')
                    ->default($defaultShowOnReception),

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
        ];
    }

    /**
     * @return array<\Filament\Tables\Columns\Column>
     */
    protected static function eventTableColumns(): array
    {
        return [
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

            Tables\Columns\IconColumn::make('show_on_reception')
                ->label('На кассе')
                ->boolean(),

            Tables\Columns\TextColumn::make('order')
                ->label('№')
                ->sortable(),
        ];
    }
}
