<?php

namespace App\Http\Controllers\SubsistenceAllowanceRenewal;
use Illuminate\Http\Request;
use App\Models\SerialNumber;

use App\Http\Controllers\Controller;

use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistenceAllowance\SubsistenceDocuments;
use App\Models\SubsistenceAllowance\SubsistenceAuditLogStatus;

use Audit;
use Exception;
use Storage;
use App\Models\CodeMaster;
use App\Models\darat_user_fisherman_info;
use App\Models\ElaunSaraHidupNelayanDarat\ElaunSaraHidupNd;
use App\Models\Helper;
use App\Models\ProfileUser;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SubAllowanceRenewalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = User::find(Auth::id());

        if($user->username == '111111111111') {
			$subApplication = SubApplication::where('user_id', Auth::id())
            ->whereIn('type_registration', ['Renew', 'Rayuan Pembaharuan'])
            ->sortable();

            $subApplicationLatest = null;
            $hasActiveEshnd = false;
		} else {
            $subApplication = SubApplication::where('user_id', Auth::id())
            ->whereIn('type_registration', ['Renew', 'Rayuan Pembaharuan'])
            ->sortable();

            $subApplicationLatest = SubApplication::where('user_id', Auth::id())
            ->whereIn('type_registration',['Renew','Rayuan Pembaharuan'])
            ->latest()->first();
            
            $eshnd = ElaunSaraHidupNd::where('user_id',Auth::id())->first();
            if($eshnd != null){
                if($eshnd->status = 'Aktif') $hasActiveEshnd = true;
                else $hasActiveEshnd = false;
            }
            else{
                $hasActiveEshnd = false;
            }
		}

        return view('app.subsistence_allowance_renewal.kru.index', [
            'subApplication' => $request->has('sort') ? $subApplication->paginate(10) : $subApplication->orderBy('created_at','desc')->paginate(10),
		    'subApplicationLatest' =>  $subApplicationLatest,
            'hasActiveEshnd' => $hasActiveEshnd,
        ]);
    }

    public function show($id)
    {
        $helper = new Helper();
        $subApplication = SubApplication::where('id', $id)->first();

        $docs = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)->get();

        return view('app.subsistence_allowance_renewal.kru.show', [
            'subApplication' => $subApplication,
            'bank' => $helper->getCodeMastersByType('bank'),
            'states' => $helper->getCodeMastersByType('state'),
            'docs' => $docs,
		]);
    }

    public function create()
    {
        $helper = new Helper();
        $user = User::find(Auth::id());

        $previousApp = ElaunSaraHidupNd::where('user_id',$user->id)->first();
        //SubApplication::where('user_id',$user->id)->where('sub_application_status','Permohonan Diluluskan Peringkat HQ')->latest()->first();
        $user = User::find($user->id);
        $userProfile = ProfileUser::where('user_id',$user->id)->where('is_active',true)->first();
        //age from ic
        $ic_first_6_digit = substr($user->username, 0, 6);
        $date = Carbon::createFromFormat('ymd', $ic_first_6_digit);
        $age = $date->age;

        return view('app.subsistence_allowance_renewal.kru.create', [
            'states' => $helper->getCodeMastersByType('state'),
            'bank' => $helper->getCodeMastersByType('bank'),
            'previousApp' => $previousApp,
            'userProfile' => $userProfile,
            'age' => $age,
		]);
    }

    public function createAppeal()
    {
        $helper = new Helper();
        $user = User::find(Auth::id());

        $user = User::find($user->id);
        $userProfile = ProfileUser::where('user_id',$user->id)->where('is_active',true)->first();
        //age from ic
        $ic_first_6_digit = substr($user->username, 0, 6);
        $date = Carbon::createFromFormat('ymd', $ic_first_6_digit);
        $age = $date->age;
        
        $previousApp = SubApplication::where('user_id',$user->id)
        ->where('type_registration',['Renew', 'Rayuan Pembaharuan'])
        ->where('sub_application_status','Permohonan Tidak Diluluskan Peringkat HQ')->latest()->first();

        return view('app.subsistence_allowance_renewal.kru.createAppeal', [
            'states' => $helper->getCodeMastersByType('state'),
            'bank' => $helper->getCodeMastersByType('bank'),
            'previousApp' => $previousApp,
            'userProfile' => $userProfile,
            'age' => $age,
		]);
    }

    // public function formdetails_appeal()
    // {
    //     $kru_jawatan_kru = CodeMaster::where('type','kru_jawatan')
    //     ->where('code','2')->get();

    //     return view('app.subsistence_allowance_renewal.kru.form_appeal', [
    //         'kru_jawatan' => Helper::getCodeMastersByTypeOrder('kru_jawatan'),
    //         'kru_jawatan_kru' => $kru_jawatan_kru,
    //         'states' => Helper::getCodeMastersByType('state'),
    //         'bank' => Helper::getCodeMastersByType('bank'),
	// 	]);
    // }

    public function formwork($id)
    {
        $user = User::find(Auth::id());

        $subApplication = SubApplication::where('id', $id)->first();
        $previousApp = ElaunSaraHidupNd::where('user_id',$user->id)->first();
        // SubApplication::where('user_id',$user->id)->where('sub_application_status','Permohonan Diluluskan Peringkat HQ')->latest()->first();

        $fishermanInfo = darat_user_fisherman_info::where('user_id', $subApplication->user_id)->first();

        return view('app.subsistence_allowance_renewal.kru.formwork', [
            'subApplication' => $subApplication,
            'previousApp' => $previousApp,
            'fishermanInfo' => $fishermanInfo,

		]);
    }

    public function formdependent($id)
    {
        $user = User::find(Auth::id());

        $subApplication = SubApplication::where('id', $id)->first();
        $previousApp = ElaunSaraHidupNd::where('user_id',$user->id)->first();
        //SubApplication::where('user_id',$user->id)->where('sub_application_status','Permohonan Diluluskan Peringkat HQ')->latest()->first();

        return view('app.subsistence_allowance_renewal.kru.formdependent', [
            'subApplication' => $subApplication,
            'previousApp' => $previousApp,
		]);
    }

    public function formeducation($id)
    {
        $user = User::find(Auth::id());

        $subApplication = SubApplication::where('id', $id)->first();
        $previousApp = ElaunSaraHidupNd::where('user_id',$user->id)->first();
        // SubApplication::where('user_id',$user->id)->where('sub_application_status','Permohonan Diluluskan Peringkat HQ')->latest()->first();

        return view('app.subsistence_allowance_renewal.kru.formeducation', [
             'subApplication' => $subApplication,
             'previousApp' => $previousApp,
		]);
    }

    public function formdoc($id)
    {
        $user = User::find(Auth::id());

        $subApplication = SubApplication::where('id', $id)->first();

        $documentADK = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Keputusan AADK')->latest()->first();
        // dd($documentADK);


        $documentKWSP = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Keputusan Surat KWSP')->latest()->first();


        $documentSupport = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Surat Sokongan')->latest()->first();

        $documentBank = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Salinan Penyata Bank')->latest()->first();

        $documentAkuan = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Akuan Sumpah')->latest()->first();

        return view('app.subsistence_allowance_renewal.kru.formdoc', [
             'subApplication' => $subApplication,
             'documentADK' => $documentADK,
             'documentKWSP' => $documentKWSP,
             'documentSupport' => $documentSupport,
             'documentBank' => $documentBank,
             'documentAkuan' => $documentAkuan,
		]);
    }

    public function formdeclaration($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.kru.formdeclaration', [
           'subApplication' => $subApplication,
		]);
    }

    public function editformdetails($id)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();

        $subApplication = SubApplication::where('id', $id)->first();
        $user = User::find($user->id);
        $userProfile = ProfileUser::where('user_id',$user->id)->where('is_active',true)->first();
        //age from ic
        $ic_first_6_digit = substr($user->username, 0, 6);
        $date = Carbon::createFromFormat('ymd', $ic_first_6_digit);
        $age = $date->age;
        
        $incompleteLog = null;
        if($subApplication->sub_application_status == 'Permohonan Disemak (TIDAK LENGKAP)'){
            $incompleteLog = $subApplication->checked_remarks;
        }
        
        return view('app.subsistence_allowance_renewal.kru.editform', [
            'subApplication' => $subApplication,
            'bank' => $helper->getCodeMastersByType('bank'),
            'states' => $helper->getCodeMastersByType('state'),
            'userProfile' => $userProfile,
            'age' => $age,
            'incompleteLog' => $incompleteLog,
		]);
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateform(Request $request)
    {
        $helper = new Helper();
        $user = User::find(Auth::id());

        // Retrieve all request data
        $data = $request->all();

        DB::beginTransaction();

        try {
            $subApplication = SubApplication::find($request->application_id) ?? new SubApplication();
            $isNew = !$subApplication->exists; // Check if it's a new record

            if ($isNew) {
                $subApplication->created_by = $user->id;
            }

            $subApplication->fullname = $data['fullname'];
            $subApplication->icno = $data['icno'];
            $subApplication->address1 = $data['address1'];
            $subApplication->address2 = $data['address2'];
            $subApplication->address3 = $data['address3'];
            $subApplication->postcode = $data['postcode'];
            $subApplication->district_id = $data['districtId'];
            $subApplication->state_id = $data['stateId'];
            $subApplication->contact_number = $data['phoneNo'];

            $subApplication->bank_id = $data['bank_id'];
            $subApplication->no_account = $data['no_account'];
            $subApplication->state_bank_id = $data['state_bank_id'];
            $subApplication->updated_by = $user->id;

            $subApplication->save();



            // Logging Audit
            $audit_details = json_encode([
                'id' => $subApplication->id,
                'fullname' => $data['fullname'],
                'icno' => $data['icno'],

                'address1' => $data['address1'],
                'address2' => $data['address2'],
                'address3' => $data['address3'],
                'postcode' => $data['postcode'],
                'district_id' => $data['districtId'],
                'state_id' => $data['stateId'],
                'contact_number' => $data['phoneNo'],

                'bank_id' => $data['bank_id'],
                'no_account' => $data['no_account'],
                'state_bank_id' => $data['state_bank_id'],
                // 'uploaded_at' => now()->toDateTimeString(),
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', $isNew ? 'Simpan Maklumat Permohonan' : 'Kemas Kini Maklumat Permohonan', $audit_details);

            DB::commit();

            return redirect()->route('subsistence-allowance-renewal.application-renewal.formwork', $subApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
        } catch (Exception $e) {
            DB::rollback();

            Audit::log('Permohonan  Pembaharuan ESH Nelayan', 'Gagal Simpan Maklumat Permohonan', json_encode($data), $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = User::find(Auth::id());
        $data = $request->all();
        
        DB::beginTransaction();

        try {

            $subApplication = new SubApplication();
            $subApplication->user_id = $user->id;
            $subApplication->fullname = $data['fullname'];
            $subApplication->icno = $data['icno'];

            $subApplication->address1 = $data['address1'];
            $subApplication->address2 = $data['address2'];
            $subApplication->address3 = $data['address3'];
            $subApplication->postcode = $data['postcode'];
            $subApplication->district_id = $data['districtId'];
            $subApplication->state_id = $data['stateId'];
            $subApplication->contact_number = $data['phoneNo'];

            $subApplication->bank_id = $data['bank_id'];
            $subApplication->no_account = $data['no_account'];
            $subApplication->state_bank_id = $data['state_bank_id'];
            $subApplication->type_registration = 'Renew';
            $subApplication->created_by = $user->id;
            $subApplication->save(); // This will insert a new record

           // Running Number Registeration
            // $runningNumberInt = (SerialNumber::max('running_number') ?? 0) + 1;
            // $runningNumberInt = (SerialNumber::lockForUpdate()->max('running_number') ?? 0) + 1;
            // $runningNumber = str_pad($runningNumberInt, 7, '0', STR_PAD_LEFT);
            // $subApplication->registration_no = $runningNumber;



            // $appRunningNumber = new SerialNumber;
            // $appRunningNumber->id = Helper::uuid();
            // $appRunningNumber->application_id =  $user->id;
            // $appRunningNumber->prefix = '';
            // $appRunningNumber->running_number = $runningNumberInt;
            // $appRunningNumber->suffix = '';
            // $appRunningNumber->created_by = $user->id;
            // $appRunningNumber->updated_by = $user->id;
            // $appRunningNumber->save();


            $audit_details = json_encode([
                'id' =>  $subApplication->id,
                'fullname' => $data['fullname'],
                'icno' => $data['icno'],

                'address1' => $data['address1'],
                'address2' => $data['address2'],
                'address3' => $data['address3'],
                'postcode' => $data['postcode'],
                'district_id' => $data['districtId'],
                'state_id' => $data['stateId'],
                'contact_number' => $data['phoneNo'],

                'bank_id' => $data['bank_id'],
                'no_account' => $data['no_account'],
                'state_bank_id' => $data['state_bank_id'],
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.formwork', $subApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $subApplication->id,
                'fullname' => $data['fullname'],
                'icno' => $data['icno'],

                'address1' => $data['address1'],
                'address2' => $data['address2'],
                'address3' => $data['address3'],
                'postcode' => $data['postcode'],
                'district_id' => $data['districtId'],
                'state_id' => $data['stateId'],
                'contact_number' => $data['phoneNo'],

                'bank_id' => $data['bank_id'],
                'no_account' => $data['no_account'], // Fixed issue here
                'state_bank_id' => $data['state_bank_id'],

            ]);

            Audit::log('Permohonan Elaun Sara Diri Nelayan', 'Simpan Maklumat Permohonan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeAppeal(Request $request)
    {
        $user = User::find(Auth::id());
        $data = $request->all();
        $prevRejectedApp = SubApplication::where('user_id',Auth::id())->whereIn('type_registration',['Renew', 'Rayuan Pembaharuan'])
        ->where('sub_application_status','Permohonan Tidak Diluluskan Peringkat HQ')->latest()->first();
        $docs = SubsistenceDocuments::where('subsistence_application_id',$prevRejectedApp->id)->get();
        
        DB::beginTransaction();

        try {

            $subApplication = new SubApplication();
            $subApplication->user_id = $user->id;
            $subApplication->fullname = $data['fullname'];
            $subApplication->icno = $data['icno'];

            $subApplication->address1 = $data['address1'];
            $subApplication->address2 = $data['address2'];
            $subApplication->address3 = $data['address3'];
            $subApplication->postcode = $data['postcode'];
            $subApplication->district_id = $data['districtId'];
            $subApplication->state_id = $data['stateId'];
            $subApplication->contact_number = $data['phoneNo'];

            $subApplication->bank_id = $data['bank_id'];
            $subApplication->no_account = $data['no_account'];
            $subApplication->state_bank_id = $data['state_bank_id'];

            $subApplication->fisherman_type_id  = $prevRejectedApp->fisherman_type_id;
            $subApplication->year_become_fisherman = $prevRejectedApp->year_become_fisherman;
            $subApplication->becoming_fisherman_duration = $prevRejectedApp->becoming_fisherman_duration;
            $subApplication->working_days_fishing_per_month = $prevRejectedApp->working_days_fishing_per_month;

            $subApplication->tot_incomefish = $prevRejectedApp->tot_incomefish;
            $subApplication->tot_incomeother = $prevRejectedApp->tot_incomeother;
            $subApplication->tot_allincome = $prevRejectedApp->tot_allincome;

            $subApplication->tot_child = $prevRejectedApp->tot_child;
            $subApplication->tot_otherchild = $prevRejectedApp->tot_otherchild;
            $subApplication->tot_allchild = $prevRejectedApp->tot_allchild;
            
            $subApplication->is_primary = $prevRejectedApp->is_primary;
            $subApplication->is_secondary = $prevRejectedApp->is_secondary;
            $subApplication->is_uni = $prevRejectedApp->is_uni;
            $subApplication->is_notschool = $prevRejectedApp->is_notschool;

            $subApplication->type_registration = 'Rayuan Pembaharuan';
            $subApplication->updated_by = Auth::user()->id;
            $subApplication->created_by = Auth::user()->id;
            $subApplication->save(); // This will insert a new record

            if(!$docs->isEmpty()){
                foreach($docs as $doc){
                    $subDocument = new SubsistenceDocuments();

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = $doc->title;
                    $subDocument->file_path =  $doc->file_path;
                    $subDocument->file_detail = $doc->file_detail;
                    $subDocument->created_by = Auth::user()->id;
                    $subDocument->updated_by = Auth::user()->id;

                    $subDocument->save();
                }
            }

           // Running Number Registeration
            // $runningNumberInt = (SerialNumber::max('running_number') ?? 0) + 1;
            // $runningNumberInt = (SerialNumber::lockForUpdate()->max('running_number') ?? 0) + 1;
            // $runningNumber = str_pad($runningNumberInt, 7, '0', STR_PAD_LEFT);
            // $subApplication->registration_no = $runningNumber;



            // $appRunningNumber = new SerialNumber;
            // $appRunningNumber->id = Helper::uuid();
            // $appRunningNumber->application_id =  $user->id;
            // $appRunningNumber->prefix = '';
            // $appRunningNumber->running_number = $runningNumberInt;
            // $appRunningNumber->suffix = '';
            // $appRunningNumber->created_by = $user->id;
            // $appRunningNumber->updated_by = $user->id;
            // $appRunningNumber->save();


            $audit_details = json_encode([
                'id' =>  $subApplication->id,
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.formwork', $subApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $subApplication->id,
            ]);

            Audit::log('Permohonan Elaun Sara Diri Nelayan', 'Simpan Maklumat Permohonan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    // public function store_appeal(Request $request)
    // {
    //     // Retrieve all request data
    //     $data = $request->all();


    //     DB::beginTransaction();

    //     try {

    //         $subApplication = new SubApplication;
    //         $subApplication->id = Helper::uuid();
            
    //         $subApplication->fullname = $data['fullname'];
    //         $subApplication->icno = $data['icno'];
    //         $subApplication->bank_id = $data['bank_id'];
    //         $subApplication->no_account = $data['no_account'];
    //         $subApplication->state_bank_id = $data['state_bank_id'];
    //         $subApplication->created_by = $user->id;
    //         $subApplication->type_registration = 'Rayuan Pembaharuan';

    //        // Running Number Registeration
    //         // $runningNumberInt = (SerialNumber::max('running_number') ?? 0) + 1;
    //         $runningNumberInt = (SerialNumber::lockForUpdate()->max('running_number') ?? 0) + 1;
    //         $runningNumber = str_pad($runningNumberInt, 7, '0', STR_PAD_LEFT);
    //         $subApplication->registration_no = $runningNumber;

    //         $subApplication->save(); // This will insert a new record



    //         $appRunningNumber = new SerialNumber;
    //         $appRunningNumber->id = Helper::uuid();
    //         $appRunningNumber->application_id =  $user->id;
    //         $appRunningNumber->prefix = '';
    //         $appRunningNumber->running_number = $runningNumberInt;
    //         $appRunningNumber->suffix = '';
    //         $appRunningNumber->created_by = $user->id;
    //         $appRunningNumber->updated_by = $user->id;
    //         $appRunningNumber->save();



    //         $audit_details = json_encode([
    //             'id' =>  $subApplication->id,
    //             'fullname' => $data['fullname'],
    //             'icno' => $data['icno'],
    //             'bank_id' => $data['bank_id'],
    //             'no_account' => $data['no_account'],
    //             'state_bank_id' => $data['state_bank_id'],

    //         ]);

    //         Audit::log('Permohonan Rayuan Pembaharuan ESH Nelayan', 'Simpan Maklumat Permohonan',  $audit_details);

    //         DB::commit();
    //     }
    //     catch (Exception $e) {
    //         DB::rollback();

    //         $audit_details = json_encode([
    //             'id' =>  $subApplication->id,
    //             'fullname' => $data['fullname'],
    //             'icno' => $data['icno'],
    //             'bank_id' => $data['bank_id'],
    //             'no_account' => $data['no_account'], // Fixed issue here
    //             'state_bank_id' => $data['state_bank_id'],


    //         ]);

    //         Audit::log('Permohonan Rayuan Pembaharuan ESH Nelayan', 'Simpan Maklumat Permohonan', $audit_details, $e->getMessage());

    //             return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
    //         }


    //         return redirect()->action('SubsistenceAllowanceRenewal\SubAllowanceRenewalController@formwork', $subApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
    // }




    public function storeWork(Request $request)
    {
        $user = User::find(Auth::id());
        // Retrieve all request data
        $data = $request->all();


        DB::beginTransaction();

        try {

            // Find existing record by application_id
            $subApplication= SubApplication::where('id',  $request->application_id)->first();

            $subApplication->fisherman_type_id  = $data['statusNelayanId'];
            $subApplication->year_become_fisherman = $data['startYear'];
            $subApplication->becoming_fisherman_duration = $data['duration'];
            $subApplication->working_days_fishing_per_month = $data['fishDays'];

            $subApplication->tot_incomefish = $data['fishing_income'];
            $subApplication->tot_incomeother = $data['other_income'];
            $subApplication->tot_allincome = $data['total_income'];
            $subApplication->updated_by = $user->id;

            $subApplication->save(); // This will insert a new record
            
            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'fisherman_type_id' => $data['statusNelayanId'],
                'year_become_fisherman' => $data['startYear'],
                'becoming_fisherman_duration' => $data['duration'],
                'working_days_fishing_per_month' => $data['fishDays'],
                'tot_incomefish' => $data['fishing_income'],
                'tot_incomeother' => $data['other_income'],
                'tot_allincome' => $data['total_income'],


            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Pekerjaan',  $audit_details);

            DB::commit();

            return redirect()->route('subsistence-allowance-renewal.application-renewal.formdependent', $request->application_id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'fisherman_type_id' => $data['statusNelayanId'],
                'year_become_fisherman' => $data['startYear'],
                'becoming_fisherman_duration' => $data['duration'],
                'working_days_fishing_per_month' => $data['fishDays'],
                'tot_incomefish' => $data['fishing_income'],
                'tot_incomeother' => $data['other_income'],
                'tot_allincome' => $data['total_income'],

            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Pekerjaan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    public function storeDependent(Request $request)
    {
        $user = User::find(Auth::id());
        // Retrieve all request data
        $data = $request->all();

        DB::beginTransaction();

        try {

            // Find existing record by application_id
            $subApplication= SubApplication::where('id',  $request->application_id)->first();

            $subApplication->tot_child = $data['tot_child'];
            $subApplication->tot_otherchild = $data['child_other'];
            $subApplication->tot_allchild = $data['total_allchild'];
            $subApplication->updated_by = $user->id;
            $subApplication->save(); // This will insert a new record

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'tot_child' => $data['tot_child'],
                'tot_otherchild' => $data['child_other'],
                'tot_allchild' => $data['total_allchild'],
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Tanggungan',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.formeducation', $request->application_id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'tot_child' => $data['tot_child'],
                'tot_otherchild' => $data['child_other'],
                'tot_allchild' => $data['total_allchild'],

            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Tanggungan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    public function storeEducation(Request $request)
    {
        $user = User::find(Auth::id());

        DB::beginTransaction();

        try {
            // Find existing record by application_id
            $subApplication= SubApplication::where('id',  $request->application_id)->first();

            $subApplication->is_primary = false;
            $subApplication->is_secondary = false;
            $subApplication->is_uni = false;
            $subApplication->is_notschool = false;

            if($request->education == 'is_primary') $subApplication->is_primary = true;
            if($request->education == 'is_secondary') $subApplication->is_secondary = true;
            if($request->education == 'is_uni') $subApplication->is_uni = true;
            if($request->education == 'no_school') $subApplication->is_notschool = true;
            $subApplication->updated_by = $user->id;

            $subApplication->save(); // This will insert a new record

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'is_primary' =>  $request->has('is_primary') ,
                'is_secondary' => $request->has('is_secondary'),
                'is_uni' => $request->has('is_uni'),
                'is_notschool' => $request->has('is_notschool'),
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Pendidikan',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.formdoc', $request->application_id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'is_primary' =>  $request->has('is_primary') ,
                'is_secondary' => $request->has('is_secondary'),
                'is_uni' => $request->has('is_uni'),
                'is_notschool' => $request->has('is_notschool'),

            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Pendidikan', $audit_details, $e->getMessage());
            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    public function storeDoc(Request $request)
    {
        $user = User::find(Auth::id());
        // Retrieve all request data
        $data = $request->all();
        DB::beginTransaction();

        try {
            $subApplication = SubApplication::find($request->application_id);

            if ($request->hasFile('fileAADK')) {

                $file = $request->file('fileAADK');
                $filename = str_replace(' ', '', $file->getClientOriginalName());
                $path2 = $file->store('public/PermohonanElaunSara/AADK');

                // Cari dokumen sedia ada
                $subDocument = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
                    ->where('title', 'Keputusan AADK')
                    ->first();

                if ($subDocument) {
                    // Jika dokumen wujud, padam fail lama dan update
                    if (Storage::exists($subDocument->file_path)) {
                        Storage::delete($subDocument->file_path);
                    }

                    $subDocument->update([
                        'file_path' => $path2,
                        'file_detail' => $filename,
                        'updated_by' => $user->id,
                    ]);
                } else {
                    // Jika dokumen tiada, simpan dokumen baru

                    $subDocument = new SubsistenceDocuments;

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = 'Keputusan AADK';
                    $subDocument->file_path =  $path2;
                    $subDocument->file_detail = $filename;
                    $subDocument->created_by = $user->id;
                    $subDocument->updated_by = $user->id;

                    $subDocument->save();
                }
            }

            if ($request->hasFile('fileResult')) {

                $file = $request->file('fileResult');
                $filename = str_replace(' ', '', $file->getClientOriginalName());
                $path2 = $file->store('public/PermohonanElaunSara/KWSP');

                // Find the existing document
                $subDocument = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
                    ->where('title', 'Keputusan Surat KWSP')
                    ->first();

                if ($subDocument) {
                    // Delete old file if it exists
                    if (Storage::exists($subDocument->file_path)) {
                        Storage::delete($subDocument->file_path);
                    }

                    // Update only this document
                    $subDocument->update([
                        'file_path' => $path2,
                        'file_detail' => $filename,
                        'updated_by' => $user->id,
                    ]);
                } else {
                    // Jika dokumen tiada, simpan dokumen baru

                    $subDocument = new SubsistenceDocuments();

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = 'Keputusan Surat KWSP';
                    $subDocument->file_path =  $path2;
                    $subDocument->file_detail = $filename;
                    $subDocument->created_by = $user->id;
                    $subDocument->updated_by = $user->id;

                    $subDocument->save();
                }
            }

            //Save Dokumen
            if($request->hasFile('fileAkuan')){

                $file = $request->file('fileAkuan');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;
                $path1 = $request->file('fileAkuan')->store('public/PermohonanElaunSara/AkuanSumpah');

                // Find the existing document
                $subDocument = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
                    ->where('title', 'Akuan Sumpah')
                    ->first();

                if ($subDocument) {
                    // Delete old file if it exists
                    if (Storage::exists($subDocument->file_path)) {
                        Storage::delete($subDocument->file_path);
                    }

                    // Update only this document
                    $subDocument->update([
                        'file_path' => $path1,
                        'file_detail' => $filename,
                        'updated_by' => $user->id,
                    ]);
                } else {

                    $subDocument = new SubsistenceDocuments;

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = 'Akuan Sumpah';
                    $subDocument->file_path =  $path1;
                    $subDocument->file_detail = $filename;
                    $subDocument->created_by = $user->id;
                    $subDocument->updated_by = $user->id;

                    $subDocument->save();
                }

            }

            if ($request->hasFile('fileSupport')) {

                $file = $request->file('fileSupport');
                $filename = str_replace(' ', '', $file->getClientOriginalName());
                $path2 = $file->store('public/PermohonanElaunSara/Sokongan');

                // Find the existing document
                $subDocument = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
                    ->where('title', 'Surat Sokongan')
                    ->first();

                if ($subDocument) {
                    // Delete old file if it exists
                    if (Storage::exists($subDocument->file_path)) {
                        Storage::delete($subDocument->file_path);
                    }

                    // Update only this document
                    $subDocument->update([
                        'file_path' => $path2,
                        'file_detail' => $filename,
                        'updated_by' => $user->id,
                    ]);
                } else {
                    // Jika dokumen tiada, simpan dokumen baru

                    $subDocument = new SubsistenceDocuments;

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = 'Surat Sokongan';
                    $subDocument->file_path =  $path2;
                    $subDocument->file_detail = $filename;
                    $subDocument->created_by = $user->id;
                    $subDocument->updated_by = $user->id;

                    $subDocument->save();
                }
            }

            if ($request->hasFile('fileBank')) {

                $file = $request->file('fileBank');
                $filename = str_replace(' ', '', $file->getClientOriginalName());
                $path2 = $file->store('public/PermohonanElaunSara/PenyataBank');

                // Find the existing document
                $subDocument = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
                    ->where('title', 'Salinan Penyata Bank')
                    ->first();

                if ($subDocument) {
                    // Delete old file if it exists
                    if (Storage::exists($subDocument->file_path)) {
                        Storage::delete($subDocument->file_path);
                    }

                    // Update only this document
                    $subDocument->update([
                        'file_path' => $path2,
                        'file_detail' => $filename,
                        'updated_by' => $user->id,
                    ]);
                } else {
                    // Jika dokumen tiada, simpan dokumen baru

                    $subDocument = new SubsistenceDocuments;

                    $subDocument->subsistence_application_id =  $subApplication->id;
                    $subDocument->title = 'Salinan Penyata Bank';
                    $subDocument->file_path =  $path2;
                    $subDocument->file_detail = $filename;
                    $subDocument->created_by = $user->id;
                    $subDocument->updated_by = $user->id;

                    $subDocument->save();
                }
            }

            $audit_details = json_encode([
                'id' =>  $request->application_id,

                 // First Document Upload
                 'document1_name' => 'Keputusan AADK',
                 'document1_path' =>'public/PermohonanElaunSara/AADK',

                 // Second Document Upload
                 'document2_name' =>'Keputusan Surat KWSP',
                 'document2_path' =>'public/PermohonanElaunSara/KWSP',

                 // Third Document Upload
                 'document3_name' =>'Surat Sokongan',
                 'document3_path' =>'public/PermohonanElaunSara/Sokongan',

                 // Four Document Upload
                 'document4_name' =>'Salinan Penyata Bank',
                 'document4_path' =>'public/PermohonanElaunSara/PenyataBank',

                 'uploaded_at' => now()->toDateTimeString(),


            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Dokumen',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.formdeclaration', $request->application_id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $request->application_id,

                 // First Document Upload
                 'document1_name' => 'Keputusan AADK',
                 'document1_path' =>'public/PermohonanElaunSara/AADK',

                 // Second Document Upload
                 'document2_name' =>'Keputusan Surat KWSP',
                 'document2_path' =>'public/PermohonanElaunSara/KWSP',

                 // Third Document Upload
                 'document3_name' =>'Surat Sokongan',
                 'document3_path' =>'public/PermohonanElaunSara/Sokongan',

                 // Four Document Upload
                 'document4_name' =>'Salinan Penyata Bank',
                 'document4_path' =>'public/PermohonanElaunSara/PenyataBank',

                 'uploaded_at' => now()->toDateTimeString(),

            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Dokumen', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }

    public function storeDeclaration(Request $request)
    {
        $user = User::find(Auth::id());
        // Retrieve all request data
        $data = $request->all();


        DB::beginTransaction();

        try {

            // Find existing record by application_id
            $subApplication= SubApplication::where('id',  $request->application_id)->first();
            $subApplication->declaration = 1;

            // if($request->confirmation == "Setuju"){
            //     $subApplication->declaration = 1;
            // }
            // else if($request->confirmation == "Tidak Setuju"){
            //     $subApplication->declaration= 0;
            // }

            // if ($request->input('action') === 'save') {
            //     $subApplication->sub_application_status = 'Permohonan Disimpan';
            // }

            if ($request->input('action') === 'send'){
                $subApplication->entity_id = $user->entity_id;
                if($subApplication->submitted_at == null){
                    $subApplication->submitted_at = Carbon::now()->toDateTimeString();
                }
                if($subApplication->reference_number == null){
                    $runningNumberInt = (SerialNumber::lockForUpdate()->max('running_number') ?? 0) + 1;
                    $runningNumber = str_pad($runningNumberInt, 7, '0', STR_PAD_LEFT);
                    $subApplication->registration_no = $runningNumber;
                    // $refNum = new ReferenceNumber();
                    // $subApplication->reference_number = $refNum->generateReferenceNumber($request->user()->id);
                    $appRunningNumber = new SerialNumber;
                    $appRunningNumber->application_id =  $user->id;
                    $appRunningNumber->prefix = '';
                    $appRunningNumber->running_number = $runningNumberInt;
                    $appRunningNumber->suffix = '';
                    $appRunningNumber->created_by = $user->id;
                    $appRunningNumber->updated_by = $user->id;
                    $appRunningNumber->save();
                }
                $subApplication->sub_application_status = 'Permohonan Dihantar';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $subApplication->id;
                $subAuditLog->status = 'Permohonan Dihantar';
                $subAuditLog->remark = '';
                $subAuditLog->created_by = $user->id;
                $subAuditLog->save();
            }
            else if ($request->input('action') === 'send_again'){
                $subApplication->sub_application_status = 'Permohonan Dihantar Semula';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $subApplication->id;
                $subAuditLog->status = 'Permohonan Dihantar Semula';
                $subAuditLog->remark = '-';
                $subAuditLog->created_by = $user->id;
                $subAuditLog->save();
            }
            else if ($request->input('action') === 'send_appeal'){
                $subApplication->sub_application_status = 'Permohonan Rayuan Dihantar';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $subApplication->id;
                $subAuditLog->status = 'Permohonan Rayuan Dihantar';
                $subAuditLog->remark = '-';
                $subAuditLog->created_by = $user->id;
                $subAuditLog->save();
            }

            $subApplication->updated_by = $user->id;
            $subApplication->save(); // This will insert a new record
            
            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'is_declaration' =>   $subApplication->is_declaration,
                'sub_application_status' =>   $subApplication->sub_application_status,
            ]);

            Audit::log('Permohonan embaharuan ESH  Nelayan', 'Simpan Maklumat Pengisytiharan',  $audit_details);

            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.application-renewal.index')->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([
                'id' =>  $request->application_id,
                'is_declaration' =>   $subApplication->is_declaration ,
                'sub_application_status' =>   $subApplication->sub_application_status,
            ]);

            Audit::log('Permohonan Pembaharuan ESH Nelayan', 'Simpan Maklumat Pengisytiharan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }
    }


    public function showformdetails($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();


        return view('app.subsistence_allowance_renewal.kru.showform', [
            'subApplication' => $subApplication,
            'bank' => Helper::getCodeMastersByType('bank'),
            'states' => Helper::getCodeMastersByType('state'),

		]);
    }

    public function showformwork($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.kru.showformwork', [
            'subApplication' => $subApplication,

		]);
    }

    public function showformdependent($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.kru.showformdependent', [
            'subApplication' => $subApplication,
		]);
    }

    public function showformeducation($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.kru.showformeducation', [
             'subApplication' => $subApplication,
		]);
    }

    public function showformdoc($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        $documentADK = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Keputusan AADK')->latest()->first();


        $documentKWSP = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Keputusan Surat KWSP')->latest()->first();


        $documentSupport = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Surat Sokongan')->latest()->first();

        $documentBank = SubsistenceDocuments::where('subsistence_application_id', $subApplication->id)
        ->where('title','Salinan Penyata Bank')->latest()->first();

        return view('app.subsistence_allowance_renewal.kru.showformdoc', [
             'subApplication' => $subApplication,
              'documentADK' => $documentADK,
             'documentKWSP' => $documentKWSP,
             'documentSupport' => $documentSupport,
             'documentBank' => $documentBank,
		]);
    }

    public function showformdeclaration($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.kru.showformdeclaration', [
           'subApplication' => $subApplication,
		]);
    }

    public function downloadDocApp(Request $request, string $id)
    {
        //$request->user()->isAuthorize('export-user');

        // $auditLog = new AuditLog();
        // $auditLog->log('kru01CetakanKad', 'print', json_encode(['file_type' => 'PDF']));

        $application = SubApplication::find($id);
        // $data['appKru'] = $selectedKru;
        $data['app'] = $application;
        // $data['vessel'] = Vessel::find($data['app']->vessel_id);

        $pdf = Pdf::loadView('app.subsistence_allowance_renewal.kru.applicationpdf', $data);
        $pdf->setPaper('A4', 'potrait');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('doc'.'_'.$data['app']->registration_no.'.pdf');
    }
}









