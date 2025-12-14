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
        Schema::create('dokumen_sokongans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('appeal_id')->nullable();
            $table->uuid('perakuan_id')->nullable();
            $table->string('document_type')->nullable(); // pangkalan, bahan_binaan, etc.
            $table->string('file_path');
            $table->string('file_name');
            $table->integer('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->uuid('uploaded_by')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('appeal_id')->references('id')->on('appeals')->onDelete('cascade');
            $table->foreign('perakuan_id')->references('id')->on('perakuans')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_sokongans');
    }
};
