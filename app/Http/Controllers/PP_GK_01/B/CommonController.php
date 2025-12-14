<?php

namespace App\Http\Controllers\PP_GK_01\B;

use App\Models\CodeMaster;
use App\Models\culturedShell;
use App\Models\CulturedShellHistory;
use App\Models\GK_01_Application;
use App\Models\GK_01_ApplicationDocument;
use App\Models\GK_01_ApplicationHistory;
use App\Models\ShellsQuota;
use App\Models\Vessel;
use App\Models\VesselLicenseApplication;
use App\Models\VesselLicenseApplicationFinance;
use App\Models\VesselLicenseApplicationHistory;
use App\Models\VesselLicenseApplicationShareholder;
use Arr;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Audit;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Str;

class CommonController extends Controller
{
    protected $prefix_view = "app.PP_GK_01.B.";
    protected $prefix_route = "PP_GK_01.B.";

    protected $application_type = 'B';

    public function file_sokongan(Request $request){
 
        if (!$request->has('id')) {
            abort(404);
        }

        $data = $request->validate([
            'id'=>'required|string'
        ]);

        $id = $data['id'];

        $form = GK_01_ApplicationDocument::where('id',$id )
                ->firstOrFail();
  
        $filePath = storage_path('app/public/'.$form->document_path);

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

    public function file_keputusan(Request $request){

        $id = $request->input('id');
       
        $form = GK_01_Application::where('id', $id)
            ->with(['user','history'])  
            ->firstOrFail();

        $lulus_code = ["PK_LULUS_RAYUAN","PPN_LULUS"];;
        
        $approved_history = $form->history()
                            ->where('status_id',CodeMaster::getCodeMasterIdByTypeCode(GK_01_Application::status_code("A"),$lulus_code))
                            ->firstorFail();

        $data = [
            "data" => $form,
            'tarikh_lulus'=> $approved_history->created_at->format('d/m/Y'),
            "jenis_permohonan"=>"Ganti Kulit Zon B/C/C2/MPPI/SKL",
            "keputusan"=>"DILULUSKAN",
        ];

        $pdf = Pdf::loadView('pdf.PP_GK_01.B.keputusan', $data)->setPaper('a4');
        $pdf->setOption('isPhpEnabled', true);

        return $pdf->stream(str_replace(['/', '\\'], '-', $form->reference) . '.pdf');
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

}
