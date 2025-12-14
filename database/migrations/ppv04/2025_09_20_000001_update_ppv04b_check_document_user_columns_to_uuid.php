<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `fad_reviewer_id` CHAR(36) NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `kdp_reviewer_id` CHAR(36) NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `created_by` CHAR(36) NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `updated_by` CHAR(36) NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `deleted_by` CHAR(36) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `fad_reviewer_id` BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `kdp_reviewer_id` BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `created_by` BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `updated_by` BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE `ppv04b_check_document` MODIFY `deleted_by` BIGINT UNSIGNED NULL");
    }
};
