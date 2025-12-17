<?php

namespace Database\Seeders;

use App\Models\Congregation;
use App\Models\WorshipAttendance;
use App\Models\WorshipService;
use App\Models\WorshipSession;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GenerateWorshipServicesAndSessionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating Worship Services...');

        // Create 3 worship services
        $worshipServices = [
            [
                'name' => 'Minggu Pagi',
                'description' => 'Ibadah Minggu Pagi',
                'day_of_week' => 'Sunday',
                'default_time' => '08:00:00',
            ],
            [
                'name' => 'Minggu Siang',
                'description' => 'Ibadah Minggu Siang',
                'day_of_week' => 'Sunday',
                'default_time' => '11:00:00',
            ],
            [
                'name' => 'Minggu Sore',
                'description' => 'Ibadah Minggu Sore',
                'day_of_week' => 'Sunday',
                'default_time' => '17:00:00',
            ],
        ];

        $createdServices = [];
        foreach ($worshipServices as $serviceData) {
            $service = WorshipService::firstOrCreate(
                ['name' => $serviceData['name']],
                $serviceData
            );
            
            // Ensure qr_code exists (in case record was created before boot event)
            if (empty($service->qr_code)) {
                $service->qr_code = 'WS-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8));
                $service->save();
            }
            
            $createdServices[] = $service;
            $this->command->info("Created: {$service->name}");
        }

        $this->command->info('Generating sessions for 3 months back...');

        // Generate sessions for 3 months back (12 weeks)
        $today = Carbon::today();
        $threeMonthsAgo = $today->copy()->subMonths(3);

        // Find first Sunday 3 months ago
        $startDate = $threeMonthsAgo->copy();
        while ($startDate->dayOfWeek !== Carbon::SUNDAY) {
            $startDate->subDay();
        }

        $totalSessions = 0;
        foreach ($createdServices as $service) {
            $sessionCount = $this->generateSessionsForService($service, $startDate, $today);
            $totalSessions += $sessionCount;
            $this->command->info("Generated {$sessionCount} sessions for {$service->name}");
        }

        $this->command->info("Total sessions generated: {$totalSessions}");

        // Get all congregations
        $totalCongregations = Congregation::count();
        $this->command->info("Total congregations: {$totalCongregations}");

        if ($totalCongregations === 0) {
            $this->command->warn('No congregations found. Please import congregations first.');
            return;
        }

        // 80% of congregations will attend (total across all 3 services per week)
        $attendingCount = (int) floor($totalCongregations * 0.8);
        $this->command->info("80% attending per week: {$attendingCount} congregations");

        // Divide equally among 3 services (per week)
        $perServiceCount = (int) floor($attendingCount / 3);
        $this->command->info("Per service per week: ~{$perServiceCount} congregations");

        $this->command->info('Generating attendance records...');

        // Get all sessions for the 3 services, ordered by date and time
        $allSessions = WorshipSession::whereIn('worship_service_id', collect($createdServices)->pluck('id'))
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        // Get all congregation IDs
        $allCongregationIds = Congregation::pluck('id')->toArray();

        $attendanceCount = 0;

        // Group sessions by date
        $sessionsByDate = $allSessions->groupBy(function ($session) {
            return $session->date->format('Y-m-d');
        });

        foreach ($sessionsByDate as $date => $sessions) {
            // For each date (Sunday), we have 3 sessions (pagi, siang, sore)
            // 80% of congregations will attend, divided equally among 3 sessions
            $sessionsArray = $sessions->values()->toArray();
            $sessionCount = count($sessionsArray);

            if ($sessionCount === 0) {
                continue;
            }

            // Shuffle all congregation IDs and take 80%
            $shuffledIds = collect($allCongregationIds)->shuffle()->take($attendingCount)->toArray();
            $perSessionCount = (int) floor(count($shuffledIds) / $sessionCount);

            $offset = 0;
            foreach ($sessions as $session) {
                // Get congregations for this session
                $sessionCongregations = array_slice($shuffledIds, $offset, $perSessionCount);
                $offset += $perSessionCount;

                // Create attendance records in batch
                $attendanceBatch = [];
                foreach ($sessionCongregations as $congregationId) {
                    // Check if attendance already exists
                    $exists = WorshipAttendance::where('worship_session_id', $session->id)
                        ->where('congregation_id', $congregationId)
                        ->exists();

                    if (!$exists) {
                        $sessionDate = Carbon::parse($session->date);
                        $sessionTime = Carbon::parse($session->time);

                        // Randomize minutes: add random minutes between -30 to +30
                        $randomMinutes = rand(-30, 30);
                        $scannedAt = $sessionDate->copy()
                            ->setTimeFromTimeString($session->time)
                            ->addMinutes($randomMinutes);

                        $attendanceBatch[] = [
                            'congregation_id' => $congregationId,
                            'worship_session_id' => $session->id,
                            'scanned_at' => $scannedAt,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($attendanceBatch)) {
                    WorshipAttendance::insert($attendanceBatch);
                    $attendanceCount += count($attendanceBatch);
                }
            }
        }

        $this->command->info("Generated {$attendanceCount} attendance records");

        // Ensure some congregations have continuous absence
        $this->command->info('Creating continuous absence patterns...');

        // Get all sessions ordered by date (oldest first)
        $allSessionsOrdered = WorshipSession::whereIn('worship_service_id', collect($createdServices)->pluck('id'))
            ->orderBy('date', 'asc')
            ->get();

        // Group by week (Sunday dates)
        $sessionsByWeek = $allSessionsOrdered->groupBy(function ($session) {
            return $session->date->format('Y-W'); // Year-Week
        });

        $weeks = $sessionsByWeek->keys()->sort()->values()->toArray();
        $totalWeeks = count($weeks);

        if ($totalWeeks >= 6) {
            // Select 40-50 congregations for 4+ weeks continuous absence (varied: 4, 5, 6 weeks)
            $continuousAbsenceCount = rand(40, 50);
            $continuousAbsenceCongregations = collect($allCongregationIds)
                ->shuffle()
                ->take($continuousAbsenceCount)
                ->toArray();

            // Divide into groups: 4 weeks, 5 weeks, 6 weeks
            $group4Weeks = array_slice($continuousAbsenceCongregations, 0, (int) floor($continuousAbsenceCount / 3));
            $group5Weeks = array_slice($continuousAbsenceCongregations, count($group4Weeks), (int) floor($continuousAbsenceCount / 3));
            $group6Weeks = array_slice($continuousAbsenceCongregations, count($group4Weeks) + count($group5Weeks));

            // Remove attendance for 4 weeks
            $last4Weeks = array_slice($weeks, -4);
            foreach ($last4Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $group4Weeks)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            // Remove attendance for 5 weeks
            $last5Weeks = array_slice($weeks, -5);
            foreach ($last5Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $group5Weeks)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            // Remove attendance for 6 weeks
            $last6Weeks = array_slice($weeks, -6);
            foreach ($last6Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $group6Weeks)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            $this->command->info("Created {$continuousAbsenceCount} congregations with varied continuous absence (4, 5, 6 weeks)");
        } elseif ($totalWeeks >= 4) {
            // If less than 6 weeks available, just do 4 weeks
            $continuousAbsenceCount = rand(40, 50);
            $continuousAbsenceCongregations = collect($allCongregationIds)
                ->shuffle()
                ->take($continuousAbsenceCount)
                ->toArray();

            $last4Weeks = array_slice($weeks, -4);
            foreach ($last4Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $continuousAbsenceCongregations)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            $this->command->info("Created {$continuousAbsenceCount} congregations with 4 weeks continuous absence");
        }

        if ($totalWeeks >= 3) {
            // Select 20-30 congregations for 2-3 weeks continuous absence (potential) - varied
            $potentialAbsenceCount = rand(20, 30);
            $potentialAbsenceCongregations = collect($allCongregationIds)
                ->shuffle()
                ->reject(fn ($id) => in_array($id, $continuousAbsenceCongregations ?? []))
                ->take($potentialAbsenceCount)
                ->toArray();

            // Divide into groups: 2 weeks and 3 weeks
            $group2Weeks = array_slice($potentialAbsenceCongregations, 0, (int) floor($potentialAbsenceCount / 2));
            $group3Weeks = array_slice($potentialAbsenceCongregations, count($group2Weeks));

            // Remove attendance for 2 weeks
            $last2Weeks = array_slice($weeks, -2);
            foreach ($last2Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $group2Weeks)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            // Remove attendance for 3 weeks
            $last3Weeks = array_slice($weeks, -3);
            foreach ($last3Weeks as $week) {
                $weekSessions = $sessionsByWeek[$week] ?? collect();
                foreach ($weekSessions as $session) {
                    WorshipAttendance::whereIn('congregation_id', $group3Weeks)
                        ->where('worship_session_id', $session->id)
                        ->delete();
                }
            }

            $this->command->info("Created {$potentialAbsenceCount} congregations with varied potential absence (2, 3 weeks)");
        }

        $this->command->info('Done!');
    }

    private function generateSessionsForService(WorshipService $service, Carbon $startDate, Carbon $endDate): int
    {
        $count = 0;
        $currentDate = $startDate->copy();
        $time = Carbon::parse($service->default_time)->format('H:i:s');

        while ($currentDate->lte($endDate)) {
            // Check if session already exists
            $exists = WorshipSession::where('worship_service_id', $service->id)
                ->where('date', $currentDate->format('Y-m-d'))
                ->exists();

            if (!$exists) {
                WorshipSession::create([
                    'worship_service_id' => $service->id,
                    'date' => $currentDate->format('Y-m-d'),
                    'time' => $time,
                    'status' => 'completed',
                    'location' => 'GKI CitraLand',
                ]);
                $count++;
            }

            // Move to next Sunday
            $currentDate->addWeek();
        }

        return $count;
    }
}
