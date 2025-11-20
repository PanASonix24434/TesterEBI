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
        if (Schema::hasTable('pp_pt_01_applications')) {
            return;
        }

        Schema::create('pp_pt_01_applications', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            $table->string('status', 30)->default('DRAFT');
            $table->string('current_stage', 10)->nullable();
            $table->string('workflow_status', 30)->default('PENDING');
            $table->string('payment_status', 255)->nullable()
                ->comment('Payment status: NULL/PENDING/DRAFT/SUBMITTED/VERIFIED/COMPLETED');

            $table->longText('payment_data')->nullable()
                ->comment('Payment details including receipt number, amount, documents, etc.');
            $table->timestamp('payment_processed_at')->nullable()
                ->comment('When payment was processed by FAD');
            $table->string('payment_processed_by', 36)->nullable();

            $table->timestamp('payment_verified_at')->nullable()
                ->comment('When payment was verified by KDP');
            $table->string('payment_verified_by', 36)->nullable();

            $table->string('pin', 10)->nullable();
            $table->string('reference_no', 50)->nullable();
            $table->string('vessel_id', 64)->nullable();

            $table->string('created_by', 36)->nullable();
            $table->longText('payload')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->string('submitted_by', 36)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('approved_by', 36)->nullable();
            $table->string('rejected_by', 36)->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->string('pin_number', 10)->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->timestamp('license_printed_at')->nullable();
            $table->string('license_printed_by', 36)->nullable();

            $table->timestamp('print_confirmed_at')->nullable();
            $table->string('print_confirmed_by', 36)->nullable();

            $table->enum('print_result', ['lulus', 'rosak'])->nullable();
            $table->string('print_defect_reason', 255)->nullable();
            $table->text('print_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pp_pt_01_applications');
    }
};
