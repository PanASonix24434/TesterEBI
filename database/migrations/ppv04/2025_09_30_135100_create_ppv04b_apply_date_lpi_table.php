
<?php

use App\Models\Ppv04b;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppv04b_apply_date_lpi', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relation to PPV04B application (UUID primary key)
            $table->foreignUuid('ppv04b_id')
                ->constrained((new Ppv04b())->getTable())
                ->cascadeOnDelete();

            // Stage 1: Proposed inspection submission (create-registerInspectionLpi)
            // - Tarikh cadangan pemeriksaan (peringkat 1)
            $table->date('inspection_date_new_one');
            // - Masa cadangan pemeriksaan (peringkat 1)
            $table->time('inspection_time_new_one')->nullable();
            // - Lokasi cadangan pemeriksaan (peringkat 1)
            $table->string('inspection_location_one');
            // - Pengesahan deklarasi pemohon (peringkat 1)
            $table->boolean('inspection_declaration_one')->default(false);

            // Stage 2: Officer action (tabTindakan-PindaTarikhPemeriksaan222)
            // - Keputusan sah/pinda tarikh pemeriksaan (peringkat 2)
            $table->string('inspection_confirm_flag_two')->nullable();
            // - Tarikh pemeriksaan baharu (peringkat 2)
            $table->date('inspection_date_new_two')->nullable();
            // - Masa pemeriksaan baharu (peringkat 2)
            $table->time('inspection_time_new_two')->nullable();
            // - Lokasi pemeriksaan baharu (peringkat 2)
            $table->string('inspection_location_new_two')->nullable();
            // - Pegawai pemeriksa yang ditugaskan (peringkat 2)
            $table->foreignUuid('inspection_officer_one')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignUuid('inspection_officer_two')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignUuid('inspection_officer_three')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            // - Ulasan pindaan tarikh (peringkat 2)
            $table->text('inspection_change_remarks_two')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_apply_date_lpi');
    }
};