<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\ApplicationKru;
use App\Models\ApplicationKruDokumen;
use App\Models\ApplicationKruDokumenChecklist;
use App\Models\CodeMaster;

use Auth;
use Audit;
use Exception;
use Helper;
use DB;
use Carbon\Carbon;

class ApplicationKruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function formkru()
    {
        $kru_jawatan_kru = CodeMaster::where('type','kru_jawatan')
        ->where('code','2')->get();

        return view('app.application.kru.form', [		
            'kru_jawatan' => Helper::getCodeMastersByTypeOrder('kru_jawatan'),
            'kru_jawatan_kru' => $kru_jawatan_kru,
            'states' => Helper::getCodeMastersByType('state'),
		]);
    }

    public function krudoclist($id)
    {
        $docLists = ApplicationKruDokumen::where('application_kru_id', $id);

        return view('app.application.kru.doclist', [
            'id' => $id,		
            'docLists' => $docLists->orderBy('updated_at','DESC')->paginate(10),
		]);
    }

    public function krudocadd($id)
    {
        return view('app.application.kru.docadd', [
            'id' => $id,		
		]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cm_pemilik_vesel_id = CodeMaster::where('type','kru_jawatan')
            ->where('code','1')->first()->id;
        $cm_kru_id = CodeMaster::where('type','kru_jawatan')
            ->where('code','1')->first()->id;
        $cm_status_disimpan = CodeMaster::where('type','app_kru_status')
            ->where('name_ms','DISIMPAN')->first()->id;

        //Permohonan Baru - Pemilik Vesel 
        if($request->selAppType == '1' && $request->selPositionBaru == $cm_pemilik_vesel_id){

            $this->validate($request, [
                'selPositionBaru' => 'required',
                'selWarganegaraBaru' => 'required',
                'txtAddress1Baru' => 'required',
                'txtPostcodeBaru' => 'required|min:5|max:5',
                'txtCityBaru' => 'required',
                'selStateBaru' => 'required',
                'txtMobileNoBaru' => 'required',
                'txtEmailBaru' => 'required',
            ],
            [
                'selPositionBaru.required' => 'Jawatan diperlukan.',
                'selWarganegaraBaru.required' => 'Jenis Warganegara diperlukan.',
                'txtAddress1Baru.required' => 'Alamat diperlukan.',
                'txtPostcodeBaru.required' => 'Poskod diperlukan.',
                'txtPostcodeBaru.min' => 'Poskod mestilah mempunyai 5 nombor.',
                'txtPostcodeBaru.max' => 'Poskod mestilah mempunyai 5 nombor.',
                'txtCityBaru.required' => 'Bandar diperlukan.',
                'selStateBaru.required' => 'Negeri diperlukan.',
                'txtMobileNoBaru.required' => 'No. Telefon Bimbit diperlukan.',
                'txtEmailBaru.required' => 'Emel diperlukan.',
            ]);
        }
        //Permohonan Baru - Kru
        elseif($request->selAppType == '1' && $request->selPositionBaru == $cm_kru_id){

        }

        DB::beginTransaction();

        try {
            
            //Permohonan Baru - Pemilik Vesel 
            if($request->selAppType == '1' && $request->selPositionBaru == $cm_pemilik_vesel_id){
                
                $app = new ApplicationKru;

                $aid = Helper::uuid();
                $app->id = $aid;

                $app->app_type = $request->selAppType;
                $app->fullname = $request->txtName1;
                $app->icno = $request->txtICNo1;
                $app->warganegara_type = $request->selWarganegaraBaru;
                $app->jawatan_id = $request->selPositionBaru;
                $app->address1 = $request->txtAddress1Baru;
                $app->address2 = $request->txtAddress2Baru;
                $app->address3 = $request->txtAddress3Baru;
                $app->postcode = $request->txtPostcodeBaru;
                $app->city = $request->txtCityBaru;
                $app->state_id = $request->selStateBaru;
                $app->mobile_no = $request->txtMobileNoBaru;
                $app->phone_no = $request->txtPhoneNoBaru;
                $app->email = $request->txtEmailBaru;
                $app->status_id = $cm_status_disimpan;
                        
                $app->created_by = Auth::id();
                $app->updated_by = Auth::id();
                $app->save();

                $audit_details = json_encode([ 
                    'Nama' => $request->txtName1, 
                    'NoKadPengenalan' => $request->txtICNo1,
                    'Jawatan' => $request->selPositionBaru,
                    'Warganegara' => $request->selWarganegaraBaru,
                ]);
                Audit::log('Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )', 'Simpan Maklumat Permohonan', $audit_details);
            }

            DB::commit();
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'Nama' => $request->txtName1, 
                'NoKadPengenalan' => $request->txtICNo1,
                'Jawatan' => $request->selPositionBaru,
                'Warganegara' => $request->selWarganegaraBaru,
            ]);
            Audit::log('Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )', 'Simpan Maklumat Permohonan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan gagal disimpan !!');
        }

        return redirect()->action('ApplicationKruController@krudoclist', $aid)->with('alert', 'Permohonan berjaya disimpan !!');
    }

    public function storedoc(Request $request, $id)
    {

        $this->validate($request, [
            'selDocType' => 'required',
            'txtDesc' => 'required',
            'fileDoc' => 'required|mimes:jpeg,png,pdf|max:5120',
        ],
        [
            'selDocType.required' => 'Jenis Dokumen diperlukan.',
            'txtDesc.required' => 'Penerangan diperlukan.',
            'fileDoc.required' => 'Sila muat naik dokumen fail.',
            'fileDoc.max' => 'Maksimum saiz fail adalah 5MB.',
            'fileDoc.mimes' => 'Hanya format .jpeg / .png / .pdf sahaja yang dibenarkan.',
        ]);

        
        DB::beginTransaction();

        try {

            if ($request->file('fileDoc')) {
                
                $file = $request->file('fileDoc');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;				
                $path = $request->file('fileDoc')->store('public/kad_nelayan');

				//store file into database
				$doc = new ApplicationKruDokumen;
                $doc->application_kru_id = $id;
                $doc->file_type = $request->selDocType;
                $doc->file_desc = $request->txtDesc;
                //File
                $doc->file_path = $path;
                $doc->file_name = $filename;

				$doc->created_by = $request->user()->id;
                $doc->updated_by = $request->user()->id;

                $doc->save();

                //Update dokumen checklist table
                $checklist_count = ApplicationKruDokumenChecklist::where('application_kru_id',$id)
                    ->get();

                if(count($checklist_count) > 0){
                    //Update
                    $checklist = ApplicationKruDokumenChecklist::find($checklist_count[0]->id);

                    if($request->selDocType == "SALINAN KAD PENGENALAN"){
                        $checklist->is_doc_ic = 1;
                    }
                    if($request->selDocType == "GAMBAR UKURAN PASSPORT"){
                        $checklist->is_doc_pic = 1;
                    }
                    if($request->selDocType == "PEMERIKSAAN KESIHATAN NELAYAN"){
                        $checklist->is_doc_pkn = 1;
                    }

                    $checklist->created_by = $request->user()->id;
                    $checklist->updated_by = $request->user()->id;

                    $checklist->save();

                    //Check complete
                    $comp = ApplicationKruDokumenChecklist::find($checklist_count[0]->id);

                    if( $comp->is_doc_ic == 1 &&
                        $comp->is_doc_pic == 1 && 
                        $comp->is_doc_pkn == 1){
                        $comp->is_complate = 1;
                    }

                    $comp->save();

                }else{
                    //Insert
                    $checklist = new ApplicationKruDokumenChecklist;

                    $checklist->application_kru_id = $id;

                    if($request->selDocType == "SALINAN KAD PENGENALAN"){
                        $checklist->is_doc_ic = 1;
                    }
                    if($request->selDocType == "GAMBAR UKURAN PASSPORT"){
                        $checklist->is_doc_pic = 1;
                    }
                    if($request->selDocType == "PEMERIKSAAN KESIHATAN NELAYAN"){
                        $checklist->is_doc_pkn = 1;
                    }

                    $checklist->created_by = $request->user()->id;
                    $checklist->updated_by = $request->user()->id;

                    $checklist->save();
                }
                
                $audit_details = json_encode([ 
                    'ApplicationKruId'=> $id,
                    'JenisDokumen'=> $request->selDocType,
                    'Penerangan' => $request->txtDesc,
                    'NamaFail'=> $filename,
                    'Direktori' => $path,
                ]);

                Audit::log('Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )', 'Tambah Dokumen', $audit_details);

                DB::commit();
        	}
               
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'ApplicationKruId'=> $id,
                'JenisDokumen'=> $request->selDocType,
                'Penerangan' => $request->txtDesc,
                'NamaFail'=> $filename,
                'Direktori' => $path,
            ]);
            Audit::log('Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )', 'Tambah Dokumen', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Dokumen gagal disimpan !!');
        }

        return redirect()->action('ApplicationKruController@krudoclist', $id)->with('alert', 'Dokumen berjaya disimpan !!');
    }

    public function storekru(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
