<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marking_section_values', function (Blueprint $table) {
            $table->foreignId('participant_id')
                ->nullable()
                ->after('judge_slot')
                ->constrained('participants')
                ->nullOnDelete();

            $table->dropUnique('section_user_judge_unique');
            $table->unique(
                ['event_id', 'kategori', 'user_id', 'judge_slot', 'section_key', 'participant_id'],
                'section_user_judge_part_unique'
            );
        });

        Schema::table('marking_criterion_values', function (Blueprint $table) {
            $table->foreignId('participant_id')
                ->nullable()
                ->after('judge_slot')
                ->constrained('participants')
                ->nullOnDelete();

            $table->dropUnique('criterion_user_judge_unique');
            $table->unique(
                ['marking_criterion_id', 'user_id', 'judge_slot', 'participant_id'],
                'criterion_user_judge_part_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('marking_criterion_values', function (Blueprint $table) {
            $table->dropUnique('criterion_user_judge_part_unique');
            $table->dropForeign(['participant_id']);
            $table->dropColumn('participant_id');
            $table->unique(['marking_criterion_id', 'user_id', 'judge_slot'], 'criterion_user_judge_unique');
        });

        Schema::table('marking_section_values', function (Blueprint $table) {
            $table->dropUnique('section_user_judge_part_unique');
            $table->dropForeign(['participant_id']);
            $table->dropColumn('participant_id');
            $table->unique(['event_id', 'kategori', 'user_id', 'judge_slot', 'section_key'], 'section_user_judge_unique');
        });
    }
};
