<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table) {
            if (!Schema::hasColumn('vessel_change_apps', 'workflow_negative')) {
                $table->boolean('workflow_negative')->default(false)->after('workflow_step');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table) {
            if (Schema::hasColumn('vessel_change_apps', 'workflow_negative')) {
                $table->dropColumn('workflow_negative');
            }
        });
    }
};


