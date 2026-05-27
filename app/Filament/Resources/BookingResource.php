<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';

    protected static ?string $navigationGroup = 'Заявки';

    protected static ?string $modelLabel = 'Заявка';
    protected static ?string $pluralModelLabel = 'Заявки';

    protected static ?int $navigationSort = 0;

    /**
     * Highlight pending bookings count in the sidebar.
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) Booking::where('status', Booking::STATUS_PENDING)->count();
    }

    public static function form(Form $form): Form
    {
        // Everything except `status` is locked — admins only confirm/cancel.
        return $form->schema([
            Forms\Components\Section::make('Заявка')->schema([
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options(Booking::STATUSES)
                    ->required(),

                Forms\Components\TextInput::make('full_name')
                    ->label('ФИО')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\TextInput::make('phone')
                    ->label('Телефон')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\TextInput::make('school')
                    ->label('Учебное заведение')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Мероприятие')->schema([
                Forms\Components\Select::make('event_id')
                    ->label('Мероприятие')
                    ->relationship('event', 'title')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\DatePicker::make('date')
                    ->label('Дата')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\Select::make('time_slot_id')
                    ->label('Время')
                    ->relationship('timeSlot', 'time')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\Select::make('city_id')
                    ->label('Город')
                    ->relationship('city', 'name')
                    ->disabled()
                    ->dehydrated(false),
            ])->columns(2),

            Forms\Components\Section::make('Напоминания')->schema([
                Forms\Components\Toggle::make('reminder_sent_3day')
                    ->label('Отправлено за 3 дня')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\Toggle::make('reminder_sent_1day')
                    ->label('Отправлено за 1 день')
                    ->disabled()
                    ->dehydrated(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('event.title')
                    ->label('Мероприятие')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('timeSlot.time')
                    ->label('Время'),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('ФИО')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),

                Tables\Columns\TextColumn::make('city.name')
                    ->label('Город')
                    ->sortable(),

                Tables\Columns\TextColumn::make('school')
                    ->label('Учебное заведение')
                    ->searchable()
                    ->toggleable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->formatStateUsing(fn (string $state) => Booking::STATUSES[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        Booking::STATUS_PENDING   => 'warning',
                        Booking::STATUS_PROCESSED => 'success',
                        Booking::STATUS_CANCELED  => 'danger',
                        default                   => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options(Booking::STATUSES),

                SelectFilter::make('event_id')
                    ->label('Мероприятие')
                    ->options(fn () => Event::orderBy('order')->pluck('title', 'id')->all()),

                Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('С даты'),
                        Forms\Components\DatePicker::make('to')->label('По дату'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('date', '>=', $d))
                            ->when($data['to']   ?? null, fn ($q, $d) => $q->whereDate('date', '<=', $d));
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Открыть'),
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
            'index' => Pages\ListBookings::route('/'),
            'edit'  => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
