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
        Schema::create('eshnd_payment_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('landing_declaration_monthly_id');
			$table->foreign('landing_declaration_monthly_id')->references('id')->on('landing_declaration_monthlies');
            $table->uuid('payment_status_id')->nullable();
			$table->foreign('payment_status_id')->references('id')->on('code_masters');
            $table->enum('action',['Lengkap','Tidak Lengkap','Sah','Tidak Sah','Sokong','Tidak Sokong','Lulus','Tidak Lulus','Selesai Dibayar','Perlu Kemaskini Akaun'])->nullable();
            $table->boolean('is_editing')->default(false);
            $table->text('remark')->nullable();
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->uuid('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->uuid('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kru_application_logs');
    }
};
