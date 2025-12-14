<?php

namespace App\Http\Controllers;

use App\Models\CodeMaster;
use App\Models\SampleArea;
use App\Models\SampleAreaApplication;
use App\Models\SampleAreaApplicationHistory;
use App\Models\Systems\AuditLog;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  

class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function formlist()
    {
        $stateId = optional(auth()->user()->entity?->state)->id;

        $form = SampleArea::sortable()
            ->when($stateId, function ($query) use ($stateId) {
                return $query->where('state_id', $stateId);
            })
            ->whereDate('start_date','<=',now())
            ->whereDate('end_date', '>=',now())
            ->FilterByStatus("PPN_LULUS")
            ->with(['applications' => function ($query) {
                $query->where('created_by', auth()->id());
            }, 'items'])
            ->paginate(10)
            ->through(function ($item) {
                $application = $item->applications->first();

                $item->url = route('license.formview', [
                    'sampleareaid' => $item->id,
                    'id' => $application?->id
                ]);

                if (in_array($application?->status_id, $this->getLicenseApplicationStatus(["USER_DRAF", "FA_TIDAK_LENGKAP"]))) {
                    $item->btn = [
                        'class' => 'btn-primary fa fa-search',
                        'title' => 'Lihat'
                    ];
                }
                else if(is_null($application)){
                    $item->btn = [
                        'class' => 'btn-secondary fa fa-plus',
                        'title' => 'Mohon'
                    ];
                }
                else{
                    $item->btn = [
                        'class' => 'btn-success fa fa-eye',
                        'title' => 'Mohon'
                    ];                   
                }

                return $item;
            });

        $data = [
            'form' => $form,
        ];

        return view('app.license.list', $data);
    }

    public function formview($sampleareaid)
    {
        $form = SampleArea::where('id', $sampleareaid)
            ->with(['applications' => function ($query) {
                $query->where('created_by', auth()->id());
            }, 'items'])
            ->first();

        $canedit = $this->getLicenseApplicationStatus(["USER_DRAF", "FA_TIDAK_LENGKAP"]);

        $status_id = $form?->applications?->first()?->status_id;

        $completed = !(is_null($status_id) || in_array($status_id, $canedit));

        // Get active vessels
        $vessels = Vessel::where('is_active', 1)->orderBy('vessel_no')->get();

        if ($vessels->isEmpty()) {
            return back()->with('error', 'Info Vessel Tidak Ditemui. Sila Lakukan Pendaftaran Vesel Terlebih Dahulu.');
        }

        return view('app.license.form', [
            'form' => $form,
            'completed' => $completed,
            'vessels' => $vessels, // pass all active vessels, not filtered by user
        ]);
    }

    public function formsave(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable',
            'sampleareaid'=>'required',
            'vessel' => 'required',
            'shell_type' => 'required|string',
            'peralatan' => 'required|string',
            'lokasi' => 'required|string',
            'perakuan' => 'nullable',
        ], [
            'vessel.required' => 'Medan vesel diperlukan.',
            'sampleareaid'  => '',
            'shell_type.required' => 'Jenis Kerang diperlukan.',
            'peralatan.required' => 'Peralatan diperlukan.',
            'lokasi.required' => 'Lokasi diperlukan.',
            'kawasan.required' => 'Kawasan diperlukan.',
            'shell_type.string' => 'Jenis shell mesti berupa teks.',
            'peralatan.string' => 'Peralatan mesti berupa teks.',
            'lokasi.string' => 'Lokasi mesti berupa teks.',
            'kawasan.string' => 'Kawasan mesti berupa teks.',
        ]);

        $completed = false;

        $samplearea = SampleArea::where('id',$validated['sampleareaid'])->firstOrFail();

        $dataToUpdate = [
            'sample_area_id'=> $validated['sampleareaid'],
            'vessel_no' => $validated['vessel'],
            'shell_type' => $validated['shell_type'],
            'sample_area_items_id' => $validated['peralatan'],
            'sample_area_location_id'=> $validated['lokasi'],
            'sample_area_hub_id'=> $samplearea->hub_id,
            'status_id'=> $this->getSingleCodeMasterId('USER_DRAF'),
            'created_by' => auth()->user()->id,
        ];

        if(!empty($validated['perakuan'])){
            $dataToUpdate['acknowledge'] = $validated['perakuan'];
        }

        if($request->input('actionType') == "submit"){
            $dataToUpdate['status_id'] = $this->getSingleCodeMasterId('USER_HANTAR');
            $completed = true; 
        }

        $record = SampleAreaApplication::updateOrCreate(
            [
                'sample_area_id'=>$samplearea->id,
                'created_by' => auth()->id()
            ], 
            $dataToUpdate
        );

        if(empty($record->ref_no)){
            $record->ref_no = $record->sample_area->reference.'-'.date('Y').'-'.auth()->user()->username.'-'. SampleAreaApplication::where('created_by', auth()->user()->id)->count();
            $record->save();
        }

        if($request->input('actionType') == "submit"){
             SampleAreaApplicationHistory::create([
                'sample_area_application_id' => $record->id,
                'status_id' => $dataToUpdate['status_id'],
                'review'=>"-",
                'created_by' => auth()->user()->id,
            ]);
        }

        if($validated['id'] == null){
            SampleAreaApplicationHistory::create([
                'sample_area_application_id' => $record->id,
                'status_id' => $record->status_id,
                'review'=>"-",
                'created_by' => auth()->user()->id,
            ]);
            
            Audit::log('application_license_sample_area', 'create', $dataToUpdate);

        }
        else{
            Audit::log('application_license_sample_area', 'update', $dataToUpdate);
        }

        return response()->json([
            'success' => true,
            'id' => $record->id, 
            'completed' => $completed
        ]);
    }

    protected function getLicenseApplicationStatus($code)
    {
        $codes = is_array($code) ? $code : [$code];

        return CodeMaster::where('type', 'sample_area_application')
                         ->whereIn('code', $codes)
                         ->pluck('id')
                         ->toArray();
    }

    protected function getSingleCodeMasterId($code)
    {
        return CodeMaster::where('type', 'sample_area_application')
                         ->where('code', $code)
                         ->value('id');
    }
}
