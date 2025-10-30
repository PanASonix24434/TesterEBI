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
        Schema::create('ppv35_vessel_payment_items', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Foreign key to ppv35_vessel_payments (ZonABVesselPayment)
            $table->uuid('payment_id')->nullable()->index();
            $table->foreign('payment_id')
                  ->references('id')
                  ->on('ppv35_vessel_payments')
                  ->onDelete('cascade');

            // Item details
            $table->string('item', 255)->nullable()->comment('Item description/perihal');
            $table->decimal('amount', 12, 2)->nullable()->comment('Item amount in RM');

            // Audit fields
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
        Schema::dropIfExists('ppv35_vessel_payment_items');
    }
};

