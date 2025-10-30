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
        if (!Schema::hasTable('ppv04a_vessel_kickoff')) {
            Schema::create('ppv04a_vessel_kickoff', function (Blueprint $table) {
                $table->increments('id');

                $table->uuid('application_id');
                $table->uuid('application_type_id')->nullable();
                $table->string('type_meeting', 50)->nullable();
                $table->string('meeting_place')->nullable();
                $table->string('persetujuan', 10)->nullable();
                $table->uuid('inspector_one_id')->nullable();
                $table->uuid('inspector_two_id')->nullable();

                $table->date('suggested_date')->nullable();
                $table->date('new_date')->nullable();
                $table->dateTime('meeting_time')->nullable();
                $table->dateTime('new_meeting_time')->nullable();

                $table->string('shipyard_suggestion')->nullable();
                $table->string('new_shipyard_suggestion')->nullable();

                $table->string('vessel_pic_1_path')->nullable();
                $table->string('vessel_pic_2_path')->nullable();
                $table->string('vessel_pic_3_path')->nullable();

                $table->uuid('created_by')->nullable();
                $table->uuid('updated_by')->nullable();
                $table->uuid('deleted_by')->nullable();

                // keep soft deletes in line with project conventions
                $table->softDeletes();

                // indexes
                $table->index('application_id');
                $table->index('application_type_id');
                $table->index('inspector_one_id');
                $table->index('inspector_two_id');

                // foreign keys
                $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
                $table->foreign('application_type_id')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('inspector_one_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('inspector_two_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_kickoff');
    }
};
