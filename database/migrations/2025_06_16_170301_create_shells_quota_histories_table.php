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
        Schema::create('shells_quota_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('shells_quota_id');
            $table->foreign('shells_quota_id')->references('id')->on('shells_quota');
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
        Schema::dropIfExists('shells_quota_histories');
    }
};
