<?php

namespace App\Filament\Resources\KontenLandingResource\Pages;

use App\Filament\Resources\KontenLandingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKontenLandings extends ListRecords
{
    protected static string $resource = KontenLandingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
