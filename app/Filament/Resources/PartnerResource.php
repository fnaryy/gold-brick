<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Models\Partner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * «Партнёры» — карточки в плашке «Наши партнёры» внизу главной страницы.
 * Логотип загружается здесь; название, описание и ссылки на ВК/сайт тоже.
 */
class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?string $modelLabel = 'Партнёр';
    protected static ?string $pluralModelLabel = 'Партнёры';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Основное')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),

                Forms\Components\FileUpload::make('logo')
                    ->label('Логотип')
                    ->image()
                    ->disk('public')
                    ->directory('partners')
                    ->imageEditor()
                    ->imagePreviewHeight('160')
                    ->maxSize(5120)
                    ->helperText('Квадратное изображение смотрится лучше всего — в списке партнёров логотип показывается в квадратной плашке.'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Показывать на сайте')
                    ->default(true),

                Forms\Components\TextInput::make('order')
                    ->label('Порядок')
                    ->numeric()
                    ->helperText('Заполнится автоматически. Можно изменить вручную или перетаскиванием в таблице.')
                    ->required()
                    ->default(fn () => (int) (Partner::max('order') ?? 0) + 1),
            ])->columns(2),

            Forms\Components\Section::make('О партнёре')->schema([
                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->rows(6)
                    ->helperText('Показывается в карточке партнёра при клике на логотип. Переносы строк сохраняются.')
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Соцсети и сайт')->schema([
                Forms\Components\TextInput::make('vk_url')
                    ->label('Ссылка ВКонтакте')
                    ->url()
                    ->placeholder('https://vk.com/...')
                    ->maxLength(255),

                Forms\Components\TextInput::make('website_url')
                    ->label('Сайт')
                    ->url()
                    ->placeholder('https://...')
                    ->maxLength(255),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Логотип')
                    ->disk('public')
                    ->size(48),

                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Показ')
                    ->boolean(),

                Tables\Columns\TextColumn::make('order')
                    ->label('№')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Показывается'),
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

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit'   => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
