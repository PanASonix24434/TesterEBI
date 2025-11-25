<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vessel_license_termination_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('termination_id')
                  ->constrained('vessel_license_terminations')
                  ->cascadeOnDelete();

            $table->foreignUuid('reviewer_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Role: 'FA (D)', 'KDP', 'PPW', 'FA (N)', 'KCSPT(N)', 'PPN', 'PPT', 'KCT', 'PK(SPT)'
            $table->string('reviewer_role');

            // Ikut SDS: Semakan / Sokongan / Keputusan
            $table->enum('review_status', ['lengkap', 'tidak_lengkap'])->nullable();
            $table->enum('support_status', ['sokong', 'tidak_sokong'])->nullable();
            $table->enum('decision', ['lulus', 'tidak_lulus'])->nullable();

            $table->text('comments')->nullable();
            $table->enum('state', ['draft','submitted'])->default('submitted');

            $table->timestamps();

            $table->index(['termination_id', 'reviewer_role', 'state'], 'vlt_reviews_term_role_state_idx');
        });
    }

    public function down(): void {
        Schema::dropIfExists('vessel_license_termination_reviews');
    }
};
