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
            $table->enum('current_step', [
                'MAKLUMAT_PEMOHON',
                'MAKLUMAT_PERMOHONAN',
                'DOKUMEN_PERMOHONAN',
                'PERAKUAN'
            ])->default('MAKLUMAT_PEMOHON')->after('status');
            $table->string('fisherman_status')->nullable()->after('owner_state');
            $table->string('total_income')->nullable()->after('fisherman_status');
            $table->string('retirement_status')->nullable()->after('total_income');
            $table->string('permanent_job')->nullable()->after('retirement_status');
            $table->string('boat_ownership')->nullable()->after('permanent_job');
            $table->string('experience')->nullable()->after('boat_ownership');
            $table->boolean('applicant_is_bumiputera')->nullable()->default(false)->after('experience');
            $table->string('aid_receipent')->nullable()->after('applicant_is_bumiputera');
            $table->string('registered_awak')->nullable()->after('aid_receipent');
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->dropColumn([
                'current_step',
                'fisherman_status',
                'total_income',
                'retirement_status',
                'permanent_job',
                'boat_ownership',
                'experience',
                'applicant_is_bumiputera',
                'aid_receipent',
                'registered_awak'
            ]);
        });
    }
};
