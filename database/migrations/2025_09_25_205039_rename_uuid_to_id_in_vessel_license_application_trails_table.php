<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_license_application_trails', function (Blueprint $table) {
            $table->renameColumn('uuid', 'id');
        });

        Schema::table('vessel_license_application_trails', function (Blueprint $table) {
            $table->uuid('id')->primary()->change();
        });
    }

    public function down(): void
    {
        Schema::table('vessel_license_application_trails', function (Blueprint $table) {
            $table->renameColumn('id', 'uuid');
        });
    }
};
