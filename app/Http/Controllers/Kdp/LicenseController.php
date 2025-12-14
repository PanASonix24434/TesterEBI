<?php

namespace App\Http\Controllers\Kdp;

use App\Http\Controllers\Controller;
use App\Mail\SampleAreaPin;
use App\Models\CodeMaster;
use App\Models\SampleAreaApplication;
use App\Models\ShellsQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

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
                ->FilterByStatus('FA_LENGKAP')
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.license.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.license.formlist', $data);
    }

    public function formview($id)
    {
      
        $form = SampleAreaApplication::where('id',$id )->with('user','status','history')->first();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.license.formview', $data);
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

        if($data['status']=="KDP_LULUS"){
            do {
                $pin = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT); 
                $pinBase64 = base64_encode($pin); 
            } while (ShellsQuota::where('pin', $pinBase64)->exists()); 
            $form->pin = $pinBase64;

            $mailDataArr = [
                'name' => $form->user->name,
                'icno' => $form->user->username,
                'pin' => $pin,
            ];

            Mail::to($form->user->email)->queue(new SampleAreaPin($mailDataArr));

        }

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
                ->FilterByStatus(["FA_TERIMA_BAYARAN"])
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.license.paymentview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.license.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = SampleAreaApplication::where('id',$id )->with('user','status','history')->first();
        $item = CodeMaster::getCodeMastersByType('shell_quota_item');

        $data = [
            'form' => $form,
            'item' => $item,
        ];

        return view('app.kdp.license.paymentview', data: $data);
    }

    public function paymentsave(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review' => 'required',
        ], [
            'status.required' => 'Keputusan diperlukan.',
            'review.required' => 'Ulasan diperlukan.',
        ]);

        $form = SampleAreaApplication::where('id',$id)->firstOrFail();       

        $status_id = CodeMaster::getSingleCodeMasterId('sample_area_application',$data['status']);
               
        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        return response()->json([
            'message' => 'Bayaran Berjaya Disahkan',
        ]);
    }

    public function print(){
        
        $data = [
        ];

        return view('app.kdp.license.print',  $data);
    }

    public function checkpin(Request $request){
        $data = $request->validate([
            'pin' => 'required',
        ]);

        $pin = base64_encode($data['pin']);

        $form = SampleAreaApplication::where('pin',$pin)->first();

        if(!$form){
            return response()->json([
                'message' => 'Pin tidak sah',
            ],404);
        }
        else{
            return response()->json([
                'message' => 'Pin sah',
                'data'=> $form,
            ],200);
        }
    }

    public function saveprint(Request $request){

        $data = $request->validate([
            'id'=> 'required',
            'ssdkpn' => 'required',
        ]);

        $form = SampleAreaApplication::where('id',$data['id'])->first();
       
        $form->ssd_kpn = $data['ssdkpn'];
        $form->pin = null;
        $status = 'KDP_SELESAI_PERMOHONAN';
        $form->status_id = CodeMaster::getSingleCodeMasterId('sample_area_application',$status);
    

        $form->history()->create([
            'status_id' => $form->status_id,
            'review' => '-',
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();


        return response()->json([
            'message' => 'SSD Berjaya Disimpan',
            'status' => $status,
        ]);

    }

    public function printcard(Request $request){

        $id = $request->input('id');

        $form = SampleAreaApplication::where('id', $id)
            ->with(['user','sample_area'])  
            ->firstOrFail();
       
        $startdate = $form->sample_area?->start_date->format('d/m/Y');
        $enddate = $form->sample_area?->end_date->format('d/m/Y');
        
        $data = [
            "data" => $form,
            'location'=>$form->sample_area->location,
            'jumlah'=>number_format($form->payment_details->sum('payment_amount'),2),
            'tajuk'=>"KERANG SEMULAJADI",
            'startdate'=>$startdate,
            'enddate'=>$enddate,
            'item'=>$form->item?->name
        ];

        $pdf = Pdf::loadView('pdf.license', $data)->setPaper('a4');
        $pdf->setOption('isPhpEnabled', true);

        return $pdf->stream(str_replace(['/', '\\'], '-', $form->reference) . '.pdf');
    }

}

