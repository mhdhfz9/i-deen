<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marking_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('kategori', 64);
            $table->string('bahagian', 64)->nullable();
            $table->text('perkara_dihakimi');
            $table->unsignedSmallInteger('wajaran');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'kategori', 'bahagian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marking_criteria');
    }
};
