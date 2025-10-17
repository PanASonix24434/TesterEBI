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
        Schema::create('cultured_shell_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cultured_shells_id');
            $table->foreign('cultured_shells_id','fk_payment_item_cultured')->references('id')->on('cultured_shells');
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
        Schema::dropIfExists('cultured_shell_details');
    }
};
