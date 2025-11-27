<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikHebahanNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class hebahanPenerbitanController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications waiting for Hebahan publication
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '321'); // Hebahan - Waiting for publication
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['321'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.2_penerbitan.index', compact(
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

        // Get Hebahan notice
        $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
            ->where('is_active', 1)
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.2_penerbitan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'hebahanNotice',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'publication_date' => 'required|date',
            'publication_reference' => 'nullable|string|max:255',
            'publication_medium' => 'nullable|string',
            'publication_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $publicationDate = $request->input('publication_date');
            $publicationReference = $request->input('publication_reference');
            $publicationMedium = $request->input('publication_medium');
            $remarks = $request->input('remarks');

            // Handle file upload
            $filePath = null;
            if ($request->hasFile('publication_file')) {
                $file = $request->file('publication_file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('hebahan/pindahMilik', $filename, 'public');
            }

            // Update Hebahan notice
            $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
                ->where('is_active', 1)
                ->first();

            if ($hebahanNotice) {
                $hebahanNotice->update([
                    'hebahan_status' => 'PUBLISHED',
                    'publication_date' => $publicationDate,
                    'publication_reference' => $publicationReference,
                    'publication_medium' => $publicationMedium,
                    'publication_file_path' => $filePath,
                    'published_by' => $userId,
                    'published_at' => now(),
                ]);

                // Calculate objection deadline
                $objectionDeadline = \Carbon\Carbon::parse($publicationDate)
                    ->addDays($hebahanNotice->hebahan_period_days ?? 30);

                $hebahanNotice->update([
                    'objection_deadline' => $objectionDeadline,
                ]);
            }

            // Move to waiting for objection period
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '322') // Hebahan - Objection period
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
                'remarks' => 'Hebahan telah diterbitkan pada ' . \Carbon\Carbon::parse($publicationDate)->format('d/m/Y') . '. Tempoh bantahan sehingga ' . ($hebahanNotice->objection_deadline ? \Carbon\Carbon::parse($hebahanNotice->objection_deadline)->format('d/m/Y') : 'N/A') . '. ' . ($remarks ?? ''),
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.hebahan.penerbitan-01.index')
                ->with('success', 'Penerbitan hebahan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }
}
