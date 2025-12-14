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
        Schema::create('ppv04b_apply_date_two', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('ppv04b_id')
                ->constrained('ppv04bs')
                ->cascadeOnDelete();

            // Cadangan tarikh pemeriksaan oleh pemohon (peringkat 1)
            $table->date('inspection_date_new_one')->nullable();

            // Cadangan masa pemeriksaan oleh pemohon (peringkat 1)
            $table->time('inspection_time_new_one')->nullable();

            // Cadangan lokasi pemeriksaan oleh pemohon (peringkat 1)
            $table->string('inspection_location_one')->nullable();

            // Akuan pengesahan maklumat oleh pemohon (peringkat 1)
            $table->boolean('inspection_declaration_one')->default(false);

            // Pengesahan tarikh pemeriksaan (radio: Sah/Pinda) - peringkat 2
            $table->string('inspection_confirm_flag_two')->nullable();

            // Tarikh baharu pemeriksaan vesel & peralatan - peringkat 2
            $table->date('inspection_date_new_two')->nullable();

            // Masa baharu pemeriksaan vesel & peralatan - peringkat 2
            $table->time('inspection_time_new_two')->nullable();

            // Lokasi baharu pemeriksaan vesel & peralatan - peringkat 2
            $table->string('inspection_location_new_two')->nullable();

            // Ulasan berkaitan perubahan tarikh pemeriksaan - peringkat 2
            $table->text('inspection_change_remarks_two')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('ppv04b_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_apply_date_two');
    }
};