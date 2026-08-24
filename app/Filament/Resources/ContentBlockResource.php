<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContentBlockResource\Pages;
use App\Filament\Resources\ContentBlockResource\RelationManagers\ImagesRelationManager;
use App\Models\ContentBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContentBlockResource extends Resource
{
    protected static ?string $model = ContentBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?string $modelLabel = 'Плашка';
    protected static ?string $pluralModelLabel = 'Плашки';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Основное')->schema([
                Forms\Components\Select::make('layout')
                    ->label('Тип плашки')
                    ->options(ContentBlock::LAYOUTS)
                    ->default(ContentBlock::LAYOUT_TEXT)
                    ->required()
                    ->live()
                    ->helperText('«Текст + фото» — например, блок «Музей». «Галерея» — сетка фотографий (добавляются во вкладке «Галерея» после сохранения).'),

                Forms\Components\TextInput::make('eyebrow')
                    ->label('Надзаголовок')
                    ->maxLength(60)
                    ->placeholder('Например: О нас / Музей / Галерея'),

                Forms\Components\TextInput::make('title')
                    ->label('Заголовок')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Toggle::make('is_active')
                    ->label('Показывать на сайте')
                    ->default(true),

                Forms\Components\TextInput::make('order')
                    ->label('Порядок')
                    ->numeric()
                    ->helperText('Заполнится автоматически. Можно изменить вручную или перетаскиванием в таблице.')
                    ->required()
                    ->default(fn () => (int) (ContentBlock::max('order') ?? 0) + 1),
            ])->columns(2),

            Forms\Components\Section::make('Текст')->schema([
                Forms\Components\RichEditor::make('body')
                    ->label('Описание')
                    ->toolbarButtons([
                        'bold', 'italic', 'underline', 'strike',
                        'h2', 'h3',
                        'bulletList', 'orderedList',
                        'blockquote', 'link', 'undo', 'redo',
                    ])
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Главное фото')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label('Изображение')
                        ->image()
                        ->disk('public')
                        ->directory('content-blocks')
                        ->imageEditor()
                        ->imagePreviewHeight('220')
                        ->maxSize(5120),
                ])
                // Main image only matters for the text layout; galleries use the
                // "Галерея" relation manager instead.
                ->visible(fn (Get $get): bool => $get('layout') === ContentBlock::LAYOUT_TEXT),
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
                    ->label('Заголовок')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('layout')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ContentBlock::LAYOUTS[$state] ?? $state),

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

    public static function getRelations(): array
    {
        return [
            ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListContentBlocks::route('/'),
            'create' => Pages\CreateContentBlock::route('/create'),
            'edit'   => Pages\EditContentBlock::route('/{record}/edit'),
        ];
    }
}
