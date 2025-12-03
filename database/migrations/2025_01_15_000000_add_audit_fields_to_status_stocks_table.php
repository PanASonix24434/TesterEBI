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
        Schema::table('status_stocks', function (Blueprint $table) {
            // Only add deleted_at column if it doesn't exist
            if (!Schema::hasColumn('status_stocks', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
            // Add audit fields if they don't exist
            if (!Schema::hasColumn('status_stocks', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('deleted_at');
            }
            if (!Schema::hasColumn('status_stocks', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('status_stocks', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('updated_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('status_stocks', function (Blueprint $table) {
            if (Schema::hasColumn('status_stocks', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
            if (Schema::hasColumn('status_stocks', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('status_stocks', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('status_stocks', 'deleted_at')) {
                $table->dropColumn('deleted_at');
            }
        });
    }
}; 