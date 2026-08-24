<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasEventForm;
use App\Filament\Resources\EventResource\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\ReceptionServiceResource\Pages;
use App\Models\Event;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * «Услуги ресепшена» — каталог только для кассы на /reception. Тот же
 * Event, что и «Мероприятия» (EventResource), но список отфильтрован по
 * show_on_reception — чтобы два раздела не путались и не «конфликтовали»:
 * мероприятия только для сайта (Фокусник, Шоу мыльных пузырей) сюда не
 * попадают, а общие услуги (Робототехника, ИИ, Программирование) видны
 * в обоих разделах, т.к. продаются и онлайн, и на месте.
 */
class ReceptionServiceResource extends Resource
{
    use HasEventForm;

    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Ресепшен';

    protected static ?string $modelLabel = 'Услуга ресепшена';
    protected static ?string $pluralModelLabel = 'Услуги ресепшена';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleOnReception();
    }

    public static function form(Form $form): Form
    {
        // Новая запись из «Услуг ресепшена» по умолчанию идёт на кассу, но
        // не на сайт — соответствует назначению этого раздела.
        return $form->schema(static::eventFormSchema(defaultShowOnSite: false, defaultShowOnReception: true));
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
            'index'  => Pages\ListReceptionServices::route('/'),
            'create' => Pages\CreateReceptionService::route('/create'),
            'edit'   => Pages\EditReceptionService::route('/{record}/edit'),
        ];
    }
}
