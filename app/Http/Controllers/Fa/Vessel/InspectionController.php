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

class InspectionController extends Controller
{
    protected $application_type = "used";
    
    protected $prefix_view = "app.fa.vessel.used.";
    protected $prefix_route = "fa.vessel.used.";

    protected $allowed_status_laporan = ["KDP_SAHKAN_PEMERIKSAAN"];
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function inspectionlist(Request $request)
    {

        $form = Kpv03VesselLicenseApplication::with('user')
                ->applicationType($this->application_type)
                ->FilterByStatus($this->application_type,$this->allowed_status_laporan)
                ->sortable()
                ->paginate(10)
                ->through(function ($item) {
                    $item->url = route($this->prefix_route.'inspectionform',['id'=>$item->id]);
                    return $item;
                });

        $data = [
            'prefix_view'=>$this->prefix_view,
            'prefix_route'=>$this->prefix_route,
            'form' => $form,
        ];

        return view($this->prefix_view.'formlist', $data);
    }

    public function inspectionform($id)
    {

        $form = Kpv03VesselLicenseApplication::where('id',$id)
                        ->applicationType($this->application_type)
                        ->FilterByStatus($this->application_type,$this->allowed_status_laporan)
                         ->where(function ($query) {
                            $query->whereDoesntHave('inspection') 
                                ->orWhereHas('inspection', function ($q) {
                                    $q->where('inspection_status', 'pending');
                                });
                        })
                        ->with(['user','history','inspection'])->firstOrFail();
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
        
        $fishingEquipmentsGroup = [
            1 => 'Pancing',
            2 => 'Jaring',
            3 => 'Bekas Umpan', 
            4 => 'Jaket Keselamatan',
            5 => 'Sauh',
        ];

        $status_kulit = collect([
            (object)['id' => 'binabarutempatan', 'name' => 'Bina Baru Tempatan'],
            (object)['id' => 'binabaruluar',     'name' => 'Bina Baru Luar Negara'],
            (object)['id' => 'terpakaitempatan', 'name' => 'Terpakai Tempatan'],
            (object)['id' => 'terpakailuar',     'name' => 'Terpakai Luar Negara'],
        ]);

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
            'readonly'  => false,
            'inspection'=>$form->inspection->first(),
            'fishingEquipmentsGroup'=>$fishingEquipmentsGroup,
            'status_kulit'=>$status_kulit,
        ];

        
        return view($this->prefix_view.'inspectionview', $data);
    }

    public function equipmentlpi($group){
       
        $equipments = [
            1 => ['1' => 'Joran A', '2' => 'Joran B'],
            2 => ['3' => 'Pukat Besar', '4' => 'Pukat Kecil'],
            3 => ['5' => 'Bekas Umpan Plastik', '6' => 'Bekas Umpan Besi'],
            4 => ['7' => 'Jaket Keselamatan Dewasa', '8' => 'Jaket Keselamatan Kanak-kanak'],
            5 => ['9' => 'Sauh Berat', '10' => 'Sauh Ringan'],
        ];
        
        return response()->json($equipments[$group] ?? []);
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

    public function saveinspection(Request $request,$version){

        $data = $request->validate([
            'id'            => 'required|string',
            'form_type'     => 'required|string',
            'actionType'    => 'required|string',
        ]);

        $form_type = $data['form_type'];
        $dataToUpdate['application'] = [];
        if ($form_type === 'butiran_pemilik') {

           return response()->json([

           ]);
            
        }
        else if($form_type == 'maklumat_vesel'){
            $dataToUpdate = $this->saveformvesel($request);
        }
        else if($form_type == 'maklumat_enjin'){
            $dataToUpdate = $this->saveFormEngine($request);
        }
        else if($form_type == 'maklumat_peralatan'){
            $dataToUpdate = $this->saveFormPeralatan($request);
        }
        else if($form_type == 'maklumat_pelayaran'){
            $dataToUpdate = $this->saveFormPelayaran($request);
        }
        else if($form_type == 'maklumat_keselamatan'){
            $dataToUpdate = $this->saveFormSecurity($request);
        }
        else if($form_type == 'maklumat_kelengkapan'){
            $dataToUpdate = $this->saveFormKelengkapan($request);
        }
        else if($form_type == 'maklumat_butiran'){
            $dataToUpdate = $this->saveFormPemilik($request);
        }
        else{
            return response(status:500);
        }

       $form = Kpv03VesselLicenseApplication::where('id',$data['id'] )
                ->filterByStatus($this->application_type,$this->allowed_status_laporan)
                ->firstOrFail();   
                    
        if(!empty($dataToUpdate['application']['keputusan_pemeriksaan'])){
            $status_id = $this->getApplicationStatus($dataToUpdate['application']['keputusan_pemeriksaan']);

        }
        else{
            $status_id = null;
        }

        $inspection = $form->inspection()->updateOrCreate(
                ['version' => $version], 
                [
                 'inspection_status' => $status_id ?? 'pending'
                ]);

        $completed = false;
     
        if($request->input('actionType') == "submit"){
            $completed = true;
            $form->status_id = $status_id;
            $inspection->inspection_status = $status_id;
        }

        if(!empty($dataToUpdate['vessel'])){
            $inspection->Vessel()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['vessel']
            );
        }

        if(!empty($dataToUpdate['engine'])){
            $inspection->Engine()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['engine']
            );
        }

        if(!empty($dataToUpdate['peralatan'])){
            $inspection->Item()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['peralatan']
            );
        }

        if(!empty($dataToUpdate['pelayaran'])){
            $inspection->Voyage()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['pelayaran']
            );
        }

        if(!empty($dataToUpdate['security'])){
            $inspection->Security()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['security']
            );
        }

        if(!empty($dataToUpdate['catch'])){
            $inspection->Catch()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['catch']
            );
        }

        if(!empty($dataToUpdate['detail'])){
            $inspection->Detail()->updateOrCreate(
                ['vessel_license_applications_inspections_id' => $inspection->id],
                $dataToUpdate['detail']
            );
        }
        $form->save();
        

        return response()->json([
            'completed'=>$completed,
            'message' => 'Status Berjaya Dikemaskini.',
        ]);
    }

    protected function saveformvesel(Request $request){
        $data = $request->validate([
            'paku_penanda.lebar' => 'required',
            'paku_penanda.ulasan' => 'required|string',

            'rumah_kemudi.cat_betul' => 'required',
            'rumah_kemudi.cat_terang' => 'required',
            'rumah_kemudi.kod_zon' => 'required',
            'rumah_kemudi.atas_bumbung' => 'required',
            'rumah_kemudi.ulasan' => 'required|string',

            'tanda_penukul_besi.bahagian_besi' => 'required',
            'tanda_penukul_besi.kod' => 'required|string',
            'tanda_penukul_besi.ulasan' => 'required|string',

            'no_pendaftaran_vesel.tebuk' => 'required',
            'no_pendaftaran_vesel.cat_terang' => 'required',
            'no_pendaftaran_vesel.ulasan' => 'required|string',

            'tinplate.nombor'=>'required',
            'tinplate.no'=>'required',

            'qr_code.pasang' => 'required',
            'qr_code.imbasan' => 'required',
            'gambar_vesel.qr'=>'required',
            'qr_code.ulasan' => 'required|string',

            'tunda_berlesen.putih_kemudi' => 'required',
            'tunda_berlesen.cat_terang' => 'required',
            'tunda_berlesen.bilangan_net_drum' => 'required|numeric',
            'tunda_berlesen.ulasan' => 'required|string',

            'ukuran_dimensi_vesel.panjang' => 'required|numeric',
            'ukuran_dimensi_vesel.lebar' => 'required|numeric',
            'ukuran_dimensi_vesel.dalam' => 'required|numeric',
            'ukuran_dimensi_vesel.muatan' => 'required|numeric',

            'ukuran_geometri_vesel.a' => 'required|numeric',
            'ukuran_geometri_vesel.b' => 'required|numeric',
            'ukuran_geometri_vesel.c' => 'required|numeric',
            'ukuran_geometri_vesel.d' => 'required|numeric',
            'ukuran_geometri_vesel.e' => 'required|numeric',
            'ukuran_geometri_vesel.f' => 'required|numeric',

            'gambar_vesel.sisi_kiri' => 'required|image',
            'gambar_vesel.keseluruhan' => 'required|image',
            'gambar_vesel.sisi_kanan' => 'required|image',
            'gambar_vesel.hadapan' => 'required|image',
            'gambar_vesel.belakang' => 'required|image',
        ], [
            'paku_penanda.lebar.required' => 'Sila pilih Paku Penanda Lebar.',
            'paku_penanda.ulasan.required' => 'Sila masukkan ulasan untuk Paku Penanda.',

            'rumah_kemudi.cat_betul.required' => 'Sila pilih sama ada Rumah Kemudi dicat dengan betul.',
            'rumah_kemudi.cat_terang.required' => 'Sila pilih sama ada Rumah Kemudi dicat dengan terang.',
            'rumah_kemudi.kod_zon.required' => 'Sila pilih Kod Zon Rumah Kemudi.',
            'rumah_kemudi.atas_bumbung.required' => 'Sila pilih sama ada Rumah Kemudi berada di atas bumbung.',
            'rumah_kemudi.ulasan.required' => 'Sila masukkan ulasan untuk Rumah Kemudi.',

            'tanda_penukul_besi.bahagian_besi.required' => 'Sila pilih sama ada Tanda Penukul Besi terdapat pada bahagian besi.',
            'tanda_penukul_besi.kod.required' => 'Sila masukkan Kod Tanda Penukul Besi.',
            'tanda_penukul_besi.ulasan.required' => 'Sila masukkan ulasan untuk Tanda Penukul Besi.',

            'no_pendaftaran_vesel.tebuk.required' => 'Sila pilih sama ada No. Pendaftaran Vesel ditebuk.',
            'no_pendaftaran_vesel.cat_terang.required' => 'Sila pilih sama ada No. Pendaftaran Vesel dicat dengan terang.',
            'no_pendaftaran_vesel.ulasan.required' => 'Sila masukkan ulasan untuk No. Pendaftaran Vesel.',

            'qr_code.pasang.required' => 'Sila pilih sama ada QR Code dipasang.',
            'qr_code.imbasan.required' => 'Sila pilih status imbasan QR Code.',
            'qr_code.ulasan.required' => 'Sila masukkan ulasan untuk QR Code.',

            'tinplate.nombor.required' => 'Sila masukkan nombor tinplate.',
            'tinplate.no.required' => 'Sila masukkan No. tinplate.',

            'gambar_vesel.qr.required' => 'Sila muat naik Gambar QR.',
            'gambar_vesel.qr.image' => 'Gambar QR mesti fail imej.',

            'tunda_berlesen.putih_kemudi.required' => 'Sila pilih sama ada Jalur Putih terdapat di Rumah Kemudi.',
            'tunda_berlesen.cat_terang.required' => 'Sila pilih sama ada dicat dengan terang.',
            'tunda_berlesen.bilangan_net_drum.required' => 'Sila masukkan bilangan Net Drum.',
            'tunda_berlesen.bilangan_net_drum.numeric' => 'Bilangan Net Drum mesti nombor.',
            'tunda_berlesen.ulasan.required' => 'Sila masukkan ulasan untuk Vesel Pukat Tunda Berlesen.',

            'ukuran_dimensi_vesel.panjang.required' => 'Sila masukkan panjang UDV.',
            'ukuran_dimensi_vesel.panjang.numeric' => 'Panjang UDV mesti nombor.',
            'ukuran_dimensi_vesel.lebar.required' => 'Sila masukkan lebar UDV.',
            'ukuran_dimensi_vesel.lebar.numeric' => 'Lebar UDV mesti nombor.',
            'ukuran_dimensi_vesel.dalam.required' => 'Sila masukkan dalam UDV.',
            'ukuran_dimensi_vesel.dalam.numeric' => 'Dalam UDV mesti nombor.',
            'ukuran_dimensi_vesel.muatan.required' => 'Sila masukkan muatan UDV.',
            'ukuran_dimensi_vesel.muatan.numeric' => 'Muatan UDV mesti nombor.',

            'ukuran_geometri_vesel.a.required' => 'Sila masukkan ukuran A UGV.',
            'ukuran_geometri_vesel.a.numeric' => 'Ukuran A mesti nombor.',
            'ukuran_geometri_vesel.b.required' => 'Sila masukkan ukuran B UGV.',
            'ukuran_geometri_vesel.b.numeric' => 'Ukuran B mesti nombor.',
            'ukuran_geometri_vesel.c.required' => 'Sila masukkan ukuran C UGV.',
            'ukuran_geometri_vesel.c.numeric' => 'Ukuran C mesti nombor.',
            'ukuran_geometri_vesel.d.required' => 'Sila masukkan ukuran D UGV.',
            'ukuran_geometri_vesel.d.numeric' => 'Ukuran D mesti nombor.',
            'ukuran_geometri_vesel.e.required' => 'Sila masukkan ukuran E UGV.',
            'ukuran_geometri_vesel.e.numeric' => 'Ukuran E mesti nombor.',
            'ukuran_geometri_vesel.f.required' => 'Sila masukkan ukuran F UGV.',
            'ukuran_geometri_vesel.f.numeric' => 'Ukuran F mesti nombor.',

            'gambar_vesel.sisi_kiri.required' => 'Sila muat naik Gambar Sisi Kiri.',
            'gambar_vesel.sisi_kiri.image' => 'Gambar Sisi Kiri mesti fail imej.',
            'gambar_vesel.keseluruhan.required' => 'Sila muat naik Gambar Keseluruhan.',
            'gambar_vesel.keseluruhan.image' => 'Gambar Keseluruhan mesti fail imej.',
            'gambar_vesel.sisi_kanan.required' => 'Sila muat naik Gambar Sisi Kanan.',
            'gambar_vesel.sisi_kanan.image' => 'Gambar Sisi Kanan mesti fail imej.',
            'gambar_vesel.hadapan.required' => 'Sila muat naik Gambar Hadapan.',
            'gambar_vesel.hadapan.image' => 'Gambar Hadapan mesti fail imej.',
            'gambar_vesel.belakang.required' => 'Sila muat naik Gambar Belakang.',
            'gambar_vesel.belakang.image' => 'Gambar Belakang mesti fail imej.',
        ]);

        $keys = [
            'paku_penanda',
            'rumah_kemudi',
            'tanda_penukul_besi',
            'no_pendaftaran_vesel',
            'qr_code',
            'tunda_berlesen',
            'ukuran_dimensi_vesel',
            'ukuran_geometri_vesel',
            'tinplate'
        ];

        $datatoUpdate = [];
        $datatoUpdate['vessel'] = Arr::only($data, $keys);
        
        foreach ($data['gambar_vesel'] as $key => $file) {
            $datatoUpdate['vessel']['gambar_vesel'][$key] = $file->store("application/vessel/used/gambar_vessel/{$key}", 'public');
        }

       return $datatoUpdate;
        
    }

    protected function saveFormEngine(Request $request){
        $data = $request->validate([
            'maklumat_enjin.jenama' => 'required|string',
            'maklumat_enjin.model' => 'required|string',
            'maklumat_enjin.turbo' => 'required|in:Ada,Tiada',
            'maklumat_enjin.kuasa_kuda' => 'required|numeric',
            'maklumat_enjin.no_enjin' => 'required|string',
            'maklumat_enjin.penandaan_enjin_vesel' => 'required|in:Ada,Tiada',
            'maklumat_enjin.no_pev' => 'required|string',

            'gambar_enjin.enjin' => 'required|image',
            'gambar_enjin.no_enjin' => 'required|image',
            'gambar_enjin.penandaan_enjin_vesel' => 'required|image',
            'gambar_enjin.gambar_turbo' => 'required|image',
            'gambar_enjin.gambar_generator' => 'required|image',
        ], [
            'maklumat_enjin.jenama.required' => 'Sila pilih Jenama Enjin.',
            'maklumat_enjin.model.required' => 'Sila masukkan Model Enjin.',
            'maklumat_enjin.turbo.required' => 'Sila pilih Turbo.',
            'maklumat_enjin.kuasa_kuda.required' => 'Sila masukkan Kuasa Kuda.',
            'maklumat_enjin.no_enjin.required' => 'Sila masukkan No. Enjin.',
            'maklumat_enjin.penandaan_enjin_vesel.required' => 'Sila pilih Penandaan Enjin Vesel (PEV).',
            'maklumat_enjin.no_pev.required' => 'Sila masukkan No. Pev.',

            'gambar_enjin.enjin.required' => 'Sila muat naik Gambar Enjin.',
            'gambar_enjin.enjin.image' => 'Gambar Enjin mesti fail imej.',
            'gambar_enjin.no_enjin.required' => 'Sila muat naik Gambar No Enjin.',
            'gambar_enjin.no_enjin.image' => 'Gambar No Enjin mesti fail imej.',
            'gambar_enjin.penandaan_enjin_vesel.required' => 'Sila muat naik Gambar PEV.',
            'gambar_enjin.penandaan_enjin_vesel.image' => 'Gambar PEV mesti fail imej.',
            'gambar_enjin.gambar_turbo.required' => 'Sila muat naik Gambar Turbo.',
            'gambar_enjin.gambar_turbo.image' => 'Gambar Turbo mesti fail imej.',
            'gambar_enjin.gambar_generator.required' => 'Sila muat naik Gambar Generator.',
            'gambar_enjin.gambar_generator.image' => 'Gambar Generator mesti fail imej.',
        ]);

        $keys = [
            'maklumat_enjin',
        ];

        $datatoUpdate = [];
        $datatoUpdate['engine'] = Arr::only($data, $keys);
        
        foreach ($data['gambar_enjin'] as $key => $file) {
            $datatoUpdate['engine']['gambar_enjin'][$key] = $file->store("application/vessel/used/gambar_enjin/{$key}", 'public');
        }

       return $datatoUpdate;
    }

    protected function saveFormPeralatan(Request $request){
        $data = $request->validate([
            'main_item' => 'required|string',
            'extra_item_enabled' => 'required|in:0,1',
            'extra_item' => 'required_if:extra_item_enabled,1|nullable|string',

            'has_other_item' => 'required|in:0,1',

            'other_item'           => 'required_if:has_other_item,1|array|min:1',

            'other_item.*.kumpulan' => 'required_if:has_other_item,1|string',
            'other_item.*.nama'     => 'required_if:has_other_item,1|string',
            'other_item.*.kuantiti' => 'required_if:has_other_item,1|numeric|min:1',
            'other_item.*.catatan'  => 'nullable|string|max:255',

        ], [
            'main_item.required' => 'Sila pilih peralatan utama.',
            'other_item.*.kumpulan.required_if' => 'Sila pilih kumpulan peralatan untuk setiap baris.',
            'other_item.*.nama.required_if'     => 'Sila pilih nama peralatan untuk setiap baris.',
            'other_item.*.kuantiti.required_if' => 'Sila masukkan kuantiti untuk setiap baris.',
        ]);


        $keys = [
            'main_item',
            'extra_item',
            'has_other_item',
            'other_item'
        ];

        $datatoUpdate = [];
        $datatoUpdate['peralatan'] = Arr::only($data, $keys);
        
       return $datatoUpdate;
    }

    protected function saveFormPelayaran(Request $request){
       $data = $request->validate([
            'lampu_pelayaran.status' => 'required|string',
            'lampu_pelayaran.kuantiti' => 'required|numeric',
            'lampu_pelayaran.keadaan' => 'required|string',

            'mtu.status' => 'required|string',
            'mtu.kuantiti' => 'required|numeric',
            'mtu.keadaan' => 'required|string',
            'mtu.no' => 'required|string',

            'ais.status' => 'required|string',
            'ais.kuantiti' => 'required|numeric',
            'ais.keadaan' => 'required|string',
            'ais.no' => 'required|string',

            'gps' => 'required|string',

            'gambar_mtu' => 'required|image',
            'gambar_lampu_pelayaran' => 'required|image',
            'gambar_qr_code' => 'required|image',
        ], [
            'lampu_pelayaran.status.required' => 'Sila pilih status Lampu Pelayaran.',
            'lampu_pelayaran.kuantiti.required' => 'Sila masukkan kuantiti Lampu Pelayaran.',
            'lampu_pelayaran.kuantiti.numeric' => 'Kuantiti Lampu Pelayaran mesti nombor.',
            'lampu_pelayaran.keadaan.required' => 'Sila pilih keadaan Lampu Pelayaran.',

            'mtu.status.required' => 'Sila pilih status MTU.',
            'mtu.kuantiti.required' => 'Sila masukkan kuantiti MTU.',
            'mtu.kuantiti.numeric' => 'Kuantiti MTU mesti nombor.',
            'mtu.keadaan.required' => 'Sila pilih keadaan MTU.',
            'mtu.no.required' => 'Sila masukkan no MTU.',

            'ais.status.required' => 'Sila pilih status AIS.',
            'ais.kuantiti.required' => 'Sila masukkan kuantiti AIS.',
            'ais.kuantiti.numeric' => 'Kuantiti AIS mesti nombor.',
            'ais.keadaan.required' => 'Sila pilih keadaan AIS.',
            'ais.no.required' => 'Sila masukkan no AIS.',

            'gps.required' => 'Sila pilih status GPS.',

            'gambar_mtu.required' => 'Sila muat naik gambar MTU/AIS.',
            'gambar_mtu.image' => 'Fail MTU/AIS mesti imej.',

            'gambar_lampu_pelayaran.required' => 'Sila muat naik gambar Lampu Pelayaran.',
            'gambar_lampu_pelayaran.image' => 'Fail Lampu Pelayaran mesti imej.',

            'gambar_qr_code.required' => 'Sila muat naik gambar QR Code.',
            'gambar_qr_code.image' => 'Fail QR Code mesti imej.',
        ]);

        $keys = [
            'lampu_pelayaran',
            'mtu',
            'ais',
            'gps'
        ];

        $datatoUpdate = [];
        $datatoUpdate['pelayaran'] = Arr::only($data, $keys);
        
        $datatoUpdate['pelayaran']['gambar_mtu'] = $data['gambar_mtu']->store("application/vessel/used/pelayaran/gambar_mtu", 'public');
        $datatoUpdate['pelayaran']['gambar_lampu_pelayaran'] = $data['gambar_lampu_pelayaran']->store("application/vessel/used/pelayaran/gambar_lampu_pelayaran", 'public');
        $datatoUpdate['pelayaran']['gambar_qr_code'] = $data['gambar_qr_code']->store("application/vessel/used/pelayaran/gambar_qr_code", 'public');

        return $datatoUpdate;
    }

    protected function saveFormPemilik(Request $request){
        $data = $request->validate([
            'keadaan_vesel' => 'required|string',
            'jenis_kulit' => 'required|string',
            'jenis_vesel' => 'required|string',
            'tarikh_pemeriksaan' => 'required|date_format:d/m/Y',
            'lokasi' => 'required|string',
            'borang_kehadiran' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'gambar_vesel' => 'required|image',
            'gambar_pemeriksa' => 'required|image',
            'keputusan_pemeriksaan' => 'required|string',
        ], [
            'keadaan_vesel.required' => 'Sila pilih keadaan vesel.',
            'asal_vesel.required' => 'Sila pilih asal vesel.',
            'jenis_kulit.required' => 'Sila pilih jenis kulit.',
            'jenis_vesel.required' => 'Sila pilih jenis vesel.',
            'tarikh_pemeriksaan.required' => 'Sila masukkan tarikh pemeriksaan.',
            'tarikh_pemeriksaan.date_format' => 'Format tarikh pemeriksaan tidak sah.',
            'lokasi.required' => 'Sila masukkan lokasi.',
            'borang_kehadiran.required' => 'Sila muat naik borang kehadiran.',
            'borang_kehadiran.file' => 'Borang kehadiran mesti fail yang sah.',
            'borang_kehadiran.mimes' => 'Borang kehadiran mesti dalam format PDF atau gambar (jpg, jpeg, png).',
            'gambar_vesel.required' => 'Sila muat naik gambar vesel semasa pemeriksaan.',
            'gambar_vesel.image' => 'Gambar vesel mesti imej yang sah.',
            'gambar_pemeriksa.required' => 'Sila muat naik gambar pemeriksa dan pemilik.',
            'gambar_pemeriksa.image' => 'Gambar pemeriksa mesti imej yang sah.',
            'keputusan_pemeriksaan.required' => 'Sila pilih keputusan pemeriksaan.',
            'keputusan_pemeriksaan.string' => 'Keputusan pemeriksaan tidak sah.',
        ]);

        $keys = [
            'keadaan_vesel' ,
            'asal_vesel' ,
            'jenis_kulit' ,
            'jenis_vesel' ,
            'lokasi' 
        ];

        $datatoUpdate = [];
        $datatoUpdate['detail'] = Arr::only($data, $keys);
        $datatoUpdate['detail']['tarikh_pemeriksaan'] = Carbon::createFromFormat('d/m/Y', $data['tarikh_pemeriksaan'])->format('Y-m-d');
        $datatoUpdate['detail']['gambar_vesel'] = $data['gambar_vesel']->store("application/vessel/used/butiran/gambar_vesel", 'public');
        $datatoUpdate['detail']['gambar_pemeriksa'] = $data['gambar_pemeriksa']->store("application/vessel/used/butiran/gambar_pemeriksa", 'public');
        $datatoUpdate['detail']['borang_kehadiran'] = $data['borang_kehadiran']->store("application/vessel/used/butiran/borang_kehadiran", 'public');

        $datatoUpdate['application'] = Arr::only($data,['keputusan_pemeriksaan']);
        return $datatoUpdate;

    }

    protected function saveFormKelengkapan(Request $request){
        $data = $request->validate([
            'echo_sounder' => 'required|string',
            'sonar' => 'required|string',
            'net_hauler' => 'required|string',
            'power_block' => 'required|string',
            'petak_ikan' => 'required|string',
            'rsw' => 'required|string',
        ], [
            'echo_sounder.required' => 'Sila pilih status Echo Sounder.',
            'echo_sounder.string' => 'Status Echo Sounder tidak sah.',

            'sonar.required' => 'Sila pilih status Sonar.',
            'sonar.string' => 'Status Sonar tidak sah.',

            'radio_wireless.required' => 'Sila pilih status Radio Wireless.',
            'radio_wireless.string' => 'Status Radio Wireless tidak sah.',

            'net_hauler.required' => 'Sila pilih status Net Hauler.',
            'net_hauler.string' => 'Status Net Hauler tidak sah.',

            'power_block.required' => 'Sila pilih status Power Block.',
            'power_block.string' => 'Status Power Block tidak sah.',

            'petak_ikan.required' => 'Sila pilih status Petak Ikan.',
            'petak_ikan.string' => 'Status Petak Ikan tidak sah.',

            'rsw.required' => 'Sila pilih status RSW.',
            'rsw.string' => 'Status RSW tidak sah.',
        ]);

        $keys = [
            'echo_sounder',
            'sonar',
            'radio_wireless',
            'net_hauler',
            'power_block',
            'petak_ikan',
            'rsw'
        ];

        $datatoUpdate = [];
        $datatoUpdate['catch'] = Arr::only($data, $keys);

        return $datatoUpdate;
    }

    protected function saveFormSecurity(Request $request){

        $data = $request->validate([
            'jaket_keselamatan.status' => 'required|string',
            'jaket_keselamatan.kuantiti' => 'required|numeric',
            'jaket_keselamatan.keadaan' => 'required|string',

            'boya_keselamatan.status' => 'required|string',
            'boya_keselamatan.kuantiti' => 'required|numeric',
            'boya_keselamatan.keadaan' => 'required|string',

            'alat_pemadam_api.status' => 'required|string',
            'alat_pemadam_api.kuantiti' => 'required|numeric',
            'alat_pemadam_api.keadaan' => 'required|string',

            'rakit_keselamatan.status' => 'required|string',
            'rakit_keselamatan.kuantiti' => 'required|numeric',
            'rakit_keselamatan.keadaan' => 'required|string',

            'radio_wireless.status' => 'required|string',
            'radio_wireless.kuantiti' => 'required|numeric',
            'radio_wireless.keadaan' => 'required|string',

            'gambar_jaket_keselamatan' => 'required|image',
            'gambar_alat_pemadam_api' => 'required|image',
        ], [
            'jaket_keselamatan.status.required' => 'Sila pilih status Jaket Keselamatan.',
            'jaket_keselamatan.kuantiti.required' => 'Sila masukkan kuantiti Jaket Keselamatan.',
            'jaket_keselamatan.kuantiti.numeric' => 'Kuantiti Jaket Keselamatan mesti nombor.',
            'jaket_keselamatan.keadaan.required' => 'Sila pilih keadaan Jaket Keselamatan.',

            'boya_keselamatan.status.required' => 'Sila pilih status Boya Keselamatan.',
            'boya_keselamatan.kuantiti.required' => 'Sila masukkan kuantiti Boya Keselamatan.',
            'boya_keselamatan.kuantiti.numeric' => 'Kuantiti Boya Keselamatan mesti nombor.',
            'boya_keselamatan.keadaan.required' => 'Sila pilih keadaan Boya Keselamatan.',

            'alat_pemadam_api.status.required' => 'Sila pilih status Alat Pemadam Api.',
            'alat_pemadam_api.kuantiti.required' => 'Sila masukkan kuantiti Alat Pemadam Api.',
            'alat_pemadam_api.kuantiti.numeric' => 'Kuantiti Alat Pemadam Api mesti nombor.',
            'alat_pemadam_api.keadaan.required' => 'Sila pilih keadaan Alat Pemadam Api.',

            'rakit_keselamatan.status.required' => 'Sila pilih status Rakit Keselamatan.',
            'rakit_keselamatan.kuantiti.required' => 'Sila masukkan kuantiti Rakit Keselamatan.',
            'rakit_keselamatan.kuantiti.numeric' => 'Kuantiti Rakit Keselamatan mesti nombor.',
            'rakit_keselamatan.keadaan.required' => 'Sila pilih keadaan Rakit Keselamatan.',

            'radio_wireless.status.required' => 'Sila pilih status Radio Wireless.',
            'radio_wireless.kuantiti.required' => 'Sila masukkan kuantiti Radio Wireless.',
            'radio_wireless.kuantiti.numeric' => 'Kuantiti Radio Wireless mesti nombor.',
            'radio_wireless.keadaan.required' => 'Sila pilih keadaan Radio Wireless.',

            'gambar_jaket_keselamatan.required' => 'Sila muat naik Gambar Jaket Keselamatan.',
            'gambar_jaket_keselamatan.image' => 'Gambar Jaket Keselamatan mesti fail imej.',

            'gambar_alat_pemadam_api.required' => 'Sila muat naik Gambar Alat Pemadam Api.',
            'gambar_alat_pemadam_api.image' => 'Gambar Alat Pemadam Api mesti fail imej.',
        ]);

        $keys = [
            'jaket_keselamatan',
            'boya_keselamatan',
            'alat_pemadam_api',
            'rakit_keselamatan',
            'radio_wireless'
        ];

        $datatoUpdate = [];
        $datatoUpdate['security'] = Arr::only($data, $keys);
        
        $datatoUpdate['security']['gambar_jaket_keselamatan'] = $data['gambar_jaket_keselamatan']->store("application/vessel/used/security/gambar_jaket_keselamatan", 'public');
        $datatoUpdate['security']['gambar_alat_pemadam_api'] = $data['gambar_alat_pemadam_api']->store("application/vessel/used/security/gambar_alat_pemadam_api", 'public');

        return $datatoUpdate;

    }

    protected function getApplicationStatus($code){
        $status =  CodeMaster::getCodeMasterIdByTypeCode(Kpv03VesselLicenseApplication::status_code($this->application_type),$code);
        
        if(count($status) == 1){
            return $status[0];
        }
        return $status;
    }
}
