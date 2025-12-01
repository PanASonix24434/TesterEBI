<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->date('resit_date')->nullable()->after('resit_no');
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->dropColumn('resit_date');
        });
    }
};