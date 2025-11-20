<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vessel_license_application_trails')) {
            return;
        }

        $hasUuid = Schema::hasColumn('vessel_license_application_trails', 'uuid');
        $hasId = Schema::hasColumn('vessel_license_application_trails', 'id');

        if ($hasUuid && !$hasId) {
            DB::statement('ALTER TABLE `vessel_license_application_trails` CHANGE `uuid` `id` CHAR(36) NOT NULL');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('vessel_license_application_trails')) {
            return;
        }

        $hasId = Schema::hasColumn('vessel_license_application_trails', 'id');
        $hasUuid = Schema::hasColumn('vessel_license_application_trails', 'uuid');

        if ($hasId && !$hasUuid) {
            DB::statement('ALTER TABLE `vessel_license_application_trails` CHANGE `id` `uuid` CHAR(36) NOT NULL');
        }
    }
};
