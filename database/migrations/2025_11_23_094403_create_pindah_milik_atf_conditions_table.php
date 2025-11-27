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
        Schema::create('pindah_milik_atf_conditions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');

            // ATF Details
            $table->string('atf_certificate_no')->nullable();
            $table->date('atf_issue_date')->nullable();
            $table->date('atf_expiry_date')->nullable();
            $table->enum('atf_status', ['PENDING', 'ACTIVE', 'EXPIRED', 'REVOKED'])->default('PENDING');

            // Approval Levels for ATF
            $table->boolean('fat_reviewed')->default(false);
            $table->uuid('fat_reviewed_by')->nullable();
            $table->date('fat_reviewed_date')->nullable();
            $table->text('fat_remarks')->nullable();
            $table->enum('fat_decision', ['SOKONG', 'TIDAK SOKONG', 'PENDING'])->default('PENDING');

            $table->boolean('ppt_kct_reviewed')->default(false);
            $table->uuid('ppt_kct_reviewed_by')->nullable();
            $table->date('ppt_kct_reviewed_date')->nullable();
            $table->text('ppt_kct_remarks')->nullable();
            $table->enum('ppt_kct_decision', ['SOKONG', 'TIDAK SOKONG', 'PENDING'])->default('PENDING');

            $table->boolean('kpp_approved')->default(false);
            $table->uuid('kpp_approved_by')->nullable();
            $table->date('kpp_approved_date')->nullable();
            $table->text('kpp_remarks')->nullable();
            $table->enum('kpp_decision', ['LULUS', 'LULUS BERSYARAT', 'TOLAK', 'PENDING'])->default('PENDING');

            // ATF Conditions
            $table->text('conditions')->nullable(); // JSON or text listing all conditions
            $table->text('special_conditions')->nullable();
            $table->string('fishing_zone_allowed')->nullable();
            $table->string('fishing_gear_allowed')->nullable();
            $table->date('condition_valid_from')->nullable();
            $table->date('condition_valid_until')->nullable();

            // Certificate Management
            $table->boolean('certificate_printed')->default(false);
            $table->date('certificate_printed_date')->nullable();
            $table->uuid('certificate_printed_by')->nullable();
            $table->string('certificate_file_path')->nullable();

            $table->boolean('certificate_signed')->default(false);
            $table->uuid('certificate_signed_by')->nullable();
            $table->date('certificate_signed_date')->nullable();

            // New Owner Acknowledgment
            $table->boolean('new_owner_acknowledged')->default(false);
            $table->date('new_owner_acknowledged_date')->nullable();
            $table->string('new_owner_signature_path')->nullable();

            // Payment for ATF
            $table->boolean('payment_required')->default(false);
            $table->decimal('payment_amount', 10, 2)->nullable();
            $table->boolean('payment_completed')->default(false);
            $table->date('payment_date')->nullable();
            $table->string('payment_receipt_no')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('application_id')->references('id')->on('darat_applications')->onDelete('cascade');
            $table->foreign('fat_reviewed_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('ppt_kct_reviewed_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('kpp_approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('certificate_printed_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('certificate_signed_by')->references('id')->on('users')->nullOnDelete();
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
        Schema::dropIfExists('pindah_milik_atf_conditions');
    }
};
