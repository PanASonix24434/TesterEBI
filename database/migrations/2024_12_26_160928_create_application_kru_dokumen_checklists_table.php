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
        Schema::create('application_kru_dokumen_checklists', function (Blueprint $table) {
            $table->uuid('id');
            $table->primary('id');

            $table->uuid('application_kru_id');
            $table->integer('is_doc_ic')->nullable();
            $table->integer('is_doc_pic')->nullable();
            $table->integer('is_doc_pkn')->nullable();
            $table->integer('is_doc_complete')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_kru_dokumen_checklists');
    }
};
