<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermohonansTable extends Migration
{
    public function up()
    {
        Schema::create('permohonans', function (Blueprint $table) {
            // 1) UUID primary key
            $table->uuid('id')->primary();

            // 2) Applicant name
            $table->string('name');

            // 3) Size of seed
            $table->string('saiz');

            // 4) Quantity
            $table->string('kuantiti');

            // 5) Location
            $table->string('daerah');
            $table->string('negeri');
            $table->string('wilayah')->nullable();

            // 6) Date of application
            $table->date('tarikh');

            // Laravel’s created_at & updated_at
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('permohonans');
    }
}
