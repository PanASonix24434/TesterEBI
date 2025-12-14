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
        Schema::table('profile_users', function (Blueprint $table) {
            //
            $table->foreignUuid('type_id')->nullable()->constrained('code_masters');
            $table->string('ref')->nullable();
            //$table->string('name')->nullable();
            //$table->string('email')->nullable();
            $table->string('phone_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_office_code')->nullable();
            $table->string('phone_office')->nullable();
            $table->foreignUuid('gender_id')->nullable()->constrained('code_masters');
            $table->foreignUuid('religion_id')->nullable()->constrained('code_masters');
            $table->foreignUuid('race_id')->nullable()->constrained('code_masters');
            $table->foreignUuid('marital_status_id')->nullable()->constrained('code_masters');
            $table->string('status')->nullable();
            $table->boolean('is_bumiputera')->nullable();
            $table->boolean('is_active_ajim')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_users', function (Blueprint $table) {
            //
        });
    }
};
