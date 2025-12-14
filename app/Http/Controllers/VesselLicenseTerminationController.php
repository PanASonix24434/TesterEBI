<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use App\Models\VesselLicenseTermination;
use App\Mail\VesselLicenseTerminationMail;
use App\Models\VesselLicenseTerminationReview;
use Barryvdh\DomPDF\Facade\Pdf;


class VesselLicenseTerminationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        // dd($user);
        $role = $user->roles->first()->name ?? '';
        // dd($role);

        // $q = VesselLicenseTermination::with(['vessel','creator'])->active();

        // if ($role === 'Pemohon') {
        //     $q->where('created_by', $user->id);
        // } else {
        //     $q->when($role === 'FA (D)', fn($qq) => $qq->where('status', 'fa_d_review_pending'))
        //       ->when($role === 'KDP', fn($qq) => $qq->where('status', 'kdp_review_pending'))
        //       ->when($role === 'PPW', fn($qq) => $qq->where('vessel_region','sarawak')->where('status','ppw_review_pending'))
        //       ->when($role === 'FA (N)', fn($qq) => $qq->where('vessel_region','!=','sarawak')->where('status','fa_n_review_pending'))
        //       ->when($role === 'KCSPT(N)', fn($qq) => $qq->where('vessel_region','!=','sarawak')->where('status','kcspt_n_review_pending'))
        //       ->when($role === 'PPN', fn($qq) => $qq->where('is_c3',false)->where('status','ppn_decision_pending'))
        //       ->when($role === 'PPT', fn($qq) => $qq->where('is_c3',true)->where('status','ppt_review_pending'))
        //       ->when($role === 'KCT', fn($qq) => $qq->where('is_c3',true)->where('status','kct_review_pending'))
        //       ->when($role === 'PK(SPT)', fn($qq) => $qq->where('is_c3',true)->where('status','pk_spt_decision_pending'));
        // }

        // $terminations = $q->latest()->paginate(1);

        //open modal
        $vessels = Vessel::where('is_active', 1)
            ->orderBy('vessel_no')
            ->get(['id','vessel_no']);

        return view('app.vessel_license_termination.index', [
            // 'terminations' => $terminations,
            'role' => $role,
            'vessels' => $vessels,
        ]);
    }

    public function data(Request $request)
    {
        $user = auth()->user();
        // dd($user);
        $role = $user->roles->first()->name ?? '';

        $query = VesselLicenseTermination::
                    // with(['vessel','creator'])
                    join('vessels', 'vessels.id', '=', 'vessel_license_terminations.vessel_id')
                    ->select([
                        'vessels.vessel_no as vessels_no',
                        'vessel_license_terminations.status as status',
                        'vessel_license_terminations.is_valid_pin',
                        'application_type',
                        'application_date',
                        'reference_no',
                        'vessels.negeri',
                        'vessels.zon',
                        'vessel_license_terminations.created_by',
                        'vessel_license_terminations.created_at',
                        'vessel_license_terminations.id',
                        'vessel_license_terminations.deleted_at',
                    ])
                    ->whereNull('vessel_license_terminations.deleted_at')
                    ->latest();

        if ($role === 'Pemohon') {
            $query->where('created_by', $user->id);
        } else {
            $query->when($role === 'FA (D)', fn($qq) => $qq->where('status', 'fa_d_review_pending'))
              ->when($role === 'KDP', fn($qq) => $qq->whereIn('status', ['kdp_review_pending', 'kdp_penyerahan_lesen_pending','lesen_tamat']))
              ->when($role === 'PPW', fn($qq) => $qq->where('vessels.negeri','Sarawak')->where('status','ppw_review_pending'))
              ->when($role === 'FA (N)', fn($qq) => $qq->where(function ($q) {
                                                            $q->whereNull('vessels.negeri')
                                                            ->orWhere('vessels.negeri', '!=', 'Sarawak');
                                                        })->where('status','fa_n_review_pending'))
              ->when($role === 'KCSPT(N)', fn($qq) => $qq->where(function ($q) {
                                                            $q->whereNull('vessels.negeri')
                                                            ->orWhere('vessels.negeri', '!=', 'Sarawak');
                                                        })->where('status','kcspt_n_review_pending'))

              ->when($role === 'PPN', fn($qq) => $qq->where('vessels.zon' ,'!==' ,'C3')->where('status','ppn_decision_pending'))
              ->when($role === 'PPT', fn($qq) => $qq->where('vessels.zon' ,'C3')->where('status','ppt_review_pending'))
              ->when($role === 'KCT', fn($qq) => $qq->where('vessels.zon' ,'C3')->where('status','kct_review_pending'))
              ->when($role === 'PK(SPT)', fn($qq) => $qq->where('vessels.zon' ,'C3')->where('status','pk_spt_decision_pending'));
        }

        return datatables()->of($query)
            ->addIndexColumn()
            ->editColumn('application_type', function ($row) {

                $data = ucfirst($row->application_type);

                return $data;

                // return "<span class='badge badge-success'>$data</span>";
            })
            ->editColumn('vessels_no', function ($row) {
                return $row->vessels_no ?: '-';
            })
            ->editColumn('status', function ($row) {
                // {{ $statusBadge[$row->status] ??
                $statusBadge = [
                    'approved' => 'badge-success',
                    'rejected' => 'badge-danger',
                ];

                $badgeColor = $statusBadge[$row->status] ?? 'badge-warning';

                $data = ucfirst($row->status);

                // return "<span class='badge $badgeColor'>$data</span>";
                return $data;

                // ucfirst($row->status);

                // if (strcasecmp($row->status, ApplicationV2::STATUS_VERIFIED) === 0) {
                //     return '<span class="badge bg-success">Disahkan</span>';
                // } else if (strcasecmp($row->status, ApplicationV2::STATUS_UNVERIFIED) === 0) {
                //     return '<span class="badge bg-danger">Tidak Disahkan</span>';
                // } else if (strcasecmp($row->status, ApplicationV2::STATUS_SUBMITTED) === 0) {
                //     return '<span class="badge bg-warning" style="color: black;">Menunggu Pengesahan</span>';
                // } else if (strcasecmp($row->status, ApplicationV2::STATUS_INACTIVE) === 0) {
                //     return '<span class="badge bg-secondary">Tidak Aktif</span>';
                // } else {
                //     return '-';
                // }
            })
            ->editColumn('application_date', function ($row) {

                return optional($row->application_date)->format('d/m/Y') ?? '';
            })
            ->editColumn('reference_no', function ($row) {

                return $row->reference_no ?? '';
            })

            // @if(($role ?? '') === 'Pemohon' && $t->status === 'draft')
            //     <a href="{{ route('vessel-license-termination.edit', $t->id) }}"
            //     class="btn btn-sm btn-secondary"
            //     title="Sambung Draf">
            //     <i class="fas fa-edit"></i>
            //     </a>
            // @endif
            // <div class="btn-group">
            //     <a href="{{ route('vessel-license-termination.show', $t->id) }}" class="btn btn-sm btn-info" title="Lihat">
            //     <i class="fas fa-eye"></i>
            //     </a>
            //     @if(in_array($role, ['FA (D)','PPW','FA (N)','PPT','KCT','PPN','PK(SPT)']))
            //     <a href="{{ route('vessel-license-termination.review.form', $t->id) }}" class="btn btn-sm btn-warning" title="Semak / Sokong / Putus">
            //         <i class="fas fa-check"></i>
            //     </a>
            //     @endif
            // </div>

            // ->filterColumn('vessels_no', function ($query, $keyword) {
            //     $query->whereRaw("
            //         EXISTS (
            //             SELECT 1 FROM vessels
            //             WHERE vessels.id = profile_user_vessel.vessel_id
            //             AND vessels.vessel_no LIKE ?
            //         )", ["%{$keyword}%"]);
            // })
            // ->orderColumn('vessels_no', function ($query, $direction) {
            //     $query->orderByRaw("GROUP_CONCAT(vessels.vessel_no ORDER BY vessels.vessel_no ASC) $direction");
            // })
            // ->editColumn('phone', function ($row) {
            //     return $row->phone_code.$row->phone;
            // })
            ->addColumn('action', function ($row) {
                $action = '<div class="d-flex gap-1">'; // Flexbox container starts

                $action .= '
                        <a href="'.route('vessel-license-termination.review.form', $row->id).'" class="btn btn-light btn-sm">
                            <i class="fas fa-search fa-fw text-dark"></i>
                        </a>
                ';

                if ($row->lesenTamat()) {
                    $action .= '
                                <button type="button" class="btn  btn-light btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#inputPin">
                                    <i class="fa fa-id-card"></i>
                                </button>
                    ';
                }


                // Show view button if Verified or Submitted
                if ($row->lesenTamatApproved()) {
                    $action .= '
                            <a href="'.route('vessel-license-termination.surat.depo', $row->id).'" class="btn btn-light btn-sm">
                                <i class="fas fa-envelope fa-fw text-dark"></i>
                            </a>
                    ';
                }

                // // Show disabled button if deactivated
                // if ($row->isDeactivated()) {
                //     $action .= '
                //         <button type="button" class="btn btn-light btn-sm" disabled>
                //             <i class="fas fa-times fa-fw text-danger"></i>
                //         </button>';
                // }
                // // Only show active Deactivate button if profile is Active AND Verified
                // else if ($row->isVerified()) {
                //     $action .= '
                //         <button type="button" class="btn btn-light btn-sm button-deactivate"
                //             data-url="'.route('profile.vesselmanager.deactivate', $row->id).'"
                //             data-text="Profil pengurus vesel ['.$row->ref.'] akan dinyahaktif.">
                //             <i class="fas fa-times fa-fw text-danger"></i>
                //         </button>';
                // }

                $action .= '</div>'; // Flexbox container ends


                return $action;
            })
            ->editColumn('vessels_region', function ($row) {
                return $row->vessels_region ?: '-';
            })
            ->rawColumns(['status','action']) //, 'action'
            ->make(true);

    }

    public function create()
    {
        $vessels = Vessel::where('is_active', 1)->orderBy('vessel_no')->get();
        return view('app.vessel_license_termination.create', compact('vessels'));
    }

    public function store(Request $request)
    {

        $vesel = Vessel::where('id', $request->vessel_id)->first();

        // dd($request);

        $validated = $request->validate([
            'vessel_id'         => ['required','uuid','exists:vessels,id'],
            // 'termination_type'  => ['required', Rule::in(['berhenti'])],
            'application_type'  => ['nullable', Rule::in(['baru','ditolak'])],
            'applicant_comment' => ['nullable','string','max:2000'],
            // 'is_c3'             => ['nullable','boolean'],
            'vessel_region'     => ['nullable', Rule::in(['sarawak','lain'])],
            'action'            => ['nullable', Rule::in(['save','submit'])],
            // 'documents.*'       => ['file','max:10240'],
            'c3_certificate'    => ['nullable','file','max:10240'],
        ]);

        $isSubmit = ($validated['action'] ?? 'submit') === 'submit';
        $isC3     = $vesel->zone == 'C3' ? true : false;

        if ($isSubmit && $isC3 && !$request->hasFile('c3_certificate')) {
            return back()->withErrors(['c3_certificate' => 'Sijil pembatalan (C3) diperlukan untuk vesel C3.'])
                         ->withInput()
                         ->with('open_modal','vlt_create'); // trigger modal
        }

        $nextStatus = 'draft';

        if ($isSubmit) {
            if (($validated['vessel_region'] ?? null) === 'sarawak') {
                $nextStatus = 'ppw_review_pending';
            } elseif ($isC3) {
                $nextStatus = 'ppt_review_pending';
            } else {
                $nextStatus = 'fa_d_review_pending';
            }
        }

        $year = now()->format('Y');
        $running = str_pad(
            \App\Models\VesselLicenseTermination::whereYear('created_at', $year)->count() + 1,
            5, '0', STR_PAD_LEFT
        );

        $termination = VesselLicenseTermination::create([
            'vessel_id'         => $validated['vessel_id'],
            'reference_no'      => "PP-LVP-01-A/{$year}/{$running}",
            'created_by'        => auth()->id(),
            // 'termination_type'  => 'Permohonan Baharu',
            'application_type'  => $validated['application_type'] ?? 'baru',
            'applicant_comment' => $validated['applicant_comment'] ?? null,
            'status'            => $nextStatus,
            // 'vessel_region'     => $validated['vessel_region'] ?? null,
            // 'is_c3'             => $isC3,
            'application_date'  => now()->toDateString(),
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('terminations/'.$termination->id, 'public');
                $termination->documents()->create([
                    'doc_type'      => 'other_supporting',
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size_bytes'    => $file->getSize(),
                ]);
            }
        }
        if ($request->hasFile('c3_certificate')) {
            $f = $request->file('c3_certificate');
            $path = $f->store('terminations/'.$termination->id, 'public');
            $termination->documents()->create([
                'doc_type'      => 'c3_deletion_cert',
                'file_path'     => $path,
                'original_name' => $f->getClientOriginalName(),
                'size_bytes'    => $f->getSize(),
            ]);
        }

        $user = auth()->user();

        $role = $user->roles->first()->name ?? '';

        //open modal
        $vessels = Vessel::where('is_active', 1)
            ->orderBy('vessel_no')
            ->get(['id','vessel_no']);

        session()->flash('success', $isSubmit
                            ? 'Permohonan penamatan dihantar untuk semakan.'
                            : 'Draf permohonan disimpan.');

        return view('app.vessel_license_termination.index',[
                        'role' => $role,
                        'vessels' => $vessels]);
    }

    public function show(string $id)
    {
        $termination = VesselLicenseTermination::with(['vessel','documents','reviews.reviewer'])->findOrFail($id);
        return view('app.vessel_license_termination.show', compact('termination'));
    }

    public function reviewForm(string $id)
    {
        $termination = VesselLicenseTermination::with(['vessel', 'creator','documents','reviews.reviewer'])->findOrFail($id);
        $pemilikVessel = User::findOrFail($termination->vessel->user_id);

        $role = auth()->user()->roles->first()->name ?? '';
        // dd($role);

        $draft_role_status = match ($termination->status) {
            // semakan daerah
           'fa_d_review_pending' => 'FA (D)',

            // semakan/pengesahan KDP
            'kdp_review_pending' => 'KDP',

            'ppw_review_pending' => 'PPW', //'ppw_decision_pending'

            'fa_n_review_pending' => 'FA (N)',
            // 'KCSPT(N)' => 'ppn_decision_pending',

            'kcspt_n_review_pending' => 'KCSPT(N)',

            // sokongan negeri

            'ppt_review_pending' => 'PPT',
            'kct_review_pending' => 'KCT',

            // keputusan
            'ppn_review_pending' => 'PPN', //  => ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',
            'pk_spt_decision_pending' => 'PK(SPT)', //=> ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',
            default    =>  null
        };

        $draftData = $termination->reviews()
                        ->where('reviewer_role',$draft_role_status)
                        ->first();

        return view('app.vessel_license_termination.review', compact('termination', 'pemilikVessel','draftData', 'role'));
    }

    public function reviewSubmit(Request $request, string $id)
    {
        $termination = VesselLicenseTermination::where('id',$id)->with('vessel')->first();
        $user = auth()->user();
        $role = $user->roles->first()->name ?? '';

        $rules = [
            'comments' => ['nullable','string','max:2000'],
            'state'    => ['nullable', Rule::in(['draft','submitted'])],
        ];

        if (in_array($role, ['FA (D)','KDP','PPW','FA (N)', 'KCSPT(N)', 'PPT','KCT'])) {
            $rules['review_status'] = ['required', Rule::in(['lengkap','tidak_lengkap'])];
        }
        if (in_array($role, ['KCSPT(N)','PPW','FA (N)','PPT','KCT'])) {
            $rules['support_status'] = ['required', Rule::in(['sokong','tidak_sokong'])];
        }
        if (in_array($role, ['PPN','PK(SPT)'])) {
            $rules['decision'] = ['required', Rule::in(['lulus','tidak_lulus'])];
        }
        $validated = $request->validate($rules);

        // === GUARD: elak duplicate review 'submitted' oleh reviewer & role yang sama ===
        $state = $validated['state'] ?? 'submitted';

        $isSubmit = $state == 'submitted' ? true : false;

        $user = auth()->user();

        $role = $user->roles->first()->name ?? '';

        //open modal
        $vessels = Vessel::where('is_active', 1)
            ->orderBy('vessel_no')
            ->get(['id','vessel_no']);


        if ($state === 'submitted') {
            $alreadySubmitted = $termination->reviews()
                ->where('reviewer_id', $user->id)
                ->where('reviewer_role', $role)
                ->where('state', 'submitted')
                ->exists();

            if ($alreadySubmitted) {
                return back()
                    ->withErrors([
                        'state' => 'Semakan telah dihantar sebelum ini. Gunakan draf untuk kemaskini, atau minta penyelia batalkan semakan terdahulu.'
                    ])
                    ->withInput();
            }
        }
        // === END GUARD ===

        // dd( $state, $isSubmit, $request);
        if (!$isSubmit){
            // dd('');
            $termination->reviews()
                    ->updateOrCreate(
                        ['reviewer_id' => $user->id, 'reviewer_role' => $role, 'state' => 'draft'],
                        [
                            'reviewer_id'   => $user->id,
                            'reviewer_role' => $role,
                            'review_status' => $validated['review_status'] ?? null,
                            'support_status'=> $validated['support_status'] ?? null,
                            'decision'      => $validated['decision'] ?? null,
                            'comments'      => $validated['comments'] ?? null,
                            'state'         => 'draft',
                        ],
                    );

            session()->flash('success', 'Draf permohonan disimpan.');

            return view('app.vessel_license_termination.index',[
                'role' => $role,
                'vessels' => $vessels,
            ]);

        }

        // dd($validated);
        if($role !== 'PK(SPT)') $lengkap = $validated['review_status'] == 'lengkap' ? true : false;
        $vessel_sarawak = $termination->vessel->negeri;
        // dd($vessel_sarawak);
        // true;
        $is_c3 = true;


        $next = match ($role) {
            // semakan daerah
            'FA (D)' => $lengkap
                        ? 'kdp_review_pending'
                        : 'baru',

            // semakan/pengesahan KDP
            'KDP' => $lengkap
                        ? ($vessel_sarawak ? 'ppw_review_pending' : 'fa_n_review_pending')
                        : 'fa_d_review_pending',

            'PPW'      => $lengkap
                            ? 'ppw_make_decision'
                            : 'kdp_review_pending', //

            'FA (N)'   => $lengkap
                            ? 'kcspt_n_review_pending'
                            : 'fa_d_review_pending',
            // 'KCSPT(N)' => 'ppn_decision_pending',

            'KCSPT(N)'  => $lengkap
                            ? ($is_c3 ? 'ppt_review_pending' : 'ppn_review_pending' )   // Sarawak → terus PPN
                            : 'kdp_review_pending',

            'PPN'   => $lengkap
                        ? ($validated['decision'] === 'lulus' ? 'approved' : 'rejected')  // Sarawak → terus PPN
                        : 'kcspt_n_review_pending',

            'PPT'      =>  $lengkap
                            ? 'kct_review_pending'   // Sarawak → terus PPN
                            : 'ppn_review_pending',

            'KCT'      => 'pk_spt_decision_pending',



            'PK(SPT)'=>  'pk_spt_make_decision' , // Sarawak → terus PPN

            default    => $termination->status,
        };


        $next_role = match ($next) {
            // semakan daerah
           'fa_d_review_pending' => 'FA (D)',

            // semakan/pengesahan KDP
            'kdp_review_pending' => 'KDP',

            'ppw_review_pending' => 'PPW', //'ppw_decision_pending'

            'fa_n_review_pending' => 'FA(N)',
            // 'KCSPT(N)' => 'ppn_decision_pending',

            'kcspt_n_review_pending' => 'KCSPT(N)',

            // sokongan negeri

            'ppt_review_pending' => 'PPT',

            'kct_review_pending' => 'KCT',

            // keputusan
            'ppn_review_pending' => 'PPN', //  => ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',
            'pk_spt_decision_pending' => 'PK(SPT)', //=> ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',

            default    =>  null
        };

        if (in_array($role, ['PPN','PK(SPT)']) && !empty($validated['decision'])) {
            $validated['decision'] === 'lulus' ? $termination->markApproved()
                                               : $termination->markRejected();


            $pemohon = $termination->creator;
            $noPin =  $this->createPinNo($termination);
            $vessel_no = $termination->vessel->vessel_no;

            $this->sentNotification($pemohon ,$noPin, $validated['decision'], $vessel_no);


            $validated['decision'] === 'lulus' ?  $termination->update(['status' => 'kdp_penyerahan_lesen_pending'])
                                               : $termination->markRejected();

            session()->flash('success','Permohonan Penamatan Lesen Vesel '.$validated['decision']);

            return view('app.vessel_license_termination.index',[
                // 'terminations' => $terminations,
                'role' => $role,
                'vessels' => $vessels,
            ]);

        } else {

            $termination->update(['status' => $next]);
        }


        if($role == 'PPW' && $lengkap ){

            $msg = 'Ulasan berjaya disimpan';

        }else{

            $msg = 'Permohonan penamatan dihantar untuk semakan '.$next_role.'.';
        }

        session()->flash('success', $msg);

        return view('app.vessel_license_termination.index',[
            // 'terminations' => $terminations,
            'role' => $role,
            'vessels' => $vessels,
        ]);
    }

    public function reviewSubmitold(Request $request, string $id)
    {
        $termination = VesselLicenseTermination::findOrFail($id);
        $user = auth()->user();
        $role = $user->roles->first()->name ?? '';

        // dd($request);

        $rules = [
            'comments' => ['nullable','string','max:2000'],
            'state'    => ['nullable', Rule::in(['draft','submitted'])],
        ];

        if (in_array($role, ['FA (D)','KDP','PPW','FA (N)','PPT','KCT'])) {
            $rules['review_status'] = ['required', Rule::in(['lengkap','tidak_lengkap'])];
        }
        if (in_array($role, ['KCSPT(N)','PPW','FA (N)','PPT','KCT'])) {
            $rules['support_status'] = ['required', Rule::in(['sokong','tidak_sokong'])];
        }
        if (in_array($role, ['PPN','PK(SPT)'])) {
            $rules['decision'] = ['required', Rule::in(['lulus','tidak_lulus'])];
        }
        $validated = $request->validate($rules);

        // === GUARD: elak duplicate review 'submitted' oleh reviewer & role yang sama ===
        $state = $validated['state'] ?? 'submitted';

        $isSubmit = $state == 'submitted' ? true : false;

        if ($state === 'submitted') {
            $alreadySubmitted = $termination->reviews()
                ->where('reviewer_id', $user->id)
                ->where('reviewer_role', $role)
                ->where('state', 'submitted')
                ->exists();

            if ($alreadySubmitted) {
                return back()
                    ->withErrors([
                        'state' => 'Semakan telah dihantar sebelum ini. Gunakan draf untuk kemaskini, atau minta penyelia batalkan semakan terdahulu.'
                    ])
                    ->withInput();
            }
        }
        // === END GUARD ===

        // dd( $state, $isSubmit, $request);
        if (!$isSubmit){

            $alreadydraft = $termination->reviews()
                    ->updateOrInsert(
                        ['reviewer_id' => $user->id, 'reviewer_role' => $role, 'state' => 'draft'],
                        [
                            'reviewer_id'   => $user->id,
                            'reviewer_role' => $role,
                            'review_status' => $validated['review_status'] ?? null,
                            'support_status'=> $validated['support_status'] ?? null,
                            'decision'      => $validated['decision'] ?? null,
                            'comments'      => $validated['comments'] ?? null,
                            'state'         => 'draft',
                        ],
                    );

        }

        $lengkap = $validated['review_status'] == 'lengkap' ? true : false;

        $vessel_sarawak = false;
        $is_c3 = true;


        $next = match ($role) {
            // semakan daerah
            'FA (D)' => function ( ) use ($lengkap) {

                        return $lengkap
                                ? 'kdp_review_pending'
                                : 'baru';

                    },

            // semakan/pengesahan KDP
            'KDP' => function ( ) use ($vessel_sarawak, $lengkap) {

                        return $lengkap
                                ? ($vessel_sarawak ? 'ppw_review_pending' : 'fa_n_review_pending')
                                : 'fa_d_review_pending';

                    },

            'PPW'      => 'ppw_decision_pending', //
            'FA (N)'   => 'kcspt_n_review_pending',
            // 'KCSPT(N)' => 'ppn_decision_pending',

            'KCSPT(N)'  => $is_c3
                        ? 'ppt_review_pending'   // Sarawak → terus PPN
                        : 'kcspt_n_decision_pending',

            // sokongan negeri

            'PPT'      => 'kct_review_pending',
            'KCT'      => 'pk_spt_decision_pending',

            // keputusan
            'PPN'    => ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',
            'PK(SPT)'=> ($validated['decision'] ?? null) === 'lulus' ? 'approved' : 'rejected',
            default    => $termination->status,
        };



        if (in_array($role, ['PPN','PK(SPT)']) && !empty($validated['decision'])) {
            $validated['decision'] === 'lulus' ? $termination->markApproved()
                                               : $termination->markRejected();
        } else {
            $termination->update(['status' => $next]);
        }

        session()->flash('success', $isSubmit
                    ? 'Permohonan penamatan dihantar untuk semakan.'
                    : 'Draf permohonan disimpan.');

        return back();
    }

    public function edit(string $id)
    {
        $termination = VesselLicenseTermination::with(['documents'])
            ->where('created_by', auth()->id())
            ->where('status', 'draft') // hanya draf boleh diedit
            ->findOrFail($id);

        $vessels = Vessel::where('is_active', 1)->orderBy('vessel_no')->get();

        // Guna semula view create untuk isi balik data
        return view('app.vessel_license_termination.create', [
            'vessels'     => $vessels,
            'termination' => $termination, // <- penting untuk pre-fill
            'isEdit'      => true,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $termination = VesselLicenseTermination::where('created_by', auth()->id())->findOrFail($id);

        // Lock: bila bukan draf, tak boleh ubah lagi
        if ($termination->status !== 'draft') {
            return back()->with('error', 'Permohonan telah dihantar dan tidak boleh diubah.');
        }

        $validated = $request->validate([
            'vessel_id'         => ['required','uuid','exists:vessels_ikan,id'],
            'termination_type'  => ['required', Rule::in(['berhenti'])],
            'application_type'  => ['nullable', Rule::in(['baru','ditolak'])],
            'applicant_comment' => ['nullable','string','max:2000'],
            'is_c3'             => ['nullable','boolean'],
            'vessel_region'     => ['nullable', Rule::in(['sarawak','lain'])],
            'action'            => ['nullable', Rule::in(['save','submit'])],
            'documents.*'       => ['file','max:10240'],
            'c3_certificate'    => ['nullable','file','max:10240'],
        ]);

        $isSubmit = ($validated['action'] ?? 'save') === 'submit';
        $isC3     = (bool)($validated['is_c3'] ?? false);

        // Keperluan C3 hanya bila submit; benarkan skip jika masih draf
        if ($isSubmit && $isC3) {
            $hasC3 = $termination->documents()->where('doc_type','c3_deletion_cert')->exists();
            if (!$hasC3 && !$request->hasFile('c3_certificate')) {
                return back()->withErrors(['c3_certificate' => 'Sijil pembatalan (C3) diperlukan untuk vesel C3.'])
                            ->withInput();
            }
        }

        // Update field draf
        $termination->fill([
            'vessel_id'         => $validated['vessel_id'],
            'termination_type'  => $validated['termination_type'],
            'application_type'  => $validated['application_type'] ?? $termination->application_type ?? 'baru',
            'applicant_comment' => $validated['applicant_comment'] ?? null,
            'vessel_region'     => $validated['vessel_region'] ?? null,
            'is_c3'             => $isC3,
        ])->save();

        // Simpan dokumen tambahan (termasuk C3 jika ada)
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('terminations/'.$termination->id, 'public');
                $termination->documents()->create([
                    'doc_type'      => 'other_supporting',
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size_bytes'    => $file->getSize(),
                ]);
            }
        }
        if ($request->hasFile('c3_certificate')) {
            $f = $request->file('c3_certificate');
            $path = $f->store('terminations/'.$termination->id, 'public');
            $termination->documents()->create([
                'doc_type'      => 'c3_deletion_cert',
                'file_path'     => $path,
                'original_name' => $f->getClientOriginalName(),
                'size_bytes'    => $f->getSize(),
            ]);
        }

        // Submit → tentukan laluan seterusnya & lock (status bukan 'draft')
        if ($isSubmit) {
            if (($validated['vessel_region'] ?? $termination->vessel_region) === 'sarawak') {
                $nextStatus = 'ppw_review_pending';
            } elseif ($isC3) {
                $nextStatus = 'ppt_review_pending';
            } else {
                $nextStatus = 'fa_d_review_pending';
            }
            $termination->update(['status' => $nextStatus, 'application_date' => $termination->application_date ?? now()->toDateString()]);

            return redirect()->route('vessel-license-termination.show', $termination->id)
                            ->with('success','Permohonan penamatan dihantar untuk semakan.');
        }

        // Save draf sahaja
        return back()->with('success','Draf permohonan disimpan.');
    }

    public function sentNotification($Pemohon, $NoPin, $status, $vessel_no){

        // dd($this->getEmailByRole());
        $mails = $this->getEmailByRole();
        $data = [
            'status' => $status,
            'noPin' => $NoPin,
            'pemohon' => $Pemohon,
            'vessel_no'=> $vessel_no
        ];

        // pemakluman keputusan pembatalan
        foreach ($mails as $key => $value) {
            Mail::to($value)->send(new VesselLicenseTerminationMail([
                'status' => $status,
                'pemohon' => $Pemohon,
                'vessel_no'=> $vessel_no
            ]));
        }

        //bersama no pin
        Mail::to($Pemohon->email)->send(new VesselLicenseTerminationMail($data));

    }

    public function getEmailByRole()
    {
        // 'PK(SPT)', 'BKOPP', 'PPN', 'FA (D)',
        $roleNames = ['KDP'];

        $data = User::whereHas('roles', function ($q) use ($roleNames) {
                $q->whereIn('name', $roleNames);
            })
            ->distinct()
            ->pluck('email');

        return $data;
    }

    public function createPinNo($obj)
    {
        $noPin = $this->generatePin();

        $userValidPin = $this->verifyPin($noPin);

        $data = '';

        if(!$userValidPin){

            $data = VesselLicenseTermination::where('id',$obj->id)
                        ->update([
                            'pin_no' => $noPin,
                            'is_valid_pin' => true
                        ]);

            return $noPin;

        }else{

            $this->createPinNo($obj);
        }

        return $data;

    }

    public function generatePin()
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function verifyPin($pin)
    {
        return VesselLicenseTermination::where('pin_no', $pin)
                                        ->where('is_valid_pin', true)
                                        ->exists();
    }

    public function serahLesen(Request $request){

        $rules = [
            'pin_no'    => ['required'],
            'ssd_no' => ['required','string','max:2000'],
        ];


        $validated = $request->validate($rules);

        $pin = $validated['pin_no'];

        $veriyPin = $this->verifyPin($pin);
        // dd($veriyPin);

        if($veriyPin){
            $data = VesselLicenseTermination::where([
                'pin_no' => $pin,
                'is_valid_pin' => true
            ])->update([
                'is_valid_pin' => false,
                'status'=> 'lesen_tamat',
                'application_type'=> 'Selesai'

            ]);
        }

        session()->flash('success', 'Lesen Berjaya ditamatkan.');

        return back();
    }


    public function suratDeposit(Request $request){

        // Get permohonan with relationship
        $permohonan = VesselLicenseTermination::with('vessel','creator')->findOrFail($request->id);

        // Ensure pengesahan exists
        $pengesahan = $permohonan->status;

        if ($pengesahan !== 'lesen_tamat') {
            abort(404, 'Maklumat pengesahan tidak dijumpai.');
        }

        // Load PDF view
        $pdf = Pdf::loadView('pdf.surat-deposit-pukat-tunda', [
            'permohonan' => $permohonan,
            'pengesahan' => $pengesahan,
        ]);

        return $pdf->download('Surat_Tuntutan_Deposit_' . ($permohonan->creator->name ?? 'tanpa_nama') . '.pdf');
    }


}




