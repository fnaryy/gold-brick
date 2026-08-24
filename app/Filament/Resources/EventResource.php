<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasEventForm;
use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers\ImagesRelationManager;
use App\Models\Event;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * «Мероприятия» — каталог только для главной страницы сайта (онлайн-
 * бронирование). Использует тот же Event, что и «Услуги ресепшена»
 * (ReceptionServiceResource) — список отфильтрован по show_on_site, чтобы
 * два раздела не путались и не «конфликтовали»: услуги, продающиеся
 * только на кассе (Вход, Игровая, Экскурсовод), сюда не попадают.
 */
class EventResource extends Resource
{
    use HasEventForm;

    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?string $modelLabel = 'Мероприятие';
    protected static ?string $pluralModelLabel = 'Мероприятия';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleOnSite();
    }

    public static function form(Form $form): Form
    {
        // Новая запись из «Мероприятий» по умолчанию идёт на сайт, но не
        // на кассу — соответствует назначению этого раздела.
        return $form->schema(static::eventFormSchema(defaultShowOnSite: true, defaultShowOnReception: false));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns(static::eventTableColumns())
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
