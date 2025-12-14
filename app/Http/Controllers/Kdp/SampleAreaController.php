<?php

namespace App\Http\Controllers\Kdp;

use App\Http\Controllers\Controller;
use App\Mail\ShellQuotaPin;
use App\Models\CodeMaster;
use App\Models\SampleArea;
use App\Models\SampleAreaNotice;
use App\Models\ShellsQuota;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hash;
use Illuminate\Http\Request;
use Mail;

class SampleAreaController extends Controller
{
    public function formlist(Request $request)
    {

        $form = SampleArea::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus(["FA_HANTAR","KCSPT_TIDAK_LENGKAP"])
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.samplearea.formview',['id'=>$item->id]);
                    return $item;
                });
                
        $data = [
            'form' => $form,
        ];

        return view('app.kdp.samplearealist', $data);
    }

    public function formview($id)
    {
      
        $form = SampleArea::where('id',$id)->with('user','status','history')->first();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.sampleareaview', $data);
    }

    public function savetindakan(Request $request,$id){

        $data = $request->validate([
            'status' => 'required',
            'review' => 'required'
        ], [
            'status.required' => 'Status diperlukan.',
            'review.required' => 'Ulasan diperlukan.'
        ]);

        $form = SampleArea::findOrFail($id);       

        $status_id = CodeMaster::getSingleCodeMasterId('sample_area_open',$data['status']);

        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        return response()->json([
            'message' => 'Permohonan Berjaya Dikemaskini',
        ]);
    }

    public function listnotice(Request $request){
        $form = SampleArea::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus("PPN_LULUS")
                ->latest()
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('kdp.samplearea.print.notice.view',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.samplearealist', $data);
    }

    public function viewnotice(Request $request,$id){
        $form = SampleArea::where('id', $id)
                ->FilterByStatus("PPN_LULUS")
                ->with('user')  
                ->firstOrFail();

        $data = [
            'form' => $form,
        ];

        return view('app.kdp.sampleareaviewnotice', $data);
    }

    public function savenotice(Request $request,$sample_area_id){

        $request->validate([
            'id' => 'nullable|uuid|exists:sample_area_notices,id',
            'sample_area_id' => 'required|uuid|exists:sample_areas,id',
            'type' => 'required|in:penerima,sk',
            'content' => 'required|string',
        ], [
            'id.exists' => 'Notis tidak dijumpai.',
            'sample_area_id.required' => 'ID kawasan sampel diperlukan.',
            'sample_area_id.uuid' => 'ID kawasan sampel tidak sah.',
            'sample_area_id.exists' => 'Kawasan sampel tidak dijumpai.',
            'type.required' => 'Jenis notis diperlukan.',
            'type.in' => 'Jenis notis tidak sah.',
            'content.required' => 'Kandungan notis diperlukan.',
            'content.string' => 'Kandungan notis mesti dalam bentuk teks.',
        ]);

        $notice = SampleAreaNotice::updateOrCreate(
            ['id' => $request->input('id')],
            [
                'sample_area_id' => $request->input('sample_area_id'),
                'type' => $request->input('type'),
                'content' => $request->input('content'),
                'sort' => 
                    SampleAreaNotice::where('sample_area_id', $sample_area_id)
                        ->where('type', $request->type)
                        ->max('sort') + 1
                ,
            ]
        );

        return response()->json([
            'message' => 'Saved successfully',
            'data' => [
                'id' => $notice->id,
                'type' => $notice->type,
                'content' => $notice->content,
                'sort' => $notice->sort,
            ],
        ], 200);

    }

    public function deletenotice(Request $request){
        $request->validate([
            'id' => 'nullable|uuid|exists:sample_area_notices,id',
        ], [
            'id.exists' => 'Notis tidak dijumpai.',
        ]);

        SampleAreaNotice::findOrFail($request->id)->delete();

        return response()->json(
                       ['message' => 'Berjaya Padam',]

        );
    }

    public function savenoticeinfo(Request $request){
       
        $validated = $request->validate([
            'sample_area_id' => 'required|exists:sample_areas,id',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            // 'reference' => 'required|string|max:255',
            // 'signature' => 'required|image|max:2048', // optional if you want to make it required
        ]);

        $sampleArea = SampleArea::findOrFail($validated['sample_area_id']);
        $sampleArea->signature_name = $validated['name'];
        $sampleArea->signature_title = $validated['title'];
        // $sampleArea->signature_reference = $validated['reference'];

        // if ($request->hasFile('signature')) {
        //     $filename = $request->file('signature')->getClientOriginalName();
        //     $request->file('signature')->storeAs('sample_area', $filename, 'public');
        //     $sampleArea->signature_path = $filename;
        //     $sampleArea->save();
        // }

        $sampleArea->save();

        return response()->json(['status' => 'success']);
    }

   public function filenotice(Request $request, $id)
{
    $form = SampleArea::where('id', $id)
        ->FilterByStatus("PPN_LULUS")
        ->with(['state', 'district', 'hub', 'penerima', 'sk'])  
        ->firstOrFail();

    $hq = CodeMaster::getSingleCodeMasterId('hq', $form->state_id);

    // Safely access nested values even if $hq is null
    $alamat = optional(optional($hq)->get('address'))->name_ms ?? '-';
    $email = optional(optional($hq)->get('email'))->name_ms ?? '-';
    $phone_num = optional(optional($hq)->get('phone_num'))->name_ms ?? '-';
    $fax_num = optional(optional($hq)->get('fax_num'))->name_ms ?? '-';

    $tarikh_lulus = optional(
        $form->history->where(
            'status_id',
            CodeMaster::getSingleCodeMasterId("sample_area_open", "PPN_LULUS")
        )->first()
    )->created_at;

    $tarikh_lulus_bm = $tarikh_lulus 
        ? Carbon::parse($tarikh_lulus)->locale('ms')->translatedFormat("d F Y") 
        : '-';

    $data = [
        'alamat' => str_replace("\r\n", "<br>", $alamat),
        'email' => $email,
        'phone_num' => $phone_num,
        'fax_num' => $fax_num,
        'tarikh_lulus' => $tarikh_lulus_bm,
        'rujukan' => $form->reference,
        'data' => $form,
    ];

    $pdf = Pdf::loadView('pdf.notice', $data)->setPaper('a4');
    $pdf->setOption('isPhpEnabled', true);

    return $pdf->stream(str_replace(['/', '\\'], '-', $form->reference) . '.pdf');
}


}
