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
        Schema::create('sample_area_application_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sample_area_application_id');
            $table->foreign('sample_area_application_id','fk_payment_item_sa')->references('id')->on('sample_area_applications');
            $table->uuid('item_id');
            $table->double('payment_amount');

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
        Schema::dropIfExists('sample_area_application_details');
    }
};
