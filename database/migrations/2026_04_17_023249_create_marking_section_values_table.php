<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marking_section_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('kategori', 64);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('section_key', 32);
            $table->text('catatan')->nullable();
            $table->unsignedSmallInteger('markah')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'kategori', 'user_id', 'section_key'], 'marking_section_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marking_section_values');
    }
};
