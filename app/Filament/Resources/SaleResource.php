<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasSaleTableColumns;
use App\Filament\Resources\SaleResource\Pages;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Продажи, пробитые кассирами на ресепшене. Создание — только через кассу
 * на /reception; здесь админ может свериться и поправить ошибку кассира.
 */
class SaleResource extends Resource
{
    use HasSaleTableColumns;

    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Касса';

    protected static ?string $modelLabel = 'Продажа';
    protected static ?string $pluralModelLabel = 'Продажи';

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        return (string) Sale::whereDate('created_at', today())->count();
    }

    public static function form(Form $form): Form
    {
        // Всё, кроме суммы/посетителей/способа оплаты, — снэпшот на момент
        // продажи и не редактируется, чтобы не подделывать историю кассы.
        return $form->schema([
            Forms\Components\Section::make('Продажа')->schema([
                Forms\Components\TextInput::make('service_name')
                    ->label('Услуга')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\TextInput::make('cashier_name')
                    ->label('Кассир')
                    ->disabled()
                    ->dehydrated(false),

                Forms\Components\TextInput::make('visitors_count')
                    ->label('Посетителей')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                Forms\Components\TextInput::make('amount')
                    ->label('Сумма (₽)')
                    ->numeric()
                    ->minValue(0)
                    ->required(),

                Forms\Components\Select::make('payment_method')
                    ->label('Способ оплаты')
                    ->options(Sale::PAYMENT_METHODS)
                    ->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::saleTable($table)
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
            'index' => Pages\ListSales::route('/'),
            'edit'  => Pages\EditSale::route('/{record}/edit'),
        ];
    }
}
