<?php

namespace App\Filament\Resources\WorshipSessions\Pages;

use App\Filament\Resources\WorshipSessions\WorshipSessionResource;
use App\Models\WorshipService;
use Filament\Resources\Pages\CreateRecord;

class CreateWorshipSession extends CreateRecord
{
    protected static string $resource = WorshipSessionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Get owner from URL parameter (nested resource route: /worship-services/{worship_service}/worship-sessions/create)
        $ownerId = request()->route('worship_service');
        
        if ($ownerId) {
            $owner = WorshipService::find($ownerId);
            
            if ($owner) {
                $data['worship_service_id'] = $owner->id;
            }
        }

        return $data;
    }
}
