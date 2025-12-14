<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PP_GE_01\PP_GE_01_A;
use App\Http\Controllers\PP_GE_01\PP_GE_01_B;

Route::group(['prefix' => 'PP-GE-01-A', 'as' => 'PP-GE-01-A.'], function () {

    Route::group(['prefix' => 'Permohonan', 'as' => 'Permohonan.'], function () {

        Route::get('/', [PP_GE_01_A\Permohonan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\Permohonan::class, 'create'])->name('create');
        Route::get('/appeal', [PP_GE_01_A\Permohonan::class, 'appeal'])->name('appeal');
        Route::get('/create-suggestInspecttionDate100', [PP_GE_01_A\Permohonan::class, 'suggestInspecttionDate100'])->name('suggestInspecttionDate100');
        Route::post('/store', [PP_GE_01_A\Permohonan::class, 'store'])->name('store');
        Route::post('/storeAppeal', [PP_GE_01_A\Permohonan::class, 'storeAppeal'])->name('storeAppeal');
    });

    Route::group(['prefix' => 'SemakanDokumen', 'as' => 'SemakanDokumen.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanDokumen::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanDokumen::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\SemakanDokumen::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'PindaTarikhJemputan', 'as' => 'PindaTarikhJemputan.'], function () {

        Route::get('/', [PP_GE_01_A\PindaTarikhJemputan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PindaTarikhJemputan::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\PindaTarikhJemputan::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'PemeriksaanLPI', 'as' => 'PemeriksaanLPI.'], function () {

        Route::get('/', [PP_GE_01_A\PemeriksaanLPI::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PemeriksaanLPI::class, 'create'])->name('create');
        Route::post('/storeInspection_Vessel', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/storeInspection_Engine', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/storeInspection_Equipment', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/storeInspection_Navigation', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/storeInspection_Safety', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/storeInspection_FishingGear', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/storeInspection_Detail', [PP_GE_01_A\PemeriksaanLPI::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/finalizeInspectionLPI', [PP_GE_01_A\PemeriksaanLPI::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
        Route::post('/store', [PP_GE_01_A\PemeriksaanLPI::class, 'store'])->name('store');


    });

    Route::group(['prefix' => 'Keputusan', 'as' => 'Keputusan.'], function () {

        Route::get('/', [PP_GE_01_A\Keputusan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\Keputusan::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\Keputusan::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'SemakanUlasan', 'as' => 'SemakanUlasan.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanUlasan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanUlasan::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\SemakanUlasan::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'SerahLesenGeran', 'as' => 'SerahLesenGeran.'], function () {

        Route::get('/', [PP_GE_01_A\SerahLesenGeran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SerahLesenGeran::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\SerahLesenGeran::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'PindaTarikh100', 'as' => 'PindaTarikh100.'], function () {

        Route::get('/', [PP_GE_01_A\PindaTarikh100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PindaTarikh100::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'PemeriksaanLPI-2', 'as' => 'PemeriksaanLPI-2.'], function () {

        Route::get('/', [PP_GE_01_A\PemeriksaanLPI_2::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PemeriksaanLPI_2::class, 'create'])->name('create');
        Route::post('/storeInspection_Vessel', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/storeInspection_Engine', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/storeInspection_Equipment', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/storeInspection_Navigation', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/storeInspection_Safety', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/storeInspection_FishingGear', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/storeInspection_Detail', [PP_GE_01_A\PemeriksaanLPI_2::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/finalizeInspectionLPI', [PP_GE_01_A\PemeriksaanLPI_2::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');

    });

    Route::group(['prefix' => 'LaporanPemeriksaan100', 'as' => 'LaporanPemeriksaan100.'], function () {

        Route::get('/', [PP_GE_01_A\LaporanPemeriksaan100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\LaporanPemeriksaan100::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanPengesahan100', 'as' => 'SemakanPengesahan100.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanPengesahan100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanPengesahan100::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'PematuhanPelesenan', 'as' => 'PematuhanPelesenan.'], function () {

        Route::get('/', [PP_GE_01_A\PematuhanPelesenan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PematuhanPelesenan::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'ResitPembayaran', 'as' => 'ResitPembayaran.'], function () {

        Route::get('/', [PP_GE_01_A\ResitPembayaran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\ResitPembayaran::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\ResitPembayaran::class, 'store'])->name('store');


    });

    Route::group(['prefix' => 'PengesahanBayaran', 'as' => 'PengesahanBayaran.'], function () {

        Route::get('/', [PP_GE_01_A\PengesahanBayaran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\PengesahanBayaran::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\PengesahanBayaran::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'CetakLesen', 'as' => 'CetakLesen.'], function () {

        Route::get('/', [PP_GE_01_A\CetakLesen::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\CetakLesen::class, 'create'])->name('create');
        Route::post('/verify-pin', [PP_GE_01_A\CetakLesen::class, 'verifyPin'])->name('verifyPin');
        Route::post('/record-print', [PP_GE_01_A\CetakLesen::class, 'recordPrint'])->name('recordPrint');
        Route::post('/store', [PP_GE_01_A\CetakLesen::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'SemakanDokumen-2', 'as' => 'SemakanDokumen-2.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanDokumen_2::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanDokumen_2::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SokonganUlasan', 'as' => 'SokonganUlasan.'], function () {

        Route::get('/', [PP_GE_01_A\SokonganUlasan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SokonganUlasan::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanPPW', 'as' => 'SemakanUlasanPPW.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanUlasanPPW::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanUlasanPPW::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanFAN', 'as' => 'SemakanUlasanFAN.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanUlasanFAN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanUlasanFAN::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanKCSPTN', 'as' => 'SemakanUlasanKCSPTN.'], function () {

        Route::get('/', [PP_GE_01_A\SemakanUlasanKCSPTN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SemakanUlasanKCSPTN::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\SemakanUlasanKCSPTN::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'LaporanLPI-3', 'as' => 'LaporanLPI-3.'], function () {

        Route::get('/', [PP_GE_01_A\LaporanLPI_3::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\LaporanLPI_3::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SokonganUlasanKCSPTN', 'as' => 'SokonganUlasanKCSPTN.'], function () {

        Route::get('/', [PP_GE_01_A\SokonganUlasanKCSPTN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\SokonganUlasanKCSPTN::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\SokonganUlasanKCSPTN::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'KeputusanRayuanPPN', 'as' => 'KeputusanRayuanPPN.'], function () {

        Route::get('/', [PP_GE_01_A\KeputusanRayuanPPN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_A\KeputusanRayuanPPN::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_A\KeputusanRayuanPPN::class, 'store'])->name('store');

    });

});

// Ganti Enjin - Zon A  ===================================================================================================================================================================================================

Route::group(['prefix' => 'PP-GE-01-B', 'as' => 'PP-GE-01-B.'], function () {

    Route::group(['prefix' => 'Permohonan', 'as' => 'Permohonan.'], function () {

        Route::get('/', [PP_GE_01_B\Permohonan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\Permohonan::class, 'create'])->name('create');
        Route::get('/appeal', [PP_GE_01_B\Permohonan::class, 'appeal'])->name('appeal');
        Route::get('/create-suggestInspecttionDate100', [PP_GE_01_B\Permohonan::class, 'suggestInspecttionDate100'])->name('suggestInspecttionDate100');
        Route::post('/store', [PP_GE_01_B\Permohonan::class, 'store'])->name('store');
        Route::post('/storeDate', [PP_GE_01_B\Permohonan::class, 'storeDate'])->name('storeDate');

    });

    Route::group(['prefix' => 'SemakanDokumen', 'as' => 'SemakanDokumen.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanDokumen::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanDokumen::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_B\SemakanDokumen::class, 'store'])->name('store');
    });

    Route::group(['prefix' => 'PindaTarikhJemputan', 'as' => 'PindaTarikhJemputan.'], function () {

        Route::get('/', [PP_GE_01_B\PindaTarikhJemputan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PindaTarikhJemputan::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_B\PindaTarikhJemputan::class, 'store'])->name('store');
    });

    Route::group(['prefix' => 'PemeriksaanLPI', 'as' => 'PemeriksaanLPI.'], function () {

        Route::get('/', [PP_GE_01_B\PemeriksaanLPI::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PemeriksaanLPI::class, 'create'])->name('create');
        Route::get('/getEquipments', [PP_GE_01_B\PemeriksaanLPI::class, 'getEquipments'])->name('lpi-getEquipment');
        Route::post('/storeInspection_Vessel', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/storeInspection_Engine', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/storeInspection_Equipment', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/storeInspection_Navigation', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/storeInspection_Safety', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/storeInspection_FishingGear', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/storeInspection_Detail', [PP_GE_01_B\PemeriksaanLPI::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/finalizeInspectionLPI', [PP_GE_01_B\PemeriksaanLPI::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    });

    Route::group(['prefix' => 'Keputusan', 'as' => 'Keputusan.'], function () {

        Route::get('/', [PP_GE_01_B\Keputusan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\Keputusan::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasan', 'as' => 'SemakanUlasan.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanUlasan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanUlasan::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SerahLesenGeran', 'as' => 'SerahLesenGeran.'], function () {

        Route::get('/', [PP_GE_01_B\SerahLesenGeran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SerahLesenGeran::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'PindaTarikh100', 'as' => 'PindaTarikh100.'], function () {

        Route::get('/', [PP_GE_01_B\PindaTarikh100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PindaTarikh100::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_B\PindaTarikh100::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'PemeriksaanLPI-2', 'as' => 'PemeriksaanLPI-2.'], function () {

        Route::get('/', [PP_GE_01_B\PemeriksaanLPI_2::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PemeriksaanLPI_2::class, 'create'])->name('create');
        Route::post('/storeInspection_Navigation', [PP_GE_01_B\PemeriksaanLPI_2::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/storeInspection_Safety', [PP_GE_01_B\PemeriksaanLPI_2::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/storeInspection_FishingGear', [PP_GE_01_B\PemeriksaanLPI_2::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/storeInspection_Detail', [PP_GE_01_B\PemeriksaanLPI_2::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/finalizeInspectionLPI', [PP_GE_01_B\PemeriksaanLPI_2::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    
    });

    Route::group(['prefix' => 'LaporanPemeriksaan100', 'as' => 'LaporanPemeriksaan100.'], function () {

        Route::get('/', [PP_GE_01_B\LaporanPemeriksaan100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\LaporanPemeriksaan100::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanPengesahan100', 'as' => 'SemakanPengesahan100.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanPengesahan100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanPengesahan100::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'PengesahanPematuhanPelesenan', 'as' => 'PengesahanPematuhanPelesenan.'], function () {

        Route::get('/', [PP_GE_01_B\PematuhanPelesenan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PematuhanPelesenan::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_B\PematuhanPelesenan::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'ResitPembayaran', 'as' => 'ResitPembayaran.'], function () {

        Route::get('/', [PP_GE_01_B\ResitPembayaran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\ResitPembayaran::class, 'create'])->name('create');
        Route::post('/store', [PP_GE_01_B\ResitPembayaran::class, 'store'])->name('store');

    });

    Route::group(['prefix' => 'PindaTarikhJemputan-2', 'as' => 'PindaTarikhJemputan-2.'], function () {
        Route::get('/', [PP_GE_01_B\PindaTarikh100::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PindaTarikh100::class, 'create'])->name('create');
    });

    Route::group(['prefix' => 'PengesahanBayaran', 'as' => 'PengesahanBayaran.'], function () {

        Route::get('/', [PP_GE_01_B\PengesahanBayaran::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\PengesahanBayaran::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'CetakLesen', 'as' => 'CetakLesen.'], function () {

        Route::get('/', [PP_GE_01_B\CetakLesen::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\CetakLesen::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanDokumen-2', 'as' => 'SemakanDokumen-2.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanDokumen_2::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanDokumen_2::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SokonganUlasan', 'as' => 'SokonganUlasan.'], function () {

        Route::get('/', [PP_GE_01_B\SokonganUlasan::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SokonganUlasan::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanPPW', 'as' => 'SemakanUlasanPPW.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanUlasanPPW::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanUlasanPPW::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanFAN', 'as' => 'SemakanUlasanFAN.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanUlasanFAN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanUlasanFAN::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SemakanUlasanKCSPTN', 'as' => 'SemakanUlasanKCSPTN.'], function () {

        Route::get('/', [PP_GE_01_B\SemakanUlasanKCSPTN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SemakanUlasanKCSPTN::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'LaporanLPI-3', 'as' => 'LaporanLPI-3.'], function () {

        Route::get('/', [PP_GE_01_B\LaporanLPI_3::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\LaporanLPI_3::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'SokonganUlasanKCSPTN', 'as' => 'SokonganUlasanKCSPTN.'], function () {

        Route::get('/', [PP_GE_01_B\SokonganUlasanKCSPTN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\SokonganUlasanKCSPTN::class, 'create'])->name('create');

    });

    Route::group(['prefix' => 'KeputusanRayuanPPN', 'as' => 'KeputusanRayuanPPN.'], function () {

        Route::get('/', [PP_GE_01_B\KeputusanRayuanPPN::class, 'index'])->name('index');
        Route::get('/create', [PP_GE_01_B\KeputusanRayuanPPN::class, 'create'])->name('create');

    });

});