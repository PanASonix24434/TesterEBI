<?php

namespace App\Http\Controllers\PP_SLP\PP_SLP_02;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\SlpLuarNegara\SlpLuarNegaraApplication;
use App\Models\Vessel;
use App\Models\ProfilVessel\Kru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class PermohonanController extends Controller
{
	public function index(Request $request)
	{
		$userId = auth()->id();
		
		// Get status for DISIMPAN (saved but not submitted)
		$statusDisimpan = CodeMaster::where('type', 'application_status')
			->where('code', '0')
			->first();
		$statusDisimpanId = $statusDisimpan ? $statusDisimpan->id : null;

		// Get applications for current user
		$applications = SlpLuarNegaraApplication::with(['user', 'vessel', 'status'])
			->where('user_id', $userId)
			->orderBy('created_at', 'desc')
			->paginate(10);

		return view('app.PP_SLP.PP_SLP_02.pemohon.index', compact(
			'applications',
			'statusDisimpanId'
		));
	}

	public function create()
	{
		$user = Auth::user();
		
		// Get user's vessels
		$vessels = Vessel::where('user_id', $user->id)
			->where('is_active', 1)
			->get();

		// Crew data will be loaded dynamically via AJAX when vessel is selected
		$crewData = [];

		// Get countries from database
		$countries = CodeMaster::where('type', 'country')
			->orderBy('name')
			->get();

		// Get states from database
		$states = CodeMaster::where('type', 'state')
			->orderBy('name')
			->get();

		// Get only districts that have jetties/pangkalan
		$districtsWithJetties = CodeMaster::where('type', 'district')
			->whereHas('jetties')
			->with('state')
			->orderBy('name')
			->get();

		return view('app.PP_SLP.PP_SLP_02.pemohon.create', compact('vessels', 'crewData', 'countries', 'states', 'districtsWithJetties'));
	}

	public function getVesselDetails($id)
	{
		try {
			$vessel = Vessel::findOrFail($id);
			
			// Get vessel equipment
			$equipment = \App\Models\VesselEquipment::where('vessel_id', $id)->get();
			
			// Get crew for this vessel based on vessel registration number
			$crewList = Kru::where('status_kru', 1)
				->where('no_pendaftaran', $vessel->no_pendaftaran)
				->orderBy('nama_kru')
				->get();
			
			$crew = [];
			foreach ($crewList as $kru) {
				$crew[] = [
					'id' => $kru->id,
					'name' => $kru->nama_kru,
					'nationality' => $this->getNationalityName($kru->warganegara),
					'birthdate' => $this->formatBirthdate($kru->no_kp_baru),
					'gender' => $this->getGenderFromIC($kru->no_kp_baru),
					'ic' => $kru->no_kp_baru ?: $kru->no_kp_lama ?: $kru->no_passport,
					'position' => $kru->jawatan,
					'selected' => false
				];
			}
			
			return response()->json([
				'success' => true,
				'vessel' => $vessel,
				'equipment' => $equipment,
				'crew' => $crew
			]);
		} catch (\Exception $e) {
			Log::error('getVesselDetails error', [
				'vessel_id' => $id,
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString()
			]);
			return response()->json([
				'success' => false,
				'message' => $e->getMessage()
			], 500);
		}
	}

	public function store(Request $request)
	{
		// Log incoming request for debugging
		Log::info('SLP Luar Negara store request', [
			'user_id' => auth()->id(),
			'action' => $request->action,
			'all_fields' => $request->all(),
			'has_files' => [
				'tekong_document' => $request->hasFile('tekong_document'),
				'kru_document' => $request->hasFile('kru_document'),
			]
		]);
		
		// Determine validation rules based on action
		$rules = [
			'reason' => 'required|in:Pendaftaran / Melesen,Ubah Suai,Penyelengaraan',
			'vesel' => 'required|exists:vessels,id',
			'negeri_pangkalan_mula' => 'required|exists:code_masters,id',
			'pangkalan_mula' => 'required|string',
			'tarikh_dijangka_tiba' => 'required|date',
			'negeri_pangkalan_akhir' => 'nullable|exists:code_masters,id',
			'daerah_pangkalan_akhir' => 'required|exists:code_masters,id',
			'pangkalan_akhir' => 'required|exists:jetties,id',
			'nombor_siri_permit' => 'nullable|string',
			'pemilik_vesel_syarikat' => 'nullable|string',
			'warganegara' => 'nullable|string',
			'tekong_name' => 'required|string',
			'tekong_passport_ic' => 'required|string',
			'tekong_nationality' => 'required|string',
			'tekong_address1' => 'required|string',
			'tekong_postcode' => 'required|string',
			'tekong_city' => 'required|string',
			'tekong_country' => 'nullable|string',
			'tekong_state' => 'required|exists:code_masters,id',
			'tekong_district' => 'required|exists:code_masters,id',
			'tekong_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
			'bilangan_kru' => 'nullable|integer|min:0|max:20',
			'kru_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
			'crew_name' => 'nullable|array',
			'crew_nationality' => 'nullable|array',
			'crew_birthdate' => 'nullable|array',
			'crew_gender' => 'nullable|array',
			'crew_id' => 'nullable|array',
			'crew_position' => 'nullable|array',
			'crew_selected' => 'nullable|array',
		];

		// If submitting, require acknowledgement
		if ($request->action === 'submit') {
			$rules['perakuan'] = 'required|in:setuju';
		}

		try {
			$validated = $request->validate($rules);
		} catch (\Illuminate\Validation\ValidationException $e) {
			Log::error('SLP Luar Negara validation failed', [
				'errors' => $e->errors(),
				'user_id' => auth()->id()
			]);
			throw $e;
		}

		DB::beginTransaction();
		try {
			// Get or create status
			$statusCode = $request->action === 'submit' ? 'DIHANTAR' : '0';
			$status = CodeMaster::where('type', 'application_status')
				->where('code', $statusCode)
				->first();

			// Prepare crew data
			$crewData = [];
			$selectedCrew = $request->crew_selected ?? [];
			
			if ($request->has('crew_name')) {
				for ($i = 0; $i < count($request->crew_name); $i++) {
					if (!empty($request->crew_name[$i])) {
						$crewData[] = [
							'name' => $request->crew_name[$i],
							'nationality' => $request->crew_nationality[$i] ?? '',
							'birthdate' => $request->crew_birthdate[$i] ?? '',
							'gender' => $request->crew_gender[$i] ?? '',
							'id' => $request->crew_id[$i] ?? '',
							'position' => $request->crew_position[$i] ?? '',
							'selected' => in_array($i, $selectedCrew),
						];
					}
				}
			}

			// Create application
			$application = new SlpLuarNegaraApplication();
			$application->user_id = auth()->id();
			$application->vessel_id = $request->vesel;
			$application->application_type = $request->reason;
			$application->negeri_pangkalan_mula = $request->negeri_pangkalan_mula;
			$application->pangkalan_mula = $request->pangkalan_mula; // Store foreign port name as text
			$application->tarikh_dijangka_tiba = $request->tarikh_dijangka_tiba;
			$application->negeri_pangkalan_akhir = $request->negeri_pangkalan_akhir;
			$application->daerah_pangkalan_akhir = $request->daerah_pangkalan_akhir;
			$application->pangkalan_akhir = $request->pangkalan_akhir;
			$application->nombor_siri_permit = $request->nombor_siri_permit;
			$application->pemilik_vesel_syarikat = $request->pemilik_vesel_syarikat ?: auth()->user()->name;
			$application->warganegara = $request->warganegara ?: 'MALAYSIA';
			$application->tekong_name = $request->tekong_name;
			$application->tekong_passport_ic = $request->tekong_passport_ic;
			$application->tekong_nationality = $request->tekong_nationality;
			$application->tekong_address1 = $request->tekong_address1;
			$application->tekong_address2 = $request->tekong_address2 ?? null;
			$application->tekong_address3 = $request->tekong_address3 ?? null;
			$application->tekong_postcode = $request->tekong_postcode;
			$application->tekong_city = $request->tekong_city;
			$application->tekong_country = $request->tekong_country;
			$application->tekong_state = $request->tekong_state;
			$application->tekong_district = $request->tekong_district;
			
			// Handle file upload for tekong document
			if ($request->hasFile('tekong_document')) {
				$file = $request->file('tekong_document');
				$filename = time() . '_tekong_' . $file->getClientOriginalName();
				$path = $file->storeAs('slp_luar_negara/tekong_documents', $filename, 'public');
				$application->tekong_document_path = $path;
			}
			
			$application->bilangan_kru = $request->bilangan_kru;
			
			// Handle file upload for kru document
			if ($request->hasFile('kru_document')) {
				$file = $request->file('kru_document');
				$filename = time() . '_kru_' . $file->getClientOriginalName();
				$path = $file->storeAs('slp_luar_negara/kru_documents', $filename, 'public');
				$application->kru_document_path = $path;
			}
			$application->perakuan = $request->perakuan ?? null;
			$application->crew_data = json_encode($crewData);
			$application->status_id = $status ? $status->id : null;
			$application->created_by = auth()->id();
			$application->updated_by = auth()->id();
			
			if ($request->action === 'submit') {
				$application->submitted_at = now();
				// Generate reference number - find the highest number for this year
				$year = date('Y');
				$latestRef = SlpLuarNegaraApplication::whereYear('created_at', $year)
					->whereNotNull('reference_number')
					->orderBy('reference_number', 'desc')
					->value('reference_number');
				
				$nextNumber = 1;
				if ($latestRef && preg_match('/SLP-LN-\d{4}-(\d+)$/', $latestRef, $matches)) {
					$nextNumber = intval($matches[1]) + 1;
				}
				
				$application->reference_number = 'SLP-LN-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
				
				// Set initial workflow stage for submitted applications - Route to PPLD/PPT (Stage 2)
				$application->current_stage = 'PPLD_PPT';
				$application->current_assignee_id = null;
			}
			
			$application->save();

			// Save documents if any
			$documentFields = [
				'doc_iuu_fishing' => 'Surat Pengesahan Vesel Bebas Dari Aktiviti IUU Fishing',
				'doc_port_clearance' => 'Port Clearance Pelabuhan Sebelumnya',
				'doc_passport' => 'Pas Pelaut / Pasport Bagi Setiap Kru',
				'doc_additional' => 'Dokumen Tambahan',
				'doc_permit_sijil' => 'Sijil Kelulusan Permit Peralatan Menangkap Ikan',
				'doc_crew_list' => 'Senarai Kru',
				'doc_grt_check' => 'Semakan Dokumen Vesel Lebih Daripada 70 GRT/GT',
			];

			foreach ($documentFields as $fieldKey => $label) {
				if ($request->hasFile($fieldKey)) {
					$file = $request->file($fieldKey);
					$filename = time() . '_' . $fieldKey . '_' . $file->getClientOriginalName();
					$path = $file->storeAs('slp_luar_negara/documents', $filename, 'public');
					
					$document = new \App\Models\SlpLuarNegara\SlpLuarNegaraDocument();
					$document->application_id = $application->id;
					$document->document_type = $fieldKey;
					$document->document_label = $label;
					$document->file_name = $file->getClientOriginalName();
					$document->file_path = $path;
					$document->keterangan = $fieldKey === 'doc_additional' ? $request->doc_additional_remarks : $label;
					$document->uploaded_by = auth()->id();
					$document->save();
				}
			}

			DB::commit();

			$message = $request->action === 'submit' 
				? 'Permohonan berjaya dihantar.' 
				: 'Permohonan berjaya disimpan.';

			return redirect()->route('slp-luar-negara.permohonan.index')
				->with('success', $message);

		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('SLP Luar Negara store error', [
				'user_id' => auth()->id(),
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString()
			]);
			return back()->withInput()
				->with('error', 'Ralat berlaku: ' . $e->getMessage());
		}
	}

	public function show($id)
	{
		$application = SlpLuarNegaraApplication::with([
			'user', 
			'vessel', 
			'status', 
			'tekongState', 
			'tekongDistrict',
			'negeriPangkalanMula',
			'negeriPangkalanAkhir',
			'daerahPangkalanAkhir',
			'pangkalanAkhirJetty'
		])->findOrFail($id);

		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Load vessel equipment and crew data for display
		$equipment = \App\Models\VesselEquipment::where('vessel_id', $application->vessel_id)->get();
		$crewData = $application->crew_data ? json_decode($application->crew_data, true) : [];
		$documents = \App\Models\SlpLuarNegara\SlpLuarNegaraDocument::where('application_id', $application->id)->get();

		return view('app.PP_SLP.PP_SLP_02.pemohon.show', compact('application', 'equipment', 'crewData', 'documents'));
	}

	public function edit($id)
	{
		$user = Auth::user();
		
		$application = SlpLuarNegaraApplication::findOrFail($id);
		
		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Allow editing if:
		// 1. Status is DISIMPAN (draft) OR
		// 2. Current stage is PPLD_PPT (submitted but pegawai hasn't acted yet)
		$statusDisimpan = CodeMaster::where('type', 'application_status')
			->where('code', '0')
			->first();
		
		$canEdit = ($application->status_id === $statusDisimpan->id) || 
		           ($application->current_stage === 'PPLD_PPT');
			
		if (!$canEdit) {
			return redirect()->route('slp-luar-negara.permohonan.show', $id)
				->with('error', 'Permohonan ini tidak boleh diedit kerana sudah dalam proses semakan.');
		}
		
		$vessels = Vessel::where('user_id', $user->id)
			->where('is_active', 1)
			->get();

		// Get countries and states for dropdowns
		$countries = CodeMaster::where('type', 'country')
			->orderBy('name')
			->get();

		$states = CodeMaster::where('type', 'state')
			->orderBy('name')
			->get();

		$districtsWithJetties = CodeMaster::where('type', 'district')
			->whereHas('jetties')
			->with('state')
			->orderBy('name')
			->get();

		// Get crew data for the application's vessel
		$crewData = [];
		if ($application->vessel_id && $application->vessel) {
			$crewData = Kru::where('status_kru', 1)
				->where('no_pendaftaran', $application->vessel->no_pendaftaran)
				->orderBy('nama_kru')
				->get()
				->map(function($kru) use ($application) {
					// Check if this crew was selected in the saved crew_data
					$savedCrewData = $application->crew_data ? json_decode($application->crew_data, true) : [];
					$isSelected = false;
					foreach ($savedCrewData as $savedCrew) {
						if (($savedCrew['id'] ?? '') == $kru->id || ($savedCrew['ic'] ?? '') == ($kru->no_kp_baru ?: $kru->no_kp_lama ?: $kru->no_passport)) {
							$isSelected = true;
							break;
						}
					}
					
					return [
						'id' => $kru->id,
						'name' => $kru->nama_kru,
						'nationality' => $this->getNationalityName($kru->warganegara),
						'birthdate' => $this->formatBirthdate($kru->no_kp_baru),
						'gender' => $this->getGenderFromIC($kru->no_kp_baru),
						'ic' => $kru->no_kp_baru ?: $kru->no_kp_lama ?: $kru->no_passport,
						'position' => $kru->jawatan,
						'selected' => $isSelected
					];
				})->toArray();
		}

		$documents = \App\Models\SlpLuarNegara\SlpLuarNegaraDocument::where('application_id', $application->id)->get();

		return view('app.PP_SLP.PP_SLP_02.pemohon.edit', compact('application', 'vessels', 'countries', 'states', 'districtsWithJetties', 'crewData', 'documents'));
	}

	public function update(Request $request, $id)
	{
		$application = SlpLuarNegaraApplication::findOrFail($id);
		
		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Log incoming request for debugging
		Log::info('SLP Luar Negara update request', [
			'user_id' => auth()->id(),
			'action' => $request->action,
			'id' => $id
		]);

		// Same validation rules as store
		$rules = [
			'reason' => 'required|in:Pendaftaran / Melesen,Ubah Suai,Penyelengaraan',
			'vesel' => 'required|exists:vessels,id',
			'negeri_pangkalan_mula' => 'required|exists:code_masters,id',
			'pangkalan_mula' => 'required|string',
			'tarikh_dijangka_tiba' => 'required|date',
			'negeri_pangkalan_akhir' => 'nullable|exists:code_masters,id',
			'daerah_pangkalan_akhir' => 'required|exists:code_masters,id',
			'pangkalan_akhir' => 'required|exists:jetties,id',
			'nombor_siri_permit' => 'nullable|string',
			'pemilik_vesel_syarikat' => 'nullable|string',
			'warganegara' => 'nullable|string',
			'tekong_name' => 'required|string',
			'tekong_passport_ic' => 'required|string',
			'tekong_nationality' => 'required|string',
			'tekong_address1' => 'required|string',
			'tekong_postcode' => 'required|string',
			'tekong_city' => 'required|string',
			'tekong_country' => 'nullable|string',
			'tekong_state' => 'required|exists:code_masters,id',
			'tekong_district' => 'required|exists:code_masters,id',
			'tekong_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
			'bilangan_kru' => 'nullable|integer|min:0|max:20',
			'kru_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
			'crew_name' => 'nullable|array',
			'crew_nationality' => 'nullable|array',
			'crew_birthdate' => 'nullable|array',
			'crew_gender' => 'nullable|array',
			'crew_id' => 'nullable|array',
			'crew_position' => 'nullable|array',
			'crew_selected' => 'nullable|array',
		];

		// If submitting, require acknowledgement
		if ($request->action === 'submit') {
			$rules['perakuan'] = 'required|in:setuju';
		}

		try {
			$validated = $request->validate($rules);
		} catch (\Illuminate\Validation\ValidationException $e) {
			Log::error('SLP Luar Negara update validation failed', [
				'errors' => $e->errors(),
				'user_id' => auth()->id()
			]);
			throw $e;
		}

		DB::beginTransaction();
		try {
			// Get or create status
			$statusCode = $request->action === 'submit' ? 'DIHANTAR' : '0';
			$status = CodeMaster::where('type', 'application_status')
				->where('code', $statusCode)
				->first();

			// Prepare crew data
			$crewData = [];
			$selectedCrew = $request->crew_selected ?? [];
			
			if ($request->has('crew_name')) {
				for ($i = 0; $i < count($request->crew_name); $i++) {
					if (!empty($request->crew_name[$i])) {
						$crewData[] = [
							'name' => $request->crew_name[$i],
							'nationality' => $request->crew_nationality[$i] ?? '',
							'birthdate' => $request->crew_birthdate[$i] ?? '',
							'gender' => $request->crew_gender[$i] ?? '',
							'id' => $request->crew_id[$i] ?? '',
							'position' => $request->crew_position[$i] ?? '',
							'selected' => in_array($i, $selectedCrew),
						];
					}
				}
			}

			// Update application fields
			$application->vessel_id = $request->vesel;
			$application->application_type = $request->reason;
			$application->negeri_pangkalan_mula = $request->negeri_pangkalan_mula;
			$application->pangkalan_mula = $request->pangkalan_mula;
			$application->tarikh_dijangka_tiba = $request->tarikh_dijangka_tiba;
			$application->negeri_pangkalan_akhir = $request->negeri_pangkalan_akhir;
			$application->daerah_pangkalan_akhir = $request->daerah_pangkalan_akhir;
			$application->pangkalan_akhir = $request->pangkalan_akhir;
			$application->nombor_siri_permit = $request->nombor_siri_permit;
			$application->pemilik_vesel_syarikat = $request->pemilik_vesel_syarikat ?: auth()->user()->name;
			$application->warganegara = $request->warganegara ?: 'MALAYSIA';
			$application->tekong_name = $request->tekong_name;
			$application->tekong_passport_ic = $request->tekong_passport_ic;
			$application->tekong_nationality = $request->tekong_nationality;
			$application->tekong_address1 = $request->tekong_address1;
			$application->tekong_address2 = $request->tekong_address2 ?? null;
			$application->tekong_address3 = $request->tekong_address3 ?? null;
			$application->tekong_postcode = $request->tekong_postcode;
			$application->tekong_city = $request->tekong_city;
			$application->tekong_country = $request->tekong_country;
			$application->tekong_state = $request->tekong_state;
			$application->tekong_district = $request->tekong_district;
			
			// Handle file upload for tekong document
			if ($request->hasFile('tekong_document')) {
				$file = $request->file('tekong_document');
				$filename = time() . '_tekong_' . $file->getClientOriginalName();
				$path = $file->storeAs('slp_luar_negara/tekong_documents', $filename, 'public');
				$application->tekong_document_path = $path;
			}
			
			$application->bilangan_kru = $request->bilangan_kru;
			
			// Handle file upload for kru document
			if ($request->hasFile('kru_document')) {
				$file = $request->file('kru_document');
				$filename = time() . '_kru_' . $file->getClientOriginalName();
				$path = $file->storeAs('slp_luar_negara/kru_documents', $filename, 'public');
				$application->kru_document_path = $path;
			}
			$application->perakuan = $request->perakuan ?? null;
			$application->crew_data = json_encode($crewData);
			$application->status_id = $status ? $status->id : null;
			$application->updated_by = auth()->id();
			
			if ($request->action === 'submit' && !$application->submitted_at) {
				$application->submitted_at = now();
				// Generate reference number if not exists
				if (!$application->reference_number) {
					$year = date('Y');
					$latestRef = SlpLuarNegaraApplication::whereYear('created_at', $year)
						->whereNotNull('reference_number')
						->orderBy('reference_number', 'desc')
						->value('reference_number');
					
					$nextNumber = 1;
					if ($latestRef && preg_match('/SLP-LN-\d{4}-(\d+)$/', $latestRef, $matches)) {
						$nextNumber = intval($matches[1]) + 1;
					}
					
					$application->reference_number = 'SLP-LN-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
				}
				
				// Set initial workflow stage for submitted applications - Route to PPLD/PPT (Stage 2)
				$application->current_stage = 'PPLD_PPT';
				$application->current_assignee_id = null;
			}
			
			$application->save();

			// Save documents if any
			$documentFields = [
				'doc_iuu_fishing' => 'Surat Pengesahan Vesel Bebas Dari Aktiviti IUU Fishing',
				'doc_port_clearance' => 'Port Clearance Pelabuhan Sebelumnya',
				'doc_passport' => 'Pas Pelaut / Pasport Bagi Setiap Kru',
				'doc_additional' => 'Dokumen Tambahan',
				'doc_permit_sijil' => 'Sijil Kelulusan Permit Peralatan Menangkap Ikan',
				'doc_crew_list' => 'Senarai Kru',
				'doc_grt_check' => 'Semakan Dokumen Vesel Lebih Daripada 70 GRT/GT',
			];

			foreach ($documentFields as $fieldKey => $label) {
				if ($request->hasFile($fieldKey)) {
					$file = $request->file($fieldKey);
					$filename = time() . '_' . $fieldKey . '_' . $file->getClientOriginalName();
					$path = $file->storeAs('slp_luar_negara/documents', $filename, 'public');
					
					// Check if document already exists for this type
					$document = \App\Models\SlpLuarNegara\SlpLuarNegaraDocument::where('application_id', $application->id)
						->where('document_type', $fieldKey)
						->first();
					
					if (!$document) {
						$document = new \App\Models\SlpLuarNegara\SlpLuarNegaraDocument();
						$document->application_id = $application->id;
						$document->document_type = $fieldKey;
					}
					
					$document->document_label = $label;
					$document->file_name = $file->getClientOriginalName();
					$document->file_path = $path;
					$document->keterangan = $fieldKey === 'doc_additional' ? $request->doc_additional_remarks : $label;
					$document->uploaded_by = auth()->id();
					$document->save();
				}
			}

			DB::commit();

			$message = $request->action === 'submit' 
				? 'Permohonan berjaya dihantar.' 
				: 'Permohonan berjaya dikemaskini.';

			return redirect()->route('slp-luar-negara.permohonan.index')
				->with('success', $message);

		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('SLP Luar Negara update error', [
				'user_id' => auth()->id(),
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString()
			]);
			return back()->withInput()
				->with('error', 'Ralat berlaku: ' . $e->getMessage());
		}
	}

	public function destroy($id)
	{
		$application = SlpLuarNegaraApplication::findOrFail($id);
		
		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Only allow deleting if status is DISIMPAN (draft)
		$statusDisimpan = CodeMaster::where('type', 'application_status')
			->where('code', '0')
			->first();
			
		if ($application->status_id !== $statusDisimpan->id) {
			return back()->with('error', 'Permohonan ini tidak boleh dipadamkan.');
		}

		DB::beginTransaction();
		try {
			$application->deleted_by = auth()->id();
			$application->save();
			$application->delete();

			DB::commit();

			return redirect()->route('slp-luar-negara.permohonan.index')
				->with('success', 'Permohonan berjaya dipadamkan.');

		} catch (\Exception $e) {
			DB::rollBack();
			return back()->with('error', 'Ralat berlaku: ' . $e->getMessage());
		}
	}

	/**
	 * Get nationality name from code
	 */
	private function getNationalityName($code)
	{
		$nationalities = [
			1 => 'Malaysia',
			2 => 'Indonesia', 
			3 => 'Thailand',
			4 => 'Philippines',
			5 => 'Myanmar'
		];
		
		return $nationalities[$code] ?? 'Malaysia';
	}

	/**
	 * Format birthdate from IC number
	 */
	private function formatBirthdate($ic)
	{
		if (!$ic || strlen($ic) < 6) {
			return '';
		}
		
		$year = substr($ic, 0, 2);
		$month = substr($ic, 2, 2);
		$day = substr($ic, 4, 2);
		
		// Convert 2-digit year to 4-digit
		$fullYear = ($year < 30) ? '20' . $year : '19' . $year;
		
		return $month . '/' . $day . '/' . $fullYear;
	}

	/**
	 * Get gender from IC number
	 */
	private function getGenderFromIC($ic)
	{
		if (!$ic || strlen($ic) < 12) {
			return 'Lelaki';
		}
		
		$genderDigit = substr($ic, 11, 1);
		return ($genderDigit % 2 == 0) ? 'Perempuan' : 'Lelaki';
	}

	public function viewStatusDetails($id, $historyId)
	{
		$application = SlpLuarNegaraApplication::with(['user', 'vessel', 'status', 'tekongState', 'tekongDistrict'])
			->findOrFail($id);

		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Get the specific status history record
		$statusHistory = null;
		if (Schema::hasTable('slp_luar_negara_step_history')) {
			$statusHistory = DB::table('slp_luar_negara_step_history')
				->where('id', $historyId)
				->where('application_id', $application->id)
				->first();
		}

		if (!$statusHistory) {
			abort(404, 'Status history not found');
		}

		// Get all status history for context
		$allHistory = collect();
		if (Schema::hasTable('slp_luar_negara_step_history')) {
			$allHistory = DB::table('slp_luar_negara_step_history')
				->where('application_id', $application->id)
				->orderBy('created_at', 'asc')
				->get();
		}

		return view('app.PP_SLP.PP_SLP_02.pemohon.status-details', compact('application', 'statusHistory', 'allHistory'));
	}

	public function viewDocument($id, $historyId)
	{
		$application = SlpLuarNegaraApplication::with(['user', 'vessel', 'status', 'tekongState', 'tekongDistrict'])
			->findOrFail($id);

		// Check if user owns this application
		if ($application->user_id !== auth()->id()) {
			abort(403, 'Unauthorized access');
		}

		// Get the specific status history record
		$statusHistory = null;
		if (Schema::hasTable('slp_luar_negara_step_history')) {
			$statusHistory = DB::table('slp_luar_negara_step_history')
				->where('id', $historyId)
				->where('application_id', $application->id)
				->first();
		}

		if (!$statusHistory) {
			abort(404, 'Status history not found');
		}

		// Get related documents based on status
		$documents = collect();
		
		// For pangkalan stages, get bukti vesel documents
		if (strpos($statusHistory->status, 'PANGKALAN') !== false) {
			// Get documents uploaded around this status time (within a reasonable window)
			// This helps separate PANGKALAN_MULA from PANGKALAN_AKHIR documents
			$statusTime = \Carbon\Carbon::parse($statusHistory->created_at);
			
			$documents = \App\Models\SlpLuarNegara\BuktiVesel::where('application_id', $application->id)
				->where('created_at', '>=', $statusTime->copy()->subHours(24))
				->where('created_at', '<=', $statusTime->copy()->addHours(24))
				->orderBy('created_at', 'asc')
				->get();
			
			// If no documents found in time window, get all documents as fallback
			if ($documents->isEmpty()) {
				$documents = \App\Models\SlpLuarNegara\BuktiVesel::where('application_id', $application->id)
					->orderBy('created_at', 'asc')
					->get();
			}
		}

		return view('app.PP_SLP.PP_SLP_02.pemohon.document-view', compact('application', 'statusHistory', 'documents'));
	}
}

