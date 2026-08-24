<?php

namespace App\Filament\Resources\ReceptionServiceResource\Pages;

use App\Filament\Resources\ReceptionServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReceptionService extends EditRecord
{
    protected static string $resource = ReceptionServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
