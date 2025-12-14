<?php

use App\Models\CodeMaster;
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
        // ------------------------------------------------------------------
        // 1. SLP Domestik Applications (create or upgrade)
        // ------------------------------------------------------------------
        if (!Schema::hasTable('slp_domestik_applications')) {
        Schema::create('slp_domestik_applications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('user_id');
                $table->uuid('vessel_id')->nullable();
                $table->string('reference_number', 50)->nullable()->unique();
                $table->string('nombor_siri_permit', 100)->nullable();
                $table->string('application_type', 100)->nullable();
                $table->string('tujuan_permohonan', 255)->nullable();
                $table->uuid('negeri_pangkalan_mula')->nullable();
                $table->uuid('daerah_pangkalan_mula')->nullable();
                $table->uuid('pangkalan_mula')->nullable();
                $table->date('tarikh_dijangka_tiba')->nullable();
                $table->uuid('negeri_pangkalan_akhir')->nullable();
                $table->uuid('daerah_pangkalan_akhir')->nullable();
                $table->uuid('pangkalan_akhir')->nullable();
                $table->string('pemilik_vesel_syarikat', 255)->nullable();
                $table->string('warganegara', 100)->nullable();
                $table->string('tekong_name', 255)->nullable();
                $table->string('tekong_passport_ic', 50)->nullable();
                $table->string('tekong_nationality', 100)->nullable();
                $table->string('tekong_address1', 255)->nullable();
                $table->string('tekong_address2', 255)->nullable();
                $table->string('tekong_address3', 255)->nullable();
                $table->string('tekong_postcode', 20)->nullable();
                $table->string('tekong_city', 100)->nullable();
                $table->string('tekong_country', 100)->nullable();
                $table->uuid('tekong_state')->nullable();
                $table->uuid('tekong_district')->nullable();
                $table->integer('bilangan_kru')->default(0);
                $table->string('tekong_document_path', 500)->nullable();
                $table->string('kru_document_path', 500)->nullable();
                $table->string('perakuan', 10)->nullable();
                $table->json('crew_data')->nullable();
                $table->text('catatan')->nullable();
                $table->uuid('status_id')->nullable();
                $table->string('current_stage', 50)->nullable();
                $table->uuid('current_assignee_id')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->uuid('entity_id')->nullable();
                $table->uuid('created_by')->nullable();
                $table->uuid('updated_by')->nullable();
                $table->uuid('deleted_by')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('set null');
                $table->foreign('status_id')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('current_assignee_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('negeri_pangkalan_mula')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('daerah_pangkalan_mula')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('pangkalan_mula')->references('id')->on('jetties')->onDelete('set null');
                $table->foreign('negeri_pangkalan_akhir')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('daerah_pangkalan_akhir')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('pangkalan_akhir')->references('id')->on('jetties')->onDelete('set null');
                $table->foreign('tekong_state')->references('id')->on('code_masters')->onDelete('set null');
                $table->foreign('tekong_district')->references('id')->on('code_masters')->onDelete('set null');
            });
        } else {
            Schema::table('slp_domestik_applications', function (Blueprint $table) {
                $tableName = 'slp_domestik_applications';

                $addString = function (string $column, int $length = 255, ?string $after = null) use ($table, $tableName) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $columnDefinition = $table->string($column, $length)->nullable();
                        if ($after) {
                            $columnDefinition->after($after);
                        }
                    }
                };

                $addUuid = function (string $column, ?string $after = null) use ($table, $tableName) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $columnDefinition = $table->uuid($column)->nullable();
                        if ($after) {
                            $columnDefinition->after($after);
                        }
                    }
                };

                $addJson = function (string $column, ?string $after = null) use ($table, $tableName) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $columnDefinition = $table->json($column)->nullable();
                        if ($after) {
                            $columnDefinition->after($after);
                        }
                    }
                };

                $addText = function (string $column, ?string $after = null) use ($table, $tableName) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $columnDefinition = $table->text($column)->nullable();
                        if ($after) {
                            $columnDefinition->after($after);
                        }
                    }
                };

                if (!Schema::hasColumn($tableName, 'nombor_siri_permit')) {
                    $table->string('nombor_siri_permit', 100)->nullable()->after('reference_number');
                }

                if (!Schema::hasColumn($tableName, 'application_type')) {
                    $table->string('application_type', 100)->nullable()->after('nombor_siri_permit');
                }

                $addString('tujuan_permohonan', 255, 'application_type');

                $addUuid('negeri_pangkalan_mula', 'tujuan_permohonan');
                $addUuid('daerah_pangkalan_mula', 'negeri_pangkalan_mula');

                if (!Schema::hasColumn($tableName, 'pangkalan_mula')) {
                    $table->string('pangkalan_mula', 100)->nullable()->after('daerah_pangkalan_mula');
                }

                if (!Schema::hasColumn($tableName, 'tarikh_dijangka_tiba')) {
                    $table->date('tarikh_dijangka_tiba')->nullable()->after('pangkalan_mula');
                }

                $addUuid('negeri_pangkalan_akhir', 'tarikh_dijangka_tiba');
                $addUuid('daerah_pangkalan_akhir', 'negeri_pangkalan_akhir');

                if (!Schema::hasColumn($tableName, 'pangkalan_akhir')) {
                    $table->string('pangkalan_akhir', 100)->nullable()->after('daerah_pangkalan_akhir');
                }

                if (!Schema::hasColumn($tableName, 'pemilik_vesel_syarikat')) {
                    $table->string('pemilik_vesel_syarikat', 255)->nullable()->after('pangkalan_akhir');
                }

                if (!Schema::hasColumn($tableName, 'warganegara')) {
                    $table->string('warganegara', 100)->nullable()->after('pemilik_vesel_syarikat');
                }

                $addString('tekong_name', 255, 'warganegara');
                $addString('tekong_passport_ic', 50, 'tekong_name');
                $addString('tekong_nationality', 100, 'tekong_passport_ic');
                $addString('tekong_address1', 255, 'tekong_nationality');
                $addString('tekong_address2', 255, 'tekong_address1');
                $addString('tekong_address3', 255, 'tekong_address2');
                $addString('tekong_postcode', 20, 'tekong_address3');
                $addString('tekong_city', 100, 'tekong_postcode');
                $addString('tekong_country', 100, 'tekong_city');

                $addUuid('tekong_state', 'tekong_country');
                $addUuid('tekong_district', 'tekong_state');

                if (!Schema::hasColumn($tableName, 'bilangan_kru')) {
                    $table->integer('bilangan_kru')->default(0)->after('tekong_district');
                }

                $addString('tekong_document_path', 500, 'bilangan_kru');
                $addString('kru_document_path', 500, 'tekong_document_path');
                $addString('perakuan', 10, 'kru_document_path');
                $addJson('crew_data', 'perakuan');
                $addText('catatan', 'crew_data');

                if (!Schema::hasColumn($tableName, 'current_stage')) {
                    $table->string('current_stage', 50)->nullable()->after('status_id');
                }

                if (!Schema::hasColumn($tableName, 'current_assignee_id')) {
                    $table->uuid('current_assignee_id')->nullable()->after('current_stage');
                }

                if (!Schema::hasColumn($tableName, 'submitted_at')) {
                    $table->timestamp('submitted_at')->nullable()->after('current_assignee_id');
                }
            });

            // Ensure foreign keys exist (ignored if already present)
        }

        // ------------------------------------------------------------------
        // 2. Vessel equipment helper table
        // ------------------------------------------------------------------
        if (!Schema::hasTable('vessel_equipments')) {
        Schema::create('vessel_equipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_id');
            $table->string('name', 255);
                $table->integer('quantity')->default(0);
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('cascade');
        });
        }

        // ------------------------------------------------------------------
        // 3. Vessel additional metadata
        // ------------------------------------------------------------------
        Schema::table('vessels', function (Blueprint $table) {
            $columns = [
                'vesel_origin_country' => fn () => $table->string('vesel_origin_country', 100)->nullable()->after('vessel_no'),
                'vessel_body_type'     => fn () => $table->string('vessel_body_type', 100)->nullable()->after('vesel_origin_country'),
                'length'               => fn () => $table->decimal('length', 8, 2)->nullable()->after('vessel_body_type'),
                'width'                => fn () => $table->decimal('width', 8, 2)->nullable()->after('length'),
                'depth'                => fn () => $table->decimal('depth', 8, 2)->nullable()->after('width'),
                'vesel_origin_base'    => fn () => $table->string('vesel_origin_base', 255)->nullable()->after('depth'),
                'jenama_enjin'         => fn () => $table->string('jenama_enjin', 100)->nullable()->after('vesel_origin_base'),
                'model_enjin'          => fn () => $table->string('model_enjin', 100)->nullable()->after('jenama_enjin'),
                'kuasa_kuda_enjin'     => fn () => $table->decimal('kuasa_kuda_enjin', 8, 2)->nullable()->after('model_enjin'),
                'nombor_enjin'         => fn () => $table->string('nombor_enjin', 100)->nullable()->after('kuasa_kuda_enjin'),
                'bilangan_petak_ikan'  => fn () => $table->integer('bilangan_petak_ikan')->nullable()->after('nombor_enjin'),
            ];

            foreach ($columns as $column => $callback) {
                if (!Schema::hasColumn('vessels', $column)) {
                    $callback();
                }
            }
        });

        // ------------------------------------------------------------------
        // 4. SLP Domestik step history
        // ------------------------------------------------------------------
        if (!Schema::hasTable('slp_domestik_step_history')) {
        Schema::create('slp_domestik_step_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');
                $table->string('status', 100);
            $table->text('remarks')->nullable();
                $table->uuid('actor_user_id')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('slp_domestik_applications')->onDelete('cascade');
                $table->foreign('actor_user_id')->references('id')->on('users')->nullOnDelete();
        });
        }

        // ------------------------------------------------------------------
        // 5. SLP Domestik bukti vesel repository
        // ------------------------------------------------------------------
        if (!Schema::hasTable('slp_domestik_bukti_vesel')) {
        Schema::create('slp_domestik_bukti_vesel', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_id');
                $table->string('file_name', 255)->nullable();
                $table->string('file_path', 500)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('file_size', 50)->nullable();
            $table->uuid('uploaded_by')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('slp_domestik_applications')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
        });
        }

        // ------------------------------------------------------------------
        // 6. SLP Luar Negara Applications (create if missing)
        // ------------------------------------------------------------------
		if (!Schema::hasTable('slp_luar_negara_applications')) {
		Schema::create('slp_luar_negara_applications', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->uuid('user_id');
				$table->uuid('vessel_id')->nullable();
				$table->string('reference_number', 50)->nullable()->unique();
				$table->string('application_type', 100)->nullable();
			$table->uuid('negeri_pangkalan_mula')->nullable();
				$table->string('pangkalan_mula', 255)->nullable(); // text entry for foreign port
			$table->date('tarikh_dijangka_tiba')->nullable();
			$table->uuid('negeri_pangkalan_akhir')->nullable();
			$table->uuid('daerah_pangkalan_akhir')->nullable();
			$table->uuid('pangkalan_akhir')->nullable();
			$table->string('nombor_siri_permit', 100)->nullable();
			$table->string('pemilik_vesel_syarikat', 255)->nullable();
			$table->string('warganegara', 100)->nullable();
			$table->string('tekong_name', 255)->nullable();
				$table->string('tekong_passport_ic', 50)->nullable();
			$table->string('tekong_nationality', 100)->nullable();
			$table->text('tekong_address1')->nullable();
			$table->text('tekong_address2')->nullable();
			$table->text('tekong_address3')->nullable();
				$table->string('tekong_postcode', 20)->nullable();
			$table->string('tekong_city', 100)->nullable();
			$table->string('tekong_country', 100)->nullable();
			$table->uuid('tekong_state')->nullable();
			$table->uuid('tekong_district')->nullable();
			$table->string('tekong_document_path', 500)->nullable();
			$table->integer('bilangan_kru')->nullable();
			$table->string('kru_document_path', 500)->nullable();
			$table->string('perakuan', 10)->nullable();
			$table->json('crew_data')->nullable();
			$table->text('catatan')->nullable();
			$table->uuid('status_id')->nullable();
			$table->string('current_stage', 50)->nullable();
			$table->uuid('current_assignee_id')->nullable();
			$table->timestamp('submitted_at')->nullable();
			$table->uuid('entity_id')->nullable();
			$table->uuid('created_by')->nullable();
			$table->uuid('updated_by')->nullable();
			$table->uuid('deleted_by')->nullable();
			$table->timestamps();
			$table->softDeletes();

			$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
				$table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('set null');
			$table->foreign('status_id')->references('id')->on('code_masters')->onDelete('set null');
			$table->foreign('current_assignee_id')->references('id')->on('users')->onDelete('set null');
			$table->foreign('negeri_pangkalan_mula')->references('id')->on('code_masters')->onDelete('set null');
			$table->foreign('negeri_pangkalan_akhir')->references('id')->on('code_masters')->onDelete('set null');
			$table->foreign('daerah_pangkalan_akhir')->references('id')->on('code_masters')->onDelete('set null');
			$table->foreign('pangkalan_akhir')->references('id')->on('jetties')->onDelete('set null');
			$table->foreign('tekong_state')->references('id')->on('code_masters')->onDelete('set null');
			$table->foreign('tekong_district')->references('id')->on('code_masters')->onDelete('set null');
		});
		}

        // ------------------------------------------------------------------
        // 7. SLP Luar Negara supplementary tables
        // ------------------------------------------------------------------
		if (!Schema::hasTable('slp_luar_negara_step_history')) {
		Schema::create('slp_luar_negara_step_history', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->uuid('application_id');
				$table->string('status', 100);
			$table->text('remarks')->nullable();
				$table->uuid('actor_user_id')->nullable();
			$table->timestamps();

			$table->foreign('application_id')->references('id')->on('slp_luar_negara_applications')->onDelete('cascade');
				$table->foreign('actor_user_id')->references('id')->on('users')->nullOnDelete();
		});
		}

		if (!Schema::hasTable('slp_luar_negara_bukti_vesel')) {
		Schema::create('slp_luar_negara_bukti_vesel', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->uuid('application_id');
				$table->string('file_name', 255)->nullable();
				$table->string('file_path', 500)->nullable();
				$table->string('keterangan', 255)->nullable();
			$table->integer('file_size')->nullable();
			$table->uuid('uploaded_by')->nullable();
			$table->timestamps();

			$table->foreign('application_id')->references('id')->on('slp_luar_negara_applications')->onDelete('cascade');
			$table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
		});
		}

		if (!Schema::hasTable('slp_luar_negara_documents')) {
		Schema::create('slp_luar_negara_documents', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->uuid('application_id');
				$table->string('document_type', 100)->nullable();
			$table->string('document_label', 500)->nullable();
			$table->string('file_name', 500)->nullable();
			$table->string('file_path', 500)->nullable();
			$table->text('keterangan')->nullable();
			$table->uuid('uploaded_by')->nullable();
			$table->timestamps();

			$table->foreign('application_id')->references('id')->on('slp_luar_negara_applications')->onDelete('cascade');
			$table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');
		});
		}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove CodeMaster seed entries created elsewhere
        CodeMaster::where('type', 'slp_application_type')
            ->whereIn('code', ['PP-SLP-01-A', 'PP-SLP-01-B', 'PP-SLP-01-C', 'PP-SLP-01-D', 'PP-SLP-01-E'])
            ->delete();

        Schema::table('vessels', function (Blueprint $table) {
            $columns = [
                'vesel_origin_country',
                'vessel_body_type',
                'length',
                'width',
                'depth',
                'vesel_origin_base',
                'jenama_enjin',
                'model_enjin',
                'kuasa_kuda_enjin',
                'nombor_enjin',
                'bilangan_petak_ikan',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('vessels', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        $tables = [
            'slp_luar_negara_documents',
            'slp_luar_negara_bukti_vesel',
            'slp_luar_negara_step_history',
            'slp_luar_negara_applications',
            'slp_domestik_bukti_vesel',
            'slp_domestik_step_history',
            'vessel_equipments',
            'slp_domestik_applications',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::dropIfExists($table);
            }
        }
    }

};

