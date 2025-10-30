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
        Schema::create('ppv04b_apply_date_hob_one', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('ppv04b_id')
                ->constrained('ppv04bs')
                ->cascadeOnDelete();

            $table->boolean('review_flag')->nullable();

            $table->date('inspection_date')->nullable();

            $table->string('lokasi_confirm_flag')->nullable();

            // Ketua Pemeriksa options: Encik Ahmad (PEG001), Puan Zainab (PEG002)
            $table->string('ketua_officer_id')->nullable();

            // Pemeriksa (Teknikal) options: Tuan Rahman (PEG003), Encik Faizal (PEG004)
            $table->string('teknikal_officer_id')->nullable();

            // Pemeriksa (Keselamatan) options: Cik Nurul (PEG005), Encik Hafiz (PEG006)
            $table->string('keselamatan_officer_id')->nullable();

            $table->text('review_remarks')->nullable();

            $table->string('inspection_confirm_flag')->nullable();

            $table->date('inspection_date_new')->nullable();

            $table->time('inspection_time_new')->nullable();

            $table->string('inspection_location_new')->nullable();

            $table->text('inspection_change_remarks')->nullable();

            $table->uuid('kc_bio_id')->nullable()->index();

            $table->text('final_remarks')->nullable();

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
        Schema::dropIfExists('ppv04b_apply_date_hob_one');
    }
};
