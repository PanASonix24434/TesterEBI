
<?php

use App\Models\Ppv04b;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppv04b_agree_vessel_numbers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ppv04b_id')
                ->constrained((new Ppv04b())->getTable())
                ->cascadeOnDelete();
            $table->string('vessel_registration_no', 100);
            $table->boolean('owner_consent')->default(false);
            $table->boolean('declaration')->default(false);
            $table->timestamp('agreed_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('ppv04b_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_agree_vessel_numbers');
    }
};