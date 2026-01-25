<?php

namespace App\Filament\Resources\ChurchOfficials\Pages;

use App\Filament\Resources\ChurchOfficials\ChurchOfficialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChurchOfficials extends ListRecords
{
    protected static string $resource = ChurchOfficialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
