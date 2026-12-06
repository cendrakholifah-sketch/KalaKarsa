<?php

namespace App\Http\Controllers;

use App\Models\FocusSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FocusSessionController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $sessions = FocusSession::where('user_id', $userId)
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get();

        $todayMinutes = FocusSession::where('user_id', $userId)
            ->whereDate('completed_at', Carbon::today())
            ->sum('duration_minutes');

        return response()->json([
            'sessions' => $sessions,
            'today_minutes' => (int) $todayMinutes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'schedule_id' => ['nullable', 'exists:schedules,id'],
            'label' => ['required', 'string', 'max:180'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
        ]);

        $session = FocusSession::create([
            'user_id' => Auth::id(),
            'schedule_id' => $data['schedule_id'] ?? null,
            'label' => $data['label'],
            'duration_minutes' => $data['duration_minutes'],
            'completed_at' => now(),
        ]);

        return response()->json(['session' => $session], 201);
    }
}
