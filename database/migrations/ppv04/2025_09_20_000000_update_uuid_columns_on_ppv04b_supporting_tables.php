<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppv04b_supporting_docs', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });

        Schema::table('ppv04b_supporting_docs', function (Blueprint $table) {
            $table->uuid('user_id')->nullable()->after('ppv04b_id')->index();
        });

        Schema::table('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
            $table->dropColumn('uploaded_by');
        });

        Schema::table('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
            $table->uuid('uploaded_by')->nullable()->after('filename')->index();
        });
    }

    public function down(): void
    {
        Schema::table('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
            $table->dropColumn('uploaded_by');
        });

        Schema::table('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
            $table->unsignedBigInteger('uploaded_by')->nullable()->after('filename')->index();
        });

        Schema::table('ppv04b_supporting_docs', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });

        Schema::table('ppv04b_supporting_docs', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('ppv04b_id')->index();
        });
    }
};