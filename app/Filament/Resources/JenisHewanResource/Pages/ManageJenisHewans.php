<?php

namespace App\Filament\Resources\JenisHewanResource\Pages;

use App\Filament\Resources\JenisHewanResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageJenisHewans extends ManageRecords
{
    protected static string $resource = JenisHewanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
