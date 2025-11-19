<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use App\Mail\ProfileVerifiedMail;
use App\Mail\ProfileRejectedMail;

use App\Models\User;
use App\Models\ProfileCompany;
use App\Models\ProfileCompanyAlp;
use App\Models\ProfileCompanyAsset;
use App\Models\ProfileCompanyAccount;
use App\Models\ProfileUsers;
use App\Models\MaklumatSyarikat;
use App\Models\Authorization\Role;

use Auth;
use Audit;
use Hash;
use DB;
use Exception;
use Carbon\Carbon;
use PDF;
use Storage;
use Image;
use Helper;

use App\Services\IdentityService;

class VerificationProfileController extends Controller
{

    private $_service = null;

    public function __construct(IdentityService $service)
    {
        /*$this->middleware(function ($request, $next) {
            $user = Auth::user();

            // Allow access if:
            // 1. User's name is "Super Admin"
            // 2. User has the role 'PEM. PERIKANAN (PELESENAN)'
            //if (!$user || ($user->name !== 'Super Admin' && !$user->hasRole('PEM PERIKANAN HQ PELESENAN'))) {
               // abort(403, 'Unauthorized action.');
           // }

            return $next($request);
        });*/

	$this->middleware(['auth']);
        $this->_service = $service;
    }

    public function verifyProfiles(Request $request)
    {
        /*$pemohonRoles = Role::whereIn('name', [
            'PEMOHON LESEN VESEL (NELAYAN DARAT)',
            'PEMOHON LESEN VESEL (NELAYAN LAUT)',
            'PENGUSAHA SKL',
            'PENTADBIR HARTA'
        ])->pluck('id');

        $profiles = ProfileUsers::whereHas('user.roles', function ($query) use ($pemohonRoles) {
        $query->whereIn('role_id', $pemohonRoles);
        })
        ->where(function ($query) {
            $query->whereNull('verify_status')
                ->orWhere('verify_status', 0);
        })
        ->get();

        return view('app.profile.verifyProfiles', compact('profiles'));*/

        $filterName = !empty($request->txtName ) ? $request->txtName : '';
            $filterICNo = !empty($request->txtICNo) ? $request->txtICNo: '';

        $profiles = ProfileUsers::whereNull('profile_users.verify_status')
        ->join('user_role as ur', 'ur.user_id', '=', 'profile_users.user_id')
        ->join('roles as r', 'ur.role_id', '=', 'r.id')
        ->whereIn('r.name', [
                'PEMOHON LESEN VESEL (NELAYAN DARAT)',
                'PEMOHON LESEN VESEL (NELAYAN LAUT)',
                'PENGUSAHA SKL',
                'PENTADBIR HARTA'
            ])
        ->select('profile_users.*', 'r.name as role_name');  

        if (!empty($filterName)) {
                $profiles->where('profile_users.name', 'like', '%'.$filterName.'%');
            }   

        if (!empty($filterICNo)) {
                $profiles->where('profile_users.icno', 'like', '%'.$filterICNo.'%');
            }

        return view('app.profile.verifyProfiles', [		
                'profiles' => $profiles->orderby('profile_users.name','asc')->paginate(10),
            'filterName' => !empty($filterName) ? $filterName : '',
                'filterICNo' => !empty($filterICNo) ? $filterICNo : '',
        ]);
    }

    
    
    public function showVerification(ProfileUsers $profile)
    {
        // Get parliaments and selected DUN (Parliament Seat)
        $parliaments = \App\Models\Parliament::with('seats')->get();

        $selectedDun = $profile->parliament_seat 
            ? \App\Models\ParliamentSeat::find($profile->parliament_seat)
            : null;

        // Get selected district
        $selectedDistrict = $profile->district 
            ? \App\Models\CodeMaster::where('type', 'district')->find($profile->district)
            : null;

        $selectedSecondaryDistrict = $profile->secondary_district 
        ? \App\Models\CodeMaster::where('type', 'district')
            ->where('id', $profile->secondary_district)
            ->first()
        : null;

        return view('app.profile.verification', [
            'profile' => $profile,
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'states' => Helper::getCodeMastersByType('state'), // this is your $states
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            'parliaments' => $parliaments,
            'selectedDun' => $selectedDun,
            'selectedDistrict' => $selectedDistrict,
            'selectedSecondaryDistrict' => $selectedSecondaryDistrict,
        ]);
    }

    public function showVerificationMyidentity(Request $request, ProfileUsers $profile)
    {

	try {
            	// Get parliaments and selected DUN (Parliament Seat)
        	$parliaments = \App\Models\Parliament::with('seats')->get();

        	$selectedDun = $profile->parliament_seat 
            	? \App\Models\ParliamentSeat::find($profile->parliament_seat)
            	: null;

        	// Get selected district
        	$selectedDistrict = $profile->district 
            	? \App\Models\CodeMaster::where('type', 'district')->find($profile->district)
            	: null;

        $selectedSecondaryDistrict = $profile->secondary_district 
        ? \App\Models\CodeMaster::where('type', 'district')
            ->where('id', $profile->secondary_district)
            ->first()
        : null;

	if(!empty($request->myidentity_icno)){
	    
	    $userID = auth()->user()->username;
            $icNumber = $request->myidentity_icno;
            $result = [];
            $result = $this->_service->retrieveIdentity($userID, $icNumber);

            $errMsg = "";

	    //dd($result);

	    return view('app.profile.verificationmyidentity', [
		'profile' => $profile,
            	'userTypes' => Helper::getCodeMastersByType('user_type'),
            	'race' => Helper::getCodeMastersByTypeOrder('race'),
            	'states' => Helper::getCodeMastersByType('state'), // this is your $states
            	'gender' => Helper::getCodeMastersByType('gender'),
            	'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            	'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            	'parliaments' => $parliaments,
            	'selectedDun' => $selectedDun,
            	'selectedDistrict' => $selectedDistrict,
            	'selectedSecondaryDistrict' => $selectedSecondaryDistrict,
                
		'message' => $result->getMessage(),
                'status' => "success",
                'data' => $result,
                'ic_no' => $icNumber,
                'current_user' => $userID,
		'is_check' => 'Y',
            ]);

	}

        return view('app.profile.verificationmyidentity', [
            'profile' => $profile,
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'states' => Helper::getCodeMastersByType('state'), // this is your $states
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            'parliaments' => $parliaments,
            'selectedDun' => $selectedDun,
            'selectedDistrict' => $selectedDistrict,
            'selectedSecondaryDistrict' => $selectedSecondaryDistrict,
	    'data' => [],
	    'is_check' => 'N',
        ]);
        } catch (\SoapFault $e) {
            $errMsg = $e->getMessage();

	    return redirect()->back()->with([
    		'message' => $errMsg,
                'status' => "error",
                'data' => [],
                'ic_no' => $icNumber,
                'current_user' => $userID
	    ]);
        }



        
    }



   public function submitVerification(Request $request, ProfileUsers $profile)
{
    $request->validate([
        'verify_status' => 'required|boolean',
        'ulasan' => 'required|string|max:255',
    ]);

    $verifiedAt = $request->input('verify_status') == 1 ? now() : null;

    $profile->update([
        'verified_at' => $verifiedAt,
        'verify_status' => $request->input('verify_status'),
        'ulasan' => $request->input('ulasan'),
        'verification_modal_shown' => false,  // Reset modal flag here!
    ]);

    $user = $profile->user;

    if ($request->input('verify_status') == 1) {
        Mail::to($user->email)->send(new ProfileVerifiedMail($user));
    } else {
        Mail::to($user->email)->send(new ProfileRejectedMail($user));
    }

    return redirect()->route('profile.verifyProfiles')
        ->with('status', 'Pengesahan Profil Berjaya Dihantar!');
}
    
}
