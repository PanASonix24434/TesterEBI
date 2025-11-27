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
        Schema::create('pindah_milik_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');

            // Payment Type
            $table->enum('payment_type', [
                'YURAN PERMOHONAN',
                'YURAN LESEN',
                'YURAN ATF',
                'PENALTI',
                'LAIN-LAIN'
            ])->default('YURAN PERMOHONAN');

            // Payment Details
            $table->string('payment_code')->nullable();
            $table->string('payment_description')->nullable();
            $table->decimal('payment_amount', 10, 2)->default(0);
            $table->string('payment_method')->nullable(); // TUNAI, CEK, ONLINE, etc.
            $table->enum('payment_status', ['PENDING', 'PAID', 'VERIFIED', 'REJECTED'])->default('PENDING');

            // Receipt Information
            $table->string('receipt_no')->nullable();
            $table->date('receipt_date')->nullable();
            $table->string('receipt_file_path')->nullable();

            // Verification
            $table->boolean('is_verified')->default(false);
            $table->uuid('verified_by')->nullable();
            $table->date('verified_date')->nullable();
            $table->text('verification_remarks')->nullable();

            // Confirmation for License Printing
            $table->boolean('confirmation_uploaded')->default(false);
            $table->date('confirmation_upload_date')->nullable();
            $table->string('confirmation_file_path')->nullable();
            $table->uuid('confirmation_uploaded_by')->nullable();

            // Related Payment Receipt (if exists)
            $table->uuid('payment_receipt_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('application_id')->references('id')->on('darat_applications')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('confirmation_uploaded_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('payment_receipt_id')->references('id')->on('darat_payment_receipts')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pindah_milik_payments');
    }
};
