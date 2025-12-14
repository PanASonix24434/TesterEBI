<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Auth;
use Helper;

use App\Models\Complaint;
use App\Models\ComplaintLog;
<<<<<<< HEAD
use App\Models\Entity;
use App\Models\Kru\KruApplication;
use App\Models\ProfileUsers;
use App\Models\User;
=======
use App\Models\User;
use App\Models\ProfileUsers; 
>>>>>>> testerebi/pali_MS04&MS05_2

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
<<<<<<< HEAD
        $user = Auth::user();
        $user->loadMissing('roles');
        $isPemohon = $this->isPemohonUser($user);

        if ($isPemohon) {
            return redirect()->route('pelesenan2.index');
        }
        if ($user->hasAccess('dashboard')) {
=======
        if (Auth::user()->hasAccess('dashboard')) {
>>>>>>> testerebi/pali_MS04&MS05_2
            $this->checkVerificationModal(); // Only flashes 'show_success_modal' if eligible

            if (session()->has('success')) {
                return redirect()->route('dashboard')->with('success', session()->get('success'));
            }
<<<<<<< HEAD

            return redirect()->route('dashboard2');
        }
        elseif(
            $user->hasRole('PEMOHON LESEN VESEL (NELAYAN LAUT)') ||
            $user->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)')
        ){
            $auth_user = $user;

            if ($auth_user->username == '111111111111') {
                session(['user_roles_admin' => true]);
            } else {
                session(['user_roles_admin' => false]);
            }

            return redirect()->route('pelesenan2.index');
        }

=======
            return redirect()->route('dashboard');
        }
>>>>>>> testerebi/pali_MS04&MS05_2
        return view('home', ['page_title' => __('module.home')]);
    }

    protected function isPemohonUser(User $user): bool
    {
        return $user->roles->contains(function ($role) {
            return Str::contains(strtoupper($role->name), 'PEMOHON');
        });
    }

    public function checkVerificationModal()
    {
        $user = auth()->user()->load('roles', 'profile');
        $profile = $user->profile;

        if ($profile) {
            if ($profile->verify_status == 1 && ! $profile->verification_modal_shown) {
                session()->flash('show_success_modal', true);
                ProfileUsers::where('id', $profile->id)->update(['verification_modal_shown' => true]);
            } elseif ($profile->verify_status == 0 && ! $profile->verification_modal_shown) {
                session()->flash('show_failed_modal', true);
                ProfileUsers::where('id', $profile->id)->update(['verification_modal_shown' => true]);
            }
        }
    }

    public function markModalSeen(Request $request)
    {
        $user = auth()->user();

        if ($user && $user->profile) {
            ProfileUsers::where('id', $user->profile->id)->update(['verification_modal_shown' => true]);
        }

        return response()->json(['status' => 'ok']);
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        //Get user roles
        $user_roles_aduan = Auth::user()->hasRole('PEGAWAI ADUAN');

        $auth_user = User::find(Auth::id());

        //Admin
        if($auth_user->username == '111111111111'){
            $user_roles_admin = true;
        }else{
            $user_roles_admin = false;
        }

        //Modul Aduan - Dihantar & Ditugaskan
        /*$complaintAssigns = Complaint::whereNull('deleted_by')
        ->where('assign_to', Auth::id())
        ->orWhere('assign_to', null)
        ->whereIn('complaint_status', [1,2])
        ->get();*/

        $complaintAssigns = Complaint::whereNull('deleted_by')
        ->leftjoin('user_role','complaints.assign_to','=','user_role.role_id')
        ->where('user_role.user_id', Auth::id())
        ->orwhere('assign_to', null)
        ->whereIn('complaint_status', [1,2])
        ->get();

        //Modul Aduan - Selesai
        $complaintCompleted = Complaint::whereNull('deleted_by')
        ->where('assign_to', null)
        ->where('complaint_status', '3')
        ->get();

        $complaintTotals = Complaint::whereNull('deleted_by')
        ->get();

        return view('dashboard', [		
			'user_roles_admin' => $user_roles_admin,
            'user_roles_aduan' => $user_roles_aduan,
            'apps' => 0,
            'complaintAssigns' => count($complaintAssigns),
            'complaintCompleted' => count($complaintCompleted),
            'complaintTotals' => count($complaintTotals)
		]);

    }
<<<<<<< HEAD
	public function dashboard2()
    {
        $user = User::find(Auth::id());
        $user_entity = null;
        if($user->entity_id != null){
            $user_entity = Entity::find($user->entity_id);
        }
        ///////////////Laut - Start//////////////

        //---------Laut - Semakan - Start----------
        $kruSemakanStatusId = Helper::getCodeMasterIdByTypeName('kru_application_status','DIHANTAR');
        $kruSemakan = KruApplication::where('kru_application_status_id',$kruSemakanStatusId);
        if($user->username != '111111111111'){
            $kruSemakan->where('entity_id',$user->entity_id);
        }
        $kruSemakan = $kruSemakan->count();

        //TODO: next module in semakan

        $laut_tot_semakan = $kruSemakan ; //+ $aSemakan + $bSemakan
        //---------Laut - Semakan - End------------


        //--------Laut - Kemasukan tarikh temuduga - Start-----------
        //--------Laut - Kemasukan tarikh temuduga - End-----------

        /////////////////End - Laut//////////////

        ///////////////Start - Darat/////////////

        /////////////////End - Darat/////////////
        return view('dashboard2',[
            //Laut//
            'laut_tot_semakan' => $laut_tot_semakan
            //Darat//
        ]);
    }


	public function infographic()
    {
        return view('infographic', [

		]);
    }

    public function info_hebahan()
    {
        return view('info_hebahan', [

		]);
    }

    public function pelesenan()
    {
        return view('pelesenan', [

		]);
    }

    public function profile_list()
    {
        return view('profile_list', [

		]);
    }

    public function perikanan_marin()
    {
        return view('perikanan_marin', [

		]);
    }

    public function skl_list()
    {
        return view('skl_list', [

		]);
    }

    public function kerang_list()
    {
        return view('kerang_list', [

		]);
    }

    public function perikanan_darat()
    {
        return view('perikanan_darat', [

		]);
    }

    public function laporan()
    {
        return view('laporan', [

		]);
    }

    public function pentadbir()
    {
        return view('pentadbir', [

		]);
    }

    public function manual_pengguna()
    {
        return view('manual_pengguna', [

		]);
    }

    public function pekeliling()
    {
        return view('pekeliling', [

		]);
    }

    //Menu Modul
    public function menu_PermohonanPendaftaranNelayan()
    {
        return view('menu_PermohonanPendaftaranNelayan', [

	]);
    }

    public function menu_PembaharuanKadPendaftaranNelayan()
    {
        return view('menu_PembaharuanKadPendaftaranNelayan', [

	]);
    }

	 public function menu_GantianKadPendaftaranNelayan()
    {
        return view('menu_GantianKadPendaftaranNelayan', [

	]);
    }

	public function menu_PembatalanPendaftaranNelayan()
    {
        return view('menu_PembatalanPendaftaranNelayan', [

	]);
    }

	public function menu_KebenaranKruAsing()
    {
        return view('menu_KebenaranKruAsing', [

	]);
    }

	public function menu_KelulusanKruAsing()
    {
        return view('menu_KelulusanKruAsing', [

	]);
    }

	public function menu_PembaharuanKruAsing()
    {
        return view('menu_PembaharuanKruAsing', [

	]);
    }

	public function menu_PembatalanKruAsing()
    {
        return view('menu_PembatalanKruAsing', [

	]);
    }

	public function menu_NDPelesenanBaharu()
    {
        return view('menu_NDPelesenanBaharu', [

	]);
    }

	public function menu_NDPembaharuanLesenTahunan()
    {
        return view('menu_NDPembaharuanLesenTahunan', [

	]);
    }

	public function menu_NDPindahPangkalan()
    {
        return view('menu_NDPindahPangkalan', [

	    ]);
    }

    public function menu_NDTukarPeralatan()
    {
        return view('menu_NDTukarPeralatan', [

	    ]);
    }

    public function menu_NDTukarEnjin()
    {
        return view('menu_NDTukarEnjin', [

	    ]);
    }

    public function menu_NDGantiKulit()
    {
        return view('menu_NDGantiKulit', [

	    ]);
    }

    public function menu_NDPembaharuanLesenLebih1Tahun()
    {
        return view('menu_NDPembaharuanLesenLebih1Tahun', [

	    ]);
    }

    public function menu_NDKadPendaftaran()
    {
        return view('menu_NDKadPendaftaran', [

	    ]);
    }

	 public function menu_NDPembaharuanKadPendaftaran()
    {
        return view('menu_NDPembaharuanKadPendaftaran', [

	    ]);
    }

	 public function menu_NDElaunSaraHidup()
    {
        return view('menu_NDElaunSaraHidup', [

	    ]);
    }

	 public function menu_NDPembaharuanElaunSaraHidup()
    {
        return view('menu_NDPembaharuanElaunSaraHidup', [

	    ]);
    }

	 public function menu_NDPembayaranElaunSaraHidup()
    {
        return view('menu_NDPembayaranElaunSaraHidup', [

	    ]);
    }

	 public function menu_NDPengisytiharanPendaratan()
    {
        return view('menu_NDPengisytiharanPendaratan', [

	    ]);
    }

	 public function menu_NDLucutHak()
    {
        return view('menu_NDLucutHak', [

	    ]);
    }

    public function menu_PertukaranPeralatanUtama()
    {
        return view('menu_PertukaranPeralatanUtama', [

	    ]);
    }
    //NAZRAN C2/C3/ANGKUT START
    public function menu_PermohonanC2C3Angkut()
    {
        $auth_user = User::find(Auth::id());

        $roles = $auth_user->roles()->where('name', 'like', 'Pemohon Zon%')->first();

        return view('menu_PermohonanC2C3Angkut', [
            'roles' => $roles
	]);
    }
    //NAZRAN C2/C3/ANGKUT END
=======
>>>>>>> testerebi/pali_MS04&MS05_2
}
