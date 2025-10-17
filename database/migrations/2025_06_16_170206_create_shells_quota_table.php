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
        Schema::create('shells_quota', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('vessel_no');
            $table->string('ref_no')->nullable();
            $table->string('skl_license_no');
            $table->date('skl_license_date' );
            $table->date('skl_expiry_date');
            $table->string('license_tol');
            $table->float('seeds_size');
            $table->string('license_file');
            $table->tinyInteger('license_confirmation')->nullable();
            $table->json('location')->nullable();
            $table->float('land_area')->nullable();
            $table->tinyInteger('acknowledgment')->nullable();
            $table->string('pin')->nullable();
            $table->string('ssd_grant')->nullable();
            $table->string('ssd_kpn')->nullable();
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
        Schema::dropIfExists('shells_quota');
    }
};
