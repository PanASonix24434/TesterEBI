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
        Schema::table('mppi_vessel_log', function (Blueprint $table) {
            if (!Schema::hasColumn('mppi_vessel_log', 'payment_flag')) {
                $table->boolean('payment_flag')->nullable()->after('confirmation_flag');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mppi_vessel_log', function (Blueprint $table) {
            if (Schema::hasColumn('mppi_vessel_log', 'payment_flag')) {
                $table->dropColumn('payment_flag');
            }
        });
    }
};

