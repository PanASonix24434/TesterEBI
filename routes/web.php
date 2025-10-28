<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPublicController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CfgLicenseController;

use App\Http\Controllers\Landing\TicketController as LandingTicketController;
use App\Http\Controllers\SampanApplicationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', function () {
    if (Auth::check()) {
    	return redirect()->route('home');
    }
	else{
		return redirect()->route('welcome');
	}
    //return view('welcome');
	//Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
});

Route::get('/welcome', [AuthenticatedSessionController::class, 'welcome'])
    ->middleware('guest')
    ->name('welcome');

Route::group(['as' => 'landing.',], function () {
	Route::prefix('ticket')->name('ticket.')->group(function () {
		Route::get('/create', [LandingTicketController::class, 'create'])->name('create');
		Route::post('/', [LandingTicketController::class, 'store'])->name('store');
	});
});

Route::prefix('registerpassword')->name('registerpassword.')->group(function () {
	Route::get('/{id}/registerpassword', [UserController::class, 'registerpassword'])->name('registerpassword');
	Route::post('/{id}/updateregisterpassword', [UserController::class, 'updateregisterpassword'])->name('updateregisterpassword');
});

//Download Pengumuman File
Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
	Route::get('/{id}/downloadDoc', 'Systems\AnnouncementController@downloadDoc')->name('downloadDoc');
});


Route::prefix('complaint')->name('complaint.')->group(function () {
	Route::get('/', 'ComplaintController@index')->name('index');
	Route::get('/create', 'ComplaintController@create')->name('create');
	Route::post('/store', 'ComplaintController@store')->name('store');
});

Route::prefix('userpublic')->name('userpublic.')->group(function () {
	Route::post('/store', 'UserPublicController@store')->name('store');
});

//Email
Route::get('/sendMailTest/', 'MailController@sendMailTest')->name('sendMailTest');

require __DIR__.'/auth.php';

Route::post('/getIcno', 'UserController@getIcno')->name('getIcno');

Route::group(['middleware' => ['auth', 'verified'], 'prefix' => config('app.url_prefix')], function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

	//Modul Profil
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');

	Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {

        Route::post('/update', [UserController::class, 'updateProfile'])->name('update');
        Route::post('/update-profile-picture', [UserController::class, 'updateProfilePicture'])->name('picture.update');

		Route::get('/user', 'ProfileController@user')->name('user');
		//Syasya
		Route::get('/{id}/kewanganDarat', 'ProfileController@kewanganDarat')->name('kewanganDarat');
		Route::get('/pangkalanDarat', 'ProfileController@pangkalanDarat')->name('pangkalanDarat');
		Route::get('/veselDarat', 'ProfileController@veselDarat')->name('veselDarat');
		Route::get('/aktivitiDarat', 'ProfileController@aktivitiDarat')->name('aktivitiDarat');

		Route::post('/userUpdate', 'ProfileController@userUpdate')->name('userUpdate');
		Route::get('/profileCompanyCreate', 'ProfileController@profileCompanyCreate')->name('profileCompanyCreate');
		Route::get('/{id}/profileCompanyAlpList', 'ProfileController@profileCompanyAlpList')->name('profileCompanyAlpList');
		Route::get('/{id}/profileCompanyAlpCreate', 'ProfileController@profileCompanyAlpCreate')->name('profileCompanyAlpCreate');
		Route::get('/{id}/profileCompanyAssetList', 'ProfileController@profileCompanyAssetList')->name('profileCompanyAssetList');
		Route::get('/{id}/profileCompanyAssetCreate', 'ProfileController@profileCompanyAssetCreate')->name('profileCompanyAssetCreate');
		Route::get('/{id}/profileCompanyAccountList', 'ProfileController@profileCompanyAccountList')->name('profileCompanyAccountList');
		Route::get('/{id}/profileCompanyAccountCreate', 'ProfileController@profileCompanyAccountCreate')->name('profileCompanyAccountCreate');
		Route::post('/profileCompanyStore', 'ProfileController@profileCompanyStore')->name('profileCompanyStore');
		Route::post('/profileCompanyAlpStore', 'ProfileController@profileCompanyAlpStore')->name('profileCompanyAlpStore');
		Route::post('/profileCompanyAssetStore', 'ProfileController@profileCompanyAssetStore')->name('profileCompanyAssetStore');
		Route::post('/profileCompanyAccountStore', 'ProfileController@profileCompanyAccountStore')->name('profileCompanyAccountStore');
		Route::get('/{id}/profileCompanyAccountDownload', 'ProfileController@profileCompanyAccountDownload')->name('profileCompanyAccountDownload');
		Route::delete('/{id}/profileCompanyAccountDelete', 'ProfileController@profileCompanyAccountDelete')->name('profileCompanyAccountDelete');

		Route::post('/rotate-profile-picture', 'UserController@rotateProfilePicture')->name('picture.rotate');
		Route::delete('/delete-profile-picture', 'UserController@deleteProfilePicture')->name('picture.delete');
		Route::get('/change-password', 'UserController@changePassword')->name('password.change');
		Route::post('/change-password','UserController@postChangePassword')->name('password.change.post');

		//Profile Staff
		Route::get('/stafflist', 'ProfileStaffController@stafflist')->name('stafflist');
		Route::get('/staffcreate', 'ProfileStaffController@staffcreate')->name('staffcreate');
		Route::post('/staffstore', 'ProfileStaffController@staffstore')->name('staffstore');
		Route::get('/{id}/staffview', 'ProfileStaffController@staffview')->name('staffview');
		Route::get('/{id}/staffedit', 'ProfileStaffController@staffedit')->name('staffedit');
		Route::post('/{id}staffupdate', 'ProfileStaffController@staffupdate')->name('staffupdate');
		Route::delete('/{id}', 'ProfileStaffController@staffdelete')->name('staffdelete');

		//Profile_user
		Route::post('/storeprofileuser', 'ProfileController@storeprofileuser')->name('storeprofileuser');
		Route::get('/{id}/viewprofileuser', 'ProfileController@viewprofileuser')->name('viewprofileuser');
		Route::get('/{id}/editprofileuser', 'ProfileController@editprofileuser')->name('editprofileuser');
		Route::post('/{id}/updateprofileuser', 'ProfileController@updateprofileuser')->name('updateprofileuser');

		// AJIM
		// Pengurus Vesel
        Route::prefix('vesselmanager')->name('vesselmanager.')->group(function () {
            Route::put('/{id}/deactivate', 'VesselManager\RegistrationController@deactivate')->name('deactivate');
            Route::put('/{id}/delete-document', 'VesselManager\RegistrationController@destroyDocument')->name('document.destroy');
        });
        Route::resource('/vesselmanager', 'VesselManager\RegistrationController')->except(['destroy']);

        // Pentadbir Harta / Pewaris
        Route::name('inheritance.')->group(function () {
            Route::resource('/inheritance-administrator', 'Inheritance\AdminController', [
                'names' => [
                    'index' => 'admin.index',
                    'create' => 'admin.create',
                    'store' => 'admin.store',
                    'show' => 'admin.show',
                    'edit' => 'admin.edit',
                    'update' => 'admin.update',
                    'destroy' => 'admin.destroy',
                ]
            ]);
        });
		
	});

	//Ajim
	Route::prefix('profile-verification')->name('profile_verification.')->group(function () {
        Route::resource('/vesselmanager', 'VesselManager\VerificationController')->only(['index', 'edit', 'update']);

        Route::name('inheritance.')->group(function () {
            Route::resource('/inheritance-administrator', 'Inheritance\VerificationController', [
                'names' => [
                    'index' => 'admin.index',
                    'create' => 'admin.create',
                    'store' => 'admin.store',
                    'show' => 'admin.show',
                    'edit' => 'admin.edit',
                    'update' => 'admin.update',
                    'destroy' => 'admin.destroy',
                ]
            ])->only(['index', 'edit', 'update']);
        });
    });

	//Hebahan
	Route::group(['prefix' => 'hebahan', 'as' => 'hebahan.'], function () {
		
		//Kemasukan Hebahan
		Route::group(['prefix' => 'hebahanlist', 'as' => 'hebahanlist.'], function () {
			Route::get('/', 'Systems\HebahanController@index')->name('index');
			Route::get('/create', 'Systems\HebahanController@create')->name('create');
			Route::post('/store', 'Systems\HebahanController@store')->name('store');
			Route::get('/{id}/edit', 'Systems\HebahanController@edit')->name('edit');
			Route::post('/{id}update', 'Systems\HebahanController@update')->name('update');
			Route::delete('/{id}', 'Systems\HebahanController@destroy')->name('delete');

		});

		//Kelulusan Hebahan
		Route::group(['prefix' => 'hebahanapprovelist', 'as' => 'hebahanapprovelist.'], function () {
			Route::get('/', 'Systems\HebahanApproveController@index')->name('index');
			Route::get('/create', 'Systems\HebahanApproveController@create')->name('create');
			Route::post('/store', 'Systems\HebahanApproveController@store')->name('store');
			Route::get('/{id}/edit', 'Systems\HebahanApproveController@edit')->name('edit');
			Route::get('/{id}/editApprove', 'Systems\HebahanApproveController@editApprove')->name('editApprove');
			Route::get('/{id}/editReject', 'Systems\HebahanApproveController@editReject')->name('editReject');
			Route::post('/{id}update', 'Systems\HebahanApproveController@update')->name('update');
			Route::post('/{id}updateApprove', 'Systems\HebahanApproveController@updateApprove')->name('updateApprove');
			Route::post('/{id}updateReject', 'Systems\HebahanApproveController@updateReject')->name('updateReject');
			Route::delete('/{id}', 'Systems\HebahanApproveController@destroy')->name('delete');

		});

	});

	//Modul Pentadbir
    Route::group(['prefix' => 'administration', 'as' => 'administration.'], function () {
        
		//Pengumuman
		Route::group(['prefix' => 'announcement', 'as' => 'announcement.'], function () {
			Route::get('/', 'Systems\AnnouncementController@index')->name('index');
			Route::get('/create', 'Systems\AnnouncementController@create')->name('create');
			Route::post('/store', 'Systems\AnnouncementController@store')->name('store');
			Route::get('/{id}/edit', 'Systems\AnnouncementController@edit')->name('edit');
			Route::post('/{id}update', 'Systems\AnnouncementController@update')->name('update');
			Route::delete('/{id}', 'Systems\AnnouncementController@destroy')->name('delete');
			Route::get('/{id}/downloadDoc', 'Systems\AnnouncementController@downloadDoc')->name('downloadDoc');
		});

		//Pekeliling
		Route::group(['prefix' => 'pekeliling', 'as' => 'pekeliling.'], function () {
			Route::get('/', 'Systems\PekelilingController@index')->name('index');
			Route::get('/create', 'Systems\PekelilingController@create')->name('create');
			Route::post('/store', 'Systems\PekelilingController@store')->name('store');
			Route::get('/{id}/edit', 'Systems\PekelilingController@edit')->name('edit');
			Route::post('/{id}update', 'Systems\PekelilingController@update')->name('update');
			Route::delete('/{id}', 'Systems\PekelilingController@destroy')->name('delete');
			Route::get('/{id}/downloadDoc', 'Systems\PekelilingController@downloadDoc')->name('downloadDoc');
		});
		
		Route::resource('/roles', 'Auth\RoleController');
		Route::resource('/users', 'UserController');
		Route::resource('/audit-logs', 'Systems\AuditLogController')->only(['index', 'show']);

        Route::group(['prefix' => 'caches', 'as' => 'caches.'], function () {
			Route::get('/', 'Systems\CacheController@index')->name('index');
			Route::post('/clear-all', 'Systems\CacheController@clearAll')->name('clear.all');
			Route::post('/clear', 'Systems\CacheController@clear')->name('clear');
			Route::post('/clear-config', 'Systems\CacheController@clearConfig')->name('clear.config');
			Route::post('/clear-event', 'Systems\CacheController@clearEvent')->name('clear.event');
			Route::post('/clear-bootstrap', 'Systems\CacheController@clearBootstrap')->name('clear.bootstrap');
			Route::post('/clear-route', 'Systems\CacheController@clearRoute')->name('clear.route');
			Route::post('/clear-view', 'Systems\CacheController@clearView')->name('clear.view');
		});

		Route::group(['prefix' => 'download'], function () {
			Route::get('/users.xlsx','UserController@exportExcel')->name('users.export.excel');
			Route::get('/users.pdf','UserController@exportPdf')->name('users.export.pdf');
		});
    });

	Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
		Route::get('/', 'ApplicationController@index')->name('index');
		Route::get('/form', 'ApplicationController@form')->name('form');
		Route::get('/formlist', 'ApplicationController@formlist')->name('formlist');
		Route::get('/{id}/update', 'ApplicationController@update')->name('update');	

		//Kru
		Route::get('/formkru', 'ApplicationKruController@formkru')->name('formkru');
		Route::get('{id}/formkruedit', 'ApplicationKruController@formkruedit')->name('formkruedit');
		Route::get('{id}/krudoclist/', 'ApplicationKruController@krudoclist')->name('krudoclist');
		Route::get('{id}/krudocadd/', 'ApplicationKruController@krudocadd')->name('krudocadd');
		Route::post('/storekru', 'ApplicationKruController@store')->name('storekru');
		Route::post('{id}/storekrudoc', 'ApplicationKruController@storedoc')->name('storekrudoc');

	});

	//Modul Aduan
	Route::group(['prefix' => 'complaint2', 'as' => 'complaint2.'], function () {
		Route::get('/', 'Complaint2Controller@index')->name('index');
		Route::get('/complaintlist', 'Complaint2Controller@complaintlist')->name('complaintlist');
		Route::get('/{id}/complaintview', 'Complaint2Controller@complaintview')->name('complaintview');
		Route::get('/{id}/editAssign', 'Complaint2Controller@editAssign')->name('editAssign');
		Route::get('/{id}/editSolve', 'Complaint2Controller@editSolve')->name('editSolve');
		Route::post('/{id}/updateAssign', 'Complaint2Controller@updateAssign')->name('updateAssign');
		Route::post('/{id}/updateSolve', 'Complaint2Controller@updateSolve')->name('updateSolve');
		Route::get('/{id}/downloadDoc', 'Complaint2Controller@downloadDoc')->name('downloadDoc');	
	});

	Route::group(['prefix' => 'master-data', 'as' => 'master-data.'], function () {
		
		Route::group(['prefix' => 'states', 'as' => 'states.'], function () {
			Route::get('/', 'MasterData\StateController@index')->name('index');
			Route::get('/add', 'MasterData\StateController@create')->name('create');
			Route::post('/', 'MasterData\StateController@store')->name('store');
			Route::get('/{id}/edit', 'MasterData\StateController@edit')->name('edit');
			Route::put('/{id}', 'MasterData\StateController@update')->name('update');
			Route::delete('/{id}', 'MasterData\StateController@destroy')->name('delete');
		});

		Route::group(['prefix' => 'districts', 'as' => 'districts.'], function () {
			Route::get('/', 'MasterData\DistrictController@index')->name('index');
			Route::get('/add', 'MasterData\DistrictController@create')->name('create');
			Route::post('/', 'MasterData\DistrictController@store')->name('store');
			Route::get('/{id}/edit', 'MasterData\DistrictController@edit')->name('edit');
			Route::put('/{id}', 'MasterData\DistrictController@update')->name('update');
			Route::delete('/{id}', 'MasterData\DistrictController@destroy')->name('delete');
		});

		Route::group(['prefix' => 'aduns', 'as' => 'aduns.'], function () {
			Route::get('/', 'MasterData\ParliamentSeatController@index')->name('index');
			Route::get('/add', 'MasterData\ParliamentSeatController@create')->name('create');
			Route::post('/', 'MasterData\ParliamentSeatController@store')->name('store');
			Route::get('/{id}/edit', 'MasterData\ParliamentSeatController@edit')->name('edit');
			Route::post('/{id}', 'MasterData\ParliamentSeatController@update')->name('update');
			Route::delete('/{id}', 'MasterData\ParliamentSeatController@destroy')->name('delete');
		});

		Route::group(['prefix' => 'parliaments', 'as' => 'parliaments.'], function () {
			Route::get('/', 'MasterData\ParliamentController@index')->name('index');
			Route::get('/create2', 'MasterData\ParliamentController@create2')->name('create2');
			Route::get('/{id}', 'MasterData\ParliamentController@getParliament')->name('getParliament');
			Route::get('/create', 'MasterData\ParliamentController@create')->name('create');
			Route::post('/', 'MasterData\ParliamentController@store')->name('store');
			Route::get('/{id}/edit', 'MasterData\ParliamentController@edit')->name('edit');
			Route::put('/{id}', 'MasterData\ParliamentController@update')->name('update');
			Route::delete('/{id}', 'MasterData\ParliamentController@destroy')->name('delete');
		});

		//Asyraf - Konfigurasi Lesen
		Route::group(['prefix' => 'licenses', 'as' => 'licenses.'], function () {
			Route::get('/', 'CfgLicenseController@index')->name('index');
			Route::get('/add', 'CfgLicenseController@create')->name('create');
			Route::post('/', 'CfgLicenseController@store')->name('store');
			Route::get('/{id}/edit', 'CfgLicenseController@edit')->name('edit');
			Route::post('/{id}/update', 'CfgLicenseController@update')->name('update');
			Route::delete('/{id}', 'CfgLicenseController@destroy')->name('delete');
		});

		//Asyraf - Sungai
		Route::group(['prefix' => 'rivers', 'as' => 'rivers.'], function () {
			Route::get('/', 'MasterData\RiverController@index')->name('index');
			Route::get('/add', 'MasterData\RiverController@create')->name('create');
			Route::post('/', 'MasterData\RiverController@store')->name('store');
			Route::get('/{id}/edit', 'MasterData\RiverController@edit')->name('edit');
			Route::put('/{id}', 'MasterData\RiverController@update')->name('update');
			Route::delete('/{id}', 'MasterData\RiverController@destroy')->name('delete');
		});

		Route::get('/{slug}', 'CodeMasterController@index')->name('index');
		Route::get('/{slug}/add', 'CodeMasterController@create')->name('add');
		Route::post('/{slug}', 'CodeMasterController@store')->name('store');
		Route::get('/{slug}/{id}/edit', 'CodeMasterController@edit')->name('edit');
		Route::put('/{slug}/{id}', 'CodeMasterController@update')->name('update');
		Route::delete('/{slug}/{id}', 'CodeMasterController@destroy')->name('delete');
	});

	Route::get('/district/{state}', function ($state) {
		$district = Helper::getCodeMastersByType('district', $state);
		return response()->json($district);		
	})->name('getDistrict');


	//Permohonan Sampan 
	Route::group(['prefix' => 'sampan-application', 'as' => 'sampan-application.'], function () {
		//Pemohon
		Route::get('/applications_list', [SampanApplicationController::class, 'applicant_applications_list'])->name('index');
		Route::get('/new-application', [SampanApplicationController::class, 'application_form'])->name('pemohon.application_form.view');
			Route::post('/application_form', [SampanApplicationController::class, 'store_application_form'])->name('pemohon.application_form.store');
		Route::get('/letter_of_undertaking', [SampanApplicationController::class, 'letter_of_undertaking'])->name('pemohon.letter_of_undertaking.view');
			Route::post('/letter_of_undertaking', [SampanApplicationController::class, 'store_letter_of_undertaking'])->name('pemohon.letter_of_undertaking.store');
		Route::get('/vessel_no_agreement', [SampanApplicationController::class, 'vessel_no_agreement'])->name('pemohon.vessel_no_agreement.view');
			Route::post('/vessel_no_agreement', [SampanApplicationController::class, 'store_vessel_no_agreement'])->name('pemohon.vessel_no_agreement.store');
		Route::get('/appeal', [SampanApplicationController::class, 'appeal'])->name('pemohon.appeal.view');
			Route::post('/appeal', [SampanApplicationController::class, 'store_appeal'])->name('pemohon.appeal.store');

		//fad
		Route::get('/review_comment_list', [SampanApplicationController::class, 'review_comment_list'])->name('fad.review_comment.index');
		Route::get('/review-comment', [SampanApplicationController::class, 'review_comment'])->name('fad.review_comment.view');
			Route::post('/review-comment', [SampanApplicationController::class, 'store_review_comment'])->name('fad.review_comment.store');
		Route::get('/lpi_date_list', [SampanApplicationController::class, 'lpi_date_list'])->name('fad.lpi_date.index');
		Route::get('/lpi_date', [SampanApplicationController::class, 'lpi_date'])->name('fad.lpi_date.view');
			Route::post('/lpi_date', [SampanApplicationController::class, 'store_lpi_date'])->name('fad.lpi_date.store');
		Route::get('/payment_receipt_no_list', [SampanApplicationController::class, 'payment_receipt_no_list'])->name('fad.payment_receipt_no.index');
		Route::get('/payment_receipt_no', [SampanApplicationController::class, 'payment_receipt_no'])->name('fad.payment_receipt_no.view');
			Route::post('/payment_receipt_no', [SampanApplicationController::class, 'store_payment_receipt_no'])->name('fad.payment_receipt_no.store');


		//fad or kdp
		Route::get('/lpi_date_verification_list', [SampanApplicationController::class, 'lpi_date_verification_list'])->name('fad_kdp.lpi_date_verification.index');
		Route::get('/lpi_date_verification', [SampanApplicationController::class, 'lpi_date_verification'])->name('fad_kdp.lpi_date_verification.view');
			Route::post('/lpi_date_verification', [SampanApplicationController::class, 'store_lpi_date_verification'])->name('fad_kdp.lpi_date_verification.store');
		Route::get('/lpi_form_list', [SampanApplicationController::class, 'lpi_form_list'])->name('fad_kdp.lpi_form.index');
		Route::get('/lpi_form', [SampanApplicationController::class, 'lpi_form'])->name('fad_kdp.lpi_form.view');
			Route::post('/lpi_form/{id}', [SampanApplicationController::class, 'store_lpi_form'])->name('fad_kdp.lpi_form.store');

		//kdp
		Route::get('/review_support_list', [SampanApplicationController::class, 'review_support_list'])->name('kdp.review_support.index');
		Route::get('/review_support', [SampanApplicationController::class, 'review_support'])->name('kdp.review_support.view');
			Route::post('/review_support', [SampanApplicationController::class, 'store_review_support'])->name('kdp.review_support.store');
		Route::get('/ssd_number_list', [SampanApplicationController::class, 'ssd_number_list'])->name('kdp.ssd_number.index');
		Route::get('/ssd_number', [SampanApplicationController::class, 'ssd_number'])->name('kdp.ssd_number.view');
			Route::post('/ssd_number', [SampanApplicationController::class, 'store_ssd_number'])->name('kdp.ssd_number.store');
		Route::get('/payment_verification_list', [SampanApplicationController::class, 'payment_verification_list'])->name('kdp.payment_verification.index');
		Route::get('/payment_verification', [SampanApplicationController::class, 'payment_verification'])->name('kdp.payment_verification.view');
			Route::post('/payment_verification', [SampanApplicationController::class, 'store_payment_verification'])->name('kdp.payment_verification.store');
		Route::get('/card_print_list', [SampanApplicationController::class, 'card_print_list'])->name('kdp.card_print.index');
		Route::get('/card_print', [SampanApplicationController::class, 'card_print'])->name('kdp.card_print.view');
			Route::post('/card_print/check_pin', [SampanApplicationController::class, 'check_pin'])->name('kdp.card_print.check_pin');
			Route::get('/card_print/print/{id}', [SampanApplicationController::class, 'print_card'])->name('kdp.card_print.print_card');
			Route::post('/card_print/ssd_save', [SampanApplicationController::class, 'save_card_print_ssd'])->name('kdp.card_print.ssd.save');
			Route::post('/card_print/license_print_record', [SampanApplicationController::class, 'save_license_print_record'])->name('kdp.card_print.license_print_record.save');
			Route::get('/card_print/license_print_history', [SampanApplicationController::class, 'get_license_print_history'])->name('kdp.card_print.license_print_history');
			Route::post('/card_print/finish_application', [SampanApplicationController::class, 'finish_application'])->name('kdp.card_print.finish_application');

		//ppn 		
		Route::get('/decision_letter_list', [SampanApplicationController::class, 'decision_letter_list'])->name('ppn.decision_letter.index');
		Route::get('/decision_letter', [SampanApplicationController::class, 'generate_decision_letter'])->name('ppn.generate_decision_letter.view');
			Route::post('/decision-letter', [SampanApplicationController::class, 'store_decision_letter'])->name('ppn.generate_decision_letter.submit');
			Route::get('/decision-letter/print/{id}', [SampanApplicationController::class, 'print_decision_letter'])->name('ppn.decision_letter.print');
			Route::post('/decision-letter/send', [SampanApplicationController::class, 'send_decision_letter'])->name('ppn.decision_letter.send');
		Route::get('/ppn_review_support_list', [SampanApplicationController::class, 'ppn_review_support_list'])->name('ppn.review_support.index'); //Rayuan
		Route::get('/ppn_review_support', [SampanApplicationController::class, 'ppn_review_support'])->name('ppn.review_support.view');
			Route::post('/ppn_review_support', [SampanApplicationController::class, 'store_ppn_review_support'])->name('ppn.review_support.store');

		// PPL
		Route::get('/ppl_review_support_list', [SampanApplicationController::class, 'ppl_review_support_list'])->name('ppl.review_support.index');
		Route::get('/ppl_review_support', [SampanApplicationController::class, 'ppl_review_support'])->name('ppl.review_support.view');
			Route::post('/ppl_review_support', [SampanApplicationController::class, 'store_ppl_review_support'])->name('ppl.review_support.store');

		// KCL
		Route::get('/kcl_review_support_list', [SampanApplicationController::class, 'kcl_review_support_list'])->name('kcl.review_support.index');
		Route::get('/kcl_review_support', [SampanApplicationController::class, 'kcl_review_support'])->name('kcl.review_support.view');
			Route::post('/kcl_review_support', [SampanApplicationController::class, 'store_kcl_review_support'])->name('kcl.review_support.store');

		// PK(SPT)
		Route::get('/pkspt_decision_letter_list', [SampanApplicationController::class, 'pkspt_decision_letter_list'])->name('pkspt.decision_letter.index');
		Route::get('/pkspt_decision_letter', [SampanApplicationController::class, 'pkspt_decision_letter'])->name('pkspt.generate_decision_letter.view');
			Route::post('/pkspt_decision_letter', [SampanApplicationController::class, 'store_pkspt_decision_letter'])->name('pkspt.generate_decision_letter.submit');
			Route::get('/pkspt_decision_letter/print/{id}', [SampanApplicationController::class, 'print_pkspt_decision_letter'])->name('pkspt.decision_letter.print'); //Unused
			Route::post('/pkspt_decision_letter/send', [SampanApplicationController::class, 'send_pkspt_decision_letter'])->name('pkspt.decision_letter.send');



		//Development View list 
		Route::get('/test/application-list', [SampanApplicationController::class, 'application_list'])->name('application_list.view');
	});
});