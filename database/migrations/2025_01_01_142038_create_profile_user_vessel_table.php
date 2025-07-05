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
        Schema::create('profile_user_vessel', function (Blueprint $table) {
            $table->foreignUuid('profile_user_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('vessel_id')->constrained()->onDelete('cascade');
            $table->string('role')->nullable();
            $table->string('status')->nullable();

            $table->primary(['profile_user_id', 'vessel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_user_vessel');
    }
};
