<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marking_columns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('kategori', 64);
            $table->string('label');
            $table->string('field_key', 64);
            $table->string('input_type', 32)->default('text');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'kategori']);
            $table->unique(['event_id', 'kategori', 'field_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marking_columns');
    }
};
