<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE boat_license_application_interview 
            MODIFY COLUMN interview_status ENUM(
                'pending',
                'scheduled',
                'interviewed',
                'cancelled',
                'completed',
                'rejected',
                'rescheduled'
            ) NULL DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE boat_license_application_interview 
            MODIFY COLUMN interview_status ENUM(
                'pending',
                'scheduled',
                'interviewed',
                'cancelled',
                'completed'
            ) NULL DEFAULT 'pending'
        ");
    }
};
