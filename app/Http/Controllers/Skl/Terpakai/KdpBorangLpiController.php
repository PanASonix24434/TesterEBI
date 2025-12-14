<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use App\Models\BorangLpiTerpakai;
use App\Models\InspectionDateTracking;
use App\Models\User;
use Illuminate\Support\Str;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class KdpBorangLpiController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display listing of applications pending KDP confirmation
     */
    public function index()
    {
        \Log::info('KdpBorangLpiController@index called - START');
        \Log::info('Request URL: ' . request()->url());
        \Log::info('User ID: ' . (Auth::check() ? Auth::id() : 'Not authenticated'));

        try {
            // Get applications with inspection dates pending KDP confirmation using tracking table
            $reviews = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer'])
                ->join('inspection_date_tracking', 'permohonan_perolehan_vesel_skl_terpakai.id', '=', 'inspection_date_tracking.application_id')
                ->where('lpi_1_status', 'pending_kdp_confirmation')
                ->whereNotNull('lpi_1_inspection_date')
                ->whereNotNull('inspection_date_tracking.fa_submitted_at')
                ->whereNull('inspection_date_tracking.kdp_confirmed_at')
                ->select('permohonan_perolehan_vesel_skl_terpakai.*', 'inspection_date_tracking.fa_submitted_at')
                ->orderBy('inspection_date_tracking.fa_submitted_at', 'desc')
                ->paginate(10);

            return view('app.skl.terpakai.kdp.borang-lpi.index', compact('reviews'));
        } catch (Exception $e) {
            \Log::error('KdpBorangLpiController@index error: ' . $e->getMessage());
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    /**
     * Show confirmation form for specific application
     */
    public function confirm($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer'])
                ->findOrFail($id);

            // Check if application is eligible for KDP confirmation
            if ($application->lpi_1_status !== 'pending_kdp_confirmation') {
                return back()->with('error', 'Permohonan ini tidak memerlukan pengesahan KDP.');
            }

            // Get tracking information
            $tracking = InspectionDateTracking::where('application_id', $application->id)->first();

            // Get all active users for now (we'll filter by role in the view)
            $officers = User::where('is_active', 1)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return view('app.skl.terpakai.kdp.borang-lpi.confirm', compact('application', 'tracking', 'officers'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat borang pengesahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit KDP confirmation with officer assignments
     */
    public function submitConfirmation(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'date_confirmation' => 'required|in:sah,pinda',
                'location_confirmation' => 'required|in:sah,pinda',
                'inspection_date' => 'required|date_format:Y-m-d\TH:i',
                'inspection_location' => 'nullable|string',
                'officer_peranan' => 'required|array',
                'officer_peranan.*' => 'required|string',
                'officer_pegawai' => 'required|array',
                'officer_pegawai.*' => 'required|exists:users,id',
                'officer_type' => 'nullable|array',
                'external_officer_peranan' => 'nullable|array',
                'external_officer_nama' => 'nullable|array',
                'external_officer_email' => 'nullable|array',
                'kdp_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            // Determine final inspection date and location
            $finalInspectionDate = $request->inspection_date;
            $finalInspectionLocation = $request->location_confirmation === 'pinda' && $request->inspection_location
                ? $request->inspection_location
                : $application->inspection_location;

            // Update application with confirmed details
            $application->update([
                'lpi_1_inspection_date' => $finalInspectionDate,
                'inspection_location' => $finalInspectionLocation,
                'lpi_1_status' => 'confirmed',
                'kdp_status' => 'officer_assigned',
                'kdp_reviewed_at' => now(),
                'kdp_reviewer_id' => Auth::id(),
                'kdp_notes' => $request->kdp_notes
            ]);

            // Prepare internal officers data
            $officers_data = [];
            for ($i = 0; $i < count($request->officer_peranan); $i++) {
                $officers_data[] = [
                    'type' => $request->officer_type[$i] ?? 'internal',
                    'peranan' => $request->officer_peranan[$i],
                    'pegawai_id' => $request->officer_pegawai[$i]
                ];
            }

            // Add external officers if any
            if ($request->has('external_officer_peranan') && is_array($request->external_officer_peranan)) {
                for ($i = 0; $i < count($request->external_officer_peranan); $i++) {
                    $officers_data[] = [
                        'type' => 'external',
                        'peranan' => $request->external_officer_peranan[$i],
                        'nama' => $request->external_officer_nama[$i],
                        'email' => $request->external_officer_email[$i]
                    ];
                }
            }

            // Update tracking table with KDP confirmation
            $tracking = InspectionDateTracking::where('application_id', $application->id)->first();
            if (!$tracking) {
                $tracking = InspectionDateTracking::create([
                    'application_id' => $application->id,
                    'fa_submitted_date' => $application->lpi_1_inspection_date,
                    'fa_submitted_at' => $application->fa_reviewed_at
                ]);
            }

            $tracking->update([
                'kdp_confirmed_date' => $finalInspectionDate,
                'kdp_confirmed_by' => Auth::id(),
                'kdp_confirmed_at' => now(),
                'assigned_officers' => $officers_data,
                'kdp_notes' => $request->kdp_notes,
                'date_confirmation_status' => $request->date_confirmation,
                'location_confirmation_status' => $request->location_confirmation
            ]);

            // Generate inspection invitation letter
            $this->generateInspectionInvitation($application, $tracking);

            DB::commit();

            \Log::info('KDP officer assignment completed', [
                'application_id' => $application->id,
                'kdp_reviewer_id' => Auth::id(),
                'inspection_date' => $finalInspectionDate,
                'inspection_location' => $finalInspectionLocation,
                'officers_assigned' => count($officers_data),
                'timestamp' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengesahan berjaya dan surat jemputan telah dijana. Status telah dikemaskini.'
            ]);

        } catch (Exception $e) {
            DB::rollback();
            \Log::error('submitConfirmation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate inspection invitation letter
     */
    private function generateInspectionInvitation($application, $tracking = null)
    {
        try {
            // Generate invitation letter reference number
            $year = date('y');
            $month = date('m');

            $lastInvitation = InspectionDateTracking::where('inspection_invitation_ref', 'like', "SJP-SKL-{$year}-{$month}%")
                ->orderBy('inspection_invitation_ref', 'desc')
                ->first();

            if ($lastInvitation && $lastInvitation->inspection_invitation_ref) {
                preg_match('/SJP-SKL-\\d{2}-\\d{2}(\\d{4})/', $lastInvitation->inspection_invitation_ref, $matches);
                $sequence = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
            } else {
                $sequence = 1;
            }

            $invitationRef = sprintf('SJP-SKL-%s-%s%04d', $year, $month, $sequence);

            // Update tracking table with invitation details
            if ($tracking) {
                $tracking->update([
                    'inspection_invitation_ref' => $invitationRef,
                    'inspection_invitation_generated_at' => now()
                ]);
            }

            \Log::info("Generated inspection invitation {$invitationRef} for application {$application->id}");

        } catch (Exception $e) {
            \Log::error('generateInspectionInvitation error: ' . $e->getMessage());
            throw $e;
        }
    }
}
