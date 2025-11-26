<?php

namespace App\Http\Controllers\Vessel;

use App\Models\CodeMaster;
use App\Models\culturedShell;
use App\Models\CulturedShellHistory;
use App\Models\ShellsQuota;
use App\Models\Vessel;
use App\Models\Kpv03VesselLicenseApplication;
use App\Models\Kpv03VesselLicenseApplicationFinance;
use App\Models\Kpv03VesselLicenseApplicationHistory;
use App\Models\Kpv03VesselLicenseApplicationShareholder;
use Arr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Audit;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Str;

class NewController extends Controller
{
    protected $prefix_view = "app.vessel.license.new.";
    protected $prefix_route = "vessel.license.new.";

    protected $application_type = 'new';


    public function index()
    {

        $new = Kpv03VesselLicenseApplication::with('user')
                ->where('created_by',auth()->user()->id)
                ->ApplicationType($this->application_type)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.'form', ['vessel'=>$item->vessel_id,'id'=>$item->id]);
                    return $item;
                });

        $data = [
            'new' => $new,
        ];

        return view($this->prefix_view.'listnew', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function list()
    {

        $profileUser = auth()?->user()?->profile_user()->first();
        
        $form = $profileUser?->vessels()
            ->whereDate('start_date','<=',now())
            ->whereDate('end_date','>=',now())
            ->sortable()
            ->paginate(10)
            ->through(function ($item) {
                
                $item->url = route($this->prefix_route.'form', ['vessel' => $item->id]);
                $item->max = strtolower($item->zone) == "c2" ? 2 : 1;
                $item->total_app = Kpv03VesselLicenseApplication::applicationType('new')->where('vessel_id',$item->id)->where('created_by',auth()->id())->count();
                //TODO - CHANGE TO REAL DISTRICT AND HUB
                $item->district = CodeMaster::getCodeMasterByTypeParent('district',$item?->entity?->state?->id)->first();
                $item->pengkalan = CodeMaster::getCodeMasterByTypeParent('hub',$item?->district?->id)->first();
                
                
                return $item;
            });
        
        $data = [
            'form' => $form,
            'profile_user'=>$profileUser
        ];

        return view($this->prefix_view.'list', $data);
    }

    public function form($vesel,$id = null)
    {
        $vesel = Vessel::where('id',$vesel)->first();

        $form = Kpv03VesselLicenseApplication::where('id',$id)
                        ->where('vessel_id',$vesel->id)
                        ->applicationType($this->application_type)
                        ->with(['user','finance','information'])->first();
        $max = strtolower($form?->vessel?->zone) == "c2" ? 2 : 1;
        $total_app = Kpv03VesselLicenseApplication::applicationType('new')->where('vessel_id',$form?->vessel_id)->where('created_by',auth()->id())->count();

        if($total_app >= $max && $id == null){
            abort(404);
        }

        $canedit = $this->getApplicationStatus(["USER_DRAF","FA_TIDAK_LENGKAP"]);
       
        $status_id = $form?->status_id;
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
        ];

        if (is_null($status_id) || in_array($status_id, $canedit)) {
            $data['readonly'] = false;
            return view($this->prefix_view.'form', $data);
        } else {
            $data['readonly'] = true;
            return view($this->prefix_view.'formview', $data);
        }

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

    public function saveform(Request $request,$vessel, $id = null){
        $data = $request->validate([
            'form_type'     => 'required|string',
            'actionType'    => 'required|string',
        ]);

        $form_type = $data['form_type'];

        $dataToUpdate['application'] = [];
        $dataToUpdate['finance'] = [];


        if ($form_type === 'individu') {

            $dataToUpdate = $this->saveformindividu($request);
            $dataToUpdate['application']['type']= $form_type;
            
        }
        else if($form_type == 'syarikat'){

            $dataToUpdate = $this->saveformsyarikat($request);
            $dataToUpdate['application']['type']= $form_type;

        }
        else if($form_type == 'maklumat_pemohon'){
            
            $dataToUpdate = $this->saveformmaklumat($request);
        }
        else if($form_type == 'dokumen_permohonan'){
            $dataToUpdate = $this->saveformdokumen($request);
        }
        else if($form_type == 'perakuan'){
            $dataToUpdate = $this->saveformperakuan($request);
        }
        else{
            return response(status:500);
        }
        $completed = false;

     
        if($request->input('actionType') == "submit"){
            $dataToUpdate['application']['status_id'] = $this->getApplicationStatus('USER_HANTAR');
            $completed = true; 
        }
        else{
            $dataToUpdate['application']['status_id'] = $this->getApplicationStatus('USER_DRAF');
        }

        $dataToUpdate['application']['vessel_id'] = $vessel;

        $dataToUpdate['application']['application_type'] = $this->application_type;
        
        $record = Kpv03VesselLicenseApplication::updateOrCreate(
            ['id' => $id], 
            $dataToUpdate['application']
        );

        if(!empty($dataToUpdate['finance'])){
            

            foreach($dataToUpdate['finance'] as $finance){
                $id = $finance['id'] ?? null;
                unset($finance['id']);

                $record->finance()->updateOrCreate(
                ['id'=>$id],
                $finance
                );
            }

            
        }

        if(!empty($dataToUpdate['pemegang'])){
            $record->shareholders()->delete();
            $record->shareholders()->createMany($dataToUpdate['pemegang']);
        }

        if(!empty($dataToUpdate['pengarah'])){
            $record->directors()->delete();
            $record->directors()->createMany($dataToUpdate['pengarah']);
        }

        if(!empty($dataToUpdate['benefisial'])){
            $record->beneficialOwners()->delete();
            $record->beneficialOwners()->createMany($dataToUpdate['benefisial']);
        }

        if(!empty($dataToUpdate['information'])){
            $record->information()->updateOrCreate(
                ['vessel_license_applications_id'=>$record->id],
                $dataToUpdate['information']
            );
        }

        if(empty($record->ref_no)){
            $ref_no = "V-".$dataToUpdate['application']['application_type'].'-'.date('Y').'-'.auth()->user()->username.'-';
            $ref_no .= Kpv03VesselLicenseApplication::where('created_by',auth()->user()->id)->applicationType($this->application_type)->count();
            $record->ref_no = $ref_no;
            $record->save();
        }

        $lastHistory = Kpv03VesselLicenseApplicationHistory::where('vessel_license_applications_id', $record->id)
                                ->latest()
                                ->first();

        $action = "update";
        if (!$lastHistory || $lastHistory->status_id !== $record->status_id) {
            Kpv03VesselLicenseApplicationHistory::create([
                'vessel_license_applications_id' => $record->id,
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
        
        Audit::log('cultured_application_new', $action, $dataToUpdate);

        return response()->json([
            'success' => true,
            'id' => $record->id, 
            'completed' => $completed
        ]);
    }

    protected function saveformindividu(Request $request){
        $request->merge([
            'involvement_status' => $request->input('involvement_status', 0)
        ]);

        $data = $request->validate([
            "name"                => "required|string",
            "no_kp"               => "required|integer",
            "address_1"           => 'required|string',
            "address_2"           => 'required|string',
            "age"                 => "required|integer",
            "poskod"              => 'required|integer',
            "phone_no"            => 'required|string',
            "district_id"            => 'required|string',
            "state_id"               => 'required|string',
            'office_no'           => 'required|string',
            'bumiputera'          => 'required|in:1,0',
            'religion_id'            => 'required|string',
            'race_id'                => 'required|string',
            'oku'                 => 'required|string',
            'marital_id'            => 'required|string',
            'involvement_status'     => 'required|boolean',

            'quantity_vessel'     => 'required_if:involvement_status,1|nullable|numeric',
            'industry'            => 'required_if:involvement_status,1|nullable|array|min:1',
            'industry.*'          => 'required_if:involvement_status,1|nullable|string',
            'industry_other'  => [
                'nullable',
                Rule::requiredIf(function () use ($request) {
                    return $request->involvement_status === '1' &&
                        is_array($request->industry) &&
                        in_array('Lain-lain', $request->industry);
                }),
                'string',
            ],

            'finance'                     => 'required|array|min:1',
            'finance.*'                   => 'required|array',
            'finance.*.id'                => 'nullable|string',
            'finance.*.bank_name'         => 'required|string',
            'finance.*.bulan'             => 'required|array|size:3',
            'finance.*.bulan.*'           => 'required|string',
            'finance.*.debit'           => 'required|array|size:3',
            'finance.*.debit.*'         => 'required|string',
            'finance.*.credit'           => 'required|array|size:3',
            'finance.*.credit.*'         => 'required|string',
            'finance.*.rekod'             => 'required|boolean',
            
            'email'                       => 'required|email'
        ], [
            'office_no.required'           => 'No. Telefon (Pejabat) Diperlukan.',
            'bumiputera.required'          => 'Status Bumiputera Diperlukan.',
            'religion_id.required'            => 'Agama Diperlukan.',
            'race_id.required'                => 'Bangsa Diperlukan.',
            'oku.required'                 => 'Status OKU Diperlukan.',
            'marital_id.required'            => 'Status perkahwinan Diperlukan.',
            'terlibat_status.required'     => 'Status penglibatan Diperlukan.',
            'quantity_vessel.required_if'  => 'Kuantiti vesel Diperlukan .',
            'quantity_vessel.numeric'      => 'Kuantiti vesel mesti dalam nombor.',
            'industry.required_if'         => 'Sila pilih sekurang-kurangnya satu industri .',
            'industry.*.required_if'       => 'Setiap jenis industri Diperlukan.',
            'industry_other.required_if'   => 'Industri lain-lain Diperlukan.',
            
            'finance.required'            => 'Maklumat kewangan wajib diisi.',
            'finance.*.bank_name.required'=> 'Nama bank wajib diisi.',
            'finance.*.bulan.required'    => 'Bulan wajib diisi.',
            'finance.*.bulan.*.required'  => 'Setiap bulan wajib dipilih.',
            'finance.*.debit.required'  => 'Penutup Baki Debit (RM) wajib diisi.',
            'finance.*.debit.*.required'=> 'Nilai Punutup Baki  Debit(RM) untuk setiap bulan wajib diisi.',
            'finance.*.credit.required'  => 'Penutup Baki Kredit (RM) wajib diisi.',
            'finance.*.credit.*.required'=> 'Nilai Punutup Baki Kredit (RM) untuk setiap bulan wajib diisi.',
            'finance.*.rekod.required'    => 'Status rekod transaksi bulanan wajib dipilih.',
            'penyata_audit.required'      => 'Penyata audit wajib diisi.',
            'asset.required'              => 'Nilai aset wajib diisi.',

            'actionType.required'          => 'Jenis tindakan Diperlukan.',
            'name.required'                => 'Nama Diperlukan.',
            'name.string'                  => 'Nama mesti dalam bentuk teks.',
            'no_kp.required'               => 'No. Kad Pengenalan Diperlukan.',
            'no_kp.integer'                => 'No. Kad Pengenalan mesti dalam nombor.',
            'address_1.required'           => 'Alamat 1 Diperlukan.',
            'address_1.string'             => 'Alamat 1 mesti dalam bentuk teks.',
            'address_2.required'           => 'Alamat 2 Diperlukan.',
            'address_2.string'             => 'Alamat 2 mesti dalam bentuk teks.',
            'age.required'                 => 'Umur Diperlukan.',
            'age.integer'                  => 'Umur mesti dalam nombor.',
            'poskod.required'              => 'Poskod Diperlukan.',
            'poskod.integer'               => 'Poskod mesti dalam bentuk Nombor.',
            'phone_no.required'            => 'No. Telefon Diperlukan.',
            'phone_no.string'              => 'No. Telefon mesti dalam bentuk teks.',
            'district_id.required'         => 'Daerah Diperlukan.',
            'district_id.string'           => 'Daerah mesti dalam bentuk teks.',
            'state_id.required'            => 'Negeri Diperlukan.',
            'state_id.string'              => 'Negeri mesti dalam bentuk teks.',
            'email.required'               => 'Emel Diperlukan.',
            'email.email'                  => 'Emel Mesti mempunyai @ .'

        ]);

        $datatoUpdate['application'] = Arr::only($data, [
            'name', 'no_kp', 'address_1', 'address_2', 'age', 'poskod', 'phone_no',
            'district_id', 'state_id', 'office_no', 'bumiputera', 'religion_id',
            'race_id', 'oku', 'marital_id', 'involvement_status', 'quantity_vessel',
            'industry', 'industry_other','email'
        ]);

        $datatoUpdate['finance'] = $data['finance'];
        
        return $datatoUpdate;
        
    }

    protected function saveformsyarikat(Request $request){
        $request->merge([
            'involvement_status' => $request->input('involvement_status', 0)
        ]);
        
        $data = $request->validate([
            "name"                => "required|string",
            "address_1"           => 'required|string',
            "address_2"           => 'required|string',
            "poskod"              => 'required|integer',
            "phone_no"            => 'required|string',
            'fax_no'              => 'required|string',
            "district_id"            => 'required|string',
            "state_id"               => 'required|string',
            'office_no'           => 'required|string',
            'bumiputera'          => 'required|in:1,0',
            'involvement_status'     => 'required|string',
            'category_ownership_id'            => 'required|string',
            'quantity_vessel'     => 'required_if:involvement_status,1|nullable|numeric',
            'industry'            => 'required_if:involvement_status,1|nullable|array|min:1',
            'industry.*'          => 'required_if:involvement_status,1|nullable|string',
            'industry_other'  => [
                'nullable',
                Rule::requiredIf(function () use ($request) {
                    return $request->involvement_status === '1' &&
                    is_array($request->industry) &&
                    in_array('Lain-lain', $request->industry);
                }),
                'string',
            ],

            'finance'                     => 'required|array|min:1',
            'finance.*'                   => 'required|array',
            'finance.*.id'                => 'nullable|string',
            'finance.*.bank_name'         => 'required|string',
            'finance.*.bulan'             => 'required|array|size:3',
            'finance.*.bulan.*'           => 'required|string',
           'finance.*.debit'           => 'required|array|size:3',
            'finance.*.debit.*'         => 'required|string',
            'finance.*.credit'           => 'required|array|size:3',
            'finance.*.credit.*'         => 'required|string',
            'finance.*.rekod'             => 'required|boolean',

            'email'               => 'required|email',
            'company_status'      => 'required|boolean',
            'company_reg_no'      => 'required|string',
            'company_reg_start'   => 'required|date',
            'company_reg_end'     => 'required|date',

            'pemegang_name' => 'required|array|min:1',
            'pemegang_name.*' => 'required|string|max:255',
            'pemegang_ic_no' => 'required|array|min:1',
            'pemegang_ic_no.*' => 'required|string|max:20',
            'pemegang_share_percent' => 'required|array|min:1',
            'pemegang_share_percent.*' => 'required|numeric|min:0|max:100',
            'pengarah_name' => 'required|array|min:1',
            'pengarah_name.*' => 'required|string|max:255',
            'pengarah_ic_no' => 'required|array|min:1',
            'pengarah_ic_no.*' => 'required|string|max:20',
            'benefisial_name' => 'required|array|min:1',
            'benefisial_name.*' => 'required|string|max:255',
            'benefisial_ic_no' => 'required|array|min:1',
            'benefisial_ic_no.*' => 'required|string|max:20',
        ], [
            'office_no.required'           => 'No. Telefon (Pejabat) Diperlukan.',
            'bumiputera.required'          => 'Status Bumiputera Diperlukan.',
            'terlibat_status.required'     => 'Status penglibatan Diperlukan.',
            'quantity_vessel.required_if'  => 'Kuantiti vesel Diperlukan .',
            'quantity_vessel.numeric'      => 'Kuantiti vesel mesti dalam nombor.',
            'industry.required_if'         => 'Sila pilih sekurang-kurangnya satu industri .',
            'industry.*.required_if'       => 'Setiap jenis industri Diperlukan.',
            'industry_other.required_if'   => 'Industri lain-lain Diperlukan.',

            'finance.required'            => 'Maklumat kewangan wajib diisi.',
            'finance.*.bank_name.required'=> 'Nama bank wajib diisi.',
            'finance.*.bulan.required'    => 'Bulan wajib diisi.',
            'finance.*.bulan.*.required'  => 'Setiap bulan wajib dipilih.',
             'finance.*.debit.required'  => 'Penutup Baki Debit (RM) wajib diisi.',
            'finance.*.debit.*.required'=> 'Nilai Punutup Baki  Debit(RM) untuk setiap bulan wajib diisi.',
            'finance.*.credit.required'  => 'Penutup Baki Kredit (RM) wajib diisi.',
            'finance.*.credit.*.required'=> 'Nilai Punutup Baki Kredit (RM) untuk setiap bulan wajib diisi.',
            'finance.*.rekod.required'    => 'Status rekod transaksi bulanan wajib dipilih.',
            'penyata_audit.required'      => 'Penyata audit wajib diisi.',
            'asset.required'              => 'Nilai aset wajib diisi.',


            'actionType.required'          => 'Jenis tindakan Diperlukan.',
            'name.required'                => 'Nama Diperlukan.',
            'name.string'                  => 'Nama mesti dalam bentuk teks.',
            'address_1.required'           => 'Alamat 1 Diperlukan.',
            'address_1.string'             => 'Alamat 1 mesti dalam bentuk teks.',
            'address_2.required'           => 'Alamat 2 Diperlukan.',
            'address_2.string'             => 'Alamat 2 mesti dalam bentuk teks.',
            'poskod.required'              => 'Poskod Diperlukan.',
            'poskod.integer'               => 'Poskod mesti dalam bentuk Nombor.',
            'phone_no.required'            => 'No. Telefon Diperlukan.',
            'phone_no.string'              => 'No. Telefon mesti dalam bentuk teks.',
            'district_id.required'         => 'Daerah Diperlukan.',
            'district_id.string'           => 'Daerah mesti dalam bentuk teks.',
            'state_id.required'            => 'Negeri Diperlukan.',
            'state_id.string'              => 'Negeri mesti dalam bentuk teks.',
            'email.required'               => 'Alamat Emel (Pejabat) Diperlukan.',
            'email.email'                  => 'Emel Mesti mempunyai @ .',
            'fax_no.required'              => 'Nombor Fax Diperlukan',
            'company_status.required'      => 'Status Perniagaan Semasa Diperlukan',
            'company_reg_no.required'      => 'No. Pendaftaran Diperlukan.',
            'company_reg_start.required'   => 'Tarikh Pendaftaran Diperlukan.',
            'company_reg_end.required'     => 'Tarikh Luput Pendaftaran Diperlukan.',
            'category_ownership_id.required' => 'Kategori Pemilikan Diperlukan.',

            'pemegang_name.required'                   => 'Nama pemegang saham Diperlukan.',
            'pemegang_name.*.required'                 => 'Setiap nama pemegang saham Diperlukan.',
            'pemegang_ic_no.required'                  => 'No. IC pemegang saham Diperlukan.',
            'pemegang_ic_no.*.required'                => 'Setiap No. IC pemegang saham Diperlukan.',
            'pemegang_share_percent.required'       => 'Peratusan pegangan saham Diperlukan.',
            'pemegang_share_percent.*.required'     => 'Setiap peratusan pegangan saham Diperlukan.',
            'pemegang_share_percent.*.numeric'      => 'Peratusan pegangan saham mesti dalam nombor.',
            'pemegang_share_percent.*.min'          => 'Peratusan pegangan saham tidak boleh kurang dari 0.',
            'pemegang_share_percent.*.max'          => 'Peratusan pegangan saham tidak boleh lebih dari 100.',
            'pengarah_name.required'                   => 'Nama pengarah Diperlukan.',
            'pengarah_name.*.required'                 => 'Setiap nama pengarah Diperlukan.',
            'pengarah_ic_no.required'                  => 'No. IC pengarah Diperlukan.',
            'pengarah_ic_no.*.required'                => 'Setiap No. IC pengarah Diperlukan.',
            'benefisial_name.required'                 => 'Nama benefisial Diperlukan.',
            'benefisial_name.*.required'               => 'Setiap nama benefisial Diperlukan.',
            'benefisial_ic_no.required'                => 'No. IC benefisial Diperlukan.',
            'benefisial_ic_no.*.required'              => 'Setiap No. IC benefisial Diperlukan.',
        ]);

        $datatoUpdate['application'] = Arr::only($data, [
            'name', 'address_1', 'address_2',  'poskod', 'phone_no',
            'district_id', 'state_id', 'office_no', 'bumiputera', 
            'involvement_status', 'quantity_vessel',
            'industry', 'industry_other','email','fax_no',
            'company_status','company_reg_no','company_reg_start','company_reg_end',
            'category_ownership_id'
        ]);

        $datatoUpdate['finance'] = $data['finance'];
        
        $companydetails = Arr::only($data, [
            'pemegang_name' ,
            'pemegang_ic_no' ,
            'pemegang_share_percent' ,
            'pengarah_name' ,
            'pengarah_ic_no',
            'benefisial_name' ,
            'benefisial_ic_no' ,
        ]);

        $datatoUpdate['pemegang'] = collect($companydetails['pemegang_name'] ?? [])->map(function ($_, $i) use ($companydetails) {
            return [
                'name' => $companydetails['pemegang_name'][$i] ?? null,
                'ic_no' => $companydetails['pemegang_ic_no'][$i] ?? null,
                'share_percent' => $companydetails['pemegang_share_percent'][$i] ?? null,
            ];
        })->all();

        $datatoUpdate['pengarah'] = collect($companydetails['pengarah_name'] ?? [])->map(function ($_, $i) use ($companydetails) {
            return [
                'name' => $companydetails['pengarah_name'][$i] ?? null,
                'ic_no' => $companydetails['pengarah_ic_no'][$i] ?? null,
            ];
        })->all();

        $datatoUpdate['benefisial'] = collect($companydetails['benefisial_name'] ?? [])->map(function ($_, $i) use ($companydetails) {
            return [
                'name' => $companydetails['benefisial_name'][$i] ?? null,
                'ic_no' => $companydetails['benefisial_ic_no'][$i] ?? null,
            ];
        })->all();

        return $datatoUpdate;
        
    }

    protected function saveformmaklumat(Request $request){
        $data = $request->validate([
                    'estimate_cost'         => 'required|numeric',
                    'shipyard_state_id'     => 'required|string',
                    'shipyard_name'         => 'required|string',
                    'shipyard_other_name'   => 'required_if:shipyard_name,lain-lain|nullable|string',
                    'shipyard_district_id'  => 'required|string',
                    'shipyard_address'      => 'required|string',
                    'shipyard_postcode'     => 'required|string',
                    'skin_type'             => 'required|string',
                    'panjang'               => 'required|numeric',
                    'lebar'                 => 'required|numeric',
                    'dalam'                 => 'required|numeric',
                    'muatan'                => 'required|numeric',
                    'jenama_enjin_id'       => 'required|string',
                    'jenis_enjin_id'        => 'required|string',
                    'model_enjin'           => 'required|string',
                    'kuasa_kuda'            => 'required|numeric',
                    'no_enjin'              => 'required|string',
                    'financial_source'      => 'required|string',
                ], [
                    'estimate_cost.required'         => 'Anggaran kos diperlukan.',
                    'estimate_cost.numeric'          => 'Anggaran kos mesti dalam bentuk nombor.',

                    'shipyard_state_id.required'     => 'Negeri limbungan diperlukan.',
                    'shipyard_state_id.string'       => 'Negeri limbungan tidak sah.',

                    'shipyard_name.required'         => 'Nama limbungan diperlukan.',
                    'shipyard_name.string'           => 'Nama limbungan tidak sah.',

                    'shipyard_other_name.required'   => 'Nama lain limbungan diperlukan.',
                    'shipyard_other_name.string'     => 'Nama lain limbungan tidak sah.',

                    'shipyard_district_id.required'  => 'Daerah limbungan diperlukan.',
                    'shipyard_district_id.string'    => 'Daerah limbungan tidak sah.',

                    'shipyard_address.required'      => 'Alamat limbungan diperlukan.',
                    'shipyard_address.string'        => 'Alamat limbungan tidak sah.',

                    'shipyard_postcode.required'     => 'Poskod limbungan diperlukan.',
                    'shipyard_postcode.string'       => 'Poskod limbungan tidak sah.',

                    'skin_type.required'             => 'Jenis kulit diperlukan.',
                    'skin_type.string'               => 'Jenis kulit tidak sah.',

                    'panjang.required'               => 'Ukuran panjang diperlukan.',
                    'panjang.numeric'                => 'Ukuran panjang mesti dalam bentuk nombor.',

                    'lebar.required'                 => 'Ukuran lebar diperlukan.',
                    'lebar.numeric'                  => 'Ukuran lebar mesti dalam bentuk nombor.',

                    'dalam.required'                 => 'Ukuran dalam diperlukan.',
                    'dalam.numeric'                  => 'Ukuran dalam mesti dalam bentuk nombor.',

                    'muatan.required'                => 'Muatan (GRT) diperlukan.',
                    'muatan.numeric'                 => 'Muatan (GRT) mesti dalam bentuk nombor.',

                    'jenama_enjin_id.required'       => 'Jenama enjin diperlukan.',
                    'jenama_enjin_id.string'         => 'Jenama enjin tidak sah.',

                    'jenis_enjin_id.required'        => 'Jenis enjin diperlukan.',
                    'jenis_enjin_id.string'          => 'Jenis enjin tidak sah.',

                    'model_enjin.required'           => 'Model enjin diperlukan.',
                    'model_enjin.string'             => 'Model enjin tidak sah.',

                    'kuasa_kuda.required'            => 'Kuasa kuda (KK) enjin diperlukan.',
                    'kuasa_kuda.numeric'             => 'Kuasa kuda (KK) mesti dalam bentuk nombor.',

                    'no_enjin.required'              => 'Nombor enjin diperlukan.',
                    'no_enjin.string'                => 'Nombor enjin tidak sah.',

                    'financial_source.required'      => 'Punca kewangan diperlukan.',
                    'financial_source.string'        => 'Punca kewangan tidak sah.',

                ]);


        $datatoUpdate['information'] = $data;

        return $datatoUpdate;
    }

    protected function saveformdokumen(Request $request){

        $data  = $request->validate([
                'dokumen_sga' => 'required_if:hidden_dokumen_sga,null|mimes:pdf',
                'dokumen_surat_tukang' => 'required_if:hidden_dokumen_surat_tukang,null|mimes:pdf',
                'dokumen_sebut_harga' => 'required_if:hidden_dokumen_sebut_harga,null|mimes:pdf',
                'dokumen_jual_beli' => 'nullable|mimes:pdf',
                'dokumen_sokongan.*' => 'nullable|mimes:pdf',

                'hidden_dokumen_sga' => 'nullable|string',
                'hidden_dokumen_surat_tukang' => 'nullable|string',
                'hidden_dokumen_sebut_harga' => 'nullable|string',
                'hidden_dokumen_jual_beli' => 'nullable|string',
            ],[
                'dokumen_sga.required_if' => 'Sila muat naik dokumen SGA kerana tiada dokumen terdahulu.',
                'dokumen_surat_tukang.required_if' => 'Sila muat naik dokumen Surat Pengesahan Tukang kerana tiada dokumen terdahulu.',
                'dokumen_sebut_harga.required_if' => 'Sila muat naik dokumen sebut harga kerana tiada dokumen terdahulu.',
                'dokumen_sga.mimes' => 'Dokumen SGA mestilah dalam format PDF.',
                'dokumen_sebut_harga.mimes' => 'Dokumen sebut harga mestilah dalam format PDF.',
                'dokumen_jual_beli.mimes' => 'Dokumen jual beli mestilah dalam format PDF.',
            ]);


        $datatoUpdate['application'] = [];

        if (!empty($data['dokumen_sga'])) {
            $datatoUpdate['application']['fail_sga'] = $data['dokumen_sga']->store('application/vessel/new/sga', 'public');
        }

        if (!empty($data['dokumen_surat_tukang'])) {
            $datatoUpdate['application']['fail_surat_tukang'] = $data['dokumen_surat_tukang']->store('application/vessel/new/surat_tukang', 'public');
        }

        if (!empty($data['dokumen_sebut_harga'])) {
            $datatoUpdate['application']['fail_sebut_harga'] = $data['dokumen_sebut_harga']->store('application/vessel/new/sebut_harga', 'public');
        }

        if (!empty($data['dokumen_jual_beli'])) {
            $datatoUpdate['application']['fail_jual_beli'] = $data['dokumen_jual_beli']->store('application/vessel/new/jual_beli', 'public');
        }

        $dokumenSokonganPaths = [];

        foreach ($data['dokumen_sokongan'] ?? [] as $file) {
            $dokumenSokonganPaths[] = $file->store('application/vessel/new/sokongan', 'public');
        }

        $datatoUpdate['application']['fail_sokongan'] = $dokumenSokonganPaths;

        return $datatoUpdate;
    }

    protected function saveformperakuan(Request $request){
        $data = $request->validate([
            'perakuan'=>'required'
        ],[
            'perakuan.required' => 'Perakuan Diperlukan.'
        ]);

        $datatoUpdate['application'] = $data;

        return $datatoUpdate;
        
    }

    protected function getApplicationStatus($code){
        $status =  CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$code);
        
        if(count($status) == 1){
            return $status[0];
        }
        return $status;
    }


    public function rayuan($vesel)
    {
        $vesel = Vessel::where('id',$vesel)->first();

        $form = Kpv03VesselLicenseApplication::where('created_by',auth()->user()->id)
                        ->where('vessel_id',$vesel->id)
                        ->applicationType($this->application_type)
                        ->filterByStatus($this->application_type,["PK_TIDAK_LULUS","FA_TIDAK_LENGKAP_RAYUAN"])
                        ->with(['user','finance','information'])->firstOrFail();

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form'=>$form,
           
        ];
   
        return view($this->prefix_view.'rayuanview', $data);
    }

    protected function saverayuan(Request $request,$vesel,$id){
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
                
        $form = Kpv03VesselLicenseApplication::where('id',$id)
                    ->where('created_by',auth()->id())
                    ->applicationType($this->application_type)
                    ->with(['user','finance','information'])->firstOrFail();

        $form->fail_sokongan_rayuan = $data['fail_sokongan_rayuan']->store('application/vessel/new/sokongan', 'public');
        $form->sebab_rayuan = $data['sebab_rayuan'];

        $completed = false;
        if($data['actionType'] == "submit"){
            $status = "USER_HANTAR_RAYUAN";
           
            if($form->vessel->entity->state_code == "13"){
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

    public function limbungan(Request $request,$id){

        $address = CodeMaster::getCodeMasterByTypeParent('address',$id)->first();
        $postcode = CodeMaster::getCodeMasterByTypeParent('postcode',$id)->first();

        $hub = CodeMaster::where('id',$id)->first();
        $district = CodeMaster::where('id',$hub->parent_id)->first();
        $state = CodeMaster::where('id',$district->parent_id)->first();


        return response()->json([
            'state_id'   => $state->id,
            'district_id'=> $district->id,
            'address'    => $address->name,
            'postcode'   => $postcode->name,
        ]);
    }

}
