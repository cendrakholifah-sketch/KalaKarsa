<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('proker_id')->nullable()->constrained('prokers')->cascadeOnDelete();
            $table->string('title');
            $table->date('date');
            $table->string('start_time', 5);
            $table->string('end_time', 5);
            $table->string('category')->default('rapat'); // rapat, proker, deadline, pribadi
            $table->string('reminder_lead')->default('1d'); // 15m, 1h, 1d, 3d
            $table->string('repeat_rule')->default('none'); // none, daily, weekly, monthly, yearly
            $table->boolean('is_milestone')->default(false);
            $table->boolean('is_completed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
