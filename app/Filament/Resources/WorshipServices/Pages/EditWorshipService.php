<?php

namespace App\Filament\Resources\WorshipServices\Pages;

use App\Filament\Resources\WorshipServices\WorshipServiceResource;
use App\Models\WorshipSession;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Carbon;

class EditWorshipService extends EditRecord
{
    protected static string $resource = WorshipServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
