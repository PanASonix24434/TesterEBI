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
        Schema::create('application_kru_dokumens', function (Blueprint $table) {
            $table->uuid('id');
            $table->primary('id');

            $table->uuid('application_kru_id');
            $table->string('file_type')->nullable();
            $table->string('file_desc')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();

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
        Schema::dropIfExists('application_kru_dokumens');
    }
};
