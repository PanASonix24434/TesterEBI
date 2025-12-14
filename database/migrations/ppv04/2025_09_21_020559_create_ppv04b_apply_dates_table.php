<?php

use App\Models\Ppv04b;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppv04b_apply_dates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ppv04b_id')
                ->constrained((new Ppv04b())->getTable())
                ->cascadeOnDelete();
            $table->date('inspection_date');
            $table->time('inspection_time')->nullable();
            $table->string('inspection_location');
            $table->text('inspection_remarks')->nullable();
            $table->string('inspection_confirm_flag')->nullable();
            $table->date('inspection_date_new')->nullable();
            $table->time('inspection_time_new')->nullable();
            $table->string('inspection_location_new')->nullable();
            $table->text('inspection_change_remarks')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_apply_dates');
    }
};