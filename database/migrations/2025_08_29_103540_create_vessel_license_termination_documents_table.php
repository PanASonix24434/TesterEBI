<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vessel_license_termination_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('termination_id')
                  ->constrained('vessel_license_terminations')
                  ->cascadeOnDelete();

            $table->string('doc_type');           // 'c3_deletion_cert', 'other_supporting'
            $table->string('file_path');          // storage/app/public/...
            $table->string('original_name')->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('vessel_license_termination_documents');
    }
};
