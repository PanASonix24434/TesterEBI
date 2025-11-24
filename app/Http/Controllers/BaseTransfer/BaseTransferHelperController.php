<?php

namespace App\Http\Controllers\BaseTransfer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\BaseTransfer\BaseTransferApp;
use App\Models\BaseTransfer\BaseTransferDoc;
use App\Models\BaseTransfer\BaseTransferLog;
use App\Models\Kru\KruApplication;
use App\Models\Kru\KruApplicationDocument;
use App\Models\Kru\KruApplicationLog;
use App\Models\Kru\KruDocument;
use App\Models\Kru\KruForeignDocument;
use App\Models\LPI\LpiEngine;
use App\Models\LPI\LpiInspection;
use App\Models\LPI\LpiNavigationEquipment;
use App\Models\LPI\LpiSafetyEquipment;
use App\Models\LPI\LpiVessel;
use App\Models\Payment\Receipt;
use App\Models\Systems\AuditLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BaseTransferHelperController extends Controller
{
    // //Download Receipt
    // public function downloadReceipt($id)
    // {
    //     $doc = Receipt::find($id);

    //     if (Storage::exists($doc->file_path)) {

    //         //Format - PDF
    //         if (Str::contains($doc->file_path, '.pdf'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }
    //         //Format - JPG
    //         elseif(Str::contains($doc->file_path, '.jpg'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/jpg',
    //             ];
    //         }
    //         //Format - PNG
    //         elseif(Str::contains($doc->file_path, '.PNG'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/PNG',
    //             ];
    //         }
    //         else
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }

    //         return Storage::download($doc->file_path, $doc->file_name, $headers);
    //     }
    //     return redirect('/404');
    // }

    public function previewReceipt($id) {
        $doc = Receipt::findOrFail($id); // Assuming you have a Document model
    
        // 1. Check if the file exists
        if (!Storage::exists($doc->file_path)) {
            abort(404, 'File not found.');
        }
    
        // 2. Determine the MIME type (important for browser rendering)
        $mimeType = Storage::mimeType($doc->file_path);
    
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
    
        return $response;
    }

	//Delete Receipt
    public function deleteReceipt($id)
    {
        DB::beginTransaction();

        try 
        {
            $rec = Receipt::find($id);
			$rec->delete();
            
            $audit_details = json_encode([
                'receipt_id' => $id,
            ]);

            $auditLog = new AuditLog();
            $auditLog->log('kru01TerimaanBayaran', 'deleteReceipt', $audit_details);

            DB::commit();

            return redirect()->back()->with('alert', 'Maklumat Bayaran berjaya dihapus !!');
        }
        catch (Exception $e) {

            DB::rollback();
            $audit_details = json_encode([
                'receipt_id' => $id,
            ]);

            $auditLog = new AuditLog();
            $auditLog->log('kru01TerimaanBayaran', 'deleteReceipt', $audit_details, $e->getMessage());
            return redirect()->back()->with('alert', 'Maklumat Bayaran gagal dihapus !!');
        }
    }
    
	//Delete Receipt
    public static function generatePinNumber()
    {
        // Available alpha caracters
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // generate a pin based on 4 digits + 4 random character
        $pin = mt_rand(1000, 9999)
        . $characters[rand(0, strlen($characters) - 1)]
            . $characters[rand(0, strlen($characters) - 1)]
            . $characters[rand(0, strlen($characters) - 1)]
            . $characters[rand(0, strlen($characters) - 1)];

        // shuffle the result
        $pinNumber = str_shuffle($pin);

        return $pinNumber;
    }

    public static function mykadbirthplacecode()
    {
        $birthplacecode = [
            '01', '21', '22', '23', '24',   //johor
            '02', '25', '26', '27',         //kedah
            '03', '28', '29',               //kelantan
            '04', '30',                     //melaka
            '05', '31', '59',               //negeri sembilan
            '06', '32', '33',               //pahang
            '07', '34', '35',               //pulau pinang
            '08', '36', '37', '38', '39',   //perak
            '09', '40',                     //perlis
            '10', '41', '42', '43', '44',   //selangor
            '11', '45', '46',               //terengganu
            '12', '47', '48', '49',         //sabah
            '13', '50', '51', '52', '53',   //sarawak
            '14', '54', '55', '56', '57',   //wp kl
            '15', '58',                     //wp labuan
            '16',                           //wp putrajaya
            '88',                           //polis
            '99',                           //tentera
        ];

        return $birthplacecode;
    }

    // public static function checkMYKADorMYPRfromIC(string $icNumber)
    // {
        
    //     $ic_7_8_digit = substr($icNumber, 6, 8);
    //     $birthplacecode = array(
    //         '01', '21', '22', '23', '24',   //johor
    //         '02', '25', '26', '27',         //kedah
    //         '03', '28', '29',               //kelantan
    //         '04', '30',                     //melaka
    //         '05', '31', '59',               //negeri sembilan
    //         '06', '32', '33',               //pahang
    //         '07', '34', '35',               //pulau pinang
    //         '08', '36', '37', '38', '39',   //perak
    //         '09', '40',                     //perlis
    //         '10', '41', '42', '43', '44',   //selangor
    //         '11', '45', '46',               //terengganu
    //         '12', '47', '48', '49',         //sabah
    //         '13', '50', '51', '52', '53',   //sarawak
    //         '14', '54', '55', '56', '57',   //wp kl
    //         '15', '58',                     //wp labuan
    //         '16',                           //wp putrajaya
    //         '88',                           //polis
    //         '99',                           //tentera
    //     );

    //     return in_array($ic_7_8_digit, $birthplacecode)?'MYKAD':'MYPR';
    // }

    //Download Document
    // public function downloadDoc($id)
    // {
    //     $doc = KruApplicationDocument::find($id);

    //     if (Storage::exists($doc->file_path)) {

    //         //Format - PDF
    //         if (Str::contains($doc->file_path, '.pdf'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }
    //         //Format - JPG
    //         elseif(Str::contains($doc->file_path, '.jpg'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/jpg',
    //             ];
    //         }
    //         //Format - PNG
    //         elseif(Str::contains($doc->file_path, '.PNG'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/PNG',
    //             ];
    //         }
    //         else
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }

    //         return Storage::download($doc->file_path, $doc->file_name, $headers);
    //     }
    //     return redirect('/404');
    // }

    public function previewDoc($id) {
        $doc = BaseTransferDoc::findOrFail($id); // Assuming you have a Document model
    
        // 1. Check if the file exists
        if (!Storage::exists($doc->file_path)) {
            abort(404, 'File not found.');
        }
    
        // 2. Determine the MIME type (important for browser rendering)
        $mimeType = Storage::mimeType($doc->file_path);
        if(Str::contains($doc->file_path, '.jpg'))
        {
            $headers = [
                'Content-Type' => 'application/jpg',
            ];
            return Storage::download($doc->file_path, $doc->file_name, $headers);
        }
        //Format - JPG
        elseif(Str::contains($doc->file_path, '.jpeg'))
        {
            $headers = [
                'Content-Type' => 'application/jpeg',
            ];
            return Storage::download($doc->file_path, $doc->file_name, $headers);
        }
        //Format - PNG
        elseif(Str::contains($doc->file_path, '.png'))
        {
            $headers = [
                'Content-Type' => 'application/PNG',
            ];
            return Storage::download($doc->file_path, $doc->file_name, $headers);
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

    public function previewLpiDocByName($filename) {
        $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404);
        }
        
        // This method sends the file and forces a download header
        // return Storage::disk('public')->download($filePath);
        return Storage::disk('public')->response($filePath);
    }

    // public function previewKruDoc($id) {
    //     $doc = KruDocument::findOrFail($id); // Assuming you have a Document model
    
    //     // 1. Check if the file exists
    //     if (!Storage::exists($doc->file_path)) {
    //         abort(404, 'File not found.');
    //     }
    
    //     // 2. Determine the MIME type (important for browser rendering)
    //     $mimeType = Storage::mimeType($doc->file_path);
    //     ob_end_clean();
        
    //     // 3. Create a streamed response (more efficient for large files)
    //     $response = new StreamedResponse(function () use ($doc) {
    //         $stream = Storage::readStream($doc->file_path);
    //         while ($chunk = fread($stream, 1024 * 1024)) { // Read in chunks
    //             echo $chunk;
    //             flush(); // Send data immediately
    //         }
    //         fclose($stream);
    //     }, 200, [
    //         'Content-Type' => $mimeType, // Set the correct MIME type
    //         'Content-Disposition' => 'inline; filename="' . $doc->file_name . '"', // Crucial for preview
    //     ]);
    //     ob_end_clean();
    
    //     return $response;
    // }

    // public function previewKruForeignDoc($id) {
    //     $doc = KruForeignDocument::findOrFail($id); // Assuming you have a Document model
    
    //     // 1. Check if the file exists
    //     if (!Storage::exists($doc->file_path)) {
    //         abort(404, 'File not found.');
    //     }
    
    //     // 2. Determine the MIME type (important for browser rendering)
    //     $mimeType = Storage::mimeType($doc->file_path);
    //     ob_end_clean();
    
    //     // 3. Create a streamed response (more efficient for large files)
    //     $response = new StreamedResponse(function () use ($doc) {
    //         $stream = Storage::readStream($doc->file_path);
    //         while ($chunk = fread($stream, 1024 * 1024)) { // Read in chunks
    //             echo $chunk;
    //             flush(); // Send data immediately
    //         }
    //         fclose($stream);
    //     }, 200, [
    //         'Content-Type' => $mimeType, // Set the correct MIME type
    //         'Content-Disposition' => 'inline; filename="' . $doc->file_name . '"', // Crucial for preview
    //     ]);
    //     ob_end_clean();
    
    //     return $response;
    // }
    
    // //Download Kru Document
    // public function downloadKruDoc($id)
    // {
    //     $doc = KruDocument::find($id);

    //     if (Storage::exists($doc->file_path)) {

    //         //Format - PDF
    //         if (Str::contains($doc->file_path, '.pdf'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }
    //         //Format - JPG
    //         elseif(Str::contains($doc->file_path, '.jpg'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/jpg',
    //             ];
    //         }
    //         //Format - PNG
    //         elseif(Str::contains($doc->file_path, '.PNG'))
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/PNG',
    //             ];
    //         }
    //         else
    //         {
    //             $headers = [
    //                 'Content-Type' => 'application/pdf',
    //             ];
    //         }

    //         return Storage::download($doc->file_path, $doc->file_name, $headers);
    //     }
    //     return redirect('/404');
    // }

    public function deleteDoc(Request $request, string $id)
    {
        DB::beginTransaction();

        try 
        {
            //Update status in table applications
            $appDoc = BaseTransferDoc::find($id);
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

    public function deleteLpiVesselDoc(Request $request, string $filename)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $tablecolumn = $request->filetype; //table column

            // 1. Delete the file from the storage disk
            $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path
            $success = Storage::disk('public')->delete($filePath); // storage/app/public/...
            
            // 2. Delete the record from the database
            if ($success) {
                $lpivessel = LpiVessel::find($id);
                $lpivessel->{$tablecolumn} = null;
                $lpivessel->save();
            }

            DB::commit();
            return redirect()->back()->with('alert', 'Document deleted successfully.');
        }
        catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }

    public function deleteLpiEngineDoc(Request $request, string $filename)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $tablecolumn = $request->filetype; //table column

            // 1. Delete the file from the storage disk
            $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path
            $success = Storage::disk('public')->delete($filePath); // storage/app/public/...
            
            // 2. Delete the record from the database
            if ($success) {
                $lpivessel = LpiEngine::find($id);
                $lpivessel->{$tablecolumn} = null;
                $lpivessel->save();
            }

            DB::commit();
            return redirect()->back()->with('alert', 'Document deleted successfully.');
        }
        catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }

    public function deleteLpiSailingDoc(Request $request, string $filename)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $tablecolumn = $request->filetype; //table column

            // 1. Delete the file from the storage disk
            $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path
            $success = Storage::disk('public')->delete($filePath); // storage/app/public/...
            
            // 2. Delete the record from the database
            if ($success) {
                $lpivessel = LpiNavigationEquipment::find($id);
                $lpivessel->{$tablecolumn} = null;
                $lpivessel->save();
            }

            DB::commit();
            return redirect()->back()->with('alert', 'Document deleted successfully.');
        }
        catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }

    public function deleteLpiSafetyDoc(Request $request, string $filename)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $tablecolumn = $request->filetype; //table column

            // 1. Delete the file from the storage disk
            $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path
            $success = Storage::disk('public')->delete($filePath); // storage/app/public/...
            
            // 2. Delete the record from the database
            if ($success) {
                $lpivessel = LpiSafetyEquipment::find($id);
                $lpivessel->{$tablecolumn} = null;
                $lpivessel->save();
            }

            DB::commit();
            return redirect()->back()->with('alert', 'Document deleted successfully.');
        }
        catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }

    public function deleteLpiInspectionDoc(Request $request, string $filename)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $tablecolumn = $request->filetype; //table column

            // 1. Delete the file from the storage disk
            $filePath = 'basetransfer/lpi/' . $filename; // Reconstruct the path
            $success = Storage::disk('public')->delete($filePath); // storage/app/public/...
            
            // 2. Delete the record from the database
            if ($success) {
                $lpivessel = LpiInspection::find($id);
                $lpivessel->{$tablecolumn} = null;
                $lpivessel->save();
            }

            DB::commit();
            return redirect()->back()->with('alert', 'Document deleted successfully.');
        }
        catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('alert', 'Dokumen gagal dihapus !!');
        }
    }

    //Export permission letter PDF
    public function printStatusList(Request $request, $id) 
    {
        // $helper = new Helper();
        $app = Application::find($id);
        $logs = BaseTransferLog::where('application_id',$id)
        ->where('is_editing',false)
        ->leftJoin('users', 'base_transfer_logs.created_by', '=', 'users.id')
        ->select('base_transfer_logs.*','users.name')
        ->orderBy('updated_at','ASC')
        ->get();

        $data = [
            'app' => $app,
            'logs' => $logs,
        ];

        $pdf = Pdf::loadView('app.base_transfer.statuslistpdf', $data);
        $pdf->setPaper('letter');//setPaper('A4', 'portrait');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('base_transfer_app_status_list_'.$app->reference_no.'.pdf');
    }
}
