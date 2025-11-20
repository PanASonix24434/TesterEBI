<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'tz_role')) {
                $table->string('tz_role')->nullable()->after('user_type');
            }

            if (! Schema::hasColumn('users', 'tz_pegawai_role')) {
                $table->string('tz_pegawai_role')->nullable()->after('tz_role');
            }
        });

        if (! Schema::hasTable('tz_vessels')) {
            Schema::create('tz_vessels', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('registration_no')->unique();
                $table->string('name')->nullable();
                $table->string('type')->nullable();
                $table->string('class')->nullable();
                $table->string('license_status')->nullable();
                $table->char('zone', 1)->nullable();
                $table->unsignedInteger('year_built')->nullable();
                $table->string('base')->nullable();
                $table->string('state')->nullable();
                $table->string('home_port_state')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tz_pemohon_profiles')) {
            Schema::create('tz_pemohon_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('pengurus_nama')->nullable();
                $table->string('pemohon_nama')->nullable();
                $table->string('pemohon_nokp')->nullable();
                $table->unsignedInteger('pemohon_umur')->nullable();
                $table->string('pemohon_jantina')->nullable();
                $table->string('pemohon_agama')->nullable();
                $table->string('pemohon_bangsa')->nullable();
                $table->string('pemohon_status_perkahwinan')->nullable();
                $table->boolean('pemohon_status_oku')->nullable();
                $table->boolean('pemohon_status_bumiputera')->nullable();
                $table->string('pemohon_telefon')->nullable();
                $table->string('pemohon_telefon_kedua')->nullable();
                $table->string('pemohon_telefon_pejabat')->nullable();
                $table->string('pemohon_emel')->nullable();
                $table->string('pemohon_alamat')->nullable();
                $table->string('pemohon_alamat_kediaman')->nullable();
                $table->string('pemohon_poskod_kediaman')->nullable();
                $table->string('pemohon_daerah_kediaman')->nullable();
                $table->string('pemohon_negeri_kediaman')->nullable();
                $table->string('pemohon_parlimen')->nullable();
                $table->string('pemohon_kerusi_parlimen')->nullable();
                $table->string('pemohon_alamat_surat')->nullable();
                $table->string('pemohon_poskod_surat')->nullable();
                $table->string('pemohon_daerah_surat')->nullable();
                $table->string('pemohon_negeri_surat')->nullable();
                $table->string('no_siri_ssd_lesen')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tz_permohonans')) {
            Schema::create('tz_permohonans', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('vessel_id')->nullable()->constrained('tz_vessels')->nullOnDelete();
                $table->string('reference_no')->unique()->nullable();
                $table->char('zone', 1)->nullable();
                $table->char('zone_requested', 1)->nullable();
                $table->text('reasons')->nullable();
                $table->date('application_date')->nullable();
                $table->string('status')->default('Permohonan Belum Dihantar');
                $table->timestamp('submitted_at')->nullable();
                $table->string('pin_number')->nullable();
                $table->string('payment_receipt_no')->nullable();
                $table->date('payment_receipt_date')->nullable();
                $table->decimal('payment_receipt_amount', 12, 2)->nullable();
                $table->string('payment_receipt_attachment')->nullable();
                $table->string('payment_receipt_attachment_name')->nullable();
                $table->string('license_print_serial')->nullable();
                $table->string('license_print_result')->nullable();
                $table->timestamp('license_printed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tz_permohonan_documents')) {
            Schema::create('tz_permohonan_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->string('original_name');
                $table->string('stored_name');
                $table->string('stored_disk')->default('public');
                $table->unsignedBigInteger('size')->nullable();
                $table->string('mime_type')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_perm_doc_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_status_histories')) {
            Schema::create('tz_permohonan_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->string('title');
                $table->string('status')->nullable();
                $table->text('ulasan')->nullable();
                $table->string('pelaku')->nullable();
                $table->string('peranan')->nullable();
                $table->string('negeri')->nullable();
                $table->string('pejabat')->nullable();
                $table->timestamp('happened_at')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_perm_status_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_inspections')) {
            Schema::create('tz_permohonan_inspections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->date('inspection_date')->nullable();
                $table->string('inspection_place')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_perm_insp_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_inspection_assignments')) {
            Schema::create('tz_permohonan_inspection_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_inspection_id');
                $table->string('role_key');
                $table->string('assignment_type');
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('email')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_inspection_id', 'tz_pia_inspection_fk')
                    ->references('id')
                    ->on('tz_permohonan_inspections')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_receipts')) {
            Schema::create('tz_permohonan_receipts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->string('receipt_no');
                $table->date('receipt_date');
                $table->decimal('total_amount', 12, 2);
                $table->string('attachment_path')->nullable();
                $table->string('attachment_name')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_perm_receipt_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_receipt_items')) {
            Schema::create('tz_permohonan_receipt_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_receipt_id');
                $table->string('description');
                $table->decimal('amount', 12, 2);
                $table->timestamps();

                $table->foreign('permohonan_receipt_id', 'tz_perm_receipt_item_receipt_fk')
                    ->references('id')
                    ->on('tz_permohonan_receipts')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_rayuans')) {
            Schema::create('tz_permohonan_rayuans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('justification');
                $table->string('status')->default('Submitted');
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_perm_rayuan_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_permohonan_rayuan_documents')) {
            Schema::create('tz_permohonan_rayuan_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_rayuan_id');
                $table->string('description')->nullable();
                $table->string('original_name');
                $table->string('stored_name');
                $table->string('stored_disk')->default('public');
                $table->unsignedBigInteger('size')->nullable();
                $table->string('mime_type')->nullable();
                $table->timestamps();

                $table->foreign('permohonan_rayuan_id', 'tz_rayuan_docs_rayuan_fk')
                    ->references('id')
                    ->on('tz_permohonan_rayuans')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('tz_license_print_logs')) {
            Schema::create('tz_license_print_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_id');
                $table->string('serial_number');
                $table->string('result');
                $table->string('defect_reason')->nullable();
                $table->text('notes')->nullable();
                $table->foreignUuid('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('permohonan_id', 'tz_license_log_perm_fk')
                    ->references('id')
                    ->on('tz_permohonans')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tz_license_print_logs');
        Schema::dropIfExists('tz_permohonan_rayuan_documents');
        Schema::dropIfExists('tz_permohonan_rayuans');
        Schema::dropIfExists('tz_permohonan_receipt_items');
        Schema::dropIfExists('tz_permohonan_receipts');
        Schema::dropIfExists('tz_permohonan_inspection_assignments');
        Schema::dropIfExists('tz_permohonan_inspections');
        Schema::dropIfExists('tz_permohonan_status_histories');
        Schema::dropIfExists('tz_permohonan_documents');
        Schema::dropIfExists('tz_permohonans');
        Schema::dropIfExists('tz_pemohon_profiles');
        Schema::dropIfExists('tz_vessels');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tz_pegawai_role')) {
                $table->dropColumn('tz_pegawai_role');
            }

            if (Schema::hasColumn('users', 'tz_role')) {
                $table->dropColumn('tz_role');
            }
        });
    }
};

