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
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->boolean('ppn_review')->nullable();
            $table->boolean('ppn_support')->nullable()->after('ppn_review');
            $table->text('ppn_comment')->nullable()->after('ppn_support');
        });
    }
    
    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn(['ppn_review', 'ppn_support', 'ppn_comment']);
        });
    }
    
};
