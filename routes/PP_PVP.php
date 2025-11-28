<?php

use Illuminate\Support\Facades\Route;
 
use App\Http\Controllers\PP_PVP\PP_PVP_01;
use App\Http\Controllers\PP_PVP\PP_PVP_02;
use App\Http\Controllers\PP_PVP\PP_PVP_03;

/*
|--------------------------------------------------------------------------
| Web Routes PP-PVP-01
|--------------------------------------------------------------------------
 */

Route::prefix('PP-PVP-01')->as('PP-PVP-01.')->group(function () {

    Route::prefix('pemohon')->as('pemohon.')->group(function () {
        Route::get('/', [PP_PVP_01\PemohonController::class, 'index'])->name('index');
        Route::get('/create', [PP_PVP_01\PemohonController::class, 'create'])->name('create');
        Route::get('/appeal', [PP_PVP_01\PemohonController::class, 'appeal'])->name('appeal');
        Route::post('/store/application', [PP_PVP_01\PemohonController::class, 'store'])->name('store.application');
    });

    Route::prefix('fad')->as('fad.')->group(function () {
        Route::get('/', [PP_PVP_01\FADController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\FADController::class, 'show'])->name('show');
        Route::post('/simpan_semakan', [PP_PVP_01\FADController::class, 'store'])->name('store');
        Route::get('/show_inspection', [PP_PVP_01\FADController::class, 'inspection'])->name('inspection');
        Route::post('/store_inspection_vessel', [PP_PVP_01\FADController::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/store_inspection_engine', [PP_PVP_01\FADController::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/store_inspection_equipment', [PP_PVP_01\FADController::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/store_inspection_navigation', [PP_PVP_01\FADController::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/store_inspection_safety', [PP_PVP_01\FADController::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/store_inspection_fishing_gear', [PP_PVP_01\FADController::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/store_inspection_fishing_detail', [PP_PVP_01\FADController::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/store_inspection_submit_inspection', [PP_PVP_01\FADController::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    });

    Route::prefix('kdp')->as('kdp.')->group(function () {
        Route::get('/', [PP_PVP_01\KDPController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\KDPController::class, 'show'])->name('show');
        Route::post('/', [PP_PVP_01\KDPController::class, 'store'])->name('store');

    });

    Route::prefix('ppw')->as('ppw.')->group(function () {
        Route::get('/', [PP_PVP_01\PPWController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\PPWController::class, 'show'])->name('show');
        Route::post('/', [PP_PVP_01\PPWController::class, 'store'])->name('store');
    });

    Route::prefix('fan')->as('fan.')->group(function () {
        Route::get('/', [PP_PVP_01\FANController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\FANController::class, 'show'])->name('show');
        Route::post('/simpan_semakan', [PP_PVP_01\FANController::class, 'store'])->name('store');
    });

    Route::prefix('kcsptn')->as('kcsptn.')->group(function () {
        Route::get('/', [PP_PVP_01\KCSPTNController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\KCSPTNController::class, 'show'])->name('show');
        Route::post('/simpan_semakan', [PP_PVP_01\KCSPTNController::class, 'store'])->name('store');

    });

    Route::prefix('ppnjpls')->as('ppnjpls.')->group(function () {
        Route::get('/', [PP_PVP_01\PPNJPLSController::class, 'index'])->name('index');
        Route::get('/semakan', [PP_PVP_01\PPNJPLSController::class, 'show'])->name('show');
        Route::post('/simpan_semakan', [PP_PVP_01\PPNJPLSController::class, 'store'])->name('store');
    });
});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PVP-02
|--------------------------------------------------------------------------
*/

Route::prefix('PP-PVP-02')->as('PP-PVP-02.')->group(function () {

    

    Route::prefix('PEMOHON')->as('PEMOHON.')->group(function () {
        Route::get('/', [PP_PVP_02\PEMOHONController::class, 'index'])->name('INDEX');
        Route::get('/show/vessels', [PP_PVP_02\PEMOHONController::class, 'show'])->name('SHOW');
        Route::get('/appeal', [PP_PVP_02\PEMOHONController::class, 'appeal'])->name('APPEAL');


        Route::post('/store/application', [PP_PVP_02\PEMOHONController::class, 'store'])->name('STORE');
 
        Route::get('/form', [PP_PVP_02\PEMOHONController::class, 'form'])->name('FORM');
        Route::get('/ship/surveyor/report', [PP_PVP_02\PemohonController::class, 'shipSuveyorReport'])->name('SHIP_SURVEYOR_REPORT');
        Route::get('/application/declarations', [PP_PVP_02\PemohonController::class, 'declaration'])->name('DECLARATION');

    });

    Route::prefix('FAD')->as('FAD.')->group(function () {
        Route::get('/', [PP_PVP_02\FADController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\FADController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\FADController::class, 'store'])->name('STORE');
        Route::get('/show_inspection', [PP_PVP_02\FADController::class, 'inspection'])->name('inspection');
        Route::post('/store_inspection_vessel', [PP_PVP_02\FADController::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/store_inspection_engine', [PP_PVP_02\FADController::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/store_inspection_equipment', [PP_PVP_02\FADController::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/store_inspection_navigation', [PP_PVP_02\FADController::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/store_inspection_safety', [PP_PVP_02\FADController::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/store_inspection_fishing_gear', [PP_PVP_02\FADController::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/store_inspection_fishing_detail', [PP_PVP_02\FADController::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/store_inspection_submit_inspection', [PP_PVP_02\FADController::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    });

    Route::prefix('KDP')->as('KDP.')->group(function () {
        Route::get('/', [PP_PVP_02\KDPController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\KDPController::class, 'show'])->name('SHOW');
        Route::post('/', [PP_PVP_02\KDPController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPW')->as('PPW.')->group(function () {
        Route::get('/', [PP_PVP_02\PPWController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PPWController::class, 'show'])->name('SHOW');
        Route::post('/', [PP_PVP_02\PPWController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAN')->as('FAN.')->group(function () {
        Route::get('/', [PP_PVP_02\FANController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\FANController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\FANController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPNJPLS')->as('PPNJPLS.')->group(function () {
        Route::get('/', [PP_PVP_02\PPNJPLSController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PPNJPLSController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PPNJPLSController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCSPTN')->as('KCSPTN.')->group(function () {
        Route::get('/', [PP_PVP_02\KCSPTNController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\KCSPTNController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\KCSPTNController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPN')->as('PPN.')->group(function () {
        Route::get('/', [PP_PVP_02\PPNController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PPNController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PPNController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPT')->as('PPT.')->group(function () {
        Route::get('/', [PP_PVP_02\PPTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PPTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCT')->as('KCT.')->group(function () {
        Route::get('/', [PP_PVP_02\KCTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\KCTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\KCTController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKSPT')->as('PKSPT.')->group(function () {
        Route::get('/', [PP_PVP_02\PKSPTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PKSPTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PKSPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('KPP')->as('KPP.')->group(function () {
        Route::get('/', [PP_PVP_02\KPPController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\KPPController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\KPPController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKEJ')->as('PKEJ.')->group(function () {
        Route::get('/', [PP_PVP_02\PKEJController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PKEJController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PKEJController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPL')->as('PPL.')->group(function () {
        Route::get('/', [PP_PVP_02\PPLController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\PPLController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\PPLController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCL')->as('KCL.')->group(function () {
        Route::get('/', [PP_PVP_02\KCLController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\KCLController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\KCLController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAT')->as('FAT.')->group(function () {
        Route::get('/', [PP_PVP_02\FATController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_02\FATController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_02\FATController::class, 'store'])->name('STORE');
    });

});

/*
|--------------------------------------------------------------------------
| Web Routes PP-PVP-03
|--------------------------------------------------------------------------
*/


Route::prefix('PP-PVP-03')->as('PP-PVP-03.')->group(function () {

    Route::prefix('PEMOHON')->as('PEMOHON.')->group(function () {
        Route::get('/', [PP_PVP_03\PEMOHONController::class, 'index'])->name('INDEX');
        Route::get('/show/vessels', [PP_PVP_03\PEMOHONController::class, 'show'])->name('SHOW');
        Route::get('/appeal', [PP_PVP_03\PEMOHONController::class, 'appeal'])->name('APPEAL');
        Route::post('/store/application', [PP_PVP_03\PEMOHONController::class, 'store'])->name('STORE');
        Route::get('/form', [PP_PVP_03\PEMOHONController::class, 'form'])->name('FORM');
        Route::get('/ship/surveyor/report', [PP_PVP_03\PemohonController::class, 'shipSuveyorReport'])->name('SHIP_SURVEYOR_REPORT');
        Route::get('/application/declarations', [PP_PVP_03\PemohonController::class, 'declaration'])->name('DECLARATION');

    });

    Route::prefix('FAD')->as('FAD.')->group(function () {
        Route::get('/', [PP_PVP_03\FADController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\FADController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\FADController::class, 'store'])->name('STORE');
        Route::get('/show_inspection', [PP_PVP_03\FADController::class, 'inspection'])->name('inspection');
        Route::post('/store_inspection_vessel', [PP_PVP_03\FADController::class, 'storeInspection_Vessel'])->name('storeInspection_Vessel');
        Route::post('/store_inspection_engine', [PP_PVP_03\FADController::class, 'storeInspection_Engine'])->name('storeInspection_Engine');
        Route::post('/store_inspection_equipment', [PP_PVP_03\FADController::class, 'storeInspection_Equipment'])->name('storeInspection_Equipment');
        Route::post('/store_inspection_navigation', [PP_PVP_03\FADController::class, 'storeInspection_Navigation'])->name('storeInspection_Navigation');
        Route::post('/store_inspection_safety', [PP_PVP_03\FADController::class, 'storeInspection_Safety'])->name('storeInspection_Safety');
        Route::post('/store_inspection_fishing_gear', [PP_PVP_03\FADController::class, 'storeInspection_FishingGear'])->name('storeInspection_FishingGear');
        Route::post('/store_inspection_fishing_detail', [PP_PVP_03\FADController::class, 'storeInspection_Detail'])->name('storeInspection_Detail');
        Route::post('/store_inspection_submit_inspection', [PP_PVP_03\FADController::class, 'finalizeInspectionLPI'])->name('finalizeInspectionLPI');
    });

    Route::prefix('KDP')->as('KDP.')->group(function () {
        Route::get('/', [PP_PVP_03\KDPController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KDPController::class, 'show'])->name('SHOW');
        Route::post('/', [PP_PVP_03\KDPController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPW')->as('PPW.')->group(function () {
        Route::get('/', [PP_PVP_03\PPWController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPWController::class, 'show'])->name('SHOW');
        Route::post('/', [PP_PVP_03\PPWController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAN')->as('FAN.')->group(function () {
        Route::get('/', [PP_PVP_03\FANController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\FANController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\FANController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPNJPLS')->as('PPNJPLS.')->group(function () {
        Route::get('/', [PP_PVP_03\PPNJPLSController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPNJPLSController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PPNJPLSController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCSPTN')->as('KCSPTN.')->group(function () {
        Route::get('/', [PP_PVP_03\KCSPTNController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KCSPTNController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\KCSPTNController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPN')->as('PPN.')->group(function () {
        Route::get('/', [PP_PVP_03\PPNController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPNController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PPNController::class, 'store'])->name('STORE');
    });

    Route::prefix('JPLS')->as('JPLS.')->group(function () {
        Route::get('/', [PP_PVP_03\JPLSController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\JPLSController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\JPLSController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPT')->as('PPT.')->group(function () {
        Route::get('/', [PP_PVP_03\PPTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCT')->as('KCT.')->group(function () {
        Route::get('/', [PP_PVP_03\KCTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KCTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\KCTController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKSPT')->as('PKSPT.')->group(function () {
        Route::get('/', [PP_PVP_03\PKSPTController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PKSPTController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PKSPTController::class, 'store'])->name('STORE');
    });

    Route::prefix('KPP')->as('KPP.')->group(function () {
        Route::get('/', [PP_PVP_03\KPPController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KPPController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\KPPController::class, 'store'])->name('STORE');
    });

    Route::prefix('PKEJ')->as('PKEJ.')->group(function () {
        Route::get('/', [PP_PVP_03\PKEJController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PKEJController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PKEJController::class, 'store'])->name('STORE');
    });

    Route::prefix('PPL')->as('PPL.')->group(function () {
        Route::get('/', [PP_PVP_03\PPLController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPLController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PPLController::class, 'store'])->name('STORE');
    });

     Route::prefix('PPLD')->as('PPLD.')->group(function () {
        Route::get('/', [PP_PVP_03\PPLDController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\PPLDController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\PPLDController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCL')->as('KCL.')->group(function () {
        Route::get('/', [PP_PVP_03\KCLController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KCLController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\KCLController::class, 'store'])->name('STORE');
    });

    Route::prefix('KCLD')->as('KCLD.')->group(function () {
        Route::get('/', [PP_PVP_03\KCLDController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\KCLDController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\KCLDController::class, 'store'])->name('STORE');
    });

    Route::prefix('FAT')->as('FAT.')->group(function () {
        Route::get('/', [PP_PVP_03\FATController::class, 'index'])->name('INDEX');
        Route::get('/semakan', [PP_PVP_03\FATController::class, 'show'])->name('SHOW');
        Route::post('/simpan_semakan', [PP_PVP_03\FATController::class, 'store'])->name('STORE');
    });

});

 