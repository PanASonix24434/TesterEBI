<?php

namespace App\Http\Controllers\LandingDeclaration;

use App\Exports\LandingDeclaration\LandingExport;
use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\LandingDeclaration\LandingActivitySpecies;
use App\Models\LandingDeclaration\LandingDeclaration;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\LandingDeclaration\LandingInfo;
use App\Models\LandingDeclaration\LandingInfoActivity;
use App\Models\LandingDeclaration\LandingMonthlyDocument;
use App\Models\Species;
use App\Models\Systems\AuditLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Str;

class LandingHelperController extends Controller
{
    public function previewDoc($id) {
        $doc = LandingMonthlyDocument::findOrFail($id); // Assuming you have a Document model
    
        // 1. Check if the file exists
        if (!Storage::exists($doc->file_path)) {
            abort(404, 'File not found.');
        }
    
        // 2. Determine the MIME type (important for browser rendering)
        $mimeType = Storage::mimeType($doc->file_path);
        if (Str::contains($doc->file_name, '.pdf')) {
            $mimeType = 'application/pdf';
        }
    
        // 3. Create a streamed response (more efficient for large files)
        $response = new StreamedResponse(function () use ($doc) {
            $stream = Storage::readStream($doc->file_path);
            while ($chunk = fread($stream, 1024 * 1024)) { // Read in chunks
                echo $chunk;
                flush(); // Send data immediately
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType, // Set the correct MIME type
            'Content-Disposition' => 'inline; filename="' . $doc->file_name . '"', // Crucial for preview
        ]);
    
        ob_end_clean();
        return $response;
    }

    public function deleteDoc(Request $request, string $id)
    {
        DB::beginTransaction();

        try 
        {
            //Update status in table applications
            $appDoc = LandingMonthlyDocument::find($id);
            $appDoc->deleted_by=$request->user()->id;
			$appDoc->save();
			$appDoc->delete();

            DB::commit();

            return redirect()->back()->with('alert', 'Dokumen berjaya dihapus !!');
        }
        catch (Exception $e) {

            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }
    

    /**
     * Export users to excel.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function exportExcelMonthlyDeclaration(Request $request, $userId, $year, $month ) 
    {
        $user = User::find($userId);
        
        $auditLog = new AuditLog();
        $auditLog->log('LandingHelperController', 'exportExcelMonthlyDeclaration', json_encode(['file_type' => 'Excel']));

        return Excel::download(new LandingExport($userId,$year,$month), 'landingdeclaration_'.$user->username.'_'.$year.'_'.$month.'_'.Carbon::now()->format('YmdHis').'.xlsx');
    }
    
    /**
     * Export users to excel.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function exportSummaryMonthlyDeclaration(Request $request, $userId, $year, $month ) 
    {
        //search landing
        // $helper = new Helper();
        // $approvedId = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');
        $user = User::find($userId);
        $monthly = LandingDeclarationMonthly::where('user_id',$userId)->where('year',$year)->where('month',$month)->first();//->where('landing_status_id',$approvedId)

        $operatedDays = 0;
        $totalLanding = 0;
        $data = collect();
        if($monthly != null){
            $weeklyIds = LandingDeclaration::where('landing_declare_monthly_id', $monthly->id)->select('id')->get()->pluck('id')->toArray();
            $landingInfos = LandingInfo::whereIn('landing_declaration_id',$weeklyIds)->orderBy('landing_date')->get();
            foreach ($landingInfos as $li) {
                $activities = LandingInfoActivity:: where('landing_info_id',$li->id)->get();
                if(!$activities->isEmpty()){
                    $operatedDays++;
                    foreach ($activities as $act) {
                        $species = LandingActivitySpecies::where('landing_info_activity_id',$act->id)->get();
                        if(!$species->isEmpty()){
                            foreach ($species as $s) {
                                $totalLanding += $s->weight;
                                $hasLocation = $data->where('districtId',$act->district_id )->where('location',$act->location_name)->isNotEmpty();
                                if(!$hasLocation){
                                    $data->push(
                                        (object)[
                                        'districtId' => $act->district_id,
                                        'location' => $act->location_name,
                                        'district' => strtoupper(CodeMaster::find($act->district_id)->name),
                                        'species' => collect(),
                                        ]
                                    );
                                }
                                $spsInLocation = $data->where('districtId',$act->district_id )->where('location',$act->location_name)->first()->species;
                                $hasSpsInLocation = $spsInLocation->where('speciesId',$s->species_id)->isNotEmpty();
                                if($hasSpsInLocation){
                                    $sps = $spsInLocation->where('speciesId',$s->species_id)->first();
                                    // $sps = $speciesData->firstWhere('speciesId',$s->species_id);
                                    $sps->totalWeight += $s->weight;
                                    $sps->totalPrice += $s->weight * $s->price_per_weight;
                                }
                                else{
                                    $spsInLocation->push(
                                        (object)[
                                        'speciesId' => $s->species_id,
                                        'speciesName' => Species::find($s->species_id)->common_name,
                                        'totalWeight' => $s->weight,
                                        'totalPrice' => $s->weight * $s->price_per_weight
                                        ]
                                    );
                                }
                            }
                        }
                    }
                }
            }
        }

        $data = [
            'user' => $user,
            'monthly' => $monthly,
            'year' => $year,
            'month' => $month,
            'operatedDays' => $operatedDays,
            'totalLanding' => $totalLanding,
            'data' => $data,
        ];

        $pdf = Pdf::loadView('app.landing_declaration.landingsummarypdf', $data);
        $pdf->setPaper('letter');//setPaper('A4', 'portrait');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('landing_summary_'.$user->username.'_'.$year.'_'.$month.'.pdf');
    }
}
