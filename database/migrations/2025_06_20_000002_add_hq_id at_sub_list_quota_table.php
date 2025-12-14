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
        Schema::table('subsistence_list_quota', function (Blueprint $table) {
            $table->uuid('subsistence_list_quota_hq_id')->nullable();
            $table->foreign('subsistence_list_quota_hq_id')->references('id')->on('subsistence_list_quota_hqs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsistence_list_quota', function (Blueprint $table) {
            $table->dropColumn([
                'subsistence_list_quota_hq_id',
            ]);
        });
    }
};
