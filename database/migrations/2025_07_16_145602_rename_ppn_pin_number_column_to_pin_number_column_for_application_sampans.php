<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenamePPNPinNumberColumnToPinNumberColumnForApplicationSampans extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->renameColumn('ppn_pin_number', 'pin_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->renameColumn('pin_number', 'ppn_pin_number');
        });
    }
}
