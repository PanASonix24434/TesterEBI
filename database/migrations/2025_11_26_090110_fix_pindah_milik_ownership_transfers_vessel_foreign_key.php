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
        Schema::table('pindah_milik_ownership_transfers', function (Blueprint $table) {
            // Drop the incorrect foreign key that references darat_vessels
            $table->dropForeign(['vessel_id']);

            // Add the correct foreign key that references vessels table
            $table->foreign('vessel_id')->references('id')->on('vessels')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pindah_milik_ownership_transfers', function (Blueprint $table) {
            // Revert back to the old foreign key
            $table->dropForeign(['vessel_id']);
            $table->foreign('vessel_id')->references('id')->on('darat_vessels')->nullOnDelete();
        });
    }
};
