<?php
namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication as Application;
use App\Models\VeselZonAB\ZonABVesselMeeting;
use App\Models\VeselZonAB\ZonABVesselMeetingAttendee as MeetingAttendee;
use App\Models\VeselZonAB\ZonABVesselMeetingContent as MeetingContent;
use App\Models\VeselZonAB\ZonABVesselExtraFile;
use App\Models\VeselZonAB\ZonABVesselMeetingInvitation;
use App\Models\VeselZonAB\ZonABVesselLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class meetingController extends Controller
{

    public function index()
    {
        // Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = \App\Models\CodeMaster::where('code', 'PPV05B')->value('id');

        if (is_null($mppiTtCodeId)) {
            // Return an empty paginated collection if code not found
            $reviews = Application::whereRaw('0 = 1')->paginate(10);
            return view('app.VeselMppi.TT.pegawai.5_minutemeetingKickoff.index1', compact('reviews'));
        }
        
        // Get applications with sequence_no = '105' for meeting kickoff
        $reviews = Application::with(['vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '105')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.VeselMppi.TT.pegawai.5_minutemeetingKickoff.index1', compact('reviews'));
    }

    public function index2()
    {
        $application = Application::latest('created_at')->first();
        
        // Get meeting from query parameter or latest
        $meetingId = request('meeting_id');
        $meeting = $meetingId ? ZonABVesselMeeting::find($meetingId) : ZonABVesselMeeting::latest('created_at')->first();
        
        // Generate reference number if meeting doesn't have one
        $generatedRefNo = null;
        if ($application && (!$meeting || !$meeting->reference_no)) {
            $generatedRefNo = $this->generateReferenceNumber();
        }
        
        // Get invitations for the application
        $invitations = collect();
        if ($application) {
            $invitations = MeetingAttendee::where('application_id', $application->id)
                ->where('type', 'fixed')
                ->orderBy('display_order', 'asc')
                ->get();
        }
        
        // Get extra attendees
        $extraAttendees = collect();
        if ($application) {
            $extraAttendees = MeetingAttendee::where('application_id', $application->id)
                ->where('type', 'extra')
                ->orderBy('display_order', 'asc')
                ->get();
        }
        
        // Get meeting content
        $contents = collect();
        if ($meeting) {
            $contents = MeetingContent::where('meeting_id', $meeting->id)
                ->orderBy('section')
                ->orderBy('display_order')
                ->get();
        }

        return view('app.VeselMppi.TT.pegawai.5_minutemeetingKickoff.create1', compact(
            'application', 
            'meeting', 
            'invitations', 
            'extraAttendees', 
            'contents',
            'generatedRefNo'
        ));
    }

    public function store(Request $request)
    {            

        try {
            // âœ… 1) Validasi
            $validated = $request->validate([
                // Butiran Mesyuarat (WAJIB)
                'title'                       => 'nullable|string|max:255',
                'date'                        => 'nullable|date',
                'time'                        => 'nullable',
                'note_taker'                  => 'nullable|string|max:255',
                'location'                    => 'nullable|string|max:255',
                'mc'                          => 'nullable|string|max:255',

                // FIXED attendees: update status by id
                'fixed_attendance'            => 'nullable|array',
                'fixed_attendance.*.attendee_id' => 'required_with:fixed_attendance.*',
                'fixed_attendance.*.status'   => 'required_with:fixed_attendance.*|in:hadir,tidak_hadir',

                // EXTRA attendees: upsert
                'extra_attendance'            => 'nullable|array',
                'extra_attendance.*.name'     => 'required_with:extra_attendance.*|string|max:255',
                'extra_attendance.*.position' => 'nullable|string|max:255',
            ]);
            

            $meeting = DB::transaction(function () use ($validated) {

                $application = Application::latest()->first();

                // Payload asas untuk create/update
                $payload = [
                    'application_id' => $application->id,
                    'title'          => $validated['title'],
                    'date'           => $validated['date'],
                    'time'           => $validated['time'],
                    'note_taker'     => $validated['note_taker'],
                    'location'       => $validated['location'],
                    'mc'             => $validated['mc'],
                ];

                // âœ… 3) Cipta atau Kemas Kini Meeting
                if (! empty($validated['meeting_id'])) {
                    // UPDATE sedia ada (ikut meeting_id yang dihantar)
                    $meeting = ZonABVesselMeeting::findOrFail($validated['meeting_id']);
                    $meeting->fill($payload);
                    $meeting->updated_by = auth()->id() ?? $meeting->updated_by;
                    $meeting->save();
                } else {
                    // CREATE baharu - generate reference number for new meetings
                    $meeting = ZonABVesselMeeting::create([
                         ...$payload,
                        'reference_no' => $this->generateReferenceNumber(),
                        'created_by' => auth()->id(),
                    ]);
                }

                // âœ… 4) Urus Kehadiran
                if (! empty($validated['fixed_attendance'])) {
                    // Update status untuk peserta tetap (guna ID sedia ada)
                    $this->updateFixedAttendees($application->id, $validated['fixed_attendance'], $meeting->id);
                }

                if (! empty($validated['extra_attendance'])) {
                    // Upsert peserta tambahan (buat baharu / kemas kini)
                    $this->upsertExtraAttendees($application->id, $validated['extra_attendance'], $meeting->id);
                }

                return $meeting;
            });

        } catch (\Throwable $e) {
            // Transaction closure akan auto-rollback jika exception.
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }

        return redirect()
            ->route('test.test1.index2', ['meeting_id' => $meeting->id, 'tab' => 'lainlain'])
            ->with('success', 'Butiran mesyuarat & kehadiran berjaya disimpan.');
    }

    public function store2(Request $request)
    {
        try {
            // --- A) Get meeting_id from query OR hidden input, then validate it ---
            $meetingId = $request->input('meeting_id') ?? $request->query('meeting_id');

            // --- B) Validate sections payload ---
            $validated = $request->validate([
                'sections'                         => 'required|array',

                'sections.pengerusi'               => 'nullable|array',
                'sections.pengerusi.*.perkara'     => 'required|string|max:1000',
                'sections.pengerusi.*.tindakan'    => 'nullable|string|max:1000',

                'sections.perbincangan'            => 'nullable|array',
                'sections.perbincangan.*.perkara'  => 'required|string|max:1000',
                'sections.perbincangan.*.tindakan' => 'nullable|string|max:1000',

                'sections.hal'                     => 'nullable|array',
                'sections.hal.*.perkara'           => 'required|string|max:1000',
                'sections.hal.*.tindakan'          => 'nullable|string|max:1000',

                'sections.penutup'                 => 'nullable|array',
                'sections.penutup.*.perkara'       => 'required|string|max:1000',
            ]);

            DB::transaction(function () use ($validated, $meetingId) {
                $userId   = auth()->id();
                $now      = now();
                $sections = $validated['sections'] ?? [];

                // helper: wipe & insert per section
                $persist = function (string $section, array $rows) use ($meetingId, $userId, $now) {
                    // Remove existing rows for this section to keep ordering simple
                    MeetingContent::where('meeting_id', $meetingId)
                        ->where('section', $section)
                        ->delete();

                    $data  = [];
                    $order = 1;

                    foreach ($rows as $row) {
                        $perkara  = trim($row['perkara'] ?? '');
                        $tindakan = array_key_exists('tindakan', $row) ? trim((string) $row['tindakan']) : null;

                        if ($perkara === '') {
                            continue; // skip empty rows
                        }

                        // 'penutup' does not store tindakan
                        if ($section === 'penutup') {
                            $tindakan = null;
                        }

                        $data[] = [
                            'id'            => (string) Str::uuid(), // <-- MUST provide id
                            'meeting_id'    => $meetingId,
                            'section'       => $section, // pengerusi|perbincangan|hal|penutup
                            'perkara'       => $perkara,
                            'tindakan'      => $tindakan, // nullable
                            'display_order' => $order++,

                        ];
                    }

                    if (! empty($data)) {
                        MeetingContent::insert($data); // bulk insert
                    }
                };

                $persist('pengerusi', $sections['pengerusi'] ?? []);
                $persist('perbincangan', $sections['perbincangan'] ?? []);
                $persist('hal', $sections['hal'] ?? []);
                $persist('penutup', $sections['penutup'] ?? []);
            });
            
            // Update application sequence_no from 105 to 106 after meeting completion
            $application = Application::latest()->first();
            if ($application) {
                // Create log entry for sequence 106
                ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'sequence_no' => '106',
                    'remarks' => 'Minit Mesyuarat Kickoff disiapkan',
                    'created_at' => now(),
                ]);
                
                // Update application sequence
                $application->update([
                    'sequence_no' => '106',
                    'updated_at' => now(),
                ]);
            }
            
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Ralat: ' . $e->getMessage());
        }

        // IMPORTANT: redirect to index after completing the meeting
        return redirect()
            ->route('test.test1.index')
            ->with('success', 'Kandungan minit mesyuarat berjaya disimpan.');
    }

    public function preview($meetingId)
    {
        $meeting = ZonABVesselMeeting::findOrFail($meetingId);
        $application = Application::findOrFail($meeting->application_id);
        
        // Get attendees for this specific meeting
        $fixedAttendees = MeetingAttendee::where('meeting_id', $meeting->id)
            ->where('type', 'fixed')
            ->orderBy('display_order', 'asc')
            ->get();
            
        $extraAttendees = MeetingAttendee::where('meeting_id', $meeting->id)
            ->where('type', 'extra')
            ->orderBy('display_order', 'asc')
            ->get();
        
        // Combine all attendees for the template
        $allAttendees = $fixedAttendees->concat($extraAttendees)->sortBy('display_order');
        
        // Keep separate variables for backward compatibility
        $attendees = $fixedAttendees;
        
        // Get meeting content
        $contents = MeetingContent::where('meeting_id', $meeting->id)
            ->orderBy('section')
            ->orderBy('display_order')
            ->get();

        return view('app.VeselMppi.TT.pegawai.5_minutemeetingKickoff.MinuteMeeting', compact(
            'meeting', 
            'application', 
            'attendees', 
            'extraAttendees', 
            'allAttendees',
            'contents'
        ));
    }

    /* ================= Helpers ================= */

    private function generateReferenceNumber(): string
    {
        // Format: MM1-ddmmyy-xx (xx = urutan harian)
        $today = now();
        $dateStr = $today->format('dmy'); // ddmmyy format
        $prefix = "MM1-{$dateStr}";
        
        // Get count of meetings created today with same prefix
        $count = ZonABVesselMeeting::where('reference_no', 'like', $prefix . '%')
            ->whereDate('created_at', $today->toDateString())
            ->count();
        
        // Next sequence number (01, 02, 03, etc.)
        $sequence = str_pad($count + 1, 2, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$sequence}";
    }

    private function updateFixedAttendees(string $applicationId, array $rows, string $meetingId): void
    {
        foreach ($rows as $i => $row) {
            MeetingAttendee::where('id', $row['attendee_id'])
                ->where('application_id', $applicationId)
                ->where('type', 'fixed')
                ->update([
                    'meeting_id'    => $meetingId,
                    'status'        => $row['status'],
                    'display_order' => $i + 1,
                    'updated_at'    => now(),
                ]);
        }
    }

    protected function upsertExtraAttendees(string $applicationId, array $rows, string $meetingId): void
    {
        foreach ($rows as $i => $row) {
            $displayOrder = $i + 1;

            if (! empty($row['id'])) {
                // Update existing EXTRA attendee
                MeetingAttendee::updateOrCreate(
                    [
                        'id'         => $row['id'],
                        'application_id' => $applicationId,
                        'type'       => 'extra',
                    ],
                    [
                        'meeting_id'    => $meetingId,
                        'name'          => $row['name'] ?? null,
                        'position'      => $row['position'] ?? null,
                        'status'        => 'hadir',
                        'display_order' => $displayOrder,
                    ]
                );
            } else {

                MeetingAttendee::updateOrCreate(
                    [
                        'application_id' => $applicationId,
                        'type'       => 'extra',
                        'name'       => $row['name'], // required_without:id
                    ],
                    [
                        'meeting_id'    => $meetingId,
                        'position'      => $row['position'] ?? null,
                        'status'        => 'hadir',
                        'display_order' => $displayOrder,
                    ]
                );
            }
        }
    }

    public function getMinuteMeetingDocuments($applicationId)
    {
        try {
            $docs = ZonABVesselExtraFile::where('application_id', $applicationId)
                ->where('file_name', 'like', 'minute_meeting_%')
                ->orderBy('created_at', 'desc')
                ->get();
                
            return response()->json([
                'success' => true,
                'documents' => $docs->map(function($doc) {
                    return [
                        'id' => $doc->id,
                        'file_name' => $doc->file_name,
                        'file_url' => Storage::url($doc->file_path),
                        'created_at' => $doc->created_at->format('d/m/Y H:i'),
                    ];
                })
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting minute meeting documents: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching documents'
            ], 500);
        }
    }

}






