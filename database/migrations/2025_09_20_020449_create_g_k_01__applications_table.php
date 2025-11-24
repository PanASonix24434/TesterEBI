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
        Schema::create('g_k_01__applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('application_type', ['A', 'B']);
            $table->string('reason');
            $table->string('reason_other')->nullable();
            $table->string('vessel_type');
            $table->string('hull_type');
            $table->boolean('has_grant');
            $table->string('grant_serial_number')->nullable();
            $table->string('grant_disposal_hull')->nullable();
            $table->string('grant_vessel_number')->nullable();
            $table->uuid('state_id')->nullable();
            $table->uuid('shipyard_id')->nullable();
            $table->string( 'shipyard_other_name')->nullable();
            $table->string('build_cost')->nullable();
            $table->string('vessel_reg_no')->nullable();
            $table->string('engine_type')->nullable();
            $table->json('engine_brand')->nullable();
            $table->json('engine_model')->nullable();
            $table->json('engine_horse_power')->nullable();
            $table->json('engine_serial_number')->nullable();
            $table->string('hull_length')->nullable();
            $table->string('hull_width')->nullable();
            $table->string('hull_depth')->nullable();
            $table->string('hull_grt')->nullable();
            $table->boolean('need_inspection')->nullable();
            $table->timestamp('inspection_date')->nullable();
            $table->string('inspection_place')->nullable();
            $table->string('sebab_rayuan')->nullable();
            $table->string('fail_sokongan_rayuan')->nullable();
            $table->string('ref_no')->nullable();
            $table->uuid('status_id');
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_k_01__applications');
    }
};
