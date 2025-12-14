
<<<<<<< HEAD
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPublicController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CfgLicenseController;
=======

<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DBController;
use App\Http\Controllers\MydidSso;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CfgLicenseController;
use App\Http\Controllers\UserPublicController;
>>>>>>> testerebi/pali_MS04&MS05_2
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerificationProfileController;
use App\Http\Controllers\ProfileVesel\ProfileVeselController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationApprovalController;
use App\Http\Controllers\ApplicationElaunSaraHidup_NDController;
use App\Http\Controllers\HelperController;
use App\Http\Controllers\LandingDeclaration\LandingHelperController;
use App\Http\Controllers\LandingDeclaration\ApplicationCheckController;
use App\Http\Controllers\SubsistenceAllowance\SubAllowanceHelperController;
use App\Http\Controllers\Kdp\KdpController;
use App\Http\Controllers\Kdp\SampleAreaController;
use App\Http\Controllers\Kdp\LicenseController;
use App\Http\Controllers\Kdp\CulturedShellsController;
use App\Http\Controllers\PptpuController;
<<<<<<< HEAD
use App\Http\Controllers\PublicController;

use App\Http\Controllers\Landing\TicketController as LandingTicketController;
use App\Models\Application;
use App\Models\ESH\ApplicationElaunSaraHidup_ND;
=======

use App\Http\Controllers\Landing\TicketController as LandingTicketController;
use App\Http\Controllers\LicenseApplication\LicenseApplicationController;
use App\Http\Controllers\MyIdentity\MyIdentityController;
use App\Http\Controllers\NelayanDarat\baharuKadNelayan;
use App\Http\Controllers\NelayanDarat\gantiKulit;
use App\Http\Controllers\NelayanDarat\kadPendaftaran;
use App\Http\Controllers\NelayanDarat\lebihTahun;
use App\Http\Controllers\NelayanDarat\lesenBaharu;
use App\Http\Controllers\NelayanDarat\lesenTahunan;
use App\Http\Controllers\NelayanDarat\pindahPangkalan;
use App\Http\Controllers\NelayanDarat\pindahMilik;
use App\Http\Controllers\NelayanDarat\senarai;
use App\Http\Controllers\NelayanDarat\tukarEnjin;
use App\Http\Controllers\NelayanDarat\tukarPeralatan;
use App\Http\Controllers\PP_GE_01\PP_GE_01_A;
use App\Http\Controllers\PP_GE_01\PP_GE_01_B;
use App\Http\Controllers\PP_GE_01\PP_GE_01_C;
use App\Http\Controllers\PP_GE_01\PP_GE_01_D;
use App\Http\Controllers\PP_SLP\PP_SLP_01;
use App\Http\Controllers\PP_SLP\PP_SLP_02;
use App\Http\Controllers\PublicController;
>>>>>>> testerebi/pali_MS04&MS05_2
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayApprovalStateController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayGenerateAllocationController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayGenerateNameController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayGenerateNameHqController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayGenerateNameStateController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPaySupportDistrictController;
use App\Http\Controllers\SubsistenceAllowancePayment\SubPayVerificationDistrictController;

<<<<<<< HEAD
use App\Http\Controllers\NelayanDarat\kadPendaftaran;
use App\Http\Controllers\NelayanDarat\lesenBaharu;
use App\Http\Controllers\NelayanDarat\lesenTahunan;
use App\Http\Controllers\NelayanDarat\baharuKadNelayan;
use App\Http\Controllers\NelayanDarat\lebihTahun;
use App\Http\Controllers\NelayanDarat\tukarPeralatan;
use App\Http\Controllers\NelayanDarat\tukarEnjin;
use App\Http\Controllers\NelayanDarat\gantiKulit;
use App\Http\Controllers\NelayanDarat\senarai;
use App\Http\Controllers\NelayanDarat\pindahPangkalan;

=======
>>>>>>> testerebi/pali_MS04&MS05_2
use App\Http\Controllers\VesselLicenseCancellationController;
use App\Http\Controllers\VesselLicenseReactivationController;
use App\Http\Controllers\VesselLicenseTerminationController;

<<<<<<< HEAD
//KPV01 dan KPV02 START NAZRAN
use App\Http\Controllers\Vessel\VesselLicenseController;
use App\Http\Controllers\Vessel\VesselLicenseReviewerController;
use App\Http\Controllers\Vessel\VesselLicenseInterviewController;
//KPV01 dan KPV02 END NAZRAN

use App\Http\Controllers\VeselZonAB\BDN\pemohon;

//MyIdentity
use App\Http\Controllers\MyIdentity\MyIdentityController;
use App\Http\Controllers\SampanApplicationController;
=======
use App\Http\Controllers\VeselZonAB\BDN\pemohon;
>>>>>>> testerebi/pali_MS04&MS05_2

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
<<<<<<< HEAD
	else{
		return redirect()->route('welcome');
	}
    //return view('welcome');
	//Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
=======
    //return view('welcome');
    //Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
>>>>>>> testerebi/pali_MS04&MS05_2
});

//MyIdentity
Route::get('/test-soap', function () {

    try {

	$wsdlPath = storage_path('app/wsdl/crswsdev2.wsdl');

        $client = new \SoapClient($wsdlPath);

        return 'SOAP connected successfully';
    } catch (\Exception $e) {

        return 'SOAP Error: ' . $e->getMessage();
<<<<<<< HEAD

=======
>>>>>>> testerebi/pali_MS04&MS05_2
    }
});

Route::get('/welcome', [AuthenticatedSessionController::class, 'welcome'])
    ->middleware('guest')
    ->name('welcome');

Route::group(['as' => 'landing.',], function () {
<<<<<<< HEAD
	Route::prefix('ticket')->name('ticket.')->group(function () {
		Route::get('/create', [LandingTicketController::class, 'create'])->name('create');
		Route::post('/', [LandingTicketController::class, 'store'])->name('store');
	});
=======
    Route::prefix('ticket')->name('ticket.')->group(function () {
        Route::get('/create', [LandingTicketController::class, 'create'])->name('create');
        Route::post('/', [LandingTicketController::class, 'store'])->name('store');
    });
>>>>>>> testerebi/pali_MS04&MS05_2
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

<<<<<<< HEAD
Route::prefix('userpublic')->name('userpublic.')->group(function () {
	Route::post('/store', 'UserPublicController@store')->name('store');
});

=======
>>>>>>> testerebi/pali_MS04&MS05_2
//Email
Route::get('/sendMailTest/', 'MailController@sendMailTest')->name('sendMailTest');

require __DIR__ . '/auth.php';
<<<<<<< HEAD


=======
>>>>>>> testerebi/pali_MS04&MS05_2

Route::post('/getIcno', 'UserController@getIcno')->name('getIcno');





// Test route for AJAX without auth
Route::get('/test-get-permits/{kelulusanId}', [App\Http\Controllers\AppealController::class, 'getPermits'])->name('test.getPermits');

// Debug route to test database
Route::get('/debug-permits/{kelulusanId}', function($kelulusanId) {
    try {
        $kelulusan = \App\Models\KelulusanPerolehan::find($kelulusanId);
        if (!$kelulusan) {
            return response()->json(['error' => 'Kelulusan not found'], 404);
        }
        
        $permits = $kelulusan->permits()->where('is_active', true)->get();
        
        return response()->json([
            'kelulusan' => $kelulusan->toArray(),
            'permits_count' => $permits->count(),
            'permits' => $permits->toArray()
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->name('debug.permits');

Route::group(['middleware' => ['auth', 'verified'], 'prefix' => config('app.url_prefix')], function () {

    // Home and Dashboard Routes
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Ajim
    Route::get('/dashboard2', [HomeController::class, 'dashboard2'])->name('dashboard2');
    Route::prefix('perikanan-marin')->name('perikanan_marin.')->group(function () {
        Route::get('/semakan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_marin.semakan_permohonan');
        })->name('semakan_permohonan');

        Route::get('/kemasukan-tarikh-temuduga', function () {
            return view('home.dashboard.tindakan.perikanan_marin.kemasukan_tarikh_temuduga');
        })->name('kemasukan_tarikh_temuduga');

        Route::get('/pengesahan-senarai-temuduga', function () {
            return view('home.dashboard.tindakan.perikanan_marin.pengesahan_senarai_temuduga');
        })->name('pengesahan_senarai_temuduga');

        Route::get('/kemasukan-tarikh-lpi', function () {
            return view('home.dashboard.tindakan.perikanan_marin.kemasukan_tarikh_lpi');
        })->name('kemasukan_tarikh_lpi');

        Route::get('/penentuan-tarikh-lpi-fa', function () {
            return view('home.dashboard.tindakan.perikanan_marin.penentuan_tarikh_lpi_fa');
        })->name('penentuan_tarikh_lpi_fa');

        Route::get('/pengesahan-tarikh-lpi-kdp', function () {
            return view('home.dashboard.tindakan.perikanan_marin.pengesahan_tarikh_lpi_kdp');
        })->name('pengesahan_tarikh_lpi_kdp');

        Route::get('/pemeriksaan-lpi', function () {
            return view('home.dashboard.tindakan.perikanan_marin.pemeriksaan_lpi');
        })->name('pemeriksaan_lpi');

        Route::get('/mesyuarat-kickoff-0', function () {
            return view('home.dashboard.tindakan.perikanan_marin.mesyuarat_kickoff_0');
        })->name('mesyuarat_kickoff_0');

        Route::get('/mesyuarat-50', function () {
            return view('home.dashboard.tindakan.perikanan_marin.mesyuarat_50');
        })->name('mesyuarat_50');

        Route::get('/mesyuarat-100', function () {
            return view('home.dashboard.tindakan.perikanan_marin.mesyuarat_100');
        })->name('mesyuarat_100');

        Route::get('/laporan-hob', function () {
            return view('home.dashboard.tindakan.perikanan_marin.laporan_hob');
        })->name('laporan_hob');

        Route::get('/sokongan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_marin.sokongan_permohonan');
        })->name('sokongan_permohonan');

        Route::get('/kelulusan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_marin.kelulusan_permohonan');
        })->name('kelulusan_permohonan');

        Route::get('/cetak-kad-lesen-geran', function () {
            return view('home.dashboard.tindakan.perikanan_marin.cetak_kad_lesen_geran');
        })->name('cetak_kad_lesen_geran');

        Route::get('/penyediaan-minit-mesyuarat', function () {
            return view('home.dashboard.tindakan.perikanan_marin.penyediaan_minit_mesyuarat');
        })->name('penyediaan_minit_mesyuarat');

        Route::get('/semakan-minit-mesyuarat', function () {
            return view('home.dashboard.tindakan.perikanan_marin.semakan_minit_mesyuarat');
        })->name('semakan_minit_mesyuarat');

        Route::get('/pengesahan-minit-mesyuarat', function () {
            return view('home.dashboard.tindakan.perikanan_marin.pengesahan_minit_mesyuarat');
        })->name('pengesahan_minit_mesyuarat');
    });

    Route::prefix('perikanan-darat')->name('perikanan_darat.')->group(function () {
        Route::get('/semakan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_darat.semakan_permohonan');
        })->name('semakan_permohonan');

        Route::get('/sokongan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_darat.sokongan_permohonan');
        })->name('sokongan_permohonan');

        Route::get('/jana-permohonan-negeri', function () {
            return view('home.dashboard.tindakan.perikanan_darat.jana_permohonan_negeri');
        })->name('jana_permohonan_negeri');

        Route::get('/keputusan-mesyuarat-negeri', function () {
            return view('home.dashboard.tindakan.perikanan_darat.keputusan_mesyuarat_negeri');
        })->name('keputusan_mesyuarat_negeri');

        Route::get('/jana-permohonan-hq', function () {
            return view('home.dashboard.tindakan.perikanan_darat.jana_permohonan_hq');
        })->name('jana_permohonan_hq');

        Route::get('/keputusan-mesyuarat-hq', function () {
            return view('home.dashboard.tindakan.perikanan_darat.keputusan_mesyuarat_hq');
        })->name('keputusan_mesyuarat_hq');

        Route::get('/kelulusan-permohonan', function () {
            return view('home.dashboard.tindakan.perikanan_darat.kelulusan_permohonan');
        })->name('kelulusan_permohonan');

        Route::get('/cetak-kad-lesen-geran', function () {
            return view('home.dashboard.tindakan.perikanan_darat.cetak_kad_lesen_geran');
        })->name('cetak_kad_lesen_geran');
    });

    Route::get('/infografik', function () {
        return view('home.dashboard.infografik.index');
    })->name('infografik');

    Route::get('/info-semasa-hebahan', function () {
        return view('home.dashboard.info_semasa_hebahan.index');
    })->name('info_semasa_hebahan');

    Route::prefix('pelesenan2')->name('pelesenan2.')->group(function () {
        Route::get('/', function () {
            return view('home.pelesenan.index');
        })->name('index');
        Route::get('/profil', function () {
            return view('home.pelesenan.profil');
        })->name('profil');
        Route::get('/perikanan-marin', function () {
            return view('home.pelesenan.perikanan_marin');
        })->name('perikanan_marin');
        Route::get('/sistem-kultur-laut', function () {
            return view('home.pelesenan.sistem_kultur_laut');
        })->name('sistem_kultur_laut');
        Route::get('/kerang-kerangan', function () {
            return view('home.pelesenan.kerang_kerangan');
        })->name('kerang_kerangan');
        Route::get('/perikanan-darat', function () {
            return view('home.pelesenan.perikanan_darat');
        })->name('perikanan_darat');
        Route::get('/laporan', function () {
            return view('home.pelesenan.laporan');
        })->name('laporan');
        Route::get('/pentadbir', function () {
            return view('home.pelesenan.pentadbir');
        })->name('pentadbir');
    });

    Route::prefix('manual-pengguna')->name('manual_pengguna.')->group(function () {
        Route::get('/', function () {
            return view('home.manual_pengguna.index');
        })->name('index');
    });

    Route::prefix('pekeliling2')->name('pekeliling2.')->group(function () {
        Route::get('/', function () {
            return view('home.pekeliling.index');
        })->name('index');
    });

    Route::get('/infographic', [HomeController::class, 'infographic'])->name('infographic');
    Route::get('/info_hebahan', [HomeController::class, 'info_hebahan'])->name('info_hebahan');
    Route::get('/pelesenan', [HomeController::class, 'pelesenan'])->name('pelesenan');
    Route::get('/profile_list', [HomeController::class, 'profile_list'])->name('profile_list');
    Route::get('/perikanan_marin', [HomeController::class, 'perikanan_marin'])->name('perikanan_marin');
    Route::get('/skl_list', [HomeController::class, 'skl_list'])->name('skl_list');
    Route::get('/kerang_list', [HomeController::class, 'kerang_list'])->name('kerang_list');
    Route::get('/perikanan_darat', [HomeController::class, 'perikanan_darat'])->name('perikanan_darat');
    Route::get('/laporan', [HomeController::class, 'laporan'])->name('laporan');
    Route::get('/pentadbir', [HomeController::class, 'pentadbir'])->name('pentadbir');
    Route::get('/manual_pengguna', [HomeController::class, 'manual_pengguna'])->name('manual_pengguna');
    Route::get('/pekeliling', [HomeController::class, 'pekeliling'])->name('pekeliling');

    Route::get('/menu_PermohonanPendaftaranNelayan', [HomeController::class, 'menu_PermohonanPendaftaranNelayan'])->name('menu_PermohonanPendaftaranNelayan');
    Route::get('/menu_PembaharuanKadPendaftaranNelayan', [HomeController::class, 'menu_PembaharuanKadPendaftaranNelayan'])->name('menu_PembaharuanKadPendaftaranNelayan');
    Route::get('/menu_GantianKadPendaftaranNelayan', [HomeController::class, 'menu_GantianKadPendaftaranNelayan'])->name('menu_GantianKadPendaftaranNelayan');
    Route::get('/menu_PembatalanPendaftaranNelayan', [HomeController::class, 'menu_PembatalanPendaftaranNelayan'])->name('menu_PembatalanPendaftaranNelayan');
    Route::get('/menu_KebenaranKruAsing', [HomeController::class, 'menu_KebenaranKruAsing'])->name('menu_KebenaranKruAsing');
    Route::get('/menu_KelulusanKruAsing', [HomeController::class, 'menu_KelulusanKruAsing'])->name('menu_KelulusanKruAsing');
    Route::get('/menu_PembaharuanKruAsing', [HomeController::class, 'menu_PembaharuanKruAsing'])->name('menu_PembaharuanKruAsing');
    Route::get('/menu_PembatalanKruAsing', [HomeController::class, 'menu_PembatalanKruAsing'])->name('menu_PembatalanKruAsing');

<<<<<<< HEAD
    //NAZRAN C2/C3/ANGKUT START
    Route::get('/menu_PermohonanC2C3Angkut', [HomeController::class, 'menu_PermohonanC2C3Angkut'])->name('menu_PermohonanC2C3Angkut');
    //NAZRAN C2/C3/ANGKUT END

=======
>>>>>>> testerebi/pali_MS04&MS05_2
    Route::get('/menu_NDPelesenanBaharu', [HomeController::class, 'menu_NDPelesenanBaharu'])->name('menu_NDPelesenanBaharu');
    Route::get('/menu_NDPembaharuanLesenTahunan', [HomeController::class, 'menu_NDPembaharuanLesenTahunan'])->name('menu_NDPembaharuanLesenTahunan');
    Route::get('/menu_NDPindahPangkalan', [HomeController::class, 'menu_NDPindahPangkalan'])->name('menu_NDPindahPangkalan');
    Route::get('/menu_NDTukarPeralatan', [HomeController::class, 'menu_NDTukarPeralatan'])->name('menu_NDTukarPeralatan');
    Route::get('/menu_NDTukarEnjin', [HomeController::class, 'menu_NDTukarEnjin'])->name('menu_NDTukarEnjin');
    Route::get('/menu_NDGantiKulit', [HomeController::class, 'menu_NDGantiKulit'])->name('menu_NDGantiKulit');
    Route::get('/menu_NDPembaharuanLesenLebih1Tahun', [HomeController::class, 'menu_NDPembaharuanLesenLebih1Tahun'])->name('menu_NDPembaharuanLesenLebih1Tahun');
    Route::get('/menu_NDKadPendaftaran', [HomeController::class, 'menu_NDKadPendaftaran'])->name('menu_NDKadPendaftaran');
    Route::get('/menu_NDPembaharuanKadPendaftaran', [HomeController::class, 'menu_NDPembaharuanKadPendaftaran'])->name('menu_NDPembaharuanKadPendaftaran');

    Route::get('/menu_NDElaunSaraHidup', [HomeController::class, 'menu_NDElaunSaraHidup'])->name('menu_NDElaunSaraHidup');
    Route::get('/menu_NDPembaharuanElaunSaraHidup', [HomeController::class, 'menu_NDPembaharuanElaunSaraHidup'])->name('menu_NDPembaharuanElaunSaraHidup');
    Route::get('/menu_NDPembayaranElaunSaraHidup', [HomeController::class, 'menu_NDPembayaranElaunSaraHidup'])->name('menu_NDPembayaranElaunSaraHidup');
    Route::get('/menu_NDLucutHak', [HomeController::class, 'menu_NDLucutHak'])->name('menu_NDLucutHak');

    Route::get('/menu_NDPengisytiharanPendaratan', [HomeController::class, 'menu_NDPengisytiharanPendaratan'])->name('menu_NDPengisytiharanPendaratan');

<<<<<<< HEAD
    //menu pptpu
    Route::get('/menu_PertukaranPeralatanUtama', [HomeController::class, 'menu_PertukaranPeralatanUtama'])->name('menu_PertukaranPeralatanUtama');


    // Modul Profil
=======
    //Modul Profil
>>>>>>> testerebi/pali_MS04&MS05_2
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

<<<<<<< HEAD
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
=======
        //kemasikini katalaluan
        //ikin			
        Route::get('/changepassword', 'Systems\ChangePasswordController@changepassword')->name('changepassword');
        Route::post('/{id}/updatepassword', 'Systems\ChangePasswordController@updatepassword')->name('updatepassword');

        //kemasikini profil
        //ikin			
        Route::get('/updateprofile', 'Systems\UpdateStaffProfileController@updateprofile')->name('updateprofile');    //View blade
        Route::post('/{id}/updateStaffProfile', 'Systems\UpdateStaffProfileController@updateStaffProfile')->name('updateStaffProfile'); //Update data
>>>>>>> testerebi/pali_MS04&MS05_2

        // Pengesahan Profil
        Route::get('/verifyProfiles', 'VerificationProfileController@verifyProfiles')->name('verifyProfiles');
        Route::get('/{profile}/showVerification', 'VerificationProfileController@showVerification')->name('showVerification');
        // Asyraf
        Route::get('/{profile}/showVerificationMyidentity', 'VerificationProfileController@showVerificationMyidentity')->name('showVerificationMyidentity');
        Route::post('/{profile}/submitVerification', 'VerificationProfileController@submitVerification')->name('submitVerification');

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

<<<<<<< HEAD
		// AJIM
		// Pengurus Vesel
=======
        // Penglibatan Syarikat (boleh dikemaskini)
        Route::get('/{company_id}/penglibatanSyarikat', 'ProfileController@penglibatanSyarikat')->name('penglibatanSyarikat');
        Route::get('/{company_id}/editPenglibatanSyarikat', 'ProfileController@editPenglibatanSyarikat')->name('editPenglibatanSyarikat');
        Route::post('/{company_id}/updatePenglibatanSyarikat', 'ProfileController@updatePenglibatanSyarikat')->name('updatePenglibatanSyarikat');

        //Maklumat Syarikat  - Maklumat yang tidak boleh dikemaskini
        Route::get('/{company_id}/pendaftaranPerniagaan', 'ProfileController@pendaftaranPerniagaan')->name('pendaftaranPerniagaan');
        Route::get('/{company_id}/pemilikanPentadbiran', 'ProfileController@pemilikanPentadbiran')->name('pemilikanPentadbiran');
        Route::get('/{company_id}/kewanganSyarikat', 'ProfileController@kewanganSyarikat')->name('kewanganSyarikat');
        Route::get('/{company_id}/dokumenSyarikat', 'ProfileController@dokumenSyarikat')->name('dokumenSyarikat');

        // Route Not Used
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

        // Profile Picture
        Route::post('/rotate-profile-picture', 'UserController@rotateProfilePicture')->name('picture.rotate');
        Route::delete('/delete-profile-picture', 'UserController@deleteProfilePicture')->name('picture.delete');
        Route::get('/change-password', 'UserController@changePassword')->name('password.change');
        Route::post('/change-password', 'UserController@postChangePassword')->name('password.change.post');

        //Profile Staff
        Route::get('/staff', 'ProfileStaffController@staff')->name('staff');
        Route::get('/stafflist', 'ProfileStaffController@stafflist')->name('stafflist');
        Route::get('/staffcreate', 'ProfileStaffController@staffcreate')->name('staffcreate');
        Route::post('/staffstore', 'ProfileStaffController@staffstore')->name('staffstore');
        Route::get('/{id}/staffedit', 'ProfileStaffController@staffedit')->name('staffedit');
        Route::post('/{id}staffupdate', 'ProfileStaffController@staffupdate')->name('staffupdate');
        Route::delete('/{id}', 'ProfileStaffController@staffdelete')->name('staffdelete');

        // Pengusaha SKL
        Route::get('/projekskl', 'ProfileController@projekskl')->name('projekskl');
        Route::get('/handleprojekskl', 'ProfileController@handleprojekskl')->name('handleprojekskl');
        Route::post('/storeprojekskl', 'ProfileController@storeprojekskl')->name('storeprojekskl');
        Route::get('/{id}/viewprojekskl', 'ProfileController@viewprojekskl')->name('viewprojekskl');
        Route::get('/{id}/editprojekskl', 'ProfileController@editprojekskl')->name('editprojekskl');
        Route::post('/{id}/updateprojekskl', 'ProfileController@updateprojekskl')->name('updateprojekskl');

        // Pengurus Vesel
>>>>>>> testerebi/pali_MS04&MS05_2
        Route::prefix('vesselmanager')->name('vesselmanager.')->group(function () {
            Route::put('/{id}/deactivate', 'VesselManager\RegistrationController@deactivate')->name('deactivate');
<<<<<<< HEAD
            Route::put('/{id}/delete-document', 'VesselManager\RegistrationController@destroyDocument')->name('document.destroy');
=======
>>>>>>> testerebi/pali_MS04&MS05_2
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

        // Crew List - ikin
        Route::prefix('crew')->name('crew.')->group(function () {
            Route::get('/', 'Systems\CrewListController@index')->name('index');
        });

<<<<<<< HEAD
	//Ajim
	Route::prefix('profile-verification')->name('profile_verification.')->group(function () {
=======
        // Vesel Profile
        Route::prefix('vesel')->group(function () {
            Route::get('/', [ProfileVeselController::class, 'index'])->name('veselProfile');
            Route::get('/{id}', [ProfileVeselController::class, 'show'])->name('veselProfile.show');
        });

        Route::prefix('vessel/{id}/tab')->group(function () {
            Route::get('/amvessel', [ProfileVeselController::class, 'show'])->name('am_vessel.tab.show');
            Route::get('/lesen', [ProfileVeselController::class, 'show'])->name('lesen.tab.show');
            Route::get('/kulit', [ProfileVeselController::class, 'show'])->name('kulit.tab.show');
            Route::get('/kulit/{kulitId}', [ProfileVeselController::class, 'kulitTable'])->name('kulittable');
            Route::get('/enjin', [ProfileVeselController::class, 'show'])->name('enjin.tab.show');
            Route::get('/enjin/{enjinId}', [ProfileVeselController::class, 'enjinImage'])->name('enjinimage');
            Route::get('/peralatan', [ProfileVeselController::class, 'show'])->name('peralatan.tab.show');
            Route::get('/pemilikan', [ProfileVeselController::class, 'show'])->name('pemilikan.tab.show');
            Route::get('/pangkalan', [ProfileVeselController::class, 'show'])->name('pangkalan.tab.show');
            Route::get('/pematuhan', [ProfileVeselController::class, 'show'])->name('pematuhan.tab.show');
            Route::get('/pendaftaran_antarabangsa', [ProfileVeselController::class, 'show'])->name('pendaftaran_antarabangsa.tab.show');
            Route::get('/kru', [ProfileVeselController::class, 'show'])->name('kru.tab.show');
            Route::get('/kesalahan', [ProfileVeselController::class, 'show'])->name('kesalahan.tab.show');
            Route::get('/patuh/{patuhId}', [ProfileVeselController::class, 'patuhTable'])->name('patuhTable');
            Route::get('/pendaratan', [ProfileVeselController::class, 'show'])->name('pendaratan.tab.show');


            Route::prefix('tabkru')->group(function () {
                Route::get('/kru_tempatan', [ProfileVeselController::class, 'show'])->name('kru_tempatan.tabkru.tab.show');
                Route::get('/penduduk_tetap', [ProfileVeselController::class, 'show'])->name('penduduk_tetap.tabkru.tab.show');
                Route::get('/kru_asing', [ProfileVeselController::class, 'show'])->name('kru_asing.tabkru.tab.show');
            });

            Route::prefix('tabpematuhan')->group(function () {
                Route::get('/vesel', [ProfileVeselController::class, 'show'])->name('vesel.tabpematuhan.tab.show');
                Route::get('/enjin_pematuhan', [ProfileVeselController::class, 'show'])->name('enjin_pematuhan.tabpematuhan.tab.show');
                Route::get('/peralatan_pelayaran', [ProfileVeselController::class, 'show'])->name('peralatan_pelayaran.tabpematuhan.tab.show');
                Route::get('/peralatan_keselamatan', [ProfileVeselController::class, 'show'])->name('peralatan_keselamatan.tabpematuhan.tab.show');
                Route::get('/kelengkapan_menangkap_ikan', [ProfileVeselController::class, 'show'])->name('kelengkapan_menangkap_ikan.tabpematuhan.tab.show');
                Route::get('/dokumen', [ProfileVeselController::class, 'show'])->name('dokumen.tabpematuhan.tab.show');
            });
        });

        //06052025 Arifah
        Route::get('/{id}/formubahsuai', [ProfileVeselController::class, 'formubahsuai'])->name('formubahsuai');

        //02062025 Arifah
        Route::get('/{id}/pendaratan/pilih-cara', [ProfileVeselController::class, 'pilihCara'])->name('pilihCara');

        Route::get('/{id}/formaddpendaratan', [ProfileVeselController::class, 'formpendaratan'])->name('formaddpendaratan');
        Route::post('/pendaratan/store', [ProfileVeselController::class, 'storePendaratan'])->name('storePendaratan');

        /// Redirect ke dummy e-Logbook
        Route::get('/elogbook-redirect', function () {
            return redirect('https://google.com'); // ganti dengan URL sebenar
        })->name('elogbook.redirect');
    });


    // Pengesahan Profil (Pengurus Vesel & Pentadbir Harta)
    Route::prefix('profile-verification')->name('profile_verification.')->group(function () {
>>>>>>> testerebi/pali_MS04&MS05_2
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

    //general helper
    Route::group(['prefix' => 'helper', 'as' => 'helper.'], function () {
        Route::get('/getDistricts', [HelperController::class, 'getDistricts'])->name('getDistricts');
        Route::get('/getMarineBasesFromDistrictId', [HelperController::class, 'getMarineBasesFromDistrictId'])->name('getMarineBasesFromDistrictId');
        Route::get('/getParliaments', [HelperController::class, 'getParliaments'])->name('getParliaments');
        Route::get('/getDuns', [HelperController::class, 'getDuns'])->name('getDuns');
        Route::get('/getJetties', [HelperController::class, 'getJetties'])->name('getJetties');
        Route::get('/getImmigrationGates', [HelperController::class, 'getImmigrationGates'])->name('getImmigrationGates');
    });

<<<<<<< HEAD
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
=======
    //kruhelper
    Route::group(['prefix' => 'kruhelper', 'as' => 'kruhelper.'], function () {
        Route::get('/{id}/previewReceipt', 'Kru\KruHelperController@previewReceipt')->name('previewReceipt');
        Route::get('/{id}/deleteReceipt', 'Kru\KruHelperController@deleteReceipt')->name('deleteReceipt');

        Route::get('/{id}/previewDoc', 'Kru\KruHelperController@previewDoc')->name('previewDoc');
        Route::delete('/{id}/deleteDoc', 'Kru\KruHelperController@deleteDoc')->name('deleteDoc');

        Route::get('/{id}/previewKruDoc', 'Kru\KruHelperController@previewKruDoc')->name('previewKruDoc');
        Route::delete('/{id}/deleteKruDoc', 'Kru\KruHelperController@deleteKruDoc')->name('deleteKruDoc');

        Route::get('/{id}/downloadKruForeignDoc', 'Kru\KruHelperController@downloadKruForeignDoc')->name('downloadKruForeignDoc');
        Route::get('/{id}/previewKruForeignDoc', 'Kru\KruHelperController@previewKruForeignDoc')->name('previewKruForeignDoc');
        Route::delete('/{id}/deleteKruForeignDoc', 'Kru\KruHelperController@deleteKruForeignDoc')->name('deleteKruForeignDoc');

        Route::get('/downloadPKN', 'Kru\KruHelperController@downloadPKN')->name('downloadPKN');
    });

    Route::group(['prefix' => 'crewvessel', 'as' => 'crewvessel.'], function () {
        Route::get('/', 'Kru\CrewVessel\CrewVesselController@index')->name('index');
        Route::get('/{type}/{id}/show', 'Kru\CrewVessel\CrewVesselController@show')->name('show');
        Route::get('{id}/approvalletter.pdf', 'Kru\CrewVessel\CrewVesselController@exportApprovalLetter')->name('exportApprovalLetter');
    });

    Route::group(['prefix' => 'keseluruhanpermohonankru', 'as' => 'keseluruhanpermohonankru.'], function () {
        Route::get('/', 'Kru\KeseluruhanPermohonan\PermohonanController@index')->name('index');
        Route::get('/{id}/showKru01', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru01')->name('showKru01');
        Route::get('/{id}/showKru02', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru02')->name('showKru02');
        Route::get('/{id}/showKru02Kru', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru02Kru')->name('showKru02Kru');
        Route::get('/{id}/showKru03', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru03')->name('showKru03');
        Route::get('/{id}/showKru04', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru04')->name('showKru04');
        Route::get('/{id}/showKru05', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru05')->name('showKru05');
        Route::get('/{id}/showKru06', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru06')->name('showKru06');
        Route::get('/{id}/showKru07', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru07')->name('showKru07');
        Route::get('/{id}/showKru08', 'Kru\KeseluruhanPermohonan\PermohonanController@showKru08')->name('showKru08');
    });

    //KRU01 - Permohonan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)
    Route::group(['prefix' => 'kadpendaftarannelayan', 'as' => 'kadpendaftarannelayan.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru01\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\PermohonanController@show')->name('show');
            Route::get('/create', 'Kru\Kru01\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru01\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru01\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru01\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru01\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editD', 'Kru\Kru01\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editDAddDoc', 'Kru\Kru01\PermohonanController@editDAddDoc')->name('editDAddDoc');
            Route::get('/{id}/editE', 'Kru\Kru01\PermohonanController@editE')->name('editE');
            Route::post('/{id}update', 'Kru\Kru01\PermohonanController@update')->name('update');
            Route::post('/{id}updateB', 'Kru\Kru01\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateC', 'Kru\Kru01\PermohonanController@updateC')->name('updateC');
            Route::post('/{id}updateE', 'Kru\Kru01\PermohonanController@updateE')->name('updateE');
            Route::post('/{id}updateDAddDoc', 'Kru\Kru01\PermohonanController@updateDAddDoc')->name('updateDAddDoc');
            Route::delete('/{id}', 'Kru\Kru01\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru01\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\SemakanDaerahController@update')->name('update');
        });
        //Sokongan Daerah - KDP
        Route::group(['prefix' => 'sokongandaerah', 'as' => 'sokongandaerah.'], function () {
            Route::get('/', 'Kru\Kru01\SokonganDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\SokonganDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\SokonganDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru01\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\KeputusanDaerahController@update')->name('update');
        });
        //Sokongan Wilayah - PPW
        Route::group(['prefix' => 'sokonganwilayah', 'as' => 'sokonganwilayah.'], function () {
            Route::get('/', 'Kru\Kru01\SokonganWilayahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\SokonganWilayahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\SokonganWilayahController@update')->name('update');
        });
        //Keputusan Wilayah - PPW
        Route::group(['prefix' => 'keputusanwilayah', 'as' => 'keputusanwilayah.'], function () {
            Route::get('/', 'Kru\Kru01\KeputusanWilayahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\KeputusanWilayahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\KeputusanWilayahController@update')->name('update');
        });
        //Semakan Negeri - FA(N)
        Route::group(['prefix' => 'semakannegeri', 'as' => 'semakannegeri.'], function () {
            Route::get('/', 'Kru\Kru01\SemakanNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\SemakanNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\SemakanNegeriController@update')->name('update');
        });
        //Sokongan Negeri - KCSPT(N)
        Route::group(['prefix' => 'sokongannegeri', 'as' => 'sokongannegeri.'], function () {
            Route::get('/', 'Kru\Kru01\SokonganNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\SokonganNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\SokonganNegeriController@update')->name('update');
        });
        //Keputusan Negeri - PPN/JPLS
        Route::group(['prefix' => 'keputusannegeri', 'as' => 'keputusannegeri.'], function () {
            Route::get('/', 'Kru\Kru01\KeputusanNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\KeputusanNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\KeputusanNegeriController@update')->name('update');
        });
        //Terimaan Bayaran - FA(D)
        Route::group(['prefix' => 'terimaanbayaran', 'as' => 'terimaanbayaran.'], function () {
            Route::get('/', 'Kru\Kru01\TerimaanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\TerimaanBayaranController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\TerimaanBayaranController@update')->name('update');
            Route::get('/{id}/createReceipt', 'Kru\Kru01\TerimaanBayaranController@createReceipt')->name('createReceipt');
            Route::post('/{id}/storeReceipt', 'Kru\Kru01\TerimaanBayaranController@storeReceipt')->name('storeReceipt');
        });
        //Pengesahan Bayaran - KDP
        Route::group(['prefix' => 'pengesahanbayaran', 'as' => 'pengesahanbayaran.'], function () {
            Route::get('/', 'Kru\Kru01\PengesahanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\PengesahanBayaranController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru01\PengesahanBayaranController@update')->name('update');
        });
        //Cetakan Kad - KDP
        Route::group(['prefix' => 'cetakankad', 'as' => 'cetakankad.'], function () {
            Route::get('/', 'Kru\Kru01\CetakanKadController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru01\CetakanKadController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru01\CetakanKadController@showKru')->name('showKru');
            Route::post('/{id}/checkPin', 'Kru\Kru01\CetakanKadController@checkPin')->name('checkPin');
            Route::get('/{id}/createSSD', 'Kru\Kru01\CetakanKadController@createSSD')->name('createSSD');
            Route::post('/{id}/updateSSD', 'Kru\Kru01\CetakanKadController@updateSSD')->name('updateSSD');
            Route::post('/{id}/updatePrinted', 'Kru\Kru01\CetakanKadController@updatePrinted')->name('updatePrinted');
            Route::get('/{id}/print', 'Kru\Kru01\CetakanKadController@print')->name('print');
            Route::post('/{id}/updateCompleted', 'Kru\Kru01\CetakanKadController@updateCompleted')->name('updateCompleted');
        });
    });

    //KRU02 - Permohonan Pembaharuan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)
    Route::group(['prefix' => 'pembaharuankadpendaftarannelayan', 'as' => 'pembaharuankadpendaftarannelayan.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru02\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\PermohonanController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\PermohonanController@showKru')->name('showKru');
            Route::get('/create', 'Kru\Kru02\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru02\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru02\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru02\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru02\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editD', 'Kru\Kru02\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru02\PermohonanController@editE')->name('editE');
            Route::get('/{id}/editF', 'Kru\Kru02\PermohonanController@editF')->name('editF');
            Route::post('/{id}update', 'Kru\Kru02\PermohonanController@update')->name('update');
            Route::post('/{id}updateB', 'Kru\Kru02\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateC', 'Kru\Kru02\PermohonanController@updateC')->name('updateC');
            Route::post('/{id}updateD', 'Kru\Kru02\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru02\PermohonanController@updateE')->name('updateE');
            Route::post('/{id}updateF', 'Kru\Kru02\PermohonanController@updateF')->name('updateF');
            Route::delete('/{id}', 'Kru\Kru02\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru02\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\SemakanDaerahController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\SemakanDaerahController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru02\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru02\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\KeputusanDaerahController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\KeputusanDaerahController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru02\KeputusanDaerahController@update')->name('update');
        });
        //Terimaan Bayaran - FA(D)
        Route::group(['prefix' => 'terimaanbayaran', 'as' => 'terimaanbayaran.'], function () {
            Route::get('/', 'Kru\Kru02\TerimaanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\TerimaanBayaranController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\TerimaanBayaranController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru02\TerimaanBayaranController@update')->name('update');
            Route::get('/{id}/createReceipt', 'Kru\Kru02\TerimaanBayaranController@createReceipt')->name('createReceipt');
            Route::post('/{id}/storeReceipt', 'Kru\Kru02\TerimaanBayaranController@storeReceipt')->name('storeReceipt');
        });
        //Pengesahan Bayaran - KDP
        Route::group(['prefix' => 'pengesahanbayaran', 'as' => 'pengesahanbayaran.'], function () {
            Route::get('/', 'Kru\Kru02\PengesahanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\PengesahanBayaranController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\PengesahanBayaranController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru02\PengesahanBayaranController@update')->name('update');
        });
        //Cetakan Kad - KDP
        Route::group(['prefix' => 'cetakankad', 'as' => 'cetakankad.'], function () {
            Route::get('/', 'Kru\Kru02\CetakanKadController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru02\CetakanKadController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru02\CetakanKadController@showKru')->name('showKru');
            Route::post('/{id}/checkPin', 'Kru\Kru02\CetakanKadController@checkPin')->name('checkPin');
            Route::get('/{id}/createSSD', 'Kru\Kru02\CetakanKadController@createSSD')->name('createSSD');
            Route::post('/{id}/updateSSD', 'Kru\Kru02\CetakanKadController@updateSSD')->name('updateSSD');
            Route::post('/{id}/updatePrinted', 'Kru\Kru02\CetakanKadController@updatePrinted')->name('updatePrinted');
            Route::get('/{id}/print', 'Kru\Kru02\CetakanKadController@print')->name('print');
            Route::post('/{id}/updateCompleted', 'Kru\Kru02\CetakanKadController@updateCompleted')->name('updateCompleted');
        });
    });

    //KRU03 - Gantian Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)
    Route::group(['prefix' => 'gantiankadpendaftarannelayan', 'as' => 'gantiankadpendaftarannelayan.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru03\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\PermohonanController@show')->name('show');
            Route::get('/create', 'Kru\Kru03\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru03\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru03\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru03\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru03\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editD', 'Kru\Kru03\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru03\PermohonanController@editE')->name('editE');
            Route::post('/{id}update', 'Kru\Kru03\PermohonanController@update')->name('update');
            Route::post('/{id}updateD', 'Kru\Kru03\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru03\PermohonanController@updateE')->name('updateE');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru03\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru03\SemakanDaerahController@update')->name('update');
        });
        //Sokongan Daerah - KDP
        Route::group(['prefix' => 'sokongandaerah', 'as' => 'sokongandaerah.'], function () {
            Route::get('/', 'Kru\Kru03\SokonganDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\SokonganDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru03\SokonganDaerahController@update')->name('update');
        });
        //Semakan Negeri - FA(N)
        Route::group(['prefix' => 'semakannegeri', 'as' => 'semakannegeri.'], function () {
            Route::get('/', 'Kru\Kru03\SemakanNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\SemakanNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru03\SemakanNegeriController@update')->name('update');
        });
        //Sokongan Negeri - KCSPT(N)
        Route::group(['prefix' => 'sokongannegeri', 'as' => 'sokongannegeri.'], function () {
            Route::get('/', 'Kru\Kru03\SokonganNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\SokonganNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru03\SokonganNegeriController@update')->name('update');
        });
        //Keputusan Negeri - PPN/JPLS
        Route::group(['prefix' => 'keputusannegeri', 'as' => 'keputusannegeri.'], function () {
            Route::get('/', 'Kru\Kru03\KeputusanNegeriController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\KeputusanNegeriController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru03\KeputusanNegeriController@update')->name('update');
        });
        //Terimaan Bayaran - FA(D)
        Route::group(['prefix' => 'terimaanbayaran', 'as' => 'terimaanbayaran.'], function () {
            Route::get('/', 'Kru\Kru03\TerimaanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\TerimaanBayaranController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru03\TerimaanBayaranController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru03\TerimaanBayaranController@update')->name('update');
            Route::get('/{id}/createReceipt', 'Kru\Kru03\TerimaanBayaranController@createReceipt')->name('createReceipt');
            Route::post('/{id}/storeReceipt', 'Kru\Kru03\TerimaanBayaranController@storeReceipt')->name('storeReceipt');
        });
        //Pengesahan Bayaran - KDP
        Route::group(['prefix' => 'pengesahanbayaran', 'as' => 'pengesahanbayaran.'], function () {
            Route::get('/', 'Kru\Kru03\PengesahanBayaranController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\PengesahanBayaranController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru03\PengesahanBayaranController@showKru')->name('showKru');
            Route::post('/{id}/update', 'Kru\Kru03\PengesahanBayaranController@update')->name('update');
        });
        //Cetakan Kad - KDP
        Route::group(['prefix' => 'cetakankad', 'as' => 'cetakankad.'], function () {
            Route::get('/', 'Kru\Kru03\CetakanKadController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru03\CetakanKadController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru03\CetakanKadController@showKru')->name('showKru');
            Route::post('/{id}/checkPin', 'Kru\Kru03\CetakanKadController@checkPin')->name('checkPin');
            Route::get('/{id}/createSSD', 'Kru\Kru03\CetakanKadController@createSSD')->name('createSSD');
            Route::post('/{id}/updateSSD', 'Kru\Kru03\CetakanKadController@updateSSD')->name('updateSSD');
            Route::post('/{id}/updatePrinted', 'Kru\Kru03\CetakanKadController@updatePrinted')->name('updatePrinted');
            Route::get('/{id}/print', 'Kru\Kru03\CetakanKadController@print')->name('print');
            Route::post('/{id}/updateCompleted', 'Kru\Kru03\CetakanKadController@updateCompleted')->name('updateCompleted');
        });
    });

    //KRU04 - Pembatalan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)
    Route::group(['prefix' => 'pembatalankadpendaftarannelayan', 'as' => 'pembatalankadpendaftarannelayan.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru04\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru04\PermohonanController@show')->name('show');
            Route::get('/create', 'Kru\Kru04\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru04\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru04\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru04\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru04\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editE', 'Kru\Kru04\PermohonanController@editE')->name('editE');
            Route::get('/{id}/editEAddDoc', 'Kru\Kru04\PermohonanController@editEAddDoc')->name('editEAddDoc');
            Route::get('/{id}/editF', 'Kru\Kru04\PermohonanController@editF')->name('editF');
            Route::post('/{id}update', 'Kru\Kru04\PermohonanController@update')->name('update');
            Route::post('/{id}updateF', 'Kru\Kru04\PermohonanController@updateF')->name('updateF');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru04\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru04\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru04\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru04\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru04\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru04\KeputusanDaerahController@update')->name('update');
        });
    });

    //KRU05 - PERMOHONAN KEBENARAN PENGGUNAAN KRU BUKAN WARGANEGARA UNTUK BEKERJA DI ATAS VESEL PENANGKAPAN IKAN TEMPATAN
    Route::group(['prefix' => 'kebenaranpenggunaankrubukanwarganegara', 'as' => 'kebenaranpenggunaankrubukanwarganegara.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru05\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru05\PermohonanController@show')->name('show');

            Route::get('/create', 'Kru\Kru05\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru05\PermohonanController@store')->name('store');

            Route::get('/{id}/edit', 'Kru\Kru05\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru05\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru05\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editCAddKru', 'Kru\Kru05\PermohonanController@editCAddKru')->name('editCAddKru');
            Route::get('/{id}/editD', 'Kru\Kru05\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru05\PermohonanController@editE')->name('editE');

            Route::post('/{id}updateB', 'Kru\Kru05\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateCAddKru', 'Kru\Kru05\PermohonanController@updateCAddKru')->name('updateCAddKru');
            Route::delete('/{id}/deleteKru', 'Kru\Kru05\PermohonanController@deleteKru')->name('deleteKru');
            Route::post('/{id}updateD', 'Kru\Kru05\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru05\PermohonanController@updateE')->name('updateE');

            Route::get('{id}/permissionletter.pdf', 'Kru\Kru05\PermohonanController@exportPermissionLetter')->name('exportPermissionLetter');
            // Route::delete('/{id}', 'Kru\Kru05\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru05\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru05\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru05\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru05\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru05\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru05\KeputusanDaerahController@update')->name('update');
        });
        //Cetakan Surat - FA/KDP
        Route::group(['prefix' => 'cetakansurat', 'as' => 'cetakansurat.'], function () {
            Route::get('/', 'Kru\Kru05\CetakanSuratController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru05\CetakanSuratController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru05\CetakanSuratController@update')->name('update');
        });
    });

    //Kru06 - PERMOHONAN KEBENARAN PENGGUNAAN KRU BUKAN WARGANEGARA UNTUK BEKERJA DI ATAS VESEL PENANGKAPAN IKAN TEMPATAN
    Route::group(['prefix' => 'kelulusanpenggunaankrubukanwarganegara', 'as' => 'kelulusanpenggunaankrubukanwarganegara.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru06\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru06\PermohonanController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru06\PermohonanController@showKru')->name('showKru');
            Route::get('/create', 'Kru\Kru06\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru06\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru06\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru06\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru06\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editCAddKru', 'Kru\Kru06\PermohonanController@editCAddKru')->name('editCAddKru');
            Route::get('/{id}/editD', 'Kru\Kru06\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru06\PermohonanController@editE')->name('editE');
            Route::post('/{id}update', 'Kru\Kru06\PermohonanController@update')->name('update');
            Route::post('/{id}updateB', 'Kru\Kru06\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateC', 'Kru\Kru06\PermohonanController@updateC')->name('updateC');
            Route::post('/{id}updateCAddKru', 'Kru\Kru06\PermohonanController@updateCAddKru')->name('updateCAddKru');
            Route::delete('/{id}/deleteKru', 'Kru\Kru06\PermohonanController@deleteKru')->name('deleteKru');
            Route::post('/{id}updateD', 'Kru\Kru06\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru06\PermohonanController@updateE')->name('updateE');

            Route::get('{id}/approvalletter.pdf', 'Kru\Kru06\PermohonanController@exportApprovalLetter')->name('exportApprovalLetter');
            // Route::delete('/{id}', 'Kru\Kru06\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru06\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru06\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru06\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru06\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru06\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru06\KeputusanDaerahController@update')->name('update');
        });
    });

    //KRU07 - PERMOHONAN KEBENARAN PENGGUNAAN KRU BUKAN WARGANEGARA UNTUK BEKERJA DI ATAS VESEL PENANGKAPAN IKAN TEMPATAN
    Route::group(['prefix' => 'pembaharuanpenggunaankrubukanwarganegara', 'as' => 'pembaharuanpenggunaankrubukanwarganegara.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru07\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru07\PermohonanController@show')->name('show');

            Route::get('/create', 'Kru\Kru07\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru07\PermohonanController@store')->name('store');

            Route::get('/{id}/edit', 'Kru\Kru07\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru07\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru07\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editCAddKru', 'Kru\Kru07\PermohonanController@editCAddKru')->name('editCAddKru');
            Route::get('/{id}/editD', 'Kru\Kru07\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru07\PermohonanController@editE')->name('editE');

            Route::post('/{id}update', 'Kru\Kru07\PermohonanController@update')->name('update');
            Route::post('/{id}updateB', 'Kru\Kru07\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateC', 'Kru\Kru07\PermohonanController@updateC')->name('updateC');
            Route::post('/{id}updateCAddKru', 'Kru\Kru07\PermohonanController@updateCAddKru')->name('updateCAddKru');
            Route::delete('/{id}/deleteKru', 'Kru\Kru07\PermohonanController@deleteKru')->name('deleteKru');
            Route::post('/{id}updateD', 'Kru\Kru07\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru07\PermohonanController@updateE')->name('updateE');

            Route::get('{id}/permissionletter.pdf', 'Kru\Kru07\PermohonanController@exportPermissionLetter')->name('exportPermissionLetter');
            // Route::delete('/{id}', 'Kru\Kru07\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru07\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru07\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru07\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru07\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru07\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru07\KeputusanDaerahController@update')->name('update');
        });
        //Cetakan Surat - FA/KDP
        Route::group(['prefix' => 'cetakansurat', 'as' => 'cetakansurat.'], function () {
            Route::get('/', 'Kru\Kru07\CetakanSuratController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru07\CetakanSuratController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru07\CetakanSuratController@update')->name('update');
        });
    });

    //Kru08 - PERMOHONAN PEMBATALAN PENGGUNAAN KRU BUKAN WARGANEGARA UNTUK BEKERJA DI ATAS VESEL PENANGKAPAN IKAN TEMPATAN
    Route::group(['prefix' => 'pembatalanpenggunaankrubukanwarganegara', 'as' => 'pembatalanpenggunaankrubukanwarganegara.'], function () {
        //Permohonan - Pemohon
        Route::group(['prefix' => 'permohonan', 'as' => 'permohonan.'], function () {
            Route::get('/', 'Kru\Kru08\PermohonanController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru08\PermohonanController@show')->name('show');
            Route::get('/{id}/showKru', 'Kru\Kru08\PermohonanController@showKru')->name('showKru');
            Route::get('/create', 'Kru\Kru08\PermohonanController@create')->name('create');
            Route::post('/store', 'Kru\Kru08\PermohonanController@store')->name('store');
            Route::get('/{id}/edit', 'Kru\Kru08\PermohonanController@edit')->name('edit');
            Route::get('/{id}/editB', 'Kru\Kru08\PermohonanController@editB')->name('editB');
            Route::get('/{id}/editC', 'Kru\Kru08\PermohonanController@editC')->name('editC');
            Route::get('/{id}/editCAddKru', 'Kru\Kru08\PermohonanController@editCAddKru')->name('editCAddKru');
            Route::get('/{id}/editD', 'Kru\Kru08\PermohonanController@editD')->name('editD');
            Route::get('/{id}/editE', 'Kru\Kru08\PermohonanController@editE')->name('editE');
            Route::post('/{id}update', 'Kru\Kru08\PermohonanController@update')->name('update');
            Route::post('/{id}updateB', 'Kru\Kru08\PermohonanController@updateB')->name('updateB');
            Route::post('/{id}updateC', 'Kru\Kru08\PermohonanController@updateC')->name('updateC');
            Route::post('/{id}updateCAddKru', 'Kru\Kru08\PermohonanController@updateCAddKru')->name('updateCAddKru');
            Route::delete('/{id}/deleteKru', 'Kru\Kru08\PermohonanController@deleteKru')->name('deleteKru');
            Route::post('/{id}updateD', 'Kru\Kru08\PermohonanController@updateD')->name('updateD');
            Route::post('/{id}updateE', 'Kru\Kru08\PermohonanController@updateE')->name('updateE');

            Route::get('{id}/permissionletter.pdf', 'Kru\Kru08\PermohonanController@exportPermissionLetter')->name('exportPermissionLetter');
            // Route::delete('/{id}', 'Kru\Kru08\PermohonanController@destroy')->name('delete');
        });
        //Semakan Daerah - FA(D)
        Route::group(['prefix' => 'semakandaerah', 'as' => 'semakandaerah.'], function () {
            Route::get('/', 'Kru\Kru08\SemakanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru08\SemakanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru08\SemakanDaerahController@update')->name('update');
        });
        //Keputusan Daerah - KDP
        Route::group(['prefix' => 'keputusandaerah', 'as' => 'keputusandaerah.'], function () {
            Route::get('/', 'Kru\Kru08\KeputusanDaerahController@index')->name('index');
            Route::get('/{id}/show', 'Kru\Kru08\KeputusanDaerahController@show')->name('show');
            Route::post('/{id}/update', 'Kru\Kru08\KeputusanDaerahController@update')->name('update');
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
>>>>>>> testerebi/pali_MS04&MS05_2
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

<<<<<<< HEAD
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
=======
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
>>>>>>> testerebi/pali_MS04&MS05_2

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
        Route::get('/amendment', 'AppealController@listApplicationsForAmendment')->name('amendment');
        Route::get('/{id}/update', 'ApplicationController@update')->name('update');
        //Borang Permohonan Routes
        Route::get('/borang-permohonan', 'ApplicationController@otherApplications')->name('borangpermohonan');
            
            // Add the new route for lanjutan tempoh
            Route::get('/lanjutan-tempoh', 'ApplicationController@lanjutanTempohIndex')->name('lanjutan-tempoh.index');
            Route::post('/lanjutan-tempoh', 'ApplicationController@lanjutanTempohStore')->name('lanjutan-tempoh.store');
            Route::post('/application/lanjutan-tempoh/perakuan', 'ApplicationController@lanjutanTempohPerakuanStore')->name('application.lanjutan-tempoh.perakuan.store');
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

        // Faris - Jeti Pangkalan
        Route::group(['prefix' => 'jetty-base', 'as' => 'jetty-base.'], function () {
            Route::get('/', 'MasterData\JettyBaseController@index')->name('index');
            Route::get('/create', 'MasterData\JettyBaseController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\JettyBaseController@getDistricts')->name('getDistricts');
            Route::get('/getParliaments/{state_id}', 'MasterData\JettyBaseController@getParliaments')->name('getParliaments');
            Route::get('/getDuns/{parliament_id}', 'MasterData\JettyBaseController@getDuns')->name('getDuns');
            Route::post('/store', 'MasterData\JettyBaseController@store')->name('store');
        });

        // Faris - Sungai jeti
        Route::group(['prefix' => 'river-lake', 'as' => 'river-lake.'], function () {
            Route::get('/', 'MasterData\RiverLakeController@index')->name('index');
            Route::get('/create', 'MasterData\RiverLakeController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\RiverLakeController@getDistricts')->name('getDistricts');
            Route::post('/store', 'MasterData\RiverLakeController@store')->name('store');
        });

        // Faris - Pejabat perikanan
        Route::group(['prefix' => 'fisheries-office', 'as' => 'fisheries-office.'], function () {
            Route::get('/', 'MasterData\FisherisOfficeController@index')->name('index');
            Route::get('/create', 'MasterData\FisherisOfficeController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\FisherisOfficeController@getDistricts')->name('getDistricts');
            Route::post('/store', 'MasterData\FisherisOfficeController@store')->name('store');
            // Route::get('/{id}/edit', 'MasterData\RiverLakeController@edit')->name('edit');
            // Route::post('/{id}/update', 'MasterData\RiverLakeController@update')->name('update');
            // Route::delete('/{id}', 'MasterData\RiverLakeController@destroy')->name('delete');
        });

        Route::get('/{slug}', 'CodeMasterController@index')->name('index');
        Route::get('/{slug}/add', 'CodeMasterController@create')->name('add');
        Route::post('/{slug}', 'CodeMasterController@store')->name('store');
        Route::get('/{slug}/{id}/edit', 'CodeMasterController@edit')->name('edit');
        Route::put('/{slug}/{id}', 'CodeMasterController@update')->name('update');
        Route::delete('/{slug}/{id}', 'CodeMasterController@destroy')->name('delete');
    });

    //tempvessel
    Route::group(['prefix' => 'tempvessel', 'as' => 'tempvessel.'], function () {
        Route::get('/', 'TempVesselController@index')->name('index');
        Route::get('/add', 'TempVesselController@create')->name('create');
        Route::post('/', 'TempVesselController@store')->name('store');
        Route::get('/{id}/edit', 'TempVesselController@edit')->name('edit');
        Route::post('/{id}/update', 'TempVesselController@update')->name('update');
        Route::delete('/{id}', 'TempVesselController@destroy')->name('delete');
    });


    //landinghelper
    Route::group(['prefix' => 'landinghelper', 'as' => 'landinghelper.'], function () {
        Route::get('/{id}/previewDoc', [LandingHelperController::class, 'previewDoc'])->name('previewDoc');
        Route::delete('/{id}/deleteDoc', [LandingHelperController::class, 'deleteDoc'])->name('deleteDoc');
        //exports
        Route::get('/{userId}/{year}/{month}/exportExcel', [LandingHelperController::class, 'exportExcelMonthlyDeclaration'])->name('exportExcel');
    });

    // Irfan pengishtiharan pendaratan
    Route::group(['prefix' => 'landingdeclaration', 'as' => 'landingdeclaration.'], function () {
        Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationController@showWeek')->name('showWeek');

            Route::get('/create', 'LandingDeclaration\ApplicationController@create')->name('create');
            Route::post('/store', 'LandingDeclaration\ApplicationController@store')->name('store');

            Route::get('/{id}/edit', 'LandingDeclaration\ApplicationController@edit')->name('edit');
            Route::get('/{id}/editB', 'LandingDeclaration\ApplicationController@editB')->name('editB');
            Route::get('/{id}/editC', 'LandingDeclaration\ApplicationController@editC')->name('editC');
            Route::get('/{id}/editD', 'LandingDeclaration\ApplicationController@editD')->name('editD');
            Route::get('/{id}/editE', 'LandingDeclaration\ApplicationController@editE')->name('editE');
            Route::get('/{id}/editF', 'LandingDeclaration\ApplicationController@editF')->name('editF');

            Route::get('/{id}/editWeek', 'LandingDeclaration\ApplicationController@editWeek')->name('editWeek');
            Route::get('/{id}/editWeekAddActivity', 'LandingDeclaration\ApplicationController@editWeekAddActivity')->name('editWeekAddActivity');
            Route::get('/{id}/editWeekEditActivity', 'LandingDeclaration\ApplicationController@editWeekEditActivity')->name('editWeekEditActivity');

            Route::get('/{id}/editWeekB', 'LandingDeclaration\ApplicationController@editWeekB')->name('editWeekB');
            Route::get('/{id}/editWeekBAddSpecies', 'LandingDeclaration\ApplicationController@editWeekBAddSpecies')->name('editWeekBAddSpecies');
            Route::get('/{id}/editWeekBEditSpecies', 'LandingDeclaration\ApplicationController@editWeekBEditSpecies')->name('editWeekBEditSpecies');

            Route::get('/{id}/editWeekC', 'LandingDeclaration\ApplicationController@editWeekC')->name('editWeekC');

            Route::post('/{id}/updateC', 'LandingDeclaration\ApplicationController@updateC')->name('updateC');
            Route::post('/{id}/updateD', 'LandingDeclaration\ApplicationController@updateD')->name('updateD');
            Route::post('/{id}/updateF', 'LandingDeclaration\ApplicationController@updateF')->name('updateF');

            Route::post('/{id}/updateWeekAdd', 'LandingDeclaration\ApplicationController@updateWeekAdd')->name('updateWeekAdd');
            Route::post('/{id}/updateWeekEditActivity', 'LandingDeclaration\ApplicationController@updateWeekEditActivity')->name('updateWeekEditActivity');
            Route::delete('/{id}/deleteActivity', 'LandingDeclaration\ApplicationController@deleteActivity')->name('deleteActivity');

            Route::post('/{id}/updateWeekBAdd', 'LandingDeclaration\ApplicationController@updateWeekBAdd')->name('updateWeekBAdd');
            Route::post('/{id}/updateWeekBEditSpecies', 'LandingDeclaration\ApplicationController@updateWeekBEditSpecies')->name('updateWeekBEditSpecies');
            Route::delete('/{id}/deleteSpecies', 'LandingDeclaration\ApplicationController@deleteSpecies')->name('deleteSpecies');

            Route::post('/{id}/updateWeekC', 'LandingDeclaration\ApplicationController@updateWeekC')->name('updateWeekC');
        });
        // Sokong & Ulasan (KDP)
        Route::group(['prefix' => 'check', 'as' => 'check.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationCheckController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationCheckController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationCheckController@showWeek')->name('showWeek');
            Route::post('/{id}/update', 'LandingDeclaration\ApplicationCheckController@update')->name('update');
        });
        // Jana nama (FA Negeri)
        Route::group(['prefix' => 'confirmation', 'as' => 'confirmation.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationConfirmationController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationConfirmationController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationConfirmationController@showWeek')->name('showWeek');
            Route::post('/{id}/update', 'LandingDeclaration\ApplicationConfirmationController@update')->name('update');
        });
    });

    //subsistenceallowancehelper
    Route::group(['prefix' => 'subsistenceallowancehelper', 'as' => 'subsistenceallowancehelper.'], function () {
        // Route::get('/{id}/previewDoc', [SubAllowanceHelperController::class, 'previewDoc'])->name('previewDoc');
        Route::delete('/{id}/deleteDoc', [SubAllowanceHelperController::class, 'deleteDoc'])->name('deleteDoc');
        Route::post('/getLandingSummary', [SubAllowanceHelperController::class, 'getLandingSummary'])->name('getLandingSummary');
    });

    // Arifah 05022025 - Elaun Sara Nelayan
    Route::group(['prefix' => 'subsistence-allowance', 'as' => 'subsistence-allowance.'], function () {
        Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceController@show')->name('show');

            //create
            Route::get('/create', 'SubsistenceAllowance\SubAllowanceController@create')->name('create');
            //store create
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceController@store')->name('store');

            //edit
            Route::get('/{id}/editformdetails', 'SubsistenceAllowance\SubAllowanceController@editformdetails')->name('editformdetails');
            Route::get('{id?}/formworking', 'SubsistenceAllowance\SubAllowanceController@formwork')->name('formwork');
            Route::get('{id?}/formdependents', 'SubsistenceAllowance\SubAllowanceController@formdependent')->name('formdependent');
            Route::get('{id?}/formeducation', 'SubsistenceAllowance\SubAllowanceController@formeducation')->name('formeducation');
            Route::get('{id?}/formdoc', 'SubsistenceAllowance\SubAllowanceController@formdoc')->name('formdoc');
            Route::get('{id?}/formdeclaration', 'SubsistenceAllowance\SubAllowanceController@formdeclaration')->name('formdeclaration');

            //store edit
            Route::post('/updateform', 'SubsistenceAllowance\SubAllowanceController@updateform')->name('updateform');
            Route::post('/storeWork', 'SubsistenceAllowance\SubAllowanceController@storeWork')->name('storeWork');
            Route::post('/storeDependent', 'SubsistenceAllowance\SubAllowanceController@storeDependent')->name('storeDependent');
            Route::post('/storeEducation', 'SubsistenceAllowance\SubAllowanceController@storeEducation')->name('storeEducation');
            Route::post('/storeDoc', 'SubsistenceAllowance\SubAllowanceController@storeDoc')->name('storeDoc');
            Route::post('/storeDeclaration', 'SubsistenceAllowance\SubAllowanceController@storeDeclaration')->name('storeDeclaration');
        });

        //Form
        Route::get('/{id}/downloadDoc', 'SubsistenceAllowance\SubAllowanceController@downloadDoc')->name('downloadDoc');
        Route::get('/{id}/downloadDocApp', 'SubsistenceAllowance\SubAllowanceController@downloadDocApp')->name('downloadDocApp');

        Route::get('/formdetails_appeal', 'SubsistenceAllowance\SubAllowanceController@formdetails_appeal')->name('formdetails_appeal');
        Route::post('/store_appeal', 'SubsistenceAllowance\SubAllowanceController@store_appeal')->name('store_appeal');

        Route::group(['prefix' => 'list-application', 'as' => 'list-application.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceListController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceListController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceListController@store')->name('store');
        });

        Route::group(['prefix' => 'kdp-review', 'as' => 'kdp-review.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceCheckedController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceCheckedController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceCheckedController@store')->name('store');
        });

        Route::group(['prefix' => 'generate-name-state', 'as' => 'generate-name-state.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceGenerateNameController@index')->name('index');
            Route::get('/list-name', 'SubsistenceAllowance\SubAllowanceGenerateNameController@listName')->name('listName');
            Route::post('/storeJana', 'SubsistenceAllowance\SubAllowanceGenerateNameController@storeJana')->name('storeJana');

            Route::get('/{id}/edit', 'SubsistenceAllowance\SubAllowanceGenerateNameController@edit')->name('edit');
            Route::delete('/{id}/destroy', 'SubsistenceAllowance\SubAllowanceGenerateNameController@destroy')->name('destroy');

            Route::get('/{id}/generate-listname-pdf', 'SubsistenceAllowance\SubAllowanceGenerateNameController@generateListNamePDF')->name('generateListNamePDF');
            Route::post('/verifyListName', 'SubsistenceAllowance\SubAllowanceGenerateNameController@verifyListName')->name('verifyListName');
            Route::post('/{id}/storeListName', 'SubsistenceAllowance\SubAllowanceGenerateNameController@storeListName')->name('storeListName');
        });

        Route::group(['prefix' => 'generate-name-hq', 'as' => 'generate-name-hq.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@index')->name('index');
            Route::get('/{id}/edit', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@edit')->name('edit');

            Route::get('/{id}/generate-listname-hq-pdf', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@generateListNameHqPDF')->name('generateListNameHqPDF');
            Route::post('/verifyHq', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@verifyHq')->name('verifyHq');
            Route::post('/{id}/storeListName', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@storeListName')->name('storeListName');
        });
    });
    
    Route::prefix('appeals')->name('appeals.')->group(function () {
        Route::get('/create', [AppealController::class, 'create'])->name('create');
        Route::post('/store', [AppealController::class, 'store'])->name('store');
        Route::get('/{id}/status', [AppealController::class, 'status'])->name('status');
        Route::get('/summary', [AppealController::class, 'summary'])->name('summary');
            
            // Borang Permohonan Butiran route
            Route::get('/borang-permohonan-butiran', [AppealController::class, 'showBorangPermohonanButiran'])->name('borang_permohonan_butiran');
            
            // Amendment routes
            Route::get('/amendment', [AppealController::class, 'listApplicationsForAmendment'])->name('amendment');
            Route::get('/amendment-list-partial', [AppealController::class, 'amendmentListPartial'])->name('amendment_list_partial');
            
            // Form submission routes
            Route::post('/save-butiran', [AppealController::class, 'saveButiran'])->name('saveButiran');
            Route::post('/save-dokumen', [AppealController::class, 'saveDokumen'])->name('saveDokumen');
            Route::post('/save-perakuan', [AppealController::class, 'savePerakuan'])->name('savePerakuan');
            Route::post('/save-draft', [AppealController::class, 'saveDraft'])->name('saveDraft');
        
        // Review Routes for PPL, KCL, PK
        
        Route::get('/ppl-review/{id}', [AppealController::class, 'pplReview'])->name('ppl_review');
        Route::post('/ppl-submit/{id}', [AppealController::class, 'pplSubmit'])->name('ppl_submit');

        Route::get('/kcl-review/{id}', [AppealController::class, 'kclReview'])->name('kcl_review');
        Route::post('/kcl-submit/{id}', [AppealController::class, 'kclSubmit'])->name('kcl_submit');

        Route::get('/pk-review/{id}', [AppealController::class, 'pkReview'])->name('pk_review');
        Route::post('/pk-submit/{id}', [AppealController::class, 'pkSubmit'])->name('pk_submit');
            
            // Role review redirect route
            Route::get('/role-review/{id}', [AppealController::class, 'redirectToRoleReview'])->name('role_review');
            
            // Show route
            Route::get('/{id}', [AppealController::class, 'show'])->name('show');
        
        // Test route
        Route::get('/test', function() { return 'Appeals routes are working!'; })->name('test');
    });
    
    // Arifah 12032025 - Pembaharuan ESH
    Route::group(['prefix' => 'subsistence-allowance-renewal', 'as' => 'subsistence-allowance-renewal.'], function () {
        Route::get('/application-renewal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@form')->name('form');

        //Form
        Route::get('/formdetails', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdetails')->name('formdetails');
        Route::get('{id?}/formworking', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formwork')->name('formwork');
        Route::get('{id?}/formdependents', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdependent')->name('formdependent');
        Route::get('{id?}/formeducation', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formeducation')->name('formeducation');
        Route::get('{id?}/formdoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdoc')->name('formdoc');
        Route::get('{id?}/formdeclaration', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdeclaration')->name('formdeclaration');

        Route::get('/{id}/editformdetails', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@editformdetails')->name('editformdetails');

        Route::post('/store', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@store')->name('store');
        Route::post('/storeWork', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeWork')->name('storeWork');
        Route::post('/storeDependent', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDependent')->name('storeDependent');
        Route::post('/storeEducation', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeEducation')->name('storeEducation');
        Route::post('/storeDoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDoc')->name('storeDoc');
        Route::post('/storeDeclaration', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDeclaration')->name('storeDeclaration');
        Route::post('/updateform', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@updateform')->name('updateform');

        Route::get('/formdetails_appeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdetails_appeal')->name('formdetails_appeal');
        Route::post('/store_appeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@store_appeal')->name('store_appeal');

        Route::get('/{id}/showformdetails', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformdetails')->name('showformdetails');
        Route::get('{id?}/showformworking', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformwork')->name('showformwork');
        Route::get('{id?}/showformdependents', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformdependent')->name('showformdependent');
        Route::get('{id?}/showformeducation', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformeducation')->name('showformeducation');
        Route::get('{id?}/showformdoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformdoc')->name('showformdoc');
        Route::get('{id?}/showformdeclaration', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@showformdeclaration')->name('showformdeclaration');

        //Senarai Permohonan
        Route::get('/list-renewal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@formlistApp')->name('formlistApp');

        Route::get('/{id}/details', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@details')->name('details');
        Route::get('/{id}/details-work', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailswork')->name('detailswork');
        Route::get('/{id}/details-dependent', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailsdependent')->name('detailsdependent');
        Route::get('/{id}/details-education', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailseducation')->name('detailseducation');
        Route::get('/{id}/details-doc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailsdoc')->name('detailsdoc');
        Route::get('/{id}/details-status', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailsStatus')->name('detailsStatus');
        Route::get('/{id}/details-check', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@detailscheck')->name('detailscheck');

        Route::post('/verifyDoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@verifyDoc')->name('verifyDoc');
        Route::post('/storeCheck', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@storeCheck')->name('storeCheck');

        //Semakan KDP
        Route::get('/supported-renewal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@formlist')->name('formlist');

        Route::get('/{id}/kdp-details', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetails')->name('kdpdetails');
        Route::get('/{id}/kdp-details-work', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailswork')->name('kdpdetailswork');
        Route::get('/{id}/kdp-details-dependent', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailsdependent')->name('kdpdetailsdependent');
        Route::get('/{id}/kdp-details-education', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailseducation')->name('kdpdetailseducation');
        Route::get('/{id}/kdp-details-doc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailsdoc')->name('kdpdetailsdoc');
        Route::get('/{id}/kdp-details-fault', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailsfault')->name('kdpdetailsfault');
        Route::get('/{id}/kdp-details-status', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailsStatus')->name('kdpdetailsStatus');
        Route::get('/{id}/kdp-details-check', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@kdpdetailscheck')->name('kdpdetailscheck');

        Route::post('/storeSupport', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@storeSupport')->name('storeSupport');
        Route::post('/verifyDockdp', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@verifyDockdp')->name('verifyDockdp');

        //Jana Nama Negeri
        Route::get('/generate-name-state', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@index')->name('index');
        Route::get('/{id}/generate-name-state-edit', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@edit')->name('edit');
        Route::get('/list-name-renewal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@listNameRenewal')->name('listNameRenewal');

        Route::post('/storeJana', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@storeJana')->name('storeJana');
        Route::delete('/{id}/destroy', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@destroy')->name('destroy');
        Route::get('/{id}/generate-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@generatePDF')->name('generate.pdf');
        Route::get('/{id}/generate-listname-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@generateListNamePDF')->name('generate.listname.pdf');
        Route::post('/verifyListName', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@verifyListName')->name('verifyListName');
        Route::post('/{id}/storeListName', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@storeListName')->name('storeListName');

        //Jana Nama HQ
        Route::get('/generate-name-hq', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@listhq')->name('listhq');
        Route::get('/{id}/generate-name-hq-edit', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@edithq')->name('edithq');
        Route::post('/verifyHq', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@verifyHq')->name('verifyHq');
        Route::get('/{id}/generatehq-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@generateHqPDF')->name('generate.hq.pdf');
        Route::get('/{id}/generate-listname-hq-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@generateListNameHqPDF')->name('generate.listname.hq.pdf');
    });

    //----------------Irfan-ESH03--------------
    Route::group(['prefix' => 'subsistenceallowancepayment', 'as' => 'subsistenceallowancepayment.'], function () {

        Route::group(['prefix' => 'generatenamedistrict', 'as' => 'generatenamedistrict.'], function () {
            Route::get('/', [SubPayGenerateNameController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameController::class, 'show'])->name('show');

            Route::get('/create', [SubPayGenerateNameController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateNameController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'supportdistrict', 'as' => 'supportdistrict.'], function () {
            Route::get('/', [SubPaySupportDistrictController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPaySupportDistrictController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPaySupportDistrictController::class, 'create'])->name('create');
            Route::post('/store', [SubPaySupportDistrictController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPaySupportDistrictController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPaySupportDistrictController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPaySupportDistrictController::class, 'destroy'])->name('destroy');

            Route::post('/verifyListName', [SubPaySupportDistrictController::class, 'verifyListName'])->name('verifyListName');
        });

        Route::group(['prefix' => 'generatenamestate', 'as' => 'generatenamestate.'], function () {
            Route::get('/', [SubPayGenerateNameStateController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameStateController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateNameStateController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameStateController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameStateController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameStateController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateNameStateController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'approvalstate', 'as' => 'approvalstate.'], function () {
            Route::get('/', [SubPayApprovalStateController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayApprovalStateController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayApprovalStateController::class, 'create'])->name('create');
            Route::post('/store', [SubPayApprovalStateController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayApprovalStateController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayApprovalStateController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayApprovalStateController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'generatenamehq', 'as' => 'generatenamehq.'], function () {
            Route::get('/', [SubPayGenerateNameHqController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameHqController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateNameHqController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameHqController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameHqController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameHqController::class, 'storeListName'])->name('storeListName');
            Route::get('/{id}/print', [SubPayGenerateNameHqController::class, 'print'])->name('print');

            Route::delete('{id}/destroy', [SubPayGenerateNameHqController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'generateallocation', 'as' => 'generateallocation.'], function () {
            Route::get('/', [SubPayGenerateAllocationController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateAllocationController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateAllocationController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateAllocationController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateAllocationController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateAllocationController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateAllocationController::class, 'destroy'])->name('destroy');
        });
    });

    // Qistina 13/3 - Permohonan Lucut Hak
    Route::group(['prefix' => 'confiscation', 'as' => 'confiscation.'], function () {
        Route::group(['prefix' => 'helper', 'as' => 'helper.'], function () {
            Route::get('/{id}/downloadDoc', 'Confiscation\ConfiscationHelperController@downloadDoc')->name('downloadDoc');
        });
        // Kemaskini & Ulasan (FA Daerah)
        Route::group(['prefix' => 'update-application', 'as' => 'update-application.'], function () {
            Route::get('/', 'Confiscation\ApplicationUpdateController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\ApplicationUpdateController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\ApplicationUpdateController@update')->name('update');
        });
        // Sokong & Ulasan (KDP)
        Route::group(['prefix' => 'support-application', 'as' => 'support-application.'], function () {
            Route::get('/', 'Confiscation\ApplicationSupportController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\ApplicationSupportController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\ApplicationSupportController@update')->name('update');
        });
        // Jana nama (FA Negeri)
        Route::group(['prefix' => 'name-list', 'as' => 'name-list.'], function () {
            Route::get('/', 'Confiscation\GenerateNameController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\GenerateNameController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\GenerateNameController@update')->name('update');
        });
    });

    //ikin - watikah_pelantikan
    Route::group(['prefix' => 'appointment', 'as' => 'appointment.'], function () {

        //Kemasukan watikah pelantikan
        Route::group(['prefix' => 'search', 'as' => 'search.'], function () {
            Route::get('/', 'Systems\AppointmentController@index')->name('index');
            Route::get('/create', 'Systems\AppointmentController@create')->name('create');
            Route::post('/store', 'Systems\AppointmentController@store')->name('store');
            Route::get('/{id}/edit2', 'Systems\AppointmentController@edit2')->name('edit2');
            Route::get('/{id}/edit3', 'Systems\AppointmentController@edit3')->name('edit3');
            Route::get('/{id}/view', 'Systems\AppointmentController@view')->name('view');
            Route::post('/{id}/update', 'Systems\AppointmentController@update')->name('update');
            Route::post('/{id}/updateappt', 'Systems\AppointmentController@updateappt')->name('updateappt');
            Route::delete('/{id}', 'Systems\AppointmentController@destroy')->name('delete');
        });

        //Kelulusan watikah pelantikan
        Route::group(['prefix' => 'approval', 'as' => 'approval.'], function () {
            Route::get('/', 'Systems\AppointmentApproveController@indexapprove')->name('indexapprove');
            Route::get('/create', 'Systems\AppointmentApproveController@create')->name('create');
            Route::post('/store', 'Systems\AppointmentApproveController@store')->name('store');
            Route::get('/{id}/edit', 'Systems\AppointmentApproveController@edit')->name('edit');
            Route::get('/{id}/editApprove', 'Systems\AppointmentApproveController@editApprove')->name('editApprove');
            Route::get('/{id}/editApprove2', 'Systems\AppointmentApproveController@edit2Approve')->name('edit2Approve');
            Route::get('/{id}/appointments.approval.pdf', 'Systems\AppointmentApproveController@exportPdf')->name('appointments.approval.export.pdf');
            Route::get('/{id}/editReject', 'Systems\AppointmentApproveController@editReject')->name('editReject');
            Route::post('/{id}update', 'Systems\AppointmentApproveController@update')->name('update');
            Route::post('/{id}updateApprove', 'Systems\AppointmentApproveController@updateApprove')->name('updateApprove');
            Route::post('/{id}updateReject', 'Systems\AppointmentApproveController@updateReject')->name('updateReject');
            Route::delete('/{id}', 'Systems\AppointmentApproveController@destroy')->name('delete');
            Route::get('/{id}/downloadDoc', 'Systems\AppointmentApproveController@downloadDoc')->name('downloadDoc');
            Route::get('/{id}/letterDownloadDoc', 'Systems\AppointmentApproveController@letterDownloadDoc')->name('letterDownloadDoc');
        });

        //Download watikah pelantikan
        Route::group(['prefix' => 'download', 'as' => 'download.'], function () {
            Route::get('/', 'Systems\AppointmentDownloadController@index')->name('index');
            Route::get('/appointments.download.pdf', 'Systems\AppointmentDownloadController@exportPdf')->name('appointments.download.export.pdf');
            Route::get('/{id}/downloadDoc', 'Systems\AppointmentDownloadController@downloadDoc')->name('downloadDoc');
        });
    });

    // FARIS ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

    // Permohonan Lesen Baharu
    Route::group(['prefix' => 'lesenBaharu', 'as' => 'lesenBaharu.'], function () {

        Route::group(['prefix' => 'permohonan-01', 'as' => 'permohonan-01.'], function () {

            Route::get('/', [lesenBaharu\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [lesenBaharu\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [lesenBaharu\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-4', [lesenBaharu\permohonanController::class, 'store_tab4'])->name('store_tab4');
            Route::post('/store_tab-5', [lesenBaharu\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::post('/store_tab-6', [lesenBaharu\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::get('/print_application', [lesenBaharu\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [lesenBaharu\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [lesenBaharu\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [lesenBaharu\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [lesenBaharu\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [lesenBaharu\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submit-negative-feedback', [lesenBaharu\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-01', 'as' => 'semakanDokumen-01.'], function () {

            Route::get('/', [lesenBaharu\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-01', 'as' => 'pindaLpi-01.'], function () {

            Route::get('/', [lesenBaharu\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-01', 'as' => 'laporanLpi-01.'], function () {

            Route::get('/', [lesenBaharu\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [lesenBaharu\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [lesenBaharu\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [lesenBaharu\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [lesenBaharu\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [lesenBaharu\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [lesenBaharu\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'sokonganUlasan-01', 'as' => 'sokonganUlasan-01.'], function () {

            Route::get('/', [lesenBaharu\sokonganUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\sokonganUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\sokonganUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\sokonganUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\sokonganUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\sokonganUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\sokonganUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\sokonganUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasan-01', 'as' => 'semakanUlasan-01.'], function () {

            Route::get('/', [lesenBaharu\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\semakanUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-01', 'as' => 'sokonganUlasan-1-01.'], function () {

            Route::get('/', [lesenBaharu\sokonganUlasan2Controller::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\sokonganUlasan2Controller::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\sokonganUlasan2Controller::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\sokonganUlasan2Controller::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\sokonganUlasan2Controller::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\sokonganUlasan2Controller::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\sokonganUlasan2Controller::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\sokonganUlasan2Controller::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'keputusan-01', 'as' => 'keputusan-01.'], function () {

            Route::get('/', [lesenBaharu\keputusanController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\keputusanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-01', 'as' => 'resitBayaran-01.'], function () {

            Route::get('/', [lesenBaharu\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\resitPembayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [lesenBaharu\resitPembayaranController::class, 'submit'])->name('submit');
        });

        Route::group(['prefix' => 'semakanBayaran-01', 'as' => 'semakanBayaran-01.'], function () {
                

            Route::get('/', [lesenBaharu\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\semakanBayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-01', 'as' => 'cetakLesen-01.'], function () {

            Route::get('/', [lesenBaharu\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\cetakLesenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenBaharu\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/pin_check/{id}', [lesenBaharu\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });
    });

    // 

    Route::group(['prefix' => 'lesenTahunan', 'as' => 'lesenTahunan.'], function () {

        Route::group(['prefix' => 'permohonan-02', 'as' => 'permohonan-02.'], function () {

            Route::get('/', [lesenTahunan\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [lesenTahunan\permohonanController::class, 'create'])->name('create');
            Route::get('/store', [lesenTahunan\permohonanController::class, 'store'])->name('store');
            Route::get('/print_application', [lesenTahunan\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [lesenTahunan\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [lesenTahunan\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [lesenTahunan\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [lesenTahunan\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [lesenTahunan\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [lesenTahunan\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-02', 'as' => 'semakanDokumen-02.'], function () {

            Route::get('/', [lesenTahunan\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-02', 'as' => 'pindaLpi-02.'], function () {

            Route::get('/', [lesenTahunan\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-02', 'as' => 'laporanLpi-02.'], function () {
            Route::get('/', [lesenTahunan\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [lesenTahunan\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [lesenTahunan\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [lesenTahunan\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [lesenTahunan\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [lesenTahunan\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        // Keputusan
        Route::group(['prefix' => 'keputusan-02', 'as' => 'keputusan-02.'], function () {

            Route::get('/', [lesenTahunan\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\keputusanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-02', 'as' => 'resitBayaran-02.'], function () {

            Route::get('/', [lesenTahunan\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\resitPembayaranController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\resitPembayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-reciept', [lesenTahunan\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaran-02', 'as' => 'semakanBayaran-02.'], function () {

            Route::get('/', [lesenTahunan\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanBayaranController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\semakanBayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\semakanBayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-reciept', [lesenTahunan\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-02', 'as' => 'cetakLesen-02.'], function () {

            Route::get('/', [lesenTahunan\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenTahunan\cetakLesenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [lesenTahunan\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenTahunan\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/pin_check/{id}', [lesenTahunan\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'sokonganUlasanR-02', 'as' => 'sokonganUlasanR-02.'], function () {

            Route::get('/', [lesenTahunan\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\sokonganUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\sokonganUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasanR-02', 'as' => 'semakanUlasanR-02.'], function () {

            Route::get('/', [lesenTahunan\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\semakanUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        // Keputusan
        Route::group(['prefix' => 'keputusanR-02', 'as' => 'keputusanR-02.'], function () {

            Route::get('/', [lesenTahunan\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\keputusanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\keputusanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });
    });

    // 

    Route::group(['prefix' => 'pindahPangkalan', 'as' => 'pindahPangkalan.'], function () {

        Route::group(['prefix' => 'permohonan-03', 'as' => 'permohonan-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\pindahPangkalan\permohonanController@create')->name('create');
            Route::get('/create2', 'NelayanDarat\pindahPangkalan\permohonanController@create2')->name('create2');
            Route::post('/store', 'NelayanDarat\pindahPangkalan\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\pindahPangkalan\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab3', 'NelayanDarat\pindahPangkalan\permohonanController@store_tab3')->name('store_tab3');
            Route::post('/store_tab6', 'NelayanDarat\pindahPangkalan\permohonanController@store_tab6')->name('store_tab6');
            Route::get('/{id}/negativeFeedback', 'NelayanDarat\pindahPangkalan\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/{id}/appealFeedback', 'NelayanDarat\pindahPangkalan\permohonanController@appealFeedback')->name('appealFeedback');

            Route::get('/viewEquipmentFile', 'NelayanDarat\pindahPangkalan\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\permohonanController@viewDocument')->name('viewDocument');

            Route::get('/get-districts/{stateId}', 'NelayanDarat\pindahPangkalan\permohonanController@getDistricts')->name('getDistricts');
            Route::get('/get-jetty-river/{districtId}', 'NelayanDarat\pindahPangkalan\permohonanController@getJettyAndRiver')->name('getJettyAndRiver');
        });

        Route::group(['prefix' => 'semakanDokumen-03', 'as' => 'semakanDokumen-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\semakanDokumenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        // //Pinda LPI
        Route::group(['prefix' => 'pindaLpi-03', 'as' => 'pindaLpi-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\pindaTarikhController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        // Laporan LPI
        Route::group(['prefix' => 'laporanLpi-03', 'as' => 'laporanLpi-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\pindahPangkalan\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\pindahPangkalan\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\pindahPangkalan\laporanLpiController@viewEquipmentFile')->name('viewEquipmentFile');
        });

        Route::group(['prefix' => 'sokonganUlasan-03', 'as' => 'sokonganUlasan-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'semakanUlasan-03', 'as' => 'semakanUlasan-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\semakanUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\semakanUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\semakanUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\semakanUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\pindahPangkalan\semakanUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\semakanUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\semakanUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\semakanUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-03', 'as' => 'sokonganUlasan-1-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\sokonganUlasan2Controller@viewFaultDocument')->name('viewFaultDocument');
        });
        // Keputusan
        Route::group(['prefix' => 'keputusan-03', 'as' => 'keputusan-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\keputusanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\pindahPangkalan\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaran-03', 'as' => 'resitBayaran-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\resitPembayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\resitPembayaranController@store')->name('store');
            Route::post('/saveReceiptData/{application}', 'NelayanDarat\pindahPangkalan\resitPembayaranController@saveReceiptData')->name('saveReceiptData');
            Route::post('/submit/{id}', 'NelayanDarat\pindahPangkalan\resitPembayaranController@submit')->name('submit');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\resitPembayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\resitPembayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaran-03', 'as' => 'semakanBayaran-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\semakanBayaranController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-03', 'as' => 'cetakLesen-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\pindahPangkalan\cetakLesenController@semakPin')->name('semakPin');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'keputusanBaru-03', 'as' => 'keputusanBaru-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\keputusanBaruController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\keputusanBaruController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\keputusanBaruController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\pindahPangkalan\keputusanBaruController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\pindahPangkalan\keputusanBaruController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\keputusanBaruController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\keputusanBaruController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\keputusanBaruController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaranBaru-03', 'as' => 'resitBayaranBaru-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@store')->name('store');
            Route::post('/saveReceiptData/{application}', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@saveReceiptData')->name('saveReceiptData');
            Route::post('/submit/{id}', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@submit')->name('submit');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\resitPembayaranBaruController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaranBaru-03', 'as' => 'semakanBayaranBaru-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@store')->name('store');
            Route::get('/fetchData/{id}', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@fetchData')->name('fetchData');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\semakanBayaranBaruController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesenBaru-03', 'as' => 'cetakLesenBaru-03.'], function () {
            Route::get('/', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@semakPin')->name('semakPin');
            Route::get('/viewInspectionDocument', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\pindahPangkalan\cetakLesenBaruController@viewReceipt')->name('viewReceipt');
        });
    });

    // ===================================================================================================================================================================================================
    // PINDAH MILIK (License Ownership Transfer) - PP-PM-01-B
    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'pindahMilik', 'as' => 'pindahMilik.'], function () {

        // Applicant Routes (Pemohon & Pemilik Baru)
        Route::group(['prefix' => 'permohonan-01', 'as' => 'permohonan-01.'], function () {
            Route::get('/', [pindahMilik\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [pindahMilik\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [pindahMilik\permohonanController::class, 'store'])->name('store');
            Route::post('/store-tab-2', [pindahMilik\permohonanController::class, 'storeTab2'])->name('store-tab-2');
            Route::post('/store-tab-3', [pindahMilik\permohonanController::class, 'storeTab3'])->name('store-tab-3');
            Route::post('/store-tab-4', [pindahMilik\permohonanController::class, 'storeTab4'])->name('store-tab-4');
            Route::post('/store-tab-5', [pindahMilik\permohonanController::class, 'storeTab5'])->name('store-tab-5');
            Route::post('/store-tab-6', [pindahMilik\permohonanController::class, 'storeTab6'])->name('store-tab-6');
            Route::get('/status/{id}', [pindahMilik\permohonanController::class, 'status'])->name('status');
            Route::get('/{id}/negative-feedback', [pindahMilik\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::post('/submit-negative-feedback', [pindahMilik\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/{id}/appeal-feedback', [pindahMilik\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [pindahMilik\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::get('/view-temp-document', [pindahMilik\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/get-vessel-info/{vessel_id}', [pindahMilik\permohonanController::class, 'getVesselInfo'])->name('getVesselInfo');
            Route::post('/get-new-owner-info', [pindahMilik\permohonanController::class, 'getNewOwnerInfo'])->name('getNewOwnerInfo');
        });

        // FA(D) - Document Review
        Route::group(['prefix' => 'semakanDokumen-01', 'as' => 'semakanDokumen-01.'], function () {
            Route::get('/', [pindahMilik\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-temp-document', [pindahMilik\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-ownership-transfer', [pindahMilik\semakanDokumenController::class, 'viewOwnershipTransfer'])->name('viewOwnershipTransfer');
        });

        // FA(D) - Schedule Inspection
        Route::group(['prefix' => 'pindaLpi-01', 'as' => 'pindaLpi-01.'], function () {
            Route::get('/', [pindahMilik\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-temp-document', [pindahMilik\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-ownership-transfer', [pindahMilik\pindaTarikhController::class, 'viewOwnershipTransfer'])->name('viewOwnershipTransfer');
        });

        // LPI - Inspection Report
        Route::group(['prefix' => 'laporanLpi-01', 'as' => 'laporanLpi-01.'], function () {
            Route::get('/', [pindahMilik\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [pindahMilik\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [pindahMilik\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipment/{id}', [pindahMilik\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-fishing-equipment/{id}', [pindahMilik\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [pindahMilik\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::get('/view-inspection', [pindahMilik\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahMilik\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        // KDP - Violation Check
        Route::group(['prefix' => 'semakanKesalahan-01', 'as' => 'semakanKesalahan-01.'], function () {
            Route::get('/', [pindahMilik\semakanKesalahanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\semakanKesalahanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\semakanKesalahanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahMilik\semakanKesalahanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-temp-document', [pindahMilik\semakanKesalahanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahMilik\semakanKesalahanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [pindahMilik\semakanKesalahanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        // PPW - Decision (Approve/Reject/Hebahan/ATF)
        Route::group(['prefix' => 'keputusan-01', 'as' => 'keputusan-01.'], function () {
            Route::get('/', [pindahMilik\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahMilik\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-temp-document', [pindahMilik\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahMilik\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        // Hebahan (Notification) Workflow for Non-Bumiputera
        Route::group(['prefix' => 'hebahan-01', 'as' => 'hebahan-01.'], function () {
            // Route::get('/', [pindahMilik\hebahanController::class, 'index'])->name('index');
            // Route::get('/{id}/create', [pindahMilik\hebahanController::class, 'create'])->name('create');
            // Route::post('/store/{id}', [pindahMilik\hebahanController::class, 'store'])->name('store');
            // Route::get('/{id}/generate-letter', [pindahMilik\hebahanController::class, 'generateLetter'])->name('generateLetter');
            // Route::post('/{id}/record-objection', [pindahMilik\hebahanController::class, 'recordObjection'])->name('recordObjection');
            // Route::post('/{id}/resolve-objection', [pindahMilik\hebahanController::class, 'resolveObjection'])->name('resolveObjection');
        });

        // FA(N) - National Level Review
        Route::group(['prefix' => 'semakanUlasanN-01', 'as' => 'semakanUlasanN-01.'], function () {
            Route::get('/', [pindahMilik\semakanUlasanNController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\semakanUlasanNController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\semakanUlasanNController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahMilik\semakanUlasanNController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-temp-document', [pindahMilik\semakanUlasanNController::class, 'viewTempDocument'])->name('viewTempDocument');
        });

        // KCSPT - National Committee Review
        Route::group(['prefix' => 'semakanKcspt-01', 'as' => 'semakanKcspt-01.'], function () {
            Route::get('/', [pindahMilik\semakanKcsptController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\semakanKcsptController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\semakanKcsptController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahMilik\semakanKcsptController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-temp-document', [pindahMilik\semakanKcsptController::class, 'viewTempDocument'])->name('viewTempDocument');
        });

        // PPN/JPLS - Director Approval
        Route::group(['prefix' => 'kelulusanPpn-01', 'as' => 'kelulusanPpn-01.'], function () {
            Route::get('/', [pindahMilik\kelulusanPpnController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\kelulusanPpnController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\kelulusanPpnController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahMilik\kelulusanPpnController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-temp-document', [pindahMilik\kelulusanPpnController::class, 'viewTempDocument'])->name('viewTempDocument');
        });

        // PPL/PPLD/PPT - Old License Receipt
        Route::group(['prefix' => 'resitLesen-01', 'as' => 'resitLesen-01.'], function () {
            // Route::get('/', [pindahMilik\resitLesenController::class, 'index'])->name('index');
            // Route::get('/{id}/create', [pindahMilik\resitLesenController::class, 'create'])->name('create');
            // Route::post('/store/{id}', [pindahMilik\resitLesenController::class, 'store'])->name('store');
            // Route::get('/view-inspection', [pindahMilik\resitLesenController::class, 'viewInspection'])->name('viewInspection');
            // Route::get('/view-temp-document', [pindahMilik\resitLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
        });

        // Payment Processing (New Owner)
        Route::group(['prefix' => 'resitBayaran-01', 'as' => 'resitBayaran-01.'], function () {
            Route::get('/', [pindahMilik\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-receipt', [pindahMilik\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [pindahMilik\resitPembayaranController::class, 'submit'])->name('submit');
        });

        // Payment Verification
        Route::group(['prefix' => 'semakanBayaran-01', 'as' => 'semakanBayaran-01.'], function () {
            Route::get('/', [pindahMilik\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahMilik\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahMilik\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-receipt', [pindahMilik\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [pindahMilik\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        // License Printing
        // Route::group(['prefix' => 'cetakLesen-01', 'as' => 'cetakLesen-01.'], function () {
        //     Route::get('/', [pindahMilik\cetakLesenController::class, 'index'])->name('index');
        //     Route::get('/{id}/create', [pindahMilik\cetakLesenController::class, 'create'])->name('create');
        //     Route::post('/store/{id}', [pindahMilik\cetakLesenController::class, 'store'])->name('store');
        //     Route::get('/print', [pindahMilik\cetakLesenController::class, 'print'])->name('print');
        //     Route::post('/pin-check/{id}', [pindahMilik\cetakLesenController::class, 'semakPin'])->name('semakPin');
        //     Route::get('/view-inspection', [pindahMilik\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
        //     Route::get('/view-temp-document', [pindahMilik\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
        // });

        // ATF Workflow (For B/C/C2/C3/MPPI Zones)
        Route::group(['prefix' => 'atf-01', 'as' => 'atf-01.'], function () {

            // FAT - Review ATF Application
            Route::group(['prefix' => 'semakan', 'as' => 'semakan.'], function () {
                Route::get('/', [pindahMilik\atfSemakanController::class, 'index'])->name('index');
                Route::get('/{id}/create', [pindahMilik\atfSemakanController::class, 'create'])->name('create');
                Route::post('/store/{id}', [pindahMilik\atfSemakanController::class, 'store'])->name('store');
            });

            // PPT/KCT - ATF Support
            Route::group(['prefix' => 'sokongan', 'as' => 'sokongan.'], function () {
                Route::get('/', [pindahMilik\atfSokonganController::class, 'index'])->name('index');
                Route::get('/{id}/create', [pindahMilik\atfSokonganController::class, 'create'])->name('create');
                Route::post('/store/{id}', [pindahMilik\atfSokonganController::class, 'store'])->name('store');
            });

            // KPP - ATF Decision
            Route::group(['prefix' => 'keputusan', 'as' => 'keputusan.'], function () {
                Route::get('/', [pindahMilik\atfKeputusanController::class, 'index'])->name('index');
                Route::get('/{id}/create', [pindahMilik\atfKeputusanController::class, 'create'])->name('create');
                Route::post('/store/{id}', [pindahMilik\atfKeputusanController::class, 'store'])->name('store');
            });

            // ATF Certificate Printing
            Route::group(['prefix' => 'cetak', 'as' => 'cetak.'], function () {
                // Route::get('/', [pindahMilik\atfCetakController::class, 'index'])->name('index');
                // Route::get('/{id}/create', [pindahMilik\atfCetakController::class, 'create'])->name('create');
                // Route::post('/store/{id}', [pindahMilik\atfCetakController::class, 'store'])->name('store');
                // Route::get('/print', [pindahMilik\atfCetakController::class, 'print'])->name('print');
            });

            // ATF Certificate Signing
            // Route::group(['prefix' => 'tandatangan', 'as' => 'tandatangan.'], function () {
            //     Route::get('/', [pindahMilik\atfTandatanganController::class, 'index'])->name('index');
            //     Route::get('/{id}/create', [pindahMilik\atfTandatanganController::class, 'create'])->name('create');
            //     Route::post('/store/{id}', [pindahMilik\atfTandatanganController::class, 'store'])->name('store');
        });

        // New Owner Acknowledgment
        Route::group(['prefix' => 'pengakuan', 'as' => 'pengakuan.'], function () {
            // Route::get('/', [pindahMilik\atfPengakuanController::class, 'index'])->name('index');
            // Route::get('/{id}/create', [pindahMilik\atfPengakuanController::class, 'create'])->name('create');
            // Route::post('/store/{id}', [pindahMilik\atfPengakuanController::class, 'store'])->name('store');
        });

        // ATF Payment Processing
        Route::group(['prefix' => 'bayaran', 'as' => 'bayaran.'], function () {
            // Route::get('/', [pindahMilik\atfBayaranController::class, 'index'])->name('index');
            // Route::get('/{id}/create', [pindahMilik\atfBayaranController::class, 'create'])->name('create');
            // Route::post('/store/{id}', [pindahMilik\atfBayaranController::class, 'store'])->name('store');
        });
    });

    // Common Helper Routes
    Route::get('/get-districts/{state_id}', [pindahMilik\permohonanController::class, 'getDistricts'])->name('getDistricts');
    Route::get('/get-jetties/{district_id}', [pindahMilik\permohonanController::class, 'getJetties'])->name('getJetties');
    Route::get('/get-rivers/{district_id}', [pindahMilik\permohonanController::class, 'getRivers'])->name('getRivers');
    // });




    Route::group(['prefix' => 'tukarPeralatan', 'as' => 'tukarPeralatan.'], function () {

        Route::group(['prefix' => 'permohonan-04', 'as' => 'permohonan-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\tukarPeralatan\permohonanController@create')->name('create');
            Route::post('/store', 'NelayanDarat\tukarPeralatan\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\tukarPeralatan\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab4', 'NelayanDarat\tukarPeralatan\permohonanController@store_tab4')->name('store_tab4');
            Route::post('/store_tab6', 'NelayanDarat\tukarPeralatan\permohonanController@store_tab6')->name('store_tab6');

            Route::get('/negativeFeedback', 'NelayanDarat\tukarPeralatan\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/appealFeedback', 'NelayanDarat\tukarPeralatan\permohonanController@appealFeedback')->name('appealFeedback');

            Route::get('/viewOffEquipment', 'NelayanDarat\tukarPeralatan\permohonanController@viewOffEquipment')->name('viewOffEquipment');
            Route::get('/viewTempEquipment', 'NelayanDarat\tukarPeralatan\permohonanController@viewTempEquipment')->name('viewTempEquipment');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\permohonanController@viewDocument')->name('viewDocument');
        });

        Route::group(['prefix' => 'semakanDokumen-04', 'as' => 'semakanDokumen-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\semakanDokumenController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'pindaLpi-04', 'as' => 'pindaLpi-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\pindaTarikhController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'laporanLpi-04', 'as' => 'laporanLpi-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\tukarPeralatan\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\tukarPeralatan\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\laporanLpiController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewFile/{id}/{field}', 'NelayanDarat\tukarPeralatan\laporanLpiController@viewFile')->name('viewFile');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusan-04', 'as' => 'keputusan-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\keputusanController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\keputusanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaran-04', 'as' => 'resitBayaran-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\resitPembayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\resitPembayaranController@store')->name('store');
            Route::post('/submit/{id}', 'NelayanDarat\tukarPeralatan\resitPembayaranController@submit')->name('submit');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\resitPembayaranController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewOffEquipment', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewOffEquipment')->name('viewOffEquipment');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarPeralatan\resitPembayaranController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'semakanBayaran-04', 'as' => 'semakanBayaran-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\semakanBayaranController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\semakanBayaranController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\semakanBayaranController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarPeralatan\semakanBayaranController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'cetakLesen-04', 'as' => 'cetakLesen-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\tukarPeralatan\cetakLesenController@semakPin')->name('semakPin');
            Route::post('/updateFault', 'NelayanDarat\tukarPeralatan\cetakLesenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\cetakLesenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarPeralatan\cetakLesenController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarPeralatan\cetakLesenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarPeralatan\cetakLesenController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarPeralatan\cetakLesenController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'sokonganUlasanR-04', 'as' => 'sokonganUlasanR-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\sokonganUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\sokonganUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\sokonganUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarPeralatan\sokonganUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\sokonganUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanUlasanR-04', 'as' => 'semakanUlasanR-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\semakanUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\semakanUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\semakanUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarPeralatan\semakanUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\semakanUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusanR-04', 'as' => 'keputusanR-04.'], function () {
            Route::get('/', 'NelayanDarat\tukarPeralatan\keputusanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarPeralatan\keputusanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarPeralatan\keputusanRController@store')->name('store');
            Route::get('/fetchData/{id}', 'NelayanDarat\tukarPeralatan\keputusanRController@fetchData')->name('fetchData');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarPeralatan\keputusanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarPeralatan\keputusanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });
    });

    // 

    Route::group(['prefix' => 'tukarEnjin', 'as' => 'tukarEnjin.'], function () {

        Route::group(['prefix' => 'permohonan-05', 'as' => 'permohonan-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\tukarEnjin\permohonanController@create')->name('create');
            Route::post('/store', 'NelayanDarat\tukarEnjin\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\tukarEnjin\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab5', 'NelayanDarat\tukarEnjin\permohonanController@store_tab5')->name('store_tab5');
            Route::post('/store_tab6', 'NelayanDarat\tukarEnjin\permohonanController@store_tab6')->name('store_tab6');
            Route::get('/negativeFeedback', 'NelayanDarat\tukarEnjin\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/appealFeedback', 'NelayanDarat\tukarEnjin\permohonanController@appealFeedback')->name('appealFeedback');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\permohonanController@viewDocument')->name('viewDocument');
        });

        Route::group(['prefix' => 'semakanDokumen-05', 'as' => 'semakanDokumen-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\semakanDokumenController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        // //Pinda LPI
        Route::group(['prefix' => 'pindaLpi-05', 'as' => 'pindaLpi-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\pindaTarikhController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'laporanLpi-05', 'as' => 'laporanLpi-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\tukarEnjin\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\tukarEnjin\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/viewEquipment', 'NelayanDarat\tukarEnjin\laporanLpiController@viewEquipment')->name('viewEquipment');
            Route::get('/viewFile/{id}/{field}', 'NelayanDarat\tukarEnjin\laporanLpiController@viewFile')->name('viewFile');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusan-05', 'as' => 'keputusan-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\keputusanController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\keputusanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaran-05', 'as' => 'resitBayaran-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\resitPembayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\resitPembayaranController@store')->name('store');
            Route::post('/submit/{id}', 'NelayanDarat\tukarEnjin\resitPembayaranController@submit')->name('submit');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\resitPembayaranController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewReceipt', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewReceipt')->name('viewReceipt');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarEnjin\resitPembayaranController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'semakanBayaran-05', 'as' => 'semakanBayaran-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\semakanBayaranController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\semakanBayaranController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\semakanBayaranController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarEnjin\semakanBayaranController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'cetakLesen-05', 'as' => 'cetakLesen-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\tukarEnjin\cetakLesenController@semakPin')->name('semakPin');
            Route::post('/updateFault', 'NelayanDarat\tukarEnjin\cetakLesenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\cetakLesenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\tukarEnjin\cetakLesenController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\tukarEnjin\cetakLesenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\tukarEnjin\cetakLesenController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceiptDocument', 'NelayanDarat\tukarEnjin\cetakLesenController@viewReceiptDocument')->name('viewReceiptDocument');
        });

        Route::group(['prefix' => 'sokonganUlasanR-05', 'as' => 'sokonganUlasanR-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@store')->name('store');
            Route::get('/fetchData/{id}', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@fetchData')->name('fetchData');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\sokonganUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanUlasanR-05', 'as' => 'semakanUlasanR-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\semakanUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\semakanUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\semakanUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarEnjin\semakanUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\semakanUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusanR-05', 'as' => 'keputusanR-05.'], function () {
            Route::get('/', 'NelayanDarat\tukarEnjin\keputusanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\tukarEnjin\keputusanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\tukarEnjin\keputusanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\tukarEnjin\keputusanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\tukarEnjin\keputusanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });
    });

    // 

    Route::group(['prefix' => 'gantiKulit', 'as' => 'gantiKulit.'], function () {

        Route::group(['prefix' => 'permohonan-06', 'as' => 'permohonan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\gantiKulit\permohonanController@create')->name('create');
            Route::get('/create2', 'NelayanDarat\gantiKulit\permohonanController@create2')->name('create2');
            Route::post('/store', 'NelayanDarat\gantiKulit\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\gantiKulit\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab7', 'NelayanDarat\gantiKulit\permohonanController@store_tab7')->name('store_tab7');
            Route::post('/store_tab6', 'NelayanDarat\gantiKulit\permohonanController@store_tab6')->name('store_tab6');
            Route::get('/{id}/negativeFeedback', 'NelayanDarat\gantiKulit\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/{id}/appealFeedback', 'NelayanDarat\gantiKulit\permohonanController@appealFeedback')->name('appealFeedback');
            Route::get('/viewEquipmentFile', 'NelayanDarat\gantiKulit\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\permohonanController@viewDocument')->name('viewDocument');
            Route::get('/get-districts/{stateId}', 'NelayanDarat\gantiKulit\permohonanController@getDistricts')->name('getDistricts');
            Route::get('/get-jetty-river/{districtId}', 'NelayanDarat\gantiKulit\permohonanController@getJettyAndRiver')->name('getJettyAndRiver');
        });

        Route::group(['prefix' => 'semakanDokumen-06', 'as' => 'semakanDokumen-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\gantiKulit\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\semakanDokumenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'pindaLpi-06', 'as' => 'pindaLpi-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\gantiKulit\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\pindaTarikhController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'laporanLpi-06', 'as' => 'laporanLpi-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\gantiKulit\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\gantiKulit\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\gantiKulit\laporanLpiController@viewEquipmentFile')->name('viewEquipmentFile');
        });

        Route::group(['prefix' => 'sokonganUlasan-06', 'as' => 'sokonganUlasan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\sokonganUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\sokonganUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\sokonganUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\sokonganUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\gantiKulit\sokonganUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\sokonganUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\sokonganUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\sokonganUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'semakanUlasan-06', 'as' => 'semakanUlasan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\semakanUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\semakanUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\semakanUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\semakanUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\gantiKulit\semakanUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\semakanUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\semakanUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\semakanUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-06', 'as' => 'sokonganUlasan-1-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@store')->name('store');
            Route::get('/fetchData/{id}', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@fetchData')->name('fetchData');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\sokonganUlasan2Controller@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'keputusan-06', 'as' => 'keputusan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\gantiKulit\keputusanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\gantiKulit\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'semakanBayaran-06', 'as' => 'semakanBayaran-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\semakanBayaranController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'keputusan-06', 'as' => 'keputusan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\keputusanController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\keputusanController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\keputusanController@viewReceipt')->name('viewReceipt');
            Route::get('/viewInspectionDisposal', 'NelayanDarat\gantiKulit\keputusanController@viewInspectionDisposal')->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'resitBayaran-06', 'as' => 'resitBayaran-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\resitPembayaranController@create')->name('create');
            Route::post('/submit/{id}', 'NelayanDarat\gantiKulit\resitPembayaranController@submit')->name('submit');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\resitPembayaranController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\resitPembayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\resitPembayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\resitPembayaranController@viewReceipt')->name('viewReceipt');
            Route::get('/viewInspectionDisposal', 'NelayanDarat\gantiKulit\resitPembayaranController@viewInspectionDisposal')->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'cetakLesen-06', 'as' => 'cetakLesen-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\gantiKulit\cetakLesenController@semakPin')->name('semakPin');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\cetakLesenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\cetakLesenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\cetakLesenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\cetakLesenController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\cetakLesenController@viewReceipt')->name('viewReceipt');
            Route::get('/viewInspectionDisposal', 'NelayanDarat\gantiKulit\cetakLesenController@viewInspectionDisposal')->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'laporanLpiLupus-06', 'as' => 'laporanLpiLupus-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\laporanLpiLupusController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\laporanLpiLupusController@create')->name('create');
            Route::post('/store_tab1/{id}', 'NelayanDarat\gantiKulit\laporanLpiLupusController@store_tab1')->name('store_tab1');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\laporanLpiLupusController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\laporanLpiLupusController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanLupus-06', 'as' => 'semakanLupus-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\semakLupusController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\semakLupusController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\semakLupusController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\semakLupusController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\semakLupusController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\semakLupusController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\semakLupusController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\semakLupusController@viewReceipt')->name('viewReceipt');
        });
    });

    // 

    Route::group(['prefix' => 'lebihTahun', 'as' => 'lebihTahun.'], function () {

        Route::group(['prefix' => 'permohonan-07', 'as' => 'permohonan-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\lebihTahun\permohonanController@create')->name('create');
            Route::post('/store', 'NelayanDarat\lebihTahun\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\lebihTahun\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab6', 'NelayanDarat\lebihTahun\permohonanController@store_tab6')->name('store_tab6');
            Route::get('/{id}/negativeFeedback', 'NelayanDarat\lebihTahun\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/{id}/appealFeedback', 'NelayanDarat\lebihTahun\permohonanController@appealFeedback')->name('appealFeedback');
            Route::get('/viewEquipmentFile', 'NelayanDarat\lebihTahun\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\permohonanController@viewDocument')->name('viewDocument');
        });

        Route::group(['prefix' => 'semakanDokumen-07', 'as' => 'semakanDokumen-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\lebihTahun\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\semakanDokumenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'pindaLpi-07', 'as' => 'pindaLpi-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\lebihTahun\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\pindaTarikhController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'laporanLpi-07', 'as' => 'laporanLpi-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\lebihTahun\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\lebihTahun\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/viewInspectionDocument', 'NelayanDarat\lebihTahun\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\kadPendaftaran\laporanLpiController@viewEquipmentFile')->name('viewEquipmentFile');
        });

        Route::group(['prefix' => 'sokonganUlasan-07', 'as' => 'sokonganUlasan-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\sokonganUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\sokonganUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\sokonganUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\sokonganUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\lebihTahun\sokonganUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\sokonganUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\sokonganUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\sokonganUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'semakanUlasan-07', 'as' => 'semakanUlasan-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\semakanUlasanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\semakanUlasanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\semakanUlasanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\semakanUlasanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\lebihTahun\semakanUlasanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\semakanUlasanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\semakanUlasanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\semakanUlasanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-07', 'as' => 'sokonganUlasan-1-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\sokonganUlasan2Controller@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'keputusan-07', 'as' => 'keputusan-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\lebihTahun\keputusanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\lebihTahun\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaran-07', 'as' => 'resitBayaran-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\resitPembayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\resitPembayaranController@store')->name('store');
            Route::post('/saveReceiptData/{application}', 'NelayanDarat\lebihTahun\resitPembayaranController@saveReceiptData')->name('saveReceiptData');
            Route::post('/submit/{id}', 'NelayanDarat\lebihTahun\resitPembayaranController@submit')->name('submit');
            Route::get('/viewInspectionDocument', 'NelayanDarat\lebihTahun\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\resitPembayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\resitPembayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\lebihTahun\resitPembayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaran-07', 'as' => 'semakanBayaran-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\semakanBayaranController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\lebihTahun\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\lebihTahun\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\lebihTahun\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\lebihTahun\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\lebihTahun\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-07', 'as' => 'cetakLesen-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\lebihTahun\cetakLesenController@semakPin')->name('semakPin');
            Route::get('/viewInspectionDocument', 'NelayanDarat\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'sokonganUlasanR-07', 'as' => 'sokonganUlasanR-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\sokonganUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\sokonganUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\sokonganUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\lebihTahun\sokonganUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\lebihTahun\sokonganUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanUlasanR-07', 'as' => 'semakanUlasanR-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\semakanUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\semakanUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\semakanUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\lebihTahun\semakanUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\lebihTahun\semakanUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusanR-07', 'as' => 'keputusanR-07.'], function () {
            Route::get('/', 'NelayanDarat\lebihTahun\keputusanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\lebihTahun\keputusanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\lebihTahun\keputusanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\lebihTahun\keputusanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\lebihTahun\keputusanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });
    });

    // 

    Route::group(['prefix' => 'kadPendaftaran', 'as' => 'kadPendaftaran.'], function () {

        Route::group(['prefix' => 'permohonan-08', 'as' => 'permohonan-08.'], function () {

            Route::get('/', [kadPendaftaran\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [kadPendaftaran\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [kadPendaftaran\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-1', [kadPendaftaran\permohonanController::class, 'store_tab1'])->name('store_tab1');
            Route::post('/store_tab-2', [kadPendaftaran\permohonanController::class, 'store_tab2'])->name('store_tab2');
            Route::post('/store_tab-3', [kadPendaftaran\permohonanController::class, 'store_tab3'])->name('store_tab3');
            Route::post('/store_tab-4', [kadPendaftaran\permohonanController::class, 'store_tab4'])->name('store_tab4');
            Route::post('/store_tab-5', [kadPendaftaran\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::post('/store_tab-6', [kadPendaftaran\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::post('/store_tab-7', [kadPendaftaran\permohonanController::class, 'store_tab7'])->name('store_tab7');
            Route::get('/print_application', [kadPendaftaran\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [kadPendaftaran\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [kadPendaftaran\permohonanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/{id}/negative-feedback', [kadPendaftaran\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [kadPendaftaran\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/{id}/store-appeal', [kadPendaftaran\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [kadPendaftaran\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/getDistricts/{state_id}', [kadPendaftaran\permohonanController::class, 'getDistricts'])->name('getDistricts');
            Route::get('/getJetties/{district_id}', [kadPendaftaran\permohonanController::class, 'getJetties'])->name('getJetties');
            Route::get('/getRivers/{district_id}', [kadPendaftaran\permohonanController::class, 'getRivers'])->name('getRivers');
        });

        Route::group(['prefix' => 'semakanDokumen-08', 'as' => 'semakanDokumen-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanDokumenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-fault-record', [kadPendaftaran\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'pindaLpi-08', 'as' => 'pindaLpi-08.'], function () {

            Route::get('/', [kadPendaftaran\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\pindaTarikhController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'laporanLpi-08', 'as' => 'laporanLpi-08.'], function () {

            Route::get('/', [kadPendaftaran\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [kadPendaftaran\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [kadPendaftaran\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [kadPendaftaran\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [kadPendaftaran\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        Route::group(['prefix' => 'sokonganUlasan-08', 'as' => 'sokonganUlasan-08.'], function () {

            Route::get('/', [kadPendaftaran\sokonganUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\sokonganUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\sokonganUlasanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\sokonganUlasanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\sokonganUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\sokonganUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\sokonganUlasanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanUlasan-08', 'as' => 'semakanUlasan-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanUlasanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-08', 'as' => 'sokonganUlasan-1-08.'], function () {

            Route::get('/', [kadPendaftaran\sokonganUlasan2Controller::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\sokonganUlasan2Controller::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\sokonganUlasan2Controller::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'keputusan-08', 'as' => 'keputusan-08.'], function () {

            Route::get('/', [kadPendaftaran\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\keputusanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\keputusanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [lesenBaharu\keputusanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'resitBayaran-08', 'as' => 'resitBayaran-08.'], function () {

            Route::get('/', [kadPendaftaran\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\resitPembayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [kadPendaftaran\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [kadPendaftaran\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanBayaran-08', 'as' => 'semakanBayaran-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanBayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [kadPendaftaran\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'cetakLesen-08', 'as' => 'cetakLesen-08.'], function () {

            Route::get('/', [kadPendaftaran\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\cetakLesenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\cetakLesenController::class, 'store'])->name('store');
            Route::post('/pin-check/{id}', [kadPendaftaran\cetakLesenController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [kadPendaftaran\cetakLesenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [kadPendaftaran\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
        });
    });

    // 

    Route::group(['prefix' => 'baharuKadNelayan', 'as' => 'baharuKadNelayan.'], function () {

        Route::group(['prefix' => 'permohonan-09', 'as' => 'permohonan-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\baharuKadNelayan\permohonanController@create')->name('create');
            Route::post('/store', 'NelayanDarat\baharuKadNelayan\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\baharuKadNelayan\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab6', 'NelayanDarat\baharuKadNelayan\permohonanController@store_tab6')->name('store_tab6');
            Route::get('/{id}/negativeFeedback', 'NelayanDarat\baharuKadNelayan\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/{id}/appealFeedback', 'NelayanDarat\baharuKadNelayan\permohonanController@appealFeedback')->name('appealFeedback');
            Route::get('/viewEquipmentFile', 'NelayanDarat\baharuKadNelayan\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\permohonanController@viewDocument')->name('viewDocument');
        });

        Route::group(['prefix' => 'semakanDokumen-09', 'as' => 'semakanDokumen-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\baharuKadNelayan\semakanDokumenController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'pindaLpi-09', 'as' => 'pindaLpi-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@updateFault')->name('updateFault');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\baharuKadNelayan\pindaTarikhController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'laporanLpi-09', 'as' => 'laporanLpi-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\laporanLpiController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\laporanLpiController@create')->name('create');
            Route::get('/{id}/create2', 'NelayanDarat\baharuKadNelayan\laporanLpiController@create2')->name('create2');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@store')->name('store');
            Route::post('/storeMaklumatVesel/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@storeMaklumatVesel')->name('storeMaklumatVesel');
            Route::post('/storeMaklumatEnjin/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@storeMaklumatEnjin')->name('storeMaklumatEnjin');
            Route::post('/storePeralatanKeselamatan/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@storePeralatanKeselamatan')->name('storePeralatanKeselamatan');
            Route::post('/storePengesahanPemeriksaan/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@storePengesahanPemeriksaan')->name('storePengesahanPemeriksaan');
            Route::post('/storePeralatanMenangkapIkan/{id}', 'NelayanDarat\baharuKadNelayan\laporanLpiController@storePeralatanMenangkapIkan')->name('storePeralatanMenangkapIkan');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\laporanLpiController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipmentFile', 'NelayanDarat\baharuKadNelayan\laporanLpiController@viewEquipmentFile')->name('viewEquipmentFile');
        });

        Route::group(['prefix' => 'keputusan-09', 'as' => 'keputusan-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\keputusanController@store')->name('store');
            Route::post('/updateFault', 'NelayanDarat\baharuKadNelayan\keputusanController@updateFault')->name('updateFault');
            Route::get('viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\baharuKadNelayan\keputusanController@viewFaultDocument')->name('viewFaultDocument');
        });

        Route::group(['prefix' => 'resitBayaran-09', 'as' => 'resitBayaran-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@store')->name('store');
            Route::post('/submit/{id}', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@submit')->name('submit');
            Route::get('/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewCrime', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@viewCrime')->name('viewCrime');
            Route::get('/viewReceipt', 'NelayanDarat\baharuKadNelayan\resitPembayaranController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaran-09', 'as' => 'semakanBayaran-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\baharuKadNelayan\semakanBayaranController@viewReceipt')->name('viewReceipt');
        });


        Route::group(['prefix' => 'cetakLesen-09', 'as' => 'cetakLesen-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\cetakLesenController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\cetakLesenController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\cetakLesenController@store')->name('store');
            Route::post('/{id}/semakPin', 'NelayanDarat\baharuKadNelayan\cetakLesenController@semakPin')->name('semakPin');
            Route::get('/viewFaultDocument', 'NelayanDarat\semakanBayaranController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewInspectionDocument', 'NelayanDarat\semakanBayaranController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewDocument', 'NelayanDarat\baharuKadNelayan\cetakLesenController@viewDocument')->name('viewDocument');
            Route::get('/viewEquipment', 'NelayanDarat\baharuKadNelayan\cetakLesenController@viewEquipment')->name('viewEquipment');
            Route::get('/viewReceipt', 'NelayanDarat\baharuKadNelayan\cetakLesenController@viewReceipt')->name('viewReceipt');
        });

        Route::group(['prefix' => 'sokonganUlasanR-09', 'as' => 'sokonganUlasanR-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\sokonganUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\sokonganUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\sokonganUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\baharuKadNelayan\sokonganUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\sokonganUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanUlasanR-09', 'as' => 'semakanUlasanR-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\semakanUlasanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\semakanUlasanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\semakanUlasanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\baharuKadNelayan\semakanUlasanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\semakanUlasanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'keputusanR-09', 'as' => 'keputusanR-09.'], function () {
            Route::get('/', 'NelayanDarat\baharuKadNelayan\keputusanRController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\baharuKadNelayan\keputusanRController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\baharuKadNelayan\keputusanRController@store')->name('store');
            Route::get('/{id}/viewDocument', 'NelayanDarat\baharuKadNelayan\keputusanRController@viewDocument')->name('viewDocument');
            Route::get('/{id}/{field}/viewInspectionDocument', 'NelayanDarat\baharuKadNelayan\keputusanRController@viewInspectionDocument')->name('viewInspectionDocument');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'rekodPermohonan', 'as' => 'rekodPermohonan.'], function () {

        Route::group(['prefix' => 'nd', 'as' => 'nd.'], function () {
            Route::get('/', [senarai\senaraiController::class, 'index'])->name('index');
        });
    });

    // FARIS ===================================================================================================================================================================================================

    Route::get('/surat/{id}', 'SuratController@show')->name('surat.show');
    Route::get('/qrcode', 'QrCodeController@index')->name('qrcode.index');

    // ============================================================================================================

    // Kerang
    Route::group(['prefix' => 'application-kerang', 'as' => 'application-kerang.'], function () {

        // Permohonan Kerang
        Route::group(['prefix' => 'form-kerang', 'as' => 'form-kerang.'], function () {
            Route::get('/', 'PermohonanController@index')->name('index');
            Route::get('/create', 'PermohonanController@create')->name('create');
            Route::post('/store', 'PermohonanController@store')->name('store');
            Route::get('/getDistricts', 'PermohonanController@getDistricts')->name('getDistricts');
            Route::get('/{id}/edit-mohon', 'PermohonanController@editMohon')->name('edit-mohon');
            Route::put('/{id}/update', 'PermohonanController@update')->name('update');
            Route::get('/{id}/download-keputusan', 'PermohonanController@downloadKeputusan')->name('download-keputusan');
            Route::get('/create-guna-baki', 'PermohonanController@createGunaBaki')->name('create-guna-baki');
            Route::post('/store-baki', 'PermohonanController@storeBakiKerang')->name('store-baki');
            // Route::get('/{id}', 'PermohonanController@show')->name('show');
            // Route::get('/{id}/edit', 'PermohonanController@edit')->name('edit');
            // Route::put('/{id}', 'PermohonanController@update')->name('update');
            // Route::delete('/{id}', 'PermohonanController@destroy')->name('destroy');
        });

        // Semakan Daerah (Kebun)
        Route::group(['prefix' => 'semakan-daerah-kebun', 'as' => 'semakan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@indexSemakan')->name('indexSemakan');
            Route::get('/{id}/edit', 'PermohonanController@edit')->name('edit');
            Route::post('/{id}/update-semakan', 'PermohonanController@updateSemakan')->name('update-semakan');

        });
        // Keputusan Daerah (Kebun)
        Route::group(['prefix' => 'keputusan-daerah-kebun', 'as' => 'keputusan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@IndexkeputusanDaerahKebun')->name('IndexkeputusanDaerahKebun');
            Route::get('/{id}/edit-keputusan-form', 'PermohonanController@EditKeputusan')->name('edit-keputusan-form');
            Route::post('/{id}/update-keputusan', 'PermohonanController@updateKeputusan')->name('update-keputusan');

        });
        // Pengesahan Daerah (Benih)
        Route::group(['prefix' => 'pengesahan-daerah-benih', 'as' => 'pengesahan-daerah-benih.'], function () {
            Route::get('/', 'PermohonanController@indexpengesahanDaerahBenih')->name('indexpengesahanDaerahBenih');
            Route::get('/{id}/edit', 'PermohonanController@editPengesahanDaerahBenih')->name('edit');
            Route::post('/{id}/update', 'PermohonanController@updatePengesahanDaerahBenih')->name('update');

            // Route for verifying PIN (used by AJAX)
            Route::post('/verify-pin', 'PermohonanController@verifyPin')->name('verify-pin');

            // Route for downloading Surat Butiran Pembelian PDF
            Route::get('/{id}/pdf', 'PermohonanController@downloadSuratButiranBenih')->name('download-pdf');
        });

        // Pengesahan Daerah (Kebun)
        Route::group(['prefix' => 'pengesahan-daerah-kebun', 'as' => 'pengesahan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@indexPengesahanDaerahKebun')->name('indexPengesahanDaerahKebun');
            Route::get('/{id}/edit', 'PermohonanController@editPengesahanDaerahKebun')->name('edit');
            Route::post('/{id}/update', 'PermohonanController@updatePengesahanDaerahKebun')->name('update');
            Route::post('/verify-pin', 'PermohonanController@verifyPinPengesahan')->name('verify-pin');

            // New route to download the surat PDF
            Route::get('/{id}/download-surat', 'PermohonanController@downloadSuratPemindahan')->name('download-surat');
        });

    });

    // Modul Kuota Kerang

    Route::prefix('shellquota')->name('shellquota.')->controller('ShellQuotaController')->group(function () {
        Route::get('/form', 'form')->name('form');
        Route::post('form', 'saveform')->name('saveform');
        Route::get('form/{id}', 'formview')->name('formview');
        Route::get('/', 'formlist')->name('formlist');
    });

    // Modul FA
    Route::prefix('fa')->name('fa.')->group(function () {

        // ShellQuota
        Route::prefix('shellquota')->name('shellquota.')->controller('Fa\FaController')->group(function () {
            Route::get('/list', 'formlist')->name('form');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/status', 'formviewStatus')->name('formview.status');
            Route::get('/formview/{id}/licensefile', 'downloadlicensefile')->name('formview.licensefile');
            Route::post('/formview/{id}/savesokongan', 'savesokongan')->name('formview.savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/save', 'paymentsave')->name('paymentsave');
            Route::get('history', 'history')->name('history');
            Route::get('history/{id}', 'historyview')->name('history.view');
        });

        // Sample Area

        Route::prefix('samplearea')->name('samplearea.')->controller('Fa\SampleAreaController')->group(function () {
            Route::get('', 'list')->name('list');
            Route::get('open/{id?}', 'open')->name('open');
            Route::post('open', 'saveopen')->name('saveopen');
            Route::get('view/{id}', 'viewopen')->name('view');
        });

        // License

        Route::prefix('license')->name('license.')->controller('Fa\LicenseController')->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('form/{id}', 'formview')->name('formview');
            Route::post('form/{id}', 'savesokongan')->name('savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/{id}', 'paymentsave')->name('paymentsave');

        });
        // culture shells
        Route::prefix('culture')->name('culture.')->controller("Fa\CulturedShellsController")->group(function () {
            Route::get('list', 'formlist')->name('formlist');
            Route::get('formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/status', 'formviewStatus')->name('formview.status');
            Route::post('/formview/{id}/savesokongan', 'savesokongan')->name('formview.savesokongan');
            Route::get('/formview/{id}/licensefile', 'downloadlicensefile')->name('formview.licensefile');

            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/save', 'paymentsave')->name('paymentsave');
        });

    });
    // END MODUL FA

    // Modul KDP

    Route::prefix('kdp')->name('kdp.')->group(function () {

        Route::prefix('shellquota')->name('shellquota.')->controller(KdpController::class)->group(function () {
            Route::get('/list', 'formlist')->name('form');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/savetindakan', 'savetindakan')->name('formview.savetindakan');
            Route::get('/payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/check', 'checkpayment')->name('checkpayment');
            Route::get('print', 'print')->name('print');
            Route::post('checkpin', 'checkpin')->name('checkpin');
            Route::post('ssd/save', 'savessd')->name('ssd.save');
            Route::get('history', 'history')->name('history');
            Route::get('history/{id}', 'historyview')->name('history.view');
            Route::get('print/card', 'printcard')->name('print.card');
        });

        Route::prefix('samplearea')->name('samplearea.')->controller(SampleAreaController::class)->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('view/{id}', 'formview')->name('formview');
            Route::post('view/savetindakan/{id}', 'savetindakan')->name('formview.savetindakan');
            Route::get('print/notice', 'listnotice')->name('print.notice.list');
            Route::post('notice/save/{sample_area_id}', 'savenotice')->name('savenotice');
            Route::post('notice/delete/{sample_area_id}', 'deletenotice')->name('deletenotice');
            Route::post('notice/info/save/', 'savenoticeinfo')->name('savenoticeinfo');
            Route::get('print/notice/{id}', 'viewnotice')->name('print.notice.view');
            Route::get('print/notice/{id}/file', 'filenotice')->name('print.notice.file');
        });

        Route::prefix('license')->name('license.')->controller(LicenseController::class)->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('form/{id}', 'formview')->name('formview');
            Route::post('form/{id}', 'savesokongan')->name('savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/{id}', 'paymentsave')->name('paymentsave');
            Route::get('print', 'print')->name('print');
            Route::post('print/check/pin', 'checkpin')->name('checkpin');
            Route::post('print/save', 'saveprint')->name('saveprint');
            Route::get('print/card', 'printcard')->name('print.card');
        });

        Route::prefix('culture')->name('culture.')->controller(CulturedShellsController::class)->group(function () {
            Route::get('/list', 'formlist')->name('formlist');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/savetindakan', 'savetindakan')->name('formview.savetindakan');

            Route::get('/payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/check', 'checkpayment')->name('checkpayment');

            Route::get('print', 'print')->name('print');
            Route::post('checkpin', 'checkpin')->name('checkpin');
            Route::post('ssd/save', 'savessd')->name('ssd.save');
            Route::get('print/card', 'printcard')->name('print.card');
        });

    });
    // END MODUL KDP

    // MODUL KCSPT

    Route::prefix('kcspt')->name('kcspt.')->group(function () {

        // Sample AREA
        Route::prefix('samplearea')->name('samplearea.')->controller("Kcspt\SampleAreaController")->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/{id}', 'view')->name('view');
            Route::post('/{id}', 'save')->name('save');
        });
    });

    // END MODUL KCSPT

    // MODUL PPN

    Route::prefix('ppn')->name('ppn.')->group(function () {

        // Sample AREA
        Route::prefix('samplearea')->name('samplearea.')->controller("Ppn\SampleAreaController")->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/{id}', 'view')->name('view');
            Route::post('/{id}', 'save')->name('save');
        });
    });

    // END MODUL PPN

    // MODUL PERMOHONAN LESEN Semulajadi

    Route::prefix('license')->name('license.')->controller('LicenseController')->group(function () {
        Route::get('list', 'formlist')->name('formlist');
        Route::get('form/{sampleareaid}/{id?}', 'formview')->name('formview');
        Route::post('form', 'formsave')->name('formsave');
    });

    // END MODUL PERMOHONAN LESEN SEMULA JADI

    // MODUL PERMOHONAN LESEN KULTUR

    Route::prefix('culture')->name('culture.')->controller('CulturedController')->group(function () {
        route::get('license', 'formlist')->name('formlist');
        Route::post('save', 'saveform')->name('saveform');
        route::get('license/create', 'form')->name('form');
        route::get('license/{id}', 'formview')->name('formview');
    });

    // ============================================================================================================

    // Get Entity By Level
    Route::get('/entities/{level}', function ($level) {
        $entities = Helper::getEntitiesByLevel($level);
        return response()->json($entities);
    })->name('getEntitiesByLevel');

    // azim
    Route::group(['prefix' => 'mppi-vessel-application-bdn', 'as' => 'mppi-vessel-application-bdn.'], function () {

        //
        Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
<<<<<<< HEAD
            Route::get('/', 'VeselMppi\BDN\pemohon\permohonanController@index')->name('index');
            Route::get('/create', 'VeselMppi\BDN\pemohon\permohonanController@create')->name('create');
            Route::post('/submit', 'VeselMppi\BDN\pemohon\permohonanController@store')->name('submit');
=======
            Route::get('/', 'MppiVessel\BDN\pemohon\permohonanController@index')->name('index');
            Route::get('/create', 'MppiVessel\BDN\pemohon\permohonanController@create')->name('create');
            Route::post('/submit', 'MppiVessel\BDN\pemohon\permohonanController@store')->name('submit');
        });

        Route::group(['prefix' => 'form-review', 'as' => 'form-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanFADController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanFADController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanFADController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanFADController@submit')->name('submit');
        });

        Route::group(['prefix' => 'ga-review', 'as' => 'ga-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanGAController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanGAController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanGAController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanGAController@submit')->name('submit');
        });

        Route::group(['prefix' => 'kickoff-meeting', 'as' => 'kickoff-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\tarikhKickOffController@index')->name('index');
            Route::get('/create/{id}', 'MppiVessel\BDN\pemohon\tarikhKickOffController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pemohon\tarikhKickOffController@submit')->name('submit');
        });

        Route::group(['prefix' => 'confirm-meeting', 'as' => 'confirm-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\janasuratKickoffController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\janasuratKickoffController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\janasuratKickoffController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\janasuratKickoffController@submit')->name('submit');
        });

        Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\minitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\minitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\minitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\minitMesyuaratController@submit')->name('submit');
            Route::post('/preview/{id}', 'MppiVessel\BDN\pegawai\minitMesyuaratController@preview')->name('preview');
        });

        Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanminitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanminitMesyuaratController@submit')->name('submit');
        });

        Route::group(['prefix' => 'kickoff-minute-decision', 'as' => 'kickoff-minute-decision.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\pengesahanminitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\pengesahanminitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\pengesahanminitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\pengesahanminitMesyuaratController@submit')->name('submit');
        });

        Route::group(['prefix' => '50-vessel-construction-meeting', 'as' => '50-vessel-construction-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\tarikh50pembinaanController@index')->name('index');
            Route::get('/create/{id}', 'MppiVessel\BDN\pemohon\tarikh50pembinaanController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pemohon\tarikh50pembinaanController@submit')->name('submit');
        });

        Route::group(['prefix' => '50-vessel-construction-meeting-confirm', 'as' => '50-vessel-construction-meeting-confirm.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\janasurat50pembinaanController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\janasurat50pembinaanController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\janasurat50pembinaanController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\janasurat50pembinaanController@submit')->name('submit');
        });

        Route::group(['prefix' => '50-vessel-construction-report', 'as' => '50-vessel-construction-report.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\laporan50Controller@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\laporan50Controller@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\laporan50Controller@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\laporan50Controller@submit')->name('submit');
        });

        Route::group(['prefix' => '100-vessel-construction-meeting', 'as' => '100-vessel-construction-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\tarikh100pembinaanController@index')->name('index');
            Route::get('/create/{id}', 'MppiVessel\BDN\pemohon\tarikh100pembinaanController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pemohon\tarikh100pembinaanController@submit')->name('submit');
        });

        Route::group(['prefix' => '100-vessel-construction-confirmation', 'as' => '100-vessel-construction-confirmation.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\janasurat100pembinaanController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\janasurat100pembinaanController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\janasurat100pembinaanController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\janasurat100pembinaanController@submit')->name('submit');
        });

        Route::group(['prefix' => '100-vessel-construction-report', 'as' => '100-vessel-construction-report.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\laporan100Controller@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\laporan100Controller@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\laporan100Controller@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\laporan100Controller@submit')->name('submit');
        });

        Route::group(['prefix' => '100-vessel-construction-report-review', 'as' => '100-vessel-construction-report-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanlaporan100Controller@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanlaporan100Controller@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanlaporan100Controller@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanlaporan100Controller@submit')->name('submit');
        });

        Route::group(['prefix' => 'review-and-support', 'as' => 'review-and-support.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakDanSokongController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakDanSokongController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakDanSokongController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakDanSokongController@submit')->name('submit');
        });

        Route::group(['prefix' => 'result-letter-generation', 'as' => 'result-letter-generation.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\janasuratKeputusanController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\janasuratKeputusanController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\janasuratKeputusanController@submit')->name('submit');
        });

        Route::group(['prefix' => 'slp-activity-declaration', 'as' => 'slp-activity-declaration.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\mengisiSLPController@index')->name('index');
            Route::get('/create/{id}', 'MppiVessel\BDN\pemohon\mengisiSLPController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pemohon\mengisiSLPController@submit')->name('submit');
        });

        Route::group(['prefix' => 'slp-activity-review', 'as' => 'slp-activity-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanSlpController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanSlpController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanSlpController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanSlpController@submit')->name('submit');
        });

        Route::group(['prefix' => 'vessel-inspection-meeting', 'as' => 'vessel-inspection-meeting.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\tarikhPeriksaController@index')->name('index');
            Route::get('/create/{id}', 'MppiVessel\BDN\pemohon\tarikhPeriksaController@create')->name('create');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pemohon\tarikhPeriksaController@submit')->name('submit');
        });

        Route::group(['prefix' => 'vessel-inspection-meeting-decision', 'as' => 'vessel-inspection-meeting-decision.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\janasuratPendaftaranVeselController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\janasuratPendaftaranVeselController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\janasuratPendaftaranVeselController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\janasuratPendaftaranVeselController@submit')->name('submit');
        });

        Route::group(['prefix' => 'lpi-form', 'as' => 'lpi-form.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\borangLpiController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\borangLpiController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\borangLpiController@save')->name('save');
            Route::post('/deleteFile/{id}', 'MppiVessel\BDN\pegawai\borangLpiController@deleteFile')->name('deleteFile');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\borangLpiController@submit')->name('submit');
        });

        Route::group(['prefix' => 'lpi-review', 'as' => 'lpi-review.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanLpiController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\semakanLpiController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanLpiController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanLpiController@submit')->name('submit');
        });

        Route::group(['prefix' => 'ssd-number', 'as' => 'ssd-number.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\ssdGeranLamaController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\ssdGeranLamaController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\ssdGeranLamaController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\ssdGeranLamaController@submit')->name('submit');
        });

        Route::group(['prefix' => 'payment-filling', 'as' => 'payment-filling.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\terimaResitController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\terimaResitController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\terimaResitController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\terimaResitController@submit')->name('submit');
        });

        Route::group(['prefix' => 'payment-confirm', 'as' => 'payment-confirm.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\semakanBayaranController@index')->name('index');
            Route::get('/{encrypted_id}', 'MppiVessel\BDN\pegawai\semakanBayaranController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\semakanBayaranController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\semakanBayaranController@submit')->name('submit');
        });

        Route::group(['prefix' => 'generate-card', 'as' => 'generate-card.'], function () {
            Route::get('/', 'MppiVessel\BDN\pegawai\cetakanKadController@index')->name('index');
            Route::get('/{id}', 'MppiVessel\BDN\pegawai\cetakanKadController@create')->name('create');
            Route::post('/save/{id}', 'MppiVessel\BDN\pegawai\cetakanKadController@save')->name('save');
            Route::post('/submit/{id}', 'MppiVessel\BDN\pegawai\cetakanKadController@submit')->name('submit');
            Route::post('/verify-pin/{id}', 'MppiVessel\BDN\pegawai\cetakanKadController@verifyPin')->name('verify-pin');
            Route::get('/print-card/{id}', 'MppiVessel\BDN\pegawai\cetakanKadController@printCard')->name('print-card');
        });

    });
    //azim

    // Azrul------------------------------------------------------------------------------------------------------------
    //Modul PPTPU
    Route::prefix('pptpu')->name('pptpu.')->controller("PptpuController")->group(function () {
        Route::get('/borang', 'pptpu')->name('form');
        Route::match(['get', 'post'], '/senarai', 'pptpu_list')->name('list');
        Route::get('/edit/{id}', 'pptpu_edit')->name('edit');
        // Route::get('/get-vessel-tool/{id}', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-vessel-tool', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-application-list', 'getApplicationList')->name('getApplicationList');
        Route::post('/saveform', 'store')->name('saveform');
        Route::post('/deleteform', 'destroy')->name('deleteform');
        Route::post('/updateformpptpu', 'update')->name('updateformpptpu');
        Route::get('/surat-keputusan/{id}', 'suratKeputusan')->name('suratKeputusan');

        // Route::post('/rayuan', 'rayuan_submit')->name('rayuan');
        Route::get('/atf-cetak', 'atf')->name('atf');
        Route::get('/atf', 'senaraiKelulusanAtf')->name('senaraiKelulusanAtf');
        Route::get('/perakuan-atf/{id}/{uuid}', 'perakuanAtf')->name('perakuanAtf');
        Route::post('/perakuan-atf-submit', 'perakuanAtfTerima')->name('perakuanAtfTerima');
        Route::get('/rayuan-permohonan/{id}', 'rayuanForm')->name('rayuanForm');
        Route::post('/rayuan-submit', 'rayuan_submit')->name('rayuanSubmit');

        //sample
        Route::get('/sample-form', 'form_sample')->name('form_sample');

        // pegawai semakan
        Route::get('/senarai_semak_permohonan', 'fadList')->name('fad_list');
        Route::get('/serahan_ssd_lama', 'ssdLama')->name('ssd_lama');
        Route::post('/semakan/submit', 'review_submit')->name('reviewSubmit');
        Route::get('/semakan/{id}/{user_id}', 'pptpu_review')->name('review');
        Route::get('/semakan_atf/{id}/{user_id}', 'atf_review')->name('atf_review');
        Route::get('/semakan_serahan_ssd_lama/{id}/{user_id}', 'ssd_review')->name('ssdReview');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran/{id}/{user_id}', 'tambahButiranPembayaran')->name('tambahButiranPembayaran');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran_atf/{id}/{user_id}', 'tambahButiranPembayaranAtf')->name('tambahButiranPembayaranAtf');
        Route::get('/pembayaran_pptpu', 'pembayaranList')->name('pembayaran_list');
        Route::post('/pembayaran/tambah', 'pembayaran_submit')->name('pembayaranSubmit');
        Route::post('/pembayaran/tambah-atf', 'pembayaran_submit_atf')->name('pembayaran_submit_atf');
        Route::post('/serahan_ssd_lama', 'serahSsdLama')->name('serahSsdLama');
        Route::post('/kemaskini_ssd_baru', 'ssdBaru')->name('ssdBaru');
        Route::get('/cetak_ssd/{id}', 'cetakKad')->name('cetak_ssd');
        Route::post('/carian_permohonan_pin', 'checkPinApp')->name('checkPinApp');
        Route::get('/senarai-kelulusan-atf', 'senaraiAtf')->name('senaraiAtf');
        Route::get('/kelulusan-atf', 'cetakAtf')->name('cetakAtf');
        Route::get('/sijil-atf', 'sijilAtf')->name('sijilAtf');
        Route::post('/upload-sijil-atf', 'uploadSijilAtf')->name('uploadSijilAtf');
        Route::get('/pembayaran-atf', 'bayarAtf')->name('bayarAtf');
        Route::post('/update-atf-received', 'updateAtfReceived')->name('updateAtfReceived');
    });

    // Azrul------------------------------------------------------------------------------------------------------------


    });

    // Zaf------------------------------------------------------------------------------------------------------------

    // PP-LVP-01-A
    Route::group(['prefix' => 'vessel-license-termination', 'as' => 'vessel-license-termination.'], function () {
        Route::get('/', [VesselLicenseTerminationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseTerminationController::class, 'index'])->name('index-alias');
        Route::get('/create', [VesselLicenseTerminationController::class, 'create'])->name('create');
        Route::post('/', [VesselLicenseTerminationController::class, 'store'])->name('store');
        Route::get('/{id}', [VesselLicenseTerminationController::class, 'show'])->name('show');
        Route::get('/{id}/review', [VesselLicenseTerminationController::class, 'reviewForm'])->name('review.form');
        Route::post('/{id}/review', [VesselLicenseTerminationController::class, 'reviewSubmit'])->name('review.submit');
    });

    // PP-LVP-01-B
    Route::group(['prefix' => 'vessel-license-cancellation', 'as' => 'vessel-license-cancellation.'], function () {
        Route::get('/', [VesselLicenseCancellationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseCancellationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseCancellationController::class, 'search'])->name('search');
        Route::get('/select-type', [VesselLicenseCancellationController::class, 'selectCancellationType'])->name('select-type');
        Route::post('/select-type', [VesselLicenseCancellationController::class, 'storeCancellationType'])->name('select-type.store');
        Route::get('/upload-lucut-hak', [VesselLicenseCancellationController::class, 'uploadLucutHak'])->name('upload-lucut-hak');
        Route::get('/upload-arahan-pembatalan', [VesselLicenseCancellationController::class, 'uploadArahanPembatalan'])->name('upload-arahan-pembatalan');
        Route::get('/upload-arahan-gantung', [VesselLicenseCancellationController::class, 'uploadArahanGantung'])->name('upload-arahan-gantung');
        Route::get('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'maklumatLesenLama'])->name('maklumat-lesen-lama');
        Route::post('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'storeMaklumatLesenLama'])->name('maklumat-lesen-lama.store');
        Route::get('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::post('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::get('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::post('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::get('/{cancellationId}/document/{documentId}/preview', [VesselLicenseCancellationController::class, 'previewDocument'])->name('preview.document');
        Route::get('/{cancellationId}/document/{documentId}/download', [VesselLicenseCancellationController::class, 'downloadDocument'])->name('download.document');
        Route::delete('/document/{id}', [VesselLicenseCancellationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseCancellationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-01-C
    Route::group(['prefix' => 'vessel-license-reactivation', 'as' => 'vessel-license-reactivation.'], function () {
        Route::get('/', [VesselLicenseReactivationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseReactivationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseReactivationController::class, 'search'])->name('search');
        Route::get('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review');
        Route::post('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review.store');
        Route::get('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify');
        Route::post('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify.store');
        Route::get('/{id}/download/{type}', [VesselLicenseReactivationController::class, 'downloadPdf'])->name('download.pdf')->where('type', 'surat_kpp|surat_tarik');
        Route::get('/{reactivationId}/document/{documentId}/download', [VesselLicenseReactivationController::class, 'downloadDocument'])->name('download.document');
        Route::get('/{reactivationId}/document/{documentId}/preview', [VesselLicenseReactivationController::class, 'previewDocument'])->name('preview.document');
        Route::delete('/document/{id}', [VesselLicenseReactivationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseReactivationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-02
    Route::group(['prefix' => 'licenseReplacement', 'as' => 'licenseReplacement.'], function () {
        Route::get('/', 'LicenseReplaceController@index')->name('index');
        Route::get('/fad-semakan-dokumen', 'LicenseReplaceController@fadSemakanDokumen')->name('fadSemakanDokumen');
        Route::get('/fad-laporan-lpi', 'LicenseReplaceController@fadLaporanLPI')->name('fadLaporanLPI');
        Route::get('/kdp-tarikh-lpi', 'LicenseReplaceController@kdpTarikhLPI')->name('kdpTarikhLPI');
        Route::get('/kdp-semakan', 'LicenseReplaceController@kdpSemakan')->name('kdpSemakan');
        Route::get('/kdp-keputusan', 'LicenseReplaceController@kdpKeputusan')->name('kdpKeputusan');
        Route::get('/kdp-maklumat-ssd', 'LicenseReplaceController@kdpMaklumatSSD')->name('kdpMaklumatSSD');
        Route::get('/kdp-semakan-pembayaran', 'LicenseReplaceController@kdpSemakanPembayaran')->name('kdpSemakanPembayaran');
        Route::get('/kdp-cetak-lesen', 'LicenseReplaceController@kdpCetakLesen')->name('kdpCetakLesen');
        Route::get('/ppw-semakan', 'LicenseReplaceController@ppwSemakan')->name('ppwSemakan');
        Route::get('/fan-semakan', 'LicenseReplaceController@fanSemakan')->name('fanSemakan');
        Route::get('/kcspt-semakan', 'LicenseReplaceController@kcsptSemakan')->name('kcsptSemakan');
        Route::get('/ppn-sokongan', 'LicenseReplaceController@ppnSokongan')->name('ppnSokongan');
        Route::get('/ppn-keputusan', 'LicenseReplaceController@ppnKeputusan')->name('ppnKeputusan');
        Route::get('/jpls-sokongan', 'LicenseReplaceController@jplsSokongan')->name('jplsSokongan');
        Route::get('/jpls-keputusan', 'LicenseReplaceController@jplsKeputusan')->name('jplsKeputusan');
        Route::get('/ppl-semakan', 'LicenseReplaceController@pplSemakan')->name('pplSemakan');
        Route::get('/kcl-semakan', 'LicenseReplaceController@kclSemakan')->name('kclSemakan');
        Route::get('/kcl-laporan-lpi', 'LicenseReplaceController@kclLaporanLPI')->name('kclLaporanLPI');
        Route::get('/pkej-tarikh-lpi', 'LicenseReplaceController@pkejTarikhLPI')->name('pkejTarikhLPI');
        Route::get('/pkej-laporan-lpi', 'LicenseReplaceController@pkejLaporanLPI')->name('pkejLaporanLPI');
        Route::get('/pkspt-semakan', 'LicenseReplaceController@pksptSemakan')->name('pksptSemakan');
        Route::get('/rayuan-senarai', 'LicenseReplaceController@rayuanIndex')->name('rayuanIndex');
        Route::get('/pembayaran-senarai', 'LicenseReplaceController@pembayaranIndex')->name('pembayaranIndex');
        Route::get('/gantiLesen', 'LicenseReplaceController@create')->name('gantiLesen');
        Route::post('/mohon', 'LicenseReplaceController@store')->name('mohon');
        Route::get('/{id}', 'LicenseReplaceController@show')->name('show');
        Route::get('/hilang/{id}', 'LicenseReplaceController@editHilang')->name('hilang');
        Route::get('/rosak/{id}', 'LicenseReplaceController@editRosak')->name('rosak');
        Route::put('/{id}', 'LicenseReplaceController@update')->name('update');
        Route::delete('/deleteDocument/{id}', 'LicenseReplaceController@deleteDocument')->name('deleteDocument');
        Route::get('/semakan/{id}', 'LicenseReplaceController@semakan')->name('semakan');
        Route::post('/hantarSemakan/{id}', 'LicenseReplaceController@hantarSemakan')->name('hantarSemakan');
        Route::get('/tarikhLPI/{id}', 'LicenseReplaceController@tarikhLPI')->name('tarikhLPI');
        Route::post('/hantarTarikhLPI/{id}', 'LicenseReplaceController@hantarTarikhLPI')->name('hantarTarikhLPI');
        Route::get('/laporanLPI/{id}', 'LicenseReplaceController@laporanLPI')->name('laporanLPI');
        Route::get('/semaklaporanLPI/{id}', 'LicenseReplaceController@semaklaporanLPI')->name('semaklaporanLPI');
        Route::post('/hantarMaklumatPemilik/{id}', 'LicenseReplaceController@hantarMaklumatPemilik')->name('hantarMaklumatPemilik');
        Route::post('/hantarMaklumatVesel/{id}', 'LicenseReplaceController@hantarMaklumatVesel')->name('hantarMaklumatVesel');
        Route::post('/hantarMaklumatEnjin/{id}', 'LicenseReplaceController@hantarMaklumatEnjin')->name('hantarMaklumatEnjin');
        Route::post('/hantarPeralatan/{id}', 'LicenseReplaceController@hantarPeralatan')->name('hantarPeralatan');
        Route::post('/hantarButiranPemeriksaan/{id}', 'LicenseReplaceController@hantarButiranPemeriksaan')->name('hantarButiranPemeriksaan');
        Route::post('/hantarGambarPemeriksaan/{id}', 'LicenseReplaceController@hantarGambarPemeriksaan')->name('hantarGambarPemeriksaan');
        Route::get('/lesenLama/{id}', 'LicenseReplaceController@lesenLama')->name('lesenLama');
        Route::post('/hantarNoSsd/{id}', 'LicenseReplaceController@hantarNoSsd')->name('hantarNoSsd');
        Route::get('/butiranPembayaran/{id}', 'LicenseReplaceController@butiranBayaran')->name('butiranBayaran');
        Route::get('/lihatButiranPembayaran/{id}', 'LicenseReplaceController@lihatButiranBayaran')->name('lihatButiranBayaran');
        Route::post('/hantarButiranBayaran/{id}', 'LicenseReplaceController@hantarButiranBayaran')->name('hantarButiranBayaran');
        Route::get('/semakanPembayaran/{id}', 'LicenseReplaceController@semakBayaran')->name('semakBayaran');
        Route::get('/ambilDokumenBayaran/{id}', 'LicenseReplaceController@ambilDokumenBayaran')->name('ambilDokumenBayaran');
        Route::get('/ambilDokumen/{id}', 'LicenseReplaceController@ambilDokumen')->name('ambilDokumen');
        Route::post('/hantarSemakanBayaran/{id}', 'LicenseReplaceController@hantarSemakanBayaran')->name('hantarSemakanBayaran');
        Route::get('/cetakLesen/{id}', 'LicenseReplaceController@cetakLesen')->name('cetakLesen');
        Route::post('/hantarCetakLesen/{id}', 'LicenseReplaceController@hantarCetakLesen')->name('hantarCetakLesen');
        Route::get('/rayuan/{id}', 'LicenseReplaceController@rayuan')->name('rayuan');
        Route::post('/hantarRayuan/{id}', 'LicenseReplaceController@hantarRayuan')->name('hantarRayuan');
        Route::get('/lihatRayuan/{id}', 'LicenseReplaceController@lihatRayuan')->name('lihatRayuan');
        Route::get('/semakRayuan/{id}', 'LicenseReplaceController@semakRayuan')->name('semakRayuan');
        Route::post('/hantarSemakanRayuan/{id}', 'LicenseReplaceController@hantarSemakanRayuan')->name('hantarSemakanRayuan');
        Route::get('/kejuruteraan/{id}', 'LicenseReplaceController@kejuruteraan')->name('kejuruteraan');
        Route::post('/hantarKejuruteraan/{id}', 'LicenseReplaceController@hantarKejuruteraan')->name('hantarKejuruteraan');
        Route::get('/lihatKejuruteraan/{id}', 'LicenseReplaceController@lihatKejuruteraan')->name('lihatKejuruteraan');
        Route::get('/cetakKeputusan/{id}', 'LicenseReplaceController@cetakKeputusan')->name('cetakKeputusan');
        Route::get('/janaLesen/{id}', 'LicenseReplaceController@janaLesen')->name('janaLesen');
    });

    // PP-LVP-03
    Route::group(['prefix' => 'vessel', 'as' => 'vessel.'], function () {
        Route::get('/vessel-change-request', 'VesselNoChangeController@vesselChangeRequest')->name('vessel-change-request');
        Route::get('/vessel-change-request/create', 'VesselNoChangeController@createVesselChangeRequest')->name('vessel-change-request.create');
        Route::post('/vessel-change-request/create', 'VesselNoChangeController@storeVesselChangeRequest')->name('vessel-change-request.store');
        Route::get('/vessel-change-request/{id}/view', 'VesselNoChangeController@viewVesselChangeRequest')->name('vessel-change-request.view');
        Route::post('/vessel-change-request/{id}/upload-document', 'VesselNoChangeController@uploadVesselChangeDocument')->name('vessel-change-request.upload-document');
        Route::delete('/vessel-change-request/{id}/support-docs/{index}', 'VesselNoChangeController@deleteSupportDocument')->name('vessel-change-request.delete-document');
        Route::post('/vessel-change-request/{id}/resubmit', 'VesselNoChangeController@resubmit')->name('vessel-change-request.resubmit');
        Route::post('/vessel-change-request/{id}/set-tarikh-lpi', 'VesselNoChangeController@setTarikhLpi')->name('vessel-change-request.settarikhlpi');
        Route::post('/vessel-change-request/{id}/sahkan-tarikh-lpi', 'VesselNoChangeController@sahkanTarikhLpi')->name('vessel-change-request.sahkantarikhlpi');
        Route::post('/vessel-change-request/{id}/updatetindakan', 'VesselNoChangeController@updatetindakan')->name('vessel-change-request.updatetindakan');
        Route::delete('/vessel-change-request/{id}/reject-document', 'VesselNoChangeController@rejectDocument')->name('vessel-change-request.reject-document');
        Route::put('/vessel-change-request/{id}/toggle-verification', 'VesselNoChangeController@toggleVerification')->name('vessel-change-request.toggle-verification');
        Route::put('/vessel-change-request/{id}/updatetarikhpemeriksaan', 'VesselNoChangeController@updatetarikhpemeriksaan')->name('vessel-change-request.updatetarikhpemeriksaan');
        Route::put('/vessel-change-request/{id}/updatessdlama', 'VesselNoChangeController@updatessdlama')->name('vessel-change-request.updatessdlama');
        Route::post('/vessel-change-request/{id}/updateresit', 'VesselNoChangeController@updateResit')->name('vessel-change-request.updateresit');
        Route::post('/vessel-change-request/{id}/updatepengesahanbayaran', 'VesselNoChangeController@updatePengesahanBayaran')->name('vessel-change-request.updatepengesahanbayaran');

        // Permohonan Pelupusan Vesel - PP-LVP-08
        Route::get('/vessel-discard-request', 'VesselDiscardController@vesselDiscardRequest')->name('vessel-discard-request');
        Route::get('/vessel-discard-request/create', 'VesselDiscardController@createVesselDiscardRequest')->name('vessel-discard-request.create');
        Route::post('/vessel-discard-request/create', 'VesselDiscardController@storeVesselDiscardRequest')->name('vessel-discard-request.store');
        Route::get('/vessel-discard-request/{id}/view', 'VesselDiscardController@viewVesselDiscardRequest')->name('vessel-discard-request.view');
        Route::post('/vessel-discard-request/{id}/updatetindakan', 'VesselDiscardController@updatetindakan')->name('vessel-discard-request.updatetindakan');

        // Predefined vessels management (non-Pemohon roles)
        Route::group(['prefix' => 'predefined-vessels', 'as' => 'predefined-vessels.'], function () {
            Route::get('/', 'PredefinedVesselController@index')->name('index');
            Route::get('/create', 'PredefinedVesselController@create')->name('create');
            Route::post('/', 'PredefinedVesselController@store')->name('store');
            Route::put('/{id}/deactivate', 'PredefinedVesselController@deactivate')->name('deactivate');
            Route::delete('/{id}', 'PredefinedVesselController@destroy')->name('destroy');
        });

        // LPI Report routes
        Route::post('/vessel-lpi-report/{vesselChangeApp}', [App\Http\Controllers\VesselLpiReportController::class, 'store'])->name('vessel-lpi-report.store');
        Route::post('/vessel-discard-lpi-report/{vesselDiscard}', [App\Http\Controllers\VesselLpiReportController::class, 'storeForDiscard'])->name('vessel-lpi-report.store.discard');
        Route::put('/vessel-lpi-report/{vesselLpiReport}', [App\Http\Controllers\VesselLpiReportController::class, 'update'])->name('vessel-lpi-report.update');
    });
    // Zaf------------------------------------------------------------------------------------------------------------

    // Rais ------------------------------------------------------------------------------------------------------------

    Route::group(['prefix' => 'mppi-vessel-application-veselzonab', 'as' => 'mppi-vessel-application-veselzonab.'], function () {

        //
        Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
            Route::get('/', 'VeselZonAB\BDN\pemohon\permohonanController@index')->name('index');
            Route::get('/create', 'VeselZonAB\BDN\pemohon\permohonanController@create')->name('create');
            Route::post('/submit', 'VeselZonAB\BDN\pemohon\permohonanController@store')->name('submit');
>>>>>>> testerebi/pali_MS04&MS05_2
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

        Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
            Route::get('/', 'VeselMppi\BDN\pegawai\minitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@submit')->name('submit');
            Route::post('/preview/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@preview')->name('preview');
        });

        Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
<<<<<<< HEAD
            Route::get('/', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@submit')->name('submit');
=======
            Route::get('/', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
            Route::get('/create/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
            Route::get('/preview/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@preview')->name('preview');
            Route::post('/save/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'VeselZonAB\BDN\pegawai\semakanminitMesyuaratController@submit')->name('submit');
>>>>>>> testerebi/pali_MS04&MS05_2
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

<<<<<<< HEAD
=======
        Route::group(['prefix' => 'kickoff-minute-files', 'as' => 'kickoff-minute-files.'], function () {
            Route::get('/{id}', 'VeselZonAB\BDN\pegawai\semakDanSokongController@getKickoffMinuteFiles')->name('get');
        });

>>>>>>> testerebi/pali_MS04&MS05_2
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

<<<<<<< HEAD
    });
    //azim

    // Azrul------------------------------------------------------------------------------------------------------------
    //Modul PPTPU
    Route::prefix('pptpu')->name('pptpu.')->controller("PptpuController")->group(function () {
        Route::get('/borang', 'pptpu')->name('form');
        Route::match(['get', 'post'], '/senarai', 'pptpu_list')->name('list');
        Route::get('/edit/{id}', 'pptpu_edit')->name('edit');
        // Route::get('/get-vessel-tool/{id}', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-vessel-tool', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-application-list', 'getApplicationList')->name('getApplicationList');
        Route::post('/saveform', 'store')->name('saveform');
        Route::post('/deleteform', 'destroy')->name('deleteform');
        Route::post('/updateformpptpu', 'update')->name('updateformpptpu');
        Route::get('/surat-keputusan/{id}', 'suratKeputusan')->name('suratKeputusan');

        // Route::post('/rayuan', 'rayuan_submit')->name('rayuan');
        Route::get('/atf-cetak', 'atf')->name('atf');
        Route::get('/atf', 'senaraiKelulusanAtf')->name('senaraiKelulusanAtf');
        Route::get('/perakuan-atf/{id}/{uuid}', 'perakuanAtf')->name('perakuanAtf');
        Route::post('/perakuan-atf-submit', 'perakuanAtfTerima')->name('perakuanAtfTerima');
        Route::get('/rayuan-permohonan/{id}', 'rayuanForm')->name('rayuanForm');
        Route::post('/rayuan-submit', 'rayuan_submit')->name('rayuanSubmit');

        //sample
        Route::get('/sample-form', 'form_sample')->name('form_sample');

        // pegawai semakan
        Route::get('/senarai_semak_permohonan', 'fadList')->name('fad_list');
        Route::get('/serahan_ssd_lama', 'ssdLama')->name('ssd_lama');
        Route::post('/semakan/submit', 'review_submit')->name('reviewSubmit');
        Route::post('/document', 'saveDokumen')->name('saveDokumen');
        Route::get('/semakan/{id}/{user_id}', 'pptpu_review')->name('review');
        Route::get('/semakan_atf/{id}/{user_id}', 'atf_review')->name('atf_review');
        Route::get('/semakan_serahan_ssd_lama/{id}/{user_id}', 'ssd_review')->name('ssdReview');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran/{id}/{user_id}', 'tambahButiranPembayaran')->name('tambahButiranPembayaran');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran_atf/{id}/{user_id}', 'tambahButiranPembayaranAtf')->name('tambahButiranPembayaranAtf');
        Route::get('/pembayaran_pptpu', 'pembayaranList')->name('pembayaran_list');
        Route::post('/pembayaran/tambah', 'pembayaran_submit')->name('pembayaranSubmit');
        Route::post('/pembayaran/tambah-atf', 'pembayaran_submit_atf')->name('pembayaran_submit_atf');
        Route::post('/serahan_ssd_lama', 'serahSsdLama')->name('serahSsdLama');
        Route::post('/kemaskini_ssd_baru', 'ssdBaru')->name('ssdBaru');
        Route::get('/cetak_ssd/{id}', 'cetakKad')->name('cetak_ssd');
        Route::post('/carian_permohonan_pin', 'checkPinApp')->name('checkPinApp');
        Route::get('/senarai-kelulusan-atf', 'senaraiAtf')->name('senaraiAtf');
        Route::get('/kelulusan-atf', 'cetakAtf')->name('cetakAtf');
        Route::get('/sijil-atf', 'sijilAtf')->name('sijilAtf');
        Route::post('/upload-sijil-atf', 'uploadSijilAtf')->name('uploadSijilAtf');
        Route::get('/pembayaran-atf', 'bayarAtf')->name('bayarAtf');
        Route::post('/update-atf-received', 'updateAtfReceived')->name('updateAtfReceived');
    });

    // Azrul------------------------------------------------------------------------------------------------------------

    //KPV01 dan KPV02 START  NAZRAN
    Route::group(['prefix' => 'kpv0102', 'as' => 'kpv0102.'], function () {
    Route::group(['prefix' => 'permohonanLesenVesel', 'as' => 'permohonanLesenVesel.'], function () {
        Route::get('/', [VesselLicenseController::class, 'index'])->name('index');
        Route::get('/create', [VesselLicenseController::class, 'create'])->name('create.vessel.license');
        Route::post('/store', [VesselLicenseController::class, 'newApplication'])->name('store.vessel.license');
        Route::get('/edit/step-2', [VesselLicenseController::class, 'applicationInfo'])->name('step2');
        Route::get('/edit/step-3', [VesselLicenseController::class, 'submitDocument'])->name('step3');
        Route::get('/edit/step-4', [VesselLicenseController::class, 'confirmation'])->name('step4');
        Route::get('/edit/step-1', [VesselLicenseController::class, 'editStep1'])->name('step-1.edit');

        //View
        Route::get('/view/step-1/{id}', [VesselLicenseController::class, 'viewStage1'])->name('step-1.view');
        Route::get('/view/step-2/{id}', [VesselLicenseController::class, 'viewStage2'])->name('step-2.view');
        Route::get('/view/step-3/{id}', [VesselLicenseController::class, 'viewStage3'])->name('step-3.view');
        Route::get('/view/step-4/{id}', [VesselLicenseController::class, 'viewStage4'])->name('step-4.view');
        Route::get('/view/interview-result/{id}', [VesselLicenseController::class, 'viewInterviewResult'])->name('interview.result.view');
        Route::get('/view/interview/{id}', [VesselLicenseController::class, 'viewInterview'])->name('interview.view');

        Route::post('/update/step-1', [VesselLicenseController::class, 'editApplicationStage1'])->name('step-1.update');
        Route::post('/update/step-2', [VesselLicenseController::class, 'editApplicationStage2'])->name('step-2.update');
        Route::post('/update/step-3', [VesselLicenseController::class, 'storeDocument'])->name('step-3.document');
        Route::post('/update/step-4', [VesselLicenseController::class, 'agreeTerms'])->name('step-4.agreeTerms');
        Route::get('/vessel-form/binabaru', function (Illuminate\Http\Request $request) {
            $jenisPerolehan = $request->query('jenis_perolehan');
            return view('app.vessel_license_applicant.partials.binabaru', compact('jenisPerolehan'));
        })->name('vessel-form.binabaru');

        Route::get('/vessel-form/terpakai', function (Illuminate\Http\Request $request) {
            $jenisPerolehan = $request->query('jenis_perolehan');
            return view('app.vessel_license_applicant.partials.terpakai', compact('jenisPerolehan'));
        })->name('vessel-form.terpakai');

        Route::get('/suratKelulusanKPV0102/{id}', [VesselLicenseController::class, 'suratKelulusanKPV0102'])->name('suratKelulusanKPV0102');

        // AJAX endpoint for district population
        Route::get('/districts/{state}', [VesselLicenseController::class, 'getDistrictsByState'])->name('districts.by.state');

        Route::get('/interview/{id}', [VesselLicenseController::class, 'interview'])->name('interview');
        Route::post('/update/interview/{id}', [VesselLicenseController::class, 'updateInterview'])->name('interview.update');
        Route::post('/update/application-result/{id}', [VesselLicenseController::class, 'updateInterviewResult'])->name('application.result.update');

        //Pertukaran Syarat Diluluskan
        Route::get('/change-condition/approve/{id}', [VesselLicenseController::class, 'viewInterviewResultUpdated'])->name('change.condition.approve');
    });

    Route::group(['prefix' => 'permohonanLesenVesel/internal', 'as' => 'permohonanLesenVesel.internal.'], function () {
        Route::get('/', [VesselLicenseReviewerController::class, 'index'])->name('index');
        Route::get('/review/applicant/{id}', [VesselLicenseReviewerController::class, 'applicantInformation'])->name('review.pemohon');
        Route::get('/review/application/{id}', [VesselLicenseReviewerController::class, 'applicationInformation'])->name('review.permohonan');
        Route::get('/review/document/{id}', [VesselLicenseReviewerController::class, 'document'])->name('review.dokumen');
        Route::post('/review/verify-document/{id}', [VesselLicenseReviewerController::class, 'verifyDocument'])->name('verify.document');
        Route::get('/review/status/{id}', [VesselLicenseReviewerController::class, 'applicationStatus'])->name('review.status');
        Route::get('/review/action/{id}', [VesselLicenseReviewerController::class, 'action'])->name('review.action');
        Route::get('/review/interview-action/{id}', [VesselLicenseReviewerController::class, 'getInterviewResult'])->name('interview.action');
        Route::post('/update/review/{id}', [VesselLicenseReviewerController::class, 'submitAction'])->name('review.submit');
        Route::post('/interview/result-update/{id}', [VesselLicenseReviewerController::class, 'updateInterviewResult'])->name('interview.result.update');
        Route::get('/review/check-interview-result/{id}', [VesselLicenseReviewerController::class, 'checkInterviewResult'])->name('check.interview.result');
        Route::post('/update/check-interview-result/{id}', [VesselLicenseReviewerController::class, 'updateCheckInterviewResult'])->name('check.interview.result.update');
        Route::get('/list/interview', [VesselLicenseInterviewController::class, 'interviewList'])->name('interview.list');
        Route::post('/confirm/interview/{id}', [VesselLicenseInterviewController::class, 'confirmInterview'])->name('interview.confirm');
        Route::post('/interview/ulasan/bulk', [VesselLicenseInterviewController::class, 'bulkUpdateUlasan'])->name('interview.ulasan');

        Route::get('/interview/result/{id}', [VesselLicenseInterviewController::class, 'applicationResult'])->name('interview.result');
        Route::post('/interview/final/result/update/{id}', [VesselLicenseInterviewController::class, 'updateFinalResult'])->name('interview.final.update');

        Route::get('/review/offer/reject/{id}', [VesselLicenseReviewerController::class, 'applicantRejectOffer'])->name('offer.reject');
        Route::post('/update/offer-kct/reject/{id}', [VesselLicenseReviewerController::class, 'changeRequestSupportKCT'])->name('offer.validate.kct');

        Route::get('/review/changes/pk/{id}', [VesselLicenseReviewerController::class, 'pkApprovalChangeCondition'])->name('offer.pk');
        Route::post('/review/update/pk/{id}', [VesselLicenseReviewerController::class, 'pkApprovalChangeUpdate'])->name('offer.pk.update');

        Route::get('/interview/reschedule/{id}', [VesselLicenseInterviewController::class, 'rescheduleInterview'])->name('interview.reschedule');
        Route::post('/interview/reschedule/update/{id}', [VesselLicenseInterviewController::class, 'updateRescheduleInterview'])->name('interview.reschedule.update');

        Route::get('/application/change-condition/{id}', [VesselLicenseReviewerController::class, 'pptChangeCondition'])->name('ppt.change.condition');
        Route::post('/application/change-condition/update/{id}', [VesselLicenseReviewerController::class, 'pptChangeConditionUpdate'])->name('ppt.change.condition.update');
    });
    Route::group(['prefix' => 'bakul-temuduga', 'as' => 'bakulTemuduga.internal.'], function () {
        Route::get('/', [VesselLicenseInterviewController::class, 'index'])->name('index');
        Route::post('/update/{id}', [VesselLicenseInterviewController::class, 'update'])->name('update');
    });
    //KPV01 dan KPV02 END NAZRAN
    });
=======
        Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
            Route::get('/', 'VeselZonAB\BDN\pegawai\meetingController@index')->name('index');
            Route::get('/index2', 'VeselZonAB\BDN\pegawai\meetingController@index2')->name('index2');
            Route::post('/meetings', 'VeselZonAB\BDN\pegawai\meetingController@store')->name('meetings.store');
            Route::post('/meetingsContent', 'VeselZonAB\BDN\pegawai\meetingController@store2')->name('meetingsContent.store');
            Route::get('/preview/{meeting_id}', 'VeselZonAB\BDN\pegawai\meetingController@preview')->name('preview');
            Route::get('/documents/{application_id}', 'VeselZonAB\BDN\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
        });
>>>>>>> testerebi/pali_MS04&MS05_2

    });

    // Zaf------------------------------------------------------------------------------------------------------------

    // PP-LVP-01-A
    Route::group(['prefix' => 'vessel-license-termination', 'as' => 'vessel-license-termination.'], function () {
        Route::get('/', [VesselLicenseTerminationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseTerminationController::class, 'index'])->name('index-alias');
        Route::get('/create', [VesselLicenseTerminationController::class, 'create'])->name('create');
        Route::post('/', [VesselLicenseTerminationController::class, 'store'])->name('store');
        Route::get('/{id}', [VesselLicenseTerminationController::class, 'show'])->name('show');
        Route::get('/{id}/review', [VesselLicenseTerminationController::class, 'reviewForm'])->name('review.form');
        Route::post('/{id}/review', [VesselLicenseTerminationController::class, 'reviewSubmit'])->name('review.submit');
    });

    // PP-LVP-01-B
    Route::group(['prefix' => 'vessel-license-cancellation', 'as' => 'vessel-license-cancellation.'], function () {
        Route::get('/', [VesselLicenseCancellationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseCancellationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseCancellationController::class, 'search'])->name('search');
        Route::get('/select-type', [VesselLicenseCancellationController::class, 'selectCancellationType'])->name('select-type');
        Route::post('/select-type', [VesselLicenseCancellationController::class, 'storeCancellationType'])->name('select-type.store');
        Route::get('/upload-lucut-hak', [VesselLicenseCancellationController::class, 'uploadLucutHak'])->name('upload-lucut-hak');
        Route::get('/upload-arahan-pembatalan', [VesselLicenseCancellationController::class, 'uploadArahanPembatalan'])->name('upload-arahan-pembatalan');
        Route::get('/upload-arahan-gantung', [VesselLicenseCancellationController::class, 'uploadArahanGantung'])->name('upload-arahan-gantung');
        Route::get('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'maklumatLesenLama'])->name('maklumat-lesen-lama');
        Route::post('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'storeMaklumatLesenLama'])->name('maklumat-lesen-lama.store');
        Route::get('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::post('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::get('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::post('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::get('/{cancellationId}/document/{documentId}/preview', [VesselLicenseCancellationController::class, 'previewDocument'])->name('preview.document');
        Route::get('/{cancellationId}/document/{documentId}/download', [VesselLicenseCancellationController::class, 'downloadDocument'])->name('download.document');
        Route::delete('/document/{id}', [VesselLicenseCancellationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseCancellationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-01-C
    Route::group(['prefix' => 'vessel-license-reactivation', 'as' => 'vessel-license-reactivation.'], function () {
        Route::get('/', [VesselLicenseReactivationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseReactivationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseReactivationController::class, 'search'])->name('search');
        Route::get('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review');
        Route::post('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review.store');
        Route::get('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify');
        Route::post('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify.store');
        Route::get('/{id}/download/{type}', [VesselLicenseReactivationController::class, 'downloadPdf'])->name('download.pdf')->where('type', 'surat_kpp|surat_tarik');
        Route::get('/{reactivationId}/document/{documentId}/download', [VesselLicenseReactivationController::class, 'downloadDocument'])->name('download.document');
        Route::get('/{reactivationId}/document/{documentId}/preview', [VesselLicenseReactivationController::class, 'previewDocument'])->name('preview.document');
        Route::delete('/document/{id}', [VesselLicenseReactivationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseReactivationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-02
    Route::group(['prefix' => 'licenseReplacement', 'as' => 'licenseReplacement.'], function () {
        Route::get('/', 'LicenseReplaceController@index')->name('index');
        Route::get('/fad-semakan-dokumen', 'LicenseReplaceController@fadSemakanDokumen')->name('fadSemakanDokumen');
        Route::get('/fad-laporan-lpi', 'LicenseReplaceController@fadLaporanLPI')->name('fadLaporanLPI');
        Route::get('/kdp-tarikh-lpi', 'LicenseReplaceController@kdpTarikhLPI')->name('kdpTarikhLPI');
        Route::get('/kdp-semakan', 'LicenseReplaceController@kdpSemakan')->name('kdpSemakan');
        Route::get('/kdp-keputusan', 'LicenseReplaceController@kdpKeputusan')->name('kdpKeputusan');
        Route::get('/kdp-maklumat-ssd', 'LicenseReplaceController@kdpMaklumatSSD')->name('kdpMaklumatSSD');
        Route::get('/kdp-semakan-pembayaran', 'LicenseReplaceController@kdpSemakanPembayaran')->name('kdpSemakanPembayaran');
        Route::get('/kdp-cetak-lesen', 'LicenseReplaceController@kdpCetakLesen')->name('kdpCetakLesen');
        Route::get('/ppw-semakan', 'LicenseReplaceController@ppwSemakan')->name('ppwSemakan');
        Route::get('/fan-semakan', 'LicenseReplaceController@fanSemakan')->name('fanSemakan');
        Route::get('/kcspt-semakan', 'LicenseReplaceController@kcsptSemakan')->name('kcsptSemakan');
        Route::get('/ppn-sokongan', 'LicenseReplaceController@ppnSokongan')->name('ppnSokongan');
        Route::get('/ppn-keputusan', 'LicenseReplaceController@ppnKeputusan')->name('ppnKeputusan');
        Route::get('/jpls-sokongan', 'LicenseReplaceController@jplsSokongan')->name('jplsSokongan');
        Route::get('/jpls-keputusan', 'LicenseReplaceController@jplsKeputusan')->name('jplsKeputusan');
        Route::get('/ppl-semakan', 'LicenseReplaceController@pplSemakan')->name('pplSemakan');
        Route::get('/kcl-semakan', 'LicenseReplaceController@kclSemakan')->name('kclSemakan');
        Route::get('/kcl-laporan-lpi', 'LicenseReplaceController@kclLaporanLPI')->name('kclLaporanLPI');
        Route::get('/pkej-tarikh-lpi', 'LicenseReplaceController@pkejTarikhLPI')->name('pkejTarikhLPI');
        Route::get('/pkej-laporan-lpi', 'LicenseReplaceController@pkejLaporanLPI')->name('pkejLaporanLPI');
        Route::get('/pkspt-semakan', 'LicenseReplaceController@pksptSemakan')->name('pksptSemakan');
        Route::get('/rayuan-senarai', 'LicenseReplaceController@rayuanIndex')->name('rayuanIndex');
        Route::get('/pembayaran-senarai', 'LicenseReplaceController@pembayaranIndex')->name('pembayaranIndex');
        Route::get('/gantiLesen', 'LicenseReplaceController@create')->name('gantiLesen');
        Route::post('/mohon', 'LicenseReplaceController@store')->name('mohon');
        Route::get('/{id}', 'LicenseReplaceController@show')->name('show');
        Route::get('/hilang/{id}', 'LicenseReplaceController@editHilang')->name('hilang');
        Route::get('/rosak/{id}', 'LicenseReplaceController@editRosak')->name('rosak');
        Route::put('/{id}', 'LicenseReplaceController@update')->name('update');
        Route::delete('/deleteDocument/{id}', 'LicenseReplaceController@deleteDocument')->name('deleteDocument');
        Route::get('/semakan/{id}', 'LicenseReplaceController@semakan')->name('semakan');
        Route::post('/hantarSemakan/{id}', 'LicenseReplaceController@hantarSemakan')->name('hantarSemakan');
        Route::get('/tarikhLPI/{id}', 'LicenseReplaceController@tarikhLPI')->name('tarikhLPI');
        Route::post('/hantarTarikhLPI/{id}', 'LicenseReplaceController@hantarTarikhLPI')->name('hantarTarikhLPI');
        Route::get('/laporanLPI/{id}', 'LicenseReplaceController@laporanLPI')->name('laporanLPI');
        Route::get('/semaklaporanLPI/{id}', 'LicenseReplaceController@semaklaporanLPI')->name('semaklaporanLPI');
        Route::post('/hantarMaklumatPemilik/{id}', 'LicenseReplaceController@hantarMaklumatPemilik')->name('hantarMaklumatPemilik');
        Route::post('/hantarMaklumatVesel/{id}', 'LicenseReplaceController@hantarMaklumatVesel')->name('hantarMaklumatVesel');
        Route::post('/hantarMaklumatEnjin/{id}', 'LicenseReplaceController@hantarMaklumatEnjin')->name('hantarMaklumatEnjin');
        Route::post('/hantarPeralatan/{id}', 'LicenseReplaceController@hantarPeralatan')->name('hantarPeralatan');
        Route::post('/hantarButiranPemeriksaan/{id}', 'LicenseReplaceController@hantarButiranPemeriksaan')->name('hantarButiranPemeriksaan');
        Route::post('/hantarGambarPemeriksaan/{id}', 'LicenseReplaceController@hantarGambarPemeriksaan')->name('hantarGambarPemeriksaan');
        Route::get('/lesenLama/{id}', 'LicenseReplaceController@lesenLama')->name('lesenLama');
        Route::post('/hantarNoSsd/{id}', 'LicenseReplaceController@hantarNoSsd')->name('hantarNoSsd');
        Route::get('/butiranPembayaran/{id}', 'LicenseReplaceController@butiranBayaran')->name('butiranBayaran');
        Route::get('/lihatButiranPembayaran/{id}', 'LicenseReplaceController@lihatButiranBayaran')->name('lihatButiranBayaran');
        Route::post('/hantarButiranBayaran/{id}', 'LicenseReplaceController@hantarButiranBayaran')->name('hantarButiranBayaran');
        Route::get('/semakanPembayaran/{id}', 'LicenseReplaceController@semakBayaran')->name('semakBayaran');
        Route::get('/ambilDokumenBayaran/{id}', 'LicenseReplaceController@ambilDokumenBayaran')->name('ambilDokumenBayaran');
        Route::get('/ambilDokumen/{id}', 'LicenseReplaceController@ambilDokumen')->name('ambilDokumen');
        Route::post('/hantarSemakanBayaran/{id}', 'LicenseReplaceController@hantarSemakanBayaran')->name('hantarSemakanBayaran');
        Route::get('/cetakLesen/{id}', 'LicenseReplaceController@cetakLesen')->name('cetakLesen');
        Route::post('/hantarCetakLesen/{id}', 'LicenseReplaceController@hantarCetakLesen')->name('hantarCetakLesen');
        Route::get('/rayuan/{id}', 'LicenseReplaceController@rayuan')->name('rayuan');
        Route::post('/hantarRayuan/{id}', 'LicenseReplaceController@hantarRayuan')->name('hantarRayuan');
        Route::get('/lihatRayuan/{id}', 'LicenseReplaceController@lihatRayuan')->name('lihatRayuan');
        Route::get('/semakRayuan/{id}', 'LicenseReplaceController@semakRayuan')->name('semakRayuan');
        Route::post('/hantarSemakanRayuan/{id}', 'LicenseReplaceController@hantarSemakanRayuan')->name('hantarSemakanRayuan');
        Route::get('/kejuruteraan/{id}', 'LicenseReplaceController@kejuruteraan')->name('kejuruteraan');
        Route::post('/hantarKejuruteraan/{id}', 'LicenseReplaceController@hantarKejuruteraan')->name('hantarKejuruteraan');
        Route::get('/lihatKejuruteraan/{id}', 'LicenseReplaceController@lihatKejuruteraan')->name('lihatKejuruteraan');
        Route::get('/cetakKeputusan/{id}', 'LicenseReplaceController@cetakKeputusan')->name('cetakKeputusan');
        Route::get('/janaLesen/{id}', 'LicenseReplaceController@janaLesen')->name('janaLesen');
    });

    // PP-LVP-03
    Route::group(['prefix' => 'vessel', 'as' => 'vessel.'], function () {
        Route::get('/vessel-change-request', 'VesselNoChangeController@vesselChangeRequest')->name('vessel-change-request');
        Route::get('/vessel-change-request/create', 'VesselNoChangeController@createVesselChangeRequest')->name('vessel-change-request.create');
        Route::post('/vessel-change-request/create', 'VesselNoChangeController@storeVesselChangeRequest')->name('vessel-change-request.store');
        Route::get('/vessel-change-request/{id}/view', 'VesselNoChangeController@viewVesselChangeRequest')->name('vessel-change-request.view');
        Route::post('/vessel-change-request/{id}/upload-document', 'VesselNoChangeController@uploadVesselChangeDocument')->name('vessel-change-request.upload-document');
        Route::delete('/vessel-change-request/{id}/support-docs/{index}', 'VesselNoChangeController@deleteSupportDocument')->name('vessel-change-request.delete-document');
        Route::post('/vessel-change-request/{id}/resubmit', 'VesselNoChangeController@resubmit')->name('vessel-change-request.resubmit');
        Route::post('/vessel-change-request/{id}/set-tarikh-lpi', 'VesselNoChangeController@setTarikhLpi')->name('vessel-change-request.settarikhlpi');
        Route::post('/vessel-change-request/{id}/sahkan-tarikh-lpi', 'VesselNoChangeController@sahkanTarikhLpi')->name('vessel-change-request.sahkantarikhlpi');
        Route::post('/vessel-change-request/{id}/updatetindakan', 'VesselNoChangeController@updatetindakan')->name('vessel-change-request.updatetindakan');
        Route::delete('/vessel-change-request/{id}/reject-document', 'VesselNoChangeController@rejectDocument')->name('vessel-change-request.reject-document');
        Route::put('/vessel-change-request/{id}/toggle-verification', 'VesselNoChangeController@toggleVerification')->name('vessel-change-request.toggle-verification');
        Route::put('/vessel-change-request/{id}/updatetarikhpemeriksaan', 'VesselNoChangeController@updatetarikhpemeriksaan')->name('vessel-change-request.updatetarikhpemeriksaan');
        Route::put('/vessel-change-request/{id}/updatessdlama', 'VesselNoChangeController@updatessdlama')->name('vessel-change-request.updatessdlama');
        Route::post('/vessel-change-request/{id}/updateresit', 'VesselNoChangeController@updateResit')->name('vessel-change-request.updateresit');
        Route::post('/vessel-change-request/{id}/updatepengesahanbayaran', 'VesselNoChangeController@updatePengesahanBayaran')->name('vessel-change-request.updatepengesahanbayaran');

        // Permohonan Pelupusan Vesel - PP-LVP-08
        Route::get('/vessel-discard-request', 'VesselDiscardController@vesselDiscardRequest')->name('vessel-discard-request');
        Route::get('/vessel-discard-request/create', 'VesselDiscardController@createVesselDiscardRequest')->name('vessel-discard-request.create');
        Route::post('/vessel-discard-request/create', 'VesselDiscardController@storeVesselDiscardRequest')->name('vessel-discard-request.store');
        Route::get('/vessel-discard-request/{id}/view', 'VesselDiscardController@viewVesselDiscardRequest')->name('vessel-discard-request.view');
        Route::post('/vessel-discard-request/{id}/updatetindakan', 'VesselDiscardController@updatetindakan')->name('vessel-discard-request.updatetindakan');

        // Predefined vessels management (non-Pemohon roles)
        Route::group(['prefix' => 'predefined-vessels', 'as' => 'predefined-vessels.'], function () {
            Route::get('/', 'PredefinedVesselController@index')->name('index');
            Route::get('/create', 'PredefinedVesselController@create')->name('create');
            Route::post('/', 'PredefinedVesselController@store')->name('store');
            Route::put('/{id}/deactivate', 'PredefinedVesselController@deactivate')->name('deactivate');
            Route::delete('/{id}', 'PredefinedVesselController@destroy')->name('destroy');
        });

        // LPI Report routes
        Route::post('/vessel-lpi-report/{vesselChangeApp}', [App\Http\Controllers\VesselLpiReportController::class, 'store'])->name('vessel-lpi-report.store');
        Route::post('/vessel-discard-lpi-report/{vesselDiscard}', [App\Http\Controllers\VesselLpiReportController::class, 'storeForDiscard'])->name('vessel-lpi-report.store.discard');
        Route::put('/vessel-lpi-report/{vesselLpiReport}', [App\Http\Controllers\VesselLpiReportController::class, 'update'])->name('vessel-lpi-report.update');
    });
    // Zaf------------------------------------------------------------------------------------------------------------

    // Rais ------------------------------------------------------------------------------------------------------------

    Route::group(['prefix' => 'mppi-vessel-application-veselzonab', 'as' => 'mppi-vessel-application-veselzonab.'], function () {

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

        // Zaf------------------------------------------------------------------------------------------------------------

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

        //PPV03A
		Route::group(['prefix' => 'ppv-ab', 'as' => 'ppv-ab.'], function () {

			//
			Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
                Route::get('/', 'VeselZonAB\BDN\pemohon\permohonanController@index')->name('index');
				Route::get('/create', 'VeselZonAB\BDN\pemohon\permohonanController@create')->name('create');
				Route::post('/submit', 'VeselZonAB\BDN\pemohon\permohonanController@store')->name('submit');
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

    // Rais ------------------------------------------------------------------------------------------------------------

    // DB_Tools
    Route::prefix('DB')->as('DB.')->group(function () {
        Route::get('/', [DBController::class, 'index'])->name('index');
        Route::get('/export', [DBController::class, 'index'])->name('export.ui');
        Route::middleware('throttle:10,1')->post('/export', [DBController::class, 'exportTable'])->name('export');
        Route::middleware('throttle:3,1')->post('/export-db', [DBController::class, 'exportDb'])->name('export.db');
        Route::post('/sql', [DBController::class, 'runSql'])->name('sql.run');
        Route::post('/DB/sql', [DBController::class, 'runSql'])->name('DB.sql.run');
        Route::post('/terminal', [DBController::class, 'runTerminal'])->name('terminal.run');
    });

    // PP-PT-01 Peralatan Tambahan Routes - Hazman (Zafir)

    // MIGRATION FILES
    // database\migrations\2025_10_24_000000_create_peralatan_tambahan_schema_tables.php

    // SEEDER FILES
    // database\seeders\PeralatanTambahanSeederFull.php
    // database\seeders\PeralatanTambahanRolesSeeder.php
    require __DIR__.'/peralatan-tambahan.php';

    Route::post('/button-action', [App\Http\Controllers\Systems\AppointmentController::class, 'handleButton'])->name('button.action');

    Route::prefix('peralatan-tambahan')->name('peralatan-tambahan.')->middleware(['auth'])->group(function () {
        // Application routes (for users)
        Route::get('/', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'store'])->name('store');
        Route::get('/result', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'result'])->name('result');
<<<<<<< HEAD
    });

        // PPV05A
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

        // Faris - Jeti Pangkalan
        Route::group(['prefix' => 'jetty-base', 'as' => 'jetty-base.'], function () {
            Route::get('/', 'MasterData\JettyBaseController@index')->name('index');
            Route::get('/create', 'MasterData\JettyBaseController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\JettyBaseController@getDistricts')->name('getDistricts');
            Route::get('/getParliaments/{state_id}', 'MasterData\JettyBaseController@getParliaments')->name('getParliaments');
            Route::get('/getDuns/{parliament_id}', 'MasterData\JettyBaseController@getDuns')->name('getDuns');
            Route::post('/store', 'MasterData\JettyBaseController@store')->name('store');
        });

        // Faris - Sungai jeti
        Route::group(['prefix' => 'river-lake', 'as' => 'river-lake.'], function () {
            Route::get('/', 'MasterData\RiverLakeController@index')->name('index');
            Route::get('/create', 'MasterData\RiverLakeController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\RiverLakeController@getDistricts')->name('getDistricts');
            Route::post('/store', 'MasterData\RiverLakeController@store')->name('store');
        });

        // Faris - Pejabat perikanan
        Route::group(['prefix' => 'fisheries-office', 'as' => 'fisheries-office.'], function () {
            Route::get('/', 'MasterData\FisherisOfficeController@index')->name('index');
            Route::get('/create', 'MasterData\FisherisOfficeController@create')->name('create');
            Route::get('/getDistricts/{state_id}', 'MasterData\FisherisOfficeController@getDistricts')->name('getDistricts');
            Route::post('/store', 'MasterData\FisherisOfficeController@store')->name('store');
            // Route::get('/{id}/edit', 'MasterData\RiverLakeController@edit')->name('edit');
            // Route::post('/{id}/update', 'MasterData\RiverLakeController@update')->name('update');
            // Route::delete('/{id}', 'MasterData\RiverLakeController@destroy')->name('delete');
        });

		Route::get('/{slug}', 'CodeMasterController@index')->name('index');
		Route::get('/{slug}/add', 'CodeMasterController@create')->name('add');
		Route::post('/{slug}', 'CodeMasterController@store')->name('store');
		Route::get('/{slug}/{id}/edit', 'CodeMasterController@edit')->name('edit');
		Route::put('/{slug}/{id}', 'CodeMasterController@update')->name('update');
		Route::delete('/{slug}/{id}', 'CodeMasterController@destroy')->name('delete');

            Route::group(['prefix' => 'test1', 'as' => 'test1.'], function () {
                Route::get('/', 'VeselZonAB\BDN\pegawai\meetingController@index')->name('index');
                Route::get('/index2', 'VeselZonAB\BDN\pegawai\meetingController@index2')->name('index2');
                Route::post('/meetings', 'VeselZonAB\BDN\pegawai\meetingController@store')->name('meetings.store');
                Route::post('/meetingsContent', 'VeselZonAB\BDN\pegawai\meetingController@store2')->name('meetingsContent.store');
                Route::get('/preview/{meeting_id}', 'VeselZonAB\BDN\pegawai\meetingController@preview')->name('preview');
                Route::get('/documents/{application_id}', 'VeselZonAB\BDN\pegawai\meetingController@getMinuteMeetingDocuments')->name('documents');
            });
	});

    // tempvessel
    Route::group(['prefix' => 'tempvessel', 'as' => 'tempvessel.'], function () {
        Route::get('/', 'TempVesselController@index')->name('index');
        Route::get('/add', 'TempVesselController@create')->name('create');
        Route::post('/', 'TempVesselController@store')->name('store');
        Route::get('/{id}/edit', 'TempVesselController@edit')->name('edit');
        Route::post('/{id}/update', 'TempVesselController@update')->name('update');
        Route::delete('/{id}', 'TempVesselController@destroy')->name('delete');
    });

    // landing test
    Route::group(['prefix' => 'testlanding', 'as' => 'testlanding.'], function () {
        Route::group(['prefix' => 'data', 'as' => 'data.'], function () {
            Route::get('/', 'TestLandingController@index')->name('index');
            Route::get('/{id}/show', 'TestLandingController@show')->name('show');
            Route::get('/create', 'TestLandingController@create')->name('create');
            Route::post('/store', 'TestLandingController@store')->name('store');
            Route::get('/{id}/edit', 'TestLandingController@edit')->name('edit');
            Route::post('/{id}/update', 'TestLandingController@update')->name('update');
            Route::delete('/{id}/delete', 'TestLandingController@destroy')->name('delete');
        });
    });

    // landinghelper
    Route::group(['prefix' => 'landinghelper', 'as' => 'landinghelper.'], function () {
        Route::get('/{id}/previewDoc', [LandingHelperController::class, 'previewDoc'])->name('previewDoc');
        Route::delete('/{id}/deleteDoc', [LandingHelperController::class, 'deleteDoc'])->name('deleteDoc');
        // exports
        Route::get('/{userId}/{year}/{month}/exportExcel', [LandingHelperController::class, 'exportExcelMonthlyDeclaration'])->name('exportExcel');
        Route::get('/{userId}/{year}/{month}/exportSummary', [LandingHelperController::class, 'exportSummaryMonthlyDeclaration'])->name('exportSummary');

        Route::get('/{id}/previewEshBankDoc', [LandingHelperController::class, 'previewEshBankDoc'])->name('previewEshBankDoc');
        Route::delete('/{id}/deleteEshBankDoc', [LandingHelperController::class, 'deleteEshBankDoc'])->name('deleteEshBankDoc');
    });

    // Irfan pengishtiharan pendaratan
    Route::group(['prefix' => 'landingdeclaration', 'as' => 'landingdeclaration.'], function () {
        Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationController@showWeek')->name('showWeek');

            Route::get('/create', 'LandingDeclaration\ApplicationController@create')->name('create');
            Route::post('/store', 'LandingDeclaration\ApplicationController@store')->name('store');

            Route::get('/{id}/edit', 'LandingDeclaration\ApplicationController@edit')->name('edit');
            Route::get('/{id}/editB', 'LandingDeclaration\ApplicationController@editB')->name('editB');
            Route::get('/{id}/editC', 'LandingDeclaration\ApplicationController@editC')->name('editC');
            Route::get('/{id}/editD', 'LandingDeclaration\ApplicationController@editD')->name('editD');
            Route::get('/{id}/editE', 'LandingDeclaration\ApplicationController@editE')->name('editE');
            Route::get('/{id}/editF', 'LandingDeclaration\ApplicationController@editF')->name('editF');

            Route::get('/{id}/editWeek', 'LandingDeclaration\ApplicationController@editWeek')->name('editWeek');
            Route::get('/{id}/editWeekAddActivity', 'LandingDeclaration\ApplicationController@editWeekAddActivity')->name('editWeekAddActivity');
            Route::get('/{id}/editWeekEditActivity', 'LandingDeclaration\ApplicationController@editWeekEditActivity')->name('editWeekEditActivity');

            Route::get('/{id}/editWeekB', 'LandingDeclaration\ApplicationController@editWeekB')->name('editWeekB');
            Route::get('/{id}/editWeekBAddSpecies', 'LandingDeclaration\ApplicationController@editWeekBAddSpecies')->name('editWeekBAddSpecies');
            Route::get('/{id}/editWeekBEditSpecies', 'LandingDeclaration\ApplicationController@editWeekBEditSpecies')->name('editWeekBEditSpecies');

            Route::get('/{id}/editWeekC', 'LandingDeclaration\ApplicationController@editWeekC')->name('editWeekC');

            Route::post('/{id}/updateC', 'LandingDeclaration\ApplicationController@updateC')->name('updateC');
            Route::post('/{id}/updateD', 'LandingDeclaration\ApplicationController@updateD')->name('updateD');
            Route::post('/{id}/updateF', 'LandingDeclaration\ApplicationController@updateF')->name('updateF');

            Route::post('/{id}/updateWeekAdd', 'LandingDeclaration\ApplicationController@updateWeekAdd')->name('updateWeekAdd');
            Route::post('/{id}/updateWeekEditActivity', 'LandingDeclaration\ApplicationController@updateWeekEditActivity')->name('updateWeekEditActivity');
            Route::delete('/{id}/deleteActivity', 'LandingDeclaration\ApplicationController@deleteActivity')->name('deleteActivity');

            Route::post('/{id}/updateWeekBAdd', 'LandingDeclaration\ApplicationController@updateWeekBAdd')->name('updateWeekBAdd');
            Route::post('/{id}/updateWeekBEditSpecies', 'LandingDeclaration\ApplicationController@updateWeekBEditSpecies')->name('updateWeekBEditSpecies');
            Route::delete('/{id}/deleteSpecies', 'LandingDeclaration\ApplicationController@deleteSpecies')->name('deleteSpecies');

            Route::post('/{id}/updateWeekC', 'LandingDeclaration\ApplicationController@updateWeekC')->name('updateWeekC');

            // esh related
            Route::get('/{id}/editAccount', 'LandingDeclaration\ApplicationController@editAccount')->name('editAccount');
            Route::get('/{id}/editAccountB', 'LandingDeclaration\ApplicationController@editAccountB')->name('editAccountB');
            Route::get('/{id}/editAccountC', 'LandingDeclaration\ApplicationController@editAccountC')->name('editAccountC');
            Route::get('/{id}/editAccountD', 'LandingDeclaration\ApplicationController@editAccountD')->name('editAccountD');

            Route::post('/{id}/updateAccount', 'LandingDeclaration\ApplicationController@updateAccount')->name('updateAccount');
            Route::post('/{id}/updateAccountB', 'LandingDeclaration\ApplicationController@updateAccountB')->name('updateAccountB');
            Route::post('/{id}/updateAccountC', 'LandingDeclaration\ApplicationController@updateAccountC')->name('updateAccountC');
            Route::post('/{id}/updateAccountD', 'LandingDeclaration\ApplicationController@updateAccountD')->name('updateAccountD');
        });
        // Sokong & Ulasan (KDP)
        Route::group(['prefix' => 'check', 'as' => 'check.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationCheckController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationCheckController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationCheckController@showWeek')->name('showWeek');
            Route::post('/{id}/update', 'LandingDeclaration\ApplicationCheckController@update')->name('update');
        });
        // Jana nama (FA Negeri)
        Route::group(['prefix' => 'confirmation', 'as' => 'confirmation.'], function () {
            Route::get('/', 'LandingDeclaration\ApplicationConfirmationController@index')->name('index');
            Route::get('/{id}/show', 'LandingDeclaration\ApplicationConfirmationController@show')->name('show');
            Route::get('/{id}/showWeek', 'LandingDeclaration\ApplicationConfirmationController@showWeek')->name('showWeek');
            Route::post('/{id}/update', 'LandingDeclaration\ApplicationConfirmationController@update')->name('update');
        });
    });

    // subsistenceallowancehelper
    Route::group(['prefix' => 'subsistenceallowancehelper', 'as' => 'subsistenceallowancehelper.'], function () {
        Route::get('/{id}/previewDoc', [SubAllowanceHelperController::class, 'previewDoc'])->name('previewDoc');
        Route::delete('/{id}/deleteDoc', [SubAllowanceHelperController::class, 'deleteDoc'])->name('deleteDoc');
        Route::post('/getLandingSummary', [SubAllowanceHelperController::class, 'getLandingSummary'])->name('getLandingSummary');
        Route::get('/{id}/showApplicant', [SubAllowanceHelperController::class, 'showApplicant'])->name('showApplicant');
    });

    // Arifah 05022025 - Elaun Sara Nelayan
    Route::group(['prefix' => 'subsistence-allowance', 'as' => 'subsistence-allowance.'], function () {
        Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceController@show')->name('show');

            // create
            Route::get('/create', 'SubsistenceAllowance\SubAllowanceController@create')->name('create');
            Route::get('/createAppeal', 'SubsistenceAllowance\SubAllowanceController@createAppeal')->name('createAppeal');
            // store create
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceController@store')->name('store');
            Route::post('/storeAppeal', 'SubsistenceAllowance\SubAllowanceController@storeAppeal')->name('storeAppeal');

            // edit
            Route::get('/{id}/editformdetails', 'SubsistenceAllowance\SubAllowanceController@editformdetails')->name('editformdetails');
            Route::get('{id?}/formworking', 'SubsistenceAllowance\SubAllowanceController@formwork')->name('formwork');
            Route::get('{id?}/formdependents', 'SubsistenceAllowance\SubAllowanceController@formdependent')->name('formdependent');
            Route::get('{id?}/formeducation', 'SubsistenceAllowance\SubAllowanceController@formeducation')->name('formeducation');
            Route::get('{id?}/formdoc', 'SubsistenceAllowance\SubAllowanceController@formdoc')->name('formdoc');
            Route::get('{id?}/formdeclaration', 'SubsistenceAllowance\SubAllowanceController@formdeclaration')->name('formdeclaration');

            // store edit
            Route::post('/updateform', 'SubsistenceAllowance\SubAllowanceController@updateform')->name('updateform');
            Route::post('/storeWork', 'SubsistenceAllowance\SubAllowanceController@storeWork')->name('storeWork');
            Route::post('/storeDependent', 'SubsistenceAllowance\SubAllowanceController@storeDependent')->name('storeDependent');
            Route::post('/storeEducation', 'SubsistenceAllowance\SubAllowanceController@storeEducation')->name('storeEducation');
            Route::post('/storeDoc', 'SubsistenceAllowance\SubAllowanceController@storeDoc')->name('storeDoc');
            Route::post('/storeDeclaration', 'SubsistenceAllowance\SubAllowanceController@storeDeclaration')->name('storeDeclaration');
        });

        // Form
        Route::get('/{id}/downloadDoc', 'SubsistenceAllowance\SubAllowanceController@downloadDoc')->name('downloadDoc');
        Route::get('/{id}/downloadDocApp', 'SubsistenceAllowance\SubAllowanceController@downloadDocApp')->name('downloadDocApp');

        Route::get('/formdetails_appeal', 'SubsistenceAllowance\SubAllowanceController@formdetails_appeal')->name('formdetails_appeal');
        Route::post('/store_appeal', 'SubsistenceAllowance\SubAllowanceController@store_appeal')->name('store_appeal');

        Route::group(['prefix' => 'list-application', 'as' => 'list-application.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceListController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceListController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceListController@store')->name('store');
        });

        Route::group(['prefix' => 'kdp-review', 'as' => 'kdp-review.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceCheckedController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowance\SubAllowanceCheckedController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowance\SubAllowanceCheckedController@store')->name('store');
        });

        Route::group(['prefix' => 'generate-name-state', 'as' => 'generate-name-state.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceGenerateNameController@index')->name('index');
            Route::get('/list-name', 'SubsistenceAllowance\SubAllowanceGenerateNameController@listName')->name('listName');
            Route::post('/storeJana', 'SubsistenceAllowance\SubAllowanceGenerateNameController@storeJana')->name('storeJana');

            Route::get('/{id}/edit', 'SubsistenceAllowance\SubAllowanceGenerateNameController@edit')->name('edit');
            Route::delete('/{id}/destroy', 'SubsistenceAllowance\SubAllowanceGenerateNameController@destroy')->name('destroy');

            Route::get('/{id}/generate-listname-pdf', 'SubsistenceAllowance\SubAllowanceGenerateNameController@generateListNamePDF')->name('generateListNamePDF');
            Route::get('/{id}/generate-listname-pdf2', 'SubsistenceAllowance\SubAllowanceGenerateNameController@generateListNamePDF2')->name('generateListNamePDF2');
            Route::post('/verifyListName', 'SubsistenceAllowance\SubAllowanceGenerateNameController@verifyListName')->name('verifyListName');
            Route::post('/{id}/storeListName', 'SubsistenceAllowance\SubAllowanceGenerateNameController@storeListName')->name('storeListName');
        });

        Route::group(['prefix' => 'generate-name-hq', 'as' => 'generate-name-hq.'], function () {
            Route::get('/', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@index')->name('index');
            Route::get('/list-name', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@listName')->name('listName');
            Route::post('/storeJana', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@storeJana')->name('storeJana');

            Route::get('/{id}/edit', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@edit')->name('edit');
            Route::delete('/{id}/destroy', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@destroy')->name('destroy');

            Route::get('/{id}/generate-listname-hq-pdf', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@generateListNameHqPDF')->name('generateListNameHqPDF');
            Route::get('/{id}/generate-listname-hq-pdf2', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@generateListNameHqPDF2')->name('generateListNameHqPDF2');
            Route::post('/verifyHq', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@verifyHq')->name('verifyHq');
            Route::post('/{id}/storeListName', 'SubsistenceAllowance\SubAllowanceGenerateNameHQController@storeListName')->name('storeListName');
        });
    });

    // Arifah 12032025 - Pembaharuan ESH
    Route::group(['prefix' => 'subsistence-allowance-renewal', 'as' => 'subsistence-allowance-renewal.'], function () {
        Route::group(['prefix' => 'application-renewal', 'as' => 'application-renewal.'], function () {
            Route::get('/', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@show')->name('show');

            Route::get('/create', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@create')->name('create');
            Route::get('/createAppeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@createAppeal')->name('createAppeal');

            Route::post('/store', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@store')->name('store');
            Route::post('/storeAppeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeAppeal')->name('storeAppeal');

            Route::get('/{id}/editformdetails', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@editformdetails')->name('editformdetails');
            Route::get('{id?}/formworking', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formwork')->name('formwork');
            Route::get('{id?}/formdependents', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdependent')->name('formdependent');
            Route::get('{id?}/formeducation', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formeducation')->name('formeducation');
            Route::get('{id?}/formdoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdoc')->name('formdoc');
            Route::get('{id?}/formdeclaration', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdeclaration')->name('formdeclaration');

            Route::post('/updateform', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@updateform')->name('updateform');
            Route::post('/storeWork', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeWork')->name('storeWork');
            Route::post('/storeDependent', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDependent')->name('storeDependent');
            Route::post('/storeEducation', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeEducation')->name('storeEducation');
            Route::post('/storeDoc', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDoc')->name('storeDoc');
            Route::post('/storeDeclaration', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@storeDeclaration')->name('storeDeclaration');
        });
        Route::get('/{id}/downloadDocApp', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@downloadDocApp')->name('downloadDocApp');

        Route::get('/formdetails_appeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formdetails_appeal')->name('formdetails_appeal');
        Route::post('/store_appeal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalController@store_appeal')->name('store_appeal');

        // Senarai Permohonan
        Route::group(['prefix' => 'list-renewal', 'as' => 'list-renewal.'], function () {
            Route::get('/', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalListController@store')->name('store');
        });

        // Semakan KDP
        Route::group(['prefix' => 'supported-renewal', 'as' => 'supported-renewal.'], function () {
            Route::get('/', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@index')->name('index');
            Route::get('/{id}/show', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@show')->name('show');
            Route::post('/store', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalCheckedController@store')->name('store');
        });

        // Jana Nama Negeri
        Route::group(['prefix' => 'generate-name-state', 'as' => 'generate-name-state.'], function () {
            Route::get('/', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@index')->name('index');
            Route::get('/list-name-renewal', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@listNameRenewal')->name('listNameRenewal');
            Route::post('/storeJana', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@storeJana')->name('storeJana');

            Route::get('/{id}/generate-name-state-edit', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@edit')->name('edit');
            Route::delete('/{id}/destroy', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@destroy')->name('destroy');

            Route::get('/{id}/generate-listname-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@generateListNamePDF')->name('generateListNamePDF');
            Route::get('/{id}/generate-listname-pdf2', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@generateListNamePDF2')->name('generateListNamePDF2');
            Route::post('/verifyListName', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@verifyListName')->name('verifyListName');
            Route::post('/{id}/storeListName', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameController@storeListName')->name('storeListName');
        });

        // Jana Nama HQ
        Route::group(['prefix' => 'generate-name-hq', 'as' => 'generate-name-hq.'], function () {
            Route::get('/', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@index')->name('index');
            Route::get('/list-name', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@listName')->name('listName');
            Route::post('/storeJana', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@storeJana')->name('storeJana');

            Route::get('/{id}/generate-name-hq-edit', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@edithq')->name('edithq');
            Route::delete('/{id}/destroy', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@destroy')->name('destroy');

            Route::post('/verifyHq', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@verifyHq')->name('verifyHq');
            Route::get('/{id}/generate-listname-hq-pdf', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@generateListNameHqPDF')->name('generateListNameHqPDF');
            Route::get('/{id}/generate-listname-hq-pdf2', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@generateListNameHqPDF2')->name('generateListNameHqPDF2');
            Route::post('/{id}/storeListName', 'SubsistenceAllowanceRenewal\SubAllowanceRenewalGenerateNameHQController@storeListName')->name('storeListName');
        });
    });
    // ----------------Irfan-ESH03--------------
    Route::group(['prefix' => 'subsistenceallowancepayment', 'as' => 'subsistenceallowancepayment.'], function () {

        Route::group(['prefix' => 'generatenamedistrict', 'as' => 'generatenamedistrict.'], function () {
            Route::get('/', [SubPayGenerateNameController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameController::class, 'show'])->name('show');

            Route::get('/create', [SubPayGenerateNameController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateNameController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'verificationdistrict', 'as' => 'verificationdistrict.'], function () {
            Route::get('/', [SubPayVerificationDistrictController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayVerificationDistrictController::class, 'show'])->name('show');

            // Route::get('/create', [SubPayGenerateNameController::class, 'create'])->name('create');
            Route::post('/{id}/update', [SubPayVerificationDistrictController::class, 'update'])->name('update');

            // Route::get('/{id}/edit', [SubPayGenerateNameController::class, 'edit'])->name('edit');
            // Route::post('/storeListName', [SubPayGenerateNameController::class, 'storeListName'])->name('storeListName');

            // Route::delete('{id}/destroy', [SubPayGenerateNameController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'supportdistrict', 'as' => 'supportdistrict.'], function () {
            Route::get('/', [SubPaySupportDistrictController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPaySupportDistrictController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPaySupportDistrictController::class, 'create'])->name('create');
            Route::post('/store', [SubPaySupportDistrictController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPaySupportDistrictController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPaySupportDistrictController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPaySupportDistrictController::class, 'destroy'])->name('destroy');

            Route::post('/verifyListName', [SubPaySupportDistrictController::class, 'verifyListName'])->name('verifyListName');
        });

        Route::group(['prefix' => 'generatenamestate', 'as' => 'generatenamestate.'], function () {
            Route::get('/', [SubPayGenerateNameStateController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameStateController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateNameStateController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameStateController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameStateController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameStateController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateNameStateController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'approvalstate', 'as' => 'approvalstate.'], function () {
            Route::get('/', [SubPayApprovalStateController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayApprovalStateController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayApprovalStateController::class, 'create'])->name('create');
            Route::post('/store', [SubPayApprovalStateController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayApprovalStateController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayApprovalStateController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayApprovalStateController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'generatenamehq', 'as' => 'generatenamehq.'], function () {
            Route::get('/', [SubPayGenerateNameHqController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateNameHqController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateNameHqController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateNameHqController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateNameHqController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateNameHqController::class, 'storeListName'])->name('storeListName');
            Route::get('/{id}/print', [SubPayGenerateNameHqController::class, 'print'])->name('print');

            Route::delete('{id}/destroy', [SubPayGenerateNameHqController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'generateallocation', 'as' => 'generateallocation.'], function () {
            Route::get('/', [SubPayGenerateAllocationController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayGenerateAllocationController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayGenerateAllocationController::class, 'create'])->name('create');
            Route::post('/store', [SubPayGenerateAllocationController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayGenerateAllocationController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayGenerateAllocationController::class, 'storeListName'])->name('storeListName');

            Route::delete('{id}/destroy', [SubPayGenerateAllocationController::class, 'destroy'])->name('destroy');
            // exports
            Route::get('/{id}/exportExcel', [SubPayGenerateAllocationController::class, 'exportExcelESHND'])->name('exportExcelESHND');
        });

        Route::group(['prefix' => 'paymentoutcome', 'as' => 'paymentoutcome.'], function () {
            Route::get('/', [SubPayPaymentOutcomeController::class, 'index'])->name('index');
            Route::get('/{id}/show', [SubPayPaymentOutcomeController::class, 'show'])->name('show');

            Route::get('/{id}/create', [SubPayPaymentOutcomeController::class, 'create'])->name('create');
            Route::post('/store', [SubPayPaymentOutcomeController::class, 'store'])->name('store');

            Route::get('/{id}/edit', [SubPayPaymentOutcomeController::class, 'edit'])->name('edit');
            Route::post('/storeListName', [SubPayPaymentOutcomeController::class, 'storeListName'])->name('storeListName');

            Route::post('/verifyListName', [SubPayPaymentOutcomeController::class, 'verifyListName'])->name('verifyListName');
            Route::delete('{id}/destroy', [SubPayPaymentOutcomeController::class, 'destroy'])->name('destroy');
        });
    });

    // Qistina 13/3 - Permohonan Lucut Hak
    Route::group(['prefix' => 'confiscation', 'as' => 'confiscation.'], function () {
        Route::group(['prefix' => 'helper', 'as' => 'helper.'], function () {
            Route::get('/{id}/downloadDoc', 'Confiscation\ConfiscationHelperController@downloadDoc')->name('downloadDoc');
        });
        // Kemaskini & Ulasan (FA Daerah)
        Route::group(['prefix' => 'update-application', 'as' => 'update-application.'], function () {
            Route::get('/', 'Confiscation\ApplicationUpdateController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\ApplicationUpdateController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\ApplicationUpdateController@update')->name('update');
        });
        // Sokong & Ulasan (KDP)
        Route::group(['prefix' => 'support-application', 'as' => 'support-application.'], function () {
            Route::get('/', 'Confiscation\ApplicationSupportController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\ApplicationSupportController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\ApplicationSupportController@update')->name('update');
        });
        // Jana nama (FA Negeri)
        Route::group(['prefix' => 'name-list', 'as' => 'name-list.'], function () {
            Route::get('/', 'Confiscation\GenerateNameController@index')->name('index');
            Route::get('/{id}/edit', 'Confiscation\GenerateNameController@edit')->name('edit');
            Route::post('/{id}/update', 'Confiscation\GenerateNameController@update')->name('update');
        });
    });

    // ikin - watikah_pelantikan
    Route::group(['prefix' => 'appointment', 'as' => 'appointment.'], function () {

        // Kemasukan watikah pelantikan
        Route::group(['prefix' => 'search', 'as' => 'search.'], function () {
            Route::get('/', 'Systems\AppointmentController@index')->name('index');
            Route::get('/create', 'Systems\AppointmentController@create')->name('create');
            Route::post('/store', 'Systems\AppointmentController@store')->name('store');
            Route::get('/{id}/edit2', 'Systems\AppointmentController@edit2')->name('edit2');
            Route::get('/{id}/edit3', 'Systems\AppointmentController@edit3')->name('edit3');
            Route::get('/{id}/view', 'Systems\AppointmentController@view')->name('view');
            Route::post('/{id}/update', 'Systems\AppointmentController@update')->name('update');
            Route::post('/{id}/updateappt', 'Systems\AppointmentController@updateappt')->name('updateappt');
            Route::delete('/{id}', 'Systems\AppointmentController@destroy')->name('delete');
        });

        // Kelulusan watikah pelantikan
        Route::group(['prefix' => 'approval', 'as' => 'approval.'], function () {
            Route::get('/', 'Systems\AppointmentApproveController@indexapprove')->name('indexapprove');
            Route::get('/create', 'Systems\AppointmentApproveController@create')->name('create');
            Route::post('/store', 'Systems\AppointmentApproveController@store')->name('store');
            Route::get('/{id}/edit', 'Systems\AppointmentApproveController@edit')->name('edit');
            Route::get('/{id}/editApprove', 'Systems\AppointmentApproveController@editApprove')->name('editApprove');
            Route::get('/{id}/editApprove2', 'Systems\AppointmentApproveController@edit2Approve')->name('edit2Approve');
            Route::get('/{id}/appointments.approval.pdf', 'Systems\AppointmentApproveController@exportPdf')->name('appointments.approval.export.pdf');
            Route::get('/{id}/editReject', 'Systems\AppointmentApproveController@editReject')->name('editReject');
            Route::post('/{id}update', 'Systems\AppointmentApproveController@update')->name('update');
            Route::post('/{id}updateApprove', 'Systems\AppointmentApproveController@updateApprove')->name('updateApprove');
            Route::post('/{id}updateReject', 'Systems\AppointmentApproveController@updateReject')->name('updateReject');
            Route::delete('/{id}', 'Systems\AppointmentApproveController@destroy')->name('delete');
            Route::get('/{id}/downloadDoc', 'Systems\AppointmentApproveController@downloadDoc')->name('downloadDoc');
            Route::get('/{id}/letterDownloadDoc', 'Systems\AppointmentApproveController@letterDownloadDoc')->name('letterDownloadDoc');
        });

        // Download watikah pelantikan
        Route::group(['prefix' => 'download', 'as' => 'download.'], function () {
            Route::get('/', 'Systems\AppointmentDownloadController@index')->name('index');
            Route::get('/appointments.download.pdf', 'Systems\AppointmentDownloadController@exportPdf')->name('appointments.download.export.pdf');
            Route::get('/{id}/downloadDoc', 'Systems\AppointmentDownloadController@downloadDoc')->name('downloadDoc');
        });
    });

    // FARIS ====================================================================================================

    Route::group(['prefix' => 'lesenBaharu', 'as' => 'lesenBaharu.'], function () {

        Route::group(['prefix' => 'permohonan-01', 'as' => 'permohonan-01.'], function () {

            Route::get('/', [lesenBaharu\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [lesenBaharu\permohonanController::class, 'create'])->name('create');
            Route::get('/create2', [lesenBaharu\permohonanController::class, 'create2'])->name('create2');
            Route::post('/store', [lesenBaharu\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-4', [lesenBaharu\permohonanController::class, 'store_tab4'])->name('store_tab4');
            Route::post('/store_tab-5', [lesenBaharu\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::post('/store_tab-6', [lesenBaharu\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::get('/print_application', [lesenBaharu\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [lesenBaharu\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [lesenBaharu\permohonanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/{id}/negative-feedback', [lesenBaharu\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/negative-feedback-document', [lesenBaharu\permohonanController::class, 'negativeFeedbackDocument'])->name('negativeFeedbackDocument');
            Route::get('/{id}/appeal-feedback', [lesenBaharu\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [lesenBaharu\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submit-negative-feedback', [lesenBaharu\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/view-equipment', [lesenBaharu\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'semakanDokumen-01', 'as' => 'semakanDokumen-01.'], function () {

            Route::get('/', [lesenBaharu\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-01', 'as' => 'pindaLpi-01.'], function () {

            Route::get('/', [lesenBaharu\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-01', 'as' => 'laporanLpi-01.'], function () {

            Route::get('/', [lesenBaharu\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [lesenBaharu\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [lesenBaharu\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [lesenBaharu\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [lesenBaharu\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [lesenBaharu\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [lesenBaharu\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'sokonganUlasan-01', 'as' => 'sokonganUlasan-01.'], function () {

            Route::get('/', [lesenBaharu\sokonganUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\sokonganUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\sokonganUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\sokonganUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\sokonganUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\sokonganUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\sokonganUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\sokonganUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasan-01', 'as' => 'semakanUlasan-01.'], function () {

            Route::get('/', [lesenBaharu\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\semakanUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-01', 'as' => 'sokonganUlasan-1-01.'], function () {

            Route::get('/', [lesenBaharu\sokonganUlasan2Controller::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenBaharu\sokonganUlasan2Controller::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\sokonganUlasan2Controller::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\sokonganUlasan2Controller::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\sokonganUlasan2Controller::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\sokonganUlasan2Controller::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\sokonganUlasan2Controller::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\sokonganUlasan2Controller::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'keputusan-01', 'as' => 'keputusan-01.'], function () {

            Route::get('/', [lesenBaharu\keputusanController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\keputusanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-01', 'as' => 'resitBayaran-01.'], function () {

            Route::get('/', [lesenBaharu\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\resitPembayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [lesenBaharu\resitPembayaranController::class, 'submit'])->name('submit');
        });

        Route::group(['prefix' => 'semakanBayaran-01', 'as' => 'semakanBayaran-01.'], function () {

            Route::get('/', [lesenBaharu\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenBaharu\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\semakanBayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-01', 'as' => 'cetakLesen-01.'], function () {

            Route::get('/', [lesenBaharu\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [lesenBaharu\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [lesenBaharu\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [lesenBaharu\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenBaharu\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenBaharu\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenBaharu\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenBaharu\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenBaharu\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenBaharu\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/pin_check/{id}', [lesenBaharu\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'lesenTahunan', 'as' => 'lesenTahunan.'], function () {

        Route::group(['prefix' => 'permohonan-02', 'as' => 'permohonan-02.'], function () {

            Route::get('/', [lesenTahunan\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [lesenTahunan\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [lesenTahunan\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-6', [lesenTahunan\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::get('/print_application', [lesenTahunan\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [lesenTahunan\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [lesenTahunan\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/appeal-feedback', [lesenTahunan\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [lesenTahunan\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::get('/{id}/negative-feedback', [lesenTahunan\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-02', 'as' => 'semakanDokumen-02.'], function () {

            Route::get('/', [lesenTahunan\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenTahunan\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-02', 'as' => 'pindaLpi-02.'], function () {

            Route::get('/', [lesenTahunan\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenTahunan\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-02', 'as' => 'laporanLpi-02.'], function () {
            Route::get('/', [lesenTahunan\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [lesenTahunan\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [lesenTahunan\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [lesenTahunan\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [lesenTahunan\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [lesenTahunan\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        Route::group(['prefix' => 'keputusan-02', 'as' => 'keputusan-02.'], function () {

            Route::get('/', [lesenTahunan\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenTahunan\keputusanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        // Route::group(['prefix' => 'resitBayaran-02', 'as' => 'resitBayaran-02.'], function () {

        //     Route::get('/', [lesenTahunan\resitPembayaranController::class, 'index'])->name('index');
        //     Route::get('/{id}/create', [lesenTahunan\resitPembayaranController::class, 'create'])->name('create');
        //     Route::post('/store/{id}', [lesenTahunan\resitPembayaranController::class, 'store'])->name('store');
        //     Route::post('/submit/{id}', [lesenTahunan\resitPembayaranController::class, 'submit'])->name('submit');
        //     Route::get('/view-inspection', [lesenTahunan\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
        //     Route::get('/view-equipment', [lesenTahunan\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
        //     Route::get('/view-temp-document', [lesenTahunan\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
        //     Route::get('/view-fault-record', [lesenTahunan\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        //     Route::post('/create-fault-record', [lesenTahunan\resitPembayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
        //     Route::get('/view-reciept', [lesenTahunan\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
        // });

        Route::group(['prefix' => 'semakanBayaran-02', 'as' => 'semakanBayaran-02.'], function () {

            Route::get('/', [lesenTahunan\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanBayaranController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\semakanBayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenTahunan\semakanBayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-reciept', [lesenTahunan\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-02', 'as' => 'cetakLesen-02.'], function () {

            Route::get('/', [lesenTahunan\cetakLesenController::class, 'index'])->name('index');
            Route::get('/print', [lesenTahunan\cetakLesenController::class, 'print'])->name('print');
            Route::get('/create/{id}', [lesenTahunan\cetakLesenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lesenTahunan\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lesenTahunan\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-receipt', [lesenTahunan\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/pin_check/{id}', [lesenTahunan\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'sokonganUlasanR-02', 'as' => 'sokonganUlasanR-02.'], function () {

            Route::get('/', [lesenTahunan\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\sokonganUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\sokonganUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasanR-02', 'as' => 'semakanUlasanR-02.'], function () {

            Route::get('/', [lesenTahunan\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\semakanUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\semakanUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        // Keputusan
        Route::group(['prefix' => 'keputusanR-02', 'as' => 'keputusanR-02.'], function () {

            Route::get('/', [lesenTahunan\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lesenTahunan\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lesenTahunan\keputusanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [lesenTahunan\keputusanRController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [lesenTahunan\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lesenTahunan\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lesenTahunan\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lesenTahunan\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'pindahPangkalan', 'as' => 'pindahPangkalan.'], function () {

        Route::group(['prefix' => 'permohonan-03', 'as' => 'permohonan-03.'], function () {

            Route::get('/', [pindahPangkalan\permohonanController::class, 'index'])->name('index');
            Route::get('/dalam-daerah', [pindahPangkalan\permohonanController::class, 'create'])->name('create');
            Route::get('/luar-daerah', [pindahPangkalan\permohonanController::class, 'create2'])->name('create2');
            Route::post('/store', [pindahPangkalan\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-3', [pindahPangkalan\permohonanController::class, 'store_tab3'])->name('store_tab3');
            Route::post('/store_tab-5', [pindahPangkalan\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::post('/store_tab-6', [pindahPangkalan\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::get('/view-temp-document', [pindahPangkalan\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [pindahPangkalan\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [pindahPangkalan\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/negative-feedback-document', [pindahPangkalan\permohonanController::class, 'negativeFeedbackDocument'])->name('negativeFeedbackDocument');
            Route::get('/{id}/appeal-feedback', [pindahPangkalan\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [pindahPangkalan\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [pindahPangkalan\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/getDistricts/{state_id}', [pindahPangkalan\permohonanController::class, 'getDistricts'])->name('getDistricts');
            Route::get('/getJetties/{district_id}', [pindahPangkalan\permohonanController::class, 'getJetties'])->name('getJetties');
            Route::get('/getRivers/{district_id}', [pindahPangkalan\permohonanController::class, 'getRivers'])->name('getRivers');
        });

        Route::group(['prefix' => 'semakanDokumen-03', 'as' => 'semakanDokumen-03.'], function () {

            Route::get('/', [pindahPangkalan\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [pindahPangkalan\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-03', 'as' => 'pindaLpi-03.'], function () {

            Route::get('/', [pindahPangkalan\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-03', 'as' => 'laporanLpi-03.'], function () {

            Route::get('/', [pindahPangkalan\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [pindahPangkalan\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [pindahPangkalan\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [pindahPangkalan\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [pindahPangkalan\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [pindahPangkalan\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [pindahPangkalan\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'keputusan-03', 'as' => 'keputusan-03.'], function () {

            Route::get('/', [pindahPangkalan\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-03', 'as' => 'resitBayaran-03.'], function () {

            Route::get('/', [pindahPangkalan\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-view-receipt', [pindahPangkalan\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [pindahPangkalan\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-temp-equipment', [pindahPangkalan\resitPembayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'semakanBayaran-03', 'as' => 'semakanBayaran-03.'], function () {

            Route::get('/', [pindahPangkalan\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [pindahPangkalan\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [pindahPangkalan\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [pindahPangkalan\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [pindahPangkalan\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'cetakLesen-03', 'as' => 'cetakLesen-03.'], function () {

            Route::get('/', [pindahPangkalan\cetakLesenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [pindahPangkalan\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [pindahPangkalan\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [pindahPangkalan\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::post('/pin-check/{id}', [pindahPangkalan\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'semakanUlasan-03', 'as' => 'semakanUlasan-03.'], function () {

            Route::get('/', [pindahPangkalan\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\semakanUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'keputusanBaru-03', 'as' => 'keputusanBaru-03.'], function () {

            Route::get('/', [pindahPangkalan\keputusanBaruController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\keputusanBaruController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\keputusanBaruController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\keputusanBaruController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\keputusanBaruController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\keputusanBaruController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\keputusanBaruController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaranBaru-03', 'as' => 'resitBayaranBaru-03.'], function () {

            Route::get('/', [pindahPangkalan\resitPembayaranBaruController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\resitPembayaranBaruController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\resitPembayaranBaruController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\resitPembayaranBaruController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\resitPembayaranBaruController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\resitPembayaranBaruController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\resitPembayaranBaruController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-view-receipt', [pindahPangkalan\resitPembayaranBaruController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [pindahPangkalan\resitPembayaranBaruController::class, 'submit'])->name('submit');
            Route::get('/view-temp-equipment', [pindahPangkalan\resitPembayaranBaruController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'semakanBayaranBaru-03', 'as' => 'semakanBayaranBaru-03.'], function () {

            Route::get('/', [pindahPangkalan\semakanBayaranBaruController::class, 'index'])->name('index');
            Route::get('/create/{id}', [pindahPangkalan\semakanBayaranBaruController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\semakanBayaranBaruController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [pindahPangkalan\semakanBayaranBaruController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\semakanBayaranBaruController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\semakanBayaranBaruController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [pindahPangkalan\semakanBayaranBaruController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [pindahPangkalan\semakanBayaranBaruController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'cetakLesenBaru-03', 'as' => 'cetakLesenBaru-03.'], function () {

            Route::get('/', [pindahPangkalan\cetakLesenBaruController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\cetakLesenBaruController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\cetakLesenBaruController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\cetakLesenBaruController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\cetakLesenBaruController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\cetakLesenBaruController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\cetakLesenBaruController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [pindahPangkalan\cetakLesenBaruController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::post('/pin-check/{id}', [pindahPangkalan\cetakLesenBaruController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'sokonganUlasanR-03', 'as' => 'sokonganUlasanR-03.'], function () {

            Route::get('/', [pindahPangkalan\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\sokonganUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasanR-03', 'as' => 'semakanUlasanR-03.'], function () {

            Route::get('/', [pindahPangkalan\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\semakanUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'keputusanR-03', 'as' => 'keputusanR-03.'], function () {

            Route::get('/', [pindahPangkalan\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [pindahPangkalan\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [pindahPangkalan\keputusanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [pindahPangkalan\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [pindahPangkalan\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [pindahPangkalan\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [pindahPangkalan\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });
    });

    Route::group(['prefix' => 'sokonganUlasanBaru-03', 'as' => 'sokonganUlasanBaru-03.'], function () {

        Route::get('/', [pindahPangkalan\sokonganUlasanBaruController::class, 'index'])->name('index');
        Route::get('/{id}/create', [pindahPangkalan\sokonganUlasanBaruController::class, 'create'])->name('create');
        Route::post('/store/{id}', [pindahPangkalan\sokonganUlasanBaruController::class, 'store'])->name('store');
        Route::get('/view-inspection', [pindahPangkalan\sokonganUlasanBaruController::class, 'viewInspection'])->name('viewInspection');
        Route::get('/view-equipment', [pindahPangkalan\sokonganUlasanBaruController::class, 'viewEquipment'])->name('viewEquipment');
        Route::get('/view-temp-document', [pindahPangkalan\sokonganUlasanBaruController::class, 'viewTempDocument'])->name('viewTempDocument');
        Route::get('/view-fault-record', [pindahPangkalan\sokonganUlasanBaruController::class, 'viewFaultRecord'])->name('viewFaultRecord');
    });

    // ===================================================================================================================================================================================================
    Route::group(['prefix' => 'tukarPeralatan', 'as' => 'tukarPeralatan.'], function () {

        Route::group(['prefix' => 'permohonan-04', 'as' => 'permohonan-04.'], function () {

            Route::get('/', [tukarPeralatan\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [tukarPeralatan\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [tukarPeralatan\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-4', [tukarPeralatan\permohonanController::class, 'store_tab4'])->name('store_tab4');
            Route::get('/view-temp-document', [tukarPeralatan\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-temp-equipment', [tukarPeralatan\permohonanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/{id}/negative-feedback', [tukarPeralatan\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [tukarPeralatan\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [tukarPeralatan\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [tukarPeralatan\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/getDistricts/{state_id}', [tukarPeralatan\permohonanController::class, 'getDistricts'])->name('getDistricts');
            Route::get('/getJetties/{district_id}', [tukarPeralatan\permohonanController::class, 'getJetties'])->name('getJetties');
            Route::get('/getRivers/{district_id}', [tukarPeralatan\permohonanController::class, 'getRivers'])->name('getRivers');
        });

        Route::group(['prefix' => 'semakanDokumen-04', 'as' => 'semakanDokumen-04.'], function () {

            Route::get('/', [tukarPeralatan\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\semakanDokumenController::class, 'create'])->name('create');
            Route::get('/{id}/create2', [tukarPeralatan\semakanDokumenController::class, 'create2'])->name('create2');
            Route::post('/store/{id}', [tukarPeralatan\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [tukarPeralatan\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\semakanDokumenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'pindaLpi-04', 'as' => 'pindaLpi-04.'], function () {

            Route::get('/', [tukarPeralatan\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\pindaTarikhController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'laporanLpi-04', 'as' => 'laporanLpi-04.'], function () {

            Route::get('/', [tukarPeralatan\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [tukarPeralatan\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [tukarPeralatan\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [tukarPeralatan\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [tukarPeralatan\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [tukarPeralatan\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [tukarPeralatan\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'keputusan-04', 'as' => 'keputusan-04.'], function () {

            Route::get('/', [tukarPeralatan\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\keputusanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'resitBayaran-04', 'as' => 'resitBayaran-04.'], function () {

            Route::get('/', [tukarPeralatan\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-view-receipt', [tukarPeralatan\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [tukarPeralatan\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-temp-equipment', [tukarPeralatan\resitPembayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'semakanBayaran-04', 'as' => 'semakanBayaran-04.'], function () {

            Route::get('/', [tukarPeralatan\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/create-view-receipt', [tukarPeralatan\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-temp-equipment', [tukarPeralatan\semakanBayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'cetakLesen-04', 'as' => 'cetakLesen-04.'], function () {

            Route::get('/', [tukarPeralatan\cetakLesenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [tukarPeralatan\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [tukarPeralatan\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\cetakLesenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::post('/pin-check/{id}', [tukarPeralatan\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'sokonganUlasanR-04', 'as' => 'sokonganUlasanR-04.'], function () {

            Route::get('/', [tukarPeralatan\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\sokonganUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\sokonganUlasanRController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'semakanUlasanR-04', 'as' => 'semakanUlasanR-04.'], function () {

            Route::get('/', [tukarPeralatan\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\semakanUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\semakanUlasanRController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });

        Route::group(['prefix' => 'keputusanR-04', 'as' => 'keputusanR-04.'], function () {

            Route::get('/', [tukarPeralatan\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarPeralatan\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarPeralatan\keputusanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarPeralatan\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarPeralatan\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarPeralatan\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarPeralatan\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-temp-equipment', [tukarPeralatan\keputusanRController::class, 'viewTempEquipment'])->name('viewTempEquipment');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'lebihTahun', 'as' => 'lebihTahun.'], function () {

        Route::group(['prefix' => 'permohonan-07', 'as' => 'permohonan-07.'], function () {

            Route::get('/', [lebihTahun\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [lebihTahun\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [lebihTahun\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-6', [lebihTahun\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::get('/print_application', [lebihTahun\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [lebihTahun\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [lebihTahun\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [lebihTahun\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [lebihTahun\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [lebihTahun\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submit-negative-feedback', [lebihTahun\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-07', 'as' => 'semakanDokumen-07.'], function () {

            Route::get('/', [lebihTahun\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-07', 'as' => 'pindaLpi-07.'], function () {

            Route::get('/', [lebihTahun\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-07', 'as' => 'laporanLpi-07.'], function () {

            Route::get('/', [lebihTahun\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [lebihTahun\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [lebihTahun\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [lebihTahun\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [lebihTahun\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [lebihTahun\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        Route::group(['prefix' => 'sokonganUlasan-07', 'as' => 'sokonganUlasan-07.'], function () {

            Route::get('/', [lebihTahun\sokonganUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\sokonganUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\sokonganUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\sokonganUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\sokonganUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\sokonganUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\sokonganUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\sokonganUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasan-07', 'as' => 'semakanUlasan-07.'], function () {

            Route::get('/', [lebihTahun\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\semakanUlasanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\semakanUlasanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-07', 'as' => 'sokonganUlasan-1-07.'], function () {

            Route::get('/', [lebihTahun\sokonganUlasan2Controller::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\sokonganUlasan2Controller::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\sokonganUlasan2Controller::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\sokonganUlasan2Controller::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\sokonganUlasan2Controller::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\sokonganUlasan2Controller::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\sokonganUlasan2Controller::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\sokonganUlasan2Controller::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'keputusan-07', 'as' => 'keputusan-07.'], function () {

            Route::get('/', [lebihTahun\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\keputusanController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-07', 'as' => 'resitBayaran-07.'], function () {

            Route::get('/', [lebihTahun\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\resitPembayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/create-view-receipt', [lebihTahun\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [lebihTahun\resitPembayaranController::class, 'submit'])->name('submit');
        });

        Route::group(['prefix' => 'semakanBayaran-07', 'as' => 'semakanBayaran-07.'], function () {
            Route::get('/', [lebihTahun\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [lebihTahun\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\semakanBayaranController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/create-view-receipt', [lebihTahun\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-07', 'as' => 'cetakLesen-07.'], function () {

            Route::get('/', [lebihTahun\cetakLesenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [lebihTahun\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [lebihTahun\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [lebihTahun\cetakLesenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [lebihTahun\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [lebihTahun\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [lebihTahun\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [lebihTahun\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [lebihTahun\cetakLesenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::post('/pin-check/{id}', [lebihTahun\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'tukarEnjin', 'as' => 'tukarEnjin.'], function () {

        Route::group(['prefix' => 'permohonan-05', 'as' => 'permohonan-05.'], function () {

            Route::get('/', [tukarEnjin\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [tukarEnjin\permohonanController::class, 'create'])->name('create');
            Route::get('/{id}/negativeFeedbackDocument', [tukarEnjin\permohonanController::class, 'negativeFeedbackDocument'])->name('negativeFeedbackDocument');
            Route::post('/store', [tukarEnjin\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-6', [tukarEnjin\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::post('/store_tab-5', [tukarEnjin\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::get('/print_application', [tukarEnjin\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [tukarEnjin\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [tukarEnjin\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [tukarEnjin\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [tukarEnjin\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [tukarEnjin\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submit-negative-feedback', [tukarEnjin\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-05', 'as' => 'semakanDokumen-05.'], function () {

            Route::get('/', [tukarEnjin\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [tukarEnjin\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        // //Pinda LPI
        Route::group(['prefix' => 'pindaLpi-05', 'as' => 'pindaLpi-05.'], function () {

            Route::get('/', [tukarEnjin\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-05', 'as' => 'laporanLpi-05.'], function () {

            Route::get('/', [tukarEnjin\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [tukarEnjin\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [tukarEnjin\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [tukarEnjin\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [tukarEnjin\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [tukarEnjin\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [tukarEnjin\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'keputusan-05', 'as' => 'keputusan-05.'], function () {

            Route::get('/', [tukarEnjin\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'resitBayaran-05', 'as' => 'resitBayaran-05.'], function () {

            Route::get('/', [tukarEnjin\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [tukarEnjin\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [tukarEnjin\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [tukarEnjin\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [tukarEnjin\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [tukarEnjin\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanBayaran-05', 'as' => 'semakanBayaran-05.'], function () {

            Route::get('/', [tukarEnjin\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [tukarEnjin\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [tukarEnjin\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [tukarEnjin\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [tukarEnjin\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'cetakLesen-05', 'as' => 'cetakLesen-05.'], function () {

            Route::get('/', [tukarEnjin\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [tukarEnjin\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [tukarEnjin\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [tukarEnjin\cetakLesenController::class, 'store'])->name('store');
            // routes/web.php
            Route::get('/print', [tukarEnjin\cetakLesenController::class, 'print'])
                ->name('print'); // give it the name you use in Blade

            Route::post('/pin-check/{id}', [tukarEnjin\cetakLesenController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [tukarEnjin\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [tukarEnjin\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [tukarEnjin\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'sokonganUlasanR-05', 'as' => 'sokonganUlasanR-05.'], function () {

            Route::get('/', [tukarEnjin\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\sokonganUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'semakanUlasanR-05', 'as' => 'semakanUlasanR-05.'], function () {

            Route::get('/', [tukarEnjin\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\semakanUlasanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'keputusanR-05', 'as' => 'keputusanR-05.'], function () {

            Route::get('/', [tukarEnjin\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [tukarEnjin\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [tukarEnjin\keputusanRController::class, 'store'])->name('store');
            Route::get('/view-inspection', [tukarEnjin\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [tukarEnjin\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [tukarEnjin\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [tukarEnjin\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'gantiKulit', 'as' => 'gantiKulit.'], function () {

        Route::group(['prefix' => 'permohonan-06', 'as' => 'permohonan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\permohonanController@index')->name('index');
            Route::get('/create', 'NelayanDarat\gantiKulit\permohonanController@create')->name('create');
            Route::get('/create2', 'NelayanDarat\gantiKulit\permohonanController@create2')->name('create2');
            Route::post('/store', 'NelayanDarat\gantiKulit\permohonanController@store')->name('store');
            Route::post('/storeAppeal', 'NelayanDarat\gantiKulit\permohonanController@storeAppeal')->name('storeAppeal');
            Route::post('/store_tab7', 'NelayanDarat\gantiKulit\permohonanController@store_tab7')->name('store_tab7');
            Route::post('/store_tab6', 'NelayanDarat\gantiKulit\permohonanController@store_tab6')->name('store_tab6');
            Route::post('/store_tab5', 'NelayanDarat\gantiKulit\permohonanController@store_tab5')->name('store_tab5');
            Route::get('/{id}/negative-feedback', 'NelayanDarat\gantiKulit\permohonanController@negativeFeedback')->name('negativeFeedback');
            Route::get('/{id}/negative-feedback-document', 'NelayanDarat\gantiKulit\permohonanController@negativeFeedbackDocument')->name('negativeFeedbackDocument');
            Route::get('/{id}/negative-feedback-2', 'NelayanDarat\gantiKulit\permohonanController@negativeFeedback2')->name('negativeFeedback2');
            Route::get('/{id}/negative-feedback-document-2', 'NelayanDarat\gantiKulit\permohonanController@negativeFeedbackDocument2')->name('negativeFeedbackDocument2');
            Route::get('/{id}/appealFeedback', 'NelayanDarat\gantiKulit\permohonanController@appealFeedback')->name('appealFeedback');
            Route::get('/viewEquipmentFile', 'NelayanDarat\gantiKulit\permohonanController@viewEquipmentFile')->name('viewEquipmentFile');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\permohonanController@viewDocument')->name('viewDocument');
            Route::get('/get-districts/{stateId}', 'NelayanDarat\gantiKulit\permohonanController@getDistricts')->name('getDistricts');
            Route::get('/get-jetty-river/{districtId}', 'NelayanDarat\gantiKulit\permohonanController@getJettyAndRiver')->name('getJettyAndRiver');
            Route::get('/view-temp-document', [gantiKulit\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [gantiKulit\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'semakanDokumen-06', 'as' => 'semakanDokumen-06.'], function () {

            Route::get('/', [gantiKulit\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [gantiKulit\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpi-06', 'as' => 'pindaLpi-06.'], function () {

            Route::get('/', [gantiKulit\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpi-06', 'as' => 'laporanLpi-06.'], function () {

            Route::get('/', [gantiKulit\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\laporanLpiController::class, 'store'])->name('store');
            Route::post('/store-vessel-info/{id}', [gantiKulit\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
            Route::post('/store-engine-info/{id}', [gantiKulit\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-safety-equipement/{id}', [gantiKulit\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-inspection-info/{id}', [gantiKulit\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-fishing-equipment/{id}', [gantiKulit\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::get('/view-inspection', [gantiKulit\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
        });

        Route::group(['prefix' => 'keputusan-06', 'as' => 'keputusan-06.'], function () {

            Route::get('/', [gantiKulit\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\keputusanController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\keputusanController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'semakanDokumenLupus-06', 'as' => 'semakanDokumenLupus-06.'], function () {
            Route::get('/', [gantiKulit\semakanDokumenLupusController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\semakanDokumenLupusController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\semakanDokumenLupusController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\semakanDokumenLupusController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\semakanDokumenLupusController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\semakanDokumenLupusController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\semakanDokumenLupusController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [gantiKulit\semakanDokumenLupusController::class, 'createFaultRecord'])->name('createFaultRecord');
        });

        Route::group(['prefix' => 'pindaLpiLupus-06', 'as' => 'pindaLpiLupus-06.'], function () {

            Route::get('/', [gantiKulit\pindaTarikhLupusController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\pindaTarikhLupusController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\pindaTarikhLupusController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\pindaTarikhLupusController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\pindaTarikhLupusController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\pindaTarikhLupusController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\pindaTarikhLupusController::class, 'viewFaultRecord'])->name('viewFaultRecord');
        });

        Route::group(['prefix' => 'laporanLpiLupus-06', 'as' => 'laporanLpiLupus-06.'], function () {

            Route::get('/', [gantiKulit\laporanLpiLupusController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\laporanLpiLupusController::class, 'create'])->name('create');
            Route::post('/store-lupus/{id}', [gantiKulit\laporanLpiLupusController::class, 'store_tab1'])->name('store_tab1');
            Route::post('/store/{id}', [gantiKulit\laporanLpiLupusController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\laporanLpiLupusController::class, 'viewInspectionDocument'])->name('viewInspectionDocument');
        });

        Route::group(['prefix' => 'semakanLupus-06', 'as' => 'semakanLupus-06.'], function () {

            Route::get('/', [gantiKulit\semakLupusController::class, 'index'])->name('index');
            Route::get('/{id}/create', [gantiKulit\semakLupusController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\semakLupusController::class, 'store'])->name('store');
            Route::get('/view-inspection', [gantiKulit\semakLupusController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [gantiKulit\semakLupusController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\semakLupusController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\semakLupusController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-disposal', [gantiKulit\semakLupusController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'resitBayaran-06', 'as' => 'resitBayaran-06.'], function () {

            Route::get('/', [gantiKulit\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-equipment', [gantiKulit\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [gantiKulit\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [gantiKulit\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\semakLupusController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'semakanBayaran-06', 'as' => 'semakanBayaran-06.'], function () {

            Route::get('/', [gantiKulit\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-equipment', [gantiKulit\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [gantiKulit\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\semakanBayaranController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'cetakLesen-06', 'as' => 'cetakLesen-06.'], function () {

            Route::get('/', [gantiKulit\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [gantiKulit\cetakLesenController::class, 'print'])->name('print');

            Route::post('/store/{id}', [gantiKulit\cetakLesenController::class, 'store'])->name('store');
            Route::post('/pin-check/{id}', [gantiKulit\cetakLesenController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [gantiKulit\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [gantiKulit\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\cetakLesenController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'sokonganUlasanR-06', 'as' => 'sokonganUlasanR-06.'], function () {
            Route::get('/', [gantiKulit\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\sokonganUlasanRController::class, 'store'])->name('store');
            Route::post('/pin-check/{id}', [gantiKulit\sokonganUlasanRController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [gantiKulit\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\sokonganUlasanRController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [gantiKulit\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\sokonganUlasanRController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'semakanUlasanR-06', 'as' => 'semakanUlasanR-06.'], function () {

            Route::get('/', [gantiKulit\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\semakanUlasanRController::class, 'store'])->name('store');
            Route::post('/pin-check/{id}', [gantiKulit\semakanUlasanRController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [gantiKulit\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\semakanUlasanRController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [gantiKulit\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\semakanUlasanRController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'keputusanR-06', 'as' => 'keputusanR-06.'], function () {

            Route::get('/', [gantiKulit\keputusanRController::class, 'index'])->name('index');
            Route::get('/create/{id}', [gantiKulit\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [gantiKulit\keputusanRController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [gantiKulit\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [gantiKulit\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [gantiKulit\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [gantiKulit\keputusanRController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [gantiKulit\keputusanRController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-disposal', [gantiKulit\keputusanRController::class, 'viewInspectionDisposal'])->name('viewInspectionDisposal');
        });

        Route::group(['prefix' => 'keputusan-06', 'as' => 'keputusan-06.'], function () {
            Route::get('/', 'NelayanDarat\gantiKulit\keputusanController@index')->name('index');
            Route::get('/{id}/create', 'NelayanDarat\gantiKulit\keputusanController@create')->name('create');
            Route::post('/store/{id}', 'NelayanDarat\gantiKulit\keputusanController@store')->name('store');
            Route::get('/viewInspectionDocument', 'NelayanDarat\gantiKulit\keputusanController@viewInspectionDocument')->name('viewInspectionDocument');
            Route::get('/viewEquipment', 'NelayanDarat\gantiKulit\keputusanController@viewEquipment')->name('viewEquipment');
            Route::get('/viewDocument', 'NelayanDarat\gantiKulit\keputusanController@viewDocument')->name('viewDocument');
            Route::get('/viewFaultDocument', 'NelayanDarat\gantiKulit\keputusanController@viewFaultDocument')->name('viewFaultDocument');
            Route::get('/viewReceipt', 'NelayanDarat\gantiKulit\keputusanController@viewReceipt')->name('viewReceipt');
            Route::get('/viewInspectionDisposal', 'NelayanDarat\gantiKulit\keputusanController@viewInspectionDisposal')->name('viewInspectionDisposal');
        });
    });

    // ================================================================================================================

    Route::group(['prefix' => 'kadPendaftaran', 'as' => 'kadPendaftaran.'], function () {

        Route::group(['prefix' => 'permohonan-08', 'as' => 'permohonan-08.'], function () {

            Route::get('/', [kadPendaftaran\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [kadPendaftaran\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [kadPendaftaran\permohonanController::class, 'store'])->name('store');
            Route::post('/store_tab-1', [kadPendaftaran\permohonanController::class, 'store_tab1'])->name('store_tab1');
            Route::post('/store_tab-2', [kadPendaftaran\permohonanController::class, 'store_tab2'])->name('store_tab2');
            Route::post('/store_tab-3', [kadPendaftaran\permohonanController::class, 'store_tab3'])->name('store_tab3');
            Route::post('/store_tab-4', [kadPendaftaran\permohonanController::class, 'store_tab4'])->name('store_tab4');
            Route::post('/store_tab-5', [kadPendaftaran\permohonanController::class, 'store_tab5'])->name('store_tab5');
            Route::post('/store_tab-6', [kadPendaftaran\permohonanController::class, 'store_tab6'])->name('store_tab6');
            Route::post('/store_tab-7', [kadPendaftaran\permohonanController::class, 'store_tab7'])->name('store_tab7');
            Route::get('/print_application', [kadPendaftaran\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [kadPendaftaran\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [kadPendaftaran\permohonanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/{id}/negative-feedback', [kadPendaftaran\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/negative-feedback-document', [kadPendaftaran\permohonanController::class, 'negativeFeedbackDocument'])->name('negativeFeedbackDocument');
            Route::get('/{id}/appeal-feedback', [kadPendaftaran\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [kadPendaftaran\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [kadPendaftaran\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
            Route::get('/getDistricts/{state_id}', [kadPendaftaran\permohonanController::class, 'getDistricts'])->name('getDistricts');
            Route::get('/getJetties/{district_id}', [kadPendaftaran\permohonanController::class, 'getJetties'])->name('getJetties');
            Route::get('/getRivers/{district_id}', [kadPendaftaran\permohonanController::class, 'getRivers'])->name('getRivers');
        });

        Route::group(['prefix' => 'semakanDokumen-08', 'as' => 'semakanDokumen-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanDokumenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [kadPendaftaran\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'pindaLpi-08', 'as' => 'pindaLpi-08.'], function () {

            Route::get('/', [kadPendaftaran\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\pindaTarikhController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'laporanLpi-08', 'as' => 'laporanLpi-08.'], function () {

            Route::get('/', [kadPendaftaran\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [kadPendaftaran\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [kadPendaftaran\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [kadPendaftaran\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [kadPendaftaran\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [kadPendaftaran\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        Route::group(['prefix' => 'sokonganUlasan-08', 'as' => 'sokonganUlasan-08.'], function () {

            Route::get('/', [kadPendaftaran\sokonganUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\sokonganUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\sokonganUlasanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\sokonganUlasanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\sokonganUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\sokonganUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\sokonganUlasanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanUlasan-08', 'as' => 'semakanUlasan-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanUlasanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\semakanUlasanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanUlasanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanUlasanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanUlasanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanUlasanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\semakanUlasanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'sokonganUlasan-1-08', 'as' => 'sokonganUlasan-1-08.'], function () {

            Route::get('/', [kadPendaftaran\sokonganUlasan2Controller::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\sokonganUlasan2Controller::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\sokonganUlasan2Controller::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [kadPendaftaran\sokonganUlasan2Controller::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'keputusan-08', 'as' => 'keputusan-08.'], function () {

            Route::get('/', [kadPendaftaran\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [kadPendaftaran\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\keputusanController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\keputusanController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [lesenBaharu\keputusanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'resitBayaran-08', 'as' => 'resitBayaran-08.'], function () {

            Route::get('/', [kadPendaftaran\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\resitPembayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\resitPembayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::post('/submit/{id}', [kadPendaftaran\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-inspection', [kadPendaftaran\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanBayaran-08', 'as' => 'semakanBayaran-08.'], function () {

            Route::get('/', [kadPendaftaran\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [kadPendaftaran\semakanBayaranController::class, 'store'])->name('store');
            Route::get('/view-temp-equipment', [kadPendaftaran\semakanBayaranController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [kadPendaftaran\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'cetakLesen-08', 'as' => 'cetakLesen-08.'], function () {

            Route::get('/', [kadPendaftaran\cetakLesenController::class, 'index'])->name('index');
            Route::get('/create/{id}', [kadPendaftaran\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [kadPendaftaran\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [kadPendaftaran\cetakLesenController::class, 'store'])->name('store');
            Route::post('/pin-check/{id}', [kadPendaftaran\cetakLesenController::class, 'semakPin'])->name('semakPin');
            Route::get('/view-temp-equipment', [kadPendaftaran\cetakLesenController::class, 'viewTempEquipment'])->name('viewTempEquipment');
            Route::get('/view-temp-document', [kadPendaftaran\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [kadPendaftaran\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-receipt', [kadPendaftaran\cetakLesenController::class, 'viewReceipt'])->name('viewReceipt');
            Route::get('/view-inspection', [kadPendaftaran\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/print_card', [kadPendaftaran\cetakLesenController::class, 'printCard'])->name('printCard');
        });
    });

    // ===========================================================================================================================================

    Route::group(['prefix' => 'baharuKadNelayan', 'as' => 'baharuKadNelayan.'], function () {

        Route::group(['prefix' => 'permohonan-09', 'as' => 'permohonan-09.'], function () {

            Route::get('/', [baharuKadNelayan\permohonanController::class, 'index'])->name('index');
            Route::get('/create', [baharuKadNelayan\permohonanController::class, 'create'])->name('create');
            Route::post('/store', [baharuKadNelayan\permohonanController::class, 'store'])->name('store');
            Route::get('/print_application', [baharuKadNelayan\permohonanController::class, 'printApplication'])->name('printApplication');
            Route::get('/view-temp-document', [baharuKadNelayan\permohonanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-equipment', [baharuKadNelayan\permohonanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/{id}/negative-feedback', [baharuKadNelayan\permohonanController::class, 'negativeFeedback'])->name('negativeFeedback');
            Route::get('/{id}/appeal-feedback', [baharuKadNelayan\permohonanController::class, 'appealFeedback'])->name('appealFeedback');
            Route::post('/store-appeal', [baharuKadNelayan\permohonanController::class, 'storeAppeal'])->name('storeAppeal');
            Route::post('/submi-negative-feedback', [baharuKadNelayan\permohonanController::class, 'submitNegativeFeedback'])->name('submitNegativeFeedback');
        });

        Route::group(['prefix' => 'semakanDokumen-09', 'as' => 'semakanDokumen-09.'], function () {

            Route::get('/', [baharuKadNelayan\semakanDokumenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\semakanDokumenController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\semakanDokumenController::class, 'store'])->name('store');
            Route::get('/view-equipment', [baharuKadNelayan\semakanDokumenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\semakanDokumenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\semakanDokumenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [kadPendaftaran\semakanDokumenController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\semakanDokumenController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'pindaLpi-09', 'as' => 'pindaLpi-09.'], function () {

            Route::get('/', [baharuKadNelayan\pindaTarikhController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\pindaTarikhController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\pindaTarikhController::class, 'store'])->name('store');
            Route::get('/view-equipment', [baharuKadNelayan\pindaTarikhController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\pindaTarikhController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\pindaTarikhController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::post('/create-fault-record', [kadPendaftaran\pindaTarikhController::class, 'createFaultRecord'])->name('createFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\pindaTarikhController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'laporanLpi-09', 'as' => 'laporanLpi-09.'], function () {

            Route::get('/', [baharuKadNelayan\laporanLpiController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\laporanLpiController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\laporanLpiController::class, 'store'])->name('store');
            Route::get('/view-inspection', [baharuKadNelayan\laporanLpiController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-equipment', [baharuKadNelayan\laporanLpiController::class, 'viewEquipment'])->name('viewEquipment');
            Route::post('/store-fishing-equipment/{id}', [baharuKadNelayan\laporanLpiController::class, 'storePeralatanMenangkapIkan'])->name('storePeralatanMenangkapIkan');
            Route::post('/store-inspection-info/{id}', [baharuKadNelayan\laporanLpiController::class, 'storePengesahanPemeriksaan'])->name('storePengesahanPemeriksaan');
            Route::post('/store-safety-equipment/{id}', [baharuKadNelayan\laporanLpiController::class, 'storePeralatanKeselamatan'])->name('storePeralatanKeselamatan');
            Route::post('/store-vesel-info/{id}', [baharuKadNelayan\laporanLpiController::class, 'storeMaklumatEnjin'])->name('storeMaklumatEnjin');
            Route::post('/store-engine-info/{id}', [baharuKadNelayan\laporanLpiController::class, 'storeMaklumatVesel'])->name('storeMaklumatVesel');
        });

        Route::group(['prefix' => 'keputusan-09', 'as' => 'keputusan-09.'], function () {

            Route::get('/', [baharuKadNelayan\keputusanController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\keputusanController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\keputusanController::class, 'store'])->name('store');
            Route::get('/view-equipment', [baharuKadNelayan\keputusanController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\keputusanController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\keputusanController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\keputusanController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'resitBayaran-09', 'as' => 'resitBayaran-09.'], function () {

            Route::get('/', [baharuKadNelayan\resitPembayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\resitPembayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\resitPembayaranController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\resitPembayaranController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\resitPembayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\resitPembayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\resitPembayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\resitPembayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-receipt', [baharuKadNelayan\resitPembayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'semakanBayaran-09', 'as' => 'semakanBayaran-09.'], function () {

            Route::get('/', [baharuKadNelayan\semakanBayaranController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\semakanBayaranController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\semakanBayaranController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\semakanBayaranController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\semakanBayaranController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\semakanBayaranController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\semakanBayaranController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\semakanBayaranController::class, 'viewInspection'])->name('viewInspection');
            Route::get('/view-receipt', [baharuKadNelayan\semakanBayaranController::class, 'viewReceipt'])->name('viewReceipt');
        });

        Route::group(['prefix' => 'cetakLesen-09', 'as' => 'cetakLesen-09.'], function () {

            Route::get('/', [baharuKadNelayan\cetakLesenController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\cetakLesenController::class, 'create'])->name('create');
            Route::get('/print', [baharuKadNelayan\cetakLesenController::class, 'print'])->name('print');
            Route::post('/store/{id}', [baharuKadNelayan\cetakLesenController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\cetakLesenController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\cetakLesenController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\cetakLesenController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\cetakLesenController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\cetakLesenController::class, 'viewInspection'])->name('viewInspection');
            Route::post('/{id}/pin-check', [baharuKadNelayan\cetakLesenController::class, 'semakPin'])->name('semakPin');
        });

        Route::group(['prefix' => 'sokonganUlasanR-09', 'as' => 'sokonganUlasanR-09.'], function () {

            Route::get('/', [baharuKadNelayan\sokonganUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\sokonganUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\sokonganUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\sokonganUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\sokonganUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\sokonganUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\sokonganUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\sokonganUlasanRController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'semakanUlasanR-09', 'as' => 'semakanUlasanR-09.'], function () {

            Route::get('/', [baharuKadNelayan\semakanUlasanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\semakanUlasanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\semakanUlasanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\semakanUlasanRController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\semakanUlasanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\semakanUlasanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\semakanUlasanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\semakanUlasanRController::class, 'viewInspection'])->name('viewInspection');
        });

        Route::group(['prefix' => 'keputusanR-09', 'as' => 'keputusanR-09.'], function () {

            Route::get('/', [baharuKadNelayan\keputusanRController::class, 'index'])->name('index');
            Route::get('/{id}/create', [baharuKadNelayan\keputusanRController::class, 'create'])->name('create');
            Route::post('/store/{id}', [baharuKadNelayan\keputusanRController::class, 'store'])->name('store');
            Route::post('/submit/{id}', [baharuKadNelayan\keputusanRController::class, 'submit'])->name('submit');
            Route::get('/view-equipment', [baharuKadNelayan\keputusanRController::class, 'viewEquipment'])->name('viewEquipment');
            Route::get('/view-temp-document', [baharuKadNelayan\keputusanRController::class, 'viewTempDocument'])->name('viewTempDocument');
            Route::get('/view-fault-record', [baharuKadNelayan\keputusanRController::class, 'viewFaultRecord'])->name('viewFaultRecord');
            Route::get('/view-inspection', [baharuKadNelayan\keputusanRController::class, 'viewInspection'])->name('viewInspection');
        });
    });

    // ===================================================================================================================================================================================================

    Route::group(['prefix' => 'rekodPermohonan', 'as' => 'rekodPermohonan.'], function () {

        Route::group(['prefix' => 'nd', 'as' => 'nd.'], function () {
            Route::get('/', [senarai\senaraiController::class, 'index'])->name('index');
        });
    });

    // FARIS ===================================================================================================================================================================================================

    Route::get('/surat/{id}', 'SuratController@show')->name('surat.show');
    Route::get('/qrcode', 'QrCodeController@index')->name('qrcode.index');

    // ============================================================================================================

    // Kerang
    Route::group(['prefix' => 'application-kerang', 'as' => 'application-kerang.'], function () {

        // Permohonan Kerang
        Route::group(['prefix' => 'form-kerang', 'as' => 'form-kerang.'], function () {
            Route::get('/', 'PermohonanController@index')->name('index');
            Route::get('/create', 'PermohonanController@create')->name('create');
            Route::post('/store', 'PermohonanController@store')->name('store');
            Route::get('/getDistricts', 'PermohonanController@getDistricts')->name('getDistricts');
            Route::get('/{id}/edit-mohon', 'PermohonanController@editMohon')->name('edit-mohon');
            Route::put('/{id}/update', 'PermohonanController@update')->name('update');
            Route::get('/{id}/download-keputusan', 'PermohonanController@downloadKeputusan')->name('download-keputusan');
            Route::get('/create-guna-baki', 'PermohonanController@createGunaBaki')->name('create-guna-baki');
            Route::post('/store-baki', 'PermohonanController@storeBakiKerang')->name('store-baki');
            // Route::get('/{id}', 'PermohonanController@show')->name('show');
            // Route::get('/{id}/edit', 'PermohonanController@edit')->name('edit');
            // Route::put('/{id}', 'PermohonanController@update')->name('update');
            // Route::delete('/{id}', 'PermohonanController@destroy')->name('destroy');
        });

        // Semakan Daerah (Kebun)
        Route::group(['prefix' => 'semakan-daerah-kebun', 'as' => 'semakan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@indexSemakan')->name('indexSemakan');
            Route::get('/{id}/edit', 'PermohonanController@edit')->name('edit');
            Route::post('/{id}/update-semakan', 'PermohonanController@updateSemakan')->name('update-semakan');

        });
        // Keputusan Daerah (Kebun)
        Route::group(['prefix' => 'keputusan-daerah-kebun', 'as' => 'keputusan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@IndexkeputusanDaerahKebun')->name('IndexkeputusanDaerahKebun');
            Route::get('/{id}/edit-keputusan-form', 'PermohonanController@EditKeputusan')->name('edit-keputusan-form');
            Route::post('/{id}/update-keputusan', 'PermohonanController@updateKeputusan')->name('update-keputusan');

        });
        // Pengesahan Daerah (Benih)
        Route::group(['prefix' => 'pengesahan-daerah-benih', 'as' => 'pengesahan-daerah-benih.'], function () {
            Route::get('/', 'PermohonanController@indexpengesahanDaerahBenih')->name('indexpengesahanDaerahBenih');
            Route::get('/{id}/edit', 'PermohonanController@editPengesahanDaerahBenih')->name('edit');
            Route::post('/{id}/update', 'PermohonanController@updatePengesahanDaerahBenih')->name('update');

            // Route for verifying PIN (used by AJAX)
            Route::post('/verify-pin', 'PermohonanController@verifyPin')->name('verify-pin');

            // Route for downloading Surat Butiran Pembelian PDF
            Route::get('/{id}/pdf', 'PermohonanController@downloadSuratButiranBenih')->name('download-pdf');
        });

        // Pengesahan Daerah (Kebun)
        Route::group(['prefix' => 'pengesahan-daerah-kebun', 'as' => 'pengesahan-daerah-kebun.'], function () {
            Route::get('/', 'PermohonanController@indexPengesahanDaerahKebun')->name('indexPengesahanDaerahKebun');
            Route::get('/{id}/edit', 'PermohonanController@editPengesahanDaerahKebun')->name('edit');
            Route::post('/{id}/update', 'PermohonanController@updatePengesahanDaerahKebun')->name('update');
            Route::post('/verify-pin', 'PermohonanController@verifyPinPengesahan')->name('verify-pin');

            // New route to download the surat PDF
            Route::get('/{id}/download-surat', 'PermohonanController@downloadSuratPemindahan')->name('download-surat');
        });

    });

    // Modul Kuota Kerang

    Route::prefix('shellquota')->name('shellquota.')->controller('ShellQuotaController')->group(function () {
        Route::get('/form', 'form')->name('form');
        Route::post('form', 'saveform')->name('saveform');
        Route::get('form/{id}', 'formview')->name('formview');
        Route::get('/', 'formlist')->name('formlist');
    });

    // Modul FA
    Route::prefix('fa')->name('fa.')->group(function () {

        // ShellQuota
        Route::prefix('shellquota')->name('shellquota.')->controller('Fa\FaController')->group(function () {
            Route::get('/list', 'formlist')->name('form');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/status', 'formviewStatus')->name('formview.status');
            Route::get('/formview/{id}/licensefile', 'downloadlicensefile')->name('formview.licensefile');
            Route::post('/formview/{id}/savesokongan', 'savesokongan')->name('formview.savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/save', 'paymentsave')->name('paymentsave');
            Route::get('history', 'history')->name('history');
            Route::get('history/{id}', 'historyview')->name('history.view');
        });

        // Sample Area

        Route::prefix('samplearea')->name('samplearea.')->controller('Fa\SampleAreaController')->group(function () {
            Route::get('', 'list')->name('list');
            Route::get('open/{id?}', 'open')->name('open');
            Route::post('open', 'saveopen')->name('saveopen');
            Route::get('view/{id}', 'viewopen')->name('view');
        });

        // License

        Route::prefix('license')->name('license.')->controller('Fa\LicenseController')->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('form/{id}', 'formview')->name('formview');
            Route::post('form/{id}', 'savesokongan')->name('savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/{id}', 'paymentsave')->name('paymentsave');

        });
        // culture shells
        Route::prefix('culture')->name('culture.')->controller("Fa\CulturedShellsController")->group(function () {
            Route::get('list', 'formlist')->name('formlist');
            Route::get('formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/status', 'formviewStatus')->name('formview.status');
            Route::post('/formview/{id}/savesokongan', 'savesokongan')->name('formview.savesokongan');
            Route::get('/formview/{id}/licensefile', 'downloadlicensefile')->name('formview.licensefile');

            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/save', 'paymentsave')->name('paymentsave');
        });

    });
    // END MODUL FA

    // Modul KDP

    Route::prefix('kdp')->name('kdp.')->group(function () {

        Route::prefix('shellquota')->name('shellquota.')->controller(KdpController::class)->group(function () {
            Route::get('/list', 'formlist')->name('form');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/savetindakan', 'savetindakan')->name('formview.savetindakan');
            Route::get('/payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/check', 'checkpayment')->name('checkpayment');
            Route::get('print', 'print')->name('print');
            Route::post('checkpin', 'checkpin')->name('checkpin');
            Route::post('ssd/save', 'savessd')->name('ssd.save');
            Route::get('history', 'history')->name('history');
            Route::get('history/{id}', 'historyview')->name('history.view');
            Route::get('print/card', 'printcard')->name('print.card');
        });

        Route::prefix('samplearea')->name('samplearea.')->controller(SampleAreaController::class)->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('view/{id}', 'formview')->name('formview');
            Route::post('view/savetindakan/{id}', 'savetindakan')->name('formview.savetindakan');
            Route::get('print/notice', 'listnotice')->name('print.notice.list');
            Route::post('notice/save/{sample_area_id}', 'savenotice')->name('savenotice');
            Route::post('notice/delete/{sample_area_id}', 'deletenotice')->name('deletenotice');
            Route::post('notice/info/save/', 'savenoticeinfo')->name('savenoticeinfo');
            Route::get('print/notice/{id}', 'viewnotice')->name('print.notice.view');
            Route::get('print/notice/{id}/file', 'filenotice')->name('print.notice.file');
        });

        Route::prefix('license')->name('license.')->controller(LicenseController::class)->group(function () {
            Route::get('list', 'formlist')->name('list');
            Route::get('form/{id}', 'formview')->name('formview');
            Route::post('form/{id}', 'savesokongan')->name('savesokongan');
            Route::get('payment', 'payment')->name('payment');
            Route::get('payment/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/{id}', 'paymentsave')->name('paymentsave');
            Route::get('print', 'print')->name('print');
            Route::post('print/check/pin', 'checkpin')->name('checkpin');
            Route::post('print/save', 'saveprint')->name('saveprint');
            Route::get('print/card', 'printcard')->name('print.card');
        });

        Route::prefix('culture')->name('culture.')->controller(CulturedShellsController::class)->group(function () {
            Route::get('/list', 'formlist')->name('formlist');
            Route::get('/formview/{id}', 'formview')->name('formview');
            Route::post('/formview/{id}/savetindakan', 'savetindakan')->name('formview.savetindakan');

            Route::get('/payment', 'payment')->name('payment');
            Route::get('payment/view/{id}', 'paymentview')->name('paymentview');
            Route::post('payment/view/{id}/check', 'checkpayment')->name('checkpayment');

            Route::get('print', 'print')->name('print');
            Route::post('checkpin', 'checkpin')->name('checkpin');
            Route::post('ssd/save', 'savessd')->name('ssd.save');
            Route::get('print/card', 'printcard')->name('print.card');
        });

    });
    // END MODUL KDP

    // MODUL KCSPT

    Route::prefix('kcspt')->name('kcspt.')->group(function () {

        // Sample AREA
        Route::prefix('samplearea')->name('samplearea.')->controller("Kcspt\SampleAreaController")->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/{id}', 'view')->name('view');
            Route::post('/{id}', 'save')->name('save');
        });
    });

    // END MODUL KCSPT

    // MODUL PPN

    Route::prefix('ppn')->name('ppn.')->group(function () {

        // Sample AREA
        Route::prefix('samplearea')->name('samplearea.')->controller("Ppn\SampleAreaController")->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/{id}', 'view')->name('view');
            Route::post('/{id}', 'save')->name('save');
        });
    });

    // END MODUL PPN

    // MODUL PERMOHONAN LESEN Semulajadi

    Route::prefix('license')->name('license.')->controller('LicenseController')->group(function () {
        Route::get('list', 'formlist')->name('formlist');
        Route::get('form/{sampleareaid}/{id?}', 'formview')->name('formview');
        Route::post('form', 'formsave')->name('formsave');
    });

    // END MODUL PERMOHONAN LESEN SEMULA JADI

    // MODUL PERMOHONAN LESEN KULTUR

    Route::prefix('culture')->name('culture.')->controller('CulturedController')->group(function () {
        route::get('license', 'formlist')->name('formlist');
        Route::post('save', 'saveform')->name('saveform');
        route::get('license/create', 'form')->name('form');
        route::get('license/{id}', 'formview')->name('formview');
    });

    // ============================================================================================================

    // Get Entity By Level
    Route::get('/entities/{level}', function ($level) {
        $entities = Helper::getEntitiesByLevel($level);

        return response()->json($entities);
    })->name('getEntitiesByLevel');

    // azim
    Route::group(['prefix' => 'mppi-vessel-application-bdn', 'as' => 'mppi-vessel-application-bdn.'], function () {

        //
        Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
            Route::get('/', 'MppiVessel\BDN\pemohon\permohonanController@index')->name('index');
            Route::get('/create', 'MppiVessel\BDN\pemohon\permohonanController@create')->name('create');
            Route::post('/submit', 'MppiVessel\BDN\pemohon\permohonanController@store')->name('submit');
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

        Route::group(['prefix' => 'kickoff-minute-meeting', 'as' => 'kickoff-minute-meeting.'], function () {
            Route::get('/', 'VeselMppi\BDN\pegawai\minitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@create')->name('create');
            Route::post('/save/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@save')->name('save');
            Route::post('/submit/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@submit')->name('submit');
            Route::post('/preview/{id}', 'VeselMppi\BDN\pegawai\minitMesyuaratController@preview')->name('preview');
        });

        Route::group(['prefix' => 'kickoff-minute-review', 'as' => 'kickoff-minute-review.'], function () {
            Route::get('/', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@index')->name('index');
            Route::get('/{id}', 'VeselMppi\BDN\pegawai\semakanminitMesyuaratController@create')->name('create');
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

    });
    //azim

    // Azrul------------------------------------------------------------------------------------------------------------
    //Modul PPTPU
    Route::prefix('pptpu')->name('pptpu.')->controller("PptpuController")->group(function () {
        Route::get('/borang', 'pptpu')->name('form');
        Route::match(['get', 'post'], '/senarai', 'pptpu_list')->name('list');
        Route::get('/edit/{id}', 'pptpu_edit')->name('edit');
        // Route::get('/get-vessel-tool/{id}', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-vessel-tool', 'getVesselTools')->name('getVesselTools');
        Route::get('/get-application-list', 'getApplicationList')->name('getApplicationList');
        Route::post('/saveform', 'store')->name('saveform');
        Route::post('/deleteform', 'destroy')->name('deleteform');
        Route::post('/updateformpptpu', 'update')->name('updateformpptpu');
        Route::get('/surat-keputusan/{id}', 'suratKeputusan')->name('suratKeputusan');

        // Route::post('/rayuan', 'rayuan_submit')->name('rayuan');
        Route::get('/atf-cetak', 'atf')->name('atf');
        Route::get('/atf', 'senaraiKelulusanAtf')->name('senaraiKelulusanAtf');
        Route::get('/perakuan-atf/{id}/{uuid}', 'perakuanAtf')->name('perakuanAtf');
        Route::post('/perakuan-atf-submit', 'perakuanAtfTerima')->name('perakuanAtfTerima');
        Route::get('/rayuan-permohonan/{id}', 'rayuanForm')->name('rayuanForm');
        Route::post('/rayuan-submit', 'rayuan_submit')->name('rayuanSubmit');

        //sample
        Route::get('/sample-form', 'form_sample')->name('form_sample');

        // pegawai semakan
        Route::get('/senarai_semak_permohonan', 'fadList')->name('fad_list');
        Route::get('/serahan_ssd_lama', 'ssdLama')->name('ssd_lama');
        Route::post('/semakan/submit', 'review_submit')->name('reviewSubmit');
        Route::post('/document', 'saveDokumen')->name('saveDokumen');
        Route::get('/semakan/{id}/{user_id}', 'pptpu_review')->name('review');
        Route::get('/semakan_atf/{id}/{user_id}', 'atf_review')->name('atf_review');
        Route::get('/semakan_serahan_ssd_lama/{id}/{user_id}', 'ssd_review')->name('ssdReview');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran/{id}/{user_id}', 'tambahButiranPembayaran')->name('tambahButiranPembayaran');
        Route::match(['get', 'post'], '/tambah_butiran_pembayaran_atf/{id}/{user_id}', 'tambahButiranPembayaranAtf')->name('tambahButiranPembayaranAtf');
        Route::get('/pembayaran_pptpu', 'pembayaranList')->name('pembayaran_list');
        Route::post('/pembayaran/tambah', 'pembayaran_submit')->name('pembayaranSubmit');
        Route::post('/pembayaran/tambah-atf', 'pembayaran_submit_atf')->name('pembayaran_submit_atf');
        Route::post('/serahan_ssd_lama', 'serahSsdLama')->name('serahSsdLama');
        Route::post('/kemaskini_ssd_baru', 'ssdBaru')->name('ssdBaru');
        Route::get('/cetak_ssd/{id}', 'cetakKad')->name('cetak_ssd');
        Route::post('/carian_permohonan_pin', 'checkPinApp')->name('checkPinApp');
        Route::get('/senarai-kelulusan-atf', 'senaraiAtf')->name('senaraiAtf');
        Route::get('/kelulusan-atf', 'cetakAtf')->name('cetakAtf');
        Route::get('/sijil-atf', 'sijilAtf')->name('sijilAtf');
        Route::post('/upload-sijil-atf', 'uploadSijilAtf')->name('uploadSijilAtf');
        Route::get('/pembayaran-atf', 'bayarAtf')->name('bayarAtf');
        Route::post('/update-atf-received', 'updateAtfReceived')->name('updateAtfReceived');
    });

    // Azrul------------------------------------------------------------------------------------------------------------

    //KPV01 dan KPV02 START  NAZRAN
    Route::group(['prefix' => 'kpv0102', 'as' => 'kpv0102.'], function () {
    Route::group(['prefix' => 'permohonanLesenVesel', 'as' => 'permohonanLesenVesel.'], function () {
        Route::get('/', [VesselLicenseController::class, 'index'])->name('index');
        Route::get('/create', [VesselLicenseController::class, 'create'])->name('create.vessel.license');
        Route::post('/store', [VesselLicenseController::class, 'newApplication'])->name('store.vessel.license');
        Route::get('/edit/step-2', [VesselLicenseController::class, 'applicationInfo'])->name('step2');
        Route::get('/edit/step-3', [VesselLicenseController::class, 'submitDocument'])->name('step3');
        Route::get('/edit/step-4', [VesselLicenseController::class, 'confirmation'])->name('step4');
        Route::get('/edit/step-1', [VesselLicenseController::class, 'editStep1'])->name('step-1.edit');

        //View
        Route::get('/view/step-1/{id}', [VesselLicenseController::class, 'viewStage1'])->name('step-1.view');
        Route::get('/view/step-2/{id}', [VesselLicenseController::class, 'viewStage2'])->name('step-2.view');
        Route::get('/view/step-3/{id}', [VesselLicenseController::class, 'viewStage3'])->name('step-3.view');
        Route::get('/view/step-4/{id}', [VesselLicenseController::class, 'viewStage4'])->name('step-4.view');
        Route::get('/view/interview-result/{id}', [VesselLicenseController::class, 'viewInterviewResult'])->name('interview.result.view');
        Route::get('/view/interview/{id}', [VesselLicenseController::class, 'viewInterview'])->name('interview.view');

        Route::post('/update/step-1', [VesselLicenseController::class, 'editApplicationStage1'])->name('step-1.update');
        Route::post('/update/step-2', [VesselLicenseController::class, 'editApplicationStage2'])->name('step-2.update');
        Route::post('/update/step-3', [VesselLicenseController::class, 'storeDocument'])->name('step-3.document');
        Route::post('/update/step-4', [VesselLicenseController::class, 'agreeTerms'])->name('step-4.agreeTerms');
        Route::get('/vessel-form/binabaru', function (Illuminate\Http\Request $request) {
            $jenisPerolehan = $request->query('jenis_perolehan');
            return view('app.vessel_license_applicant.partials.binabaru', compact('jenisPerolehan'));
        })->name('vessel-form.binabaru');

        Route::get('/vessel-form/terpakai', function (Illuminate\Http\Request $request) {
            $jenisPerolehan = $request->query('jenis_perolehan');
            return view('app.vessel_license_applicant.partials.terpakai', compact('jenisPerolehan'));
        })->name('vessel-form.terpakai');

        Route::get('/suratKelulusanKPV0102/{id}', [VesselLicenseController::class, 'suratKelulusanKPV0102'])->name('suratKelulusanKPV0102');

        // AJAX endpoint for district population
        Route::get('/districts/{state}', [VesselLicenseController::class, 'getDistrictsByState'])->name('districts.by.state');

        Route::get('/interview/{id}', [VesselLicenseController::class, 'interview'])->name('interview');
        Route::post('/update/interview/{id}', [VesselLicenseController::class, 'updateInterview'])->name('interview.update');
        Route::post('/update/application-result/{id}', [VesselLicenseController::class, 'updateInterviewResult'])->name('application.result.update');

        //Pertukaran Syarat Diluluskan
        Route::get('/change-condition/approve/{id}', [VesselLicenseController::class, 'viewInterviewResultUpdated'])->name('change.condition.approve');
    });

    Route::group(['prefix' => 'permohonanLesenVesel/internal', 'as' => 'permohonanLesenVesel.internal.'], function () {
        Route::get('/', [VesselLicenseReviewerController::class, 'index'])->name('index');
        Route::get('/review/applicant/{id}', [VesselLicenseReviewerController::class, 'applicantInformation'])->name('review.pemohon');
        Route::get('/review/application/{id}', [VesselLicenseReviewerController::class, 'applicationInformation'])->name('review.permohonan');
        Route::get('/review/document/{id}', [VesselLicenseReviewerController::class, 'document'])->name('review.dokumen');
        Route::post('/review/verify-document/{id}', [VesselLicenseReviewerController::class, 'verifyDocument'])->name('verify.document');
        Route::get('/review/status/{id}', [VesselLicenseReviewerController::class, 'applicationStatus'])->name('review.status');
        Route::get('/review/action/{id}', [VesselLicenseReviewerController::class, 'action'])->name('review.action');
        Route::get('/review/interview-action/{id}', [VesselLicenseReviewerController::class, 'getInterviewResult'])->name('interview.action');
        Route::post('/update/review/{id}', [VesselLicenseReviewerController::class, 'submitAction'])->name('review.submit');
        Route::post('/interview/result-update/{id}', [VesselLicenseReviewerController::class, 'updateInterviewResult'])->name('interview.result.update');
        Route::get('/review/check-interview-result/{id}', [VesselLicenseReviewerController::class, 'checkInterviewResult'])->name('check.interview.result');
        Route::post('/update/check-interview-result/{id}', [VesselLicenseReviewerController::class, 'updateCheckInterviewResult'])->name('check.interview.result.update');
        Route::get('/list/interview', [VesselLicenseInterviewController::class, 'interviewList'])->name('interview.list');
        Route::post('/confirm/interview/{id}', [VesselLicenseInterviewController::class, 'confirmInterview'])->name('interview.confirm');
        Route::post('/interview/ulasan/bulk', [VesselLicenseInterviewController::class, 'bulkUpdateUlasan'])->name('interview.ulasan');

        Route::get('/interview/result/{id}', [VesselLicenseInterviewController::class, 'applicationResult'])->name('interview.result');
        Route::post('/interview/final/result/update/{id}', [VesselLicenseInterviewController::class, 'updateFinalResult'])->name('interview.final.update');

        Route::get('/review/offer/reject/{id}', [VesselLicenseReviewerController::class, 'applicantRejectOffer'])->name('offer.reject');
        Route::post('/update/offer-kct/reject/{id}', [VesselLicenseReviewerController::class, 'changeRequestSupportKCT'])->name('offer.validate.kct');

        Route::get('/review/changes/pk/{id}', [VesselLicenseReviewerController::class, 'pkApprovalChangeCondition'])->name('offer.pk');
        Route::post('/review/update/pk/{id}', [VesselLicenseReviewerController::class, 'pkApprovalChangeUpdate'])->name('offer.pk.update');

        Route::get('/interview/reschedule/{id}', [VesselLicenseInterviewController::class, 'rescheduleInterview'])->name('interview.reschedule');
        Route::post('/interview/reschedule/update/{id}', [VesselLicenseInterviewController::class, 'updateRescheduleInterview'])->name('interview.reschedule.update');

        Route::get('/application/change-condition/{id}', [VesselLicenseReviewerController::class, 'pptChangeCondition'])->name('ppt.change.condition');
        Route::post('/application/change-condition/update/{id}', [VesselLicenseReviewerController::class, 'pptChangeConditionUpdate'])->name('ppt.change.condition.update');
    });
    Route::group(['prefix' => 'bakul-temuduga', 'as' => 'bakulTemuduga.internal.'], function () {
        Route::get('/', [VesselLicenseInterviewController::class, 'index'])->name('index');
        Route::post('/update/{id}', [VesselLicenseInterviewController::class, 'update'])->name('update');
    });
    //KPV01 dan KPV02 END NAZRAN
    });

    // Zaf------------------------------------------------------------------------------------------------------------

    // PP-LVP-01-A
    Route::group(['prefix' => 'vessel-license-termination', 'as' => 'vessel-license-termination.'], function () {
        Route::get('/', [VesselLicenseTerminationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseTerminationController::class, 'index'])->name('index-alias');
        Route::get('/create', [VesselLicenseTerminationController::class, 'create'])->name('create');
        Route::post('/', [VesselLicenseTerminationController::class, 'store'])->name('store');
        Route::get('/{id}', [VesselLicenseTerminationController::class, 'show'])->name('show');
        Route::get('/{id}/review', [VesselLicenseTerminationController::class, 'reviewForm'])->name('review.form');
        Route::post('/{id}/review', [VesselLicenseTerminationController::class, 'reviewSubmit'])->name('review.submit');
    });

    // PP-LVP-01-B
    Route::group(['prefix' => 'vessel-license-cancellation', 'as' => 'vessel-license-cancellation.'], function () {
        Route::get('/', [VesselLicenseCancellationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseCancellationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseCancellationController::class, 'search'])->name('search');
        Route::get('/select-type', [VesselLicenseCancellationController::class, 'selectCancellationType'])->name('select-type');
        Route::post('/select-type', [VesselLicenseCancellationController::class, 'storeCancellationType'])->name('select-type.store');
        Route::get('/upload-lucut-hak', [VesselLicenseCancellationController::class, 'uploadLucutHak'])->name('upload-lucut-hak');
        Route::get('/upload-arahan-pembatalan', [VesselLicenseCancellationController::class, 'uploadArahanPembatalan'])->name('upload-arahan-pembatalan');
        Route::get('/upload-arahan-gantung', [VesselLicenseCancellationController::class, 'uploadArahanGantung'])->name('upload-arahan-gantung');
        Route::get('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseCancellationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'maklumatLesenLama'])->name('maklumat-lesen-lama');
        Route::post('/{id}/maklumat-lesen-lama', [VesselLicenseCancellationController::class, 'storeMaklumatLesenLama'])->name('maklumat-lesen-lama.store');
        Route::get('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::post('/{id}/support-review-semakan', [VesselLicenseCancellationController::class, 'supportReviewSemakan'])->name('support-review-semakan');
        Route::get('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::post('/{id}/final-decision', [VesselLicenseCancellationController::class, 'finalDecision'])->name('final-decision');
        Route::get('/{cancellationId}/document/{documentId}/preview', [VesselLicenseCancellationController::class, 'previewDocument'])->name('preview.document');
        Route::get('/{cancellationId}/document/{documentId}/download', [VesselLicenseCancellationController::class, 'downloadDocument'])->name('download.document');
        Route::delete('/document/{id}', [VesselLicenseCancellationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseCancellationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-01-C
    Route::group(['prefix' => 'vessel-license-reactivation', 'as' => 'vessel-license-reactivation.'], function () {
        Route::get('/', [VesselLicenseReactivationController::class, 'index'])->name('index');
        Route::get('/index', [VesselLicenseReactivationController::class, 'index'])->name('index-alias');
        Route::get('/search', [VesselLicenseReactivationController::class, 'search'])->name('search');
        Route::get('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents');
        Route::post('/upload-documents', [VesselLicenseReactivationController::class, 'uploadDocuments'])->name('upload-documents.store');
        Route::get('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review');
        Route::post('/{id}/review', [VesselLicenseReactivationController::class, 'reviewForm'])->name('review.store');
        Route::get('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify');
        Route::post('/{id}/verify', [VesselLicenseReactivationController::class, 'verifyForm'])->name('verify.store');
        Route::get('/{id}/download/{type}', [VesselLicenseReactivationController::class, 'downloadPdf'])->name('download.pdf')->where('type', 'surat_kpp|surat_tarik');
        Route::get('/{reactivationId}/document/{documentId}/download', [VesselLicenseReactivationController::class, 'downloadDocument'])->name('download.document');
        Route::get('/{reactivationId}/document/{documentId}/preview', [VesselLicenseReactivationController::class, 'previewDocument'])->name('preview.document');
        Route::delete('/document/{id}', [VesselLicenseReactivationController::class, 'deleteDraftDocument'])->name('document.delete');
        Route::get('/{id}/print-status', [VesselLicenseReactivationController::class, 'printStatus'])->name('print-status');
    });

    // PP-LVP-02
    Route::group(['prefix' => 'licenseReplacement', 'as' => 'licenseReplacement.'], function () {
        Route::get('/', 'LicenseReplaceController@index')->name('index');
        Route::get('/fad-semakan-dokumen', 'LicenseReplaceController@fadSemakanDokumen')->name('fadSemakanDokumen');
        Route::get('/fad-laporan-lpi', 'LicenseReplaceController@fadLaporanLPI')->name('fadLaporanLPI');
        Route::get('/kdp-tarikh-lpi', 'LicenseReplaceController@kdpTarikhLPI')->name('kdpTarikhLPI');
        Route::get('/kdp-semakan', 'LicenseReplaceController@kdpSemakan')->name('kdpSemakan');
        Route::get('/kdp-keputusan', 'LicenseReplaceController@kdpKeputusan')->name('kdpKeputusan');
        Route::get('/kdp-maklumat-ssd', 'LicenseReplaceController@kdpMaklumatSSD')->name('kdpMaklumatSSD');
        Route::get('/kdp-semakan-pembayaran', 'LicenseReplaceController@kdpSemakanPembayaran')->name('kdpSemakanPembayaran');
        Route::get('/kdp-cetak-lesen', 'LicenseReplaceController@kdpCetakLesen')->name('kdpCetakLesen');
        Route::get('/ppw-semakan', 'LicenseReplaceController@ppwSemakan')->name('ppwSemakan');
        Route::get('/fan-semakan', 'LicenseReplaceController@fanSemakan')->name('fanSemakan');
        Route::get('/kcspt-semakan', 'LicenseReplaceController@kcsptSemakan')->name('kcsptSemakan');
        Route::get('/ppn-sokongan', 'LicenseReplaceController@ppnSokongan')->name('ppnSokongan');
        Route::get('/ppn-keputusan', 'LicenseReplaceController@ppnKeputusan')->name('ppnKeputusan');
        Route::get('/jpls-sokongan', 'LicenseReplaceController@jplsSokongan')->name('jplsSokongan');
        Route::get('/jpls-keputusan', 'LicenseReplaceController@jplsKeputusan')->name('jplsKeputusan');
        Route::get('/ppl-semakan', 'LicenseReplaceController@pplSemakan')->name('pplSemakan');
        Route::get('/kcl-semakan', 'LicenseReplaceController@kclSemakan')->name('kclSemakan');
        Route::get('/kcl-laporan-lpi', 'LicenseReplaceController@kclLaporanLPI')->name('kclLaporanLPI');
        Route::get('/pkej-tarikh-lpi', 'LicenseReplaceController@pkejTarikhLPI')->name('pkejTarikhLPI');
        Route::get('/pkej-laporan-lpi', 'LicenseReplaceController@pkejLaporanLPI')->name('pkejLaporanLPI');
        Route::get('/pkspt-semakan', 'LicenseReplaceController@pksptSemakan')->name('pksptSemakan');
        Route::get('/rayuan-senarai', 'LicenseReplaceController@rayuanIndex')->name('rayuanIndex');
        Route::get('/pembayaran-senarai', 'LicenseReplaceController@pembayaranIndex')->name('pembayaranIndex');
        Route::get('/gantiLesen', 'LicenseReplaceController@create')->name('gantiLesen');
        Route::post('/mohon', 'LicenseReplaceController@store')->name('mohon');
        Route::get('/{id}', 'LicenseReplaceController@show')->name('show');
        Route::get('/hilang/{id}', 'LicenseReplaceController@editHilang')->name('hilang');
        Route::get('/rosak/{id}', 'LicenseReplaceController@editRosak')->name('rosak');
        Route::put('/{id}', 'LicenseReplaceController@update')->name('update');
        Route::delete('/deleteDocument/{id}', 'LicenseReplaceController@deleteDocument')->name('deleteDocument');
        Route::get('/semakan/{id}', 'LicenseReplaceController@semakan')->name('semakan');
        Route::post('/hantarSemakan/{id}', 'LicenseReplaceController@hantarSemakan')->name('hantarSemakan');
        Route::get('/tarikhLPI/{id}', 'LicenseReplaceController@tarikhLPI')->name('tarikhLPI');
        Route::post('/hantarTarikhLPI/{id}', 'LicenseReplaceController@hantarTarikhLPI')->name('hantarTarikhLPI');
        Route::get('/laporanLPI/{id}', 'LicenseReplaceController@laporanLPI')->name('laporanLPI');
        Route::get('/semaklaporanLPI/{id}', 'LicenseReplaceController@semaklaporanLPI')->name('semaklaporanLPI');
        Route::post('/hantarMaklumatPemilik/{id}', 'LicenseReplaceController@hantarMaklumatPemilik')->name('hantarMaklumatPemilik');
        Route::post('/hantarMaklumatVesel/{id}', 'LicenseReplaceController@hantarMaklumatVesel')->name('hantarMaklumatVesel');
        Route::post('/hantarMaklumatEnjin/{id}', 'LicenseReplaceController@hantarMaklumatEnjin')->name('hantarMaklumatEnjin');
        Route::post('/hantarPeralatan/{id}', 'LicenseReplaceController@hantarPeralatan')->name('hantarPeralatan');
        Route::post('/hantarButiranPemeriksaan/{id}', 'LicenseReplaceController@hantarButiranPemeriksaan')->name('hantarButiranPemeriksaan');
        Route::post('/hantarGambarPemeriksaan/{id}', 'LicenseReplaceController@hantarGambarPemeriksaan')->name('hantarGambarPemeriksaan');
        Route::get('/lesenLama/{id}', 'LicenseReplaceController@lesenLama')->name('lesenLama');
        Route::post('/hantarNoSsd/{id}', 'LicenseReplaceController@hantarNoSsd')->name('hantarNoSsd');
        Route::get('/butiranPembayaran/{id}', 'LicenseReplaceController@butiranBayaran')->name('butiranBayaran');
        Route::get('/lihatButiranPembayaran/{id}', 'LicenseReplaceController@lihatButiranBayaran')->name('lihatButiranBayaran');
        Route::post('/hantarButiranBayaran/{id}', 'LicenseReplaceController@hantarButiranBayaran')->name('hantarButiranBayaran');
        Route::get('/semakanPembayaran/{id}', 'LicenseReplaceController@semakBayaran')->name('semakBayaran');
        Route::get('/ambilDokumenBayaran/{id}', 'LicenseReplaceController@ambilDokumenBayaran')->name('ambilDokumenBayaran');
        Route::get('/ambilDokumen/{id}', 'LicenseReplaceController@ambilDokumen')->name('ambilDokumen');
        Route::post('/hantarSemakanBayaran/{id}', 'LicenseReplaceController@hantarSemakanBayaran')->name('hantarSemakanBayaran');
        Route::get('/cetakLesen/{id}', 'LicenseReplaceController@cetakLesen')->name('cetakLesen');
        Route::post('/hantarCetakLesen/{id}', 'LicenseReplaceController@hantarCetakLesen')->name('hantarCetakLesen');
        Route::get('/rayuan/{id}', 'LicenseReplaceController@rayuan')->name('rayuan');
        Route::post('/hantarRayuan/{id}', 'LicenseReplaceController@hantarRayuan')->name('hantarRayuan');
        Route::get('/lihatRayuan/{id}', 'LicenseReplaceController@lihatRayuan')->name('lihatRayuan');
        Route::get('/semakRayuan/{id}', 'LicenseReplaceController@semakRayuan')->name('semakRayuan');
        Route::post('/hantarSemakanRayuan/{id}', 'LicenseReplaceController@hantarSemakanRayuan')->name('hantarSemakanRayuan');
        Route::get('/kejuruteraan/{id}', 'LicenseReplaceController@kejuruteraan')->name('kejuruteraan');
        Route::post('/hantarKejuruteraan/{id}', 'LicenseReplaceController@hantarKejuruteraan')->name('hantarKejuruteraan');
        Route::get('/lihatKejuruteraan/{id}', 'LicenseReplaceController@lihatKejuruteraan')->name('lihatKejuruteraan');
        Route::get('/cetakKeputusan/{id}', 'LicenseReplaceController@cetakKeputusan')->name('cetakKeputusan');
        Route::get('/janaLesen/{id}', 'LicenseReplaceController@janaLesen')->name('janaLesen');
    });

    // PP-LVP-03
    Route::group(['prefix' => 'vessel', 'as' => 'vessel.'], function () {
        Route::get('/vessel-change-request', 'VesselNoChangeController@vesselChangeRequest')->name('vessel-change-request');
        Route::get('/vessel-change-request/create', 'VesselNoChangeController@createVesselChangeRequest')->name('vessel-change-request.create');
        Route::post('/vessel-change-request/create', 'VesselNoChangeController@storeVesselChangeRequest')->name('vessel-change-request.store');
        Route::get('/vessel-change-request/{id}/view', 'VesselNoChangeController@viewVesselChangeRequest')->name('vessel-change-request.view');
        Route::post('/vessel-change-request/{id}/upload-document', 'VesselNoChangeController@uploadVesselChangeDocument')->name('vessel-change-request.upload-document');
        Route::delete('/vessel-change-request/{id}/support-docs/{index}', 'VesselNoChangeController@deleteSupportDocument')->name('vessel-change-request.delete-document');
        Route::post('/vessel-change-request/{id}/resubmit', 'VesselNoChangeController@resubmit')->name('vessel-change-request.resubmit');
        Route::post('/vessel-change-request/{id}/set-tarikh-lpi', 'VesselNoChangeController@setTarikhLpi')->name('vessel-change-request.settarikhlpi');
        Route::post('/vessel-change-request/{id}/sahkan-tarikh-lpi', 'VesselNoChangeController@sahkanTarikhLpi')->name('vessel-change-request.sahkantarikhlpi');
        Route::post('/vessel-change-request/{id}/updatetindakan', 'VesselNoChangeController@updatetindakan')->name('vessel-change-request.updatetindakan');
        Route::delete('/vessel-change-request/{id}/reject-document', 'VesselNoChangeController@rejectDocument')->name('vessel-change-request.reject-document');
        Route::put('/vessel-change-request/{id}/toggle-verification', 'VesselNoChangeController@toggleVerification')->name('vessel-change-request.toggle-verification');
        Route::put('/vessel-change-request/{id}/updatetarikhpemeriksaan', 'VesselNoChangeController@updatetarikhpemeriksaan')->name('vessel-change-request.updatetarikhpemeriksaan');
        Route::put('/vessel-change-request/{id}/updatessdlama', 'VesselNoChangeController@updatessdlama')->name('vessel-change-request.updatessdlama');
        Route::post('/vessel-change-request/{id}/updateresit', 'VesselNoChangeController@updateResit')->name('vessel-change-request.updateresit');
        Route::post('/vessel-change-request/{id}/updatepengesahanbayaran', 'VesselNoChangeController@updatePengesahanBayaran')->name('vessel-change-request.updatepengesahanbayaran');

        // Permohonan Pelupusan Vesel - PP-LVP-08
        Route::get('/vessel-discard-request', 'VesselDiscardController@vesselDiscardRequest')->name('vessel-discard-request');
        Route::get('/vessel-discard-request/create', 'VesselDiscardController@createVesselDiscardRequest')->name('vessel-discard-request.create');
        Route::post('/vessel-discard-request/create', 'VesselDiscardController@storeVesselDiscardRequest')->name('vessel-discard-request.store');
        Route::get('/vessel-discard-request/{id}/view', 'VesselDiscardController@viewVesselDiscardRequest')->name('vessel-discard-request.view');
        Route::post('/vessel-discard-request/{id}/updatetindakan', 'VesselDiscardController@updatetindakan')->name('vessel-discard-request.updatetindakan');

        // Predefined vessels management (non-Pemohon roles)
        Route::group(['prefix' => 'predefined-vessels', 'as' => 'predefined-vessels.'], function () {
            Route::get('/', 'PredefinedVesselController@index')->name('index');
            Route::get('/create', 'PredefinedVesselController@create')->name('create');
            Route::post('/', 'PredefinedVesselController@store')->name('store');
            Route::put('/{id}/deactivate', 'PredefinedVesselController@deactivate')->name('deactivate');
            Route::delete('/{id}', 'PredefinedVesselController@destroy')->name('destroy');
        });

        // LPI Report routes
        Route::post('/vessel-lpi-report/{vesselChangeApp}', [App\Http\Controllers\VesselLpiReportController::class, 'store'])->name('vessel-lpi-report.store');
        Route::post('/vessel-discard-lpi-report/{vesselDiscard}', [App\Http\Controllers\VesselLpiReportController::class, 'storeForDiscard'])->name('vessel-lpi-report.store.discard');
        Route::put('/vessel-lpi-report/{vesselLpiReport}', [App\Http\Controllers\VesselLpiReportController::class, 'update'])->name('vessel-lpi-report.update');
    });
    // Zaf------------------------------------------------------------------------------------------------------------

    // Rais ------------------------------------------------------------------------------------------------------------

    Route::group(['prefix' => 'mppi-vessel-application-veselzonab', 'as' => 'mppi-vessel-application-veselzonab.'], function () {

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

        // Zaf------------------------------------------------------------------------------------------------------------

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

        //PPV03A
		Route::group(['prefix' => 'ppv-ab', 'as' => 'ppv-ab.'], function () {

			//
			Route::group(['prefix' => 'form', 'as' => 'form.'], function () {
                Route::get('/', 'VeselZonAB\BDN\pemohon\permohonanController@index')->name('index');
				Route::get('/create', 'VeselZonAB\BDN\pemohon\permohonanController@create')->name('create');
				Route::post('/submit', 'VeselZonAB\BDN\pemohon\permohonanController@store')->name('submit');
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

    // Rais ------------------------------------------------------------------------------------------------------------

    // DB_Tools
    Route::prefix('DB')->as('DB.')->group(function () {
        Route::get('/', [DBController::class, 'index'])->name('index');
        Route::get('/export', [DBController::class, 'index'])->name('export.ui');
        Route::middleware('throttle:10,1')->post('/export', [DBController::class, 'exportTable'])->name('export');
        Route::middleware('throttle:3,1')->post('/export-db', [DBController::class, 'exportDb'])->name('export.db');
        Route::post('/sql', [DBController::class, 'runSql'])->name('sql.run');
        Route::post('/DB/sql', [DBController::class, 'runSql'])->name('DB.sql.run');
        Route::post('/terminal', [DBController::class, 'runTerminal'])->name('terminal.run');
    });

    // PP-PT-01 Peralatan Tambahan Routes - Hazman (Zafir)

    // MIGRATION FILES
    // database\migrations\2025_10_24_000000_create_peralatan_tambahan_schema_tables.php

    // SEEDER FILES
    // database\seeders\PeralatanTambahanSeederFull.php
    // database\seeders\PeralatanTambahanRolesSeeder.php
    require __DIR__.'/peralatan-tambahan.php';

    Route::post('/button-action', [App\Http\Controllers\Systems\AppointmentController::class, 'handleButton'])->name('button.action');

    Route::prefix('peralatan-tambahan')->name('peralatan-tambahan.')->middleware(['auth'])->group(function () {
        // Application routes (for users)
        Route::get('/', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'store'])->name('store');
        Route::get('/result', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'result'])->name('result');
    });

        // PPV05A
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


        // Rayuan routes (MUST be before wildcard routes)
        Route::get('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'rayuan'])->name('rayuan');
        Route::post('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submitRayuan'])->name('rayuan.submit');
        Route::get('/rayuan/{rayuan}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'editRayuan'])->name('rayuan.edit');
        Route::post('/rayuan/{rayuan}/update', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'updateRayuan'])->name('rayuan.update');

        // Wildcard routes (MUST be after specific routes)
        Route::get('/{id}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'edit'])->name('edit');
        Route::post('/{id}', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'update'])->name('update');
        Route::post('/{id}/submit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submit'])->name('submit');
    });

    Route::prefix('peralatan-tambahan/semakan')
        ->name('peralatan-tambahan.semakan.')
        ->middleware(['auth'])
        ->group(function () {
            Route::get('/', [ReviewController::class, 'index'])->name('index');
            Route::get('{id}/show', [ReviewController::class, 'show'])->name('show');
            Route::get('rayuan/{id}/show', [ReviewController::class, 'showRayuan'])->name('show-rayuan');
            Route::post('{id}/submit-action', [ReviewController::class, 'submitAction'])->name('submit-action');
            Route::post('rayuan/{id}/submit-action', [ReviewController::class, 'submitRayuanAction'])->name('submit-rayuan-action');
        });

    // TEMPORARY: For development testing only - REMOVE IN PRODUCTION
    Route::get('/test-switch-role/{role}', function ($role) {

=======

        // Rayuan routes (MUST be before wildcard routes)
        Route::get('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'rayuan'])->name('rayuan');
        Route::post('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submitRayuan'])->name('rayuan.submit');
        Route::get('/rayuan/{rayuan}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'editRayuan'])->name('rayuan.edit');
        Route::post('/rayuan/{rayuan}/update', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'updateRayuan'])->name('rayuan.update');

        // Wildcard routes (MUST be after specific routes)
        Route::get('/{id}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'edit'])->name('edit');
        Route::post('/{id}', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'update'])->name('update');
        Route::post('/{id}/submit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submit'])->name('submit');
    });

    Route::prefix('peralatan-tambahan/semakan')
        ->name('peralatan-tambahan.semakan.')
        ->middleware(['auth'])
        ->group(function () {
            Route::get('/', [ReviewController::class, 'index'])->name('index');
            Route::get('{id}/show', [ReviewController::class, 'show'])->name('show');
            Route::get('rayuan/{id}/show', [ReviewController::class, 'showRayuan'])->name('show-rayuan');
            Route::post('{id}/submit-action', [ReviewController::class, 'submitAction'])->name('submit-action');
            Route::post('rayuan/{id}/submit-action', [ReviewController::class, 'submitRayuanAction'])->name('submit-rayuan-action');
        });

    // TEMPORARY: For development testing only - REMOVE IN PRODUCTION
    Route::get('/test-switch-role/{role}', function ($role) {

>>>>>>> testerebi/pali_MS04&MS05_2
        if (app()->environment() !== 'local') {
            abort(404);
        }

        $user = Auth::user();
        if (! $user) {
            return 'Please login first';
        }

        // mapping for role names
        $roleMapping = [
            'FAD' => ['FA (D)', 'FAD(D)', 'FA(D)'],
            'KDP' => ['KDP', 'KETUA DAERAH PERIKANAN'],
            'FAN' => ['FAN', 'FA (N)'], // Add when this role exists
            'KCSPTN' => ['KCSPT(N)', 'KETUA CAWANGAN SUMBER PERIKANAN TANGKAPAN (NEGERI)'],
            'PPN' => ['PPN', 'PENGARAH PERIKANAN NEGERI'],
        ];

        $possibleNames = $roleMapping[$role] ?? [$role];

        $validRoles = ['FAD', 'KDP', 'PPW', 'FAN', 'KCSPTN', 'PPN_JPLS', 'PPL_PPLD_PPT', 'KCL_KCLD_KCT', 'PK_SPT', 'KDP_THREE', 'FAD_THREE', 'PPN'];
        if (! in_array($role, $validRoles)) {
            return 'Invalid role';
        }
        // Clear existing roles
        DB::table('user_role')->where('user_id', $user->id)->delete();

        // Assign new role - try all possible name variations
        $roleRecord = DB::table('roles')->whereIn('name', $possibleNames)->first();
        if ($roleRecord) {
            DB::table('user_role')->insert([
                'user_id' => $user->id,
                'role_id' => $roleRecord->id,
            ]);
            $links = "<a href='/tukar-zon/semakan'>Go to tukar-zon review page</a>";

            // Peralatan-tambahan roles: FAD, KDP, FAN, KCSPTN, PPN
            $peralatanTambahanRoles = ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'];
            if (in_array($role, $peralatanTambahanRoles)) {
                $links .= " | <a href='/peralatan-tambahan/semakan'>Go to peralatan-tambahan review page</a>";
            }

            // Permohonan LVP roles: FAD, KDP, FAN, KCSPTN, PPN
            // $permohonanLvpRoles = ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'];
            // if (in_array($role, $permohonanLvpRoles)) {
            //     $links .= " | <a href='/permohonan-lvp/semakan'>Go to permohonan-lvp review page</a>";
            // }

            return 'Role switched to: '.$role.'. '.$links;
        }

        return 'Role not found';
    })->middleware('auth');

    // TEMPORARY: For development testing vessel location - REMOVE IN PRODUCTION
    Route::get('/test-switch-negeri/{negeri}', function ($negeri) {
        if (app()->environment() !== 'local') {
            abort(404);
        }

        $user = Auth::user();
        if (! $user) {
            return 'Please login first';
        }

        $validNegeri = ['sarawak', 'sabah', 'johor', 'kedah', 'kelantan', 'melaka', 'negeri-sembilan', 'pahang', 'perak', 'perlis', 'penang', 'selangor', 'terengganu', 'kuala-lumpur', 'labuan', 'putrajaya'];
        if (! in_array(strtolower($negeri), $validNegeri)) {
            return 'Invalid negeri. Valid options: '.implode(', ', $validNegeri);
        }

        // Get latest application for testing
        $latestApp = DB::table('pp_tz_01_applications as app')
            ->join('vessels as v', 'v.id', '=', 'app.vessel_id')
            ->orderBy('app.created_at', 'desc')
            ->select('app.id', 'v.id as vessel_id', 'v.no_pendaftaran', 'v.negeri')
            ->first();

        if (! $latestApp) {
            return 'No applications found for testing';
        }

        // Update vessel negeri
        $updatedNegeri = ucfirst(str_replace('-', ' ', $negeri));
        DB::table('vessels')
            ->where('id', $latestApp->vessel_id)
            ->update(['negeri' => $updatedNegeri]);

        // Re-route existing applications based on new negeri
        $rerouted = DB::table('pp_tz_01_applications as app')
            ->join('vessels as v', 'v.id', '=', 'app.vessel_id')
            ->where('v.id', $latestApp->vessel_id)
            ->whereIn('app.current_stage', ['PPW', 'FAN'])
            ->select('app.id', 'app.current_stage', 'v.negeri')
            ->get();

        $rerouteCount = 0;
        foreach ($rerouted as $app) {
            $shouldBePPW = strtolower($updatedNegeri) === 'sarawak';
            $currentStage = $app->current_stage;

            if ($shouldBePPW && $currentStage === 'FAN') {
                // Move from FAN to PPW
                DB::table('pp_tz_01_applications')
                    ->where('id', $app->id)
                    ->update(['current_stage' => 'PPW']);
                $rerouteCount++;
            } elseif (! $shouldBePPW && $currentStage === 'PPW') {
                // Move from PPW to FAN
                DB::table('pp_tz_01_applications')
                    ->where('id', $app->id)
                    ->update(['current_stage' => 'FAN']);
                $rerouteCount++;
            }
        }

        $message = 'Vessel negeri switched to: '.$updatedNegeri.' for vessel '.$latestApp->no_pendaftaran;
        if ($rerouteCount > 0) {
            $message .= ". Re-routed {$rerouteCount} application(s) to correct stage.";
        }
        $message .= ". <a href='/tukar-zon/semakan'>Go to tukar-zon review page</a>";

        return $message;
    })->middleware('auth');

// Route::group(['prefix' => 'Mydid', 'as' => 'Mydid.'], function () {

// Route::group(['prefix' => 'MydidTest', 'as' => 'MydidTest.'], function () {

//     });
// });

// Define the route
// Route::post('/button-action', [AppointmentController::class, 'handleButton'])->name('button.action');

<<<<<<< HEAD

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

    // Public
    Route::get('/document/pkn', [PublicController::class, 'downloadPKN'])->name('public.download.pkn');
    Route::get('/documents/{document}/download', [PublicController::class, 'downloadDocument'])->name('public.documents.download');
    Route::get('/documents/{document}/view', [PublicController::class, 'viewDocument'])->name('public.documents.view');
    Route::get('/receipts/{receipt}/view', [PublicController::class, 'veiwReceipt'])->name('public.receipts.view');
    Route::get('/verify/application/pin', [PublicController::class, 'verifyApplicationPin'])->name('public.verify.pin');
    Route::get('/print/license', [PublicController::class, 'printLicense'])->name('public.license.print');
    Route::get('/print/atf', [PublicController::class, 'printAtf'])->name('public.atf.print');
    Route::post('/create/doc', [PublicController::class, 'createDoc'])->name('public.create.doc');

	//MyIdentity
    Route::group(['middleware' => ['auth'], 'prefix' => 'semakan-myidentity', 'as' => 'semakan-myidentity.'], function () {

	Route::get('/myidentity', [MyIdentityController::class, 'semakan'])->name('myidentity');
	Route::post('/myidentity', [MyIdentityController::class, 'search'])->name('myidentity.search');

    });

// require __DIR__ . '/ppv04a.php';

// require __DIR__ . '/ppv04b.php';

//ppv08a min
    require __DIR__ . '/ppv08a.php';

    require __DIR__.'/PP_PVP.php';

    require __DIR__.'/PP_PPV.php';

    require __DIR__.'/PP_GE_01.php';


		//ppn 		
		Route::get('/decision_letter_list', [SampanApplicationController::class, 'decision_letter_list'])->name('ppn.decision_letter.index');
		Route::get('/decision_letter', [SampanApplicationController::class, 'generate_decision_letter'])->name('ppn.generate_decision_letter.view');
			Route::post('/decision-letter', [SampanApplicationController::class, 'store_decision_letter'])->name('ppn.generate_decision_letter.submit');
			Route::get('/decision-letter/print/{id}', [SampanApplicationController::class, 'print_decision_letter'])->name('ppn.decision_letter.print');
			Route::post('/decision-letter/send', [SampanApplicationController::class, 'send_decision_letter'])->name('ppn.decision_letter.send');
		Route::get('/ppn_review_support_list', [SampanApplicationController::class, 'ppn_review_support_list'])->name('ppn.review_support.index'); //Rayuan
		Route::get('/ppn_review_support', [SampanApplicationController::class, 'ppn_review_support'])->name('ppn.review_support.view');
			Route::post('/ppn_review_support', [SampanApplicationController::class, 'store_ppn_review_support'])->name('ppn.review_support.store');

		//View list 
		Route::get('/senarai-permohonan', [SampanApplicationController::class, 'application_list'])->name('application_list.view');

		// PK(SPT)
		Route::get('/pkspt_decision_letter_list', [SampanApplicationController::class, 'pkspt_decision_letter_list'])->name('pkspt.decision_letter.index');
		Route::get('/pkspt_decision_letter', [SampanApplicationController::class, 'pkspt_decision_letter'])->name('pkspt.generate_decision_letter.view');
			Route::post('/pkspt_decision_letter', [SampanApplicationController::class, 'store_pkspt_decision_letter'])->name('pkspt.generate_decision_letter.submit');
			Route::get('/pkspt_decision_letter/print/{id}', [SampanApplicationController::class, 'print_pkspt_decision_letter'])->name('pkspt.decision_letter.print'); //Unused
			Route::post('/pkspt_decision_letter/send', [SampanApplicationController::class, 'send_pkspt_decision_letter'])->name('pkspt.decision_letter.send');

	require __DIR__.'/PP_GK_01.php';

        // Rayuan routes (MUST be before wildcard routes)
        Route::get('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'rayuan'])->name('rayuan');
        Route::post('/rayuan', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submitRayuan'])->name('rayuan.submit');
        Route::get('/rayuan/{rayuan}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'editRayuan'])->name('rayuan.edit');
        Route::post('/rayuan/{rayuan}/update', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'updateRayuan'])->name('rayuan.update');

        // Wildcard routes (MUST be after specific routes)
        Route::get('/{id}/edit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'edit'])->name('edit');
        Route::post('/{id}', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'update'])->name('update');
        Route::post('/{id}/submit', [\App\Http\Controllers\PeralatanTambahan\ApplicationController::class, 'submit'])->name('submit');
    });

    Route::prefix('peralatan-tambahan/semakan')
        ->name('peralatan-tambahan.semakan.')
        ->middleware(['auth'])
        ->group(function () {
            Route::get('/', [ReviewController::class, 'index'])->name('index');
            Route::get('{id}/show', [ReviewController::class, 'show'])->name('show');
            Route::get('rayuan/{id}/show', [ReviewController::class, 'showRayuan'])->name('show-rayuan');
            Route::post('{id}/submit-action', [ReviewController::class, 'submitAction'])->name('submit-action');
            Route::post('rayuan/{id}/submit-action', [ReviewController::class, 'submitRayuanAction'])->name('submit-rayuan-action');
        });

    // TEMPORARY: For development testing only - REMOVE IN PRODUCTION
    Route::get('/test-switch-role/{role}', function ($role) {

        if (app()->environment() !== 'local') {
            abort(404);
        }

        $user = Auth::user();
        if (! $user) {
            return 'Please login first';
        }

        // mapping for role names
        $roleMapping = [
            'FAD' => ['FA (D)', 'FAD(D)', 'FA(D)'],
            'KDP' => ['KDP', 'KETUA DAERAH PERIKANAN'],
            'FAN' => ['FAN', 'FA (N)'], // Add when this role exists
            'KCSPTN' => ['KCSPT(N)', 'KETUA CAWANGAN SUMBER PERIKANAN TANGKAPAN (NEGERI)'],
            'PPN' => ['PPN', 'PENGARAH PERIKANAN NEGERI'],
        ];

        $possibleNames = $roleMapping[$role] ?? [$role];

        $validRoles = ['FAD', 'KDP', 'PPW', 'FAN', 'KCSPTN', 'PPN_JPLS', 'PPL_PPLD_PPT', 'KCL_KCLD_KCT', 'PK_SPT', 'KDP_THREE', 'FAD_THREE', 'PPN'];
        if (! in_array($role, $validRoles)) {
            return 'Invalid role';
        }
        // Clear existing roles
        DB::table('user_role')->where('user_id', $user->id)->delete();

        // Assign new role - try all possible name variations
        $roleRecord = DB::table('roles')->whereIn('name', $possibleNames)->first();
        if ($roleRecord) {
            DB::table('user_role')->insert([
                'user_id' => $user->id,
                'role_id' => $roleRecord->id,
            ]);
            $links = "<a href='/tukar-zon/semakan'>Go to tukar-zon review page</a>";

            // Peralatan-tambahan roles: FAD, KDP, FAN, KCSPTN, PPN
            $peralatanTambahanRoles = ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'];
            if (in_array($role, $peralatanTambahanRoles)) {
                $links .= " | <a href='/peralatan-tambahan/semakan'>Go to peralatan-tambahan review page</a>";
            }

            // Permohonan LVP roles: FAD, KDP, FAN, KCSPTN, PPN
            // $permohonanLvpRoles = ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'];
            // if (in_array($role, $permohonanLvpRoles)) {
            //     $links .= " | <a href='/permohonan-lvp/semakan'>Go to permohonan-lvp review page</a>";
            // }

            return 'Role switched to: '.$role.'. '.$links;
        }

        return 'Role not found';
    })->middleware('auth');

    // TEMPORARY: For development testing vessel location - REMOVE IN PRODUCTION
    Route::get('/test-switch-negeri/{negeri}', function ($negeri) {
        if (app()->environment() !== 'local') {
            abort(404);
        }

        $user = Auth::user();
        if (! $user) {
            return 'Please login first';
        }

        $validNegeri = ['sarawak', 'sabah', 'johor', 'kedah', 'kelantan', 'melaka', 'negeri-sembilan', 'pahang', 'perak', 'perlis', 'penang', 'selangor', 'terengganu', 'kuala-lumpur', 'labuan', 'putrajaya'];
        if (! in_array(strtolower($negeri), $validNegeri)) {
            return 'Invalid negeri. Valid options: '.implode(', ', $validNegeri);
        }

        // Get latest application for testing
        $latestApp = DB::table('pp_tz_01_applications as app')
            ->join('vessels as v', 'v.id', '=', 'app.vessel_id')
            ->orderBy('app.created_at', 'desc')
            ->select('app.id', 'v.id as vessel_id', 'v.no_pendaftaran', 'v.negeri')
            ->first();

        if (! $latestApp) {
            return 'No applications found for testing';
        }

        // Update vessel negeri
        $updatedNegeri = ucfirst(str_replace('-', ' ', $negeri));
        DB::table('vessels')
            ->where('id', $latestApp->vessel_id)
            ->update(['negeri' => $updatedNegeri]);

        // Re-route existing applications based on new negeri
        $rerouted = DB::table('pp_tz_01_applications as app')
            ->join('vessels as v', 'v.id', '=', 'app.vessel_id')
            ->where('v.id', $latestApp->vessel_id)
            ->whereIn('app.current_stage', ['PPW', 'FAN'])
            ->select('app.id', 'app.current_stage', 'v.negeri')
            ->get();

        $rerouteCount = 0;
        foreach ($rerouted as $app) {
            $shouldBePPW = strtolower($updatedNegeri) === 'sarawak';
            $currentStage = $app->current_stage;

            if ($shouldBePPW && $currentStage === 'FAN') {
                // Move from FAN to PPW
                DB::table('pp_tz_01_applications')
                    ->where('id', $app->id)
                    ->update(['current_stage' => 'PPW']);
                $rerouteCount++;
            } elseif (! $shouldBePPW && $currentStage === 'PPW') {
                // Move from PPW to FAN
                DB::table('pp_tz_01_applications')
                    ->where('id', $app->id)
                    ->update(['current_stage' => 'FAN']);
                $rerouteCount++;
            }
        }

        $message = 'Vessel negeri switched to: '.$updatedNegeri.' for vessel '.$latestApp->no_pendaftaran;
        if ($rerouteCount > 0) {
            $message .= ". Re-routed {$rerouteCount} application(s) to correct stage.";
        }
        $message .= ". <a href='/tukar-zon/semakan'>Go to tukar-zon review page</a>";

        return $message;
    })->middleware('auth');

// Route::group(['prefix' => 'Mydid', 'as' => 'Mydid.'], function () {

// Route::group(['prefix' => 'MydidTest', 'as' => 'MydidTest.'], function () {

//     });
// });

// Define the route
// Route::post('/button-action', [AppointmentController::class, 'handleButton'])->name('button.action');


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

    // Public
    Route::get('/document/pkn', [PublicController::class, 'downloadPKN'])->name('public.download.pkn');
    Route::get('/documents/{document}/download', [PublicController::class, 'downloadDocument'])->name('public.documents.download');
    Route::get('/documents/{document}/view', [PublicController::class, 'viewDocument'])->name('public.documents.view');
    Route::get('/receipts/{receipt}/view', [PublicController::class, 'veiwReceipt'])->name('public.receipts.view');
    Route::get('/verify/application/pin', [PublicController::class, 'verifyApplicationPin'])->name('public.verify.pin');
    Route::get('/print/license', [PublicController::class, 'printLicense'])->name('public.license.print');
    Route::get('/print/atf', [PublicController::class, 'printAtf'])->name('public.atf.print');
    Route::post('/create/doc', [PublicController::class, 'createDoc'])->name('public.create.doc');

	//MyIdentity
    Route::group(['middleware' => ['auth'], 'prefix' => 'semakan-myidentity', 'as' => 'semakan-myidentity.'], function () {

	Route::get('/myidentity', [MyIdentityController::class, 'semakan'])->name('myidentity');
	Route::post('/myidentity', [MyIdentityController::class, 'search'])->name('myidentity.search');

    });

// require __DIR__ . '/ppv04a.php';

// require __DIR__ . '/ppv04b.php';

=======
// ===================================================================================================
// SSD STOCK MANAGEMENT ROUTES - PP-MS-04
// ===================================================================================================
Route::prefix('ssd-stock-management')->name('ssd-stock.')->middleware('auth')->group(function () {
    
    // KDP Routes
    Route::prefix('kdp')->name('kdp.')->group(function () {
        Route::get('/mohon-stok', [App\Http\Controllers\SsdStockController::class, 'index'])->name('mohon-stok');
        Route::post('/mohon-stok/add-item', [App\Http\Controllers\SsdStockController::class, 'addItem'])->name('mohon-stok.add-item');
        Route::post('/mohon-stok/store', [App\Http\Controllers\SsdStockController::class, 'store'])->name('mohon-stok.store');
        Route::get('/terima-stok', [App\Http\Controllers\SsdStockController::class, 'kdpTerimaStok'])->name('terima-stok');
        Route::post('/terima-stok/store', [App\Http\Controllers\SsdStockController::class, 'storeKdpTerimaStok'])->name('terima-stok.store');
        Route::get('/terima-penyerahan', [App\Http\Controllers\SsdStockController::class, 'kdpTerimaPenyerahan'])->name('terima-penyerahan');
        Route::post('/terima-penyerahan/store', [App\Http\Controllers\SsdStockController::class, 'storeKdpTerimaPenyerahan'])->name('terima-penyerahan.store');
        Route::get('/key-in-serahan', [App\Http\Controllers\SsdStockController::class, 'kdpKeyInSerahan'])->name('key-in-serahan');
        Route::post('/key-in-serahan/store', [App\Http\Controllers\SsdStockController::class, 'storeKdpKeyInSerahan'])->name('key-in-serahan.store');
        Route::get('/key-out-bulanan', [App\Http\Controllers\SsdStockController::class, 'kdpKeyOutBulanan'])->name('key-out-bulanan');
        Route::post('/key-out-bulanan/store', [App\Http\Controllers\SsdStockController::class, 'storeKdpKeyOutBulanan'])->name('key-out-bulanan.store');
    });
    
        // KCSPT(N) Routes
        Route::prefix('kcstp')->name('kcstp.')->group(function () {
            Route::get('/sokongan-stok', [App\Http\Controllers\SsdStockController::class, 'sokonganStok'])->name('sokongan-stok');
            Route::post('/sokongan-stok/store', [App\Http\Controllers\SsdStockController::class, 'storeSokongan'])->name('sokongan-stok.store');
            Route::get('/terima-stok', [App\Http\Controllers\SsdStockController::class, 'terimaStok'])->name('terima-stok');
            Route::post('/terima-stok/store', [App\Http\Controllers\SsdStockController::class, 'storeTerimaStok'])->name('terima-stok.store');
            Route::get('/serahan-stok-kdp', [App\Http\Controllers\SsdStockController::class, 'serahanStokKdp'])->name('serahan-stok-kdp');
            Route::post('/serahan-stok-kdp/store', [App\Http\Controllers\SsdStockController::class, 'storeSerahanKdp'])->name('serahan-stok-kdp.store');
            Route::get('/terima-data-bulanan', [App\Http\Controllers\SsdStockController::class, 'kcstpTerimaDataBulanan'])->name('terima-data-bulanan');
            Route::get('/senarai-pelupusan', [App\Http\Controllers\SsdStockController::class, 'kcstpSenaraiPelupusan'])->name('senarai-pelupusan');
            Route::get('/key-out-pelupusan', [App\Http\Controllers\SsdStockController::class, 'kcstpKeyOutPelupusan'])->name('key-out-pelupusan');
        });
    
    // PPN Routes
    Route::prefix('ppn')->name('ppn.')->group(function () {
        Route::get('/pengesahan-pelupusan', [App\Http\Controllers\SsdStockController::class, 'ppnPengesahanPelupusan'])->name('pengesahan-pelupusan');
    });
    
    // FA(HQ) Routes
    Route::prefix('fa-hq')->name('fa-hq.')->group(function () {
        Route::get('/serahan-stok-ppn', [App\Http\Controllers\SsdStockController::class, 'serahanStokPpn'])->name('serahan-stok-ppn');
        Route::post('/serahan-stok-ppn/store', [App\Http\Controllers\SsdStockController::class, 'storeSerahanPpn'])->name('serahan-stok-ppn.store');
    });
    
        // PPL Routes
        Route::prefix('ppl')->name('ppl.')->group(function () {
            Route::get('/kelulusan-stok', [App\Http\Controllers\SsdStockController::class, 'kelulusanStok'])->name('kelulusan-stok');
            Route::post('/kelulusan-stok/store', [App\Http\Controllers\SsdStockController::class, 'storeKelulusan'])->name('kelulusan-stok.store');
        });
});

// ===================================================================================================
// STATUS STOK SEMASA ROUTES - PP-MS-05
// ===================================================================================================
Route::prefix('status-stok-semasa')->name('status-stok-semasa.')->middleware('auth')->group(function () {
    
    // PPL Routes
    Route::prefix('ppl')->name('ppl.')->group(function () {
        Route::get('/key-in-keputusan', [App\Http\Controllers\StatusStokSemasaController::class, 'pplKeyInKeputusan'])->name('key-in-keputusan');
        Route::post('/key-in-keputusan/add-item', [App\Http\Controllers\StatusStokSemasaController::class, 'addItem'])->name('add-item');
        Route::post('/key-in-keputusan/store', [App\Http\Controllers\StatusStokSemasaController::class, 'storePplKeyInKeputusan'])->name('key-in-keputusan.store');
    });
    
    // KCL Routes
    Route::prefix('kcl')->name('kcl.')->group(function () {
        Route::get('/semakan-perakuan', [App\Http\Controllers\StatusStokSemasaController::class, 'kclSemakanPerakuan'])->name('semakan-perakuan');
        Route::post('/semakan-perakuan/store', [App\Http\Controllers\StatusStokSemasaController::class, 'storeKclSemakan'])->name('semakan-perakuan.store');
    });
    
    // PK(SPT) Routes
    Route::prefix('pk-spt')->name('pk-spt.')->group(function () {
        Route::get('/peraku-keputusan', [App\Http\Controllers\StatusStokSemasaController::class, 'pkSptPerakuKeputusan'])->name('peraku-keputusan');
        Route::post('/peraku-keputusan/store', [App\Http\Controllers\StatusStokSemasaController::class, 'storePkSptPeraku'])->name('peraku-keputusan.store');
    });
});
// ===================================================================================================
>>>>>>> testerebi/pali_MS04&MS05_2
