<?php

namespace App\Filament\Concerns;

use App\Models\Event;
use App\Models\Sale;
use App\Models\User;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Общие колонки/фильтры таблицы продаж (Sale) — используются и в полном
 * /admin/sales (с правкой и удалением), и в read-only истории /reception.
 */
trait HasSaleTableColumns
{
    protected static function saleTable(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата и время')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('service_name')
                    ->label('Услуга')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('visitors_count')
                    ->label('Посетителей')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Сумма')
                    ->money('RUB', divideBy: 1)
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Оплата')
                    ->formatStateUsing(fn (string $state) => Sale::PAYMENT_METHODS[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        Sale::PAYMENT_CASH => 'success',
                        Sale::PAYMENT_CARD => 'info',
                        default             => 'gray',
                    }),

                Tables\Columns\TextColumn::make('cashier_name')
                    ->label('Кассир')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->label('Услуга')
                    ->options(fn () => Event::orderBy('order')->pluck('title', 'id')->all()),

                SelectFilter::make('payment_method')
                    ->label('Оплата')
                    ->options(Sale::PAYMENT_METHODS),

                SelectFilter::make('cashier_id')
                    ->label('Кассир')
                    ->options(fn () => User::orderBy('name')->pluck('name', 'id')->all()),

                Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('С даты'),
                        Forms\Components\DatePicker::make('to')->label('По дату'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                            ->when($data['to']   ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
                    }),
            ]);
    }
}
