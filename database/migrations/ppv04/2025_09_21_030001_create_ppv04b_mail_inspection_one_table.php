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
        Schema::create('ppv04b_mail_inspection_one', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('ppv04b_id')->index();

            $table->string('inspection_confirm_flag', 20)->nullable()->index();
            $table->date('inspection_date_new')->nullable()->index();
            $table->time('inspection_time_new')->nullable();
            $table->string('inspection_location_new')->nullable();

            $table->uuid('pk_spt_id')->nullable()->index();
            $table->uuid('fa_d_id')->nullable()->index();
            $table->uuid('kdp_id')->nullable()->index();
            $table->uuid('pkej_id')->nullable()->index();
            $table->uuid('ppn_jpls_id')->nullable()->index();

            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique('ppv04b_id');

            $table->foreign('ppv04b_id')->references('id')->on('ppv04bs')->cascadeOnDelete();
            $table->foreign('pk_spt_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('fa_d_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('kdp_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('pkej_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('ppn_jpls_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_mail_inspection_one');
    }
};
