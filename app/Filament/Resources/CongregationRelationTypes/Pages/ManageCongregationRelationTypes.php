<?php

namespace App\Filament\Resources\CongregationRelationTypes\Pages;

use App\Filament\Resources\CongregationRelationTypes\CongregationRelationTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCongregationRelationTypes extends ManageRecords
{
    protected static string $resource = CongregationRelationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
