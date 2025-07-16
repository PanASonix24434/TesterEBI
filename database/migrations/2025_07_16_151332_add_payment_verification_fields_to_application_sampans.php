<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentVerificationFieldsToApplicationSampans extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->boolean('payment_receipt_complete_status')->nullable();
            $table->string('new_ssd_license_no')->nullable();
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn(['payment_receipt_complete_status', 'new_ssd_license_no']);
        });
    }
}
