<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vessel_license_document_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vessel_license_document_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('file_path'); 
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::table('vessel_license_documents', function (Blueprint $table) {
            $table->dropColumn([
                'latest_bank_statement_1',
                'latest_bank_statement_2',
                'latest_bank_statement_3',
                'audited_statement',
                'others',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vessel_license_document_files');

        Schema::table('vessel_license_documents', function (Blueprint $table) {
            $table->string('latest_bank_statement_1')->nullable();
            $table->string('latest_bank_statement_2')->nullable();
            $table->string('latest_bank_statement_3')->nullable();
            $table->string('audited_statement')->nullable();
            $table->string('others')->nullable();
        });
    }
};
