<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PP_PPV_08_A\Permohonan04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanUlasan04AController;
use App\Http\Controllers\PP_PPV_08_A\PengesahanDokumen04AController;

use App\Http\Controllers\PP_PPV_08_A\TarikhMesyuaratKickoff04AController;
use App\Http\Controllers\PP_PPV_08_A\PengesahanTarikhMesyuaratKickoff04AController;
use App\Http\Controllers\PP_PPV_08_A\SuratJemputanKickoff04AController;
use App\Http\Controllers\PP_PPV_08_A\KeputusanMinitMesyuarat04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanMinitMesyuarat04AController;
use App\Http\Controllers\PP_PPV_08_A\PengesahanMinitMesyuarat04AController;

//ppv 04 a module 3
use App\Http\Controllers\PP_PPV_08_A\TarikhMesyuarat5004AController;
use App\Http\Controllers\PP_PPV_08_A\PengesahanTarikhMesyuarat5004AController;
use App\Http\Controllers\PP_PPV_08_A\NomborVesel04AController;
use App\Http\Controllers\PP_PPV_08_A\LaporanPembinaanVesel5004AController;

//ppv 04 a module 4
use App\Http\Controllers\PP_PPV_08_A\TarikhMesyuarat10004AController;
use App\Http\Controllers\PP_PPV_08_A\PengesahanTarikhMesyuarat10004AController;
use App\Http\Controllers\PP_PPV_08_A\LaporanPembinaanVesel10004AController;
use App\Http\Controllers\PP_PPV_08_A\LaporanHOB04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanSokongan04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanKcspt04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanPpnJpls04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanPpl04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanKcpl04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanPkspt04AController;

//ppv 04 a module 5
use App\Http\Controllers\PP_PPV_08_A\AktivitiSLP04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanAktivitiSLP04AController;
use App\Http\Controllers\PP_PPV_08_A\PemeriksaanPendaftaran04AController;
use App\Http\Controllers\PP_PPV_08_A\PemeriksaanVesel04AController;
use App\Http\Controllers\PP_PPV_08_A\LaporanLPI04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanLesen04AController;

//ppv 04 a module 6
use App\Http\Controllers\PP_PPV_08_A\NoPinBayaran04AController;
use App\Http\Controllers\PP_PPV_08_A\NoSsdGeran04AController;
use App\Http\Controllers\PP_PPV_08_A\ResitPemasangan04AController;
use App\Http\Controllers\PP_PPV_08_A\SemakanPengesahan04AController;
use App\Http\Controllers\PP_PPV_08_A\LesenGeranFizikal04AController;


// PP-PPV-04-A - Main Module 1
	Route::group(['prefix' => 'special-vessel-application-new', 'as' => 'special-vessel-application-new.'], function () {

            Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
                        Route::get('/', [Permohonan04AController::class, 'index'])->name('index');
                        Route::get('/register/{application?}', [Permohonan04AController::class, 'register'])->name('register');
			            Route::get('/edit/{uuid}', [Permohonan04AController::class, 'edit'])->name('edit');
                        Route::post('/submit', [Permohonan04AController::class, 'store'])->name('submit');
                        Route::get('/preview-file', [Permohonan04AController::class, 'previewFile'])->name('preview');

                        Route::get('/date_kickoff/{uuid}', [TarikhMesyuaratKickoff04AController::class, 'date_kickoff'])->name('date_kickoff.show');
                        Route::get('/date_kickoff/edit/{uuid}', [TarikhMesyuaratKickoff04AController::class, 'edit'])->name('date_kickoff.edit');
                        Route::post('/date_kickoff/submit', [TarikhMesyuaratKickoff04AController::class, 'store'])->name('date_kickoff.submit');
                        Route::get('/date_kickoff/preview', [TarikhMesyuaratKickoff04AController::class, 'preview'])->name('date_kickoff.preview');
                        Route::post('/date_kickoff/dummy-submit', [TarikhMesyuaratKickoff04AController::class, 'dummySubmit'])->name('date_kickoff.dummy-submit');

                        Route::get('/date_50/{id}', [TarikhMesyuarat5004AController::class, 'date_50'])->name('date_50');
                        Route::post('/submit/{id}', [TarikhMesyuarat5004AController::class, 'submit'])->name('date_50.submit');
                        Route::get('/viewDocument', [TarikhMesyuarat5004AController::class, 'viewDocument'])->name('date_50.viewDocument');
                        Route::get('/downloadDocument', [TarikhMesyuarat5004AController::class, 'downloadDocument'])->name('date_50.downloadDocument');
                        Route::get('/preview-file', [TarikhMesyuarat5004AController::class, 'previewFile'])->name('date_50.preview');
                        Route::post('/saveDraft', [TarikhMesyuarat5004AController::class, 'saveDraft'])->name('date_50.saveDraft');

                        Route::get('/date_100/{id}', [TarikhMesyuarat10004AController::class, 'date_100'])->name('date_100');
                        Route::post('/date_100/submit/{id}', [TarikhMesyuarat10004AController::class, 'submit'])->name('date_100.submit');
                        Route::get('/date_100/viewDocument', [TarikhMesyuarat10004AController::class, 'viewDocument'])->name('date_100.viewDocument');
                        Route::get('/date_100/downloadDocument', [TarikhMesyuarat10004AController::class, 'downloadDocument'])->name('date_100.downloadDocument');
                        Route::get('/date_100/preview-file', [TarikhMesyuarat10004AController::class, 'previewFile'])->name('date_100.preview');
                        Route::post('/date_100/saveDraft', [TarikhMesyuarat10004AController::class, 'saveDraft'])->name('date_100.saveDraft');

                        Route::get('/register_SLP/{uuid}', [AktivitiSLP04AController::class, 'register_SLP'])->name('register_SLP');
                        Route::post('/register_SLP/{uuid}', [AktivitiSLP04AController::class, 'store'])->name('register_SLP.submit');

                        Route::get('/register_inspection/{uuid}', [PemeriksaanPendaftaran04AController::class, 'register_inspection'])
                            ->name('register_inspection');
                        Route::post('/register_inspection', [PemeriksaanPendaftaran04AController::class, 'store'])
                            ->name('register_inspection.submit');
                });

		Route::group(['prefix' => 'semakan-dokumen', 'as' => 'semakan-dokumen.'], function () {
			Route::get('/', [SemakanUlasan04AController::class, 'index2'])->name('index2');
			Route::get('/check/{id}', [SemakanUlasan04AController::class, 'check'])->name('check');
			Route::get('/viewDocument', [SemakanUlasan04AController::class, 'viewDocument'])->name('viewDocument');
			Route::get('/downloadDocument', [SemakanUlasan04AController::class, 'downloadDocument'])->name('downloadDocument');
			Route::get('/preview-file', [SemakanUlasan04AController::class, 'previewFile'])->name('preview');
			Route::post('/saveDraft', [SemakanUlasan04AController::class, 'saveDraft'])->name('saveDraft');
			Route::post('/submit/{id}', [SemakanUlasan04AController::class, 'submit'])->name('submit');
		});
		
		Route::group(['prefix' => 'pengesahan-ga', 'as' => 'pengesahan-ga.'], function () {
			Route::get('/', [PengesahanDokumen04AController::class, 'index'])->name('index');
			Route::get('/verify/{id}', [PengesahanDokumen04AController::class, 'verify'])->name('verify');
			Route::get('/preview-file', [PengesahanDokumen04AController::class, 'previewFile'])->name('preview');
			Route::post('/submit/{id}', [PengesahanDokumen04AController::class, 'submit'])->name('submit');
			Route::get('/viewDocument', [PengesahanDokumen04AController::class, 'viewDocument'])->name('viewDocument');
			Route::get('/downloadDocument', [PengesahanDokumen04AController::class, 'downloadDocument'])->name('downloadDocument');
			Route::get('/preview-file', [PengesahanDokumen04AController::class, 'previewFile'])->name('preview'); // optional alias
		});

    Route::group(['prefix' => 'tarikh-kickoff-pinda', 'as' => 'tarikh-kickoff-pinda.'], function () {
			Route::get('/', [PengesahanTarikhMesyuaratKickoff04AController::class, 'index'])->name('index');
			Route::get('/date_approvalkickoff/{uuid}', [PengesahanTarikhMesyuaratKickoff04AController::class, 'date_approvalkickoff'])->name('date_approvalkickoff');
			Route::post('/submit', [PengesahanTarikhMesyuaratKickoff04AController::class, 'store'])->name('submit');
		});

    Route::group(['prefix' => 'keputusan-minit-mesyuarat', 'as' => 'keputusan-minit-mesyuarat.'], function () {
			Route::get('/', [KeputusanMinitMesyuarat04AController::class, 'index'])->name('index');
			Route::get('/result_kickoff/{id}', [KeputusanMinitMesyuarat04AController::class, 'result_kickoff'])->name('result_kickoff');
			Route::post('/submit/{id}', [KeputusanMinitMesyuarat04AController::class, 'submit'])->name('submit');
			Route::get('/viewDocument', [KeputusanMinitMesyuarat04AController::class, 'viewDocument'])->name('viewDocument');
			Route::get('/downloadDocument', [KeputusanMinitMesyuarat04AController::class, 'downloadDocument'])->name('downloadDocument');
			Route::get('/preview-file', [KeputusanMinitMesyuarat04AController::class, 'previewFile'])->name('preview');
			Route::post('/saveDraft', [KeputusanMinitMesyuarat04AController::class, 'saveDraft'])->name('saveDraft');
		});

    Route::group(['prefix' => 'semakan-ulasan', 'as' => 'semakan-ulasan.'], function () {
			Route::get('/', [SemakanMinitMesyuarat04AController::class, 'index'])->name('index');
			Route::get('/check_kickoff/{uuid}', [SemakanMinitMesyuarat04AController::class, 'check_kickoff'])->name('check_kickoff');
			Route::post('/save/{id}', [SemakanMinitMesyuarat04AController::class, 'save'])->name('save');
			Route::post('/submit/{id}', [SemakanMinitMesyuarat04AController::class, 'submit'])->name('submit');
			Route::get('/viewDocument', [SemakanMinitMesyuarat04AController::class, 'viewDocument'])->name('viewDocument');
			Route::get('/downloadDocument', [SemakanMinitMesyuarat04AController::class, 'downloadDocument'])->name('downloadDocument');
			Route::get('/preview-file', [SemakanMinitMesyuarat04AController::class, 'previewFile'])->name('preview');
			Route::post('/saveDraft', [SemakanMinitMesyuarat04AController::class, 'saveDraft'])->name('saveDraft');
		});

    Route::group(['prefix' => 'pengesahan-minit-mesyuarat', 'as' => 'pengesahan-minit-mesyuarat.'], function () {
			Route::get('/', [PengesahanMinitMesyuarat04AController::class, 'index'])->name('index');
			Route::get('/approval_kickoff/{uuid}', [PengesahanMinitMesyuarat04AController::class, 'approval_kickoff'])->name('approval_kickoff');
			Route::post('/submit/{id}', [PengesahanMinitMesyuarat04AController::class, 'submit'])->name('submit');
            Route::post('/save/{id}', [PengesahanMinitMesyuarat04AController::class, 'save'])->name('save');
            Route::get('/viewDocument', [PengesahanMinitMesyuarat04AController::class, 'viewDocument'])->name('viewDocument');
            Route::get('/downloadDocument', [PengesahanMinitMesyuarat04AController::class, 'downloadDocument'])->name('downloadDocument');
            Route::get('/preview-file', [PengesahanMinitMesyuarat04AController::class, 'previewFile'])->name('preview');
		});

    Route::group(['prefix' => 'surat-jemputan-50', 'as' => 'surat-jemputan-50.'], function () {
            Route::get('/', [PengesahanTarikhMesyuarat5004AController::class, 'index'])->name('index');
            Route::get('/date_approval50/{uuid}', [PengesahanTarikhMesyuarat5004AController::class, 'date_approval50'])->name('date_approval50');
            Route::post('/save/{id}', [PengesahanTarikhMesyuarat5004AController::class, 'save'])->name('save');
            Route::post('/submit/{id}', [PengesahanTarikhMesyuarat5004AController::class, 'submit'])->name('submit');
            Route::post('/saveDraft', [PengesahanTarikhMesyuarat5004AController::class, 'saveDraft'])->name('saveDraft');
        });

    Route::group(['prefix' => 'kemajuan-50', 'as' => 'kemajuan-50.'], function () {
			Route::get('/', [LaporanPembinaanVesel5004AController::class, 'index'])->name('index');
			Route::get('/vesselreport_50/{uuid}', [LaporanPembinaanVesel5004AController::class, 'vesselreport_50'])->name('vesselreport_50');
			Route::post('/save/{id}', [LaporanPembinaanVesel5004AController::class, 'save'])->name('save');
            Route::post('/submit/{id}', [LaporanPembinaanVesel5004AController::class, 'submit'])->name('submit');
			Route::post('/submit-1', [LaporanPembinaanVesel5004AController::class, 'submit1'])->name('submit-1');
			Route::post('/submit-2', [LaporanPembinaanVesel5004AController::class, 'submit2'])->name('submit-2');
			Route::post('/submit-3', [LaporanPembinaanVesel5004AController::class, 'submit3'])->name('submit-3');
			Route::post('/submit-4', [LaporanPembinaanVesel5004AController::class, 'submit4'])->name('submit-4');
		});

    Route::group(['prefix' => 'surat-jemputan-100', 'as' => 'surat-jemputan-100.'], function () {
			Route::get('/', [PengesahanTarikhMesyuarat10004AController::class, 'index'])->name('index');
			Route::get('/date_approval100/{uuid}', [PengesahanTarikhMesyuarat10004AController::class, 'date_approval100'])->name('date_approval100');
			Route::match(['get', 'post', 'delete'], '/submit/{uuid}', [PengesahanTarikhMesyuarat10004AController::class, 'submit'])->name('submit');
		});

    Route::group(['prefix' => 'kemajuan-100', 'as' => 'kemajuan-100.'], function () {
			Route::get('/', [LaporanPembinaanVesel10004AController::class, 'index'])->name('index');
			Route::get('/vesselreport_100/{uuid}', [LaporanPembinaanVesel10004AController::class, 'vesselreport_100'])->name('vesselreport_100');
			Route::post('/save/{id}', [LaporanPembinaanVesel10004AController::class, 'save'])->name('save');
                        Route::post('/submit/{id}', [LaporanPembinaanVesel10004AController::class, 'submit'])->name('submit');
                        Route::post('/submit-1', [LaporanPembinaanVesel10004AController::class, 'submit1'])->name('submit-1');
                        Route::post('/submit-2', [LaporanPembinaanVesel10004AController::class, 'submit2'])->name('submit-2');
                        Route::post('/submit-3', [LaporanPembinaanVesel10004AController::class, 'submit3'])->name('submit-3');
                        Route::post('/submit-4', [LaporanPembinaanVesel10004AController::class, 'submit4'])->name('submit-4');
                        Route::post('/submit-5', [LaporanPembinaanVesel10004AController::class, 'submit5'])->name('submit-5');
                        Route::post('/submit-6', [LaporanPembinaanVesel10004AController::class, 'submit6'])->name('submit-6');
                        Route::get('/viewDocument', [LaporanPembinaanVesel10004AController::class, 'viewDocument'])->name('viewDocument');
                        Route::get('/downloadDocument', [LaporanPembinaanVesel10004AController::class, 'downloadDocument'])->name('downloadDocument');
                        Route::get('/preview-file', [LaporanPembinaanVesel10004AController::class, 'previewFile'])->name('preview');
                        Route::get('/view-pdf/{file}', [LaporanPembinaanVesel10004AController::class, 'viewPdf'])->name('view-pdf');
                        Route::post('/saveDraft', [LaporanPembinaanVesel10004AController::class, 'saveDraft'])->name('saveDraft');
                });

    Route::group(['prefix' => 'laporan-hob', 'as' => 'laporan-hob.'], function () {
			Route::get('/', [LaporanHOB04AController::class, 'index'])->name('index');
			Route::get('/HOBreport/{uuid}', [LaporanHOB04AController::class, 'HOBreport'])->name('HOBreport');
			Route::post('/submit', [LaporanHOB04AController::class, 'store'])->name('submit');
			Route::post('/submit-1', [LaporanHOB04AController::class, 'submit1'])->name('submit-1');
			Route::post('/submit-2', [LaporanHOB04AController::class, 'submit2'])->name('submit-2');
			Route::post('/submit-3', [LaporanHOB04AController::class, 'submit3'])->name('submit-3');
			Route::post('/submit-4', [LaporanHOB04AController::class, 'submit4'])->name('submit-4');
		});

    Route::group(['prefix' => 'semakan-ulasan-fa', 'as' => 'semakan-ulasan-fa.'], function () {
			Route::get('/', [SemakanSokongan04AController::class, 'index'])->name('index');
			Route::get('/review_support/{id}', [SemakanSokongan04AController::class, 'review_support'])->name('review_support');
                        Route::post('/save/{id}', [SemakanSokongan04AController::class, 'save'])->name('save');
                        Route::post('/submit/{id}', [SemakanSokongan04AController::class, 'submit'])->name('submit');
		});

    Route::group(['prefix' => 'semakan-ulasan-kcspt', 'as' => 'semakan-ulasan-kcspt.'], function () {
			Route::get('/', [SemakanKcspt04AController::class, 'index'])->name('index');
                        Route::get('/review/{id}', [SemakanKcspt04AController::class, 'review'])->name('review');
                        Route::post('/save/{id}', [SemakanKcspt04AController::class, 'save'])->name('save');
                        Route::post('/submit/{id}', [SemakanKcspt04AController::class, 'submit'])->name('submit');
		});

        Route::group(['prefix' => 'semakan-ulasan-pkspt', 'as' => 'semakan-ulasan-pkspt.'], function () {
			Route::get('/', [SemakanPkspt04AController::class, 'index'])->name('index');
                        Route::get('/review/{id}', [SemakanPkspt04AController::class, 'review'])->name('review');
                        Route::post('/submit/{id}', [SemakanPkspt04AController::class, 'submit'])->name('submit');
		});

    Route::group(['prefix' => 'semakan-aktiviti', 'as' => 'semakan-aktiviti.'], function () {
                        Route::get('/', [SemakanAktivitiSLP04AController::class, 'index'])->name('index');
                        Route::get('/review_SLP/{uuid}', [SemakanAktivitiSLP04AController::class, 'review_SLP'])->name('review_SLP');
                        Route::post('/save', [SemakanAktivitiSLP04AController::class, 'save'])->name('save');
                        Route::post('/submit', [SemakanAktivitiSLP04AController::class, 'store'])->name('submit');
                });

    Route::group(['prefix' => 'tarikh-hadir-pemeriksaan', 'as' => 'tarikh-hadir-pemeriksaan.'], function () {
			Route::get('/', [PemeriksaanVesel04AController::class, 'index'])->name('index');
			Route::get('/vessel_inspection/{uuid}', [PemeriksaanVesel04AController::class, 'vessel_inspection'])->name('vessel_inspection');
            Route::post('/save/{uuid}', [PemeriksaanVesel04AController::class, 'save'])->name('save');
            Route::post('/submit/{uuid}', [PemeriksaanVesel04AController::class, 'submit'])->name('submit');
            });

    Route::group(['prefix' => 'laporan-lpi', 'as' => 'laporan-lpi.'], function () {
			Route::get('/', [LaporanLPI04AController::class, 'index'])->name('index');
			Route::get('/report_lpi/{uuid}', [LaporanLPI04AController::class, 'report_lpi'])->name('report_lpi');
            Route::post('/save/{uuid}', [LaporanLPI04AController::class, 'save'])
                            ->whereUuid('uuid')
                            ->name('save');
            Route::post('/submit/{uuid}', [LaporanLPI04AController::class, 'submit'])
                            ->whereUuid('uuid')
                            ->name('submit');
			Route::post('/submit-1', [LaporanLPI04AController::class, 'submit1'])->name('submit-1');
			Route::post('/submit-2', [LaporanLPI04AController::class, 'submit2'])->name('submit-2');
			Route::post('/submit-3', [LaporanLPI04AController::class, 'submit3'])->name('submit-3');
			Route::post('/submit-4', [LaporanLPI04AController::class, 'submit4'])->name('submit-4');
			Route::post('/submit-5', [LaporanLPI04AController::class, 'submit5'])->name('submit-5');
			Route::post('/submit-6', [LaporanLPI04AController::class, 'submit6'])->name('submit-6');
		});

    Route::group(['prefix' => 'semakan-ulasan-kpp', 'as' => 'semakan-ulasan-kpp.'], function () {

			Route::get('/', [SemakanLesen04AController::class, 'index'])->name('index');
			Route::get('/review/{uuid}', [SemakanLesen04AController::class, 'review'])->name('review');
			Route::post('/submit', [SemakanLesen04AController::class, 'store'])->name('submit');
		});
		
    Route::group(['prefix' => 'no-ssd-geran', 'as' => 'no-ssd-geran.'], function () {
			Route::get('/', [NoSsdGeran04AController::class, 'index'])->name('index');
			Route::get('/form/{uuid}', [NoSsdGeran04AController::class, 'form'])->name('form');
			Route::post('/submit', [NoSsdGeran04AController::class, 'store'])->name('submit');
			Route::post('/store/{id}', [NoSsdGeran04AController::class, 'store'])->name('store');
		});

    Route::group(['prefix' => 'resit-pemasangan-tinplate', 'as' => 'resit-pemasangan-tinplate.'], function () {
			Route::get('/', [ResitPemasangan04AController::class, 'index'])->name('index');
			Route::get('/form/{uuid}', [ResitPemasangan04AController::class, 'form'])->name('form');
			Route::post('/submit', [ResitPemasangan04AController::class, 'store'])->name('submit');
			Route::post('/store/{id}', [ResitPemasangan04AController::class, 'store'])->name('store');
			Route::get('/upload/{id}', [ResitPemasangan04AController::class, 'upload'])->name('upload');
		});

    Route::group(['prefix' => 'semakan-pengesahan', 'as' => 'semakan-pengesahan.'], function () {
			Route::get('/', [SemakanPengesahan04AController::class, 'index'])->name('index');
			Route::get('/show', [SemakanPengesahan04AController::class, 'show'])->name('show');
			Route::get('/form/{uuid}', [SemakanPengesahan04AController::class, 'form'])->name('form');
			Route::post('/submit', [SemakanPengesahan04AController::class, 'store'])->name('submit');
			Route::post('/store/{id}', [SemakanPengesahan04AController::class, 'store'])->name('store');
		});

    Route::group(['prefix' => 'lesen-geran-fizikal', 'as' => 'lesen-geran-fizikal.'], function () {
                        Route::get('/', [LesenGeranFizikal04AController::class, 'index'])->name('index');
                        Route::get('/form/{uuid}', [LesenGeranFizikal04AController::class, 'form'])->name('form');
                        Route::post('/submit', [LesenGeranFizikal04AController::class, 'store'])->name('submit');
                        Route::post('/store/{id}', [LesenGeranFizikal04AController::class, 'store'])->name('store');
                        Route::post('/verify-pin/{id}', [LesenGeranFizikal04AController::class, 'verifyPin'])->name('verify-pin');
                });

	});