<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
        Schema::create('application_sampan_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('application_id');
            $table->foreign('application_id')
                  ->references('id')
                  ->on('application_sampans')
                  ->onDelete('cascade');
            
            $table->string('action'); // e.g. "submitted", "approved", "resubmitted", etc.
            
            $table->uuid('created_by');
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            
            $table->timestamps(); // created_at will store timestamp
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_sampan_logs');
    }
};
