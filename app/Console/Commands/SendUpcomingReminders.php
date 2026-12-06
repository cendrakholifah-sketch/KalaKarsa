<?php

namespace App\Console\Commands;

use App\Models\NotificationLog;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SendUpcomingReminders extends Command
{
    protected $signature = 'app:send-upcoming-reminders';
    protected $description = 'Kirim ringkasan jadwal mendatang ke pengguna (Telegram / Log)';

    public function handle(): int
    {
        $today = Carbon::today();
        $tomorrow = $today->copy()->addDay();

        $users = User::all();
        foreach ($users as $user) {
            $schedules = Schedule::where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)->orWhere('is_milestone', true);
                })
                ->whereBetween('date', [$today->toDateString(), $tomorrow->toDateString()])
                ->orderBy('date')
                ->orderBy('start_time')
                ->get();

            if ($schedules->isEmpty()) {
                continue;
            }

            $lines = ["Agenda KalaKarsa untuk {$user->name}:"];
            foreach ($schedules as $s) {
                $tag = $s->date->isToday() ? 'Hari Ini' : 'Besok';
                $lines[] = "• [{$tag} {$s->start_time}] {$s->title}";
            }
            $message = implode("\n", $lines);

            $channel = 'app';
            $status = 'sent';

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

            NotificationLog::create([
                'user_id' => $user->id,
                'channel' => $channel,
                'message' => $message,
                'status' => $status,
                'sent_at' => now(),
            ]);

            $this->info("Reminder processed for {$user->email} via {$channel} ({$status}).");
        }

        return self::SUCCESS;
    }
}
