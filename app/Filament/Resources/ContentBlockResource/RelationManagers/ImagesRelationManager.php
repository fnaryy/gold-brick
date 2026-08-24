<?php

namespace App\Filament\Resources\ContentBlockResource\RelationManagers;

use App\Models\ContentBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * Gallery manager for a ContentBlock — embedded into the edit page.
 * Only shown for blocks using the "gallery" layout.
 */
class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    protected static ?string $title = 'Галерея';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $ownerRecord->layout === ContentBlock::LAYOUT_GALLERY;
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('image_path')
                ->label('Изображение')
                ->image()
                ->disk('public')
                ->directory('content-blocks/gallery')
                ->imageEditor()
                ->maxSize(5120)
                ->required(),

            Forms\Components\TextInput::make('caption')
                ->label('Описание фото')
                ->maxLength(255)
                ->placeholder('Например: Мастер-класс по робототехнике')
                ->helperText('Показывается под фотографией и в полноэкранном просмотре. Можно оставить пустым.'),

            Forms\Components\TextInput::make('sort_order')
                ->label('Порядок')
                ->numeric()
                ->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Фото')
                    ->disk('public')
                    ->size(72),
                Tables\Columns\TextColumn::make('caption')
                    ->label('Описание')
                    ->limit(50)
                    ->placeholder('—')
                    ->wrap(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('№')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Добавить фото'),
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
}
