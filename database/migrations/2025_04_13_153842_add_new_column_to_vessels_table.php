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
        if (!Schema::hasTable('vessels')) {
            return;
        }

        Schema::table('vessels', function (Blueprint $table) {
            if (!Schema::hasColumn('vessels', 'vessel_no')) {
                $table->string('vessel_no')->nullable();
            }

            if (!Schema::hasColumn('vessels', 'zone')) {
                $table->string('zone')->nullable();
            }

            if (!Schema::hasColumn('vessels', 'start_date')) {
                $table->dateTime('start_date')->nullable();
            }

            if (!Schema::hasColumn('vessels', 'end_date')) {
                $table->dateTime('end_date')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('vessels')) {
            return;
        }

        Schema::table('vessels', function (Blueprint $table) {
            if (Schema::hasColumn('vessels', 'end_date')) {
                $table->dropColumn('end_date');
            }
            if (Schema::hasColumn('vessels', 'start_date')) {
                $table->dropColumn('start_date');
            }
            if (Schema::hasColumn('vessels', 'zone')) {
                $table->dropColumn('zone');
            }
            if (Schema::hasColumn('vessels', 'vessel_no')) {
                $table->dropColumn('vessel_no');
            }
        });
    }
};
