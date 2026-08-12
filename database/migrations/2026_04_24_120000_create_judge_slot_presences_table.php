<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('judge_slot_presences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('judge_slot', 20);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('last_seen_at');
            $table->timestamps();

            $table->unique(['event_id', 'judge_slot', 'user_id'], 'judge_slot_presence_unique');
            $table->index(['event_id', 'judge_slot', 'last_seen_at'], 'judge_slot_presence_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('judge_slot_presences');
    }
};
