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
        // Create table if not exists (idempotent on dev DBs)
        if (!Schema::hasTable('ppv04a_vessel_extra_file')) {
            Schema::create('ppv04a_vessel_extra_file', function (Blueprint $table) {
                $table->uuid('application_id');
                $table->string('file_path');
                $table->string('file_name');

                $table->timestamps();
                $table->softDeletes();

                $table->foreign('application_id')
                    ->references('id')
                    ->on('ppv04a_vessel_application')
                    ->onDelete('cascade');
            });
        } else {
            // Ensure FK exists when table was pre-created without constraints
            Schema::table('ppv04a_vessel_extra_file', function (Blueprint $table) {
                // Column should exist based on prior create, but keep it safe
                if (!Schema::hasColumn('ppv04a_vessel_extra_file', 'application_id')) {
                    $table->uuid('application_id');
                }
                // Add FK (will succeed if not present)
                $table->foreign('application_id')
                    ->references('id')
                    ->on('ppv04a_vessel_application')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_extra_file');
    }
};
