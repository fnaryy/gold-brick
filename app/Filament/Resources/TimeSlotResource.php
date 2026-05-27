<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimeSlotResource\Pages;
use App\Models\TimeSlot;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimeSlotResource extends Resource
{
    protected static ?string $model = TimeSlot::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Справочники';

    protected static ?string $modelLabel = 'Время';
    protected static ?string $pluralModelLabel = 'Временные слоты';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('time')
                ->label('Время')
                ->placeholder('10:00')
                ->required()
                ->unique(ignoreRecord: true)
                ->regex('/^([01]\d|2[0-3]):[0-5]\d$/')
                ->maxLength(5),

            Forms\Components\TextInput::make('label')
                ->label('Описание')
                ->placeholder('Утренний')
                ->maxLength(120),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('time')
            ->columns([
                Tables\Columns\TextColumn::make('time')
                    ->label('Время')
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->label('Описание')
                    ->searchable(),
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
            'index'  => Pages\ListTimeSlots::route('/'),
            'create' => Pages\CreateTimeSlot::route('/create'),
            'edit'   => Pages\EditTimeSlot::route('/{record}/edit'),
        ];
    }
}
