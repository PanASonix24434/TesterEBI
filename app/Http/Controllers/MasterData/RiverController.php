<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\cm_river;
use Audit;
use Exception;
use Helper;

class RiverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rivers = cm_river::whereNotNull('name')
        ->select('cm_rivers.id as p_id','cm_rivers.*');

        $filterName = !empty($request->txtName) ? $request->txtName : '';

        if (!empty($filter)) {

            $rivers->where('name', 'like', '%'.$filterName.'%');
        }

        return view('app.master_data.river.index', [
            'rivers' => $rivers->orderBy('name')->paginate(10),
            'txtName' => $filterName,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('app.master_data.river.create', [
            'states' => Helper::getCodeMastersByType('state'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {

            $river = new cm_river();

            $river->id = Helper::uuid();
            $river->name = $request->txtName;
            $river->water_code = $request->selWaterCode;
            $river->district_id = $request->selDistrict;
            $river->state_id = $request->selState;
            $river->status = 1;

            $river->created_by = $request->user()->id;
            $river->updated_by = $request->user()->id;
            $river->save();

            $audit_details = json_encode([
                'name' => $request->txtName,
                'water_code' => $request->selWaterCode,
            ]);

            Audit::log('river', 'add', $audit_details);
        }
        catch (Exception $e) {

            $audit_details = json_encode([
                'name' => $request->txtName,
                'water_code' => $request->selWaterCode,
            ]);
            Audit::log('river', 'add', $audit_details, $e->getMessage());
            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('MasterData\RiverController@index')->with('t_success', 'Maklumat Sungai Berjaya Disimpan');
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
        return view('app.master_data.river.edit', [
            'id' => $id,
            'river' => cm_river::find($id),
            'states' => Helper::getCodeMastersByType('state'),
            'districts' => Helper::getCodeMastersByType('district'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        try {
            $river = cm_river::find($id);
            $river->name = $request->txtName;
            $river->water_code = $request->selWaterCode;
            $river->district_id = $request->selDistrict;
            $river->state_id = $request->selState;

            //dd($request->chkStatus);

            if($request->chkStatus == 'true'){
                $river->status = 1;
            }else{
                $river->status = 0;
            }
            
            $river->updated_by = $request->user()->id;
            $river->save();

            $audit_details = json_encode([
                'name' => $request->txtName,
                'water_code' => $request->selWaterCode,
            ]);

            Audit::log('rivers', 'update', $audit_details);
        }
        catch (Exception $e) {

            $audit_details = json_encode([
                'name' => $request->txtName,
                'water_code' => $request->selWaterCode,
            ]);
            Audit::log('rivers', 'update', $audit_details, $e->getMessage());
            return redirect()->back()->with('t_error', __('app.error_occured'));
        }

        return redirect()->action('MasterData\RiverController@index')->with('t_success', 'Maklumat Sungai Berjaya Disimpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
