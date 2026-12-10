<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Schedule::query()
            ->with('proker:id,title,division')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('is_milestone', true);
            })
            ->orderBy('date')
            ->orderBy('start_time');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        return response()->json([
            'schedules' => $query->get(),
        ]);
    }

    public function checkConflict(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'size:5'],
            'end_time' => ['required', 'string', 'size:5'],
            'ignore_id' => ['nullable', 'integer'],
        ]);

        $conflicts = $this->findConflicts(
            Auth::id(),
            $data['date'],
            $data['start_time'],
            $data['end_time'],
            $data['ignore_id'] ?? null
        );

        return response()->json([
            'conflict' => $conflicts->isNotEmpty(),
            'conflicts' => $conflicts,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'size:5'],
            'end_time' => ['required', 'string', 'size:5', 'after:start_time'],
            'category' => ['required', 'in:rapat,proker,akademik,ujian,deadline,kepanitiaan,keuangan,ibadah,pribadi'],
            'reminder_lead' => ['required', 'in:15m,1h,1d,3d'],
            'repeat_rule' => ['required', 'in:none,daily,weekly,monthly,yearly'],
            'notes' => ['nullable', 'string'],
            'force' => ['nullable', 'boolean'],
        ]);

        if (!$request->boolean('force')) {
            $conflicts = $this->findConflicts(Auth::id(), $data['date'], $data['start_time'], $data['end_time']);
            if ($conflicts->isNotEmpty()) {
                return response()->json([
                    'message' => 'Jadwal bentrok dengan agenda lain pada jam yang sama.',
                    'conflicts' => $conflicts,
                ], 409);
            }
        }

        $schedule = Schedule::create([
            'user_id' => Auth::id(),
            'title' => $data['title'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'category' => $data['category'],
            'reminder_lead' => $data['reminder_lead'],
            'repeat_rule' => $data['repeat_rule'],
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json(['schedule' => $schedule], 201);
    }

    public function update(Request $request, Schedule $schedule)
    {
        if ($schedule->user_id !== Auth::id() && !Auth::user()->isKetua()) {
            return response()->json(['message' => 'Tidak memiliki akses mengubah jadwal ini.'], 403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'size:5'],
            'end_time' => ['required', 'string', 'size:5', 'after:start_time'],
            'category' => ['required', 'in:rapat,proker,akademik,ujian,deadline,kepanitiaan,keuangan,ibadah,pribadi'],
            'reminder_lead' => ['required', 'in:15m,1h,1d,3d'],
            'repeat_rule' => ['required', 'in:none,daily,weekly,monthly,yearly'],
            'notes' => ['nullable', 'string'],
            'force' => ['nullable', 'boolean'],
        ]);

        if (!$request->boolean('force')) {
            $conflicts = $this->findConflicts(Auth::id(), $data['date'], $data['start_time'], $data['end_time'], $schedule->id);
            if ($conflicts->isNotEmpty()) {
                return response()->json([
                    'message' => 'Jadwal bentrok dengan agenda lain pada jam yang sama.',
                    'conflicts' => $conflicts,
                ], 409);
            }
        }

        $schedule->update($data);

        return response()->json(['schedule' => $schedule->fresh()]);
    }

    public function toggleComplete(Schedule $schedule)
    {
        if ($schedule->user_id !== Auth::id() && !Auth::user()->isKetua()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $schedule->update(['is_completed' => !$schedule->is_completed]);
        return response()->json(['schedule' => $schedule]);
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->user_id !== Auth::id() && !Auth::user()->isKetua()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $schedule->delete();
        return response()->json(['deleted' => true]);
    }

    private function findConflicts(int $userId, string $date, string $start, string $end, ?int $ignoreId = null)
    {
        return Schedule::where('user_id', $userId)
            ->whereDate('date', $date)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                  ->where('end_time', '>', $start);
            })
            ->get(['id', 'title', 'start_time', 'end_time', 'category']);
    }
}
