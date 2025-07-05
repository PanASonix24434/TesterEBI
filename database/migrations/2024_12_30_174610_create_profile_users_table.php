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
       Schema::create('profile_users', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            // Foreign key to users table
            $table->char('user_id', 36);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->string('name');
            $table->string('icno');
            $table->text('address1')->nullable();
            $table->text('address2')->nullable();
            $table->text('address3')->nullable();
            $table->integer('poskod')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->char('parliament', 36)->nullable();
            $table->char('parliament_seat', 36)->nullable();
            $table->integer('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('user_type');
            $table->string('no_phone');
            $table->string('no_phone_office')->nullable();
            $table->string('religion')->nullable();
            $table->string('race')->nullable();
            $table->string('wedding_status')->nullable();
            $table->string('email');
            $table->string('salinan_ic')->nullable();
            $table->string('no_vesel')->nullable();
            $table->string('document')->nullable();
            $table->integer('is_active');
            $table->integer('oku_status')->nullable();
            $table->integer('bumiputera_status')->nullable();
            $table->char('created_by', 36)->nullable();
            $table->char('updated_by', 36)->nullable();
            $table->char('deleted_by', 36)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->timestamp('verified_at')->nullable();
            $table->boolean('verify_status')->nullable();
            $table->boolean('verification_modal_shown')->default(0);
            $table->string('ulasan')->nullable();
            $table->char('type_id', 36)->nullable();
            $table->string('ref')->nullable();
            $table->string('phone_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_office_code')->nullable();
            $table->string('phone_office')->nullable();
            $table->char('gender_id', 36)->nullable();
            $table->char('religion_id', 36)->nullable();
            $table->char('race_id', 36)->nullable();
            $table->char('marital_status_id', 36)->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_bumiputera')->nullable();
            $table->boolean('is_active_ajim')->default(1);
            $table->string('secondary_phone_number', 20)->nullable();
            $table->string('secondary_address_1')->nullable();
            $table->string('secondary_address_2')->nullable();
            $table->string('secondary_address_3')->nullable();
            $table->string('secondary_postcode', 10)->nullable();
            $table->string('secondary_district', 100)->nullable();
            $table->string('secondary_state', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_users');
    }
};
