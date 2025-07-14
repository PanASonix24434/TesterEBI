<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->date('lpi_date')->nullable();
            // Adjust 'after' to place it where you prefer
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('lpi_date');
        });
    }
};
