<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('profile_users', function (Blueprint $table) {
            if (!Schema::hasColumn('profile_users', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }
            if (!Schema::hasColumn('profile_users', 'verify_status')) {
                $table->boolean('verify_status')->nullable();
            }
            if (!Schema::hasColumn('profile_users', 'ulasan')) {
                $table->string('ulasan')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('profile_users', function (Blueprint $table) {
            $table->dropColumn('verified_at');
            $table->dropColumn('verify_status');
            $table->dropColumn('ulasan');
        });
    }
};
