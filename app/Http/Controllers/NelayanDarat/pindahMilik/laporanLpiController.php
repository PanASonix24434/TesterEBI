<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_vessel;
use App\Models\darat_vessel_engine;
use App\Models\darat_vessel_hull;
use App\Models\darat_vessel_inspection;
use App\Models\darat_inspection_equipment;
use App\Models\darat_equipment_list;
use App\Models\darat_user_equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class laporanLpiController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications with inspection scheduled
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '303'); // Inspection scheduled
            })
            ->orderBy('inspection_date', 'asc')
            ->get();

        $positiveFeedback = ['303'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.3_laporanLpi.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create(Request $request, $id)
    {
        $application = darat_application::with(['user', 'pindahMilikOwnership', 'applicationStatus'])
            ->findOrFail($id);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Get vessel data
        $vessel = darat_vessel::where('id', $application->pindahMilikOwnership->vessel_id)->first();
        $hull = darat_vessel_hull::where('user_id', $application->user_id)->latest()->first();
        $engine = darat_vessel_engine::where('user_id', $application->user_id)->latest()->first();

        // Get equipment list
        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        // Get existing user equipment
        $userEquipment = darat_user_equipment::where('user_id', $application->user_id)
            ->where('is_active', 1)
            ->get();

        // Get existing inspection if any
        $inspection = darat_vessel_inspection::where('application_id', $application->id)->first();

        // Engine brands
        $engineBrands = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $hullTypes = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.3_laporanLpi.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'vessel',
            'hull',
            'engine',
            'equipmentList',
            'userEquipment',
            'inspection',
            'engineBrands',
            'hullTypes',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            // Main inspection submission - mark as completed
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '306') // Inspection completed
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by' => $userId,
            ]);

            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => $userId,
                'is_active' => true,
                'remarks' => 'Laporan pemeriksaan LPI telah dilengkapkan',
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.laporanLpi-01.index')
                ->with('success', 'Laporan LPI berjaya disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function storeMaklumatVesel(Request $request, $id)
    {
        $request->validate([
            'panjang' => 'nullable|numeric',
            'lebar' => 'nullable|numeric',
            'dalam' => 'nullable|numeric',
            'tan_kasar' => 'nullable|numeric',
            'tan_bersih' => 'nullable|numeric',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            // Update or create vessel inspection record
            $inspection = darat_vessel_inspection::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'user_id' => $application->user_id,
                    'vessel_length' => $request->input('panjang'),
                    'vessel_width' => $request->input('lebar'),
                    'vessel_depth' => $request->input('dalam'),
                    'gross_tonnage' => $request->input('tan_kasar'),
                    'net_tonnage' => $request->input('tan_bersih'),
                    'inspection_status' => 'IN_PROGRESS',
                    'updated_by' => $userId,
                    'created_by' => $userId,
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Maklumat vesel berjaya disimpan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeMaklumatEnjin(Request $request, $id)
    {
        $request->validate([
            'engine_brand' => 'nullable|string',
            'engine_model' => 'nullable|string',
            'engine_power' => 'nullable|numeric',
            'engine_serial_no' => 'nullable|string',
            'engine_year' => 'nullable|integer',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $inspection = darat_vessel_inspection::where('application_id', $application->id)->first();

            if ($inspection) {
                $inspection->update([
                    'engine_brand' => $request->input('engine_brand'),
                    'engine_model' => $request->input('engine_model'),
                    'engine_power' => $request->input('engine_power'),
                    'engine_serial_no' => $request->input('engine_serial_no'),
                    'engine_year' => $request->input('engine_year'),
                    'updated_by' => $userId,
                ]);
            } else {
                darat_vessel_inspection::create([
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                    'engine_brand' => $request->input('engine_brand'),
                    'engine_model' => $request->input('engine_model'),
                    'engine_power' => $request->input('engine_power'),
                    'engine_serial_no' => $request->input('engine_serial_no'),
                    'engine_year' => $request->input('engine_year'),
                    'inspection_status' => 'IN_PROGRESS',
                    'created_by' => $userId,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Maklumat enjin berjaya disimpan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storePeralatanKeselamatan(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $safetyEquipment = $request->input('safety_equipment', []);

            // Delete existing safety equipment records
            darat_inspection_equipment::where('application_id', $application->id)
                ->where('equipment_type', 'SAFETY')
                ->delete();

            // Create new records
            foreach ($safetyEquipment as $equipmentId) {
                darat_inspection_equipment::create([
                    'application_id' => $application->id,
                    'equipment_id' => $equipmentId,
                    'equipment_type' => 'SAFETY',
                    'is_available' => true,
                    'created_by' => $userId,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Peralatan keselamatan berjaya disimpan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storePeralatanMenangkapIkan(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $fishingEquipment = $request->input('fishing_equipment', []);

            // Delete existing fishing equipment records
            darat_inspection_equipment::where('application_id', $application->id)
                ->where('equipment_type', 'FISHING')
                ->delete();

            // Create new records
            foreach ($fishingEquipment as $equipmentId) {
                darat_inspection_equipment::create([
                    'application_id' => $application->id,
                    'equipment_id' => $equipmentId,
                    'equipment_type' => 'FISHING',
                    'is_available' => true,
                    'created_by' => $userId,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Peralatan menangkap ikan berjaya disimpan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storePengesahanPemeriksaan(Request $request, $id)
    {
        $request->validate([
            'inspection_result' => 'required|in:LULUS,TIDAK LULUS',
            'inspection_remarks' => 'nullable|string',
            'inspector_name' => 'required|string',
            'inspection_photos.*' => 'nullable|image|max:5120', // 5MB max
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $inspection = darat_vessel_inspection::where('application_id', $application->id)->first();

            // Handle photo uploads
            $photosPaths = [];
            if ($request->hasFile('inspection_photos')) {
                foreach ($request->file('inspection_photos') as $photo) {
                    $fileName = time() . '_' . $photo->getClientOriginalName();
                    $filePath = $photo->storeAs('inspections/pindahMilik', $fileName, 'public');
                    $photosPaths[] = $filePath;
                }
            }

            if ($inspection) {
                $existingPhotos = json_decode($inspection->inspection_photos ?? '[]', true);
                $allPhotos = array_merge($existingPhotos, $photosPaths);

                $inspection->update([
                    'inspection_result' => $request->input('inspection_result'),
                    'inspection_remarks' => $request->input('inspection_remarks'),
                    'inspector_name' => $request->input('inspector_name'),
                    'inspection_date' => now(),
                    'inspection_photos' => json_encode($allPhotos),
                    'inspection_status' => 'COMPLETED',
                    'updated_by' => $userId,
                ]);
            } else {
                darat_vessel_inspection::create([
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                    'inspection_result' => $request->input('inspection_result'),
                    'inspection_remarks' => $request->input('inspection_remarks'),
                    'inspector_name' => $request->input('inspector_name'),
                    'inspection_date' => now(),
                    'inspection_photos' => json_encode($photosPaths),
                    'inspection_status' => 'COMPLETED',
                    'created_by' => $userId,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pengesahan pemeriksaan berjaya disimpan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function viewInspection(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $inspection = darat_vessel_inspection::where('application_id', $applicationId)
                ->latest()
                ->first();

            return response()->json([
                'success' => true,
                'inspection' => $inspection,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving inspection data',
            ], 500);
        }
    }

    public function viewEquipment(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $equipment = darat_inspection_equipment::with('equipment')
                ->where('application_id', $applicationId)
                ->get()
                ->groupBy('equipment_type');

            return response()->json([
                'success' => true,
                'safety_equipment' => $equipment->get('SAFETY', collect()),
                'fishing_equipment' => $equipment->get('FISHING', collect()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment data',
            ], 500);
        }
    }
}
