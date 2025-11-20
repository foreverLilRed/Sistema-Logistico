<?php

namespace App\Filament\Resources\Solicitantes;

use App\Filament\Resources\Solicitantes\Pages\CreateSolicitante;
use App\Filament\Resources\Solicitantes\Pages\EditSolicitante;
use App\Filament\Resources\Solicitantes\Pages\ListSolicitantes;
use App\Filament\Resources\Solicitantes\Schemas\SolicitanteForm;
use App\Filament\Resources\Solicitantes\Tables\SolicitantesTable;
use App\Models\Solicitante;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SolicitanteResource extends Resource
{
    protected static ?string $model = Solicitante::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SolicitanteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SolicitantesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSolicitantes::route('/'),
            'create' => CreateSolicitante::route('/create'),
            'edit' => EditSolicitante::route('/{record}/edit'),
        ];
    }
}
