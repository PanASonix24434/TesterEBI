<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-02 , TERPAKAI 
|--------------------------------------------------------------------------
 */

use App\Http\Controllers\PP_PPV\PP_PPV_02\TERPAKAI;

Route::prefix('PP-PPV-02')->as('PP-PPV-02.')->group(function () {

    Route::prefix('PEMOHON')->as('PEMOHON.')->group(function () {
        Route::get('/', [TERPAKAI\PEMOHONController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\PEMOHONController::class, 'show'])->name('SHOW');
        Route::get('/form', [TERPAKAI\PEMOHONController::class, 'form'])->name('FORM');
        Route::post('/store', [TERPAKAI\PEMOHONController::class, 'store'])->name('STORE');
        Route::get('/ship/surveyor/report', [TERPAKAI\PEMOHONController::class, 'shipSuveyorReport'])->name('SHIP_SURVEYOR_REPORT');
        Route::get('/activity/form', [TERPAKAI\PEMOHONController::class, 'activityForm'])->name('ACTIVITY_FORM');
        Route::get('/inspection_set_100', [TERPAKAI\PEMOHONController::class, 'inspection_set_100'])->name('INSPECTION_SET_100');
        Route::get('/upload/document', [TERPAKAI\PEMOHONController::class, 'upload_document'])->name('UPLOAD_DCOUMENT');
        Route::get('/registration_no_approval', [TERPAKAI\PEMOHONController::class, 'registration_no_approval'])->name('REGISTRATION_NO_APPROVAL');
        Route::get('/inspection_set_date', [TERPAKAI\PEMOHONController::class, 'inspection_set_date'])->name('INSPECTION_SET_DATE');

        Route::get('/application/declarations', [TERPAKAI\PEMOHONController::class, 'declaration'])->name('DECLARATION');
    });

    Route::prefix('PPT')->as('PPT.')->group(function () {
        Route::get('/', [TERPAKAI\PPTController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\PPTController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\PPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKEJ')->as('PKEJ.')->group(function () {
        Route::get('/', [TERPAKAI\PKEJController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\PKEJController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\PKEJController::class, 'store'])->name('STORE');

        Route::get('/inspection_100', [TERPAKAI\PKEJController::class, 'inspection_100'])->name('INSPECTION_100');
        Route::post('/inspection_100/store', [TERPAKAI\PKEJController::class, 'inspection_100_store'])->name('100_INSPECTION_STORE');
        Route::get('/inspection_100/submit', [TERPAKAI\PKEJController::class, 'inspection_100_submit'])->name('100_INSPECTION_SUBMIT');
    });

    Route::prefix('KCT')->as('KCT.')->group(function () {
        Route::get('/', [TERPAKAI\KCTController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\KCTController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\KCTController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKSPT')->as('PKSPT.')->group(function () {
        Route::get('/', [TERPAKAI\PKSPTController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\PKSPTController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\PKSPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('KPP')->as('KPP.')->group(function () {
        Route::get('/', [TERPAKAI\KPPController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\KPPController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\KPPController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCBION')->as('KCBION.')->group(function () {
        Route::get('/', [TERPAKAI\KCBIONController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\KCBIONController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\KCBIONController::class, 'store'])->name('STORE');
        Route::get('/inspection_hob', [TERPAKAI\KCBIONController::class, 'inspection_hob'])->name('INSPECTION_HOB');
        Route::post('/inspection_hob/store', [TERPAKAI\KCBIONController::class, 'inspection_hob_store'])->name('INSPECTION_HOB_STORE');
    });

    Route::prefix('KDP')->as('KDP.')->group(function () {
        Route::get('/', [TERPAKAI\KDPController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\KDPController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\KDPController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAD')->as('FAD.')->group(function () {
        Route::get('/', [TERPAKAI\FADController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [TERPAKAI\FADController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [TERPAKAI\FADController::class, 'store'])->name('STORE');
        Route::get('/show_inspection', [TERPAKAI\FADController::class, 'inspection'])->name('inspection');
        Route::post('/store_inspection_vessel', [TERPAKAI\FADController::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/store_inspection_engine', [TERPAKAI\FADController::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/store_inspection_equipment', [TERPAKAI\FADController::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/store_inspection_navigation', [TERPAKAI\FADController::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/store_inspection_safety', [TERPAKAI\FADController::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/store_inspection_fishing_gear', [TERPAKAI\FADController::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/store_inspection_fishing_detail', [TERPAKAI\FADController::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/store_inspection_submit_inspection', [TERPAKAI\FADController::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    });

    Route::prefix('PPN')->as('PPN.')->group(function () {
        Route::get('/', [TERPAKAI\PPNController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\PPNController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\PPNController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAT')->as('FAT.')->group(function () {
        Route::get('/', [TERPAKAI\FATController::class, 'index'])->name('INDEX');
        Route::get('/show', [TERPAKAI\FATController::class, 'show'])->name('SHOW');
        Route::post('/store', [TERPAKAI\FATController::class, 'store'])->name('STORE');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-04-A
|--------------------------------------------------------------------------
 */

use App\Http\Controllers\PP_PPV_04_A\Permohonan04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanUlasan04AController;
use App\Http\Controllers\PP_PPV_04_A\PengesahanDokumen04AController;

use App\Http\Controllers\PP_PPV_04_A\TarikhMesyuaratKickoff04AController;
use App\Http\Controllers\PP_PPV_04_A\PengesahanTarikhMesyuaratKickoff04AController;
use App\Http\Controllers\PP_PPV_04_A\SuratJemputanKickoff04AController;
use App\Http\Controllers\PP_PPV_04_A\KeputusanMinitMesyuarat04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanMinitMesyuarat04AController;
use App\Http\Controllers\PP_PPV_04_A\PengesahanMinitMesyuarat04AController;

//ppv 04 a module 3
use App\Http\Controllers\PP_PPV_04_A\TarikhMesyuarat5004AController;
use App\Http\Controllers\PP_PPV_04_A\PengesahanTarikhMesyuarat5004AController;
use App\Http\Controllers\PP_PPV_04_A\NomborVesel04AController;
use App\Http\Controllers\PP_PPV_04_A\LaporanPembinaanVesel5004AController;

//ppv 04 a module 4
use App\Http\Controllers\PP_PPV_04_A\TarikhMesyuarat10004AController;
use App\Http\Controllers\PP_PPV_04_A\PengesahanTarikhMesyuarat10004AController;
use App\Http\Controllers\PP_PPV_04_A\LaporanPembinaanVesel10004AController;
use App\Http\Controllers\PP_PPV_04_A\LaporanHOB04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanSokongan04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanKcspt04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanPpnJpls04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanPpl04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanKcpl04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanPkspt04AController;

//ppv 04 a module 5
use App\Http\Controllers\PP_PPV_04_A\AktivitiSLP04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanAktivitiSLP04AController;
use App\Http\Controllers\PP_PPV_04_A\PemeriksaanPendaftaran04AController;
use App\Http\Controllers\PP_PPV_04_A\PemeriksaanVesel04AController;
use App\Http\Controllers\PP_PPV_04_A\LaporanLPI04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanLesen04AController;

//ppv 04 a module 6
use App\Http\Controllers\PP_PPV_04_A\NoPinBayaran04AController;
use App\Http\Controllers\PP_PPV_04_A\NoSsdGeran04AController;
use App\Http\Controllers\PP_PPV_04_A\ResitPemasangan04AController;
use App\Http\Controllers\PP_PPV_04_A\SemakanPengesahan04AController;
use App\Http\Controllers\PP_PPV_04_A\LesenGeranFizikal04AController;

Route::group(['prefix' => 'permohonan-vesel', 'as' => 'permohonan-vesel.'], function () {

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
        Route::get('/extra-file', [SemakanUlasan04AController::class, 'viewExtraFile'])->name('viewExtraFile');
        Route::post('/saveDraft', [SemakanUlasan04AController::class, 'saveDraft'])->name('saveDraft');
        Route::post('/submit/{id}', [SemakanUlasan04AController::class, 'submit'])->name('submit');
        Route::post('/save/{id}', [SemakanUlasan04AController::class, 'save'])->name('save');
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
        Route::post('/preview-file/{id}', [KeputusanMinitMesyuarat04AController::class, 'preview'])->name('preview.post');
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

    // 3. Semakan & Ulasan – PPN/JLPS
    Route::group(['prefix' => 'semakan-ulasan-ppn', 'as' => 'semakan-ulasan-ppn.'], function () {
        Route::get('/', [SemakanPpnJpls04AController::class, 'index'])->name('index');
        Route::get('/review/{id}', [SemakanPpnJpls04AController::class, 'review'])->name('review');
        Route::post('/save/{id}', [SemakanPpnJpls04AController::class, 'save'])->name('save');
        Route::post('/submit/{id}', [SemakanPpnJpls04AController::class, 'submit'])->name('submit');
    });

    // 4. Semakan & Ulasan – PPL
    Route::group(['prefix' => 'semakan-ulasan-ppl', 'as' => 'semakan-ulasan-ppl.'], function () {
        Route::get('/', [SemakanPpl04AController::class, 'index'])->name('index');
        Route::get('/review/{id}', [SemakanPpl04AController::class, 'review'])->name('review');
        Route::post('/save/{id}', [SemakanPpl04AController::class, 'save'])->name('save');
        Route::post('/submit/{id}', [SemakanPpl04AController::class, 'submit'])->name('submit');
    });

    // 5. Semakan & Ulasan – KCPL
    Route::group(['prefix' => 'semakan-ulasan-kcpl', 'as' => 'semakan-ulasan-kcpl.'], function () {
        Route::get('/', [SemakanKcpl04AController::class, 'index'])->name('index');
        Route::get('/review/{id}', [SemakanKcpl04AController::class, 'review'])->name('review');
        Route::post('/save/{id}', [SemakanKcpl04AController::class, 'save'])->name('save');
        Route::post('/submit/{id}', [SemakanKcpl04AController::class, 'submit'])->name('submit');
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

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-04-B
|--------------------------------------------------------------------------
 */

use App\Http\Controllers\PP_PPV_04_B\B as B;

Route::group(['prefix' => 'PP-PPV-04-B', 'as' => 'PP-PPV-04-B.'], function () {

    // Page 1: Pemohon Permohonan
    Route::group(['prefix' => 'Permohonan', 'as' => 'Permohonan.'], function () {
        Route::get('/', [B\PermohonanController::class, 'index'])->name('index');
        Route::get('/create', [B\PermohonanController::class, 'create'])->name('create');
        //simpan page permohonan
        Route::post('/create', [B\PermohonanController::class, 'storecreate'])->name('storecreate');
        Route::get('/status/{statusCode?}', [B\PermohonanController::class, 'displayData'])->name('status');

        Route::get('/create-applyDate', [B\PermohonanController::class, 'applyDate'])->name('applyDate');
        //simpan page createapplyDate
        Route::post('/create-applyDate', [B\PermohonanController::class, 'storecreateapplydate'])->name('storecreateapplydate');

        //route page tukar tarikh hob 2
        Route::get('/create-registerInspectionhob', [B\PermohonanController::class, 'registerInspectionhob'])->name('registerInspectionhob');
        Route::post('/create-registerInspectionhob', [B\PermohonanController::class, 'storeRegisterInspectionhob'])->name('storeRegisterInspectionhob');

        Route::get('/create-agreeVesselNumber', [B\PermohonanController::class, 'agreeVesselNumber'])->name('agreeVesselNumber');
        Route::post('/create-agreeVesselNumber', [B\PermohonanController::class, 'storeAgreeVesselNumber'])->name('storeAgreeVesselNumber');

        Route::get('/create-registerInspection', [B\PermohonanController::class, 'registerInspection'])->name('registerInspection');

        //route page tukar taikh lpi
        Route::get('/create-registerInspectionLpi', [B\PermohonanController::class, 'registerInspectionLPI'])->name('registerInspectionLpi');
        Route::post('/create-registerInspectionLpi', [B\PermohonanController::class, 'storeInspectionLPI'])->name('storeInspectionLpi');
        Route::get('/create-uploadNewGA', [B\PermohonanController::class, 'uploadNewGA'])->name('uploadNewGA');
        Route::post('/create-uploadNewGA', [B\PermohonanController::class, 'storeuploadga'])->name('storeuploadga');
    });

    // Page 2: FAD Semakan Dokumen
    Route::group(['prefix' => 'SemakanDokumen', 'as' => 'SemakanDokumen.'], function () {
        Route::get('/document/{encoded}', [B\SemakanDokumenController::class, 'streamDocument'])
            ->name('document')
            ->middleware('signed');

        Route::get('/', [B\SemakanDokumenController::class, 'index'])->name('index');
        Route::get('/create', [B\SemakanDokumenController::class, 'create'])->name('create');
        // Save FADâ€™s semakan dokumen
        Route::post('/store', [B\SemakanDokumenController::class, 'store'])->name('store');
    });

    // Page 3: KDP Semakan Dokumen
    Route::group(['prefix' => 'SokonganUlasan', 'as' => 'SokonganUlasan.'], function () {
        Route::get('/', [B\SokonganUlasanController::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasanController::class, 'create'])->name('create');
        // New: store KDP semakan dokumen
        Route::post('/store', [B\SokonganUlasanController::class, 'store'])->name('store');
    });

    // Page 4: FAD Input Pemeriksaan
    Route::group(['prefix' => 'PindaTarikh', 'as' => 'PindaTarikh.'], function () {
        Route::get('/', [B\PindaLpiController::class, 'index'])->name('index');
        Route::get('/create', [B\PindaLpiController::class, 'create'])->name('create');
        Route::post('/store', [B\PindaLpiController::class, 'store'])->name('store');
    });

    // Page 5: KDP Panggil Pegawai 

    Route::group(['prefix' => 'SuratPemeriksaan', 'as' => 'SuratPemeriksaan.'], function () {
        Route::get('/', [B\SuratPemeriksaanController::class, 'index'])->name('index');
        Route::get('/create', [B\SuratPemeriksaanController::class, 'create'])->name('create');
        Route::post('/store', [B\SuratPemeriksaanController::class, 'store'])->name('store');
    });

    // Page 6: PKEJ Laporan Pemeriksaan
    Route::group(['prefix' => 'LaporanPemeriksaan', 'as' => 'LaporanPemeriksaan.'], function () {
        Route::get('/', [B\LaporanPemeriksaanController::class, 'index'])->name('index');
        Route::get('/create', [B\LaporanPemeriksaanController::class, 'create'])->name('create');
        Route::post('/store-vesel', [B\LaporanPemeriksaanController::class, 'store1'])->name('store1');
        Route::post('/store-enjin', [B\LaporanPemeriksaanController::class, 'store2'])->name('store2');
    });

    // Page 7: KCSPT Semakan
    Route::group(['prefix' => 'SokonganUlasan-1', 'as' => 'SokonganUlasan-1.'], function () {
        Route::get('/', [B\SokonganUlasan1Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasan1Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SokonganUlasan1Controller::class, 'store'])->name('store');
    });

    // Page 8: PPN/JPLS Semakan
    Route::group(['prefix' => 'SokonganUlasan-2', 'as' => 'SokonganUlasan-2.'], function () {
        Route::get('/', [B\SokonganUlasan2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasan2Controller::class, 'create'])->name('create');
        Route::match(['get', 'head', 'delete'], '/store', function () {
            return redirect()->route('PP-PPV-04-B.SokonganUlasan-2.create');
        })->name('store.redirect');
        Route::post('/store', [B\SokonganUlasan2Controller::class, 'store'])->name('store');
    });

    // Page 9: KCSPT Input Pemeriksaan HOB
    Route::group(['prefix' => 'CadangHOB', 'as' => 'CadangHOB.'], function () {
        Route::get('/', [B\CadangHOBController::class, 'index'])->name('index');
        Route::get('/create', [B\CadangHOBController::class, 'create'])->name('create');
        Route::post('/store', [B\CadangHOBController::class, 'store'])->name('store');
    });

    // Page 10: KCBIO Sah Tarikh
    Route::group(['prefix' => 'PindaHOB', 'as' => 'PindaHOB.'], function () {
        Route::get('/', [B\PindaHOBController::class, 'index'])->name('index');
        Route::get('/create', [B\PindaHOBController::class, 'create'])->name('create');
        Route::post('/store', [B\PindaHOBController::class, 'store'])->name('store');
    });

    //ikut giliran 11A dahulu baru 11

    // Page 11A: KCSPT Jana Surat HOB 1
    Route::group(['prefix' => 'JanaSuratHOB', 'as' => 'JanaSuratHOB.'], function () {
        Route::get('/', [B\JanaSuratHobController::class, 'index'])->name('index');
        Route::get('/create', [B\JanaSuratHobController::class, 'create'])->name('create');
        Route::post('/store', [B\JanaSuratHobController::class, 'store'])->name('store');
    });

    // Page 11: KCBIO HOB 1
    Route::group(['prefix' => 'LaporanHOB', 'as' => 'LaporanHOB.'], function () {
        Route::get('/', [B\LaporanHOBController::class, 'index'])->name('index');
        Route::get('/create', [B\LaporanHOBController::class, 'create'])->name('create');
        Route::post('/struktur-binaan', [B\LaporanHOBController::class, 'storeStrukturBinaan'])->name('store1');
        Route::post('/peralatan', [B\LaporanHOBController::class, 'storePeralatan'])->name('store2');
        Route::post('/perakuan', [B\LaporanHOBController::class, 'storePerakuan'])->name('store3');
    });

    // Page 12: KCSPT Semakan 2
    Route::group(['prefix' => 'SemakanUlasan', 'as' => 'SemakanUlasan.'], function () {
        Route::get('/', [B\SemakanUlasanController::class, 'index'])->name('index');
        Route::get('/create', [B\SemakanUlasanController::class, 'create'])->name('create');
        Route::post('/store', [B\SemakanUlasanController::class, 'store'])->name('store');
    });

    // Page 13: PKEJ Sah Tarikh HOB
    Route::group(['prefix' => 'PindaHOB-2', 'as' => 'PindaHOB-2.'], function () {
        Route::get('/', [B\PindaHOB2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\PindaHOB2Controller::class, 'create'])->name('create');
        Route::post('/store', [B\PindaHOB2Controller::class, 'store'])->name('store');
    });

    // Page 13A: KCSPT Jana Surat HOB 2
    Route::group(['prefix' => 'JanaSuratHOB-2', 'as' => 'JanaSuratHOB-2.'], function () {
        Route::get('/', [B\JanaSuratHob2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\JanaSuratHob2Controller::class, 'create'])->name('create');
        Route::post('/store', [B\JanaSuratHob2Controller::class, 'store'])->name('store');
    });

    // Page 14: PKEJ Laporan Vessel
    Route::group(['prefix' => 'LaporanGA-2', 'as' => 'LaporanGA-2.'], function () {
        Route::get('/', [B\LaporanGA2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\LaporanGA2Controller::class, 'create'])->name('create');
        Route::post('/store', [B\LaporanGA2Controller::class, 'store'])->name('store');
        Route::post('/store-1', [B\LaporanGA2Controller::class, 'store1'])->name('store1');
        Route::post('/store-2', [B\LaporanGA2Controller::class, 'store2'])->name('store2');
    });

    // Page 15: PKEJ Pengesahan GA
    Route::group(['prefix' => 'PengesahanGA', 'as' => 'PengesahanGA.'], function () {
        Route::get('/', [B\PengesahanGAController::class, 'index'])->name('index');
        Route::get('/create', [B\PengesahanGAController::class, 'create'])->name('create');
        Route::post('/store', [B\PengesahanGAController::class, 'store'])->name('store');
    });

    // Page 16: PKEJ Semakan
    Route::group(['prefix' => 'SemakanUlasan-3', 'as' => 'SemakanUlasan-3.'], function () {
        Route::get('/', [B\SemakanUlasan3Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SemakanUlasan3Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SemakanUlasan3Controller::class, 'store'])->name('store');
    });

    // Page 17: KCBIO HOB 2
    Route::group(['prefix' => 'LaporanHOB-2', 'as' => 'LaporanHOB-2.'], function () {
        // Route::get('/', action: [B\LaporanHOB2Controller::class, 'index'])->name('index');
        Route::get('/', [B\LaporanHOB2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\LaporanHOB2Controller::class, 'create'])->name('create');
        Route::post('/struktur-binaan', [B\LaporanHOB2Controller::class, 'storeStrukturBinaan'])->name('store1');
        Route::post('/peralatan', [B\LaporanHOB2Controller::class, 'storePeralatan'])->name('store2');
        Route::post('/perakuan', [B\LaporanHOB2Controller::class, 'storePerakuan'])->name('store3');
    });

    // Page 18: PPN/JPLS Semakan
    Route::group(['prefix' => 'SokonganUlasan-3', 'as' => 'SokonganUlasan-3.'], function () {
        Route::get('/', [B\SokonganUlasan3Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasan3Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SokonganUlasan3Controller::class, 'store'])->name('store');
    });

    // Page 19: PPL Semakan
    Route::group(['prefix' => 'SokonganUlasan-4', 'as' => 'SokonganUlasan-4.'], function () {
        Route::get('/', [B\SokonganUlasan4Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasan4Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SokonganUlasan4Controller::class, 'store'])->name('store');
    });

    // Page 20: KCPL Sokongan
    Route::group(['prefix' => 'SokonganUlasan-5', 'as' => 'SokonganUlasan-5.'], function () {
        Route::get('/', [B\SokonganUlasan5Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SokonganUlasan5Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SokonganUlasan5Controller::class, 'store'])->name('store');
    });

    // Page 21: PKSPT Keputusan
    Route::group(['prefix' => 'Keputusan', 'as' => 'Keputusan.'], function () {
        Route::get('/', [B\KeputusanController::class, 'index'])->name('index');
        Route::get('/create', [B\KeputusanController::class, 'create'])->name('create');
        Route::post('/store', [B\KeputusanController::class, 'store'])->name('store');
    });

    // Page 21A: FA Sah Tarikh LPI (2)
    // Route::group(['prefix' => 'SahTarikhLPI-2', 'as' => 'SahTarikhLPI-2.'], function () {
    //     Route::get('/', [B\SahTarikhLpi2Controller::class, 'index'])->name('index');
    //     Route::get('/create', [B\SahTarikhLpi2Controller::class, 'create'])->name('create');
    //     Route::post('/store', [B\SahTarikhLpi2Controller::class, 'store'])->name('store');
    // });

    // Page 22: KDP Sah Laporan
    Route::group(['prefix' => 'PindaLpi-2', 'as' => 'PindaLpi-2.'], function () {
        Route::get('/', [B\PindaLpi2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\PindaLpi2Controller::class, 'create'])->name('create');
        Route::post('/store', [B\PindaLpi2Controller::class, 'store'])->name('store');
    });

    // Page 23: FAD Laporan LPI
    Route::group(['prefix' => 'LaporanPemeriksaan-2', 'as' => 'LaporanPemeriksaan-2.'], function () {
        Route::get('/', [B\LaporanPemeriksaan2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\LaporanPemeriksaan2Controller::class, 'create'])->name('create');
        Route::get('/equipment', [B\LaporanPemeriksaan2Controller::class, 'getEquipment'])->name('lpi-getEquipment');
        Route::post('/store', [B\LaporanPemeriksaan2Controller::class, 'store'])->name('store');
        Route::post('/store-1', [B\LaporanPemeriksaan2Controller::class, 'store1'])->name('store1');
        Route::post('/store-2', [B\LaporanPemeriksaan2Controller::class, 'store2'])->name('store2');
        Route::post('/store-3', [B\LaporanPemeriksaan2Controller::class, 'store3'])->name('store3');
        Route::post('/store-4', [B\LaporanPemeriksaan2Controller::class, 'store4'])->name('store4');
        Route::post('/store-5', [B\LaporanPemeriksaan2Controller::class, 'store5'])->name('store5');
        Route::post('/store-6', [B\LaporanPemeriksaan2Controller::class, 'store6'])->name('store6');
        Route::post('/store-7', [B\LaporanPemeriksaan2Controller::class, 'store7'])->name('store7');
    });

    // Page 24: KDP Semakan
    Route::group(['prefix' => 'SemakanUlasan-2', 'as' => 'SemakanUlasan-2.'], function () {
        Route::get('/', [B\SemakanUlasan2Controller::class, 'index'])->name('index');
        Route::get('/create', [B\SemakanUlasan2Controller::class, 'create'])->name('create');
        Route::post('/store', [B\SemakanUlasan2Controller::class, 'store'])->name('store');
    });

    // Page 25: FAN Nombor Lesen & Geran Lama
    Route::group(['prefix' => 'LesenGeranLama', 'as' => 'LesenGeranLama.'], function () {
        Route::get('/', [B\LesenGeranLamaController::class, 'index'])->name('index');
        Route::get('/create', [B\LesenGeranLamaController::class, 'create'])->name('create');
        Route::post('/store', [B\LesenGeranLamaController::class, 'store'])->name('store');
    });

    // Page 26: FAD Resit Bayaran
    Route::group(['prefix' => 'ResitBayaran', 'as' => 'ResitBayaran.'], function () {
        Route::get('/', [B\ResitBayaranController::class, 'index'])->name('index');
        Route::get('/create', [B\ResitBayaranController::class, 'create'])->name('create');
        Route::post('/store', [B\ResitBayaranController::class, 'store'])->name('store');
    });

    // Page 27: KDP Pengesahan Bayaran
    Route::group(['prefix' => 'PengesahanBayaran', 'as' => 'PengesahanBayaran.'], function () {
        Route::get('/', [B\PengesahanBayaranController::class, 'index'])->name('index');
        Route::get('/create', [B\PengesahanBayaranController::class, 'create'])->name('create');
        Route::post('/store', [B\PengesahanBayaranController::class, 'store'])->name('store');
    });

    // Page 28: KDP Cetak Lesen & Geran
    Route::group(['prefix' => 'CetakLesenGeran', 'as' => 'CetakLesenGeran.'], function () {
        Route::get('/', [B\CetakLesenGeranController::class, 'index'])->name('index');
        Route::get('/create', [B\CetakLesenGeranController::class, 'create'])->name('create');
        Route::post('/store', [B\CetakLesenGeranController::class, 'store'])->name('store');
        Route::post('/verify-pin/{ppv04b}', [B\CetakLesenGeranController::class, 'verifyPin'])->name('verify-pin');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-04-A
|--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'ppv-mppi-tt', 'as' => 'ppv-mppi-tt.'], function () {

    Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\permohonanController@index')->name('index');
        Route::get('/create', 'VeselMppi\TT\pemohon\permohonanController@create')->name('create');
        Route::post('/submit', 'VeselMppi\TT\pemohon\permohonanController@store')->name('submit');
    });

    Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanFADController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanFADController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanFADController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanFADController@submit')->name('submit');
    });

    Route::group(['prefix' => 'form2-review', 'as' => 'form2-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanKDPController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikhKickOffController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikhKickOffController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikhKickOffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratKickoffController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@create')->name('create');
        Route::get('/preview/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@preview')->name('preview');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\laporan50Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\laporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakDanSokongController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
    });

    Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratKeputusanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratKeputusanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratKeputusanController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\mengisiSLPController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\mengisiSLPController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\mengisiSLPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanSlpController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikhPeriksaController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikhPeriksaController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikhPeriksaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\borangLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\borangLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\borangLpiController@save')->name('save');
        Route::post('/deleteFile/{id}', 'VeselMppi\TT\pegawai\borangLpiController@deleteFile')->name('deleteFile');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\borangLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\ssdGeranLamaController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\terimaResitController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\terimaResitController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\terimaResitController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\terimaResitController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanBayaranController@index')->name('index');
        Route::get('/{encrypted_id}', 'VeselMppi\TT\pegawai\semakanBayaranController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanBayaranController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanBayaranController@submit')->name('submit');
    });

    Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\cetakanKadController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@submit')->name('submit');
        Route::post('/verify-pin/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
        Route::get('/print-card/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@printCard')->name('print-card');
    });

    Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselMppi\TT\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselMppi\TT\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselMppi\TT\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselMppi\TT\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselMppi\TT\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-03-A
|--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'ppv-ab', 'as' => 'ppv-ab.'], function () {

    //
    Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\permohonanController@index')->name('index');
        Route::get('/create', 'VeselZonAB\BDN\pemohon\permohonanController@create')->name('create');
        Route::post('/submit', 'VeselZonAB\BDN\pemohon\permohonanController@store')->name('submit');
    });

    Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanFADController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakanFADController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanFADController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanFADController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ga-review', 'as' => 'ga-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanGAController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakanGAController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanGAController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanGAController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\tarikhKickOffController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pemohon\tarikhKickOffController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pemohon\tarikhKickOffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\janasuratKickoffController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\janasuratKickoffController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\janasuratKickoffController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\janasuratKickoffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
        Route::get('/preview/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@preview')->name('preview');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\pengesahanminitMesyuaratController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\pengesahanminitMesyuaratController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\pengesahanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\tarikh50pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pemohon\tarikh50pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pemohon\tarikh50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\janasurat50pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\janasurat50pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\janasurat50pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\janasurat50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\laporan50Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\laporan50Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\laporan50Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\laporan50Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\tarikh100pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pemohon\tarikh100pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pemohon\tarikh100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\janasurat100pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\janasurat100pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\janasurat100pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\janasurat100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\laporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\laporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\laporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\laporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanlaporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakanlaporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanlaporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanlaporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakDanSokongController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakDanSokongController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakDanSokongController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakDanSokongController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
    });

    Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\janasuratKeputusanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\janasuratKeputusanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\janasuratKeputusanController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\mengisiSLPController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pemohon\mengisiSLPController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pemohon\mengisiSLPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanSlpController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakanSlpController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanSlpController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanSlpController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pemohon\tarikhPeriksaController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\BDN\pemohon\tarikhPeriksaController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pemohon\tarikhPeriksaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\janasuratPendaftaranVeselController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\janasuratPendaftaranVeselController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\janasuratPendaftaranVeselController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\borangLpiController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\borangLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\borangLpiController@save')->name('save');
        Route::post('/deleteFile/{id}', 'VeselZonAB\BDN\pegawai\borangLpiController@deleteFile')->name('deleteFile');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\borangLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanLpiController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakanLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanLpiController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\ssdGeranLamaController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\ssdGeranLamaController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\ssdGeranLamaController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\ssdGeranLamaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\terimaResitController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\terimaResitController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\terimaResitController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\terimaResitController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\semakanBayaranController@index')->name('index');
        Route::get('/{encrypted_id}', 'VeselZonAB\BDN\pegawai\semakanBayaranController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanBayaranController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanBayaranController@submit')->name('submit');
    });

    Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\cetakanKadController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\BDN\pegawai\cetakanKadController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\cetakanKadController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\cetakanKadController@submit')->name('submit');
        Route::post('/verify-pin/{id}', 'VeselZonAB\BDN\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
        Route::get('/print-card/{id}', 'VeselZonAB\BDN\pegawai\cetakanKadController@printCard')->name('print-card');
    });

    Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselZonAB\BDN\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselZonAB\BDN\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselZonAB\BDN\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselZonAB\BDN\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselZonAB\BDN\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-05-A
|--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'ppv-mppi', 'as' => 'ppv-mppi.'], function () {

    //
    Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\permohonanController@index')->name('index');
        Route::get('/create', 'VeselMppi\BDN\pemohon\permohonanController@create')->name('create');
        Route::post('/submit', 'VeselMppi\BDN\pemohon\permohonanController@store')->name('submit');
    });

    Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanFADController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanFADController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanFADController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanFADController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ga-review', 'as' => 'ga-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanGAController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanGAController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanGAController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanGAController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\tarikhKickOffController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pemohon\tarikhKickOffController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pemohon\tarikhKickOffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\janasuratKickoffController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\janasuratKickoffController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\janasuratKickoffController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\janasuratKickoffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
        Route::get('/preview/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@preview')->name('preview');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\pengesahanminitMesyuaratController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\pengesahanminitMesyuaratController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\pengesahanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\tarikh50pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pemohon\tarikh50pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pemohon\tarikh50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\janasurat50pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\janasurat50pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\janasurat50pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\janasurat50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\laporan50Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\laporan50Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\laporan50Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\laporan50Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\tarikh100pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pemohon\tarikh100pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pemohon\tarikh100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\janasurat100pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\janasurat100pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\janasurat100pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\janasurat100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\laporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\laporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\laporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\laporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanlaporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanlaporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanlaporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanlaporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakDanSokongController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakDanSokongController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakDanSokongController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakDanSokongController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
    });

    Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\janasuratKeputusanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\janasuratKeputusanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\janasuratKeputusanController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\mengisiSLPController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pemohon\mengisiSLPController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pemohon\mengisiSLPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanSlpController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanSlpController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanSlpController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanSlpController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pemohon\tarikhPeriksaController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\BDN\pemohon\tarikhPeriksaController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pemohon\tarikhPeriksaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\janasuratPendaftaranVeselController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\janasuratPendaftaranVeselController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\janasuratPendaftaranVeselController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\borangLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\borangLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\borangLpiController@save')->name('save');
        Route::post('/deleteFile/{id}', 'VeselMppi\BDN\pegawai\borangLpiController@deleteFile')->name('deleteFile');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\borangLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanLpiController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\ssdGeranLamaController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\ssdGeranLamaController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\ssdGeranLamaController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\ssdGeranLamaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\terimaResitController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\terimaResitController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\terimaResitController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\terimaResitController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\semakanBayaranController@index')->name('index');
        Route::get('/{encrypted_id}', 'VeselMppi\BDN\pegawai\semakanBayaranController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanBayaranController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanBayaranController@submit')->name('submit');
    });

    Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\cetakanKadController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\BDN\pegawai\cetakanKadController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\cetakanKadController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\cetakanKadController@submit')->name('submit');
        Route::post('/verify-pin/{id}', 'VeselMppi\BDN\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
        Route::get('/print-card/{id}', 'VeselMppi\BDN\pegawai\cetakanKadController@printCard')->name('print-card');
    });

    Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
        Route::get('/', 'VeselMppi\BDN\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselMppi\BDN\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselMppi\BDN\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselMppi\BDN\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselMppi\BDN\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselMppi\BDN\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});

// Test routes for meeting functionality
Route::group(['prefix' => 'test', 'as' => 'test.'], function () {

    Route::group(['prefix' => 'test1', 'as' => 'test1.'], function () {
        Route::get('/', 'VeselZonAB\BDN\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselZonAB\BDN\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselZonAB\BDN\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselZonAB\BDN\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselZonAB\BDN\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselZonAB\BDN\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-05-B
|--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'ppv-mppi-tt', 'as' => 'ppv-mppi-tt.'], function () {

    Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\permohonanController@index')->name('index');
        Route::get('/create', 'VeselMppi\TT\pemohon\permohonanController@create')->name('create');
        Route::post('/submit', 'VeselMppi\TT\pemohon\permohonanController@store')->name('submit');
    });

    Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanFADController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanFADController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanFADController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanFADController@submit')->name('submit');
    });

    Route::group(['prefix' => 'form2-review', 'as' => 'form2-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanKDPController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanKDPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikhKickOffController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikhKickOffController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikhKickOffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratKickoffController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratKickoffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@create')->name('create');
        Route::get('/preview/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@preview')->name('preview');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikh50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasurat50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\laporan50Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\laporan50Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikh100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasurat100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\laporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\laporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanlaporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakDanSokongController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
    });

    Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratKeputusanController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratKeputusanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratKeputusanController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\mengisiSLPController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\mengisiSLPController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\mengisiSLPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanSlpController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanSlpController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pemohon\tarikhPeriksaController@index')->name('index');
        Route::get('/create/{id}', 'VeselMppi\TT\pemohon\tarikhPeriksaController@create')->name('create');
        Route::post('/submit/{id}', 'VeselMppi\TT\pemohon\tarikhPeriksaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\borangLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\borangLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\borangLpiController@save')->name('save');
        Route::post('/deleteFile/{id}', 'VeselMppi\TT\pegawai\borangLpiController@deleteFile')->name('deleteFile');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\borangLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanLpiController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\ssdGeranLamaController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\ssdGeranLamaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\terimaResitController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\terimaResitController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\terimaResitController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\terimaResitController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\semakanBayaranController@index')->name('index');
        Route::get('/{encrypted_id}', 'VeselMppi\TT\pegawai\semakanBayaranController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\semakanBayaranController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\semakanBayaranController@submit')->name('submit');
    });

    Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\cetakanKadController@index')->name('index');
        Route::get('/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@create')->name('create');
        Route::post('/save/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@save')->name('save');
        Route::post('/submit/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@submit')->name('submit');
        Route::post('/verify-pin/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
        Route::get('/print-card/{id}', 'VeselMppi\TT\pegawai\cetakanKadController@printCard')->name('print-card');
    });

    Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
        Route::get('/', 'VeselMppi\TT\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselMppi\TT\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselMppi\TT\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselMppi\TT\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselMppi\TT\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselMppi\TT\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PPV-03-B
|--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'ppv-ab-tt', 'as' => 'ppv-ab-tt.'], function () {

    //
    Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\permohonanController@index')->name('index');
        Route::get('/create', 'VeselZonAB\TT\pemohon\permohonanController@create')->name('create');
        Route::post('/submit', 'VeselZonAB\TT\pemohon\permohonanController@store')->name('submit');
    });

    Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanFADController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakanFADController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanFADController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanFADController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ga-review', 'as' => 'ga-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanGAController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakanGAController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanGAController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanGAController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\tarikhKickOffController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pemohon\tarikhKickOffController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pemohon\tarikhKickOffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\janasuratKickoffController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\janasuratKickoffController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\janasuratKickoffController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\janasuratKickoffController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanminitMesyuaratController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pegawai\semakanminitMesyuaratController@create')->name('create');
        Route::get('/preview/{id}', 'VeselZonAB\TT\pegawai\semakanminitMesyuaratController@preview')->name('preview');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\pengesahanminitMesyuaratController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\pengesahanminitMesyuaratController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\pengesahanminitMesyuaratController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\tarikh50pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pemohon\tarikh50pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pemohon\tarikh50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\janasurat50pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\janasurat50pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\janasurat50pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\janasurat50pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\laporan50Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\laporan50Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\laporan50Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\laporan50Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\tarikh100pembinaanController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pemohon\tarikh100pembinaanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pemohon\tarikh100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\janasurat100pembinaanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\janasurat100pembinaanController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\janasurat100pembinaanController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\janasurat100pembinaanController@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\laporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\laporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\laporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\laporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanlaporan100Controller@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakanlaporan100Controller@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanlaporan100Controller@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanlaporan100Controller@submit')->name('submit');
    });

    Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakDanSokongController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakDanSokongController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakDanSokongController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakDanSokongController@submit')->name('submit');
    });

    Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
        Route::get('/template/{id}', 'VeselZonAB\TT\pegawai\semakDanSokongController@getKickoffMinuteMeetingTemplate')->name('template');
    });

    Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\janasuratKeputusanController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\janasuratKeputusanController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\janasuratKeputusanController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\mengisiSLPController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pemohon\mengisiSLPController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pemohon\mengisiSLPController@submit')->name('submit');
    });

    Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanSlpController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakanSlpController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanSlpController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanSlpController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pemohon\tarikhPeriksaController@index')->name('index');
        Route::get('/create/{id}', 'VeselZonAB\TT\pemohon\tarikhPeriksaController@create')->name('create');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pemohon\tarikhPeriksaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\janasuratPendaftaranVeselController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\janasuratPendaftaranVeselController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\janasuratPendaftaranVeselController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\borangLpiController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\borangLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\borangLpiController@save')->name('save');
        Route::post('/deleteFile/{id}', 'VeselZonAB\TT\pegawai\borangLpiController@deleteFile')->name('deleteFile');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\borangLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanLpiController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\semakanLpiController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanLpiController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanLpiController@submit')->name('submit');
    });

    Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\ssdGeranLamaController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\ssdGeranLamaController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\ssdGeranLamaController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\ssdGeranLamaController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\terimaResitController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\terimaResitController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\terimaResitController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\terimaResitController@submit')->name('submit');
    });

    Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\semakanBayaranController@index')->name('index');
        Route::get('/{encrypted_id}', 'VeselZonAB\TT\pegawai\semakanBayaranController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\semakanBayaranController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\semakanBayaranController@submit')->name('submit');
    });

    Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\cetakanKadController@index')->name('index');
        Route::get('/{id}', 'VeselZonAB\TT\pegawai\cetakanKadController@create')->name('create');
        Route::post('/save/{id}', 'VeselZonAB\TT\pegawai\cetakanKadController@save')->name('save');
        Route::post('/submit/{id}', 'VeselZonAB\TT\pegawai\cetakanKadController@submit')->name('submit');
        Route::post('/verify-pin/{id}', 'VeselZonAB\TT\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
        Route::get('/print-card/{id}', 'VeselZonAB\TT\pegawai\cetakanKadController@printCard')->name('print-card');
    });

    Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
        Route::get('/', 'VeselZonAB\TT\pegawai\meetingController@index')->name('index');
        Route::get('/index2', 'VeselZonAB\TT\pegawai\meetingController@index2')->name('index2');
        Route::post('/meetings', 'VeselZonAB\TT\pegawai\meetingController@store')->name('meetings.store');
        Route::post('/meetingsContent', 'VeselZonAB\TT\pegawai\meetingController@store2')->name('meetingsContent.store');
        Route::get('/preview/{meeting_id}', 'VeselZonAB\TT\pegawai\meetingController@preview')->name('preview');
        Route::get('/documents/{application_id}', 'VeselZonAB\TT\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
    });
});
