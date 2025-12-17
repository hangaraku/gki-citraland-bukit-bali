<?php

namespace App\Filament\Resources\WorshipSessions\Pages;

use App\Filament\Resources\WorshipSessions\WorshipSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorshipSessions extends ListRecords
{
    protected static string $resource = WorshipSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
