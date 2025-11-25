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
            if (!Schema::hasColumn('perakuans', 'type')) {
                $table->string('type')->nullable()->after('id')->comment('kvp07 or kvp08');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perakuans', function (Blueprint $table) {
            if (Schema::hasColumn('perakuans', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
