<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppv35_vessel_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('application_id')->nullable()->index();
            $table->foreign('application_id')
                  ->references('id')
                  ->on('mppi_vessel_application')
                  ->onDelete('cascade');

            $table->string('receipt_no', 100)->nullable();
            $table->date('receipt_date')->nullable();
            $table->string('attachment_path')->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();

            // Audit fields
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv35_vessel_payments');
    }
};
