<?php

namespace App\Filament\Reception\Resources;

use App\Filament\Concerns\HasSaleTableColumns;
use App\Filament\Reception\Resources\SaleResource\Pages;
use App\Models\Sale;
use Filament\Resources\Resource;
use Filament\Tables\Table;

/**
 * История продаж для кассира — только просмотр и фильтры, без создания,
 * правки и удаления (продажа создаётся только через кассу — Pages\Cashier;
 * правки финансовых записей — только у полного админа в /admin/sales).
 */
class SaleResource extends Resource
{
    use HasSaleTableColumns;

    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'История продаж';

    protected static ?string $modelLabel = 'Продажа';
    protected static ?string $pluralModelLabel = 'Продажи';

    protected static ?int $navigationSort = 1;

    public static function table(Table $table): Table
    {
        return static::saleTable($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSales::route('/'),
        ];
    }
}
