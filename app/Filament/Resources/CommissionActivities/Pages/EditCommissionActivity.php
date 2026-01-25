<?php

namespace App\Filament\Resources\CommissionActivities\Pages;

use App\Filament\Resources\CommissionActivities\CommissionActivityResource;
use App\Models\CommissionActivityAttendance;
use Filament\Resources\Pages\EditRecord;

class EditCommissionActivity extends EditRecord
{
    protected static string $resource = CommissionActivityResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing member attendances
        $memberAttendances = $this->record->attendances()
            ->whereNotNull('commission_board_member_id')
            ->where('is_present', true)
            ->pluck('commission_board_member_id')
            ->toArray();

        $data['member_attendances'] = $memberAttendances;

        // Load existing other attendances
        $otherAttendances = $this->record->attendances()
            ->whereNull('commission_board_member_id')
            ->get()
            ->map(fn ($a) => [
                'other_attendee_name' => $a->other_attendee_name,
                'is_present' => $a->is_present,
            ])
            ->toArray();

        $data['other_attendances'] = $otherAttendances;

        return $data;
    }

    protected function afterSave(): void
    {
        $data = $this->form->getState();

        // Delete existing attendances
        $this->record->attendances()->delete();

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
