<?php

namespace App\Filament\Resources\AcademicFaculties\Pages;

use App\Filament\Resources\AcademicFaculties\AcademicFacultyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAcademicFaculties extends ManageRecords
{
    protected static string $resource = AcademicFacultyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
