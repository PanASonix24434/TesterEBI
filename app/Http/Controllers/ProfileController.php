<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\ProfileCompany;
use App\Models\ProfileCompanyAlp;
use App\Models\ProfileCompanyAsset;
use App\Models\ProfileCompanyAccount;
use Illuminate\Support\Str;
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

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function user(Request $request)
    {
        // Fetch user's companies
        $companies = ProfileCompany::where('user_id', Auth::id());

        $user = Auth::user();
        $user_roles_skl = $user->hasRole('PENGUSAHA SKL');
        $user_roles_darat = $user->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)');
        $user_roles_laut = $user->hasRole('PEMOHON LESEN VESEL (NELAYAN LAUT)');

        $districts = [];
        $selectedDistrict = null;
        $selectedSecondaryDistrict = null;

        // If the request contains 'negeri', fetch the list of districts under that negeri
        if ($request->has('negeri') && $request->negeri) {
            $selectedState = \App\Models\CodeMaster::where('type', 'state')
                            ->where('code', $request->negeri)
                            ->first();

            if ($selectedState) {
                $districts = \App\Models\CodeMaster::where('type', 'district')
                            ->where('parent_id', $selectedState->id)
                            ->get();
            }
        }

        // Parliament and DUN setup
        $parliaments = \App\Models\Parliament::all();
        $duns = [];

        // Pass the data to the view
        return view('app.profile.user', [
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            'user_roles_skl' => $user_roles_skl,
            'user_roles_darat' => $user_roles_darat,
            'user_roles_laut' => $user_roles_laut,
            'parliaments' => $parliaments,
            'duns' => $duns,
            'districts' => $districts,
            'selectedDistrict' => $selectedDistrict,
            'selectedSecondaryDistrict' => $selectedSecondaryDistrict,
            'selectedState' => $request->negeri ?? null,
            'age' => $user?->age_from_username ?? null,
            'q' => '',
            'companies' => $request->has('sort') 
                ? $companies->paginate(10) 
                : $companies->orderBy('company_name')->paginate(10),
        ]);
	}


    public function storeprofileuser(Request $request)
    {

       $request->validate([
            'email' => [
                'required',
                'email',
                Rule::unique('profile_users', 'email')
                    ->ignore(auth()->user()->email, 'email') // Ignore the current user's email
                    ->whereNull('deleted_at'),
            ],
        ], [
            'email.unique' => 'Emel ini telah didaftarkan oleh pengguna lain.',
            'email.required' => 'Emel diperlukan.',
            'email.email' => 'Sila masukkan emel yang sah.',
        ]);

        DB::beginTransaction();

        try {

            // Create a new Profile
            $profile = new ProfileUsers;

            $table_id = Helper::uuid();

            $profile->id = $table_id;
            $profile->name = $request->name;
            $profile->icno = $request->icno;
            $profile->address1 = $request->no_lot;
            $profile->address2 = $request->nama_jalan;
            $profile->address3 = $request->nama_bandar;
            $profile->poskod = $request->poskod;

            $stateId = CodeMaster::where('type', 'state')
            ->where('code', $request->negeri)
            ->first()?->id; // use 'id', not 'code'
 
            $districtId = CodeMaster::where('type', 'district')
                        ->where('code', $request->daerah)
                        ->where('parent_id', $stateId)
                        ->first()?->id; // use 'id', not 'code'
            
            $profile->state = $stateId;
            $profile->district = $districtId;

             $profile->secondary_address_1 = $request->secondary_address_1;
            $profile->secondary_address_2 = $request->secondary_address_2;
            $profile->secondary_address_3 = $request->secondary_address_3;
            $profile->secondary_postcode = $request->secondary_postcode;

            $stateId = CodeMaster::where('type', 'state')
            ->where('code', $request->secondary_state)
            ->first()?->id; // use 'id', not 'code'
 
            $districtId = CodeMaster::where('type', 'district')
                        ->where('code', $request->secondary_district)
                        ->where('parent_id', $stateId)
                        ->first()?->id; // use 'id', not 'code'


            $profile->secondary_state = $stateId;
            $profile->secondary_district = $districtId;

            
            $profile->parliament = $request->parliament;
            $profile->parliament_seat = $request->parliament_seat;

            $profile->age = $request->age;

            $genderValue = $request->gender;

            $genderUuid = match ($genderValue) {
                'LELAKI' => 'c62838ff-b29e-401e-a007-f6abf5a5868c',
                'PEREMPUAN' => 'f624fbcf-7bda-4e95-9e54-b5c205d63172',
                default => null,
            };

            $profile->gender_id = $genderUuid;

            $profile->user_type = $request->user_type;
            $profile->no_phone = "60" . $request->txtPhoneNo;
            $profile->secondary_phone_number = $request->txtPhoneNoSecond ? "60" . $request->txtPhoneNoSecond : null; //CHECK BALIK
            $profile->no_phone_office = $request->txtOfficePhoneNo ? "60" . $request->txtOfficePhoneNo : null;
            $profile->religion = $request->religion;
            $profile->race = $request->race;
            $profile->wedding_status = $request->marital_status;

            if ($request->hasFile('salinan_ic')) {
                $file = $request->file('salinan_ic');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('pengguna/salinan_ic', $filename, 'public');
                $profile->salinan_ic = $path;
            }

            if ($request->status_oku == "bukan_oku") {
                $profile->oku_status = 0;
            } else {
                $profile->oku_status = 1;
            }

            $profile->email = $request->email;
            $profile->is_active = 1;
            $profile->verify_status = null;

            if ($request->status_bumiputera == "tidak_bumiputera") {
                $profile->bumiputera_status = 0;
            } else {
                $profile->bumiputera_status = 1;
            }

            $profile->user_id = Auth::id();
            $profile->created_by = Auth::id();
            $profile->updated_by = Auth::id();

            $profile->save();

            $user = Auth::user();
            $user->email = $request->email;
            $user->updated_by = Auth::id();

            // Handle profile picture upload (if any)
            if ($request->hasFile('profile-picture')) {
                $file = $request->file('profile-picture');
                $profilePictureExt = $file->getClientOriginalExtension();
                $profilePictureName = Auth::id().'.'.$profilePictureExt;

                // Store the original profile picture
                $file->storeAs('public/profile-picture/.original/', $profilePictureName);

                // Resize and save the image using GD
                $img = imagecreatefromjpeg(storage_path('app/public/profile-picture/.original/'.$profilePictureName)); // Assuming it's a JPEG
                list($width, $height) = getimagesize(storage_path('app/public/profile-picture/.original/'.$profilePictureName));

                // Resize to 800x800 (Example)
                $newWidth = 800;
                $newHeight = ($height / $width) * $newWidth;

                $newImage = imagescale($img, $newWidth, $newHeight);
                imagejpeg($newImage, storage_path('app/public/profile-picture/'.$profilePictureName)); // Save resized image

                // Free up memory
                imagedestroy($img);
                imagedestroy($newImage);

                // Update the profile picture in the 'users' table
                $user->profile_picture = $profilePictureName;
        
            }

            $user->save();

            $audit_details = json_encode([ 
                'Nama' => $request->name,
                'No Kad Pengenalan' => $request->icno,
                'Bangsa' => $request->race,
            ]);
            Audit::log('Profil', 'Kemaskini Butiran Am', $audit_details);

            DB::commit();

            // Redirect to the profile view page with a success message
            session()->flash('custom_alert', 'Profil berjaya dikemaskini. Pengesahan profil anda akan diproses oleh pihak Ibu Pejabat. Anda akan menerima emel makluman selepas proses pengesahan selesai. Hanya profil yang telah disahkan sahaja boleh menggunakan keseluruhan fungsi sistem.');
            return redirect()->route('dashboard');
        }
        catch (Exception $e) {
            // Rollback if there's an error
            DB::rollback();

            // Log audit details in case of error
            $audit_details = json_encode([ 
                'Nama' => $request->name,
                'No Kad Pengenalan' => $request->icno,
            ]);
            Audit::log('Profil', 'Kemaskini Butiran Am', $audit_details, $e->getMessage());

            // Return error message
            return redirect()->back()->with('alert', __('app.error_occured'));
        }
    }

    

    public function viewprofileuser(Request $request, string $id)
    {
        $profile = ProfileUsers::findOrFail($id); 

        $user = Auth::user();
        $companies = ProfileCompany::where('user_id', Auth::id());

        $user_roles_skl = Auth::user()->hasRole('PENGUSAHA SKL');
        $user_roles_pentadbir_harta = Auth::user()->hasRole('PENTADBIR HARTA');
        $user_roles_darat = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)');
        $user_roles_laut = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN LAUT)');

        $districts = [];

        // If the request contains 'negeri', fetch the list of districts under that negeri
        if ($request->has('negeri') && $request->negeri) {
            $selectedState = \App\Models\CodeMaster::where('type', 'state')
                            ->where('code', $request->negeri)
                            ->first();

            if ($selectedState) {
                $districts = \App\Models\CodeMaster::where('type', 'district')
                            ->where('parent_id', $selectedState->id)
                            ->get();
            }
        }

          // ? Get selected district from profile directly
          $selectedDistrict = $profile->district 
        ? \App\Models\CodeMaster::where('type', 'district')
            ->where('id', $profile->district)
            ->first()
        : null;

        $selectedSecondaryDistrict = $profile->secondary_district 
        ? \App\Models\CodeMaster::where('type', 'district')
            ->where('id', $profile->secondary_district)
            ->first()
        : null;


        // Parliament and DUN setup
        $parliaments = Parliament::all();
        $duns = [];

        $selectedDun = $profile->parliament_seat 
            ? ParliamentSeat::find($profile->parliament_seat)
            : null;

         $approved = darat_application_approved::whereHas('application', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->latest()->first();
    
        return view('app.profile.userview', [
            'profile' => $profile,
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'states' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'approved' => $approved,
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            'user_roles_skl' => $user_roles_skl,
            'user_roles_darat' => $user_roles_darat,
            'user_roles_laut' => $user_roles_laut,
            'parliaments' => $parliaments,
            'duns' => $duns,
            'selectedDun' => $selectedDun,
            'districts' => $districts,
            'selectedDistrict' => $selectedDistrict, // ? Pass to view
            'selectedSecondaryDistrict' => $selectedSecondaryDistrict,
            'selectedState' => $request->negeri ?? null,
            'q' => '',
            'companies' => $request->has('sort') 
                ? $companies->paginate(10) 
                : $companies->orderBy('company_name')->paginate(10),
        ]);
    }


    public function kewanganDarat(Request $request, $id)
    {

        $profile = ProfileUsers::findOrFail($id);

        return view('app.profile.kewanganDarat', [		

            'profile' => $profile,
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
    
		]);
    }

    public function pangkalanDarat(Request $request)
    {

        //$profile = ProfileUsers::findOrFail($id);

        return view('app.profile.pangkalanDarat', [		

            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
    
		]);
    }

    public function veselDarat(Request $request)
    {

        //$profile = ProfileUsers::findOrFail($id);

        return view('app.profile.veselDarat', [		

            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
    
		]);
    }

    public function aktivitiDarat(Request $request)
    {

        //$profile = ProfileUsers::findOrFail($id);

        return view('app.profile.aktivitiDarat', [		

            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => Helper::getCodeMastersByType('state'),
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
    
		]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function profileCompanyCreate()
    {

        $companies = ProfileCompany::where('user_id', Auth::id());

        return view('app.profile.companyCreate', [		
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'states' => Helper::getCodeMastersByType('state'),
            'q' => '',
            'companies' => $companies->orderBy('company_name')->paginate(10),
		]);
    }

    public function profileCompanyAlpList($id)
    {

        $companies = ProfileCompany::find($id);

        $alps = ProfileCompanyAlp::where('company_profile_id', $id);

        return view('app.profile.companyAlpList', [		
            'company_profile_id' => $id,
            'alps' => $alps->orderBy('alp_name')->paginate(10),
		]);
    }

    public function profileCompanyAlpCreate($id)
    {
        return view('app.profile.companyAlpCreate', [		
            'company_profile_id' => $id,
		]);
    }

    public function profileCompanyAssetList($id)
    {

        $companies = ProfileCompany::find($id);

        $assets = ProfileCompanyAsset::where('company_profile_id', $id);

        return view('app.profile.companyAssetList', [		
            'company_profile_id' => $id,
            'assets' => $assets->orderBy('asset_name')->paginate(10),
		]);
    }

    public function profileCompanyAssetCreate($id)
    {
        return view('app.profile.companyAssetCreate', [		
            'company_profile_id' => $id,
		]);
    }

    public function profileCompanyAccountList($id)
    {

        $companies = ProfileCompany::find($id);

        $accs = ProfileCompanyAccount::where('company_profile_id', $id);

        return view('app.profile.companyAccountList', [		
            'company_profile_id' => $id,
            'accs' => $accs->orderBy('title')->paginate(10),
		]);
    }

    public function profileCompanyAccountCreate($id)
    {
        return view('app.profile.companyAccountCreate', [		
            'company_profile_id' => $id,
		]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function profileCompanyStore(Request $request)
    {
        DB::beginTransaction();

        try {

            $comp = new ProfileCompany;

            $comp->company_name = $request->txtCompanyName;
            $comp->company_reg_no = $request->txtCompanyRegNo;
            $comp->company_reg_date = $request->txtCompanyRegDate;
            $comp->lhdn_account_no = $request->txtLhdnAccountNo;
            $comp->current_address1 = $request->txtCurrentAddress1;
            $comp->current_address2 = $request->txtCurrentAddress2;
            $comp->current_address3 = $request->txtCurrentAddress3;
            $comp->current_postcode = $request->txtCurrentPostcode;
            $comp->current_district = $request->txtCurrentCity;
            $comp->current_state_id = $request->selCurrentState;
            $comp->letter_address1 = $request->txtLetterAddress1;
            $comp->letter_address2 = $request->txtLetterAddress2;
            $comp->letter_address3 = $request->txtLetterAddress3;
            $comp->letter_postcode = $request->txtLetterPostcode;
            $comp->letter_district = $request->txtLetterCity;
            $comp->letter_state_id = $request->selLetterState;
            $comp->phone_no = $request->txtPhoneNo;
            $comp->fax_no = $request->txtFaxNo;
            $comp->email = $request->txtEmail;
            $comp->comp_sec = $request->txtSecretary;
            $comp->ownership = $request->txtOwnership;
            $comp->bumiputera_status = $request->bumiputera;
            $comp->modal_allow = $request->txtModalAllow;
            $comp->modal_paid = $request->txtModalPaid;
            $comp->company_business = $request->txtCompanyBusiness;
            $comp->company_exp_fish = $request->txtCompanyExpFish;
            $comp->company_exp_other = $request->txtCompanyExpOther;
            $comp->user_id = Auth::id();

            
            $comp->updated_by = Auth::id();
            $comp->save();

            $audit_details = json_encode([ 
                'company_name' => $request->txtCompanyName,
                'company_reg_no' => $request->txtCompanyRegNo,
                'company_reg_date' => $request->txtCompanyRegDate,
                'lhdn_account_no' => $request->txtLhdnAccountNo,
                'current_address1' => $request->txtCurrentAddress1,
                'current_address2' => $request->txtCurrentAddress2,
                'current_address3' => $request->txtCurrentAddress3,
                'current_postcode' => $request->txtCurrentPostcode,
                'current_district' => $request->txtCurrentDistrict,
                'current_state_id' => $request->selCurrentState,
                'letter_address1' => $request->txtLetterAddress1,
                'letter_address2' => $request->txtLetterAddress2,
                'letter_address3' => $request->txtLetterAddress3,
                'letter_postcode' => $request->txtLetterPostcode,
                'letter_district' => $request->txtLetterDistrict,
                'letter_state_id' => $request->selLetterState,
                'phone_no' => $request->txtPhoneNo,
                'fax_no' => $request->txtFaxNo,
                'email' => $request->txtEmail,
                'company_sec' => $request->txtSecretary,
                'ownership' => $request->txtOwnership,
                'bumiputera_status' => $request->bumiputera,
                'modal_allow' => $request->txtModalAllow,
                'modal_paid' => $request->txtModalPaid,
                'company_business' => $request->txtCompanyBusiness,
                'company_exp_fish' => $request->txtCompanyExpFish,
                'company_exp_other' => $request->txtCompanyExpOther,
                'user_id' => Auth::id(),

            ]);
            Audit::log('profile_company', 'add', $audit_details);

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'company_name' => $request->txtCompanyName,
                'company_reg_no' => $request->txtCompanyRegNo,
                'company_reg_date' => $request->txtCompanyRegDate,
                'lhdn_account_no' => $request->txtLhdnAccountNo,
                'current_address1' => $request->txtCurrentAddress1,
                'current_address2' => $request->txtCurrentAddress2,
                'current_address3' => $request->txtCurrentAddress3,
                'current_postcode' => $request->txtCurrentPostcode,
                'current_district' => $request->txtCurrentDistrict,
                'current_state_id' => $request->selCurrentState,
                'letter_address1' => $request->txtLetterAddress1,
                'letter_address2' => $request->txtLetterAddress2,
                'letter_address3' => $request->txtLetterAddress3,
                'letter_postcode' => $request->txtLetterPostcode,
                'letter_district' => $request->txtLetterDistrict,
                'letter_state_id' => $request->selLetterState,
                'phone_no' => $request->txtPhoneNo,
                'fax_no' => $request->txtFaxNo,
                'email' => $request->txtEmail,
                'company_sec' => $request->txtSecretary,
                'ownership' => $request->txtOwnership,
                'bumiputera_status' => $request->bumiputera,
                'modal_allow' => $request->txtModalAllow,
                'modal_paid' => $request->txtModalPaid,
                'company_business' => $request->txtCompanyBusiness,
                'company_exp_fish' => $request->txtCompanyExpFish,
                'company_exp_other' => $request->txtCompanyExpOther,
                'user_id' => Auth::id(),
            ]);
            Audit::log('profile_company', 'add', $audit_details, $e->getMessage());

            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@user')->with('t_success', __('app.company_profile_updated'));
    }

    public function profileCompanyAlpStore(Request $request)
    {
        DB::beginTransaction();

        try {

            $alps = new ProfileCompanyAlp;

            $alps->company_profile_id = $request->hide_appid;
            $alps->alp_name = $request->txtFullName;
            $alps->alp_icno = $request->txtICNo;
            $alps->alp_email = $request->txtEmail;
            $alps->alp_phone_no = $request->txtPhoneNo;
            $alps->alp_position = $request->txtPosition;
            $alps->alp_citizenship = $request->citizenship;
            $alps->alp_status = 1;
            
            $alps->created_by = Auth::id();
            $alps->updated_by = Auth::id();
            $alps->save();

            $audit_details = json_encode([ 
                'company_profile_id' => $request->hide_appid,
                'alp_name' => $request->txtFullName,
                'alp_icno' => $request->txtICNo,
                'alp_email' => $request->txtEmail,
                'alp_phone_no' => $request->txtPhoneNo,
                'alp_position' => $request->txtPosition,
                'alp_citizenship' => $request->citizenship,
                'alp_status' => 'Aktif',

            ]);
            Audit::log('profile_company_alp', 'add', $audit_details);

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'company_profile_id' => $request->hide_appid,
                'alp_name' => $request->txtFullName,
                'alp_icno' => $request->txtICNo,
                'alp_email' => $request->txtEmail,
                'alp_phone_no' => $request->txtPhoneNo,
                'alp_position' => $request->txtPosition,
                'alp_citizenship' => $request->citizenship,
                'alp_status' => 'Aktif',
            ]);
            Audit::log('profile_company_alp', 'add', $audit_details, $e->getMessage());

            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@profileCompanyAlpList', $request->hide_appid)->with('t_success', __('app.company_profile_updated'));
    }

    public function profileCompanyAssetStore(Request $request)
    {
        DB::beginTransaction();

        try {

            $assets = new ProfileCompanyAsset;

            $assets->company_profile_id = $request->hide_appid;
            $assets->asset_name = $request->txtAssetName;
            $assets->asset_status = 1;
            
            $assets->created_by = Auth::id();
            $assets->updated_by = Auth::id();
            $assets->save();

            $audit_details = json_encode([ 
                'company_profile_id' => $request->hide_appid,
                'asset_name' => $request->txtAssetName,
                'asset_status' => 'Aktif',
            ]);
            Audit::log('profile_company_asset', 'add', $audit_details);

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'company_profile_id' => $request->hide_appid,
                'asset_name' => $request->txtAssetName,
                'asset_status' => 'Aktif',
            ]);
            Audit::log('profile_company_asset', 'add', $audit_details, $e->getMessage());

            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@profileCompanyAssetList', $request->hide_appid)->with('t_success', __('app.company_profile_updated'));
    }

    public function profileCompanyAccountStore(Request $request)
    {
        DB::beginTransaction();

        try {
            
            if ($request->file('fileDoc')) {

				/*$file = $request->file('fileDoc');
				$file_replace = str_replace(' ', '', $file->getClientOriginalName());
				$file_lower = strtolower($file_replace);
				$filename = $file_lower;				
				//Store file into public folder
				$file->move(public_path('storage/'), $filename);*/
                
                $file = $request->file('fileDoc');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;				
                $path = $request->file('fileDoc')->store('public/penyataakaun');

				//store your file into database
				$acc = new ProfileCompanyAccount;
                $acc->company_profile_id = $request->hide_appid;            
				$acc->account_year = $request->selAccountYear;
                $acc->title = $request->txtTitle;
                $acc->file_path = $path;
                $acc->filename = $filename;

				$acc->created_by = $request->user()->id;
                $acc->updated_by = $request->user()->id;

                $acc->save();
                
                $audit_details = json_encode([ 
                    'account_year'=> $request->selAccountYear,
                    'title' => $request->txtTitle,
                    'path' => $path,
                ]);

                Audit::log('profile_company_account', 'add', $audit_details);
        	}

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'account_year'=> $request->selAccountYear,
                'title' => $request->title,
                'path' => $request->path,
            ]);
            Audit::log('profile_company_account', 'add', $audit_details, $e->getMessage());

            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@profileCompanyAccountList', $request->hide_appid)->with('t_success', __('app.company_profile_updated'));
    }

    //Download Account File
    public function profileCompanyAccountDownload($id)
    {
        $acc = ProfileCompanyAccount::find($id);

        if (Storage::exists($acc->file_path)) {
            

            //Format - PDF
            if (Str::contains($acc->file_path, '.pdf'))
            {
                $headers = [
                    'Content-Type' => 'application/pdf',
                ];
            }
            //Format - JPG
            elseif(Str::contains($acc->file_path, '.jpg'))
            {
                $headers = [
                    'Content-Type' => 'application/jpg',
                ];
            }
            //Format - PNG
            elseif(Str::contains($acc->file_path, '.PNG'))
            {
                $headers = [
                    'Content-Type' => 'application/PNG',
                ];
            }
            else
            {
                $headers = [
                    'Content-Type' => 'application/pdf',
                ];
            }

            return Storage::download($acc->file_path, $acc->filename, $headers);
        }
        return redirect('/404');
    }

    public function profileCompanyAccountDelete(Request $request, $id)
    {

        $acc = ProfileCompanyAccount::find($id);

        $audit_details = json_encode([
            'title' => $request->title,
            'path' => $request->path,
        ]);

        try {

            $acc->deleted_by = request()->user()->id;
            $acc->is_deleted = true;
            $acc->save();

            Audit::log('profile_company_account', 'delete', $audit_details);
        }
        catch (Exception $e) {

            Audit::log('profile_company_account', 'delete', $audit_details, $e->getMessage());
            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@profileCompanyAccountList', $request->hide_appid)->with('t_success', __('app.company_profile_updated'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function userUpdate(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = User::find(Auth::id());
            $user->user_type = $request->selUserType;
            $user->email = $request->email;
            $user->bumiputera_type = $request->bumiputera;
            $user->mobile_contact_number = $request->mobilePhone;
            $user->contact_number = $request->phoneNo;
            $user->address1 = $request->address1;
            $user->address2 = $request->address2;
            $user->address3 = $request->address3;
            $user->postcode = $request->postcode;
            $user->district = $request->district;
            $user->state_id = $request->selState;
            
            $user->updated_by = Auth::id();
            $user->save();

            $audit_details = json_encode([ 
                'user_type' => $request->selUserType,
                'email' => $request->email,
                'bumiputera_type' => $request->bumiputera,
                'mobile_contact_number' => $request->mobilePhone,
                'contact_number' => $request->phoneNo,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'district' => $request->district,
                'state_id' => $request->selState,
            ]);
            Audit::log('users', 'update', $audit_details);

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'user_type' => $request->selUserType,
                'email' => $request->email,
                'bumiputera_type' => $request->bumiputera,
                'mobile_contact_number' => $request->mobilePhone,
                'contact_number' => $request->phoneNo,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'district' => $request->district,
                'state_id' => $request->selState,
            ]);
            Audit::log('users', 'update', $audit_details, $e->getMessage());

            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('ProfileController@user')->with('t_success', __('app.user_updated', [ 'user' => $user->name ]));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
