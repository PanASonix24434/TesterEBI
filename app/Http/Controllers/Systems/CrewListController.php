<?php

namespace App\Http\Controllers\Systems;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kru\NelayanMarin;
use App\Models\Kru\NelayanDaratCard;
use App\Models\Vessel;

use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class CrewListController extends Controller
{
    public function index(Request $request)
        {
            $foreignCrew = DB::table('vessels')
                ->join('foreign_crews', 'foreign_crews.vessel_id', '=', 'vessels.id')
                ->join('code_masters as jawatan', 'jawatan.id', '=', 'foreign_crews.foreign_kru_position_id')
                ->join('code_masters as state', 'state.id', '=', 'foreign_crews.source_country_id')
                ->join('kru_application_foreign_krus', 'kru_application_foreign_krus.id', '=', 'foreign_crews.kru_application_foreign_kru_id')
                ->join('kru_application_foreigns as jenis', 'jenis.kru_application_id', '=', 'kru_application_foreign_krus.kru_application_id')
                ->join('kru_applications', 'kru_applications.id', '=', 'jenis.kru_application_id')
                ->join('kru_application_foreigns as app', 'app.kru_application_id', '=', 'kru_applications.id')
                ->join('darat_applications', 'darat_applications.user_id', '=', 'kru_applications.user_id')
                ->join('nelayan_darat_cards', 'nelayan_darat_cards.user_id', '=', 'darat_applications.user_id')
                ->select([
                    'foreign_crews.name as name',
                    'foreign_crews.passport_number as pengenalan',
                    'nelayan_darat_cards.card_number',
                    'nelayan_darat_cards.card_expiry_date',
                    'jawatan.name as jawatan',
                    DB::raw("'Asing' as jenis"), 
                    'vessels.no_pendaftaran',
                    'state.name as state',
                    'vessels.is_active',
                ]);

            $localCrew = DB::table('vessels')
                        ->join('nelayan_marins', 'nelayan_marins.vessel_id', '=', 'vessels.id')
                        ->join('code_masters as jawatan', 'jawatan.id', '=', 'nelayan_marins.kru_position_id')
                        ->join('code_masters as jenis', 'jenis.id', '=', 'nelayan_marins.kewarganegaraan_status_id')
                        ->join('code_masters as state', 'state.id', '=', 'nelayan_marins.state_id')
                        ->join('kru_applications', 'kru_applications.user_id', '=', 'vessels.user_id')
                        ->join('darat_applications', 'darat_applications.user_id', '=', 'kru_applications.user_id')
                        ->join('nelayan_darat_cards', 'nelayan_darat_cards.application_id', '=', 'darat_applications.id')
                        ->join('kru_application_krus as kru_kru1', 'kru_kru1.kru_application_id', '=', 'kru_applications.id')
                        ->select([
                            'nelayan_marins.name as name',
                            'nelayan_marins.ic_number as pengenalan',
                            'nelayan_darat_cards.card_number',
                            'nelayan_darat_cards.card_expiry_date',
                            'jawatan.name as jawatan',
                            'jenis.name as jenis',
                            'vessels.no_pendaftaran',
                            'state.name as state',
                            'vessels.is_active',
                        ]);

             if ($request->filled('txtIC')) {
                    $search = '%' . $request->txtIC . '%';
                    $localCrew->where(function($q) use ($search) {
                        $q->where('nelayan_marins.ic_number', 'LIKE', $search)
                        ->orWhere('nelayan_marins.name', 'LIKE', $search);
                    });
                    $foreignCrew->where(function($q) use ($search) {
                        $q->where('foreign_crews.passport_number', 'LIKE', $search)
                        ->orWhere('foreign_crews.name', 'LIKE', $search);
                    });
                }

           $crewlist = $localCrew->unionAll($foreignCrew)->get();
                    
            return view('app.kru.crewlist.index', [
                'crewlist' => $crewlist,     
            ]);
        }
}
