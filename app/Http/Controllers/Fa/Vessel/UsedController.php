<?php

namespace App\Http\Controllers\Fa\Vessel;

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
    protected $application_type = "used";
    
    protected $prefix_view = "app.fa.vessel.used.";
    protected $prefix_route = "fa.vessel.used.";

    protected $allowed_status_form = ["USER_HANTAR","KDP_TIDAK_LENGKAP"];
    protected $allowed_status_laporan = ["KDP_SAHKAN_PEMERIKSAAN"];
    protected $allowed_status_appeal = ["KDP_TIDAK_LENGKAP_RAYUAN"];

    
    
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
                    $item->url = route($this->prefix_route.'formview',['id'=>$item->id]);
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
            'readonly'  => true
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
                ->firstOrFail();

        if($form->$type == ""){
            return abort(404);
        }
        $filePath = storage_path('app/public/'.$form->$type);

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
            'id'=>'required',
            'status' => 'required|in:FA_LENGKAP,FA_TIDAK_LENGKAP',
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

        $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status_form)
                ->firstOrFail();       

        $status_id = CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$data['status']);

        $form->status_id = $status_id;
        $form->inspection_date = $data['inspection_date'];
        $form->need_inspection = $data['need_inspection'];
        $form->inspection_place = $data['inspection_place'];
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
            'readonly'  => true
        ];

        return view($this->prefix_view.'appealview', $data);
        
    }

    public function saveappeal(Request $request){

        $data = $request->validate([
            'id'     => 'required',
            'status' => 'required|in:FA_LENGKAP_RAYUAN,FA_TIDAK_LENGKAP_RAYUAN',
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
