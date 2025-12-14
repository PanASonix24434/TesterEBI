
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
        Schema::create('ppv04b_payment', function (Blueprint $table) {
            // Primary key (UUID) to mirror the PPV04B model's identifier style
            $table->uuid('id')->primary();

            // Link back to the PPV04B application record
            $table->uuid('ppv04b_id');

            // Receipt number captured from the payment tab form
            $table->string('receipt_number', 100);

            // Receipt date captured from the payment tab form
            $table->date('receipt_date')->nullable();

            // File path to the uploaded receipt attachment
            $table->string('receipt_file_path')->nullable();

            // Total amount of the receipt (in Ringgit Malaysia)
            $table->decimal('receipt_total_amount', 12, 2)->default(0);

            // JSON payload containing the line items keyed by description and amount
            $table->json('receipt_items')->nullable();

            // Audit: record creator of the payment entry
            $table->uuid('created_by')->nullable();

            // Audit: record updater of the payment entry
            $table->uuid('updated_by')->nullable();

            // Audit: record deleter of the payment entry
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('ppv04b_id')
                ->references('id')
                ->on('ppv04bs')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_payment');
    }
};