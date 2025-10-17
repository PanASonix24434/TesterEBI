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
        Schema::create('shells_quota_payment_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('shells_quota_payment_id');
            $table->foreign('shells_quota_payment_id')->references('id')->on('shells_quota_payments');
            $table->uuid('shell_quota_item_id');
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
        Schema::dropIfExists('shells_quota_payment_details');
    }
};
