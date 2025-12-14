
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
        Schema::create('ppv04b_check_ga_document', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            // Parent PPV04B application (UUID from App\Models\Ppv04b)
            $table->uuid('ppv04b_id')->index();
            $table->unique('ppv04b_id');

            // Stage 1 - Semakan (radio name="review_flag_1")
            $table->boolean('review_flag_1')->nullable()->index()
                  ->comment('Stage 1: Semakan status (1=Lengkap, 0=Tidak Lengkap)');

            // Stage 1 - Pengesahan (radio name="verification_flag_1")
            $table->boolean('verification_flag_1')->nullable()->index()
                  ->comment('Stage 1: Pengesahan status (1=Sah, 0=Tidak Sah)');

            // Stage 1 - Ulasan (textarea name="remarks_1")
            $table->text('remarks_1')->nullable()
                  ->comment('Stage 1: Ulasan semakan & pengesahan');

            // Stage 2 - Muat naik Dokumen GA (input name="ga_file")
            $table->string('ga_file')->nullable()
                  ->comment('Stage 2: Laluan fail dokumen GA yang dimuat naik');

            // Stage 2 - Perakuan pemohon (checkbox name="declaration")
            $table->boolean('declaration')->default(false)
                  ->comment('Stage 2: Pengesahan deklarasi pemohon');

            // Stage 3 - Semakan (radio name="review_flag_2")
            $table->boolean('review_flag_2')->nullable()->index()
                  ->comment('Stage 3: Semakan status (1=Lengkap, 0=Tidak Lengkap)');

            // Stage 3 - Ulasan (textarea name="remarks_2")
            $table->text('remarks_2')->nullable()
                  ->comment('Stage 3: Ulasan semakan dokumen');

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
        Schema::dropIfExists('ppv04b_check_ga_document');
    }
};