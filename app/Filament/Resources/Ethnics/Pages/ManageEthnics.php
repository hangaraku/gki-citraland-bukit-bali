<?php

namespace App\Filament\Resources\Ethnics\Pages;

use App\Filament\Resources\Ethnics\EthnicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageEthnics extends ManageRecords
{
    protected static string $resource = EthnicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
