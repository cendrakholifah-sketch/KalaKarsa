<?php

namespace App\Http\Controllers;

use App\Models\Proker;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProkerController extends Controller
{
    public function index()
    {
        $prokers = Proker::orderBy('start_date')->get();
        return response()->json(['prokers' => $prokers]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isKetua() && !$user->isKadiv()) {
            return response()->json(['message' => 'Hanya Ketua atau Kadiv yang dapat menambah program kerja.'], 403);
        }

        $data = $this->validateProker($request);
        if ($user->isKadiv()) {
            $data['division'] = $user->division;
        }

        $proker = Proker::create(array_merge($data, [
            'user_id' => $user->id,
            'color' => $this->divisionColor($data['division']),
        ]));

        if ($proker->sync_to_calendar) {
            $this->syncMilestones($proker);
        }

        return response()->json(['proker' => $proker], 201);
    }

    public function update(Request $request, Proker $proker)
    {
        $user = Auth::user();
        if (!$user->isKetua() && !($user->isKadiv() && $proker->division === $user->division)) {
            return response()->json(['message' => 'Anda hanya dapat mengubah proker divisi Anda sendiri.'], 403);
        }

        $data = $this->validateProker($request);
        if ($user->isKadiv()) {
            $data['division'] = $user->division;
        }

        $proker->update(array_merge($data, [
            'color' => $this->divisionColor($data['division']),
        ]));

        // Re-sync calendar milestones
        Schedule::where('proker_id', $proker->id)->delete();
        if ($proker->sync_to_calendar) {
            $this->syncMilestones($proker);
        }

        return response()->json(['proker' => $proker->fresh()]);
    }

    public function destroy(Proker $proker)
    {
        $user = Auth::user();
        if (!$user->isKetua() && !($user->isKadiv() && $proker->division === $user->division)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $proker->delete();
        return response()->json(['deleted' => true]);
    }

    private function validateProker(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'division' => ['required', 'string', 'max:80'],
            'pic_name' => ['required', 'string', 'max:100'],
            'period' => ['required', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:direncanakan,berjalan,selesai,tertunda'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'sync_to_calendar' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);
    }

    private function syncMilestones(Proker $proker): void
    {
        $start = Carbon::parse($proker->start_date);
        $end = Carbon::parse($proker->end_date);

        $milestones = [
            [
                'title' => "[Persiapan H-7] {$proker->title}",
                'date' => $start->copy()->subDays(7)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '10:00',
                'category' => 'proker',
                'reminder_lead' => '1d',
            ],
            [
                'title' => "[Mulai Proker] {$proker->title}",
                'date' => $start->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'category' => 'proker',
                'reminder_lead' => '1d',
            ],
            [
                'title' => "[Deadline LPJ] {$proker->title}",
                'date' => $end->copy()->addDays(3)->toDateString(),
                'start_time' => '17:00',
                'end_time' => '18:00',
                'category' => 'deadline',
                'reminder_lead' => '3d',
            ],
        ];

        foreach ($milestones as $m) {
            Schedule::create([
                'user_id' => $proker->user_id,
                'proker_id' => $proker->id,
                'title' => $m['title'],
                'date' => $m['date'],
                'start_time' => $m['start_time'],
                'end_time' => $m['end_time'],
                'category' => $m['category'],
                'reminder_lead' => $m['reminder_lead'],
                'repeat_rule' => 'none',
                'is_milestone' => true,
                'notes' => "Sinkronisasi otomatis dari Timeline Kepengurusan ({$proker->division} • PJ: {$proker->pic_name}).",
            ]);
        }
    }

    private function divisionColor(string $division): string
    {
        return match ($division) {
            'BPH Inti' => '#2563eb',
            'Acara & Program' => '#c2410c',
            'Humas & Media' => '#0284c7',
            'PSDM' => '#059669',
            'Dana & Usaha' => '#b45309',
            default => '#3f3f46',
        };
    }
}
