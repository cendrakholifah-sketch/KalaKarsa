<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class NotificationSettingController extends Controller
{
    public function getUpcoming()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $limit = $today->copy()->addDays(30);

        $upcoming = Schedule::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('is_milestone', true);
            })
            ->whereBetween('date', [$today->toDateString(), $limit->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->map(function ($s) use ($today) {
                $diffDays = $today->diffInDays(Carbon::parse($s->date), false);
                return [
                    'id' => $s->id,
                    'title' => $s->title,
                    'date' => $s->date->format('Y-m-d'),
                    'start_time' => $s->start_time,
                    'end_time' => $s->end_time,
                    'category' => $s->category,
                    'reminder_lead' => $s->reminder_lead,
                    'is_milestone' => $s->is_milestone,
                    'notes' => $s->notes,
                    'diff_days' => (int) $diffDays,
                ];
            });

        $logs = NotificationLog::where('user_id', $user->id)
            ->orderByDesc('sent_at')
            ->limit(12)
            ->get();

        return response()->json([
            'upcoming' => $upcoming,
            'logs' => $logs,
            'settings' => [
                'telegram_chat_id' => $user->telegram_chat_id,
                'has_telegram_token' => !empty($user->telegram_bot_token),
                'whatsapp_number' => $user->whatsapp_number,
                'notify_telegram' => $user->notify_telegram,
                'notify_email' => $user->notify_email,
                'notify_browser' => $user->notify_browser,
                'daily_digest_time' => $user->daily_digest_time,
            ],
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'telegram_bot_token' => ['nullable', 'string', 'max:255'],
            'telegram_chat_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'notify_telegram' => ['required', 'boolean'],
            'notify_email' => ['required', 'boolean'],
            'notify_browser' => ['required', 'boolean'],
            'daily_digest_time' => ['required', 'string', 'size:5'],
        ]);

        $user = Auth::user();
        if (empty($data['telegram_bot_token'])) {
            unset($data['telegram_bot_token']);
        }

        $user->update($data);

        return response()->json(['saved' => true]);
    }

    public function sendTestDigest()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $tomorrow = $today->copy()->addDay();

        $items = Schedule::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('is_milestone', true);
            })
            ->whereBetween('date', [$today->toDateString(), $tomorrow->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $lines = ["Ringkasan Jadwal KalaKarsa ({$user->name}):"];
        if ($items->isEmpty()) {
            $lines[] = "- Tidak ada jadwal untuk hari ini & besok.";
        } else {
            foreach ($items as $item) {
                $tag = $item->date->isToday() ? 'Hari Ini' : 'Besok';
                $lines[] = "- [{$tag} {$item->start_time}] {$item->title}";
            }
        }
        $message = implode("\n", $lines);

        $channel = 'app';
        $status = 'simulated';

        if ($user->notify_telegram && $user->telegram_bot_token && $user->telegram_chat_id) {
            $channel = 'telegram';
            try {
                $res = Http::timeout(6)->post("https://api.telegram.org/bot{$user->telegram_bot_token}/sendMessage", [
                    'chat_id' => $user->telegram_chat_id,
                    'text' => $message,
                ]);
                $status = $res->successful() ? 'sent' : 'failed';
            } catch (\Throwable $e) {
                $status = 'failed';
            }
        }

        $log = NotificationLog::create([
            'user_id' => $user->id,
            'channel' => $channel,
            'message' => $message,
            'status' => $status,
            'sent_at' => now(),
        ]);

        return response()->json([
            'log' => $log,
            'preview' => $message,
            'status' => $status,
            'channel' => $channel,
        ]);
    }
}
