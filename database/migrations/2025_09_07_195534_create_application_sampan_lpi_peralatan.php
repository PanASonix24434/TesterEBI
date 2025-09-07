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
        Schema::create('application_sampan_lpi_peralatan', function (Blueprint $table) {
            $table->id();
            $table->uuid('application_id');
            $table->boolean('tools_found')->default(false);
            $table->string('equipment_name')->nullable();
            $table->string('equipment_type')->nullable();
            $table->integer('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('application_sampans')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_sampan_lpi_peralatan');
    }
};
