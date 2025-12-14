<?php
namespace App\Http\Controllers\NelayanDarat\lesenTahunan;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_approved;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_document;
use App\Models\darat_equipment_list;
use App\Models\darat_fault_record;
use App\Models\darat_payment_receipt;
use App\Models\darat_temporary_pin;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_inspection;
use App\Models\ProfileUsers;
use App\Models\User;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\NelayanDarat\nelayan_darat_card;
use App\Models\NelayanDarat\nelayan_darat_licenses;

class cetakLesenController extends Controller
{

    protected $applicationTypeCode = '2';

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['207'];
        $negativeFeedback = [''];
        $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->whereIn('application_status_id', $statusIds)
            ->whereHas('applicationType', function ($query) {
                $query->where('code', $this->applicationTypeCode);
            })
            ->whereHas('user', function ($query) {
                $query->where('entity_id', auth()->user()->entity_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.lesenTahunan.pegawai.7_cetakLesen.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create($id)
    {
        $application = darat_application::findOrFail($id);
        $user        = $application->user->load('fishermanInfo.aidAgencies'); // Load related info here

        $roleName        = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $jetty = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vessel = darat_vessel::where('user_id', $user->id)->where('is_active', true)->latest()->first();

        $faultRecord = darat_fault_record::where('user_id', $user->id)->where('is_active', true)->orderBy('fault_date', 'desc')->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $mainEquipment = collect($equipmentList)
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentList)
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'TAMBAHAN')
            ->values()
            ->all();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentTemp = $formData['tab4_equipment_info'] ?? [];

        $vesselTemp = $formData['tab5_vessel_info'] ?? [];

        $documents = $formData['tab6_document'] ?? [];

        $mainTempt = collect($equipmentTemp)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalTempt = collect($equipmentTemp)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $inspectionOff = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        $fishermanInfoOff = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $aidAgencyOff     = $user->fishermanInfo?->aidAgencies ?? collect();
        $jettyOff         = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentOff  = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();
        $vesselOff     = darat_vessel::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $documentOff   = darat_document::where('user_id', $user->id)->where('application_type', $this->applicationTypeCode)->where('is_active', 1)->get();
        $vesselInfoOff = darat_vessel::with(['hull', 'engine'])
            ->where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();
        $inspection = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $latestApplicationId = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->value('application_id');

        $latestEquipmentGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->where('application_id', $latestApplicationId)
            ->get();

        $equipmentGrouped = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('application_id')
            ->sortKeysDesc()
            ->slice(1);

        $receipt = darat_payment_receipt::where('application_id', $application->id)
            ->where('is_active', false)->first();

        $receiptItems = $receipt ? $receipt->items : collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;
        $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

        $landings = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

        $kaedahSungai = CodeMaster::where('type', 'kaedah_sungai')
            ->pluck('name');

        return view('app.NelayanDarat.lesenTahunan.pegawai.7_cetakLesen.create', compact(
            'application',
            'roleName',
            'applicationType',
            'moduleName',
            'userDetail',
            'applicationLogs',
            'faultRecord',
            'jetty',

            'equipmentList',
            'mainEquipment',
            'additionalEquipments',

            'inspection',
            'equipmentGrouped',
            'latestEquipmentGroup',

            'fishermanInfoOff',
            'aidAgencyOff',
            'jettyOff',
            'equipmentOff',
            'vesselOff',

            'documentOff',
            'receipt',
            'receiptItems',

            'vesselHullEngine',
            'hull',
            'engine',
            'vessel',
            'documents',
            'additionalTempt',
            'mainTempt',
            'equipmentTemp',
            'vesselTemp',
            'landings',
            'kaedahSungai'

        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);

            $user = $application->user;

            $request->validate([
                'pin_number' => [
                    'required',
                    'string',
                    'max:255',
                    'exists:darat_temporary_pins,pin_number,deleted_at,NULL',
                ],
                'no_ssd'     => [
                    'required',
                    'string',
                    'max:255',
                    'unique:darat_application_approveds,ssd_number',
                ],
            ], [
                'no_ssd.unique'     => 'No. SSD telah digunakan.', // custom error message
                'no_ssd.required'   => 'No. SSD diperlukan.',
                'pin_number.exists' => 'No. Pin tidak sah atau sudah digunakan.',
            ]);

            $temp = darat_application_temp::where('application_id', $application->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            $equipmentGroup = $formData['tab4_equipment_info'] ?? [];

            foreach ($equipmentGroup as $equipment) {
                darat_user_equipment::create([
                    'user_id'        => $user->id,
                    'application_id' => $application->id,
                    'name'           => $equipment['name'] ?? null,
                    'quantity'       => $equipment['quantity'] ?? null,
                    'type'           => $equipment['type'] ?? null,
                    'condition'      => $equipment['condition'] ?? null,
                    'file_path'      => $equipment['file_path'] ?? null,
                    'is_approved'    => true, // or false if pending
                    'is_active'      => true,
                    'created_by'     => auth()->id(),
                    'updated_by'     => auth()->id(),
                ]);
            }

            // $fishermanInfo = $formData['tab2_fisherman_info'] ?? [];

            // // Create or update fisherman info and get the record
            // $fishermanRecord = darat_user_fisherman_info::updateOrCreate(
            //     ['user_id' => $user->id],
            //     [
            //         'year_become_fisherman'             => $fishermanInfo['year_become_fisherman'] ?? null,
            //         'becoming_fisherman_duration'       => $fishermanInfo['becoming_fisherman_duration'] ?? null,
            //         'working_days_fishing_per_month'    => $fishermanInfo['working_days_fishing_per_month'] ?? null,
            //         'estimated_income_yearly_fishing'   => $fishermanInfo['estimated_income_yearly_fishing'] ?? null,
            //         'estimated_income_other_job'        => $fishermanInfo['estimated_income_other_job'] ?? null,
            //         'days_working_other_job_per_month'  => $fishermanInfo['days_working_other_job_per_month'] ?? null,
            //         'receive_pension'                   => $fishermanInfo['receive_pension'] ?? null,
            //         'receive_financial_aid'             => $fishermanInfo['receive_financial_aid'] ?? null,
            //         'epf_contributor'                   => $fishermanInfo['epf_contributor'] ?? null,
            //         'type'                              => 'approved',
            //         'created_by'                        => auth()->id(),
            //         'updated_by'                        => auth()->id(),
            //         'is_active'                         => true,
            //     ]
            // );

            // // Use the ID from the above result
            // if (!empty($fishermanInfo['financial_aid_agency']) && is_array($fishermanInfo['financial_aid_agency'])) {
            //     foreach ($fishermanInfo['financial_aid_agency'] as $agencyName) {
            //         darat_help_agency_fisherman::create([
            //             'fisherman_info_id' => $fishermanRecord->id,
            //             'agency_name'       => $agencyName,
            //             'created_by'        => auth()->id(),
            //         ]);
            //     }
            // }

            // $jettyInfo = $formData['tab3_jetty_info'] ?? null;

            // if ($jettyInfo) {
            //     darat_base_jetties::updateOrCreate(
            //         [
            //             'user_id' => $user->id,
            //             'jetty_name' => $jettyInfo['jetty_name'] ?? null,
            //         ],
            //         [
            //             'state'      => $jettyInfo['state'] ?? null,
            //             'district'   => $jettyInfo['district'] ?? null,
            //             'river'      => $jettyInfo['river'] ?? null,
            //             'is_active'  => true,
            //             'created_by' => auth()->id(),
            //             'updated_by' => auth()->id(),
            //         ]
            //     );
            // }

            $documents = $formData['tab6_document'] ?? [];

            if (! empty($documents) && is_array($documents)) {
                foreach ($documents as $doc) {
                    // Skip if file_path is empty
                    if (empty($doc['file_path'])) {
                        continue;
                    }

                    darat_document::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'title'   => $doc['title'] ?? 'Dokumen', // Unique condition
                        ],
                        [
                            'file_path'        => $doc['file_path'],
                            'application_type' => $doc['application_type'] ?? $this->applicationTypeCode,
                            'description'      => $doc['type'] ?? null,
                            'is_active'        => true,
                            'is_approved'      => true,
                            'created_by'       => auth()->id(),
                            'updated_by'       => auth()->id(),
                        ]
                    );
                }
            }

            // ======================

            // Retrieve vessel inspection data from darat_vessel_inspection table
            $inspection = darat_vessel_inspection::where('application_id', $application->id)->first();

            // if ($inspection && !empty($inspection->vessel_id)) {
            //     // Create or update the main hull record
            //     $hull = darat_vessel_hull::updateOrCreate(
            //         ['vessel_id' => $inspection->vessel_id],
            //         [
            //             'vessel_id'                   => $inspection->vessel_id,
            //             'hull_type'                   => $inspection->hull_type,
            //             'drilled'                     => $inspection->drilled,
            //             'brightly_painted'            => $inspection->brightly_painted,
            //             'vessel_registration_remarks' => $inspection->vessel_registration_remarks,
            //             'length'                      => $inspection->length,
            //             'width'                       => $inspection->width,
            //             'depth'                       => $inspection->depth,
            //             'overall_image_path'          => $inspection->overall_image_path,
            //             'is_active'                   => true,
            //             'is_approved'                 => true,
            //             'created_by'                  => auth()->id(),
            //             'updated_by'                  => auth()->id(),
            //         ]
            //     );

            //     // Create a hull history snapshot
            //     darat_vessel_hull_history::create([
            //         'vessel_hull_id'               => $hull->id,
            //         'hull_type'                    => $hull->hull_type,
            //         'drilled'                      => $hull->drilled,
            //         'brightly_painted'             => $hull->brightly_painted,
            //         'vessel_registration_remarks' => $hull->vessel_registration_remarks,
            //         'length'                       => $hull->length,
            //         'width'                        => $hull->width,
            //         'depth'                        => $hull->depth,
            //         'overall_image_path'           => $hull->overall_image_path,
            //         // 'right_side_image_path'     => removed
            //         'is_active'                    => $hull->is_active,
            //         'is_approved'                  => $hull->is_approved,
            //         'created_by'                   => auth()->id(),
            //         'updated_by'                   => auth()->id(),
            //     ]);
            // }

            // if ($inspection && !empty($inspection->engine_number)) {
            //     // 1. Create or update the main engine record
            //     $engine = darat_vessel_engine::updateOrCreate(
            //         ['engine_number' => $inspection->engine_number],
            //         [
            //             'vessel_id'                  => $inspection->vessel_id,
            //             'engine_model'               => $inspection->engine_model,
            //             'engine_brand'               => $inspection->engine_brand,
            //             'horsepower'                 => $inspection->horsepower,
            //             'engine_number'              => $inspection->engine_number,
            //             'engine_image_path'          => $inspection->engine_image_path,
            //             'engine_number_image_path'   => $inspection->engine_number_image_path,
            //             'is_active'                  => true,
            //             'is_approved'                => true,
            //             'created_by'                 => auth()->id(),
            //             'updated_by'                 => auth()->id(),
            //         ]
            //     );

            //     // 2. Create the history record (snapshot)
            //     darat_vessel_engine_history::create([
            //         'vessel_engine_id'            => $engine->id,
            //         'engine_model'                => $engine->engine_model,
            //         'engine_brand'                => $engine->engine_brand,
            //         'engine_number'               => $engine->engine_number,
            //         'engine_image_path'           => $engine->engine_image_path,
            //         'engine_number_image_path'    => $engine->engine_number_image_path,
            //         'horsepower'                  => $engine->horsepower,
            //         'is_active'                   => $engine->is_active,
            //         'is_approved'                 => $engine->is_approved,
            //         'created_by'                  => auth()->id(),
            //         'updated_by'                  => auth()->id(),
            //     ]);
            // }

            // ======================

            $statusCode = '208';
            $statusId   = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            $validMonths = 6;
            $approvedAt  = now();
            $expiredAt   = $approvedAt->copy()->addMonths($validMonths);

            darat_application_approved::create([
                'application_id'        => $application->id,
                'ssd_number'    => $request->no_ssd,
                'approved_by'           => auth()->id(),
                'approved_at'           => $approvedAt,
                'valid_duration_months' => $validMonths,
                'expired_at'            => $expiredAt,
                'is_active'             => true,
                'created_by'            => auth()->id(),
            ]);

            darat_temporary_pin::where('pin_number', $request->pin_number)
                ->whereNull('deleted_at')
                ->update(['deleted_at' => now()]);

            darat_application_temp::where('application_id', $application->id)
                ->update(['status' => 'approved']);

            DB::commit();

            return redirect()->route('lesenTahunan.cetakLesen-02.index')
                ->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

     public function print(Request $request)
    {
        // 1) Base application
        $applicationId = $request->query('applicationId');
        $application   = darat_application::findOrFail($applicationId);

        $userId = $application->user_id;

        // 2) Applicant (user) and relations
        $applicant = $application->user->load('fishermanInfo.aidAgencies');

        // 3) Latest active profile
        $activeProfile = ProfileUsers::where('user_id', $applicant->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        // 4) Latest active jetty (we don't need its 'state' relation now)
        $activeJetty = darat_base_jetties::with(['district', 'jetty', 'river'])
            ->where('user_id', $applicant->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        // ---- Resolve state via codemaster (type = 'state') ----
        $stateName = null;
        if ($activeJetty && $activeJetty->state_id) {
            $stateMaster = CodeMaster::where('type', 'state')
                ->where('id', $activeJetty->state_id)
                ->first();

            // adjust field below (->name) to your codemaster column that holds the display name
            $stateName = $stateMaster?->name;
        }

        // ---- Map state name -> filename, then to URL ----
        $stateLogoMap = [
            'Johor'                            => 'Jata_Johor.png',
            'Kedah'                            => 'Jata_Kedah.png',
            'Kelantan'                         => 'Jata_Kelantan.png',
            'Melaka'                           => 'Jata_Melaka.png',
            'Negeri Sembilan'                  => 'Jata_Negeri_Sembilan.png',
            'Pahang'                           => 'Jata_Pahang.png',
            'Perak'                            => 'Jata_Perak.png',
            'Perlis'                           => 'Jata_Perlis.png',
            'Pulau Pinang'                     => 'Jata_Pulau_Pinang.png',
            'Sabah'                            => 'Jata_Sabah.png',
            'Selangor'                         => 'Jata_Selangor.png',
            'Sarawak'                          => 'Jata_Sarawak.png',
            'Terengganu'                       => 'Jata_Terengganu.png',
            'Wilayah Persekutuan Kuala Lumpur' => 'Jata_Wilayah.png',
            'Wilayah Persekutuan Labuan'       => 'Jata_Wilayah.png',
            'Wilayah Persekutuan Putrajaya'    => 'Jata_Wilayah.png',
        ];

        $logoFilename = $stateName ? ($stateLogoMap[$stateName] ?? null) : null;
        $stateLogoUrl = $logoFilename ? asset("assets/images/Jata_Negeri/{$logoFilename}") : null;

        // 5) Equipments (latest group split by type)
        $latestApplicationId = darat_user_equipment::where('user_id', $applicant->id)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->value('application_id');

        $latestEquipmentGroup = darat_user_equipment::where('user_id', $applicant->id)
            ->where('is_active', 1)
            ->where('application_id', $latestApplicationId)
            ->get();

        $mainEquipment        = $latestEquipmentGroup->where('type', 'UTAMA')->first();
        $additionalEquipments = $latestEquipmentGroup->where('type', 'TAMBAHAN');

        // 6) Vessel / Engine
        $latestVessel   = darat_vessel::where('user_id', $applicant->id)->latest()->first();
        $userVesselInfo = User::with(['hull', 'engine'])->find($applicant->id);
        $vesselHull     = $userVesselInfo->hull ?? null;
        $vesselEngine   = $userVesselInfo->engine ?? null;

        // 7) Latest active inspection
        $latestInspection = darat_vessel_inspection::where('user_id', $applicant->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        // 8) Idempotent creation (LICENSE ONLY) + read existing card (NO creation)
        $latestCard    = null;
        $latestLicense = null;

        DB::transaction(function () use ($request, $application, &$latestCard, &$latestLicense) {

            // LICENSE: reuse if already created for this application, else create
            $license = nelayan_darat_licenses::where('application_id', $application->id)
                ->lockForUpdate()
                ->first();

            if (! $license) {
                $license = nelayan_darat_licenses::create([
                    'application_id' => $application->id,
                    'status'         => nelayan_darat_licenses::STATUS_ACTIVE,
                    'status_reason'  => 'Approved and issued',
                    'ssd_number'     => $request->input('ssd_number'), // SSD serial from form
                    'created_by'     => auth()->id(),
                    'updated_by'     => auth()->id(),
                ]);
            } else {
                // Optional: update SSD number if user re-submits a different one
                if ($request->filled('ssd_number') && $license->ssd_number !== $request->input('ssd_number')) {
                    $license->update([
                        'ssd_number' => $request->input('ssd_number'),
                        'updated_by' => auth()->id(),
                    ]);
                }
            }

            // CARD: READ ONLY (no creation)
            $latestCard = nelayan_darat_card::where('application_id', $application->id)
                ->lockForUpdate()
                ->first();

            // expose to outer scope for the view
            $latestLicense = $license;
        });

        // 9) (Optional) Still okay to fetch latest explicitly (read-only)
        $latestCard ??= nelayan_darat_card::where('application_id', $application->id)
            ->where('is_active', true)
            ->orderByDesc('issued_at')
            ->first();

        $latestLicense ??= nelayan_darat_licenses::where('application_id', $application->id)
            ->where('is_active', true)
            ->orderByDesc('issued_at')
            ->first();

        // 10) Render
        return view('app.NelayanDarat.lesenNelayanDarat', compact(
            'application',
            'applicant',
            'activeProfile',
            'activeJetty',
            'mainEquipment',
            'additionalEquipments',
            'latestVessel',
            'vesselHull',
            'vesselEngine',
            'latestInspection',
            'latestCard', // may be null if never created
            'latestLicense',
            'stateLogoUrl'
        ));
    }

    public function semakPin(Request $request, $id)
    {
        // Trim the pin_number to remove spaces
        $pinNumber = trim($request->input('pin_number'));

        // Validate PIN input
        $request->merge(['pin_number' => $pinNumber]);
        $request->validate([
            'pin_number' => 'required|string|max:80',
        ]);

        // Find Application
        $application = darat_application::findOrFail($id);

        // Check if PIN exists
        $temporaryPinExists = darat_temporary_pin::where([
            ['application_id', $application->id],
            ['pin_number', $pinNumber], // Use trimmed PIN
        ])->exists();

        // Return JSON response
        return response()->json([
            'success' => $temporaryPinExists,
            'message' => $temporaryPinExists ? 'No. Pin Sepadan!' : 'No. Pin Tidak Sah Atau Tidak Sama.',
        ], $temporaryPinExists ? 200 : 400);
    }

    // new---------------------------------------------------------------------------------------------------

    public function viewFaultRecord(Request $request)
    {
        $recordId = $request->query('id');

        // Get the fault record
        $record = darat_fault_record::where('id', $recordId)
            ->where('is_active', true)
            ->first();

        if (! $record || empty($record->document_path)) {
            abort(404, 'Dokumen kes tidak dijumpai.');
        }

        $filePath = ltrim($record->document_path, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = File::mimeType($fullPath);
        $fileName = basename($fullPath);

        // Prevent output buffering from corrupting the stream
        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length'      => filesize($fullPath),
        ]);
    }

    public function viewInspection(Request $request)
    {
        $inspectionId = $request->query('id');
        $field        = $request->query('field');

        if (! $inspectionId || ! $field) {
            abort(400, 'Parameter tidak lengkap.');
        }

        $inspection = darat_vessel_inspection::findOrFail($inspectionId);
        $filePath   = ltrim($inspection->{$field}, '/');

        if (! $filePath || ! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = Storage::disk('public')->mimeType($filePath);
        $filename = basename($filePath);

        if (ob_get_level()) {
            ob_end_clean(); // Prevent buffer corruption
        }

        return new StreamedResponse(function () use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Length'      => filesize($fullPath),
        ]);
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
                echo fread($stream, 1024 * 1024); // Stream in 1MB chunks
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

    public function viewTempDocument(Request $request)
    {
        $applicationId = $request->query('application_id');
        $index         = $request->query('index');

        if (! is_numeric($index) || $index < 0) {
            abort(400, 'Index tidak sah.');
        }

        $temp = darat_application_temp::where('application_id', $applicationId)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData  = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        if (! isset($documents[$index]) || empty($documents[$index]['file_path'])) {
            abort(404, 'Dokumen tidak dijumpai.');
        }

        $filePath = ltrim($documents[$index]['file_path'], '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while (! feof($stream)) {
                echo fread($stream, 1024 * 1024); // Stream in 1MB chunks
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

    // new---------------------------------------------------------------------------------------------------

}
