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
        Schema::create('application_change_vessel_tool_payment', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_application');
            $table->string('no_resit');
            $table->string('bukti_bayaran');
            $table->string('butiran');
            $table->float('jumlah');
            $table->string('created_at');
            $table->string('created_by');
            $table->timestamp('updated_at')->nullable()->default(null);
            $table->string('updated_by')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_change_vessel_tool_payment');
    }
};
