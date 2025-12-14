<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->string('generated_vessel_no')->nullable()->after('review_support_date_kdp');
        });
    }

    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('generated_vessel_no');
        });
    }
};
