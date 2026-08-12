<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marking_criterion_values', function (Blueprint $table) {
            $table->string('judge_slot', 16)->default('juri_1')->after('user_id');
            $table->json('column_values')->nullable()->after('markah');

            $table->dropUnique('marking_criterion_values_marking_criterion_id_user_id_unique');
            $table->unique(['marking_criterion_id', 'user_id', 'judge_slot'], 'criterion_user_judge_unique');
        });

        Schema::table('marking_section_values', function (Blueprint $table) {
            $table->string('judge_slot', 16)->default('juri_1')->after('user_id');

            $table->dropUnique('marking_section_unique');
            $table->unique(['event_id', 'kategori', 'user_id', 'judge_slot', 'section_key'], 'section_user_judge_unique');
        });
    }

    public function down(): void
    {
        Schema::table('marking_section_values', function (Blueprint $table) {
            $table->dropUnique('section_user_judge_unique');
            $table->unique(['event_id', 'kategori', 'user_id', 'section_key'], 'marking_section_unique');
            $table->dropColumn('judge_slot');
        });

        Schema::table('marking_criterion_values', function (Blueprint $table) {
            $table->dropUnique('criterion_user_judge_unique');
            $table->unique(['marking_criterion_id', 'user_id']);
            $table->dropColumn(['judge_slot', 'column_values']);
        });
    }
};
