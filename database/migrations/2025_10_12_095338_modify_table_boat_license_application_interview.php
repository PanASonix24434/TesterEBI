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
            $table->string('interview_result')->nullable()->after('interview_status');
            $table->string('interview_docs')->nullable()->after('interview_result');
            $table->string('interview_remarks_fa')->after('interview_docs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn(['interview_result', 'interview_docs', 'interview_remarks_fa']);
        });
    }
};
