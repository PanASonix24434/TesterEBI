<?php

namespace App\Http\Controllers\Kcl\Vessel;

use App\Models\CodeMaster;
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
    protected $prefix_view = "app.kcl.vessel.used.";
    protected $prefix_route = "kcl.vessel.used.";

    protected $allowed_status = ["PPL_LENGKAP","PK_TIDAK_LENGKAP"];
    protected $allowed_status_appeal = ["PPL_LENGKAP_RAYUAN","PK_TIDAK_LENGKAP_RAYUAN"];
    protected $allowed_zone = ['c','b'];

    protected $application_type = "used";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function formlist(Request $request)
    {

        $form = Kpv03VesselLicenseApplication::with('user')
                ->whereHas('vessel', function ($query) {
                    $query->whereIn('zone', $this->allowed_zone);
                })
                ->applicationType($this->application_type)
                ->FilterByStatus($this->application_type,$this->allowed_status)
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
                        ->FilterByStatus($this->application_type,$this->allowed_status)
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
            'status' => 'required|in:KCL_SOKONG,KCL_TIDAK_SOKONG,KCL_TIDAK_LENGKAP',
            'review' => 'required|string'
        ],[
            'review.required' => 'Ulasan diperlukan.',
            'status.required' => 'Status diperlukan.',
        ]);


        $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status)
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
            'status' => 'required|in:KCL_SOKONG_RAYUAN,KCL_TIDAK_SOKONG_RAYUAN,KCL_TIDAK_LENGKAP_RAYUAN',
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

}
