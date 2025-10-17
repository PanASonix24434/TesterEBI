<?php

namespace App\Http\Controllers\Kdp;

use App\Http\Controllers\Controller;
use App\Mail\ShellQuotaPin;
use App\Models\CodeMaster;
use App\Models\ShellsQuota;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class KdpController extends Controller
{
    public function formlist(Request $request)
    {
        /** Status Yang Boleh dilihat di Senarai Permohonan
         *   3
         */

        $form = ShellsQuota::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus('3')
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.shellquota.formview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.formlist', $data);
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

        return view('app.kdp.formview', $data);
    }

    public function savetindakan(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review' => 'required'
        ], [
            'status.required' => 'Status diperlukan.',
            'review.required' => 'Ulasan diperlukan.'
        ]);

        $form = ShellsQuota::find($id);       

        $status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$data['status']);
        if($data['status'] == "7"){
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

            Mail::to($form->user->email)->queue(new ShellQuotaPin($mailDataArr));

        }
        
        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => '-',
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

        /**
         * Status yang boleh dilihat di Terima Bayaran
         * 9
         */
        $form = ShellsQuota::with('user')
                ->FilterByStatus('9')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.shellquota.paymentview',['id'=>$item->id]);
                    return $item;
                });


        $data = [
            'form' => $form,
        ];

        return view('app.kdp.formlist', $data);
    }

    public function paymentview($id)
    {
      
        $form = ShellsQuota::where('id',$id )
                ->with('user','status','history','history.user','payment','payment.details')
                ->first();
       
        $data = [
            'form' => $form,
        ];

        return view('app.kdp.paymentview', data: $data);
    }



    public function checkpayment(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review' => 'required',
        ], [
            'status.required' => 'Status diperlukan.',
            'review.required' => 'Ulasan diperlukan.'
        ]);

        $form = ShellsQuota::find($id);       

        $status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$data['status']);
        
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

    public function print()
    {
      
        $data = [
        ];

        return view('app.kdp.print',  $data);
    }

    public function checkpin(Request $request){
        $data = $request->validate([
            'pin' => 'required',
        ]);

        $pin = base64_encode($data['pin']);

        $form = ShellsQuota::where('pin',$pin)->first();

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

        /**
         * Status yang boleh dilihat di Terima Bayaran
         * 12 KPN BARU
         * 13 GERAN BARU
         * 14 SEMUA PERMOHONAN SELESAI
         */
        $data = $request->validate([
            'id'=> 'required',
            'ssdkpn' => 'nullable',
            'ssdgeran' => 'nullable',
        ]);

        $form = ShellsQuota::find($data['id'])->first();
        $status = null;
        // if($data['ssdkpn'] && $data['ssdgeran']){
        $form->ssd_kpn = $data['ssdkpn'];
        // $form->ssd_grant = $data['ssdgeran'];

        $status = '14';
        $form->status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$status);
        $form->pin = null;
        // }
        // else if($data['ssdgeran']){
        //     $form->ssd_grant = $data['ssdgeran'];

        //     if($form->ssd_kpn){
        //         $status = '14';
        //     }
        //     else{
        //         $status = '13';
        //     }
        //     $form->status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$status);
        // }
        // else if($data['ssdkpn']){
        //     $form->ssd_kpn = $data['ssdkpn'];

        //     if($form->ssd_grant){
        //         $status = '14';
        //     }
        //     else{
        //         $status = '12';
        //     }

        //     $form->status_id = CodeMaster::getSingleCodeMasterId('shell_quota_status',$status);
        // }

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

    public function history(Request $request)
    {

        $form = ShellsQuota::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.shellquota.history.view',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.formlist', $data);
    }

    public function historyview($id)
    {
      
        $form = ShellsQuota::find($id)->with('user','status','history','payment','payment.details')->first();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.historyview',  $data);
    }

  public function printcard(Request $request)
{
    $id = $request->input('id');

    $form = ShellsQuota::where('id', $id)
        ->with(['user', 'payment', 'payment.details'])
        ->firstOrFail();

    // Set license_start_date if not set
    if (!$form->license_start_date) {
        $form->license_start_date = now()->startOfDay();
        // Set license_end_date = license_start_date + 1 year - 1 day
        $form->license_end_date = $form->license_start_date->copy()->addYear()->subDay();
        $form->save();
    }

    $startdate = $form->license_start_date ? $form->license_start_date->format('d/m/Y') : null;
    $enddate = $form->license_end_date ? $form->license_end_date->format('d/m/Y') : null;

    // Calculate jumlahK from model method
    $jumlahK = $form->calculateTotalShell();

    $data = [
        "data" => $form,
        'location' => $form->location,
        'jumlah' => number_format($form->payment->first()->details->sum('payment_amount'), 2),
        'tajuk' => "KUOTA KERANG",
        'item' => '',
        'startdate' => $startdate,
        'enddate' => $enddate,
        'jumlahK' => $jumlahK,    // Add this line
    ];

    $pdf = Pdf::loadView('pdf.licensekuotakerang', $data)->setPaper('a4');
    $pdf->setOption('isPhpEnabled', true);

    return $pdf->stream(str_replace(['/', '\\'], '-', $form->reference) . '.pdf');
}


}
