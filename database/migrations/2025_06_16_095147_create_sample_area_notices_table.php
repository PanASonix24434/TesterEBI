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
        Schema::create('sample_area_notices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sample_area_id');
            $table->foreign('sample_area_id','fk_sa')->references('id')->on('sample_areas');
            $table->string('type');
            $table->text('content');
            $table->integer('sort');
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
        Schema::dropIfExists('sample_area_notices');
    }
};
