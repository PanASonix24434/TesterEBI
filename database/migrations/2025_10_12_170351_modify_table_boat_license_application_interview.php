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
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->string('interview_result_ppn')->nullable()->after('interview_docs');
            $table->string('interview_remarks_ppn')->nullable()->after('interview_result_ppn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn(['interview_result_ppn', 'interview_remarks_ppn']);
        });
    }
};
