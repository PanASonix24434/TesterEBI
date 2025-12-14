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
        Schema::create('application_change_vessel_tool_approval_log', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_application')->notNullable();
            $table->string('user_id_pegawai', 255)->notNullable();
            $table->string('ulasan_pegawai_penggesahan', 255)->notNullable();
            $table->integer('status_semakan_pegawai')->notNullable();
            $table->timestamp('created_at')->notNullable();
            $table->timestamp('updated_at')->nullable()->default(null);
            $table->string('created_by', 255)->notNullable();
            $table->string('updated_by', 255)->nullable()->default(null);
            $table->timestamp('deleted_at')->nullable()->default(null);
            $table->string('deleted_by', 255)->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_change_vessel_tool_approval_log');
    }
};
