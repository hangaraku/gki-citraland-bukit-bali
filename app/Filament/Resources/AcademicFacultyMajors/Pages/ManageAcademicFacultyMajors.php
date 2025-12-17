<?php

namespace App\Filament\Resources\AcademicFacultyMajors\Pages;

use App\Filament\Resources\AcademicFacultyMajors\AcademicFacultyMajorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAcademicFacultyMajors extends ManageRecords
{
    protected static string $resource = AcademicFacultyMajorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
