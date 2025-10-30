<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Safely change columns to UUID (CHAR(36)) without assuming FK names
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Only modify if not already a char/varchar
        try {
            $col = DB::select("SHOW COLUMNS FROM `ppv04a_vessel_application` LIKE 'application_type_id'");
            $type = $col[0]->Type ?? '';
            if (stripos($type, 'char') === false && stripos($type, 'varchar') === false) {
                DB::statement("ALTER TABLE `ppv04a_vessel_application` MODIFY `application_type_id` CHAR(36) NULL");
            }
        } catch (\Throwable $e) {}

        try {
            $col = DB::select("SHOW COLUMNS FROM `ppv04a_vessel_application` LIKE 'application_status_id'");
            $type = $col[0]->Type ?? '';
            if (stripos($type, 'char') === false && stripos($type, 'varchar') === false) {
                DB::statement("ALTER TABLE `ppv04a_vessel_application` MODIFY `application_status_id` CHAR(36) NULL");
            }
        } catch (\Throwable $e) {}

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Best-effort FK add (ignore failures if types/engines disagree)
        try {
            Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
                try { $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null'); } catch (\Throwable $e) {}
                try { $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null'); } catch (\Throwable $e) {}
            });
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        // Best-effort revert: drop FKs and switch back to unsignedInteger (if needed)
        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            try { $table->dropForeign(['application_type_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['application_status_id']); } catch (\Throwable $e) {}
        });
        try {
            DB::statement("ALTER TABLE `ppv04a_vessel_application` MODIFY `application_type_id` INT UNSIGNED NULL");
        } catch (\Throwable $e) {}
        try {
            DB::statement("ALTER TABLE `ppv04a_vessel_application` MODIFY `application_status_id` INT UNSIGNED NULL");
        } catch (\Throwable $e) {}
    }
};
