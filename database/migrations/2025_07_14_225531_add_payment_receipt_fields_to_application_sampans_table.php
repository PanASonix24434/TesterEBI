<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->string('payment_receipt_no')->nullable();
            $table->string('payment_receipt_path')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn(['payment_receipt_no', 'payment_receipt_path']);
        });
    }
    
};
