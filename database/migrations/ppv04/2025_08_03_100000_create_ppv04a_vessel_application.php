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
        Schema::create('ppv04a_vessel_application', function (Blueprint $table) {
            // Primary key as UUID
            $table->uuid('id')->primary();

            // Core relations (UUIDs across this project)
            $table->uuid('user_id')->nullable();
            $table->uuid('vessel_id')->nullable();
            $table->uuid('application_type_id')->nullable();
            $table->uuid('application_status_id')->nullable();

            // Application fields used by the model
            $table->string('ref_no')->nullable();
            $table->string('approval_no')->nullable();
            $table->string('general_arrangement_path')->nullable();
            $table->string('approval_ga_no')->nullable();
            $table->string('appointment_shipyard_letter_path')->nullable();
            $table->string('shipyard')->nullable();
            $table->string('pin_no')->nullable();
            $table->string('ssd_no')->nullable();
            $table->string('old_ssd_license')->nullable();
            $table->string('old_ssd_grant')->nullable();
            $table->string('sequence_no', 50)->nullable();
            $table->string('status', 50)->nullable();

            // Flags reflected in casts
            $table->boolean('is_ganti_kulit')->nullable();
            $table->boolean('is_appeal')->nullable();
            $table->boolean('is_complete')->nullable();
            $table->boolean('is_approved')->nullable();
            $table->boolean('is_active')->default(true);

            // Audit fields
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for common lookups
            $table->index('user_id');
            $table->index('vessel_id');
            $table->index('application_type_id');
            $table->index('application_status_id');

            // Foreign keys (match UUID PKs in related tables)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('set null');
            $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null');
            $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null');

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_application');
    }
};
