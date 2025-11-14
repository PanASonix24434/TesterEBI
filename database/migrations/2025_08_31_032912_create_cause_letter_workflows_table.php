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
        Schema::create('cause_letter_workflows', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cause_letter_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignUuid('ref_cause_letter_workflow_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cause_letter_workflows');
    }
};
