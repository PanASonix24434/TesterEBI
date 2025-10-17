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
        Schema::create('eshnd_bank_acc_changes', function (Blueprint $table) {
            $table->uuid('id')->primary();

			$table->uuid('user_id')->nullable();
			$table->foreign('user_id')->references('id')->on('users');

            $table->uuid('prev_bank_id')->nullable();
            $table->foreign('prev_bank_id')->references('id')->on('code_masters');
            $table->uuid('prev_bank_state_id')->nullable();
            $table->foreign('prev_bank_state_id')->references('id')->on('code_masters');
            $table->string('prev_no_account',20)->nullable();

            $table->uuid('new_bank_id')->nullable();
            $table->foreign('new_bank_id')->references('id')->on('code_masters');
            $table->uuid('new_bank_state_id')->nullable();
            $table->foreign('new_bank_state_id')->references('id')->on('code_masters');
            $table->string('new_no_account',20)->nullable();

            $table->uuid('prev_bank2_id')->nullable();
            $table->foreign('prev_bank2_id')->references('id')->on('code_masters');
            $table->uuid('prev_bank2_state_id')->nullable();
            $table->foreign('prev_bank2_state_id')->references('id')->on('code_masters');
            $table->string('prev_no_account2',20)->nullable();
            $table->string('prev_bank2_owner_ic')->nullable();
            $table->string('prev_bank2_owner_name')->nullable();
            $table->string('prev_bank2_owner_relation')->nullable();

            $table->uuid('new_bank2_id')->nullable();
            $table->foreign('new_bank2_id')->references('id')->on('code_masters');
            $table->uuid('new_bank2_state_id')->nullable();
            $table->foreign('new_bank2_state_id')->references('id')->on('code_masters');
            $table->string('new_no_account2',20)->nullable();
            $table->string('new_bank2_owner_ic')->nullable();
            $table->string('new_bank2_owner_name')->nullable();
            $table->string('new_bank2_owner_relation')->nullable();

            $table->uuid('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on('entities');
            $table->uuid('submitted_by')->nullable();
			$table->foreign('submitted_by')->references('id')->on('users');
            $table->dateTime('submitted_at')->nullable();

            $table->enum('status', ['Disimpan','Dihantar','Disahkan','Tidak Disahkan'])->nullable();
            $table->uuid('decision_by')->nullable();
			$table->foreign('decision_by')->references('id')->on('users');
            $table->dateTime('decision_at')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eshnd_bank_acc_changes');
    }
};
