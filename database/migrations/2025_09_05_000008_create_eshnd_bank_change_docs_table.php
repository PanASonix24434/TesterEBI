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
        Schema::create('eshnd_bank_change_docs', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->uuid('eshnd_bank_acc_changes_id');
			$table->foreign('eshnd_bank_acc_changes_id')->references('id')->on('eshnd_bank_acc_changes');
			$table->string('file_name');
			$table->string('file_path');
			$table->string('description')->nullable();
			$table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->uuid('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->uuid('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eshnd_bank_change_docs');
    }
};
