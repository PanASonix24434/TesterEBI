<?php

namespace App\Http\Controllers\SubsistenceAllowance;
use Illuminate\Http\Request;

use App\Models\SubsistenceAllowance\SubsistenceListQuota;
use App\Models\SubsistenceAllowance\SubApplication;
use App\Http\Controllers\Controller;
use App\Models\ElaunSaraHidupNelayanDarat\ElaunSaraHidupNd;
use App\Models\SubsistenceAllowance\SubsistenceListQuotaHq;
use App\Models\Systems\AuditLog;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubAllowanceGenerateNameHQController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lists = SubsistenceListQuotaHq::whereIn('status', ['Dijana','Dicetak','Selesai']);

        $curYear = Carbon::now()->year;
        $years = collect([$curYear-1,$curYear,$curYear+1]);
        $phases = collect(['Separuh Pertama','Separuh Kedua']);
        return view('app.subsistence_allowance.generatenamehq.index',  [
            'lists' => $request->has('sort') ? $lists->paginate(10) : $lists->orderBy('created_at','desc')->paginate(10),
            'years' => $years,
            'phases' => $phases,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listName(Request $request)
    {
        $statesIds = SubsistenceListQuota::where('status','Dihantar')
        ->whereNull('subsistence_list_quota_hq_id')
        ->where('year',$request->selYear)
        ->where('phase',$request->selPhase)
        ->pluck('subsistence_list_quota.id')->toArray();
        
        $apps = SubApplication::whereIn('batch_id',$statesIds)->sortable();

        return view('app.subsistence_allowance.generatenamehq.create',  [
            'lists' => $request->has('sort') ? $apps->paginate(10) : $apps->paginate(10),
            'year' => $request->selYear,
            'phase' => $request->selPhase,
        ]);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeJana(Request $request)
    {
        DB::beginTransaction();
        try{
            $states = SubsistenceListQuota::where('status','Dihantar')
            ->whereNull('subsistence_list_quota_hq_id')
            ->where('year',$request->selYear)
            ->where('phase',$request->selPhase)
            ->get();
            
            if($states->count()<=0){
                return redirect()->back()->with('alert', 'Tiada Permohonan!');
            }

            $hqGen = new SubsistenceListQuotaHq();
            $hqGen->generated_date = Carbon::now();
            $hqGen->status = 'Dijana';
            $hqGen->year = $request->selYear;
            $hqGen->phase = $request->selPhase;
            $hqGen->created_by = Auth::user()->id;
            $hqGen->updated_by = Auth::user()->id;
            $hqGen->save();

            if(!$states->isEmpty()){
                foreach ($states as $state){
                    $state->subsistence_list_quota_hq_id = $hqGen->id;
                    // $state->updated_by = Auth::user()->id;
                    $state->save();
                }
            }
            DB::commit();
            return redirect()->route('subsistence-allowance.generate-name-hq.index')->with('alert', 'Senarai berjaya disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();
            $audit_details = json_encode([
            ]);	
            $auditLog = new AuditLog();
            $auditLog->log('ESH01', 'store', $audit_details, $e->getMessage());
            return redirect()->back()->with('alert', 'Senarai gagal disimpan !!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $subListQuotaHq = SubsistenceListQuotaHq::find($id);
        $subListQuotaIds = SubsistenceListQuota::where('subsistence_list_quota_hq_id',$subListQuotaHq->id)
        ->pluck('subsistence_list_quota.id')->toArray();
        /// Ambil senarai permohonan dari database
        // dd(SubApplication::where('batch_id', $id)
        // ->where('status_quota','layak diluluskan')
        // ->whereNull('status_hq')->get());
        $allApplicationHaveUpdated = !(SubApplication::whereIn('batch_id', $subListQuotaIds)
        // ->where('status_quota','layak diluluskan')
        ->where('status_hq','belum disemak')->count() > 0);

        /// Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('registration_no', 'asc')
        ->whereIn('batch_id', $subListQuotaIds);
        // ->where('status_quota', 'layak diluluskan');
         
        $canUpdate = SubsistenceListQuotaHq::find($id)->status == 'Dijana';

        return view('app.subsistence_allowance.generatenamehq.edit', [
            'applications' => $request->has('sort') ? $applications->paginate(10) : $applications->orderBy('created_at')->paginate(10),
            'id' => $id,
            'allApplicationHaveUpdated' => $allApplicationHaveUpdated,
            'canUpdate' => $canUpdate
        ]);
    }

    public function verifyHq(Request $request)
    {
        // Find the document
        $app = SubApplication::findOrFail($request->application_id);

        // Update the verification status
        if($request->status == 'diluluskan')
        {
            $app->status_hq = $request->status;
            // $app->sub_application_status = 'Permohonan Diluluskan Peringkat HQ';

            // 130325 Arifah - Tambah approved date & expired date
            // $app->application_approved_date = Carbon::now()->format('Y-m-d');
            // $app->application_expired_date = Carbon::now()->endOfYear()->format('Y-m-d');

            $app->save();
        }
        else if($request->status == 'layak tidak diluluskan') {
            $app->status_hq = $request->status;
            // $app->sub_application_status = 'Permohonan Disokong KDP';
            $app->save();
        }
        else if($request->status == 'ditolak') {
            $app->status_hq = $request->status;
            // $app->sub_application_status = 'Permohonan Tidak Diluluskan Peringkat HQ';
            $app->save();
        }

        // Redirect back with success message
        return back()->with('success', 'Status dokumen berjaya dikemaskini!');
    }

    public function generateListNameHqPDF($id)
    {
        $subListQuotaHq = SubsistenceListQuotaHq::find($id);
        $subListQuotaIds = SubsistenceListQuota::where('subsistence_list_quota_hq_id',$subListQuotaHq->id)
        ->pluck('subsistence_list_quota.id')->toArray();

        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'asc')
        // ->where('status_quota', 'layak diluluskan')
        // ->where('status_hq', 'diluluskan')
        ->whereIn('batch_id', $subListQuotaIds)->get();


        // $list = SubsistenceListQuota::findOrFail($id);
        // $list->update(['status' => 'Dicetak']);


        $pdf = PDF::loadView('app.subsistence_allowance.generatenamehq.applistnamehqpdf',  compact('applications'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->getDomPDF()->set_option('enable_php', true);


        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function generateListNameHqPDF2($id)
    {
        $app = SubsistenceListQuotaHq::find($id);
        $subListQuotaIds = SubsistenceListQuota::where('subsistence_list_quota_hq_id',$app->id)
        ->pluck('subsistence_list_quota.id')->toArray();
        // $app = SubsistenceListQuota::find($id);
        // $entity = Entity::find($app->entities_id);
        // $state = CodeMaster::where('type','state')->where('code',$entity->state_code)->first();

        // Ambil senarai permohonan dari database
        $nameList = SubApplication::orderBy('created_at', 'asc')
        ->where('batch_id', $subListQuotaIds)->get();

        $pdf = PDF::loadView('app.subsistence_allowance.generatenamehq.applistnamehqpdf2',  compact('app','nameList'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->getDomPDF()->set_option('enable_php', true);
        
        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function storeListName($id, Request $request)
    {
        $subListQuotaHq = SubsistenceListQuotaHq::findOrFail($id);
        $subListQuotaHq->status = 'Selesai';
        $subListQuotaHq->save();

        $subListQuotaIds = SubsistenceListQuota::where('subsistence_list_quota_hq_id',$subListQuotaHq->id)
        ->pluck('subsistence_list_quota.id')->toArray();

        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'asc')
        // ->where('status_quota', 'layak diluluskan')
        // ->where('status_hq', 'diluluskan')
        ->whereIn('batch_id', $subListQuotaIds)->get();
        
        $approved_date = Carbon::now()->format('Y-m-d');
        $expired_date = Carbon::now()->endOfYear()->format('Y-m-d');

        foreach ($applications as $app) {
            if($app->status_hq == 'diluluskan'){
                $app->sub_application_status = 'Permohonan Diluluskan Peringkat HQ';
                
                $eshnd = ElaunSaraHidupNd::where('user_id',$app->user_id)->first();
                if($eshnd == null){
                    $eshnd = new ElaunSaraHidupNd();
                    $eshnd->user_id = $app->user_id;
                    $eshnd->created_by = Auth::id();
                }                
                $eshnd->fullname = $app->fullname;
                $eshnd->icno = $app->icno;
                $eshnd->address1 = $app->address1;
                $eshnd->address2 = $app->address2;
                $eshnd->address3 = $app->address3;
                $eshnd->postcode = $app->postcode;
                $eshnd->city = $app->city;
                $eshnd->district_id = $app->district_id;
                $eshnd->state_id = $app->state_id;
                $eshnd->contact_number = $app->contact_number;
                $eshnd->bank_id = $app->bank_id;
                $eshnd->state_bank_id = $app->state_bank_id;
                $eshnd->no_account = $app->no_account;
                $eshnd->fisherman_type_id = $app->fisherman_type_id;
                $eshnd->year_become_fisherman = $app->year_become_fisherman;
                $eshnd->becoming_fisherman_duration = $app->becoming_fisherman_duration;
                $eshnd->working_days_fishing_per_month = $app->working_days_fishing_per_month;
                $eshnd->tot_incomefish = $app->tot_incomefish;
                $eshnd->tot_incomeother = $app->tot_incomeother;
                $eshnd->tot_allincome = $app->tot_allincome;
                $eshnd->tot_child = $app->tot_child;
                $eshnd->tot_otherchild = $app->tot_otherchild;
                $eshnd->tot_allchild = $app->tot_allchild;
                $eshnd->is_primary = $app->is_primary;
                $eshnd->is_secondary = $app->is_secondary;
                $eshnd->is_uni = $app->is_uni;
                $eshnd->is_notschool = $app->is_notschool;
                $eshnd->entity_id = $app->entity_id;
                $eshnd->application_approved_date = $app->application_approved_date = $approved_date;
                $eshnd->application_expired_date = $app->application_expired_date = $expired_date;
                $eshnd->status = 'Aktif';
                $eshnd->updated_by = Auth::id();
                $eshnd->save();
                $app->save();
            }
            elseif($app->status_hq == 'ditolak'){
                $app->sub_application_status = 'Permohonan Tidak Diluluskan Peringkat HQ';
                $app->save();
            }
        }

        return redirect()->route('subsistence-allowance.generate-name-hq.index')->with('alert', 'Senarai nama selesai dikemaskini !!');
    }

    public function destroy($id)
    {
        $app = SubsistenceListQuotaHq::find($id);
        $subListQuotaIds = SubsistenceListQuota::where('subsistence_list_quota_hq_id',$app->id)
        ->pluck('subsistence_list_quota.id')->toArray();

        SubApplication::whereIn('batch_id',$subListQuotaIds)
        ->update([
            'status_hq' =>'belum disemak',
        ]);

        SubsistenceListQuota::where('subsistence_list_quota_hq_id', $id)
        ->update([
            'subsistence_list_quota_hq_id' => null,
        ]);
        SubsistenceListQuotaHq::find($id)->delete();
        return redirect()->back()->with('success', 'Senarai berjaya dipadam!');
    }
}
