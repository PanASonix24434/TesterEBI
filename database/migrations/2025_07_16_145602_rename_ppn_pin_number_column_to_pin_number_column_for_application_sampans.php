<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class RenamePPNPinNumberColumnToPinNumberColumnForApplicationSampans extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL for MariaDB compatibility
        DB::statement('ALTER TABLE application_sampans CHANGE ppn_pin_number pin_number VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Use raw SQL for MariaDB compatibility
        DB::statement('ALTER TABLE application_sampans CHANGE pin_number ppn_pin_number VARCHAR(255) NULL');
    }
}
