<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('nama', 255)->nullable()->after('giliran');
            $table->string('aadk_negeri', 255)->nullable()->after('nama');
            $table->string('jantina', 1)->nullable()->after('aadk_negeri');
            $table->string('ptj', 255)->nullable()->after('jantina');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['nama', 'aadk_negeri', 'jantina', 'ptj']);
        });
    }
};
