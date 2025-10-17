<?php

namespace App\Http\Controllers\Ppn;

use App\Http\Controllers\Controller;
use App\Mail\ShellQuotaPin;
use App\Models\CodeMaster;
use App\Models\SampleArea;
use App\Models\ShellsQuota;
use Carbon\Carbon;
use Hash;
use Illuminate\Http\Request;
use Mail;

class SampleAreaController extends Controller
{
    public function index(Request $request)
    {
        /** Status Yang Boleh dilihat di Senarai Permohonan
         *   3
         */

        $form = SampleArea::with('user')
                ->FilterBySearch($request->input('name'),$request->input('icno'))
                ->FilterByStatus("KCSPT_SOKONG")
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route('ppn.samplearea.view',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'form' => $form,
        ];

        return view('app.ppn.samplearealist', $data);
    }

    public function view($id)
    {
      
        $form = SampleArea::where('id',$id )->with('user','status','history')->first();

        $data = [
            'form' => $form,
        ];

        return view('app.ppn.sampleareaview', $data);
    }

    public function save(Request $request,$id){

        $data = $request->validate([
            'status' => 'required|in:PPN_LULUS,PPN_TIDAK_LULUS,PPN_TIDAK_LENGKAP',
            'review' => 'required'
        ], [
            'status.required' => 'Status permohonan wajib diisi.',
            'status.in' => 'Status permohonan tidak sah.',
            'review.required' => 'Ulasan wajib diisi.'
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

}
