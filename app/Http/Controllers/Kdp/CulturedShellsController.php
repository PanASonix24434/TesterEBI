<?php

namespace App\Http\Controllers\Kdp;

use App\Http\Controllers\Controller;
use App\Mail\CulturedShellPin;
use App\Mail\ShellQuotaPin;
use App\Models\CodeMaster;
use App\Models\CulturedShell;
use App\Models\ShellsQuota;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CulturedShellsController extends Controller
{
    public function formlist(Request $request)
    {
        $form = CulturedShell::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus('FA_LENGKAP')
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.culture.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
            'page_title'=>'Senarai Permohonan Lesen Kultur'
        ];

        return view('app.kdp.cultured.formlist', $data);
    }

    public function formview($id)
    {
      
        $form = CulturedShell::where('id',$id)
                        ->with('user','status','history')
                        ->firstOrFail();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.cultured.formview', $data);
    }

    public function savetindakan(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review'=>'required'
        ]);

        $form = CulturedShell::where('id',$id )->firstOrFail();       

        $status_id = CodeMaster::getSingleCodeMasterId('cultured_application',$data['status']);

        if($data['status'] == "KDP_LULUS"){
            do {
                $pin = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT); 
                $pinBase64 = base64_encode($pin); 
            } while (CulturedShell::where('pin', $pinBase64)->exists()); 
            $form->pin = $pinBase64;
            $mailDataArr = [
                        'name' => $form->user->name,
                        'icno' => $form->user->username,
                        'pin' => $pin,
                    ];

            Mail::to($form->user->email)->queue(new CulturedShellPin($mailDataArr));
        
        }
        
        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        return response()->json([
            'message' => 'Status updated successfully.',
        ]);
    }

    public function payment(Request $request)
    {

        $form = CulturedShell::with('user')
                ->FilterByStatus('FA_TERIMA_BAYARAN')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.culture.paymentview',['id'=>$item->id]);
                    return $item;
                });


        $data = [
            'form' => $form,
            'page_title'=>'Semak Bayaran Lesen Kultur'

        ];

        return view('app.kdp.cultured.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = CulturedShell::where('id',$id)
                ->with('user','status','history','history.user','payment_details')
                ->firstOrFail();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.cultured.paymentview', data: $data);
    }



    public function checkpayment(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review' => 'required',
        ], [
            'status.required' => 'Status wajib diisi.',
            'review.required' => 'Ulasan wajib diisi.',
        ]);

        $form = CulturedShell::where('id',$id )->firstOrFail();       

        $status_id = CodeMaster::getSingleCodeMasterId('cultured_application',$data['status']);
        
        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        
        return response()->json([
            'message' => 'Data Berjaya Dikemaskini',
        ]);
    }

    public function print()
    {
      
        $data = [
        ];

        return view('app.kdp.cultured.print',  $data);
    }

    public function checkpin(Request $request){
        $data = $request->validate([
            'pin' => 'required',
        ]);

        $pin = base64_encode($data['pin']);

        $form = CulturedShell::where('pin',$pin)->first();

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

    public function savessd(Request $request){

        $data = $request->validate([
            'id'=> 'required',
            'ssdkpn' => 'nullable',
            'ssdgeran' => 'nullable',
        ]);

        $form = CulturedShell::find($data['id'])->first();
        $status = "KDP_SELESAI_PERMOHONAN";
       
        $form->ssd_grant = $data['ssdgeran'];
        $form->pin = null;
        $form->status_id = CodeMaster::getSingleCodeMasterId('cultured_application',$status);
    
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
       
        $form = CulturedShell::where('id', $id)
            ->with(['user','payment_details','history'])  
            ->firstOrFail();
        
        $approved_history = $form->history()->where('status_id',CodeMaster::getCodeMasterIdByTypeCode('cultured_application','KDP_LULUS'))->firstorFail();

        $item = $form->item_type == 'mekanikal' ? 'Peralatan Mekanikal' : "Tangguk Bergalah";

        $data = [
            "data" => $form,
            'location'=>$form->location,
            'jumlah'=>number_format($form->payment_details->sum('payment_amount'),2),
            'tajuk'=>"KERANG KULTUR",
            'startdate'=>$approved_history->created_at->format('d/m/Y'),
            'enddate'=>$approved_history->created_at->copy()->addYear()->format('d/m/Y'),
            'item'=>$item
        ];

        $pdf = Pdf::loadView('pdf.licenseKultur', $data)->setPaper('a4');
        $pdf->setOption('isPhpEnabled', true);

        return $pdf->stream(str_replace(['/', '\\'], '-', $form->reference) . '.pdf');
    }
}
