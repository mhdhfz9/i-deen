<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Satukan kategori storan: Tilawah Negeri + Puspen → tilawah; Hafazan Negeri + Puspen → hafazan.
     * Nilai puspen dipadam dahulu jika berkemungkinan bertindih dengan negeri selepas penggabungan.
     */
    public function up(): void
    {
        foreach (['tilawah' => ['tilawah-puspen', 'tilawah-negeri'], 'hafazan' => ['hafazan-puspen', 'hafazan-negeri']] as $canonical => $pair) {
            [$puspen, $negeri] = $pair;

            DB::table('marking_section_values')->where('kategori', $puspen)->delete();

            DB::table('marking_section_values')
                ->where('kategori', $negeri)
                ->update(['kategori' => $canonical]);

            DB::table('marking_criteria')->where('kategori', $puspen)->delete();

            DB::table('marking_criteria')
                ->where('kategori', $negeri)
                ->update(['kategori' => $canonical]);

            DB::table('marking_columns')->where('kategori', $puspen)->delete();

            DB::table('marking_columns')
                ->where('kategori', $negeri)
                ->update(['kategori' => $canonical]);
        }
    }

    public function down(): void
    {
        // Tiada rollback automatik — data telah digabungkan.
    }
};
