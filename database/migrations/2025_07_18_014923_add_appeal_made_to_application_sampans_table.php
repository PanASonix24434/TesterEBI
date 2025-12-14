<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->boolean('appeal_made')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('appeal_made');
        });
    }
};
