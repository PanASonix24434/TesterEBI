<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nelayan_darat_licenses', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            $table->uuid('application_id')->nullable();
             $table->uuid('user_id')->nullable();

            // Core license info
            $table->string('license_number', 50)->unique()->nullable(); // auto-generated in model
            $table->timestamp('issued_at')->nullable();                 // single base datetime
            $table->date('license_expiry_date')->nullable();            // usually issued_at + validity months

            // Lifecycle / status
            $table->enum('status', ['active','expired','suspended','revoked'])->nullable();
            $table->string('status_reason', 200)->nullable();
            $table->date('suspended_from')->nullable();
            $table->date('suspended_to')->nullable();
            $table->date('revoked_at')->nullable();

            // SSD paper serial (current)
            $table->string('ssd_number', 50)->unique()->nullable();

            // Soft delete / audit
            $table->boolean('is_active')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();   // created_at, updated_at
            $table->softDeletes();  // deleted_at

            $table->index(['is_active', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nelayan_darat_licenses');
    }
};
