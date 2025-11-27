<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_payment_receipt;
use App\Models\darat_payment_receipt_item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class resitPembayaranController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications approved and waiting for payment (status 311)
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->where('user_id', $user->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '311'); // Approved, waiting for payment
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['311'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pemohon.resitPembayaran.index', compact(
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

        // Ensure user owns this application
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Get existing receipt if any
        $receipt = darat_payment_receipt::where('application_id', $application->id)
            ->where('is_active', false)
            ->first();

        $receiptItems = $receipt ? $receipt->items : collect();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pemohon.resitPembayaran.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'receipt',
            'receiptItems',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);

            // Ensure user owns this application
            if ($application->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }

            $request->validate([
                'receipt_number' => 'required|string|max:255',
                'date' => 'required|date',
                'total_amount' => 'required|numeric|min:0',
                'receipt_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'item_name' => 'nullable|array|min:1',
                'item_name.*' => 'nullable|string|max:255',
                'price' => 'nullable|array',
                'price.*' => 'nullable|numeric|min:0',
            ]);

            // Handle file upload
            $filePath = null;
            if ($request->hasFile('receipt_file')) {
                $file = $request->file('receipt_file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('receipts/pindahMilik', $filename, 'public');
            }

            // Prepare update data
            $updateData = [
                'receipt_number' => $request->receipt_number,
                'payment_date' => $request->date,
                'amount' => $request->total_amount,
                'created_by' => auth()->id(),
                'is_active' => false, // Not confirmed yet
            ];

            if ($filePath) {
                $updateData['uploaded_file_path'] = $filePath;
            }

            // Create or update the receipt record
            $receipt = darat_payment_receipt::updateOrCreate(
                ['application_id' => $application->id],
                $updateData
            );

            // Remove old items and insert new ones
            $receipt->items()->delete();

            if (is_array($request->item_name)) {
                foreach ($request->item_name as $index => $name) {
                    $price = $request->price[$index] ?? 0;

                    if (!empty($name)) {
                        darat_payment_receipt_item::create([
                            'receipt_id' => $receipt->id,
                            'item_name' => $name,
                            'price' => $price,
                            'created_by' => auth()->id(),
                            'is_active' => false,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Maklumat pembayaran berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function submit(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);

            // Ensure user owns this application
            if ($application->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }

            $receipt = darat_payment_receipt::where('application_id', $application->id)->first();

            if (!$receipt) {
                return redirect()->back()->with('error', 'Sila masukkan maklumat pembayaran terlebih dahulu.');
            }

            // Activate receipt and items
            $receipt->update(['is_active' => true]);
            $receipt->items()->update(['is_active' => true]);

            // Update application status to payment submitted
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '312') // Payment submitted, waiting for confirmation
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by' => auth()->id(),
            ]);

            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => auth()->id(),
                'is_active' => true,
                'remarks' => 'Resit pembayaran telah dihantar untuk pengesahan.',
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.resitPembayaran-01.index')
                ->with('success', 'Resit pembayaran berjaya dihantar untuk pengesahan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewReceipt(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $receipt = darat_payment_receipt::with('items')
                ->where('application_id', $applicationId)
                ->first();

            return response()->json([
                'success' => true,
                'receipt' => $receipt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving receipt data',
            ], 500);
        }
    }
}
