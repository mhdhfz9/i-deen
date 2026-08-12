<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('kategori', 64);
            $table->unsignedSmallInteger('giliran');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'kategori']);
            $table->unique(['event_id', 'kategori', 'giliran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
