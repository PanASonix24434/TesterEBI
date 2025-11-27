<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_vessel;
use App\Models\Vessel;
use App\Models\darat_document;
use App\Models\PindahMilikOwnershipTransfer;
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
    protected $applicationTypeCode = '01'; // PP-PM-01-B

    protected $appealRemark = ['304-2', '309-2', '316-2'];

    protected $appealBack = ['314'];

    public function index(Request $request)
    {
        $userId = auth()->id();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $negativeFeedback = ['301-1', '304-1'];
        $draftFeedback = ['0'];
        $appealFeedback = ['304-2', '316-2', '309-2'];

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pemohon.index', compact(
            'applications',
            'draftFeedback',
            'negativeFeedback',
            'appealFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        // Get user's vessels
        $vessels = Vessel::where('user_id', $user->id)
            ->where('is_active', 1)
            ->get();

        $userDetail = ProfileUsers::where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        // Get state and district names for current user
        $stateName = $userDetail && $userDetail->state
            ? CodeMaster::where('id', $userDetail->state)->value('name')
            : '';

        $districtName = $userDetail && $userDetail->district
            ? CodeMaster::where('id', $userDetail->district)->value('name')
            : '';

        // If 'new' parameter is present, delete old draft records to start fresh
        if (request()->has('new')) {
            darat_application_temp::where('user_id', $user->id)
                ->where('status', 'draft')
                ->delete();
        }

        // Get temp data if exists
        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);
        $documentsTemp = $formTemp['tab5_documents'] ?? [];

        return view('app.NelayanDarat.pindahMilik.pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'stateName',
            'districtName',
            'states',
            'vessels',
            'documentsTemp'
        ));
    }

    public function status(Request $request, $id)
    {
        $application = darat_application::with(['pindahMilikOwnership', 'applicationStatus', 'applicationType'])
            ->findOrFail($id);

        $user = $application->user;
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pemohon.status', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'applicationLogs'
        ));
    }

    public function negativeFeedback(Request $request, $id)
    {
        $application = darat_application::with(['pindahMilikOwnership'])->findOrFail($id);
        $user = $application->user;
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $this->applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $bumiStatus = ['BUMIPUTERA', 'BUKAN BUMIPUTERA'];

        $vessels = Vessel::where('user_id', $user->id)
            ->where('is_active', 1)
            ->get();

        $userDetail = ProfileUsers::where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);
        $documentsTemp = $formTemp['tab5_documents'] ?? [];

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['301-1']);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.pindahMilik.pemohon.negativeFeedback', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'states',
            'bumiStatus',
            'vessels',
            'documentsTemp',
            'applicationLogs'
        ));
    }

    public function appealFeedback(Request $request, $id)
    {
        $application = darat_application::with(['pindahMilikOwnership'])->findOrFail($id);
        $user = $application->user;
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->appealRemark);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.pindahMilik.pemohon.appealFeedback', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'applicationLogs'
        ));
    }

    // TAB STORE METHODS

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            // Get or create temp record
            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            if (!$temp) {
                $temp = darat_application_temp::create([
                    'user_id' => $userId,
                    'status' => 'draft',
                    'form_data' => json_encode([]),
                    'created_by' => $userId,
                ]);
            }

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Tab 1: Application Info - per SDS PP-PM-01-01-01
            $formData['tab1_application_info'] = [
                'vessel_id' => $request->input('vessel_id'),
                'zone' => $request->input('zone'),
                'new_owner_ic' => $request->input('new_owner_ic'),
                'transfer_reason' => $request->input('transfer_reason'),
            ];

            $temp->update([
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tab 1 data saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeTab2(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Tab 2: Original Owner Info
            $formData['tab2_old_owner'] = [
                'old_owner_name' => $request->input('old_owner_name'),
                'old_owner_ic' => $request->input('old_owner_ic'),
                'old_owner_address' => $request->input('old_owner_address'),
                'old_owner_phone' => $request->input('old_owner_phone'),
                'old_owner_email' => $request->input('old_owner_email'),
            ];

            $temp->update([
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tab 2 data saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeTab3(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Tab 3: Vessel Info
            $formData['tab3_vessel'] = [
                'vessel_id' => $request->input('vessel_id'),
                'vessel_no_pendaftaran' => $request->input('vessel_no_pendaftaran'),
                'vessel_nama' => $request->input('vessel_nama'),
                'vessel_zone' => $request->input('vessel_zone'),
                'vessel_kategori' => $request->input('vessel_kategori'),
                'old_ssd_no' => $request->input('old_ssd_no'),
                'old_ssd_tarikh_luput' => $request->input('old_ssd_tarikh_luput'),
            ];

            $temp->update([
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tab 3 data saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeTab4(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Tab 4: New Owner Info
            $formData['tab4_new_owner'] = [
                'new_owner_name' => $request->input('new_owner_name'),
                'new_owner_ic' => $request->input('new_owner_ic'),
                'new_owner_address' => $request->input('new_owner_address'),
                'new_owner_phone' => $request->input('new_owner_phone'),
                'new_owner_email' => $request->input('new_owner_email'),
                'new_owner_status' => $request->input('new_owner_status'), // BUMIPUTERA / BUKAN BUMIPUTERA
            ];

            $temp->update([
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tab 4 data saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeTab5(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            // Get or create temp record
            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            if (!$temp) {
                $temp = darat_application_temp::create([
                    'user_id' => $userId,
                    'status' => 'draft',
                    'form_data' => '{}',
                    'created_by' => $userId,
                ]);
            }

            $formData = json_decode($temp->form_data ?? '{}', true);
            $existingDocs = $formData['tab5_documents'] ?? [];

            // =================== VALIDATION ===================
            // Only require documents if they haven't been uploaded yet
            $doc1Exists = collect($existingDocs)->contains('title', 'Salinan Kad Pendaftaran Nelayan');
            $doc2Exists = collect($existingDocs)->contains('title', 'Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat)');
            $doc3Exists = collect($existingDocs)->contains('title', 'Dokumen Pelepasan daripada Agensi Kewangan');

            $rules = [
                'kad_pendaftaran_nelayan' => ($doc1Exists ? 'nullable' : 'required') . '|file|max:5120|mimes:jpg,jpeg,png,pdf',
                'dokumen_pendaftaran_syarikat' => ($doc2Exists ? 'nullable' : 'required') . '|file|max:5120|mimes:jpg,jpeg,png,pdf',
                'dokumen_pelepasan_agensi' => ($doc3Exists ? 'nullable' : 'required') . '|file|max:5120|mimes:jpg,jpeg,png,pdf',
                'dokumen_akuan_doktor' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
                'dokumen_pengesahan_bekerja' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
                'dokumen_tambahan' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
            ];

            $request->validate($rules, [
                'kad_pendaftaran_nelayan.required' => 'Sila muat naik Salinan Kad Pendaftaran Nelayan.',
                'kad_pendaftaran_nelayan.max' => 'Saiz maksimum fail ialah 5MB.',
                'dokumen_pendaftaran_syarikat.required' => 'Sila muat naik Dokumen Pendaftaran Syarikat.',
                'dokumen_pendaftaran_syarikat.max' => 'Saiz maksimum fail ialah 5MB.',
                'dokumen_pelepasan_agensi.required' => 'Sila muat naik Dokumen Pelepasan daripada Agensi Kewangan.',
                'dokumen_pelepasan_agensi.max' => 'Saiz maksimum fail ialah 5MB.',
            ]);

            // =================== PREPARE DOCUMENTS ===================
            // Start with existing documents
            $documents = $existingDocs;

            // Remove document from array by title helper function
            $removeDoc = function($title) use (&$documents) {
                $documents = collect($documents)->reject(function($doc) use ($title) {
                    return $doc['title'] === $title;
                })->values()->toArray();
            };

            // Document 1: Kad Pendaftaran Nelayan
            if ($request->hasFile('kad_pendaftaran_nelayan') && $request->file('kad_pendaftaran_nelayan')->isValid()) {
                $removeDoc('Salinan Kad Pendaftaran Nelayan');

                $path = $request->file('kad_pendaftaran_nelayan')->storeAs(
                    'documents/pindahMilik',
                    time() . '_kad_pendaftaran_' . $request->file('kad_pendaftaran_nelayan')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Salinan Kad Pendaftaran Nelayan',
                    'file_path' => $path,
                    'type' => 'required',
                ];
            }

            // Document 2: Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat)
            if ($request->hasFile('dokumen_pendaftaran_syarikat') && $request->file('dokumen_pendaftaran_syarikat')->isValid()) {
                $removeDoc('Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat)');

                $path = $request->file('dokumen_pendaftaran_syarikat')->storeAs(
                    'documents/pindahMilik',
                    time() . '_pendaftaran_syarikat_' . $request->file('dokumen_pendaftaran_syarikat')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat)',
                    'file_path' => $path,
                    'type' => 'required',
                ];
            }

            // Document 3: Dokumen Pelepasan Agensi Kewangan
            if ($request->hasFile('dokumen_pelepasan_agensi') && $request->file('dokumen_pelepasan_agensi')->isValid()) {
                $removeDoc('Dokumen Pelepasan daripada Agensi Kewangan');

                $path = $request->file('dokumen_pelepasan_agensi')->storeAs(
                    'documents/pindahMilik',
                    time() . '_pelepasan_agensi_' . $request->file('dokumen_pelepasan_agensi')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Dokumen Pelepasan daripada Agensi Kewangan',
                    'file_path' => $path,
                    'type' => 'required',
                ];
            }

            // Document 4: Dokumen Akuan Doktor (Optional)
            if ($request->hasFile('dokumen_akuan_doktor') && $request->file('dokumen_akuan_doktor')->isValid()) {
                $removeDoc('Dokumen Akuan Doktor Hospital / Klinik Kerajaan bagi Mengesahkan Nelayan tidak Berupaya lagi untuk Mengoperasikan Vesel (bagi pemilik yang jatuh sakit)');

                $path = $request->file('dokumen_akuan_doktor')->storeAs(
                    'documents/pindahMilik',
                    time() . '_akuan_doktor_' . $request->file('dokumen_akuan_doktor')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Dokumen Akuan Doktor Hospital / Klinik Kerajaan bagi Mengesahkan Nelayan tidak Berupaya lagi untuk Mengoperasikan Vesel (bagi pemilik yang jatuh sakit)',
                    'file_path' => $path,
                    'type' => 'optional',
                ];
            }

            // Document 5: Dokumen Pengesahan Bekerja Sendiri (Optional)
            if ($request->hasFile('dokumen_pengesahan_bekerja') && $request->file('dokumen_pengesahan_bekerja')->isValid()) {
                $removeDoc('Dokumen Pengesahan Bekerja Sendiri / Keluar Industri (bagi pemilik yang tidak lagi berminat mengoperasikan vesel)');

                $path = $request->file('dokumen_pengesahan_bekerja')->storeAs(
                    'documents/pindahMilik',
                    time() . '_pengesahan_bekerja_' . $request->file('dokumen_pengesahan_bekerja')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Dokumen Pengesahan Bekerja Sendiri / Keluar Industri (bagi pemilik yang tidak lagi berminat mengoperasikan vesel)',
                    'file_path' => $path,
                    'type' => 'optional',
                ];
            }

            // Document 6: Dokumen Tambahan (Optional)
            if ($request->hasFile('dokumen_tambahan') && $request->file('dokumen_tambahan')->isValid()) {
                $removeDoc('Dokumen Tambahan');

                $path = $request->file('dokumen_tambahan')->storeAs(
                    'documents/pindahMilik',
                    time() . '_dokumen_tambahan_' . $request->file('dokumen_tambahan')->getClientOriginalName(),
                    'public'
                );

                $documents[] = [
                    'application_type' => $this->applicationTypeCode,
                    'title' => 'Dokumen Tambahan',
                    'file_path' => $path,
                    'type' => 'optional',
                ];
            }

            // Save keterangan for dokumen tambahan
            if ($request->filled('keterangan_dokumen')) {
                $formData['keterangan_dokumen'] = $request->input('keterangan_dokumen');
            }

            $formData['tab5_documents'] = $documents;

            $temp->update([
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berjaya dimuat naik',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeTab6(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Tab 6: Declaration
            $formData['tab6_declaration'] = [
                'declaration_accepted' => $request->input('declaration_accepted') ? true : false,
                'declaration_date' => now()->toDateString(),
            ];

            // Now submit the entire application
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '301')
                ->value('id');

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode)
                ->value('id');

            // Generate unique reference number
            do {
                $noRujukan = strtoupper(Str::random(6));
            } while (darat_application::where('no_rujukan', $noRujukan)->exists());

            // Create application
            $application = darat_application::create([
                'user_id' => $userId,
                'application_type_id' => $applicationTypeId,
                'application_status_id' => $statusId,
                'no_rujukan' => $noRujukan,
                'is_active' => 1,
                'created_by' => $userId,
            ]);

            // Create ownership transfer record
            $tab1 = $formData['tab1_application_info'] ?? [];
            $tab2 = $formData['tab2_old_owner'] ?? [];
            $tab3 = $formData['tab3_vessel'] ?? [];
            $tab4 = $formData['tab4_new_owner'] ?? [];

            // Get vessel information
            $vessel = null;
            if (!empty($tab1['vessel_id'])) {
                $vessel = Vessel::find($tab1['vessel_id']);
            }

            // Get new owner information
            $newOwner = null;
            $newOwnerProfile = null;
            if (!empty($tab1['new_owner_ic'])) {
                $newOwnerProfile = ProfileUsers::where('icno', $tab1['new_owner_ic'])->where('is_active', 1)->latest()->first();
                if ($newOwnerProfile) {
                    $newOwner = User::find($newOwnerProfile->user_id);
                }
            }

            // Get current user info
            $currentUser = Auth::user();
            $currentUserProfile = ProfileUsers::where('user_id', $currentUser->id)->where('is_active', 1)->latest()->first();

            PindahMilikOwnershipTransfer::create([
                'application_id' => $application->id,
                'old_owner_id' => $userId,
                'old_owner_name' => strtoupper($currentUser->name ?? ''),
                'old_owner_ic' => $currentUserProfile->icno ?? null,
                'old_owner_address' => $currentUserProfile->address ?? null,
                'old_owner_phone' => $currentUserProfile->phone ?? null,
                'old_owner_email' => $currentUser->email ?? null,
                'new_owner_name' => $newOwner ? strtoupper($newOwner->name) : null,
                'new_owner_ic' => $tab1['new_owner_ic'] ?? null,
                'new_owner_address' => $newOwnerProfile->address ?? null,
                'new_owner_phone' => $newOwnerProfile->phone ?? null,
                'new_owner_email' => $newOwner->email ?? null,
                'new_owner_status' => null, // Will be determined by workflow
                'vessel_id' => $tab1['vessel_id'] ?? null,
                'vessel_no_pendaftaran' => $vessel->no_pendaftaran ?? null,
                'vessel_nama' => $vessel->vessel_no ?? null,
                'vessel_zone' => $tab1['zone'] ?? $vessel->zone ?? $vessel->zon ?? null,
                'vessel_kategori' => $vessel->kategori_vessel ?? null,
                'old_ssd_no' => $vessel->no_pendaftaran ?? null,
                'old_ssd_tarikh_luput' => $vessel->license_end ?? null,
                'transfer_reason' => $tab1['transfer_reason'] ?? null,
                'transfer_details' => null,
                'transfer_date' => null,
                'transfer_amount' => null,
                'requires_hebahan' => false, // Will be determined during workflow
                'is_active' => 1,
                'created_by' => $userId,
            ]);

            // Save documents
            if (!empty($formData['tab5_documents'])) {
                foreach ($formData['tab5_documents'] as $doc) {
                    darat_document::create([
                        'user_id' => $userId,
                        'application_id' => $application->id,
                        'title' => $doc['title'],
                        'file_path' => $doc['file_path'],
                        'application_type' => 'pindah_milik',
                        'is_active' => true,
                        'created_by' => $userId,
                    ]);
                }
            }

            // Create application log
            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => $userId,
                'is_active' => true,
                'remarks' => 'Permohonan Pindah Milik telah dihantar',
            ]);

            // Update temp status
            $temp->update([
                'application_id' => $application->id,
                'status' => 'pending',
                'form_data' => json_encode($formData),
                'updated_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berjaya dihantar',
                'redirect' => route('pindahMilik.permohonan-01.index'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error submitting application: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function submitNegativeFeedback(Request $request)
    {
        DB::beginTransaction();

        try {
            $applicationId = $request->input('application_id');
            $userId = auth()->id();

            $application = darat_application::findOrFail($applicationId);

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '305')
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
                'remarks' => 'Permohonan dikemaskini selepas maklum balas negatif',
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.permohonan-01.index')
                ->with('success', 'Permohonan berjaya dikemaskini');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function storeAppeal(Request $request)
    {
        DB::beginTransaction();

        try {
            $applicationId = $request->input('application_id');
            $appealReason = $request->input('appeal_reason');
            $userId = auth()->id();

            $application = darat_application::findOrFail($applicationId);

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '314')
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'is_appeal' => true,
                'updated_by' => $userId,
            ]);

            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => $userId,
                'is_active' => true,
                'remarks' => 'Rayuan: ' . $appealReason,
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.permohonan-01.index')
                ->with('success', 'Rayuan berjaya dihantar');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    // HELPER METHODS

    public function viewTempDocument(Request $request)
    {
        try {
            $filePath = $request->query('path');

            if (!Storage::disk('public')->exists($filePath)) {
                abort(404, 'File not found');
            }

            $file = Storage::disk('public')->get($filePath);
            $mimeType = Storage::disk('public')->mimeType($filePath);

            return response($file, 200)->header('Content-Type', $mimeType);
        } catch (\Exception $e) {
            abort(500, 'Error retrieving file');
        }
    }

    public function getVesselInfo($vessel_id)
    {
        try {
            $vessel = Vessel::findOrFail($vessel_id);

            // Format license expiry date
            $licenseExpiry = $vessel->license_end
                ? \Carbon\Carbon::parse($vessel->license_end)->format('d/m/Y')
                : '';

            // Get base/pangkalan name
            $pangkalanName = $vessel->pangkalan ?? '';

            // Get user's equipment list
            $equipmentList = DB::table('darat_user_equipments')
                ->where('user_id', $vessel->user_id)
                ->where('is_active', 1)
                ->select('name', 'quantity')
                ->get()
                ->toArray();

            return response()->json([
                'success' => true,
                'vessel' => [
                    'id' => $vessel->id,
                    'no_pendaftaran' => $vessel->no_pendaftaran ?? '',
                    'vessel_no' => $vessel->vessel_no ?? '',
                    'zone' => $vessel->zone ?? $vessel->zon ?? '',
                    'license_expiry' => $licenseExpiry,
                    'original_base' => $pangkalanName,
                    'vessel_age' => '', // Not available in this table
                    'grt' => $vessel->grt ?? '',
                    'kategori_vessel' => $vessel->kategori_vessel ?? '',
                    'bil_enjin' => $vessel->bil_enjin ?? '',
                ],
                'equipment' => $equipmentList,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Vessel not found: ' . $e->getMessage(),
            ], 404);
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
        $jetties = DB::table('darat_jetties')
            ->where('district_id', $district_id)
            ->where('is_active', 1)
            ->pluck('name', 'id');

        return response()->json($jetties);
    }

    public function getRivers($district_id)
    {
        $rivers = DB::table('darat_rivers')
            ->where('district_id', $district_id)
            ->where('is_active', 1)
            ->pluck('name', 'id');

        return response()->json($rivers);
    }

    public function getNewOwnerInfo(Request $request)
    {
        try {
            $ic = $request->input('ic');

            // Find user profile by IC number (IC is in profile_users table, not users table)
            $userDetail = ProfileUsers::where('icno', $ic)
                ->where('is_active', 1)
                ->first();

            if (!$userDetail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak dijumpai. Sila pastikan No. IC adalah betul.',
                ], 404);
            }

            // Get the user from the profile
            $user = User::find($userDetail->user_id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak dijumpai.',
                ], 404);
            }

            // Get state and district names
            $stateName = $userDetail->state
                ? CodeMaster::where('id', $userDetail->state)->value('name')
                : '';

            $districtName = $userDetail->district
                ? CodeMaster::where('id', $userDetail->district)->value('name')
                : '';

            // Combine address fields
            $address = trim(implode(', ', array_filter([
                $userDetail->address1 ?? '',
                $userDetail->address2 ?? '',
                $userDetail->address3 ?? ''
            ])));

            // Extract birthdate from IC (format: YYMMDD)
            $birthdate = '';
            if ($userDetail->icno && strlen($userDetail->icno) >= 6) {
                try {
                    $birthdate = \Carbon\Carbon::createFromFormat('ymd', substr($userDetail->icno, 0, 6))->format('d/m/Y');
                } catch (\Exception $e) {
                    $birthdate = '';
                }
            }

            return response()->json([
                'success' => true,
                'owner' => [
                    'name' => strtoupper($user->name ?? ''),
                    'icno' => $userDetail->icno ?? '',
                    'birthdate' => $birthdate,
                    'address' => $address,
                    'postcode' => $userDetail->poskod ?? '',
                    'city' => $userDetail->address3 ?? '',
                    'country' => 'MALAYSIA',
                    'state' => $stateName,
                    'district' => $districtName,
                    'warganegara' => 'MALAYSIA',
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat mendapatkan maklumat pemilik: ' . $e->getMessage(),
            ], 500);
        }
    }
}
