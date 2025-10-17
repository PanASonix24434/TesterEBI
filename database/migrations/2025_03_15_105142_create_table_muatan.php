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
        Schema::create('muatan', function (Blueprint $table) {
            $table->id();
            $table->uuid('kulit_id'); // Change to UUID
            $table->string('gt_1');
            $table->string('gt_2');
            $table->string('grt_1');
            $table->string('grt_2');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Foreign key constraint (UUID reference)
            $table->foreign('kulit_id')->references('id')->on('kulit')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muatan');
    }
};
