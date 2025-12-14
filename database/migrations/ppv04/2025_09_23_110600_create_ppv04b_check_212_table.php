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
        Schema::create('ppv04b_check_212', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            // Parent PPV04B application (UUID from App\Models\Ppv04b)
            $table->uuid('ppv04b_id')->index();
            $table->unique('ppv04b_id');

            // Input: name="review_flag" id="semakan_1" (Lengkap)
            $table->boolean('review_flag_1')->nullable()->index()
                  ->comment('Radio semakan_1 = Lengkap');

            // Input: name="review_flag" id="semakan_2" (Tidak Lengkap)
            $table->boolean('review_flag_2')->nullable()->index()
                  ->comment('Radio semakan_2 = Tidak Lengkap');

            // Input: name="remarks"
            $table->text('remarks')->nullable()
                  ->comment('Ulasan berkaitan semakan dokumen');

            // Audit columns
            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('ppv04b_id')
                ->references('id')->on('ppv04bs')
                ->cascadeOnDelete();

            $table->foreign('created_by')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->foreign('deleted_by')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_check_212');
    }
};