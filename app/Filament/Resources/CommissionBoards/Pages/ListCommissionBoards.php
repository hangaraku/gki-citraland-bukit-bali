<?php

namespace App\Filament\Resources\CommissionBoards\Pages;

use App\Filament\Resources\CommissionBoards\CommissionBoardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommissionBoards extends ListRecords
{
    protected static string $resource = CommissionBoardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
