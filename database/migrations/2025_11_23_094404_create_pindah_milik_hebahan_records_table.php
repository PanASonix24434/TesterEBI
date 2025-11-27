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
        Schema::create('pindah_milik_hebahan_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');

            // Hebahan Details
            $table->string('hebahan_letter_no')->unique()->nullable();
            $table->date('hebahan_issue_date')->nullable();
            $table->date('hebahan_start_date')->nullable();
            $table->date('hebahan_end_date')->nullable(); // 6 months from start date
            $table->enum('hebahan_status', ['PENDING', 'ACTIVE', 'COMPLETED', 'CANCELLED'])->default('PENDING');

            // Vessel Information
            $table->string('vessel_no_pendaftaran')->nullable();
            $table->string('vessel_nama')->nullable();
            $table->string('vessel_zone')->nullable();

            // Publication Details
            $table->boolean('published_to_website')->default(false);
            $table->date('published_date')->nullable();
            $table->string('publication_url')->nullable();

            $table->boolean('published_to_notice_board')->default(false);
            $table->date('notice_board_date')->nullable();
            $table->string('notice_board_location')->nullable();

            // Objection Period
            $table->boolean('objection_received')->default(false);
            $table->integer('objection_count')->default(0);
            $table->text('objection_details')->nullable();

            // Objector Information (if any)
            $table->string('objector_name')->nullable();
            $table->string('objector_ic')->nullable();
            $table->string('objector_contact')->nullable();
            $table->text('objection_reason')->nullable();
            $table->date('objection_date')->nullable();

            // Hebahan Resolution
            $table->enum('resolution_status', ['PENDING', 'OBJECTION UPHELD', 'OBJECTION REJECTED', 'NO OBJECTION'])->default('PENDING');
            $table->date('resolution_date')->nullable();
            $table->uuid('resolved_by')->nullable();
            $table->text('resolution_remarks')->nullable();

            // Letter Generation
            $table->boolean('letter_generated')->default(false);
            $table->date('letter_generated_date')->nullable();
            $table->uuid('letter_generated_by')->nullable();
            $table->string('letter_file_path')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('application_id')->references('id')->on('darat_applications')->onDelete('cascade');
            $table->foreign('resolved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('letter_generated_by')->references('id')->on('users')->nullOnDelete();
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
        Schema::dropIfExists('pindah_milik_hebahan_records');
    }
};
