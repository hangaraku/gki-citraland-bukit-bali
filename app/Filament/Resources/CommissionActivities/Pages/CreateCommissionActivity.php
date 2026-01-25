<?php

namespace App\Filament\Resources\CommissionActivities\Pages;

use App\Filament\Resources\CommissionActivities\CommissionActivityResource;
use App\Models\CommissionActivityAttendance;
use Filament\Resources\Pages\CreateRecord;

class CreateCommissionActivity extends CreateRecord
{
    protected static string $resource = CommissionActivityResource::class;

    protected function afterCreate(): void
    {
        $data = $this->form->getState();

        // Save member attendances
        if (isset($data['member_attendances']) && is_array($data['member_attendances'])) {
            foreach ($data['member_attendances'] as $memberId) {
                CommissionActivityAttendance::create([
                    'commission_activity_id' => $this->record->id,
                    'commission_board_member_id' => $memberId,
                    'is_present' => true,
                ]);
            }
        }

        // Save other attendances
        if (isset($data['other_attendances']) && is_array($data['other_attendances'])) {
            foreach ($data['other_attendances'] as $other) {
                if (! empty($other['other_attendee_name'])) {
                    CommissionActivityAttendance::create([
                        'commission_activity_id' => $this->record->id,
                        'other_attendee_name' => $other['other_attendee_name'],
                        'is_present' => $other['is_present'] ?? true,
                    ]);
                }
            }
        }
    }
}
