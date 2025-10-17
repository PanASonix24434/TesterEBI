<?php

namespace App\Http\Controllers\Fa;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\CulturedShell;
use App\Models\ShellsQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;

class CulturedShellsController extends Controller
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

        $form = CulturedShell::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus(['USER_HANTAR',"KDP_TIDAK_LENGKAP"])
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.culture.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.fa.cultured.formlist', $data);
    }

    public function formview($id)
    {
      
        $form = CulturedShell::where('id',$id )->with('user','status','history')->firstOrFail();

        $data = [
            'form' => $form,
        ];

        return view('app.fa.cultured.formview', $data);
    }

    public function formviewStatus(Request $request,$id)
    {
        $form = CulturedShell::where('id',$id )->firstOrFail();
        $form->license_confirmation = $request->input('status');
        $form->save();

        Audit::log('shells_quota', 'update', ['license_confirmation' => $request->input('status')]);

        return response()->json([
            'message' => 'Konformasi Lesen Berjaya Disimpan.',
        ]);
    }

    

// public function downloadlicensefile($id)
// {
//     $form = CulturedShell::findOrFail($id);
//     $fileName = $form->license_file;

//     // Full path
//     $fullPath = storage_path('app/public/skl_cultured_shells/' . $fileName);
 
//     if (!File::exists($fullPath)) {
//         abort(404, 'Fail lesen tidak dijumpai.');
//     }

//     // Force download or inline viewing (works for iframe)
//     return response()->download($fullPath, $fileName, [], null);
// }

public function downloadlicensefile($id)
{
    $form = CulturedShell::findOrFail($id);
    $fileName = $form->license_file;

    // Full path must match exactly what's in storage
    $fullPath = storage_path('app/public/skl_cultured_shells/' . $fileName);

    // dd($fullPath);

    if (!File::exists($fullPath)) {
        abort(404, 'Fail lesen tidak dijumpai.');
    }
    $mimeType = File::mimeType($fullPath);
    
    ob_end_clean();

    return new StreamedResponse(function () use ($fullPath) {
        readfile($fullPath);
    }, 200, [
        'Content-Type' => $mimeType,
        // Encode the filename for HTTP headers
        'Content-Disposition' => 'inline; filename="' . rawurlencode(basename($fullPath)) . '"',
        'Content-Length' => File::size($fullPath),
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => '0',
    ]);
}



public function savesokongan(Request $request,$id){

        $form = CulturedShell::where('id',$id )->firstOrFail();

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

        $status_id = CodeMaster::getSingleCodeMasterId('cultured_application',$data['status']);

        $form->license_confirmation = 1;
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

        $form = CulturedShell::with('user')
                ->FilterByStatus(['KDP_LULUS',"KDP_TIDAK_LENGKAP_BAYARAN"])
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.culture.paymentview',['id'=>$item->id]);
                    return $item;
                });


        $data = [
            'form' => $form,
        ];

        return view('app.fa.cultured.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = CulturedShell::where('id',$id)->with('user','status','history','payment_details')->first();
        $item = CodeMaster::getCodeMastersByType('shell_quota_item');

        $data = [
            'form' => $form,
            'item' => $item,
        ];

        return view('app.fa.cultured.paymentview', data: $data);
    }

    public function paymentsave(Request $request,$id){

        $data = $request->validate([
            'receiptno' => 'required',
            'receiptfile' => 'required',
            'item_prices' => 'required|array',
            'item_id'=>'required|array',
        ]);

        $status_id = CodeMaster::getSingleCodeMasterId('cultured_application','FA_TERIMA_BAYARAN');
        
        $form = CulturedShell::where('id',$id)->firstOrFail();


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
        $form->receipt_no = $data['receiptno'];
        $form->receipt_file = $data['receiptfile'];
       

        $items = [];
        
        foreach ($request->input('item_id') as $key => $id) {
            $items[] = [
                'item_id' => $id,
                'payment_amount' => $data['item_prices'][$key],
                'created_at' => Carbon::now(),
                'created_by' => auth()->user()->id,
            ];
        }

        $form->payment_details()->delete();
        $form->payment_details()->createMany($items);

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
      
        $form = ShellsQuota::find($id)->with('user','status','history','history.user')->first();

        $data = [
            'form' => $form,
        ];

        return view('app.fa.historyview', $data);
    }
}
