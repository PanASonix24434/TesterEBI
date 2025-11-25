<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('perakuans', function (Blueprint $table) {
            if (!Schema::hasColumn('perakuans', 'no_vesel')) {
                $table->string('no_vesel')->nullable()->comment('Vessel registration number');
            }
            if (!Schema::hasColumn('perakuans', 'zon')) {
                $table->string('zon')->nullable()->comment('Zone - A, B, C, C2, C3');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perakuans', function (Blueprint $table) {
            if (Schema::hasColumn('perakuans', 'no_vesel')) {
                $table->dropColumn('no_vesel');
            }
            if (Schema::hasColumn('perakuans', 'zon')) {
                $table->dropColumn('zon');
            }
        });
    }
};
