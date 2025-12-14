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

class UserController extends Controller
{
    protected $prefix_view = "app.PP_GK_01.B.";
    protected $prefix_route = "PP_GK_01.B.";

    protected $application_type = 'B';


    protected $dokumen_sokongan = [
        "pelan_reka" => "Pelan Reka bentuk yang berskala.",
        "surat_pengesahan" => "Surat Pengesahan tukang vesel",
        "perjanjian_pelupusan" => "Perjanjian Pelupusan vesel Lama",
        "Salinan_sijil" => "Salinan Sijil Bukti Vesel Yang digunakan di luar industri perikanan",
        "dokumen_perolehan" => "Dokumen Perolehan Vesel",
        "salinan_rekod" => "Salinan Rekod Kesalahan terkini",
    ];

    protected $dokumen_tambahan = [
        "laporan_kejadian" => "Laporan kejadian kes oleh pihak berkuasa negara yang merampas vesel",
        "gambar_kejadian" => "Gambar kejadian/vesel yang musnah atau lain-lain yang berkaitan yang sah.",
        "laporan_polis" => "Laporan Polis"
    ];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function list()
    {
        $rayuan_code = ["KDP_TIDAK_LULUS","PPN_TIDAK_LULUS_RAYUAN","PPW_TIDAK_LULUS_RAYUAN","FA_TIDAK_LENGKAP_RAYUAN"];
        $lulus_code = ["PK_LULUS_RAYUAN","PPN_LULUS"];

        $application = GK_01_Application::with('user') 
                ->where('created_by',auth()->user()->id)
                ->ApplicationType($this->application_type)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) use ($rayuan_code,$lulus_code) {
                    $item->url = route($this->prefix_route.'form', ['id'=>$item->id]);

                    $item->rayuan = false;
                    if(in_array($item->status->code, $rayuan_code)) {
                        $item->rayuan = route($this->prefix_route.'appeal',['id'=>$item->id]);
                    }

                    $item->lulus =false;
                    if(in_array($item->status->code, $lulus_code)) {
                        $item->lulus = route($this->prefix_route.'filekeputusan',['id'=>$item->id]);
                    }
                    return $item;
                });
        
        $data = [
            'application' => $application,
            'prefix_route'=> $this->prefix_route
        ];

        return view($this->prefix_view.'user.list', $data);
    }

    public function form($id = null)
    {
       $query = GK_01_Application::query()
            ->where('created_by', auth()->id())
            ->applicationType($this->application_type)
            ->with(['user','document']);

        if ($id) {
            $query->where('id', $id);
        } else {
            $query->filterByStatus($this->application_type,"USER_DRAF");
        }

        $form = $query->first();
        
        $canedit = $this->getApplicationStatus(["USER_DRAF","FA_TIDAK_LENGKAP"]);
       
        $status_id = $form?->status_id;
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $vessel_type = CodeMaster::getCodeMastersByType('vessel_type');
        $reasons = CodeMaster::getCodeMastersByType('application_reason');

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
            'states'=>$states,
            'nama_limbungan'=>$limbungan,
            'engine_brand'=>$engine_brand,
            'engine_type'=>$engine_type,
            'skin_type'=>$skin_type,
            'vessel_type'=>$vessel_type,
            'dokumen_sokongan'=>$this->dokumen_sokongan,
            'dokumen_tambahan'=>$this->dokumen_tambahan,
            'reasons'=>$reasons
        ];

        if (is_null($status_id) || in_array($status_id, $canedit)) {
            $data['readonly'] = false;
            return view($this->prefix_view.'user.form', $data);
        } else {
            $data['readonly'] = true;
            return view($this->prefix_view.'user.formview', $data);
        }

    }

    public function saveform(Request $request,$vessel, $id = null){
    

        $data = $request->validate([
            'form_type'     => 'required|string',
            'actionType'    => 'required|string',
        ]);

        $form_type = $data['form_type'];

        $dataToUpdate['application'] = [];
        $dataToUpdate['document'] = [];

        
        if ($form_type === 'form_maklumat_permohonan') {
            $dataToUpdate = $this->saveformmaklumatpermohonan($request);
        }
        else if($form_type == 'form_maklumat_enjin'){
            $dataToUpdate = $this->saveformmaklumatenjin($request);
        }
        else if($form_type == 'form_maklumat_kulit_vesel'){
            
            $dataToUpdate = $this->saveformmaklumatkulit($request);
        }
        else if($form_type == 'form_dokumen_sokongan'){
            $dataToUpdate = $this->saveformdokumensokongan($request);
        }
        else{
            return response(status:500);
        }

        $completed = false;

        $status_id = $this->getApplicationStatus('USER_DRAF');
        if($request->input('actionType') == "submit"){
            $dataToUpdate['application']['status_id'] = $this->getApplicationStatus('USER_HANTAR');
            $completed = true; 
        }
        else{
            $dataToUpdate['application']['status_id'] = $this->getApplicationStatus('USER_DRAF'); 
        }    

        $dataToUpdate['application']['application_type'] = $this->application_type;
        $record = GK_01_Application::updateOrCreate(
            ['application_type'=>$this->application_type,'status_id'=>$status_id], 
            $dataToUpdate['application']
        );

        if(empty($record->ref_no)){
            $ref_no = "GK-01-".$dataToUpdate['application']['application_type'].'-'.date('Y').'-'.auth()->user()->username.'-';
            $ref_no .= GK_01_Application::where('created_by',auth()->user()->id)->applicationType($this->application_type)->count();
            $record->ref_no = $ref_no;
            $record->save();
        }

        if(!empty($dataToUpdate['document'])){
            foreach($dataToUpdate['document'] as $document){
                $record->document()->updateOrCreate(
                    ['type'=>$document['type']],
                    $document
                );
            }
        }

        $lastHistory = GK_01_ApplicationHistory::where('gk01_applications_id', $record->id)
                                ->latest()
                                ->first();

        $action = "update";
        if (!$lastHistory || $lastHistory->status_id !== $record->status_id) {
            GK_01_ApplicationHistory::create([
                'gk01_applications_id' => $record->id,
                'status_id' => $record->status_id,
                'review' => "-",
                'created_by' => auth()->user()->id,
            ]);

            if($this->getApplicationStatus('USER_DRAF') == $record->status_id){
                $action = 'create';
            }
            else{
                $action = "submit";
            }
            
        }
        
        Audit::log('gk_01_application_new', $action, $dataToUpdate);

        return response()->json([
            'success' => true,
            'id' => $record->id, 
            'completed' => $completed
        ]);
    }

    protected function saveformmaklumatpermohonan(Request $request){
       
        $data = $request->validate([
            'reason'               =>'required',
            'reason_other'          =>'required_if:reason,lain|nullable|string',

            'vessel_type'           => 'required|uuid',
            'hull_type'             => 'required|uuid',
            'has_grant'             => 'required|in:0,1',

            'grant_serial_number'   => 'required_if:has_grant,1|nullable|string|max:100',

            'grant_disposal_hull'   => 'required_if:has_grant,0|nullable|uuid',
            'grant_vessel_number'   => 'required_if:has_grant,0|nullable|string|max:100',

            'state_id'              => 'required_if:vessel_type_info,Baru|nullable|uuid',
            'shipyard_id'           => 'required_if:vessel_type_info,Baru|nullable',
            'shipyard_other_name'   => 'required_if:shipyard_id,lain-lain|nullable|string|max:255',
            'build_cost'            => 'required_if:vessel_type_info,Baru|nullable|numeric|min:0',

            'vessel_reg_no'         => 'required_if:vessel_type_info,Terpakai|nullable|string|max:100',
        ], [
            'vessel_type.required' => 'Sila pilih jenis vesel.',
            'vessel_type.uuid' => 'Jenis vesel tidak sah.',

            'hull_type.required' => 'Sila pilih jenis kulit.',
            'hull_type.uuid' => 'Jenis kulit tidak sah.',

            'has_grant.required' => 'Sila pilih sama ada ada geran atau tidak.',
            'has_grant.in' => 'Nilai pilihan geran tidak sah.',

            'grant_serial_number.required_if' => 'No Siri Geran diperlukan jika ada geran.',
            'grant_serial_number.string' => 'No Siri Geran mesti dalam format teks.',
            'grant_serial_number.max' => 'No Siri Geran tidak boleh melebihi 100 aksara.',

            'grant_disposal_hull.required_if' => 'Cara pelupusan kulit asal diperlukan jika tiada geran.',
            'grant_disposal_hull.uuid' => 'Cara pelupusan kulit asal tidak sah.',
            'grant_vessel_number.required_if' => 'No Vesel diperlukan jika tiada geran.',
            'grant_vessel_number.string' => 'No Vesel mesti dalam format teks.',
            'grant_vessel_number.max' => 'No Vesel tidak boleh melebihi 100 aksara.',

            'state_id.required_if' => 'Negeri diperlukan jika vesel baru.',
            'state_id.uuid' => 'Negeri tidak sah.',
            'shipyard_id.required_if' => 'Sila pilih limbungan jika vesel baru.',
            'shipyard_other_name.required_if' => 'Sila nyatakan nama limbungan lain.',
            'shipyard_other_name.string' => 'Nama limbungan mesti dalam format teks.',
            'shipyard_other_name.max' => 'Nama limbungan tidak boleh melebihi 255 aksara.',
            'build_cost.required_if' => 'Kos pembinaan diperlukan jika vesel baru.',
            'build_cost.numeric' => 'Kos pembinaan mesti dalam format nombor.',
            'build_cost.min' => 'Kos pembinaan mesti sekurang-kurangnya 0.',

            'vessel_reg_no.required_if' => 'No pendaftaran vesel diperlukan jika vesel terpakai.',
            'vessel_reg_no.string' => 'No pendaftaran vesel mesti dalam format teks.',
            'vessel_reg_no.max' => 'No pendaftaran vesel tidak boleh melebihi 100 aksara.',
        ]);


        $datatoUpdate['application'] = $data;
        
        return $datatoUpdate;
        
    }

    protected function saveformmaklumatenjin(Request $request){
        $data = $request->validate([
            'engine_brand' => 'required',
            'engine_type' => 'required|string|max:100',
            'engine_model.*' => 'required|string|max:100',
            'engine_horse_power.*' => 'required|numeric|min:1',
            'engine_serial_number.*' => 'required|string|max:100',
        ], [
            'engine_brand.required' => 'Sila pilih jenama enjin.',
            'engine_type.required' => 'Sila masukkan jenis enjin.',
            'engine_model.required' => 'Sila masukkan model enjin.',
            'engine_horse_power.required' => 'Sila masukkan kuasa kuda.',
            'engine_horse_power.numeric' => 'Kuasa kuda mesti dalam nombor.',
            'engine_serial_number.required' => 'Sila masukkan nombor siri enjin.',
        ]);

        $datatoUpdate['application'] = $data;

        return $datatoUpdate;
    }

    protected function saveformmaklumatkulit(Request $request){
        $data = $request->validate([
            'hull_length' => 'required|numeric|min:0.1',
            'hull_width'  => 'required|numeric|min:0.1',
            'hull_depth'  => 'required|numeric|min:0.1',
            'hull_grt'    => 'nullable|numeric|min:0',
        ], [
            'hull_length.required' => 'Sila masukkan panjang vesel.',
            'hull_length.numeric'  => 'Nilai panjang mesti dalam nombor.',
            'hull_length.min'      => 'Panjang mestilah lebih besar daripada sifar.',

            'hull_width.required'  => 'Sila masukkan lebar vesel.',
            'hull_width.numeric'   => 'Nilai lebar mesti dalam nombor.',
            'hull_width.min'       => 'Lebar mestilah lebih besar daripada sifar.',

            'hull_depth.required'  => 'Sila masukkan dalam vesel.',
            'hull_depth.numeric'   => 'Nilai dalam mesti dalam nombor.',
            'hull_depth.min'       => 'Dalam mestilah lebih besar daripada sifar.',

            'hull_grt.numeric'     => 'Nilai muatan mesti dalam nombor.',
        ]);

        $datatoUpdate['application'] = $data;

        return $datatoUpdate;
    }

    protected function saveformdokumensokongan(Request $request){

        $datatoUpdate = [];
        $rules = [];
        $messages = [];

        foreach ($this->dokumen_sokongan as $key => $label) {
            $rules["dokumen_sokongan.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
            $messages["dokumen_sokongan.$key.required"] = "$label wajib dimuat naik.";
            $messages["dokumen_sokongan.$key.file"] = "$label mesti fail yang sah.";
            $messages["dokumen_sokongan.$key.mimes"] = "$label mesti dalam format PDF, JPG, JPEG, atau PNG.";
            $messages["dokumen_sokongan.$key.max"] = "$label mesti kurang daripada 5MB.";
        }

        foreach ($this->dokumen_tambahan as $key => $label) {
            $rules["dokumen_sokongan.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
            $messages["dokumen_sokongan.$key.required"] = "$label wajib dimuat naik.";
            $messages["dokumen_sokongan.$key.file"] = "$label mesti fail yang sah.";
            $messages["dokumen_sokongan.$key.mimes"] = "$label mesti dalam format PDF, JPG, JPEG, atau PNG.";
            $messages["dokumen_sokongan.$key.max"] = "$label mesti kurang daripada 5MB.";
        }

        $data = $request->validate($rules, $messages);

        foreach ($data['dokumen_sokongan'] as $key => $file) {
            if ($file->isValid()) {
                $filename = $key . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('dokumen_sokongan', $filename, 'public');

                $datatoUpdate['document'][] = [
                    'type' => $key,
                    'document_name' => $file->getClientOriginalName(),
                    'document_path' => $path,
                ];
            }
        }

        return $datatoUpdate;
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
                        ->filterByStatus($this->application_type,["PPN_TIDAK_LULUS","PK_TIDAK_LULUS_RAYUAN"])
                        ->with(['user'])->firstOrFail();

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
           
        ];
   
        return view($this->prefix_view.'user.rayuanview', $data);
    }

    protected function saverayuan(Request $request,$id){
      $data = $request->validate([
                    'fail_sokongan_rayuan' => 'required|file|mimes:pdf',
                    'sebab_rayuan' => 'required|string',
                    'actionType'=>'required'
                ], [
                    'fail_sokongan_rayuan.required' => 'Dokumen sokongan diperlukan.',
                    'fail_sokongan_rayuan.file' => 'Dokumen sokongan mesti dalam bentuk fail.',
                    'fail_sokongan_rayuan.mimes' => 'Dokumen sokongan mesti dalam format PDF.',
                    'sebab_rayuan.required' => 'Sebab atau justifikasi rayuan diperlukan.',
                    'sebab_rayuan.string' => 'Sebab rayuan mesti dalam bentuk teks.'
                ]);
                
        $form = GK_01_Application::where('id',$id)
                    ->where('created_by',auth()->id())
                    ->applicationType($this->application_type)
                    ->filterByStatus($this->application_type,["PPN_TIDAK_LULUS","PK_TIDAK_LULUS_RAYUAN"])
                    ->with(['user'])->firstOrFail();

        $form->fail_sokongan_rayuan = $data['fail_sokongan_rayuan']->store('application/gk_01/A/sokongan', 'public');
        $form->sebab_rayuan = $data['sebab_rayuan'];

        $completed = false;
        if($data['actionType'] == "submit"){
            $status = "USER_HANTAR_RAYUAN";
           
            if($form?->user?->entity?->state_code == "13"){
                $status = "USER_HANTAR_SARAWAK_RAYUAN";
            }

            $completed = true;
            $form->status_id = $this->getApplicationStatus($status);

            $form->history()->create([
                'status_id' => $form->status_id,
                'review' => "-",
                'created_by' => auth()->user()->id,
            ]);

        }
        $form->save();
        
        return response()->json([
            'completed' => $completed
        ]);
    }

}
