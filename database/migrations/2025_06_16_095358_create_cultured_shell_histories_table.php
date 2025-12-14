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
        Schema::create('cultured_shell_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cultured_shells_id');
            $table->foreign('cultured_shells_id','fk_cultured_shells_id')->references('id')->on('cultured_shells');
            $table->uuid('status_id');
            $table->text('review')->nullable();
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
        Schema::dropIfExists('cultured_shell_histories');
    }
};
