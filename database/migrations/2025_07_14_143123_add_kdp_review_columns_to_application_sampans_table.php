<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKdpReviewColumnsToApplicationSampansTable extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->tinyInteger('kdp_review')->nullable();
            $table->tinyInteger('kdp_support')->nullable();
            $table->text('kdp_comment')->nullable(); 
            $table->timestamp('review_support_date_kdp')->nullable();
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn(['kdp_review', 'kdp_support', 'kdp_comment', 'review_support_date_kdp']);
        });
    }
}
