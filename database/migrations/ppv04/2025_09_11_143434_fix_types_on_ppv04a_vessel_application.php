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
        // Determine the type of code_masters.id to ensure FK type compatibility
        $isUuid = false;
        try {
            $col = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM code_masters LIKE 'id'");
            if (!empty($col)) {
                $type = $col[0]->Type ?? '';
                $isUuid = stripos($type, 'char') !== false; // uuid is usually char(36)
            }
        } catch (\Throwable $e) {
            // If we can't detect, safer to skip to avoid breaking installs
            return;
        }

        // If code_masters.id is UUID, skip this legacy migration entirely (v2 handles types correctly)
        if ($isUuid) {
            return;
        }

        // Otherwise, ensure columns are integer-based and add FKs
        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            try { $table->dropForeign(['application_type_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['application_status_id']); } catch (\Throwable $e) {}
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_type_id')) {
                $table->dropColumn('application_type_id');
            }
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_status_id')) {
                $table->dropColumn('application_status_id');
            }
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            $table->unsignedInteger('application_type_id')->nullable()->after('vessel_id');
            $table->unsignedInteger('application_status_id')->nullable()->after('application_type_id');

            $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null');
            $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Attempt to restore original uuid columns (best-effort)
        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            try { $table->dropForeign(['application_type_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['application_status_id']); } catch (\Throwable $e) {}
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_type_id')) {
                $table->dropColumn('application_type_id');
            }
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_status_id')) {
                $table->dropColumn('application_status_id');
            }
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            $table->uuid('application_type_id')->nullable()->after('vessel_id');
            $table->uuid('application_status_id')->nullable()->after('application_type_id');

            $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null');
            $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null');
        });
    }
};
