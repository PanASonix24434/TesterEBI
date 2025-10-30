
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
        Schema::create('ppv04b_print_license_grant', function (Blueprint $table) {
            // Primary key (UUID) to mirror PPV04B identifier style
            $table->uuid('id')->primary();

            // Foreign key back to PPV04B application (UUID primary key from App\Models\Ppv04b)
            $table->uuid('ppv04b_id');

            // ========== Stage 1: Payment receipt details & verification ==========

            // Receipt number shown in the payment verification tab
            $table->string('receipt_number', 100)->nullable();

            // Receipt date captured from the payment verification tab
            $table->date('receipt_date')->nullable();

            // File path to the uploaded receipt attachment
            $table->string('receipt_file_path')->nullable();

            // Total amount of the receipt (in Ringgit Malaysia)
            $table->decimal('receipt_total_amount', 12, 2)->default(0);

            // JSON payload containing the receipt line items (description & amount)
            $table->json('receipt_items')->nullable();

            // Flag from "Semakan" radio (1 = lengkap, 0 = tidak lengkap)
            $table->boolean('support_review_flag')->nullable();

            // Officer who performed the Semakan (UUID reference to users table)
            $table->uuid('support_reviewed_by')->nullable();

            // Timestamp for when Semakan was completed
            $table->timestamp('support_reviewed_at')->nullable();

            // Flag from "Pengesahan Bayaran" radio (1 = sah, 0 = tidak sah)
            $table->boolean('payment_confirmation_flag')->nullable();

            // Officer who confirmed the payment (UUID reference)
            $table->uuid('payment_confirmed_by')->nullable();

            // Timestamp for when the payment confirmation occurred
            $table->timestamp('payment_confirmed_at')->nullable();

            // Text area value captured from "Ulasan"
            $table->text('support_remarks')->nullable();

            // ========== Stage 2: PIN verification & print tracking ==========

            // Last four/reference for the PIN used to unlock printing (for audit trail)
            $table->string('pin_reference_last4', 10)->nullable();

            // Officer who verified the PIN (UUID reference)
            $table->uuid('pin_verified_by')->nullable();

            // Timestamp for when PIN verification succeeded
            $table->timestamp('pin_verified_at')->nullable();

            // ===== License print tracking (Stage 2) =====

            // License number that will be printed on the physical license
            $table->string('license_number', 100)->nullable();

            // Latest serial number assigned to the license paper
            $table->string('license_serial_number', 100)->nullable();

            // Current status of the license printing workflow (e.g. pending, lulus, rosak)
            $table->string('license_status', 50)->default('pending');

            // Officer responsible for the latest license print action
            $table->uuid('license_printed_by')->nullable();

            // Timestamp for the latest license print action
            $table->timestamp('license_printed_at')->nullable();

            // Reason captured when the license print result is marked as defective
            $table->string('license_defect_reason')->nullable();

            // Additional notes when the license print is defective
            $table->text('license_defect_notes')->nullable();

            // JSON array recording every license print attempt (time, serial, result, notes)
            $table->json('license_print_history')->nullable();

            // ===== Grant print tracking (Stage 2) =====

            // Grant number that will be printed on the physical grant document
            $table->string('grant_number', 100)->nullable();

            // Latest serial number assigned to the grant paper
            $table->string('grant_serial_number', 100)->nullable();

            // Current status of the grant printing workflow (e.g. pending, lulus, rosak)
            $table->string('grant_status', 50)->default('pending');

            // Officer responsible for the latest grant print action
            $table->uuid('grant_printed_by')->nullable();

            // Timestamp for the latest grant print action
            $table->timestamp('grant_printed_at')->nullable();

            // Reason captured when the grant print result is marked as defective
            $table->string('grant_defect_reason')->nullable();

            // Additional notes when the grant print is defective
            $table->text('grant_defect_notes')->nullable();

            // JSON array recording every grant print attempt (time, serial, result, notes)
            $table->json('grant_print_history')->nullable();

            // ===== Audit trail =====

            // UUID for the officer who created the record
            $table->uuid('created_by')->nullable();

            // UUID for the officer who last updated the record
            $table->uuid('updated_by')->nullable();

            // UUID for the officer who soft-deleted the record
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
        Schema::dropIfExists('ppv04b_print_license_grant');
    }
};