<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->string('license_ssd_no')->nullable();
            $table->string('grant_ssd_no')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('license_ssd_no');
            $table->dropColumn('grant_ssd_no');
        });
    }
};

