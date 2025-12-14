<?php

namespace App\Http\Controllers\SubsistenceAllowanceRenewal;
use Illuminate\Http\Request;

use App\Models\SubsistenceAllowance\SubsistenceList;
use App\Models\SubsistenceAllowance\SubApplication;


use App\Http\Controllers\Controller;
use App\Models\ElaunSaraHidupNelayanDarat\ElaunSaraHidupNd;
use Carbon\Carbon;
use App\Models\SubsistenceAllowance\SubsistenceListHq;
use App\Models\Systems\AuditLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubAllowanceRenewalGenerateNameHQController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lists = SubsistenceListHq::wherein('status', ['Dijana','Selesai']);

        $curYear = Carbon::now()->year;
        $years = collect([$curYear-1,$curYear,$curYear+1]);
        return view('app.subsistence_allowance_renewal.generatenamehq.listhq',  [
            'lists' => $request->has('sort') ? $lists->paginate(10) : $lists->orderBy('created_at','desc')->paginate(10),
            'years' => $years,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listName(Request $request)
    {
        $statesIds = SubsistenceList::where('status','Dihantar')
        ->whereNull('subsistence_list_hq_id')
        ->where('year',$request->selYear)
        ->pluck('subsistence_list.id')->toArray();

        $apps = SubApplication::whereIn('batch_id',$statesIds)->sortable();

        return view('app.subsistence_allowance_renewal.generatenamehq.create',  [
            'lists' => $request->has('sort') ? $apps->paginate(10) : $apps->paginate(10),
            'year' => $request->selYear,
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
            $states = SubsistenceList::where('status','Dihantar')
            ->whereNull('subsistence_list_hq_id')
            ->where('year',$request->selYear)
            ->get();

            if($states->count()<=0){
                return redirect()->back()->with('alert', 'Tiada Pemohon!');
            }

            $hqGen = new SubsistenceListHq();
            $hqGen->generated_date = Carbon::now();
            $hqGen->status = 'Dijana';
            $hqGen->year = $request->selYear;
            $hqGen->created_by = Auth::user()->id;
            $hqGen->updated_by = Auth::user()->id;
            $hqGen->save();

            if(!$states->isEmpty()){
                foreach ($states as $state){
                    $state->subsistence_list_hq_id = $hqGen->id;
                    // $state->updated_by = Auth::user()->id;
                    $state->save();
                }
            }
            DB::commit();
            return redirect()->route('subsistence-allowance-renewal.generate-name-hq.index')->with('alert', 'Senarai berjaya disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();
            $audit_details = json_encode([
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('ESH02', 'store', $audit_details, $e->getMessage());
            return redirect()->back()->with('alert', 'Senarai gagal disimpan !!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edithq(Request $request, $id)
    {
        $subListHq = SubsistenceListHq::find($id);
        $subListIds = SubsistenceList::where('subsistence_list_hq_id',$subListHq->id)
        ->pluck('subsistence_list.id')->toArray();
        $allApplicationHaveUpdated = !(SubApplication::whereIn('batch_id', $subListIds)
        // ->where('status_quota','layak diluluskan')
        ->where('status_hq','belum disemak')->count() > 0);

        /// Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('registration_no', 'asc')
        ->where('batch_id', $subListIds);
        // ->where('status_quota', 'layak diluluskan');

        $canUpdate = SubsistenceListHq::find($id)->status == 'Dijana';

         return view('app.subsistence_allowance_renewal.generatenamehq.edithq', [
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
            $app->save();
        }
        else if($request->status == 'ditolak') {
            $app->status_hq = $request->status;
            $app->save();
        }

        // Redirect back with success message
        return back()->with('success', 'Status dokumen berjaya dikemaskini!');
    }

    public function generateListNameHqPDF($id)
    {
        $subListHq = SubsistenceListHq::find($id);
        $subListIds = SubsistenceList::where('subsistence_list_hq_id',$subListHq->id)
        ->pluck('subsistence_list.id')->toArray();
        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'asc')
        ->where('status_quota', 'layak diluluskan')
        // ->wherein('status_hq', ['diluluskan', 'ditolak'])
        ->whereIn('batch_id', $subListIds)->get();

        // $list = SubsistenceList::findOrFail($id);
        // $list->update(['status' => 'Dicetak']);

        $pdf = PDF::loadView('app.subsistence_allowance_renewal.generatenamehq.applistnamehqpdf',  compact('applications'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->getDomPDF()->set_option('enable_php', true);


        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function generateListNameHqPDF2($id)
    {
        $app = SubsistenceListHq::find($id);
        $subListIds = SubsistenceList::where('subsistence_list_hq_id',$app->id)
        ->pluck('subsistence_list.id')->toArray();
        // $entity = Entity::find($app->entities_id);
        // $state = CodeMaster::where('type','state')->where('code',$entity->state_code)->first();

        // Ambil senarai permohonan dari database
        $nameList = SubApplication::orderBy('created_at', 'asc')
        ->whereIn('batch_id', $subListIds)->get();

        $pdf = PDF::loadView('app.subsistence_allowance_renewal.generatenamehq.applistnamehqpdf2',  compact('app','nameList'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function storeListName($id, Request $request)
    {
        $subListHq = SubsistenceListHq::findOrFail($id);
        $subListHq->status = 'Selesai';
        $subListHq->save();

        $subListIds = SubsistenceList::where('subsistence_list_hq_id',$subListHq->id)
        ->pluck('subsistence_list.id')->toArray();

        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'asc')
        ->whereIn('batch_id', $subListIds)->get();
        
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

        return redirect()->route('subsistence-allowance-renewal.generate-name-hq.index')->with('alert', 'Senarai nama selesai dikemaskini !!');
    }

    public function destroy($id)
    {
        $app = SubsistenceListHq::find($id);
        $subListQuotaIds = SubsistenceList::where('subsistence_list_hq_id',$app->id)
        ->pluck('subsistence_list.id')->toArray();

        SubApplication::whereIn('batch_id',$subListQuotaIds)
        ->update([
            'status_hq' =>'belum disemak',
        ]);

        SubsistenceList::where('subsistence_list_hq_id', $id)
        ->update([
            'subsistence_list_hq_id' => null,
        ]);
        SubsistenceListHq::find($id)->delete();
        return redirect()->back()->with('alert', 'Senarai berjaya dipadam!');
    }
}
