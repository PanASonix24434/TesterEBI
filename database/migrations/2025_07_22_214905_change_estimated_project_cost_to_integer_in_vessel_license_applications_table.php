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
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->integer('estimated_project_cost')->nullable()->change();
        });


        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->integer('estimated_project_cost')->nullable(false)->change();
        });
    }

    public function down()
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->string('estimated_project_cost')->change();
        });
    }
};
