<?php

namespace App\Filament\Resources\Solicitantes\Pages;

use App\Filament\Resources\Solicitantes\SolicitanteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSolicitante extends EditRecord
{
    protected static string $resource = SolicitanteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
