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
        Schema::create('g_k_01__application_inspections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gk01_applications_id');
            $table->foreign('gk01_applications_id','gk01_inspection')->references('id')->on('g_k_01__applications');
            $table->integer('version');
            $table->uuid('inspection_status')->default('Pending');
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
        Schema::dropIfExists('g_k_01__application_inspections');
    }
};
