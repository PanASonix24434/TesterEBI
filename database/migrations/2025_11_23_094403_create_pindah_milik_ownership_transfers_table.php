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
        Schema::create('pindah_milik_ownership_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');

            // Original Owner Information
            $table->uuid('old_owner_id')->nullable();
            $table->string('old_owner_name')->nullable();
            $table->string('old_owner_ic')->nullable();
            $table->string('old_owner_address')->nullable();
            $table->string('old_owner_phone')->nullable();
            $table->string('old_owner_email')->nullable();

            // New Owner Information
            $table->uuid('new_owner_id')->nullable();
            $table->string('new_owner_name')->nullable();
            $table->string('new_owner_ic')->nullable();
            $table->string('new_owner_address')->nullable();
            $table->string('new_owner_phone')->nullable();
            $table->string('new_owner_email')->nullable();
            $table->enum('new_owner_status', ['BUMIPUTERA', 'BUKAN BUMIPUTERA'])->nullable();

            // Vessel Information
            $table->uuid('vessel_id')->nullable();
            $table->string('vessel_no_pendaftaran')->nullable();
            $table->string('vessel_nama')->nullable();
            $table->string('vessel_zone')->nullable();
            $table->string('vessel_kategori')->nullable();

            // Old SSD Information
            $table->string('old_ssd_no')->nullable();
            $table->date('old_ssd_tarikh_luput')->nullable();
            $table->string('old_ssd_status')->nullable();

            // New SSD Information
            $table->string('new_ssd_no')->nullable();
            $table->date('new_ssd_tarikh_mula')->nullable();
            $table->date('new_ssd_tarikh_luput')->nullable();
            $table->string('new_ssd_status')->nullable();

            // Transfer Reason and Details
            $table->text('transfer_reason')->nullable();
            $table->text('transfer_details')->nullable();
            $table->date('transfer_date')->nullable();
            $table->decimal('transfer_amount', 15, 2)->nullable();

            // Document Verification
            $table->boolean('old_license_received')->default(false);
            $table->date('old_license_received_date')->nullable();
            $table->uuid('old_license_received_by')->nullable();

            // Hebahan (Notification) for Non-Bumiputera
            $table->boolean('requires_hebahan')->default(false);
            $table->date('hebahan_start_date')->nullable();
            $table->date('hebahan_end_date')->nullable();
            $table->string('hebahan_status')->nullable();

            // Tempoh Edah Validation
            $table->boolean('tempoh_edah_valid')->default(false);
            $table->text('tempoh_edah_remarks')->nullable();

            // Additional Fields
            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('application_id')->references('id')->on('darat_applications')->onDelete('cascade');
            $table->foreign('old_owner_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('new_owner_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('vessel_id')->references('id')->on('vessels')->nullOnDelete();
            $table->foreign('old_license_received_by')->references('id')->on('users')->nullOnDelete();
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
        Schema::dropIfExists('pindah_milik_ownership_transfers');
    }
};
