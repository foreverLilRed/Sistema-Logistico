<?php

namespace App\Filament\Resources\Solicitantes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SolicitanteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('area')
    ->label('Área')
    ->options(
        \App\Models\Area::query()->pluck('nombre', 'nombre')  // value = nombre, key = nombre
    )
    ->searchable()
    ->required(),


                TextInput::make('encargado')
                    ->label('Encargado')
                    ->required(),
            ]);
    }
}
