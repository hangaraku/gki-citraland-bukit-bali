<?php

namespace App\Filament\Resources\CommissionActivities\Pages;

use App\Filament\Resources\CommissionActivities\CommissionActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommissionActivities extends ListRecords
{
    protected static string $resource = CommissionActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
