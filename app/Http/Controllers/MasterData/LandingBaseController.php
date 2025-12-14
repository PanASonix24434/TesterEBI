<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\Entity;
use App\Models\LandingBase;
use App\Models\Parliament;
use App\Models\ParliamentSeat;
use Illuminate\Http\Request;

use App\Models\Systems\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LandingBaseController extends Controller
{
    public function index(Request $request)
    {
        // Get all states
        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        // Get districts if state is selected
        $districts = [];
        if ($request->filled('state_id')) {
            $districts = CodeMaster::where('type', 'district')
                ->where('parent_id', $request->state_id)
                ->pluck('name', 'id');
        }

        // Get parliaments for dropdown
        $parliaments = [];
        if ($request->filled('state_id')) {
            $parliaments = Parliament::where('state_id', $request->state_id)
            ->pluck('parliament_name', 'id');
        }

        // Get DUNs if parliament is selected
        $duns = [];
        if ($request->filled('parliament_id')) {
            $duns = ParliamentSeat::where('parliament_id', $request->parliament_id)
                ->pluck('parliament_seat_name', 'id');
        }

        // Get parliaments for dropdown
        $entities = [];
        if ($request->filled('state_id')) {
            $state = CodeMaster::find($request->state_id);
            $entities = Entity::where('entity_level',4)
            ->where('state_code',$state->code)
            ->pluck('entity_name', 'id');
        }

        // Build query
        $query = LandingBase::with(['district', 'state', 'parliament', 'dun']);

        if ($request->filled('base_name')) {
            $query->where('name', 'like', '%' . $request->base_name . '%');
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('parliament_id')) {
            $query->where('parliament_id', $request->parliament_id);
        }

        if ($request->filled('parliament_seat_id')) {
            $query->where('parliament_seat_id', $request->parliament_seat_id);
        }

        if ($request->filled('fishery_type')) {
            $query->where('fishery_type', $request->fishery_type);
        }

        if ($request->filled('entity_id')) {
            $query->where('entity_id', $request->entity_id);
        }

        $baseList = $query->orderBy('landing_bases.created_at','DESC')->paginate(10);

        return view('app.master_data.landingBase.index', compact(
            'baseList',
            'states',
            'districts',
            'parliaments',
            'duns',
            'entities'
        ));
    }


    public function create(Request $request)
    {
        $states = CodeMaster::where('type', 'state')->pluck('name', 'id');

        return view('app.master_data.landingBase.create', compact(
            'states'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'base_name' => 'required|string|max:255',
            'state_id' => 'required|uuid|exists:code_masters,id',
            'district_id' => 'required|uuid|exists:code_masters,id',
            'parliament_id' => 'required|uuid|exists:parliaments,id',
            'dun_id' => 'required|uuid|exists:parliament_seats,id',
            'fishery_type' => 'required',
            'entity_id' => 'required|uuid|exists:entities,id',
        ], [
            'base_name.required' => 'Nama jeti / pangkalan diperlukan.',
            'state_id.required' => 'Sila pilih negeri.',
            'district_id.required' => 'Sila pilih daerah.',
            'parliament_id.required' => 'Sila pilih parlimen.',
            'dun_id.required' => 'Sila pilih DUN.',
            'fishery_type.required' => 'Sila pilih jenis perikanan.',
            'entity_id.required' => 'Sila pilih pejabat perikanan daerah.',
        ]);
        
        DB::beginTransaction();

        try {
            LandingBase::create([
                'name' => $request->base_name,
                'state_id' => $request->state_id,
                'district_id' => $request->district_id,
                'parliament_id' => $request->parliament_id,
                'parliament_seat_id' => $request->dun_id,
                'fishery_type' => $request->fishery_type,
                'entity_id' => $request->entity_id,
                'is_active' => true,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
            
            DB::commit();

            return redirect()->route('master-data.landing-bases.index')
                ->with('success', 'Pangkalan berjaya ditambah.');
        } catch (\Exception $e) {
            DB::rollBack();

            $audit_details = json_encode([
                // 'action' => $request->action,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01LandingBase', 'store', $audit_details, $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ralat : ' . $e->getMessage()]);
        }
    }

    public function getDistricts($state_id)
    {
        // Filter CodeMaster by type and parent_id (state)
        $districts = CodeMaster::where('type', 'district')
            ->where('parent_id', $state_id)
            ->pluck('name', 'id');

        // Return as JSON
        return response()->json($districts);
    }

    public function getParliaments($state_id)
    {
        $parliaments = Parliament::where('state_id', $state_id)
            ->pluck('parliament_name', 'id');

        return response()->json($parliaments);
    }

    public function getDuns($parliament_id)
    {
        $duns = ParliamentSeat::where('parliament_id', $parliament_id)
            ->pluck('parliament_seat_name', 'id'); // display name as label, ID as value

        return response()->json($duns);
    }

    public function getEntities($state_id)
    {
        $state = CodeMaster::find($state_id);
        $entities = collect();
        if($state){
            $entities = Entity::where('entity_level', 4)->where('state_code',$state->code)
                ->pluck('entity_name', 'id'); // display name as label, ID as value
        }

        return response()->json($entities);
    }
}
