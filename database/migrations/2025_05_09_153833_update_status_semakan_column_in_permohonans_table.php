<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStatusSemakanColumnInPermohonansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permohonans', function (Blueprint $table) {
            // If you're changing it to an enum type:
            // $table->enum('status_semakan', ['belum_disemak', 'disemak', 'ditolak'])->default('belum_disemak')->change();
            
            // Or if you're just changing it to a string with a default value:
            $table->string('status_semakan', 255)->default('belum_disemak')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permohonans', function (Blueprint $table) {
            // Rollback the changes (you can either set it back to its original type or drop it)
            $table->string('status_semakan', 255)->change(); // Or other actions you need to rollback
        });
    }
}
