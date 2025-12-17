<?php

namespace App\Filament\Resources\WorshipServices\Pages;

use App\Filament\Resources\WorshipServices\WorshipServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorshipServices extends ListRecords
{
    protected static string $resource = WorshipServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

