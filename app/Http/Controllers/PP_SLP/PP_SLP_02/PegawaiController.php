<?php

namespace App\Http\Controllers\PP_SLP\PP_SLP_02;

use App\Http\Controllers\Controller;
use App\Models\SlpLuarNegara\SlpLuarNegaraApplication;
use App\Models\SlpLuarNegara\BuktiVesel;
use App\Models\CodeMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PegawaiController extends Controller
{
	public function index(Request $request)
	{
		$statusDisimpan = CodeMaster::where('type', 'application_status')
			->where('code', '0')
			->first();

		// Determine user's stage based on role
		$userId = auth()->id();
		$roleNames = DB::table('user_role')
			->join('roles','roles.id','=','user_role.role_id')
			->where('user_role.user_id',$userId)
			->pluck('roles.name')
			->toArray();

		$stage = null;
		// Map roles to workflow stages
		if (collect($roleNames)->contains(fn($n)=> in_array($n, ['PPLD','PPT']))) {
			$stage = 'PPLD_PPT';
		} elseif (collect($roleNames)->contains(fn($n)=> in_array($n, ['KCLD','KCT']))) {
			$stage = 'KCLD_KCT';
		} elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'PK(SPT)')!==false)) {
			$stage = 'PK_SPT';
		} elseif (collect($roleNames)->contains(fn($n)=> in_array($n, ['FAD(D)','FA(D)']))) {
			$stage = 'FAD';
		} elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'KDP')!==false)) {
			$stage = 'KDP';
		}

		$applications = SlpLuarNegaraApplication::with(['user', 'vessel', 'status'])
			->when($stage, function($q) use ($stage,$userId){
				$q->where(function($w) use ($stage,$userId){
					if ($stage === 'PPLD_PPT') {
						$w->where('current_stage','PPLD_PPT');
					} elseif ($stage === 'KCLD_KCT') {
						$w->where('current_stage','KCLD_KCT');
					} elseif ($stage === 'PK_SPT') {
						$w->where('current_stage','PK_SPT');
					} elseif ($stage === 'FAD') {
						$w->where('current_stage','LIKE','FAD%');
					} elseif ($stage === 'KDP') {
						$w->where('current_stage','LIKE','KDP%');
					}
					// Always include records assigned directly to this user regardless of stage
					$w->orWhere('current_assignee_id', $userId);
				});
			})
			->orderBy('created_at', 'desc')
			->paginate(10);

		$statusDisimpanId = $statusDisimpan?->id;

		return view('app.PP_SLP.PP_SLP_02.pegawai.index', compact('applications', 'statusDisimpanId'));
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

		$equipment = \App\Models\VesselEquipment::where('vessel_id', $application->vessel_id)->get();
		$crewData = $application->crew_data ? json_decode($application->crew_data, true) : [];
		
		// Separate bukti vesel by type (Keluar vs Masuk)
		$buktiVeselKeluar = BuktiVesel::where('application_id', $application->id)
			->where('file_path', 'like', '%bukti_vesel%')
			->where('file_path', 'not like', '%bukti_vesel_masuk%')
			->get();
		$buktiVeselMasuk = BuktiVesel::where('application_id', $application->id)
			->where('file_path', 'like', '%bukti_vesel_masuk%')
			->get();
		
		$documents = \App\Models\SlpLuarNegara\SlpLuarNegaraDocument::where('application_id', $application->id)->get();

		// Determine current stage for the logged-in user
		$user = auth()->user();
		$userRoles = $user->roles->pluck('name')->toArray();
		
		$isPpldPpt = false;
		$isKcldKct = false;
		$isPkSpt = false;
		$isFad = false;
		$isKdp = false;
		$isFadPangkalanMula = false;
		$isKdpPangkalanMula = false;
		$isFadPangkalanAkhir = false;
		$isKdpPangkalanAkhir = false;
		
		foreach ($userRoles as $role) {
			if (in_array($role, ['PPLD', 'PPT'])) {
				$isPpldPpt = true;
			} elseif (in_array($role, ['KCLD', 'KCT'])) {
				$isKcldKct = true;
			} elseif (stripos($role, 'PK(SPT)') !== false) {
				$isPkSpt = true;
			} elseif (in_array($role, ['FAD(D)', 'FA(D)'])) {
				$isFad = true;
				// Check if this application is in FAD_PANGKALAN_MULA stage
				if ($application->current_stage === 'FAD_PANGKALAN_MULA') {
					$isFadPangkalanMula = true;
				}
				// Check if this application is in FAD_PANGKALAN_AKHIR stage
				if ($application->current_stage === 'FAD_PANGKALAN_AKHIR') {
					$isFadPangkalanAkhir = true;
				}
			} elseif (stripos($role, 'KDP') !== false) {
				$isKdp = true;
				// Check if this application is in KDP_PANGKALAN_MULA stage
				if ($application->current_stage === 'KDP_PANGKALAN_MULA') {
					$isKdpPangkalanMula = true;
				}
				// Check if this application is in KDP_PANGKALAN_AKHIR stage
				if ($application->current_stage === 'KDP_PANGKALAN_AKHIR') {
					$isKdpPangkalanAkhir = true;
				}
			}
		}

		return view('app.PP_SLP.PP_SLP_02.pegawai.show', compact('application', 'equipment', 'crewData', 'buktiVeselKeluar', 'buktiVeselMasuk', 'documents', 'isPpldPpt', 'isKcldKct', 'isPkSpt', 'isFad', 'isKdp', 'isFadPangkalanMula', 'isKdpPangkalanMula', 'isFadPangkalanAkhir', 'isKdpPangkalanAkhir'));
	}

	public function semakan(Request $request, $id)
	{
		// Debug logging
		Log::info('Semakan request received for SLP Luar Negara', [
			'id' => $id,
			'data' => $request->all(),
			'user_id' => auth()->id()
		]);
		
		$request->validate([
			'status' => 'required|in:LENGKAP,TIDAK_LENGKAP,SOKONG,TIDAK_SOKONG,DILULUSKAN,TIDAK_DILULUSKAN,1,2',
			'remarks' => 'nullable|string',
			'action' => 'nullable|in:save,submit',
			'stage' => 'nullable|string',
		]);

		$application = SlpLuarNegaraApplication::with(['user', 'vessel'])->findOrFail($id);

		DB::beginTransaction();
		try {
			$stage = $request->stage ?? 'PPLD_PPT';
			
			// Determine status label based on stage and decision
			$statusLabel = $request->status;
			if ($stage === 'PPLD_PPT') {
				$statusLabel = $request->status === 'LENGKAP' ? 'SEMAKAN PPLD/PPT - LENGKAP' : 'SEMAKAN PPLD/PPT - TIDAK LENGKAP';
			} elseif ($stage === 'KCLD_KCT') {
				if ($request->status === 'SOKONG') {
					$statusLabel = 'SOKONGAN KCLD/KCT - SOKONG';
				} elseif ($request->status === 'TIDAK_SOKONG') {
					$statusLabel = 'SOKONGAN KCLD/KCT - TIDAK SOKONG';
				} else {
					$statusLabel = 'SOKONGAN KCLD/KCT - TIDAK LENGKAP';
				}
			} elseif ($stage === 'PK_SPT') {
				if ($request->status === 'DILULUSKAN') {
					$statusLabel = 'KEPUTUSAN PK(SPT) - DILULUSKAN';
				} elseif ($request->status === 'TIDAK_DILULUSKAN') {
					$statusLabel = 'KEPUTUSAN PK(SPT) - TIDAK DILULUSKAN';
				} else {
					$statusLabel = 'KEPUTUSAN PK(SPT) - TIDAK LENGKAP';
				}
			} elseif ($stage === 'FAD_PANGKALAN_MULA') {
				$statusLabel = $request->status === 'LENGKAP' ? 'LENGKAP FAD PANGKALAN MULA' : 'TIDAK LENGKAP FAD PANGKALAN MULA';
			} elseif ($stage === 'KDP_PANGKALAN_MULA') {
				$statusLabel = ($request->status === '1' || $request->status === 'LENGKAP') ? 'LENGKAP KDP PANGKALAN MULA' : 'TIDAK LENGKAP KDP PANGKALAN MULA';
			} elseif ($stage === 'FAD_PANGKALAN_AKHIR') {
				$statusLabel = $request->status === 'LENGKAP' ? 'LENGKAP FAD PANGKALAN AKHIR' : 'TIDAK LENGKAP FAD PANGKALAN AKHIR';
			} elseif ($stage === 'KDP_PANGKALAN_AKHIR') {
				$statusLabel = ($request->status === '1' || $request->status === 'LENGKAP') ? 'LENGKAP KDP PANGKALAN AKHIR' : 'TIDAK LENGKAP KDP PANGKALAN AKHIR';
			}
			
			// Save status history
			if (Schema::hasTable('slp_luar_negara_step_history')) {
				DB::table('slp_luar_negara_step_history')->insert([
					'id' => (string) Str::uuid(),
					'application_id' => $application->id,
					'status' => $statusLabel,
					'remarks' => $request->remarks,
					'actor_user_id' => auth()->id(),
					'created_at' => now(),
					'updated_at' => now(),
				]);
			}

			// Route to next stage based on current stage and decision
			if ($stage === 'PPLD_PPT') {
				if ($request->status === 'LENGKAP') {
					$application->current_stage = 'KCLD_KCT';
				} else {
					// Return to pemohon
					$application->current_stage = 'PEMOHON';
				}
			} elseif ($stage === 'KCLD_KCT') {
				if ($request->status === 'SOKONG') {
					$application->current_stage = 'PK_SPT';
				} elseif ($request->status === 'TIDAK_LENGKAP') {
					// Return to PEMOHON for completion
					$application->current_stage = 'PEMOHON';
				} else {
					// TIDAK_SOKONG - Return to PPLD/PPT
					$application->current_stage = 'PPLD_PPT';
				}
			} elseif ($stage === 'PK_SPT') {
				// Send decision email
				try {
					$applicant = $application->user;
					$vessel = $application->vessel;
					
					$emailData = [
						'reference_number' => $application->reference_number,
						'applicant_name' => $applicant->name ?? '-',
						'vessel_no' => $vessel->no_pendaftaran ?? $vessel->vessel_no ?? '-',
						'pangkalan_mula' => $application->pangkalan_mula ?? '-',
						'pangkalan_akhir' => $application->pangkalanAkhirJetty->name ?? '-',
						'tarikh_dijangka_tiba' => $application->tarikh_dijangka_tiba ? $application->tarikh_dijangka_tiba->format('d/m/Y') : '-',
						'application_date' => $application->created_at ? $application->created_at->format('d/m/Y') : now()->format('d/m/Y'),
						'application_type' => $application->application_type ?? 'BAHARU',
						'status' => $request->status === 'DILULUSKAN' ? 'DILULUSKAN' : ($request->status === 'TIDAK_DILULUSKAN' ? 'TIDAK DILULUSKAN' : 'TIDAK LENGKAP'),
						'remarks' => $request->remarks,
						'date' => now()->format('d/m/Y'),
						'officer_name' => auth()->user()->name ?? 'Pegawai Bertugas',
						'officer_title' => 'Pengarah Kanan Bahagian Kejuruteraan',
					];
					
					if ($applicant && $applicant->email) {
						\Mail::to($applicant->email)->send(new \App\Mail\SlpLuarNegaraApproval($emailData));
					}
				} catch (\Exception $e) {
					Log::error('Failed to send SLP Luar Negara approval email: ' . $e->getMessage());
				}
				
				// Route after PK_SPT decision
				if ($request->status === 'DILULUSKAN') {
					$application->current_stage = 'FAD_PANGKALAN_MULA';
				} elseif ($request->status === 'TIDAK_LENGKAP') {
					// Return to PEMOHON for completion
					$application->current_stage = 'PEMOHON';
				} else {
					// TIDAK_DILULUSKAN - Return to KCLD/KCT
					$application->current_stage = 'KCLD_KCT';
				}
			} elseif ($stage === 'FAD_PANGKALAN_MULA') {
				// Save bukti vesel files if uploaded (FAD Pangkalan Mula)
				if ($request->has('bukti_files')) {
					$files = $request->file('bukti_files');
					$keteranganArray = $request->input('bukti_keterangan', []);
					
					foreach ($files as $index => $file) {
						if ($file && $file->isValid()) {
							// Store file in storage/app/public/slp_luar_negara/bukti_vesel
							$filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
							$path = $file->storeAs('slp_luar_negara/bukti_vesel', $filename, 'public');
							
							// Save to database
							$buktiVesel = new \App\Models\SlpLuarNegara\BuktiVesel();
							$buktiVesel->application_id = $application->id;
							$buktiVesel->file_name = $file->getClientOriginalName();
							$buktiVesel->file_path = $path;
							$buktiVesel->keterangan = $keteranganArray[$index] ?? 'Bukti Vesel Keluar';
							$buktiVesel->file_size = $file->getSize();
							$buktiVesel->uploaded_by = auth()->id();
							$buktiVesel->save();
						}
					}
				}
				
				if ($request->status === 'LENGKAP') {
					$application->current_stage = 'KDP_PANGKALAN_MULA';
				} else {
					$application->current_stage = 'PK_SPT';
				}
			} elseif ($stage === 'KDP_PANGKALAN_MULA') {
				if ($request->status === '1' || $request->status === 'LENGKAP') {
					$application->current_stage = 'FAD_PANGKALAN_AKHIR';
				} else {
					$application->current_stage = 'FAD_PANGKALAN_MULA';
				}
			} elseif ($stage === 'FAD_PANGKALAN_AKHIR') {
				// Save bukti vesel masuk files if uploaded (FAD Pangkalan Akhir)
				if ($request->has('bukti_masuk_files')) {
					$files = $request->file('bukti_masuk_files');
					$keteranganArray = $request->input('bukti_masuk_keterangan', []);
					
					foreach ($files as $index => $file) {
						if ($file && $file->isValid()) {
							// Store file in storage/app/public/slp_luar_negara/bukti_vesel_masuk
							$filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
							$path = $file->storeAs('slp_luar_negara/bukti_vesel_masuk', $filename, 'public');
							
							// Save to database
							$buktiVesel = new \App\Models\SlpLuarNegara\BuktiVesel();
							$buktiVesel->application_id = $application->id;
							$buktiVesel->file_name = $file->getClientOriginalName();
							$buktiVesel->file_path = $path;
							$buktiVesel->keterangan = $keteranganArray[$index] ?? 'Bukti Vesel Masuk';
							$buktiVesel->file_size = $file->getSize();
							$buktiVesel->uploaded_by = auth()->id();
							$buktiVesel->save();
						}
					}
				}
				
				if ($request->status === 'LENGKAP') {
					$application->current_stage = 'KDP_PANGKALAN_AKHIR';
				} else {
					$application->current_stage = 'KDP_PANGKALAN_MULA';
				}
			} elseif ($stage === 'KDP_PANGKALAN_AKHIR') {
				if ($request->status === '1' || $request->status === 'LENGKAP') {
					$application->current_stage = 'COMPLETED';
				} else {
					$application->current_stage = 'FAD_PANGKALAN_AKHIR';
				}
			}

			// Update application status
			if ($request->status === 'DILULUSKAN') {
				$status = CodeMaster::where('type', 'application_status')
					->where('code', 'DILULUSKAN')
					->first();
				if ($status) {
					$application->status_id = $status->id;
				}
			} elseif ($request->status === 'TIDAK_DILULUSKAN') {
				$status = CodeMaster::where('type', 'application_status')
					->where('code', 'TIDAK_DILULUSKAN')
					->first();
				if ($status) {
					$application->status_id = $status->id;
				}
			}

			$application->updated_by = auth()->id();
			$application->save();

			DB::commit();
			return response()->json(['success' => true]);
		} catch (\Throwable $e) {
			DB::rollBack();
			Log::error('Semakan error for SLP Luar Negara', [
				'id' => $id,
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString()
			]);
			return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
		}
	}
}

