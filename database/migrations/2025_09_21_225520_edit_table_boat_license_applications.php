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
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->boolean('doc_completed')->default(false)->after('status');
            $table->string('review')->nullable()->after('doc_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->dropColumn('doc_completed');
            $table->dropColumn('review');
        });
    }
};
