<?php

namespace App\Http\Controllers\NelayanDarat\senarai;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use Illuminate\Http\Request;

class senaraiController extends Controller
{
    public function index(Request $request)
    {
        // Dropdown options for application type
        $applicationType = CodeMaster::where('type', 'application_type')->pluck('name', 'id');
 
        // Base query with relationships
        $query = darat_application::with([
            'applicationType',
            'applicationStatus',
            'user.entity', // Ensure 'entity' relationship exists in User model
            'fetchPin'
        ])->orderBy('created_at', 'desc');

  

        // Filter: IC number (username in users table)
        if ($request->filled('ic_number')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('username', 'like', '%' . $request->ic_number . '%');
            });
        }

        // Filter: Application type
        if ($request->filled('application_type_id')) {
            $query->where('application_type_id', $request->application_type_id);
        }

        // Filter: Reference number
        if ($request->filled('reference_number')) {
            $query->where('no_rujukan', 'like', '%' . $request->reference_number . '%');
        }

        // Get the filtered result
        $applications = $query->get();

        // Return the view with data
        return view('app.NelayanDarat.senaraiPermohonan.index', compact('applications', 'applicationType'));
    }
}
