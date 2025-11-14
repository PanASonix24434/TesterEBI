<?php

namespace App\Http\Controllers\LicenseApplication;

use App\Http\Controllers\Controller;
use App\Models\LicenseApplication\FishermanMerit;
use App\Models\Vessel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LicenseApplicationController extends Controller
{
    public function index(Request $request)
    {
        $filterNoLesen = $request->txtNoLesen != "" ? $request->txtNoLesen : "";
        $filterName = !empty($request->txtName) ? $request->txtName : '';
        $filterNoKP = !empty($request->txtNoKP) ? $request->txtNoKP : '';

        $vessels = Vessel::with(['pemilikan'])
            ->when($filterNoLesen != "", function ($query) use ($filterNoLesen) {
                return $query->where('no_pendaftaran', 'like', '%' . $filterNoLesen . '%');
            })
            ->when($filterName != "", function ($query) use ($filterName) {
                return $query->whereHas('pemilikan', function ($query) use ($filterName) {
                    $query->where('nama_pemilik', 'like', '%' . $filterName . '%');
                });
            })
            ->when($filterNoKP != "", function ($query) use ($filterNoKP) {
                return $query->whereHas('pemilikan', function ($query) use ($filterNoKP) {
                    $query->where('no_ic_atau_syarikat', 'like', '%' . $filterNoKP . '%');
                });
            })
            ->paginate(10);

        return view('app.license_application.fisherman_merit.index', [
            'vessels' => $vessels,
            'filterNoLesen' => $filterNoLesen,
            'filterName' => $filterName,
            'filterNoKP' => $filterNoKP
        ]);
    }

    public function show($id)
    {
        try {
            $vessel = Vessel::with(['pemilikan', 'merits', 'enjin', 'equipments'])
                ->find($id);

            return view('app.license_application.fisherman_merit.show', [
                'vessel' => $vessel
            ]);
        } catch (Exception $e) {
            info($e->getMessage());
            return $e->getMessage();
        }
    }

    public function store(Request $request, $id)
    {
        try {

            DB::transaction(function () use ($request, $id) {
                FishermanMerit::create([
                    'vessel_id' => $id,
                    'issue_date' => $request->tarikh,
                    'desc_method' => $request->kaedah,
                    'section_method' => $request->seksyen,
                    'merits' => $request->kesalahan,
                    'result' => $request->keputusan
                ]);
            });

            return redirect()
                ->route('fishermanMerits.show', $id)
                ->with('activeTab', 'kesalahan');
        } catch (Exception $e) {
            info($e->getMessage());
            return $e->getMessage();
        }
    }

    public function delete($id)
    {
        try {
            
            DB::transaction(function () use ($id) {
                $merit = FishermanMerit::find($id);

                if ($merit) {
                    $merit->delete();
                }
            });

            return redirect()
                ->back()
                ->with('activeTab', 'kesalahan');
        } catch (Exception $e) {
            info($e->getMessage());
            return $e->getMessage();
        }
    }
}
