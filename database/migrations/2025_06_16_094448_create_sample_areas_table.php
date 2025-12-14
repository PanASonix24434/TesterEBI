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
        Schema::create('sample_areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->json('location');
            $table->string('land_area');
            $table->uuid('state_id')->nullable();
            $table->uuid('district_id')->nullable();
            $table->uuid('hub_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('issued_date')->nullable();
            $table->string('reference')->nullable();
            $table->uuid('status_id');
            $table->string('signature_name')->nullable();
            $table->string('signature_title')->nullable();
            $table->string('signature_reference')->nullable();
            $table->string('signature_path')->nullable();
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
        Schema::dropIfExists('sample_areas');
    }

};
