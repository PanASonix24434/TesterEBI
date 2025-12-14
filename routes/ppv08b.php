<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PP_PPV_08_B\B as B;

// Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan=========================================================================================================================================================
//PP-PPV-08-B
// special-vessel-application-used


Route::group(['prefix' => 'special-vessel-application-used', 'as' => 'special-vessel-application-used.'], function () {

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
            return redirect()->route('special-vessel-application-used.SokonganUlasan-2.create');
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
