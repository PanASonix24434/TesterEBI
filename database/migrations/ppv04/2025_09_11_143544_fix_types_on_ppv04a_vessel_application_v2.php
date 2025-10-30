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
        // Detect code_masters.id type (uuid char vs integer)
        $isUuid = false;
        try {
            $col = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM code_masters LIKE 'id'");
            if (!empty($col)) {
                $type = $col[0]->Type ?? '';
                $isUuid = stripos($type, 'char') !== false; // typical uuid columns are char(36)
            }
        } catch (\Throwable $e) {}

        // Drop FKs first to allow dropping columns safely
        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            try { $table->dropForeign(['application_type_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['application_status_id']); } catch (\Throwable $e) {}
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) {
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_type_id')) {
                try { $table->dropColumn('application_type_id'); } catch (\Throwable $e) {}
            }
            if (Schema::hasColumn('ppv04a_vessel_application', 'application_status_id')) {
                try { $table->dropColumn('application_status_id'); } catch (\Throwable $e) {}
            }
        });

        Schema::table('ppv04a_vessel_application', function (Blueprint $table) use ($isUuid) {
            if ($isUuid) {
                $table->uuid('application_type_id')->nullable()->after('vessel_id');
                $table->uuid('application_status_id')->nullable()->after('application_type_id');
            } else {
                $table->unsignedInteger('application_type_id')->nullable()->after('vessel_id');
                $table->unsignedInteger('application_status_id')->nullable()->after('application_type_id');
            }

            // Add FKs
            try { $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null'); } catch (\Throwable $e) {}
            try { $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null'); } catch (\Throwable $e) {}
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Best effort revert to previous state (uuid)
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
