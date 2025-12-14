<?php

namespace App\Http\Controllers\SubsistenceAllowancePayment;
use Illuminate\Http\Request;
use App\Models\SubsistenceAllowance\SubsistenceListQuota;
use App\Models\SubsistenceAllowance\SubApplication;

use App\Http\Controllers\Controller;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\SubsistencePayment\SubPayment;
use App\Models\SubsistencePayment\SubPaymentPayee;
use App\Models\Systems\AuditLog;
use App\Models\User;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SubPayGenerateNameController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $entity_id = $user->entity_id;
        if(Auth::user()->name == 'Super Admin'){
            $lists = SubPayment::sortable();
        }
        else{
            $lists = SubPayment::where('entity_id', $entity_id)->sortable();
        }
        $curYear = Carbon::now()->year;
        $years = collect([$curYear-1,$curYear]);
        $months = collect([1,2,3,4,5,6,7,8,9,10,11,12]);

        return view('app.subsistence_allowance_payment.generatename.index',  [
            'lists' => $request->has('sort') ? $lists->paginate(10) : $lists->orderBy('created_at','desc')->paginate(10),
            'entity_id' => $entity_id,
            'years' => $years,
            'months' => $months,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $helper = new Helper();
        $user = User::find(Auth::user()->id);
        $today = Carbon::today();

        $activeESH = SubApplication::leftJoin('users','users.id','subsistence_application.user_id')
        ->where('subsistence_application.entity_id',$user->entity_id)
        ->where('subsistence_application.sub_application_status','Permohonan Diluluskan Peringkat HQ')
        ->where('subsistence_application.application_expired_date','>=',$today)
        ->joinSub(function ($query) use ($user,$today) {
                $query->from('subsistence_application')
                    ->select('user_id', DB::raw('MAX(created_at) as max_created_at'))
                    ->where('subsistence_application.entity_id',$user->entity_id)
                    ->where('subsistence_application.sub_application_status','Permohonan Diluluskan Peringkat HQ')
                    ->where('subsistence_application.application_expired_date','>=',$today)
                    ->groupBy('user_id');
            }, 'latest_created_at', function ($join) {
                $join->on('subsistence_application.user_id', '=', 'latest_created_at.user_id')
                    ->on('subsistence_application.created_at', '=', 'latest_created_at.max_created_at');
        })
        ->select('subsistence_application.*')
        ->sortable();
        
        $landingSahStatus = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');

        return view('app.subsistence_allowance_payment.generatename.create',  [
            'lists' => $request->has('sort') ? $activeESH->paginate(10) : $activeESH->orderBy('subsistence_application.created_at')->paginate(10),
            'entity_id' => $user->entity_id,
            'year' => $request->selYear,
            'month' => $request->selMonth,
            'landingSahStatus' => $landingSahStatus,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try{
            $helper = new Helper();
            $user = User::find(Auth::user()->id);
            $today = Carbon::today();

            $activeESHs = SubApplication::leftJoin('users','users.id','subsistence_application.user_id')
            ->where('subsistence_application.entity_id',$user->entity_id)
            ->where('subsistence_application.sub_application_status','Permohonan Diluluskan Peringkat HQ')
            ->where('subsistence_application.application_expired_date','>=',$today)
            ->joinSub(function ($query) use ($user,$today) {
                    $query->from('subsistence_application')
                        ->select('user_id', DB::raw('MAX(created_at) as max_created_at'))
                        ->where('subsistence_application.entity_id',$user->entity_id)
                        ->where('subsistence_application.sub_application_status','Permohonan Diluluskan Peringkat HQ')
                        ->where('subsistence_application.application_expired_date','>=',$today)
                        ->groupBy('user_id');
                }, 'latest_created_at', function ($join) {
                    $join->on('subsistence_application.user_id', '=', 'latest_created_at.user_id')
                        ->on('subsistence_application.created_at', '=', 'latest_created_at.max_created_at');
            })
            ->select('subsistence_application.user_id')
            ->get();

            $landingSahStatus = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');

            $activeESHUserIds = $activeESHs->pluck('user_id')->toArray();
            $landingExists = LandingDeclarationMonthly::whereIn('user_id',$activeESHUserIds)
                ->where('landing_status_id',$landingSahStatus)
                ->where('year',$request->selYear)
                ->where('month',$request->selMonth)
                ->where(function ($query) {
                    $query->whereNull('used_in_payment')
                        ->orWhere('used_in_payment','=',false);
                })
                ->whereNull('sub_pay_payee_id')
                ->select('id','used_in_payment','has_payed','sub_pay_payee_id')->exists();
            if($landingExists){

                $subPayment = null;
                $today = Carbon::now();
                if(!$activeESHs->isEmpty()){
                    $subPayment = new SubPayment();
                    $subPayment->generated_date = $today;
                    $subPayment->status = 'Dijana';
                    $subPayment->year = $request->selYear;
                    $subPayment->month = $request->selMonth;
                    $subPayment->entity_id = $user->entity_id;
                    $subPayment->created_by = Auth::user()->id;
                    $subPayment->updated_by = Auth::user()->id;
                    $subPayment->save();


                    foreach ($activeESHs as $esh){
                        $landingMonthly = LandingDeclarationMonthly::where('user_id',$esh->user_id)
                        ->where('landing_status_id',$landingSahStatus)
                        ->where('year',$request->selYear)
                        ->where('month',$request->selMonth)
                        ->where(function ($query) {
                            $query->whereNull('used_in_payment')
                                ->orWhere('used_in_payment','=',false);
                        })
                        ->whereNull('sub_pay_payee_id')
                        ->select('id','used_in_payment','has_payed','sub_pay_payee_id')->latest()->first();

                        if($landingMonthly != null){
                            $payee = new SubPaymentPayee();
                            $payee->subsistence_payment_id = $subPayment->id;
                            $payee->user_id = $esh->user_id;
                            $payee->has_landing = true;
                            $payee->landing_monthly_id = $landingMonthly->id;
                            $payee->in_process = true;
                            $payee->have_paid = false;
                            $payee->created_by = Auth::user()->id;
                            $payee->updated_by = Auth::user()->id;
                            $payee->save();

                            $landingMonthly->used_in_payment = true;
                            $landingMonthly->sub_pay_payee_id = $payee->id;
                            $landingMonthly->payment_status = 'Dalam Proses';
                            $landingMonthly->save();
                        }
                    }
                }

                DB::commit();
                return redirect()->route('subsistenceallowancepayment.generatenamedistrict.index')->with('alert', 'Senarai berjaya disimpan !!');
            }else{
                DB::commit();
                return redirect()->back()->with('alert', 'Tiada Pendaratan Yang Belum Diproses!');
            }
        }
        catch(Exception $e){
            DB::rollback();
            $audit_details = json_encode([
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('ESH03', 'store', $audit_details, $e->getMessage());
            return redirect()->back()->with('alert', 'Senarai gagal disimpan !!');
        }
    }

    public function storeListName(Request $request)
    {

        $lists = SubPayment::find($request->id);
        $lists->status = 'Dihantar';
        $lists->save();

        // return view('app.subsistence_allowance_payment.generatename.index',  [
        //     // 'lists' =>  $lists,
        //     'lists' => $request->has('sort') ? $lists->paginate(10) : $lists->orderBy('created_at')->paginate(10),
        // ]);
        return redirect()->route('subsistenceallowancepayment.generatenamedistrict.index')->with('alert', 'Senarai berjaya dihantar !!');
    }

    public function updateStatus($id, $status)
    {
        $list = SubsistenceListQuota::findOrFail($id);
        $list->update(['status' => $status]);

        return redirect()->back()->with('success', 'Status berjaya dikemaskini!');
    }

    public function destroy($id)
    {
        // $helper = new Helper();
        // $landingSahStatus = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');

        $subPayment = SubPayment::find($id);
        $payees = SubPaymentPayee::where('subsistence_payment_id',$id)->get();

        foreach ($payees as $payee) {
            $landingMonthly = LandingDeclarationMonthly::find($payee->landing_monthly_id);
            if($landingMonthly!=null){
                $landingMonthly->has_payed = false;
                $landingMonthly->used_in_payment = false;
                $landingMonthly->sub_pay_payee_id  = null;
                $landingMonthly->save();
                $payee->delete();
            }
        }
        $subPayment->delete();

        return redirect()->back()->with('alert', 'Senarai berjaya dipadam!');
    }

    public function generatePDF($id)
    {
        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'desc')
        ->where('batch_id', $id)->get();


        $pdf = PDF::loadView('app.subsistence_allowance_payment.generatename.applistpdf',  compact('applications'));
        $pdf->setPaper('A4', 'portrait');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function generateListNamePDF($id)
    {
        // Ambil senarai permohonan dari database
        $applications = SubApplication::orderBy('created_at', 'asc')
        ->where('batch_id', $id)->get();


        $list = SubsistenceListQuota::findOrFail($id);
        $list->update(['status' => 'Dicetak']);


        $pdf = PDF::loadView('app.subsistence_allowance_payment.generatename.applistnamepdf',  compact('applications'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->getDomPDF()->set_option('enable_php', true);


        // View on page
        return $pdf->stream('senarai_permohonan.pdf');
    }

    public function verifyListName(Request $request)
    {
        // Ensure request is received
        if (!$request->has('application_id')) {
            return back()->with('error', 'Application ID missing!');
        }

        // Find the application
        $application = SubApplication::findOrFail($request->application_id);

        // Get batch details
        $appq = SubsistenceListQuota::findOrFail($application->batch_id);

        // Get all applications under the same batch
        $applications = SubApplication::where('batch_id', $application->batch_id)
            ->orderBy('created_at', 'asc')
            ->get();



        // Count already approved applications
        $approvedCount = $applications->where('status_quota', 'layak diluluskan')->count();

        if ($request->status == 'ditolak') {
            $application->status_quota = 'ditolak';

            $application->sub_application_status = 'Permohonan Ditolak Peringkat Negeri';
        }
        else {
            if ($approvedCount < $appq->quota) {
                $application->status_quota = 'layak diluluskan';  // Approve if quota is available

                $application->sub_application_status = 'Permohonan Diluluskan Peringkat Negeri';

            } else {
                $application->status_quota = 'layak tidak diluluskan';  // Reject if quota exceeded

                $application->sub_application_status = 'Permohonan Tidak Diluluskan Peringkat Negeri';


                // Get an existing batch_id from the latest quota record
                // $existingBatch = SubsistenceListQuota::whereNotNull('id')->where('status', 'Dijana')->latest('created_at')->value('id');

                // if ($existingBatch) {
                //     $application->batch_id = $existingBatch; // Assign the latest existing batch_id
                // } else {
                //     $application->batch_id = null;  // Fallback to a new batch_id if none exist
                // }
            }
        }

        $application->save();

        return back()->with('success', 'Status berjaya dikemaskini!');
    }





    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        // Ambil senarai permohonan dari database
        $applications = SubPayment::find($id);
        $payees = SubPaymentPayee::where('subsistence_payment_id',$id)->sortable();

        return view('app.subsistence_allowance_payment.generatename.edit', [
            'application' => $applications,
            'payees' => $request->has('sort') ? $payees->paginate(10) : $payees->orderBy('created_at')->paginate(10),
            'id' => $id
        ]);
    }
}
