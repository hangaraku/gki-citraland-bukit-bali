<?php

use App\Models\WorshipService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/scan/{qr_code}', function (string $qr_code) {
    $worshipService = WorshipService::where('qr_code', $qr_code)->first();

    if (!$worshipService) {
        abort(404, 'Kode QR tidak ditemukan');
    }

    // Find nearest session - only look forward (future), never backward (past)
    $today = Carbon::today();
    
    // First, try to find a session today (if exists)
    $nearestSession = $worshipService->sessions()
        ->where('date', $today)
        ->where('status', '!=', 'cancelled')
        ->orderBy('time', 'asc')
        ->first();
    
    // If no session today, find the nearest upcoming session (future only)
    // Example: If today is Monday and no session today, find next Monday (next week)
    if (!$nearestSession) {
        $nearestSession = $worshipService->sessions()
            ->where('date', '>', $today) // Only future dates, never past
            ->where('status', '!=', 'cancelled')
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->first();
    }

    return view('scan', [
        'worshipService' => $worshipService,
        'nearestSession' => $nearestSession,
    ]);
})->name('worship.scan');

Route::get('/scan/{qr_code}/attendance', [AttendanceController::class, 'show'])->name('worship.attendance');
Route::get('/scan/{qr_code}/success', [AttendanceController::class, 'success'])->name('worship.attendance.success');
Route::get('/scan/{qr_code}/error', [AttendanceController::class, 'error'])->name('worship.attendance.error');
Route::get('/scan/{qr_code}/search-congregations', [AttendanceController::class, 'search']);
Route::post('/scan/{qr_code}/attend', [AttendanceController::class, 'attend'])->name('worship.scan.attend');
