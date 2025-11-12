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
        Schema::create('application_tasks', function (Blueprint $table) {
            $table->uuid('application_id')->index();

            $table->uuid('first_application_status_id')->index();
            $table->boolean('is_first_status_completed')->default(false);
            $table->uuid('second_application_status_id')->index();
            $table->boolean('is_second_status_completed')->default(false);

            $table->boolean('is_completed')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_tasks');
    }
};
