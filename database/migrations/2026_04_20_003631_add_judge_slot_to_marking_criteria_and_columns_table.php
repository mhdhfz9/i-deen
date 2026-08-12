<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marking_columns', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'kategori', 'field_key']);
            $table->string('judge_slot', 16)->default('juri_1')->after('kategori');
            $table->unique(['event_id', 'kategori', 'judge_slot', 'field_key'], 'marking_columns_event_kategori_judge_field_unique');
        });

        Schema::table('marking_criteria', function (Blueprint $table) {
            $table->string('judge_slot', 16)->default('juri_1')->after('kategori');
            $table->index(['event_id', 'kategori', 'judge_slot']);
        });
    }

    public function down(): void
    {
        Schema::table('marking_criteria', function (Blueprint $table) {
            $table->dropIndex(['event_id', 'kategori', 'judge_slot']);
            $table->dropColumn('judge_slot');
        });

        Schema::table('marking_columns', function (Blueprint $table) {
            $table->dropUnique('marking_columns_event_kategori_judge_field_unique');
            $table->dropColumn('judge_slot');
            $table->unique(['event_id', 'kategori', 'field_key']);
        });
    }
};
