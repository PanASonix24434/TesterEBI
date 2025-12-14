<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeralatanTambahan\ApplicationController;
use App\Http\Controllers\PeralatanTambahan\ReviewController;

// PP-PT-01 - Permohonan Peralatan Tambahan
Route::group(['prefix' => 'peralatan-tambahan', 'as' => 'peralatan-tambahan.'], function () {
    
    // User Application Routes
    Route::get('/', [ApplicationController::class, 'index'])->name('index');
    Route::get('/create', [ApplicationController::class, 'create'])->name('create');
    Route::post('/create-draft', [ApplicationController::class, 'createDraft'])->name('create-draft');
    Route::post('/store', [ApplicationController::class, 'store'])->name('store');
    Route::get('/{id}/show', [ApplicationController::class, 'showResult'])->name('show');
    Route::get('/{id}/edit', [ApplicationController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [ApplicationController::class, 'update'])->name('update');
    Route::get('/result', [ApplicationController::class, 'result'])->name('result');
    Route::get('/view-decision', [ApplicationController::class, 'viewDecision'])->name('view-decision');
    Route::get('/download-decision', [ApplicationController::class, 'downloadDecision'])->name('download-decision');

    // Rayuan Routes
    Route::get('/rayuan', [ApplicationController::class, 'rayuan'])->name('rayuan');
    Route::post('/rayuan/submit', [ApplicationController::class, 'submitRayuan'])->name('rayuan.submit');
    Route::get('/rayuan/{rayuan}/edit', [ApplicationController::class, 'editRayuan'])->name('rayuan.edit');
    Route::post('/rayuan/{rayuan}/update', [ApplicationController::class, 'updateRayuan'])->name('rayuan.update');

    // Review Routes for FAD and KDP
    Route::group(['prefix' => 'semakan', 'as' => 'semakan.'], function () {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::get('/{id}/show', [ReviewController::class, 'show'])->name('show');
        Route::post('/{id}/submit-action', [ReviewController::class, 'submitAction'])->name('submit-action');
        
        // Rayuan Review Routes
        Route::get('/rayuan/{id}/show', [ReviewController::class, 'showRayuan'])->name('show-rayuan');
        Route::post('/rayuan/{id}/submit-action', [ReviewController::class, 'submitRayuanAction'])->name('submit-rayuan-action');
    });
    
    // Payment Processing Routes for FAD
    Route::group(['prefix' => 'bayaran', 'as' => 'bayaran.'], function () {
        Route::get('/', [ReviewController::class, 'paymentIndex'])->name('index');
        Route::get('/{id}/show', [ReviewController::class, 'showPayment'])->name('show');
        Route::post('/{id}/submit-payment', [ReviewController::class, 'submitPayment'])->name('submit-payment');

        // Debug route (remove in production)
        Route::get('/debug', function() {
            $user = auth()->user();
            $userRole = App\Config\PeralatanTambahanRoles::getUserRoleCode($user);

            echo "<h3>Debug Payment Query</h3>";
            echo "<p>User ID: " . ($user ? $user->id : 'NOT LOGGED IN') . "</p>";
            echo "<p>User Role: " . ($userRole ?: 'NULL') . "</p>";

            // Test FAD Query
            echo "<h4>FAD Query (Newly approved ready for payment):</h4>";
            $fadQuery = DB::table('pp_pt_01_applications as a')
                ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
                ->leftJoin('profile_user_vessel as piv', function ($j) {
                    $j->on('piv.vessel_id', '=', 'v.id')
                      ->where('piv.status', '=', 'approved');
                })
                ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
                ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
                ->where('a.status', '=', 'APPROVED')
                ->whereNull('a.deleted_at')
                ->where(function($q) {
                    $q->where(function($subQ) {
                        $subQ->where('a.workflow_status', '=', 'APPROVED')
                             ->whereNotNull('a.pin_number');
                      })
                      ->orWhere(function($subQ) {
                          $subQ->where('a.workflow_status', '=', 'PAYMENT_PROCESSING')
                               ->where('a.payment_status', '=', 'DRAFT');
                      });
                });

            $fadApps = $fadQuery->select([
                'a.id',
                'a.reference_no',
                'a.pin_number',
                'v.no_pendaftaran as vessel_no',
                'u.name as pemohon',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
                DB::raw("DATE_FORMAT(a.approved_at, '%d/%m/%Y') as tarikh_lulus"),
                'a.payment_status',
                'a.payment_processed_at'
            ])->get();

            echo "<p>FAD Query Results Count: " . count($fadApps) . "</p>";
            echo "<pre>" . json_encode($fadApps, JSON_PRETTY_PRINT) . "</pre>";

            // Test KDP Query
            echo "<h4>KDP Query (Submitted payments for verification):</h4>";
            $kdpQuery = DB::table('pp_pt_01_applications as a')
                ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
                ->leftJoin('profile_user_vessel as piv', function ($j) {
                    $j->on('piv.vessel_id', '=', 'v.id')
                      ->where('piv.status', '=', 'approved');
                })
                ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
                ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
                ->where('a.status', '=', 'APPROVED')
                ->whereNull('a.deleted_at')
                ->where('a.workflow_status', '=', 'PAYMENT_PROCESSING')
                ->where('a.payment_status', '=', 'SUBMITTED');

            $kdpApps = $kdpQuery->select([
                'a.id',
                'a.reference_no',
                'a.pin_number',
                'v.no_pendaftaran as vessel_no',
                'u.name as pemohon',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
                DB::raw("DATE_FORMAT(a.approved_at, '%d/%m/%Y') as tarikh_lulus"),
                'a.payment_status',
                'a.payment_processed_at'
            ])->get();

            echo "<p>KDP Query Results Count: " . count($kdpApps) . "</p>";
            echo "<pre>" . json_encode($kdpApps, JSON_PRETTY_PRINT) . "</pre>";

            echo "<h4>Current User Role Application:</h4>";
            if ($userRole === 'FAD') {
                echo "<p>As FAD, you would see the first query results</p>";
            } elseif ($userRole === 'KDP') {
                echo "<p>As KDP, you would see the second query results</p>";
                echo "<p><strong>Issue:</strong> KDP sees no results because no payments have been submitted yet</p>";
            }
        })->name('debug');
    });

    // License & Certificate Printing Routes for KDP
    Route::group(['prefix' => 'cetak-lesen', 'as' => 'cetak-lesen.'], function () {
        Route::get('/', [ReviewController::class, 'cetakLesenIndex'])->name('index');
        Route::get('/{id}/show', [ReviewController::class, 'showCetakLesen'])->name('show');
        Route::post('/{id}/verify-pin', [ReviewController::class, 'verifyPin'])->name('verify-pin');
        Route::get('/{id}/generate-pdf', [ReviewController::class, 'generateLicensePDF'])->name('generate-pdf');
        Route::post('/{id}/print', [ReviewController::class, 'printLesen'])->name('print');
        Route::post('/{id}/confirm-print', [ReviewController::class, 'confirmPrint'])->name('confirm-print');
        Route::post('/{id}/hantar', [ReviewController::class, 'hantarCetakLesen'])->name('hantar');
    });
    Route::get('/vessel/{id}', [ReviewController::class, 'showVessel'])->name('vessel.show');
});

// Aliases for compatibility
Route::group(['prefix' => 'pp-pt-01', 'as' => 'pp-pt-01.'], function () {
    Route::get('/', [ApplicationController::class, 'index'])->name('index');
    Route::get('/create', [ApplicationController::class, 'create'])->name('create');
    Route::post('/store', [ApplicationController::class, 'store'])->name('store');
    Route::get('/{id}/show', [ApplicationController::class, 'showResult'])->name('show');
    
    Route::group(['prefix' => 'review', 'as' => 'review.'], function () {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::get('/{id}', [ReviewController::class, 'show'])->name('show');
        Route::post('/{id}/decision', [ReviewController::class, 'decision'])->name('decision');
    });
});
