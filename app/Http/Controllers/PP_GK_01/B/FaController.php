<?php

namespace App\Http\Controllers\PP_GK_01\B;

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
use Str;

class FaController extends Controller
{
    protected $prefix_view;
    protected $prefix_route;
    protected $application_type;
    protected $user_type;
    protected $dokumen_sokongan;
    protected $dokumen_tambahan;

    protected $allowed_status_form ;
    protected $allowed_status_appeal;

    protected $semakan_status;
    public function __construct()
    {
        $this->application_type = 'B';
        $this->user_type = "fa.";
        $this->prefix_view = "app.PP_GK_01.B.";
        $this->prefix_route = "PP_GK_01.B.";
        $this->allowed_status_form = ["USER_HANTAR","KDP_TIDAK_LENGKAP"];
        $this->allowed_status_appeal =  ["KDP_TIDAK_LENGKAP_RAYUAN"];
        $this->semakan_status = ["FA_LENGKAP" => "LENGKAP","FA_TIDAK_LENGKAP"=>"TIDAK LENGKAP"];
        $this->dokumen_sokongan = [
            "pelan_reka" => "Pelan Reka bentuk yang berskala.",
            "surat_pengesahan" => "Surat Pengesahan tukang vesel",
            "perjanjian_pelupusan" => "Perjanjian Pelupusan vesel Lama",
            "Salinan_sijil" => "Salinan Sijil Bukti Vesel Yang digunakan di luar industri perikanan",
            "dokumen_perolehan" => "Dokumen Perolehan Vesel",
            "salinan_rekod" => "Salinan Rekod Kesalahan terkini",
        ];

        $this->dokumen_tambahan = [
            "laporan_kejadian" => "Laporan kejadian kes oleh pihak berkuasa negara yang merampas vesel",
            "gambar_kejadian" => "Gambar kejadian/vesel yang musnah atau lain-lain yang berkaitan yang sah.",
            "laporan_polis" => "Laporan Polis"
        ];
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function list()
    {

        $application = GK_01_Application::with('user') 
                ->ApplicationType($this->application_type)
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.$this->user_type.'form', ['id'=>$item->id]);
                    return $item;
                });
                
        
        $data = [
            'application' => $application,
            'prefix_route'=> $this->prefix_route,
            'user_type'=>$this->user_type
        ];

        return view($this->prefix_view.$this->user_type.'list', $data);
    }

    public function form($id = null)
    {  
        $form = GK_01_Application::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_form)
                        ->with(['user','document'])->first();
        
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $vessel_type = CodeMaster::getCodeMastersByType('vessel_type');
        $lastHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $form->id)
                                ->latest()
                                ->first();

        if ($lastHistory && in_array($lastHistory?->status?->code, array_keys($this->semakan_status))) {
            $status = $lastHistory;
        } else {
            $status = null;
        }

        $reasons = CodeMaster::getCodeMastersByType('application_reason');

      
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
            'dokumen_tambahan'=>$this->dokumen_tambahan,
            'semakan_status'=>$this->semakan_status,
            'status'=>$status,
            'readonly'=>true,
            'reasons'=>$reasons
        ];

        return view($this->prefix_view.$this->user_type.'formview', $data);
        
    }

    public function savesemakan(Request $request,$id){
        
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->semakan_status))],
            'review' => 'required|string',
            'need_inspection' => 'required|in:1,0',
            'inspection_date' => 'required_if:need_inspection,1|nullable|date',
            'inspection_place' => 'required_if:need_inspection,1|nullable|string',
        ], [
            'status.required' => 'Status diperlukan.',
            'review.required' => 'Ulasan diperlukan.',
            'need_inspection.required' => 'Sila pilih sama ada perlu pemeriksaan atau tidak.',
            'inspection_date.required_if' => 'Tarikh Pemeriksaan LPI diperlukan apabila pemeriksaan diperlukan.',
            'inspection_place.required_if' => 'Lokasi Pemeriksaan diperlukan apabila pemeriksaan diperlukan.',
        ]);

        $form = GK_01_Application::where('id',$id )
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->firstOrFail();       

        $status_id = $this->getApplicationStatus($data['status']);
        $form->inspection_date = $data['inspection_date'];
        $form->need_inspection = $data['need_inspection'];
        $form->inspection_place = $data['inspection_place'];

        if($request->input('actionType') == "submit"){
            $form->status_id = $status_id;
        }
        
        $lastHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $form->id)
                                ->latest()
                                ->first();

        if (!$lastHistory || $lastHistory->status_id !== $status_id) {

            $form->history()->create([
                'status_id'   => $status_id,
                'review'      => $data['review'],
                'created_at'  => Carbon::now(),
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

    public function rayuan($id)
    {

        $form = GK_01_Application::where('id',$id)
                        ->applicationType($this->application_type)
                        ->filterByStatus($this->application_type,$this->allowed_status_appeal)
                        ->with(['user'])->firstOrFail();

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'user_type'=>$this->user_type,
            'form'=>$form,
        ];
   
        return view($this->prefix_view.$this->user_type.'rayuanview', $data);
    }


}
