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
        if (!Schema::hasColumn('vessel_license_applications', 'ref_no')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->string('ref_no')->nullable()->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('ref_no');   
        });
    }
};
