<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEntityToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->uuid('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on('entities');
			$table->uuid('position_id')->nullable();
			$table->foreign('position_id')->references('id')->on('code_masters');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropForeign(['entity_id']);
            $table->dropColumn('entity_id');

        });
    }
}
