<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('anggota')->after('password'); // ketua, kadiv, anggota
            $table->string('division')->default('Umum')->after('role');
            $table->string('telegram_bot_token')->nullable()->after('division');
            $table->string('telegram_chat_id')->nullable()->after('telegram_bot_token');
            $table->string('whatsapp_number')->nullable()->after('telegram_chat_id');
            $table->boolean('notify_telegram')->default(false)->after('whatsapp_number');
            $table->boolean('notify_email')->default(true)->after('notify_telegram');
            $table->boolean('notify_browser')->default(true)->after('notify_email');
            $table->string('daily_digest_time')->default('07:00')->after('notify_browser');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'division', 'telegram_bot_token', 'telegram_chat_id',
                'whatsapp_number', 'notify_telegram', 'notify_email',
                'notify_browser', 'daily_digest_time',
            ]);
        });
    }
};
