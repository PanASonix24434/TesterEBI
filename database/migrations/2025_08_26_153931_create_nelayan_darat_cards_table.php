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
        Schema::create('nelayan_darat_cards', function (Blueprint $table) {
            // Primary key as UUID
            $table->uuid('id')->primary();
            $table->uuid('application_id')->nullable();
            $table->uuid('user_id')->nullable();

            // Card info
            $table->string('card_number', 50)->unique()->nullable();

                                                          // Single source of truth for issuance/printed/start
            $table->timestamp('issued_at')->nullable();   // replaces card_issue_date, card_start_date, printed_at
            $table->date('card_expiry_date')->nullable(); // validity end (typically issued_at + 6 months in model)

            // Print/status info
            $table->enum('status', ['not_printed', 'printed', 'reprinted', 'voided'])->nullable();
            $table->enum('print_reason', ['initial', 'reprint', 'replacement'])->nullable();
            $table->string('printed_by', 100)->nullable();
            $table->string('template_version', 20)->nullable();

            // Flags
            $table->boolean('is_active')->nullable();

            // Audit fields
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();  // created_at, updated_at
            $table->softDeletes(); // deleted_at

            // Indexes
            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nelayan_darat_cards');
    }
};
