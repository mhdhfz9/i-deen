<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marking_criterion_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marking_criterion_id')->constrained('marking_criteria')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->unsignedSmallInteger('markah')->nullable();
            $table->timestamps();

            $table->unique(['marking_criterion_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marking_criterion_values');
    }
};
