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
        if (!Schema::hasTable('ppv04a_vessel_log')) {
            Schema::create('ppv04a_vessel_log', function (Blueprint $table) {
                $table->uuid('id')->primary();

                $table->uuid('application_id');
                $table->uuid('application_status_id')->nullable();

                $table->text('remarks')->nullable();
                $table->string('sequence_no', 50)->nullable();

                // flags used across workflow
                $table->boolean('review_flag')->nullable();
                $table->boolean('support_flag')->nullable();
                $table->boolean('decision_flag')->nullable();
                $table->boolean('confirmation_flag')->nullable();

                $table->uuid('created_by')->nullable();
                $table->uuid('updated_by')->nullable();
                $table->uuid('deleted_by')->nullable();
                $table->boolean('is_active')->default(true);

                $table->timestamps();
                $table->softDeletes();

                $table->index('application_id');
                $table->index('application_status_id');

                $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
                $table->foreign('application_status_id')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_log');
    }
};
