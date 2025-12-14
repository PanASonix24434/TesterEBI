<?php
namespace App\Http\Controllers\NelayanDarat\pindahPangkalan;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_equipment_list;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use App\Models\NelayanDarat\state_office_mapping;
use App\Models\ProfileUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class permohonanController extends Controller
{
    protected $applicationTypeCode = '3';

    protected $appealRemark = ['304-2', '309-2', '316-2'];

    protected $appealBack = ['314'];

    public function index(Request $request)
    {

        $userId = auth()->id();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->where('application_type_id', $applicationTypeId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $negativeFeedback = ['301-1', '304-1'];

        $draftFeedback = ['0'];

        $appealFeedback = ['304-2', '316-2', '309-2']; // Get the results

        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $roleName = $user->roles()->pluck('name')->first();

        // Get the segments of the URL path
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);

        // Combine the first two segments to create the URL path you want to compare with the slug
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // Fetch the row based on your condition (e.g., `url`)
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Return the view with the necessary data
        return view('app.NelayanDarat.pindahPangkalan.pemohon.index', compact('applications', 'draftFeedback', 'negativeFeedback', 'appealFeedback', 'applicationType', 'moduleName', 'roleName'));
    }

    public function create()
    {
        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);

        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')->pluck('name', 'id');

        $hullTypes = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $jetties = Jetty::where('is_active', true)->pluck('name', 'id');

        $rivers = River::where('is_active', true)->pluck('name', 'id');

        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();

        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');

        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $jettyData = $formTemp['tab3_jetty_info'] ?? [];

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        return view('app.NelayanDarat.pindahPangkalan.pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',

            'aidAgencies',
            'hullTypes',

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'jettyData',

        ));
    }

    public function negativeFeedback(Request $request, $id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);

        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')->pluck('name', 'id');

        $hullTypes = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $jetties = Jetty::where('is_active', true)->pluck('name', 'id');

        $rivers = River::where('is_active', true)->pluck('name', 'id');

        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();

        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');

        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $jettyData = $formTemp['tab3_jetty_info'] ?? [];

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $jenisPindah = $formTemp['tab3_jetty_info']['jenis_pindah'] ?? [];

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['301-1']);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.pindahPangkalan.pemohon.negative', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',

            'aidAgencies',
            'hullTypes',

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'jettyData',
            'districts',
            'jenisPindah',
            'applicationLogs',
            'application'
        ));
    }

    public function negativeFeedbackDocument(Request $request, $id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);

        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')->pluck('name', 'id');

        $hullTypes = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $jetties = Jetty::where('is_active', true)->pluck('name', 'id');

        $rivers = River::where('is_active', true)->pluck('name', 'id');

        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();

        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');

        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $jettyData = $formTemp['tab3_jetty_info'] ?? [];

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $jenisPindah = $formTemp['tab3_jetty_info']['jenis_pindah'] ?? [];

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['301-1']);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.pindahPangkalan.pemohon.negativeFeedbackDocument', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',

            'aidAgencies',
            'hullTypes',

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'jettyData',
            'districts',
            'jenisPindah',
            'applicationLogs',
            'application'
        ));
    }

    public function create2()
    {
        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);

        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')->pluck('name', 'id');

        $hullTypes = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $jetties = Jetty::where('is_active', true)->pluck('name', 'id');

        $rivers = River::where('is_active', true)->pluck('name', 'id');

        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();

        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');

        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $jettyData = $formTemp['tab3_jetty_info'] ?? [];

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        return view('app.NelayanDarat.pindahPangkalan.pemohon.create2', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',

            'aidAgencies',
            'hullTypes',

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'jettyData',
            'districts'
        ));
    }

    public function appealFeedback($id)
    {
        $application = darat_application::with('fetchApplicationLog', 'applicationStatus')->findOrFail($id);
        $user        = $application->user->load('fishermanInfo.aidAgencies'); // Load related info here

        $roleName        = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $jetty = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vessel = darat_vessel::where('user_id', $user->id)->where('is_active', true)->latest()->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['316-2', '304-2']);
            })
            ->latest()
            ->first();

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        return view('app.NelayanDarat.pindahPangkalan.pemohon.appeal', compact(
            'application',
            'user',
            'roleName',
            'segment1',
            'segment2',
            'currentUrlPath',
            'moduleName',
            'jetty',
            'vessel',
            'applicationLogs',
            'userDetail',
            'applicationType'
        ));
    }

    public function storeAppeal(Request $request)
    {
        DB::beginTransaction();

        try {

            $applicationID = $request->query('applicationID');

            $application = darat_application::findOrFail($applicationID);

            $userId = $application->user_id;
            $now    = now()->toDateTimeString();

            // Validate user input from Blade
            $request->validate([
                'appeal_text'       => 'required|string|max:1000',
                'appeal_attachment' => 'nullable|file|max:5120',
            ], [
                'appeal_text.required' => 'Sila nyatakan alasan rayuan.',
                '*.file'               => 'Fail tidak sah atau melebihi had saiz.',
            ]);

            $status = 'pending';

            // Get or create temp
            $temp = darat_application_temp::firstOrCreate(
                ['user_id' => $userId, 'status' => $status],
                ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
            );

            $data          = json_decode($temp->form_data, true) ?? [];
            $documentsData = $data['tab6_document'] ?? [];

            if ($request->hasFile('appeal_attachment')) {
                $file         = $request->file('appeal_attachment');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension    = $file->getClientOriginalExtension();
                $finalName    = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                $path         = $file->storeAs('documents', $finalName, 'public');

                $documentsData[] = [
                    'application_type' => $this->applicationTypeCode ?? 'default',
                    'title'            => 'Dokumen Sokongan Rayuan',
                    'file_path'        => $path,
                    'original_name'    => $finalName,
                    'uploaded_at'      => now()->toDateTimeString(),
                    'type'             => 'optional',
                ];
            }

            $data['tab6_document'] = $documentsData;
            $temp->form_data       = json_encode($data);
            $temp->updated_by      = $userId;
            $temp->save();

            // Update temp to link to application
            darat_application_temp::where('user_id', $userId)
                ->where('status', 'pending')
                ->latest()
                ->update([
                    'application_id' => $applicationID,
                    'updated_by'     => $userId,
                ]);

            // $currentStatusCode = CodeMaster::where('id', $application->application_status_id)->value('code');

            // $statusId = CodeMaster::where('type', 'application_status')->where('code', '314')->value('id');

            // $application->update([
            //     'application_status_id' => $statusId,
            //     'updated_by'            => auth()->id(),
            // ]);

            // darat_application_log::create([
            //     'application_id' => $applicationID,
            //     'application_status_id' => $statusId,
            //     'remarks' => $request->appeal_text,
            //     'created_by' => $userId,
            // ]);

            $currentStatusCode = CodeMaster::where('id', $application->application_status_id)->value('code');

            // Define conditional target code based on current status
            $targetCode = ($currentStatusCode === '309-2') ? '317' : '314';

            // Fetch the ID of that target code
            $statusId = CodeMaster::where('type', 'application_status')->where('code', $targetCode)->value('id');

            // Update application
            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            // Log the update
            darat_application_log::create([
                'application_id'        => $applicationID,
                'application_status_id' => $statusId,
                'remarks'               => $request->appeal_text,
                'created_by'            => $userId,
            ]);

            DB::commit();

            return redirect()->route('pindahPangkalan.permohonan-03.index')->with('success', 'Rayuan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab3(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'jenis_pindah' => 'required|string|in:LUAR,DALAM',
                'state_id'     => $request->jenis_pindah === 'LUAR' ? 'required|string' : 'nullable|string',
                'district_id'  => 'required|string',
                'jetty_id'     => 'required|string',
                'river_id'     => 'required|string',
            ]);

            $applicationID = $request->query('applicationID');
            $userId        = auth()->id();
            $status        = $applicationID ? 'pending' : 'draft';

            // =================== PREPARE TAB3 DATA ===================
            $tab3Data = [
                'jenis_pindah' => $request->jenis_pindah,
                'state_id'     => $request->state_id,
                'district_id'  => $request->district_id,
                'jetty_id'     => $request->jetty_id,
                'river_id'     => $request->river_id,
            ];

            // =================== NEGATIVE FLOW (UPDATE) ===================
            if ($applicationID) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Rekod sementara tidak dijumpai.');
                }

                $existingData                    = json_decode($temp->form_data ?? '{}', true) ?? [];
                $existingData['tab3_jetty_info'] = $tab3Data;

                $temp->form_data  = json_encode($existingData);
                $temp->status     = 'pending';
                $temp->updated_by = $userId;
                $temp->save();
            }

            // =================== POSITIVE FLOW (CREATE NEW) ===================
            else {
                $temp = darat_application_temp::firstOrNew([
                    'user_id'        => $userId,
                    'status'         => $status,
                    'application_id' => null,
                ]);

                if (! $temp->exists) {
                    $temp->form_data  = '{}';
                    $temp->created_by = $userId;
                }

                $existingData                    = json_decode($temp->form_data ?? '{}', true) ?? [];
                $existingData['tab3_jetty_info'] = $tab3Data;

                $temp->form_data  = json_encode($existingData);
                $temp->updated_by = $userId;
                $temp->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Maklumat berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab6(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'new_base_letter' => 'required|file|max:5120',
                'old_base_letter' => 'required|file|max:5120',
            ], [
                'new_base_letter.required' => 'Sila muat naik surat sokongan pangkalan baharu.',
                'new_base_letter.file'     => 'Fail surat sokongan pangkalan baharu mestilah dalam format fail yang sah.',
                'new_base_letter.max'      => 'Saiz maksimum fail surat sokongan pangkalan baharu ialah 5MB.',

                'old_base_letter.required' => 'Sila muat naik surat sokongan pangkalan lama.',
                'old_base_letter.file'     => 'Fail surat sokongan pangkalan lama mestilah dalam format fail yang sah.',
                'old_base_letter.max'      => 'Saiz maksimum fail surat sokongan pangkalan lama ialah 5MB.',

                // fallback generic message if any other required field fails
                'required'                 => 'Sila isi ruangan yang diperlukan dan bertanda (*).',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->query('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // =================== PREPARE DOCUMENTS ===================
            $documents = [];

            // New Base Letter
            if ($request->hasFile('new_base_letter') && $request->file('new_base_letter')->isValid()) {
                $path = $request->file('new_base_letter')->storeAs(
                    'documents',
                    time() . '_surat_baharu_' . $request->file('new_base_letter')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title'            => 'Surat Pengesahan Pangkalan Baharu',
                    'file_path'        => $path,
                    'type'             => 'required',
                ];
            }

            // Old Base Letter
            if ($request->hasFile('old_base_letter') && $request->file('old_base_letter')->isValid()) {
                $path = $request->file('old_base_letter')->storeAs(
                    'documents',
                    time() . '_surat_asal_' . $request->file('old_base_letter')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title'            => 'Surat Pengesahan Pangkalan Asal',
                    'file_path'        => $path,
                    'type'             => 'required',
                ];
            }

            // =================== NEGATIVE FLOW ===================
            if ($applicationID) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Rekod sementara tidak dijumpai.');
                }

                $existingData = json_decode($temp->form_data ?? '{}', true) ?? [];

                // Update or replace tab6_document data
                $existingData['tab6_document'] = $documents;

                $temp->form_data  = json_encode($existingData);
                $temp->status     = 'pending';
                $temp->updated_by = $userId;
                $temp->save();
            }

            // =================== POSITIVE FLOW ===================
            else {
                $temp = darat_application_temp::firstOrNew([
                    'user_id'        => $userId,
                    'status'         => $status,
                    'application_id' => null,
                ]);

                if (! $temp->exists) {
                    $temp->form_data  = '{}';
                    $temp->created_by = $userId;
                }

                $existingData                  = json_decode($temp->form_data ?? '{}', true) ?? [];
                $existingData['tab6_document'] = $documents;

                $temp->form_data  = json_encode($existingData);
                $temp->updated_by = $userId;
                $temp->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $applicationID = $request->query('applicationID');

            // $application = darat_application::findOrFail($applicationID);

            $applicationType = $request->query('applicationType');
            $userId          = auth()->id();

            $code = '301';

            if (filled($applicationID)) {
                $application       = darat_application::findOrFail($applicationID);
                $currentStatusCode = Codemaster::where('id', $application->application_status_id)->value('code');

                if ($currentStatusCode == '305-1') {
                    $code = '305';
                }
            }

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $code)
                ->value('id');

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode)
                ->value('id');

            $status = $applicationID ? 'pending' : 'draft';

            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', $status)
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);
            $tab3     = $formData['tab3_jetty_info'] ?? [];

            $stateId    = $tab3['state_id'] ?? null;
            $districtId = $tab3['district_id'] ?? null;
            $entityId   = null;

            // ====================== Handle LUAR only ======================
            if (strtoupper($applicationType) === 'LUAR') {
                $mapping = state_office_mapping::where('state_id', $stateId)
                    ->where('district_id', $districtId)
                    ->first();

                if (! $mapping) {
                    return redirect()->back()->with('error', 'Daerah tidak berdaftar dengan mana-mana pejabat.');
                }

                $entityId = $mapping->office_id;
            }

            // ======================= NEGATIVE FLOW =========================
            if ($applicationID) {
                $application = darat_application::findOrFail($applicationID);

                $applicationUpdateData = [
                    'application_status_id' => $statusId,
                    'updated_by'            => $userId,
                ];

                // Only update entity_id for LUAR
                if ($entityId !== null) {
                    $applicationUpdateData['new_entity_id'] = $entityId;
                }

                $temp->update([
                    'updated_by' => $userId,
                ]);

                $application->update($applicationUpdateData);

                darat_application_log::create([
                    'application_id'        => $application->id,
                    'application_status_id' => $statusId,
                    'created_by'            => $userId,
                    'is_active'             => true,
                    'remarks'               => 'Permohonan Telah Dikemaskini',
                ]);

                DB::commit();

                return redirect()->route('pindahPangkalan.permohonan-03.index')
                    ->with('success', 'Permohonan berjaya dikemaskini.');
            }

            // ======================= POSITIVE FLOW =========================

            do {
                $noRujukan = strtoupper(Str::random(6));
            } while (darat_application::where('no_rujukan', $noRujukan)->exists());

            $applicationData = [
                'user_id'               => $userId,
                'application_type_id'   => $applicationTypeId,
                'application_status_id' => $statusId,
                'no_rujukan'            => $noRujukan,
                'is_approved'           => false,
                'is_active'             => true,
                'created_by'            => $userId,
                'updated_by'            => $userId,
            ];

            // Only set entity for LUAR
            if ($entityId !== null) {
                $applicationData['new_entity_id'] = $entityId;
            }

            $application = darat_application::create($applicationData);

            $temp->update([
                'application_id' => $application->id,
                'status'         => 'pending',
                'updated_by'     => $userId,
            ]);

            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => $userId,
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()->route('pindahPangkalan.permohonan-03.index')
                ->with('success', 'Permohonan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function getDistricts($state_id)
    {
        $districts = CodeMaster::where('type', 'district')
            ->where('parent_id', $state_id)
            ->pluck('name', 'id');

        return response()->json($districts);
    }

    public function getJetties($district_id)
    {
        $jetties = Jetty::where('district_id', $district_id)->pluck('name', 'id');
        return response()->json($jetties);
    }
    public function getRivers($district_id)
    {
        $rivers = River::where('district_id', $district_id)->pluck('name', 'id');
        return response()->json($rivers);
    }

    // new ===============================================================================================================

    public function viewTempDocument(Request $request)
    {
        $title  = $request->query('title');
        $userId = auth()->id();

        if (empty($title)) {
            abort(400, 'Parameter title diperlukan.');
        }

        $temp = darat_application_temp::where('user_id', $userId)
            ->whereIn('status', ['draft', 'pending'])
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData  = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        $doc = collect($documents)->firstWhere('title', $title);

        if (! $doc || empty($doc['file_path'])) {
            abort(404, 'Dokumen tidak dijumpai.');
        }

        $filePath = ltrim($doc['file_path'], '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while ($chunk = fread($stream, 1024 * 1024)) {
                echo $chunk;
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    public function viewEquipment(Request $request)
    {

        $equipmentId = $request->query('id');

        $equipment = darat_user_equipment::findOrFail($equipmentId);
        $filePath  = $equipment->file_path;

        if (empty($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filePath, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while (! feof($stream)) {
                echo fread($stream, 1024 * 1024); // 1MB chunks
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }
    // new ===============================================================================================================
}
