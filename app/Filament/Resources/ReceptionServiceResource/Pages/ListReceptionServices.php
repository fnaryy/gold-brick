<?php

namespace App\Filament\Resources\ReceptionServiceResource\Pages;

use App\Filament\Resources\ReceptionServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReceptionServices extends ListRecords
{
    protected static string $resource = ReceptionServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Добавить услугу'),
        ];
    }
}
