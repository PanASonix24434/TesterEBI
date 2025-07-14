<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationSampanPaymentReceiptItemsTable extends Migration
{
    public function up()
    {
        Schema::create('application_sampan_payment_receipt_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');
            $table->string('item_name');
            $table->decimal('item_cost', 15, 2);
            $table->timestamps();

            $table->foreign('application_id')
                ->references('id')
                ->on('application_sampans')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('application_sampan_payment_receipt_items');
    }
}
