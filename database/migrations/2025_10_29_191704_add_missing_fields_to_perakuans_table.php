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
            // Date fields for kelulusan perolehan
            if (!Schema::hasColumn('perakuans', 'tarikh_mula_kelulusan')) {
                $table->date('tarikh_mula_kelulusan')->nullable()->after('justifikasi_perolehan');
            }
            if (!Schema::hasColumn('perakuans', 'tarikh_tamat_kelulusan')) {
                $table->date('tarikh_tamat_kelulusan')->nullable()->after('tarikh_mula_kelulusan');
            }
            
            // Selected permits (JSON field for storing array of permit IDs)
            if (!Schema::hasColumn('perakuans', 'selected_permits')) {
                $table->text('selected_permits')->nullable()->after('kelulusan_perolehan_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perakuans', function (Blueprint $table) {
            if (Schema::hasColumn('perakuans', 'tarikh_mula_kelulusan')) {
                $table->dropColumn('tarikh_mula_kelulusan');
            }
            if (Schema::hasColumn('perakuans', 'tarikh_tamat_kelulusan')) {
                $table->dropColumn('tarikh_tamat_kelulusan');
            }
            if (Schema::hasColumn('perakuans', 'selected_permits')) {
                $table->dropColumn('selected_permits');
            }
        });
    }
};
