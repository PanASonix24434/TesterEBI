<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_A;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PematuhanPelesenan extends Controller
{
    protected $applicationType = 'PP-GE-01-A';

    protected $negativeFeedback = [];

    protected $draftFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {

        $userId = auth()->id();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->value('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->where('application_type_id', $applicationTypeId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $negativeFeedback = $this->negativeFeedback;
        $draftFeedback    = $this->draftFeedback;
        $appealFeedback   = $this->appealFeedback;

        $user     = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PengesahanPematuhanPelesenan.index', compact(
            'applications',
            'draftFeedback',
            'negativeFeedback',
            'appealFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));

    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PengesahanPematuhanPelesenan.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

        ));
    }
}
