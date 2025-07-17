<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppealColumnsToApplicationSampansTable extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            // PPL columns
            $table->boolean('ppl_review')->nullable()->after('appeal_made');
            $table->boolean('ppl_support')->nullable()->after('ppl_review');
            $table->text('ppl_comment')->nullable()->after('ppl_support');

            // KCL columns
            $table->boolean('kcl_review')->nullable()->after('ppl_comment');
            $table->boolean('kcl_support')->nullable()->after('kcl_review');
            $table->text('kcl_comment')->nullable()->after('kcl_support');

            // PKSPT column
            $table->integer('pkspt_decision')->nullable()->after('kcl_comment');
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn([
                'ppl_review',
                'ppl_support',
                'ppl_comment',
                'kcl_review',
                'kcl_support',
                'kcl_comment',
                'pkspt_decision',
            ]);
        });
    }
}
