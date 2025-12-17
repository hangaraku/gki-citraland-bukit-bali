<?php

namespace App\Filament\Resources\WorshipSessions\Pages;

use App\Filament\Resources\WorshipSessions\WorshipSessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWorshipSession extends EditRecord
{
    protected static string $resource = WorshipSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
