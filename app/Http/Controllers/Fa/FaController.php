<?php

namespace App\Http\Controllers\Fa;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\ShellsQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  
use App\Models\Vessel;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\StreamedResponse;
class FaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function formlist(Request $request)
    {
        /** Status Yang Boleh dilihat di Senarai Permohonan
         *   2,8
         */

        $form = ShellsQuota::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus(['2','8'])
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.shellquota.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.fa.formlist', $data);
    }

   public function formview($id)
{
    $form = ShellsQuota::where('id', $id)
        ->with([
            'user',
            'status',
            'history',
            'vessel', // 👈 Make sure vessel is loaded
        ])
        ->first();

    $data = [
        'form' => $form,
    ];

    return view('app.fa.formview', $data);
}


    public function formviewStatus(Request $request,$id)
    {
        $form = ShellsQuota::find($id);
        $form->license_confirmation = $request->input('status');
        $form->save();

        Audit::log('shells_quota', 'update', ['license_confirmation' => $request->input('status')]);

        return response()->json([
            'message' => 'Konformasi Lesen Berjaya Disimpan.',
        ]);
    }

    public function downloadlicensefile($id)
{
    $form = ShellsQuota::findOrFail($id);
    $fileName = $form->license_file;

    // Full path (make sure folder name matches your storage structure)
    $fullPath = storage_path('app/public/skl_shells_quota/' . $fileName);

    if (!File::exists($fullPath)) {
        abort(404, 'Fail lesen tidak dijumpai.');
    }

    $mimeType = File::mimeType($fullPath);

    // Clear output buffer to prevent corrupt file streaming
    if (ob_get_level()) {
        ob_end_clean();
    }

    return new StreamedResponse(function () use ($fullPath) {
        readfile($fullPath);
    }, 200, [
        'Content-Type'        => $mimeType,
        'Content-Disposition' => 'inline; filename="' . rawurlencode(basename($fullPath)) . '"',
        'Content-Length'      => File::size($fullPath),
        'Cache-Control'       => 'no-cache, no-store, must-revalidate',
        'Pragma'              => 'no-cache',
        'Expires'             => '0',
    ]);
}
    public function savesokongan(Request $request,$id){

        $form = ShellsQuota::findOrFail($id);

        // if($form->license_confirmation == 0){
        //     return response()->json([
        //         'error' => 'Lesen SKL belum disahkan.',
        //     ],  422);
        // }

        $data = $request->validate([
            'review' => 'required',
            'status' => 'required',
        ], [
            'review.required' => 'Ulasan diperlukan.',
            'status.required' => 'Status diperlukan.',
        ]);

        $status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$data['status']);


        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('shells_quota_sokongan', 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }

    public function payment(Request $request)
    {

        /**
         * Status yang boleh dilihat di Terima Bayaran
         * 7,11
         */
        $form = ShellsQuota::with('user')
                ->FilterByStatus(['7','11'])
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.shellquota.paymentview',['id'=>$item->id]);
                    return $item;
                });


        $data = [
            'form' => $form,
        ];

        return view('app.fa.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = ShellsQuota::where('id',$id )->with('user','status','history','payment','payment.details')->first();
        $item = CodeMaster::getCodeMastersByType('shell_quota_item');
        
        $data = [
            'form' => $form,
            'item' => $item,
        ];

        return view('app.fa.paymentview', data: $data);
    }

    public function paymentsave(Request $request,$id){

        $data = $request->validate([
            'receiptno' => 'required',
            'receiptfile' => 'required',
            'item_prices' => 'required|array',
            'item_id'=>'required|array',
        ]);

        $status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status','9');
        
        $form = ShellsQuota::find($id);


        if ($request->hasFile('receiptfile')) {
            $file = $request->file('receiptfile');
            $fileName = time() . '_' . $file->getClientOriginalName(); 
            $file->storeAs('receipt_shells_quota', $fileName, 'public'); 
            $data['receiptfile'] = $fileName; 
        }
        else{
            $data['receiptfile'] = null;
        }

        $form->status_id = $status_id;
        $form->payment()->delete();
        $payment = $form->payment()->create([
            'receipt_no' => $data['receiptno'],
            'receipt_file' => $data['receiptfile'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);

        $items = [];
        
        foreach ($request->input('item_id') as $key => $id) {
            $items[] = [
                'shell_quota_item_id' => $id,
                'payment_amount' => $data['item_prices'][$key],
                'created_at' => Carbon::now(),
                'created_by' => auth()->user()->id,
            ];
        }

        $payment->details()->delete();
        $payment->details()->createMany($items);

        $form->history()->create([
            'status_id' => $status_id,
            'review' => $request->input('review'),
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('shells_quota_payment', 'create', $data);

        return response()->json([
            'message' => 'Bayaran Berjaya Dikemaskini.',
        ]);
    }

    public function history(Request $request)
    {
        $form = ShellsQuota::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.shellquota.history.view',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.fa.formlist', $data);
    }

    public function historyview($id)
{
    $form = ShellsQuota::with('user', 'status', 'history.user')->findOrFail($id);

    $data = [
        'form' => $form,
    ];

    return view('app.fa.historyview', $data);
}

}
