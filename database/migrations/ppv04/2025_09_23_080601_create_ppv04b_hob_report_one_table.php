<?php

use App\Models\Ppv04b;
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
        Schema::create('ppv04b_hob_report_one', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relationship: belongs to PPV04B application (UUID string key)
            $table->uuid('ppv04b_id')->index();

            // Kepatuhan - Pelan susun atur vesel (General Arrangement / GA)
            $table->text('patuh_11')->nullable();
            // Catatan - Pelan susun atur vesel (General Arrangement / GA)
            $table->text('catat_11')->nullable();

            // Kepatuhan - Tandas
            $table->text('patuh_12')->nullable();
            // Catatan - Tandas
            $table->text('catat_12')->nullable();

            // Kepatuhan - Sinki (First Old Kit)
            $table->text('patuh_13')->nullable();
            // Catatan - Sinki (First Old Kit)
            $table->text('catat_13')->nullable();

            // Kepatuhan - Ruang tidur/rehat (Pekeliling Pelesenan Bil. 9/2021)
            $table->text('patuh_14')->nullable();
            // Catatan - Ruang tidur/rehat (Pekeliling Pelesenan Bil. 9/2021)
            $table->text('catat_14')->nullable();

            // Kepatuhan - Petak ikan cat epoxy food grade / suitable for drinking water
            $table->text('patuh_15')->nullable();
            // Catatan - Petak ikan cat epoxy food grade / suitable for drinking water
            $table->text('catat_15')->nullable();

            // Kepatuhan - Sistem penyejuk ikan (RSW / flake ice / deep freezer)
            $table->text('patuh_16')->nullable();
            // Catatan - Sistem penyejuk ikan (RSW / flake ice / deep freezer)
            $table->text('catat_16')->nullable();

            // Kepatuhan - Kawasan pengendalian ikan cat epoxy food grade + pelindung
            $table->text('patuh_17')->nullable();
            // Catatan - Kawasan pengendalian ikan cat epoxy food grade + pelindung
            $table->text('catat_17')->nullable();

            // Kepatuhan - Pengasingan petak ikan dan dek kemudi/enjin (bendul/coaming)
            $table->text('patuh_18')->nullable();
            // Catatan - Pengasingan petak ikan dan dek kemudi/enjin (bendul/coaming)
            $table->text('catat_18')->nullable();

            // Kepatuhan - Tempat penyimpanan peralatan dan bahan kimia
            $table->text('patuh_19')->nullable();
            // Catatan - Tempat penyimpanan peralatan dan bahan kimia
            $table->text('catat_19')->nullable();

            // Kepatuhan - Kemudahan bekalan simpanan air tawar
            $table->text('patuh_110')->nullable();
            // Catatan - Kemudahan bekalan simpanan air tawar
            $table->text('catat_110')->nullable();

            // Kepatuhan - Ruang memasak
            $table->text('patuh_111')->nullable();
            // Catatan - Ruang memasak
            $table->text('catat_111')->nullable();

            // Kepatuhan - Papan tunda yang tidak mudah berkarat
            $table->text('patuh_112')->nullable();
            // Catatan - Papan tunda yang tidak mudah berkarat
            $table->text('catat_112')->nullable();

            // Kepatuhan - Lampu yang bertutup
            $table->text('patuh_113')->nullable();
            // Catatan - Lampu yang bertutup
            $table->text('catat_113')->nullable();

            // Kepatuhan - Alat MTU bertauliah berfungsi dan aktif
            $table->text('patuh_21')->nullable();
            // Catatan - Alat MTU bertauliah berfungsi dan aktif
            $table->text('catat_21')->nullable();

            // Kepatuhan - Peralatan pengendalian ikan yang tidak mudah berkarat
            $table->text('patuh_22')->nullable();
            // Catatan - Peralatan pengendalian ikan yang tidak mudah berkarat
            $table->text('catat_22')->nullable();

            // Kepatuhan - Tong sampah
            $table->text('patuh_23')->nullable();
            // Catatan - Tong sampah
            $table->text('catat_23')->nullable();

            // Kepatuhan - Alat pemadam api
            $table->text('patuh_24')->nullable();
            // Catatan - Alat pemadam api
            $table->text('catat_24')->nullable();

            // Kepatuhan - Jaket keselamatan yang mencukupi
            $table->text('patuh_25')->nullable();
            // Catatan - Jaket keselamatan yang mencukupi
            $table->text('catat_25')->nullable();

            // Kepatuhan - Peti kecemasan (First Aid)
            $table->text('patuh_26')->nullable();
            // Catatan - Peti kecemasan (First Aid)
            $table->text('catat_26')->nullable();

            // Kepatuhan - Pam air berasingan dengan Bilges Water Pump
            $table->text('patuh_27')->nullable();
            // Catatan - Pam air berasingan dengan Bilges Water Pump
            $table->text('catat_27')->nullable();

            // Kepatuhan - Apron/Sarung tangan/Kasut but & keperluan pengendalian ikan
            $table->text('patuh_28')->nullable();
            // Catatan - Apron/Sarung tangan/Kasut but & keperluan pengendalian ikan
            $table->text('catat_28')->nullable();

            // Ulasan perakuan pegawai
            $table->text('declaration_1')->nullable();
            // Persetujuan perakuan pegawai (checkbox pengesahan)
            $table->boolean('declaration_2')->default(false);

            $table->timestamps();
            $table->softDeletes();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->foreign('ppv04b_id')
                ->references('id')
                ->on((new Ppv04b())->getTable())
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_hob_report_one');
    }
};