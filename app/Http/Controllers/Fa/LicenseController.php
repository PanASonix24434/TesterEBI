<?php

namespace App\Http\Controllers\Fa;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\SampleAreaApplication;
use App\Models\ShellsQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  
class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function formlist(Request $request)
    {
        $form = SampleAreaApplication::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus(['USER_HANTAR',"KDP_TIDAK_LENGKAP"])
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.license.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
            'card_title'=>"Senarai Permohonan Lesen Semulajadi"

        ];

        return view('app.fa.license.formlist', $data);
    }

  public function formview($id)
{
    $form = SampleAreaApplication::with(['user', 'status', 'history', 'vessel'])
        ->where('id', $id)
        ->first();

    $data = ['form' => $form];

    return view('app.fa.license.formview', $data);
}

    public function savesokongan(Request $request,$id){

        $data = $request->validate([
            'review' => 'required',
            'status' => 'required',
        ], [
            'review.required' => 'Ulasan diperlukan.',
            'status.required' => 'Status diperlukan.',
        ]);

        $status_id = CodeMaster::getSingleCodeMasterId('sample_area_application',$data['status']);

        $form = SampleAreaApplication::where('id',$id)->firstOrFail();

        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('sample_area_sokongan', 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }

    public function payment(Request $request)
    {
        $form = SampleAreaApplication::with('user')
                ->FilterByStatus(["KDP_LULUS","KDP_TIDAK_LENGKAP_BAYARAN"])
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('fa.license.paymentview',['id'=>$item->id]);
                    return $item;
                });


        $data = [
            'form' => $form,
            'card_title'=>"Terima Bayaran Lesen Semulajadi"
        ];

        return view('app.fa.license.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = SampleAreaApplication::where('id',$id)
                ->FilterByStatus(["KDP_LULUS","KDP_TIDAK_LENGKAP_BAYARAN"])
                ->with('user','status','history')
                ->firstOrFail();
        
       // if you want all items under 'shell_quota_item'
$item = CodeMaster::getCodeMastersByType('shell_quota_item');
        $data = [
            'form' => $form,
            'item' => $item,
        ];

        return view('app.fa.license.paymentview',  $data);
    }

    public function paymentsave(Request $request,$id){

        $data = $request->validate([
            'receiptno' => 'required',
            'receiptfile' => 'required',
            'item_prices' => 'required|array',
            'item_id'=>'required|array',
        ], [
            'receiptno.required' => 'No. resit diperlukan.',
            'receiptfile.required' => 'Fail resit diperlukan.',
            'item_prices.required' => 'Harga item diperlukan.',
            'item_prices.array' => 'Harga item mesti dalam bentuk senarai.',
            'item_id.required' => 'Item diperlukan.',
            'item_id.array' => 'Item mesti dalam bentuk senarai.',
        ]);

        $status_id = CodeMaster::getSingleCodeMasterId('sample_area_application','FA_TERIMA_BAYARAN');
        
        $form = SampleAreaApplication::where('id',$id )->FilterByStatus(["KDP_LULUS","KDP_TIDAK_LENGKAP_BAYARAN"])->firstOrFail();
        
        if ($request->hasFile('receiptfile')) {
            $file = $request->file('receiptfile');
            $fileName = time() . '_' . $file->getClientOriginalName(); 
            $file->storeAs('receipt_sample_area_license', $fileName, 'public'); 
            $data['receiptfile'] = $fileName; 
        }
        else{
            $data['receiptfile'] = null;
        }

        $form->status_id = $status_id;
        $form->receipt_payment = $data['receiptno'];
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

        Audit::log('license_payment', 'create', $data);

        return response()->json([
            'message' => 'Bayaran Berjaya Dikemaskini.',
        ]);
    }

}
