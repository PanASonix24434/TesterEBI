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
        Schema::create('license_print_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');
            $table->foreign('application_id')->references('id')->on('application_sampans')->onDelete('cascade');
            
            $table->string('serial_no'); // Siri Kertas / No. SSD
            $table->enum('result', ['lulus', 'rosak']); // Keputusan
            $table->string('defect_reason')->nullable(); // Sebab Kecacatan (only if rosak)
            $table->text('defect_note')->nullable(); // Catatan
            
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('license_print_records');
    }
};
