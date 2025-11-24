<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bPayment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;


class ResitBayaranController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    // public function index()
// {
//     $user     = Auth::user();
//     $roleName = $user->roles()->pluck('name')->first();

    //     // Resolve application type (PP-PPV-04-B)
//     $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
//     $applicationTypeId = optional($applicationType)->id
//         ?? CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->value('id');

    //     // Ensure status 225 exists
//     CodeMaster::seed('ppv04b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);
//     $status225Id = CodeMaster::where('type', 'ppv04b-TT')
//         ->where('code', '225')
//         ->value('id');

    //     // Query darat_application with type/status scoping
//     $applications = collect();
//     if ($applicationTypeId && $status225Id) {
//         $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
//             ->where('application_type_id', $applicationTypeId)
//             ->where('application_status_id', $status225Id)
//             ->whereHas('user', function ($query) use ($user) {
//                 $query->where('entity_id', $user->entity_id);
//             })
//             ->orderBy('created_at', 'desc')
//             ->get();
//     }

    //     $segment1       = request()->segment(1);
//     $segment2       = request()->segment(2);
//     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     $positiveFeedback = $this->positiveFeedback;
//     $negativeFeedback = $this->negativeFeedback;

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.ResitBayaran.index', compact(
//         'applications',
//         'positiveFeedback',
//         'negativeFeedback',
//         'applicationType',
//         'moduleName',
//         'roleName'
//     ));
// }
    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure statuses 225 (FAN) & 248 (KDP negatif) exist so both queues can be picked up
        // $statusDefinitions = [
        //     '225' => [
        //         'name' => 'FAN Nombor Lesen & Geran Lama',
        //         'description' => 'Rekod nombor lesen & geran lama',
        //         'order' => 225,
        //     ],
        //     '248' => [
        //         'name' => 'KDP Pengesahan Bayaran (Negatif)',
        //         'description' => 'KDP sahkan bayaran (negatif)',
        //         'order' => 248,
        //     ],
        // ];

        // foreach ($statusDefinitions as $code => $definition) {
        //     CodeMaster::seed('ppv04b-TT', $code, $definition['name'], $definition['description'], $definition['order']);
        // }

        // $statusIds = CodeMaster::where('type', 'ppv04b-TT')
        //     ->whereIn('code', array_keys($statusDefinitions))
        //     ->pluck('id')
        //     ->filter()
        //     ->all();

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();

        // if ($applicationTypeId && !empty($statusIds)) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->whereIn('application_status_cm_id', $statusIds)
        //         ->whereHas('user', function ($query) use ($user) {
        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderByDesc('created_at')
        //         ->get();
        // }

        // $segment1 = request()->segment(1);
        // $segment2 = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();




        // Ensure statuses 225 (FAN) & 248 (KDP negatif) exist and capture *all* matching IDs (seed may create duplicates)
        $statusDefinitions = [
            '225' => [
                'name' => 'FAN Nombor Lesen & Geran Lama',
                'description' => 'Rekod nombor lesen & geran lama',
                'order' => 225,
            ],
            '248' => [
                'name' => 'KDP Pengesahan Bayaran (Negatif)',
                'description' => 'KDP sahkan bayaran (negatif)',
                'order' => 248,
            ],
        ];

        foreach ($statusDefinitions as $code => $definition) {
            CodeMaster::seed('ppv04b-TT', $code, $definition['name'], $definition['description'], $definition['order']);
        }

        $statusIds = CodeMaster::where('type', 'ppv04b-TT')
            ->whereIn('code', array_keys($statusDefinitions))
            ->pluck('id')
            ->filter()
            ->values();

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();

        if ($applicationTypeId && $statusIds->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $statusIds);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderByDesc('created_at')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.ResitBayaran.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }


    public function create()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = (string) (request()->query('ppv04b_id')
            ?? request()->query('application', ''));

        $application = $ppv04bId
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'printLicenseGrant'])->find($ppv04bId)
            : null;

        if ($ppv04bId && !$application) {
            abort(404);
        }

        $supportRemarks = optional(optional($application)->printLicenseGrant)->support_remarks;
        $shouldShowSupportRemarks = $application
            && optional($application->applicationStatus)->code === '248'
            && filled($supportRemarks);

        return view('app.application.PP_PPV_04_B.B.Pegawai.ResitBayaran.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'supportRemarks',
            'shouldShowSupportRemarks',

        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'receipt_number' => ['required', 'string', 'max:255'],
            'receipt_date' => ['required', 'date'],
            'receipt_total_amount' => ['required', 'numeric', 'min:0'],
            'receipt_items' => ['required', 'string'],
            'receipt_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);
        // dd($request->all());

        $rawItems = $request->input('receipt_items', '[]');
        $items = json_decode($rawItems, true);
        // dd($items);

        $validator->after(function ($validator) use ($items) {
            if (!is_array($items) || empty($items)) {
                $validator->errors()->add('receipt_items', 'Sila tambahkan sekurang-kurangnya satu item resit.');

                return;
            }

            foreach ($items as $index => $item) {
                $row = (int) $index + 1;

                if (!is_array($item)) {
                    $validator->errors()->add('receipt_items', "Item resit #{$row} tidak sah.");

                    continue;
                }

                $description = trim((string) ($item['description'] ?? $item['desc'] ?? ''));
                $amount = $item['amount'] ?? null;

                if ($description === '') {
                    $validator->errors()->add('receipt_items', "Sila isi perihal untuk item resit #{$row}.");
                }

                if (!is_numeric($amount) || $amount < 0) {
                    $validator->errors()->add('receipt_items', "Amaun untuk item resit #{$row} tidak sah.");
                }
            }
        });

        $validated = $validator->validate();

        $userId = (string) Auth::id();
        $ppv04bId = (string) $validated['ppv04b_id'];
        $receiptNumber = Str::upper($validated['receipt_number']);
        $receiptDate = $validated['receipt_date'];
        $items = array_values(array_map(function ($item) {
            $description = Str::upper(trim((string) ($item['description'] ?? $item['desc'] ?? '')));
            $amount = number_format((float) ($item['amount'] ?? 0), 2, '.', '');

            return [
                'description' => $description,
                'amount' => $amount,
            ];
        }, $items));

        $calculatedTotal = collect($items)
            ->reduce(fn($carry, $item) => $carry + (float) $item['amount'], 0.0);
        $calculatedTotal = number_format($calculatedTotal, 2, '.', '');

        CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);

        $status = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '226')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $storedPath = null;
        $previousPath = null;

        try {
            DB::transaction(function () use ($request, $ppv04bId, $userId, $receiptNumber, $receiptDate, $items, $calculatedTotal, $applicationType, $status, &$storedPath, &$previousPath) {
                $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $directory = 'ppv04b/' . $ppv04bId . '/payments';
                $file = $request->file('receipt_file');
                $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();

                $payment = Ppv04bPayment::where('ppv04b_id', $ppv04bId)->lockForUpdate()->first();
                $previousPath = optional($payment)->receipt_file_path;

                Storage::disk('public')->putFileAs($directory, $file, $filename);
                $storedPath = $directory . '/' . $filename;

                if (!$payment) {
                    $payment = new Ppv04bPayment();
                    $payment->ppv04b_id = $ppv04bId;
                    $payment->created_by = $userId;
                }
                // dd($payment, $storedPath);


                $payment->receipt_number = $receiptNumber;
                $payment->receipt_date = $receiptDate;
                $payment->receipt_file_path = $storedPath;
                $payment->receipt_total_amount = $calculatedTotal;
                $payment->receipt_items = $items;
                $payment->updated_by = $userId;
                $payment->save();

                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $status->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            }, 5);
        } catch (\Throwable $exception) {

            if ($storedPath && Storage::disk('public')->exists($storedPath)) {
                Storage::disk('public')->delete($storedPath);
            }

            Log::error('PPV-04B: gagal merekodkan resit bayaran.', [
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
                'ppv04b_id' => $ppv04bId,
                'user_id' => $userId,
                'receipt_number' => $receiptNumber,
                'request' => [
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'url' => $request->fullUrl(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
                'payload' => $request->except(['receipt_file', '_token']),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Sistem menghadapi ralat semasa merekodkan resit. Sila cuba sekali lagi.');
        }

        if ($previousPath && $previousPath !== $storedPath && Storage::disk('public')->exists($previousPath)) {
            Storage::disk('public')->delete($previousPath);
        }

        return redirect()
            ->route('PP-PPV-04-B.ResitBayaran.index')
            ->with('success', 'Resit bayaran berjaya direkodkan.');
    }

}
