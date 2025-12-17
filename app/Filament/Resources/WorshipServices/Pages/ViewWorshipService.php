<?php

namespace App\Filament\Resources\WorshipServices\Pages;

use App\Filament\Resources\WorshipServices\WorshipServiceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWorshipService extends ViewRecord
{
    protected static string $resource = WorshipServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
