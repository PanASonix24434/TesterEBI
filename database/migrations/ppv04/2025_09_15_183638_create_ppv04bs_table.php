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
        Schema::create('ppv04bs', function (Blueprint $table) {
            // Primary key as UUID
            $table->uuid('id')->primary();

            // Foreign keys also UUID for consistency
            $table->uuid('user_id');
            $table->uuid('vessel_id')->nullable();
            $table->uuid('application_type_cm_id');
            $table->uuid('application_status_cm_id');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft');
            $table->string('reference_no', 20)->unique()->nullable();

            // Flags / audit
            $table->boolean('is_active')->default(true);
            $table->boolean('is_appeal')->default(false);

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            // Timestamps + soft delete
            $table->timestamps();
            $table->softDeletes();

            // Helpful indexes
            $table->index('user_id');
            $table->index('vessel_id');
            $table->index('application_type_cm_id');
            $table->index('application_status_cm_id');
            $table->index('is_active');
            $table->index('is_appeal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04bs');
    }
};
