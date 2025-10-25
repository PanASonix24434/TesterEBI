<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Complete Peralatan Tambahan schema creation.
     * This migration combines all PP_PT_01 related tables and vessel_violations.
     * Safe to rerun - checks for existing tables before creating.
     */
    public function up(): void
    {
        // 1. Create main applications table
        if (!Schema::hasTable('pp_pt_01_applications')) {
            Schema::create('pp_pt_01_applications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('status', 30)->default('DRAFT')->index();
                $table->string('current_stage', 20)->nullable();
                $table->string('workflow_status', 30)->default('DRAFT');
                $table->string('payment_status', 20)->nullable();
                $table->json('payment_data')->nullable();
                $table->timestamp('payment_processed_at')->nullable();
                $table->string('payment_processed_by', 36)->nullable();
                $table->timestamp('payment_verified_at')->nullable();
                $table->string('payment_verified_by', 36)->nullable();
                $table->string('pin', 10)->nullable(); // Note: database shows 'pin' not 'pin_number'
                $table->string('reference_no', 50)->nullable()->unique();
                $table->string('vessel_id', 64)->nullable()->index();
                $table->string('created_by', 36)->nullable();
                $table->json('payload')->nullable(); // form data blob
                $table->timestamp('submitted_at')->nullable();
                $table->string('submitted_by', 36)->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->string('approved_by', 36)->nullable();
                $table->string('rejected_by', 36)->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->string('pin_number', 10)->nullable();
                $table->timestamp('completed_at')->nullable();
                
                // License printing columns (these ARE part of PP_PT_01 based on your database)
                $table->timestamp('license_printed_at')->nullable();
                $table->string('license_printed_by', 36)->nullable();
                $table->timestamp('print_confirmed_at')->nullable();
                $table->string('print_confirmed_by', 36)->nullable();
                $table->enum('print_result', ['lulus', 'rosak'])->nullable();
                $table->string('print_defect_reason', 255)->nullable();
                $table->text('print_notes')->nullable();
                
                $table->softDeletes();
                $table->timestamps();
                
                // Foreign keys (optional - depends on your users table structure)
                // $table->foreign('created_by')->references('id')->on('users');
                // $table->foreign('submitted_by')->references('id')->on('users');
                // $table->foreign('approved_by')->references('id')->on('users');
                // $table->foreign('rejected_by')->references('id')->on('users');
            });
        }

        // 2. Create approvals table (workflow tracking)
        if (!Schema::hasTable('pp_pt_01_approvals')) {
            Schema::create('pp_pt_01_approvals', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('application_id');
                $table->string('role_code', 20); // FAD, KDP, FAN, KCSPTN, PPN
                $table->string('status', 30); // PENDING, LENGKAP, TIDAK_LENGKAP, DILULUSKAN, TIDAK_DILULUSKAN
                $table->text('remarks')->nullable();
                $table->uuid('processed_by')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->integer('sequence_order'); // 1=FAD, 2=KDP, 3=FAN, 4=KCSPTN, 5=PPN
                $table->timestamps();
                
                $table->foreign('application_id')->references('id')->on('pp_pt_01_applications')->onDelete('cascade');
                $table->index(['application_id', 'role_code']);
                
                // Foreign key for processed_by (optional)
                // $table->foreign('processed_by')->references('id')->on('users');
            });
        }

        // 3. Create reviews table (detailed review records)
        if (!Schema::hasTable('pp_pt_01_reviews')) {
            Schema::create('pp_pt_01_reviews', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('application_id', 36);
                $table->string('role_code', 10);
                $table->string('status', 30);
                $table->text('remarks')->nullable();
                $table->string('reviewer_id', 36)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                
                $table->foreign('application_id')->references('id')->on('pp_pt_01_applications')->onDelete('cascade');
                $table->index(['application_id', 'role_code']);
                
                // Foreign key for reviewer_id (optional)
                // $table->foreign('reviewer_id')->references('id')->on('users');
            });
        }

        // 4. Create rayuan (appeals) table
        if (!Schema::hasTable('pp_pt_01_rayuan')) {
            Schema::create('pp_pt_01_rayuan', function (Blueprint $table) {
                $table->string('id', 36)->primary();
                $table->string('application_id', 36);
                $table->string('reference_no');
                $table->text('justification');
                $table->boolean('acknowledgment')->default(false);
                $table->enum('status', ['SUBMITTED', 'APPROVED', 'REJECTED', 'RETURNED_TO_USER'])->default('SUBMITTED');
                $table->enum('workflow_status', ['IN_PROGRESS', 'COMPLETED', 'CANCELLED'])->default('IN_PROGRESS');
                $table->enum('current_stage', ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'])->nullable();
                $table->string('submitted_by', 36);
                $table->timestamp('submitted_at')->nullable();
                $table->string('approved_by', 36)->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->string('rejected_by', 36)->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamps();

                $table->foreign('application_id')->references('id')->on('pp_pt_01_applications')->onDelete('cascade');
                
                // Foreign keys for user references (optional)
                // $table->foreign('submitted_by')->references('id')->on('users')->onDelete('cascade');
                // $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
                // $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 5. Create rayuan lampiran (appeal attachments) table
        if (!Schema::hasTable('pp_pt_01_rayuan_lampiran')) {
            Schema::create('pp_pt_01_rayuan_lampiran', function (Blueprint $table) {
                $table->string('id', 36)->primary();
                $table->string('rayuan_id', 36);
                $table->string('original_name');
                $table->string('filename');
                $table->string('path');
                $table->unsignedBigInteger('size');
                $table->string('mime_type')->nullable();
                $table->timestamps();

                $table->foreign('rayuan_id')->references('id')->on('pp_pt_01_rayuan')->onDelete('cascade');
            });
        }

        // 6. Create vessel violations table (related to peralatan tambahan)
        if (!Schema::hasTable('vessel_violations')) {
            Schema::create('vessel_violations', function (Blueprint $table) {
                $table->id();
                $table->string('vessel_id', 36);
                $table->string('pemilik');
                $table->string('no_kp', 20);
                $table->string('akta');
                $table->string('seksyen');
                $table->text('kesalahan');
                $table->date('tarikh_tangkapan')->nullable();
                $table->string('keputusan')->nullable();
                $table->timestamps();

                $table->index('vessel_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order to avoid foreign key constraints
        Schema::dropIfExists('vessel_violations');
        Schema::dropIfExists('pp_pt_01_rayuan_lampiran');
        Schema::dropIfExists('pp_pt_01_rayuan');
        Schema::dropIfExists('pp_pt_01_reviews');
        Schema::dropIfExists('pp_pt_01_approvals');
        Schema::dropIfExists('pp_pt_01_applications');
    }
};