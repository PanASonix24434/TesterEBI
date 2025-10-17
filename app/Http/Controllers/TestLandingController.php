<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_base_jetties;
use App\Models\Entity;
use App\Models\LandingDeclaration\LandingActivitySpecies;
use App\Models\LandingDeclaration\LandingActivityType;
use App\Models\LandingDeclaration\LandingDeclaration;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\LandingDeclaration\LandingInfo;
use App\Models\LandingDeclaration\LandingInfoActivity;
use App\Models\LandingDeclaration\LandingWaterType;
use App\Models\Species;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Exception;
use DB;
use Illuminate\Support\Facades\Auth;

class TestLandingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = LandingDeclarationMonthly::where('user_id',Auth::id())->sortable();
        return view('app.tempLanding.index', [
            'data' => $data->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
    public function update(Request $request,string $id)
    {
        $monthly = LandingDeclarationMonthly::find($id);
        $weekIds = LandingDeclaration::where('landing_declare_monthly_id',$id)->select('id')->get()->pluck('id')->toArray();

        //delete previous
        if(!empty($weekIds)){
            LandingInfo::whereIn('landing_declaration_id',$weekIds)->delete();
        }
        LandingDeclaration::where('landing_declare_monthly_id',$id)->delete();
        ///////////////////////////////
        
        $base = darat_base_jetties::where('user_id',Auth::user()->id)->latest()->first();
        $baseStateId = null;
        $baseDistrictId = null;
        if($base != null){
            $baseStateId = $base->state_id;
            $baseDistrictId = $base->district_id;
        }

        $activityTypes = LandingActivityType::where('has_landing',true)->get();
        $peralatans = collect(['Bubu','Jaring','Pukat']);
        $speciesList = Species::get();
        $speciesCount = $speciesList->count()-1;
        $char = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($char) - 1;
        $waterTypes = LandingWaterType::get();
        $waterTypesCount = $waterTypes->count()-1;
        
        $noOfWeeks = LandingDeclarationMonthly::getNumberOfWeekInMonth($request->year,$request->selMonth);
        $daysInMonth = Carbon::create($monthly->year, $monthly->month)->daysInMonth;
        $randNo = 0;

        for($weekCount=0; $weekCount<$noOfWeeks; $weekCount++){
            $startDay = 1 + $weekCount * 7;
            $endDay = 7 + $weekCount * 7;

            $app2 = new LandingDeclaration();
            $app2->user_id = Auth::user()->id;
            $app2->landing_declare_monthly_id = $id;
            $app2->year = $monthly->year;
            $app2->month = $monthly->month;
            $app2->week = $weekCount+1;
            $app2->startDay = $startDay;
            $app2->endDay = $endDay > $daysInMonth ? $daysInMonth : $endDay;
            $app2->created_by = Auth::user()->id;
            $app2->updated_by = Auth::user()->id;
            // $app2->landing_status_id = $statusDisimpanId;
            $app2->save();

            for ($day=$app2->startDay; $day <= $app2->endDay; $day++) {
                $landing = new LandingInfo();
                $landing->landing_declaration_id = $app2->id;
                $landing->landing_date = Carbon::create($request->year, $request->selMonth, $day);
                $landing->updated_by = Auth::user()->id;
                $landing->created_by = Auth::user()->id;
                $landing->save();

                $rActAmount = random_int(1, 3);

                for ($i=0; $i < $rActAmount; $i++) {
                    $activity = new LandingInfoActivity();
                    $activity->landing_info_id = $landing->id;
                    $activity->landing_activity_type_id = $activityTypes[random_int(0, 1)]->id;
                    $activity->equipment = $peralatans[random_int(0, 2)];
                    $activity->time = Carbon::now()->startOfDay()->addSeconds(mt_rand(0, 86399))->format('Y-m-d H:i:s');
                    $activity->state_id = $baseStateId;
                    $activity->district_id = $baseDistrictId;
                    $activity->location_name = 'Kawasan'.' '.$char[random_int(0, $charLength)];
                    $activity->landing_water_type_id = $waterTypes[random_int(0, $waterTypesCount)]->id;
                    $activity->save();
                    
                    $rSpsAmount = random_int(1, 3);
                    
                    for ($j=0; $j < $rSpsAmount; $j++) {
                        $species = new LandingActivitySpecies();
                        $species->landing_info_activity_id = $activity->id;
                        $species->species_id = $speciesList[random_int(0, $speciesCount)]->id;
                        $species->weight = random_int(1, 7);
                        $species->price_per_weight = random_int(1, 7);
                        $species->save();
                    }
                }
            }
        }

        return redirect()->back()->with('alert', 'Generated !!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    }
}
