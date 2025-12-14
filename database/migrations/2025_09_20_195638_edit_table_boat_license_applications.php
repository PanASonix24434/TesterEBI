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
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->string('agree_terms')->nullable()->after('registered_awak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->dropColumn('agree_terms');
        });
    }
};
