<?php

namespace App\Http\Controllers\Kdp\Vessel;

use App\Models\CodeMaster;
use App\Models\User;
use App\Models\Vessel;
use App\Models\Kpv03VesselLicenseApplication;
use App\Models\Kpv03VesselLicenseApplicationHistory;
use Arr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Audit;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;

class UsedController extends Controller
{
    protected $prefix_view = "app.kdp.vessel.used.";
    protected $prefix_route = "kdp.vessel.used.";

    protected $allowed_status_form = ['FA_PATUH_SYARAT',"PPW_TIDAK_LENGKAP","KCSPT_TIDAK_LENGKAP"];
    protected $allowed_status_appeal = ['FA_LENGKAP_RAYUAN',"PPW_TIDAK_LENGKAP_RAYUAN"];
    protected $allowed_status_verify = ["FA_LENGKAP"];

    protected $application_type = 'used';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function formlist(Request $request)
    {

        $form = Kpv03VesselLicenseApplication::with('user')
                ->applicationType($this->application_type)
                ->FilterByStatus($this->application_type,$this->allowed_status_form)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.'supportview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form' => $form,
        ];

        return view($this->prefix_view.'formlist', $data);
    }

    public function form($id)
    {

        $form = Kpv03VesselLicenseApplication::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_form)
                        ->with(['user','finance','information','history','vessel','inspection'])->firstOrFail();

        $vesel = $form->vessel;
       
        $religion = CodeMaster::getCodeMastersByType("religion");
        $race = CodeMaster::getCodeMastersByType("race");
        $maritial = CodeMaster::getCodeMastersByType('marital_status');
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::createFromDate(null, $m,1)->translatedFormat('F');
        });
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $district = CodeMaster::getCodeMastersByType('district');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $item = CodeMaster::getCodeMastersByType('item');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $category = CodeMaster::getCodeMastersByType('category_ownership');
    
        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
            'vessel'=>$vesel,
            'religion'=>$religion,
            'race'=>$race,
            'maritial'=>$maritial,
            'month'=>$months,
            'states'=>$states,
            'nama_limbungan'=>$limbungan,
            'district'=>$district,
            'engine_brand'=>$engine_brand,
            'engine_type'=>$engine_type,
            'item'=>$item,
            'skin_type'=>$skin_type,
            'category_ownership'=>$category,
            'readonly'  => true,
            'inspection'=>$form->inspection
        ];

        return view($this->prefix_view.'formview', $data);
        
    }

    public function file(Request $request){
        
        $data = $request->validate([
            'id'=>'required|string',
            'type'=>'required|string',
        ]);

        $id = $data['id'];
        $type = $data['type'];

        $form = Kpv03VesselLicenseApplication::where('id',$id )
                ->applicationType($this->application_type)
                ->where('created_by',auth()->id())
                ->firstOrFail();

        if($form->$type == ""){
            return abort(404, );
        }

        $data  = $form->$type;

        if($type == "fail_sokongan"){
            $data = $form->$type[$request->index];
        }      

        $filePath = storage_path('app/public/'.$data);

        if (!file_exists($filePath)) {
            return abort(404, );
        }
    
        if (request()->has('download')) {
            return response()->download($filePath);
        }
    
        return response()->file($filePath, [
            'Content-Type' => mime_content_type($filePath),
            'Content-Disposition' => 'inline'
        ]);
    }

    public function savesemakan(Request $request){

        $data = $request->validate([
            'id'     => 'required',
            'status' => 'required|in:KDP_SOKONG,KDP_TIDAK_SOKONG,KDP_TIDAK_LENGKAP',
            'review' => 'required|string'
        ],[
            'review.required' => 'Ulasan diperlukan.',
            'status.required' => 'Status diperlukan.',
        ]);


        $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->with('vessel.entity')
                ->firstOrFail();  

        // state 13 = sarawak
        if($data['status'] == "KDP_SOKONG" && $form->vessel->entity->state_code == "13"){
            $data['status'] = "KDP_SARAWAK_SOKONG";
        }

        $status_id = CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$data['status']);

        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('vessel_application_'.$this->application_type, 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }
    

    protected function getApplicationStatus($code){
        $status =  CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$code);
        
        if(count($status) == 1){
            return $status[0];
        }
        return $status;
    }

    public function appeallist(Request $request)
    {

        $form = Kpv03VesselLicenseApplication::with('user')
                ->applicationType($this->application_type)
                ->FilterByStatus($this->application_type,$this->allowed_status_appeal)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.'appealview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form' => $form,
        ];

        return view($this->prefix_view.'formlist', $data);
    }

    public function formappeal($id)
    {

        $form = Kpv03VesselLicenseApplication::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_appeal)
                        ->with(['user','finance','information','history','vessel'])
                        ->firstOrFail();

        $vesel = $form->vessel;
       
        $religion = CodeMaster::getCodeMastersByType("religion");
        $race = CodeMaster::getCodeMastersByType("race");
        $maritial = CodeMaster::getCodeMastersByType('marital_status');
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::createFromDate(null, $m,1)->translatedFormat('F');
        });
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $district = CodeMaster::getCodeMastersByType('district');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $item = CodeMaster::getCodeMastersByType('item');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $category = CodeMaster::getCodeMastersByType('category_ownership');

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
            'vessel'=>$vesel,
            'religion'=>$religion,
            'race'=>$race,
            'maritial'=>$maritial,
            'month'=>$months,
            'states'=>$states,
            'nama_limbungan'=>$limbungan,
            'district'=>$district,
            'engine_brand'=>$engine_brand,
            'engine_type'=>$engine_type,
            'item'=>$item,
            'skin_type'=>$skin_type,
            'category_ownership'=>$category,
            'readonly'  => true,
            'inspection'=>$form->inspection
        ];

        return view($this->prefix_view.'appealview', $data);
        
    }

    public function saveappeal(Request $request){

        $data = $request->validate([
            'id'     => 'required',
            'status' => 'required|in:KDP_SOKONG_RAYUAN,KDP_TIDAK_SOKONG_RAYUAN,KDP_TIDAK_LENGKAP_RAYUAN',
            'review' => 'required|string'
        ],[
            'review.required' => 'Ulasan diperlukan.',
            'status.required' => 'Status diperlukan.',
        ]);

        $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status_appeal)
                ->with('vessel.entity')
                ->firstOrFail();  

        $status_id = CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$data['status']);

        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => $data['review'],
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('vessel_application_'.$this->application_type, 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }


    public function verifylist(Request $request)
    {

        $form = Kpv03VesselLicenseApplication::with('user')
                ->applicationType($this->application_type)
                ->FilterByStatus($this->application_type,$this->allowed_status_verify)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.'verifyview',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form' => $form,
        ];

        return view($this->prefix_view.'formlist', $data);
    }

    public function formverify($id)
    {

        $form = Kpv03VesselLicenseApplication::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_verify)
                        ->with(['user','finance','information','history','vessel'])->firstOrFail();

        $vesel = $form->vessel;
       
        $religion = CodeMaster::getCodeMastersByType("religion");
        $race = CodeMaster::getCodeMastersByType("race");
        $maritial = CodeMaster::getCodeMastersByType('marital_status');
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::createFromDate(null, $m,1)->translatedFormat('F');
        });
        $states = CodeMaster::getCodeMastersByType("state");
        $limbungan = CodeMaster::getCodeMastersByType('hub');
        $district = CodeMaster::getCodeMastersByType('district');
        $engine_brand = CodeMaster::getCodeMastersByType('engine_brand');
        $engine_type = CodeMaster::getCodeMastersByType('engine_type');
        $item = CodeMaster::getCodeMastersByType('item');
        $skin_type = CodeMaster::getCodeMastersByType('skin_type');
        $category = CodeMaster::getCodeMastersByType('category_ownership');
        
        $peranan = ["ppd"=> "Pembantu Perikanan Daerah", "kdp"=>"Ketua Daerah Perikanan"];
        
        $pegawai = User::select(['id','name'])->get();
        
        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
            'vessel'=>$vesel,
            'religion'=>$religion,
            'race'=>$race,
            'maritial'=>$maritial,
            'month'=>$months,
            'states'=>$states,
            'nama_limbungan'=>$limbungan,
            'district'=>$district,
            'engine_brand'=>$engine_brand,
            'engine_type'=>$engine_type,
            'item'=>$item,
            'skin_type'=>$skin_type,
            'category_ownership'=>$category,
            'peranan'=>$peranan,
            'pegawai'=>$pegawai,
            'readonly'  => true
        ];

        return view($this->prefix_view.'verifyview', $data);
        
    }

    public function saveverify(Request $request){

        $data = $request->validate([
            'id'     => 'required',
            'inspection_date' => 'required|date_format:Y-m-d\TH:i',
            'inspection_by'   => 'required|array|min:1',
            'inspection_by.*' => 'required'
        ],[
            'id.required' => 'ID diperlukan.',
            'inspection_date.required' => 'Tarikh pemeriksaan diperlukan.',
            'inspection_date.date_format' => 'Tarikh pemeriksaan mesti dalam format Y-m-d\TH:i.',
            'inspection_by.required' => 'Pemeriksa diperlukan.',
            'inspection_by.min'      => 'Sekurang-kurangnya satu pemeriksa mesti dipilih.',
            'inspection_by.*.required' => 'Setiap pemeriksa mesti diisi.',
        ]);

        $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status_verify)
                ->with('vessel.entity')
                ->firstOrFail();  

        $inspection_by = array_map(function ($role, $inspector) {
            return [
                'peranan' => $role,
                'id'      => $inspector
            ];
        }, $request->peranan, $request->inspection_by);

        $status_id = CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),"KDP_SAHKAN_PEMERIKSAAN");
        $form->inspection_date = $data['inspection_date'];
        $form->inspection_by = $inspection_by;
        $form->status_id = $status_id;
        $form->history()->create([
            'status_id' => $status_id,
            'review' => "-",
            'created_at' => Carbon::now(),
            'created_by' => auth()->user()->id,
        ]);
        $form->save();

        Audit::log('vessel_application_'.$this->application_type, 'create', $data);

        return response()->json([
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }
}
