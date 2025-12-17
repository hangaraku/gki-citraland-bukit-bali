<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorshipService;
use App\Models\Congregation;
use App\Models\WorshipSession;
use App\Models\WorshipAttendance;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function show(string $qr_code)
    {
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

        return view('attendance', [
            'worshipService' => $worshipService,
            'nearestSession' => $nearestSession,
        ]);
    }

    public function search(Request $request, string $qr_code)
    {
        $worshipService = WorshipService::where('qr_code', $qr_code)->first();
        if (!$worshipService) {
            return response()->json(['results' => []]);
        }

        $q = $request->get('q', null);

        $query = Congregation::query();

        if ($q) {
            $query->where(function ($qb) use ($q) {
                $qb->where('id_card_name', 'like', "%{$q}%")
                   ->orWhere('birth_certificate_name', 'like', "%{$q}%");
            });
        }

        $query->where('member_status', 1); // Only Warga Jemaat

        $results = $query->orderBy('id_card_name')
            ->limit(25)
            ->get()
            ->map(function ($c) {
                $display = $c->id_card_name ?: $c->birth_certificate_name;
                return [
                    'id' => $c->id,
                    'text' => $display,
                ];
            });

        return response()->json(['results' => $results]);
    }

    public function attend(Request $request, string $qr_code)
    {
        $request->validate([
            'member_type' => 'required|in:warga_jemaat,simpatisan',
            'worship_session_id' => 'required|exists:worship_sessions,id',
            'congregation_id' => 'required_if:member_type,warga_jemaat|exists:congregations,id',
            'name' => 'required_if:member_type,simpatisan|string|max:255',
            'phone' => 'required_if:member_type,simpatisan|string|max:20',
        ]);

        $worshipSessionId = $request->input('worship_session_id');
        $memberType = $request->input('member_type');

        if ($memberType === 'warga_jemaat') {
            $congregationId = $request->input('congregation_id');
        } else {
            // Create simpatisan congregation
            $congregation = Congregation::create([
                'member_status' => 0,
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
            ]);
            $congregationId = $congregation->id;
        }

        $exists = WorshipAttendance::where('congregation_id', $congregationId)
            ->where('worship_session_id', $worshipSessionId)
            ->first();

        if ($exists) {
            $congregation = Congregation::find($congregationId);
            $session = WorshipSession::find($worshipSessionId);
            
            return view('attendance-error', [
                'qr_code' => $qr_code,
                'title' => 'Kehadiran Sudah Tercatat',
                'message' => 'Kehadiran Anda untuk sesi ibadah ini telah tercatat sebelumnya. Anda tidak dapat mencatat kehadiran dua kali untuk sesi yang sama.',
                'congregation' => $congregation,
                'session' => $session,
            ]);
        }

        $attendance = WorshipAttendance::create([
            'congregation_id' => $congregationId,
            'worship_session_id' => $worshipSessionId,
            'scanned_at' => Carbon::now(),
            'scanned_by' => $request->ip(),
        ]);

        return view('attendance-success', [
            'qr_code' => $qr_code,
            'attendance' => $attendance,
        ]);
    }
}
