<?php

namespace App\Http\Controllers\PP_GK_01\A;

use App\Mail\PP_GK_01\NotifyDecision;
use App\Mail\PP_GK_01\NotifyInspection;
use App\Models\CodeMaster;
use App\Models\culturedShell;
use App\Models\CulturedShellHistory;
use App\Models\GK_01_Application;
use App\Models\GK_01_ApplicationHistory;
use App\Models\ShellsQuota;
use App\Models\Vessel;
use App\Models\VesselLicenseApplication;
use App\Models\VesselLicenseApplicationFinance;
use App\Models\VesselLicenseApplicationHistory;
use App\Models\VesselLicenseApplicationShareholder;
use Arr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Audit;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Mail;
use Str;

class KdpDecisionController extends Controller
{
    protected $prefix_view;
    protected $prefix_route;
    protected $application_type;
    protected $user_type;
    protected $dokumen_sokongan;

    protected $allowed_status_form ;

    protected $semakan_status;
    protected $keputusan_status;

    public function __construct()
    {
        $this->application_type = 'A';
        $this->user_type = "kdp.";
        $this->prefix_view = "app.PP_GK_01.A.";
        $this->prefix_route = "PP_GK_01.A.";
        $this->allowed_status_form = ["FA_PATUH_SYARAT"];
        $this->semakan_status = ["KDP_SOKONG" => "DISOKONG","KDP_TIDAK_SOKONG"=>"TIDAK SOKONG","KDP_TIDAK_LENGKAP"=>"TIDAK LENGKAP"];
        $this->keputusan_status = ["KDP_LULUS" => "LULUS ","KDP_TIDAK_LULUS"=>"TIDAK LULUS"];
        $this->dokumen_sokongan = [
            "laporan_polis" => "Laporan Polis",
            "surat_akaun_kehilangan_ps" => "Surat Akaun Kehilangan Vesel Oleh Pemilik Vesel di hadapan Pesuruhjaya Sumpah",
            "Laporan_kdp" => "Laporan Siasatan oleh KDP",
            "surat_akaun_disahkan" => "Surat Akaun Kehilangan Vesel oleh pemilik vesel dan disahkan",
            "laporan_ppn" => "Laporan siasatan oleh PPN/PPLS/PPW",
            "laporan_kejadian" => "Laporan Kejadian kes oleh pihak berkuasa negara yang merampas vesel",
            "gambar_kejadian" => "Gambar kejadian/Vesel yang musnah atau lain-lain yang berkaitan yang disahkan.",
        ];
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function decision()
    {

        $application = GK_01_Application::with('user') 
                ->ApplicationType($this->application_type)
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.$this->user_type.'decisionform', ['id'=>$item->id]);
                    return $item;
                });
                
        
        $data = [
            'application' => $application,
            'prefix_route'=> $this->prefix_route,
            'user_type'=>$this->user_type
        ];

        return view($this->prefix_view.$this->user_type.'list', $data);
    }

    public function decisionform($id = null)
    {  
        $form = GK_01_Application::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_form)
                        ->with(['user','document'])->firstOrFail();
        
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $vessel_type = CodeMaster::getCodeMastersByType('vessel_type');
        $lastHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $form->id)
                                ->latest()
                                ->first();

        $secondHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $form->id)
                                ->latest()
                                ->skip(1)
                                ->first();

        $reasons = CodeMaster::getCodeMastersByType('application_reason');

        if ($lastHistory && in_array($lastHistory?->status?->code, array_keys($this->keputusan_status))) {
            $status[1] = $lastHistory;
        } else {
            $status[1] = null;
        }

        if ($secondHistory && in_array($secondHistory?->status?->code, array_keys($this->semakan_status))) {
            $status[0] = $secondHistory;
        } else {
            $status[0] = null;
        }

        $inspection = $form->inspection;
      
        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'user_type'=>$this->user_type,
            'form'=>$form,
            'states'=>$states,
            'nama_limbungan'=>$limbungan,
            'engine_brand'=>$engine_brand,
            'engine_type'=>$engine_type,
            'skin_type'=>$skin_type,
            'vessel_type'=>$vessel_type,
            'dokumen_sokongan'=>$this->dokumen_sokongan,
            'semakan_status'=>$this->semakan_status,
            'keputusan_status'=>$this->keputusan_status,
            'inspection'=>$inspection,
            'reasons'=>$reasons,
            'status'=>$status,
            'readonly'=>true
        ];

        return view($this->prefix_view.$this->user_type.'decisionview', $data);
        
    }

    public function savedecision(Request $request,$id){
        
        $data = $request->validate([
            'status.0' => ['required', Rule::in(array_keys($this->semakan_status))],
            'status.1' => ['required', Rule::in(array_keys($this->keputusan_status))],
            'review' => 'required|string'
        ],[
            'review.required' => 'Ulasan diperlukan.',
            'status.0.required' => 'Semakan diperlukan.',
            'status.1.required' => 'Keputusan diperlukan.'

        ]);

        $form = GK_01_Application::where('id',$id )
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->firstOrFail();       

        $status_id = $this->getApplicationStatus($data['status'][1]);

        if($request->input('actionType') == "submit"){
            $form->status_id = $status_id;

            if($data['status'] == "KDP_LULUS"){

                $mailDataArr = [
                    'name'  => $form->user->name,
                    'icno'  => $form->user->username, 
                ];
              
                Mail::to($form->user->email)->queue(new NotifyDecision($mailDataArr));

            }
        }
        
        $lastHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $form->id)
                                ->latest()
                                ->first();

        if (!$lastHistory || $lastHistory->status_id !== $status_id) {
            $form->history()->create([
                'status_id'   => $this->getApplicationStatus($data['status'][0]),
                'review'      => "-",
                'created_at'  => Carbon::now(),
                'created_by'  => auth()->user()->id,
            ]);

            $form->history()->create([
                'status_id'   => $status_id,
                'review'      => $data['review'],
                'created_at'  => Carbon::now()->addSecond(),
                'created_by'  => auth()->user()->id,
            ]);
        } else {
            $lastHistory->update([
                'review'      => $data['review'],
                'updated_at'  => Carbon::now(),
                'updated_by'  => auth()->user()->id,
            ]);
        }
       
        $form->save();

        Audit::log('vessel_application_'.$this->application_type, 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }

    protected function getApplicationStatus($code){
        $status = CodeMaster::getCodeMasterIdByTypeCode(GK_01_Application::status_code($this->application_type),$code);
        
        if(count($status) == 1){
            return $status[0];
        }
        return $status;
    }


}
