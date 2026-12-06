<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prokers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('division');
            $table->string('pic_name');
            $table->string('period')->default('2026/2027');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('direncanakan'); // direncanakan, berjalan, selesai, tertunda
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('color')->default('#1d4ed8');
            $table->boolean('sync_to_calendar')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prokers');
    }
};
