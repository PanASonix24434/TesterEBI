<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vessel_license_terminations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference_no')->nullable()->unique();

            $table->foreignUuid('vessel_id')
                  ->constrained('vessels')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignUuid('created_by')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // $table->string('termination_type')->default('berhenti'); // ikut BRS
            $table->string('application_type')->default('baru'); // 'baru' | 'ditolak'
            $table->text('applicant_comment')->nullable();

            // aliran kerja
            $table->string('status')->index()->default('draft');

            // pemilihan flow (Sarawak vs bukan, C3 vs bukan)
            // $table->string('vessel_region')->nullable(); // 'sarawak' / 'lain'
            // $table->boolean('is_c3')->default(false);

            $table->date('application_date')->nullable();

            $table->date('decision_date')->nullable();
            $table->boolean('is_approved')->default(false);

            $table->string('pin_no')->nullable();
            $table->boolean('is_valid_pin')->default(false);

            $table->timestamps();
            $table->softDeletes();
            // 'vessel_region', 'is_c3',
            // $table->index('status');
        });
    }

    public function down(): void {
        Schema::dropIfExists('vessel_license_terminations');
    }
};
