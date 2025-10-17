<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengesahan', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
           $table->uuid('permohonan_id')->unique();
            $table->string('no_pin', 10)->unique();
            $table->string('no_rujukan', 50)->unique();
            $table->timestamps();

            $table->foreign('permohonan_id')->references('id')->on('permohonans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengesahan');
    }
};
