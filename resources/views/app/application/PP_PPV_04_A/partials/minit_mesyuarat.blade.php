@php
    use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
    use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
    use Illuminate\Support\Collection;

    $existingMeeting = $existingMeeting ?? ((isset($application) && isset($application->id))
        ? ppv04aVesselMinuteMeeting::where('application_id', $application->id)->latest()->first()
        : null);
    $kickoff = $kickoff ?? ((isset($application) && isset($application->id))
        ? ppv04aVesselKickoff::where('application_id', $application->id)
            ->where('type_meeting', 'Kick-off Pembinaan')
            ->first()
        : null);

    $fixedAttendees = [];
    $extraAttendees = [];

    $oldFixed = collect(old('attendees', []));

    if ($oldFixed->isNotEmpty()) {
        foreach ($oldFixed as $row) {
            $fixedAttendees[] = [
                'display_name' => $row['display_name'] ?? $row['name'] ?? '',
                'user_id' => $row['user_id'] ?? null,
                'position' => $row['position'] ?? '',
                'status' => $row['status'] ?? null,
            ];
        }
    } elseif (isset($attendanceRecords) && $attendanceRecords instanceof Collection && $attendanceRecords->isNotEmpty()) {
        foreach ($attendanceRecords as $record) {
            if ($record->user_id) {
                $fixedAttendees[] = [
                    'display_name' => $record->user->name ?? $record->name ?? 'N/A',
                    'user_id' => $record->user_id,
                    'position' => $record->position ?? '',
                    'status' => $record->is_present ? 'hadir' : 'tidak_hadir',
                ];
            }
        }
    }

    $oldExtra = collect(old('new_attendees', []));
    if ($oldExtra->isNotEmpty()) {
        foreach ($oldExtra as $row) {
            if (!empty($row['name']) || !empty($row['position'])) {
                $extraAttendees[] = [
                    'id' => $row['id'] ?? null,
                    'name' => $row['name'] ?? '',
                    'position' => $row['position'] ?? '',
                    'status' => $row['status'] ?? 'hadir',
                ];
            }
        }
    } elseif (isset($attendanceRecords) && $attendanceRecords instanceof Collection && $attendanceRecords->isNotEmpty()) {
        foreach ($attendanceRecords as $record) {
            if (empty($record->user_id)) {
                $extraAttendees[] = [
                    'id' => $record->id,
                    'name' => $record->name ?? '',
                    'position' => $record->position ?? '',
                    'status' => $record->is_present ? 'hadir' : 'tidak_hadir',
                ];
            }
        }
    }

    $perutusanRows = old('perutusan', [[]]);
    $discussionRows = old('discussion', [[]]);
    $otherMattersRows = old('other_matters', [[]]);
    $postponementRows = old('meeting_postponement', [[]]);
@endphp

<input type="hidden" name="uuid" value="{{ $application->uuid ?? ($kickoff->uuid ?? '') }}">

{{-- <div class="card mt-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Minit Mesyuarat Kick-off</h5>
    </div> --}}
    <div class="card-body">
        <div class="pt-3">
            <h5>Maklumat Mesyuarat &amp; Kehadiran</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="reference_number" class="form-label">Nombor Rujukan Mesyuarat <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="reference_number" name="reference_number" class="form-control"
                                   value="{{ old('reference_number', $existingMeeting->reference_number ?? ppv04aVesselMinuteMeeting::generateReferenceNumber()) }}"
                                   readonly required>
                            <span class="input-group-text" id="ref-status"></span>
                        </div>
                        <small class="form-text text-muted">Format: MM1-ddmmyy-xx (xx = urutan harian)</small>
                    </div>
                    <div class="col-md-6">
                        <label for="meeting_title" class="form-label">Tajuk Mesyuarat <span class="text-danger">*</span></label>
                        <input type="text" id="meeting_title" name="meeting_title" class="form-control"
                               placeholder="Contoh: Mesyuarat Bulanan Projek A"
                               value="{{ old('meeting_title', $existingMeeting->meeting_title ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="meeting_date" class="form-label">Tarikh <span class="text-danger">*</span></label>
                        <input type="date" id="meeting_date" name="meeting_date" class="form-control"
                               value="{{ old('meeting_date', $existingMeeting->meeting_date ? \Carbon\Carbon::parse($existingMeeting->meeting_date)->format('Y-m-d') : now()->format('Y-m-d')) }}"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="meeting_time" class="form-label">Masa <span class="text-danger">*</span></label>
                        <input type="time" id="meeting_time" name="meeting_time" class="form-control"
                               value="{{ old('meeting_time', $existingMeeting->meeting_time ? \Carbon\Carbon::parse($existingMeeting->meeting_time)->format('H:i') : '') }}"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="secretary_name" class="form-label">Pencatat <span class="text-danger">*</span></label>
                        <input type="text" id="secretary_name" name="secretary_name" class="form-control"
                               placeholder="Contoh: Ahmad bin Ali"
                               value="{{ old('secretary_name', $existingMeeting->secretary_name ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="meeting_location" class="form-label">Tempat / Lokasi <span class="text-danger">*</span></label>
                        <input type="text" id="meeting_location" name="meeting_location" class="form-control"
                               placeholder="Contoh: Bilik Mesyuarat Utama, Tingkat 3"
                               value="{{ old('meeting_location', $existingMeeting->meeting_location ?? optional($kickoff)->new_shipyard_suggestion ?? optional($kickoff)->meeting_place ?? '') }}"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="chairperson_name" class="form-label">Pengerusi <span class="text-danger">*</span></label>
                        <input type="text" id="chairperson_name" name="chairperson_name" class="form-control"
                               placeholder="Contoh: Puan Noraini bt. Osman"
                               value="{{ old('chairperson_name', $existingMeeting->chairperson_name ?? '') }}" required>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-2">Senarai Kehadiran (Peserta Tetap)</h5>
                <p class="text-muted small mb-2">Ditetapkan daripada jemputan rasmi - <span class="text-danger">*Wajib pilih status kehadiran untuk setiap peserta</span></p>

                <div class="table-responsive rounded-3 mb-3 border">
                    <table class="table align-middle" id="attendance-fixed-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px;">Bil.</th>
                                <th>Nama</th>
                                <th>Jawatan</th>
                                <th style="min-width:260px;">Status Kehadiran <span class="text-danger">*</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fixedAttendees as $index => $attendee)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-medium">{{ $attendee['display_name'] ?: 'N/A' }}</span>
                                        <input type="hidden" name="attendees[{{ $index }}][user_id]" value="{{ $attendee['user_id'] }}">
                                        <input type="hidden" name="attendees[{{ $index }}][position]" value="{{ $attendee['position'] }}">
                                        <input type="hidden" name="attendees[{{ $index }}][display_name]" value="{{ $attendee['display_name'] }}">
                                    </td>
                                    <td>{{ $attendee['position'] ?: 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <label class="form-check me-3">
                                                <input class="form-check-input" type="radio" name="attendees[{{ $index }}][status]" value="hadir" {{ ($attendee['status'] ?? '') === 'hadir' ? 'checked' : '' }}>
                                                Hadir
                                            </label>
                                            <label class="form-check">
                                                <input class="form-check-input" type="radio" name="attendees[{{ $index }}][status]" value="tidak_hadir" {{ ($attendee['status'] ?? '') === 'tidak_hadir' ? 'checked' : '' }}>
                                                Tidak Hadir
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted text-center">Tiada jemputan mesyuarat ditemui. Sila pastikan jemputan mesyuarat telah dibuat terlebih dahulu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-success btn-sm mb-4" id="mark-fixed-present">Tandai Semua Hadir</button>

                <h5 class="mb-2">Senarai Kehadiran (Peserta Tambahan)</h5>
                <p class="text-muted small mb-2">Tetamu luar jemputan</p>

                <div class="table-responsive rounded-3 border">
                    <table class="table align-middle" id="attendance-extra-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px;">Bil.</th>
                                <th>Nama</th>
                                <th>Jawatan</th>
                                <th style="width:70px;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $extraRows = count($extraAttendees) ? $extraAttendees : [[
                                    'name' => '',
                                    'position' => '',
                                    'status' => 'hadir',
                                ]];
                            @endphp

                            @foreach($extraRows as $i => $row)
                                <tr>
                                    <td class="row-index">{{ $loop->iteration }}</td>
                                    <td>
                                        <input type="hidden" name="new_attendees[{{ $i }}][status]" value="{{ $row['status'] ?? 'hadir' }}">
                                        <input type="text" class="form-control" name="new_attendees[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Contoh: Nama Penuh">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="new_attendees[{{ $i }}][position]" value="{{ $row['position'] ?? '' }}" placeholder="Contoh: Jawatan">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-extra-row" {{ $loop->count === 1 ? 'disabled' : '' }}>
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="extra-row-clone" class="d-none">
                                <td class="row-index"></td>
                                <td>
                                    <input type="hidden" name="new_attendees[__INDEX__][status]" value="hadir" disabled>
                                    <input type="text" class="form-control" name="new_attendees[__INDEX__][name]" placeholder="Contoh: Nama Penuh" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="new_attendees[__INDEX__][position]" placeholder="Contoh: Jawatan" disabled>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-extra-row" disabled>
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex mt-2 gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-extra-attendee">+ Tambah Baris</button>
                </div>

            </div>

            <hr class="my-5">

            <div class="pt-3">
                <h5>Kandungan Minit</h5>
                <div class="mb-4">
                    <h5 class="mb-2">Ucapan Pengerusi</h5>
                    <div class="table-responsive rounded-3 mb-3 border">
                        <table class="section-table table align-middle" id="tbl-pengerusi" data-section="perutusan">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60px;">Bil.</th>
                                    <th>Perkara</th>
                                    <th>Tindakan</th>
                                    <th style="width:70px;">Padam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($perutusanRows as $index => $content)
                                    <tr>
                                        <td class="row-index">{{ $index + 1 }}</td>
                                        <td>
                                            <input type="text" class="form-control" name="perutusan[{{ $index }}][issue]" placeholder="Contoh: Ucapan aluan &amp; objektif mesyuarat" value="{{ $content['issue'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="perutusan[{{ $index }}][action]" placeholder="Contoh: Edar agenda kepada semua" value="{{ $content['action'] ?? '' }}">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ count($perutusanRows) <= 1 ? 'disabled' : '' }}>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="row-index">1</td>
                                        <td>
                                            <input type="text" class="form-control" name="perutusan[0][issue]" placeholder="Contoh: Ucapan aluan &amp; objektif mesyuarat" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="perutusan[0][action]" placeholder="Contoh: Edar agenda kepada semua">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="row-clone-pengerusi" class="d-none clone-row">
                                    <td class="row-index"></td>
                                    <td>
                                        <input type="text" class="form-control" name="perutusan[0][issue]" placeholder="Perkara" required disabled>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="perutusan[0][action]" placeholder="Tindakan" disabled>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-pengerusi" data-clone="#row-clone-pengerusi">
                        <i class="fa fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>

                <div class="mb-4">
                    <h5 class="mb-2">Perbincangan</h5>
                    <div class="table-responsive rounded-3 mb-3 border">
                        <table class="section-table table align-middle" id="tbl-perbincangan" data-section="discussion">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60px;">Bil.</th>
                                    <th>Perkara</th>
                                    <th>Tindakan</th>
                                    <th style="width:70px;">Padam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($discussionRows as $index => $content)
                                    <tr>
                                        <td class="row-index">{{ $index + 1 }}</td>
                                        <td>
                                            <input type="text" class="form-control" name="discussion[{{ $index }}][issue]" placeholder="Contoh: Status kemajuan modul A" value="{{ $content['issue'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="discussion[{{ $index }}][action]" placeholder="Contoh: Sedia laporan mingguan" value="{{ $content['action'] ?? '' }}">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ count($discussionRows) <= 1 ? 'disabled' : '' }}>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="row-index">1</td>
                                        <td>
                                            <input type="text" class="form-control" name="discussion[0][issue]" placeholder="Contoh: Status kemajuan modul A" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="discussion[0][action]" placeholder="Contoh: Sedia laporan mingguan">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="row-clone-perbincangan" class="d-none clone-row">
                                    <td class="row-index"></td>
                                    <td>
                                        <input type="text" class="form-control" name="discussion[0][issue]" placeholder="Perkara" required disabled>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="discussion[0][action]" placeholder="Tindakan" disabled>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-perbincangan" data-clone="#row-clone-perbincangan">
                        <i class="fa fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>

                <div class="mb-4">
                    <h5 class="mb-2">Hal-hal Lain</h5>
                    <div class="table-responsive rounded-3 mb-3 border">
                        <table class="section-table table align-middle" id="tbl-hal" data-section="other_matters">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60px;">Bil.</th>
                                    <th>Perkara</th>
                                    <th>Tindakan</th>
                                    <th style="width:70px;">Padam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($otherMattersRows as $index => $content)
                                    <tr>
                                        <td class="row-index">{{ $index + 1 }}</td>
                                        <td>
                                            <input type="text" class="form-control" name="other_matters[{{ $index }}][issue]" placeholder="Contoh: Pengumuman cuti syarikat" value="{{ $content['issue'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="other_matters[{{ $index }}][action]" placeholder="Contoh: Edarkan notis rasmi" value="{{ $content['action'] ?? '' }}">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ count($otherMattersRows) <= 1 ? 'disabled' : '' }}>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="row-index">1</td>
                                        <td>
                                            <input type="text" class="form-control" name="other_matters[0][issue]" placeholder="Contoh: Pengumuman cuti syarikat" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="other_matters[0][action]" placeholder="Contoh: Edarkan notis rasmi">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="row-clone-hal" class="d-none clone-row">
                                    <td class="row-index"></td>
                                    <td>
                                        <input type="text" class="form-control" name="other_matters[0][issue]" placeholder="Perkara" required disabled>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="other_matters[0][action]" placeholder="Tindakan" disabled>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-hal" data-clone="#row-clone-hal">
                        <i class="fa fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>

                <div class="mb-4">
                    <h5 class="mb-2">Penutup</h5>
                    <div class="table-responsive rounded-3 mb-3 border">
                        <table class="section-table table align-middle" id="tbl-penutup" data-section="meeting_postponement">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60px;">Bil.</th>
                                    <th>Perkara</th>
                                    <th style="width:70px;">Padam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($postponementRows as $index => $content)
                                    <tr>
                                        <td class="row-index">{{ $index + 1 }}</td>
                                        <td>
                                            <input type="text" class="form-control" name="meeting_postponement[{{ $index }}][issue]" placeholder="Contoh: Ucapan terima kasih &amp; masa tamat" value="{{ $content['issue'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ count($postponementRows) <= 1 ? 'disabled' : '' }}>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="row-index">1</td>
                                        <td>
                                            <input type="text" class="form-control" name="meeting_postponement[0][issue]" placeholder="Contoh: Ucapan terima kasih &amp; masa tamat" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="row-clone-penutup" class="d-none clone-row">
                                    <td class="row-index"></td>
                                    <td>
                                        <input type="text" class="form-control" name="meeting_postponement[0][issue]" placeholder="Perkara" required disabled>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-penutup" data-clone="#row-clone-penutup">
                        <i class="fa fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ url()->previous() }}" class="btn bg-dark">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-info ms-1" id="preview_btn">
                        <i class="fa fa-eye me-1"></i> Preview
                    </button>
                    <button type="submit" class="btn btn-success ms-1" id="btnSubmit">
                        <i class="fa fa-paper-plane me-1"></i> Hantar
                    </button>
                </div>
            </div>

        @if (session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $m)
                        <li>{{ $m }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function toUpperCaseInputs($elements) {
                $elements.each(function() {
                    const currentVal = $(this).val();
                    if (currentVal && typeof currentVal === 'string') {
                        $(this).val(currentVal.toUpperCase());
                    }
                });
            }

            toUpperCaseInputs($("input[type=text], textarea"));

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return (val || '').toUpperCase();
                });
            });

            function updateRefStatus() {
                const refNo = $('#reference_number').val();
                if (refNo && !/AKAN DIJANA/i.test(refNo)) {
                    $('#ref-status').html('<i class="fa fa-check text-success" title="Reference number generated"></i>');
                } else {
                    $('#ref-status').html('<i class="fa fa-clock text-warning" title="Will be generated automatically"></i>');
                }
            }

            updateRefStatus();

            function validateAttendanceForm() {
                const $rows = $('#attendance-fixed-table tbody tr');
                if (!$rows.length || $rows.first().find('td').length < 4) {
                    return true;
                }

                let unselected = [];
                $rows.each(function() {
                    const $row = $(this);
                    const name = $row.find('td:nth-child(2) span').text().trim();
                    const hasRadio = $row.find('input[type="radio"]').length > 0;
                    if (!hasRadio) {
                        return;
                    }
                    if ($row.find('input[type="radio"]:checked').length === 0) {
                        unselected.push(name || 'Peserta tanpa nama');
                    }
                });

                if (unselected.length) {
                    alert('Sila pilih status kehadiran untuk peserta berikut:\n\n' + unselected.join('\n'));
                    return false;
                }

                return true;
            }

            $('#mark-fixed-present').on('click', function() {
                $('#attendance-fixed-table input[value="hadir"]').prop('checked', true);
            });

            const $extraTbody = $('#attendance-extra-table tbody');

            function reindexExtraRows() {
                const $rows = $extraTbody.children('tr').not('#extra-row-clone');
                $rows.each(function(i) {
                    $(this).find('.row-index').text(i + 1);
                    $(this).find('[name]').each(function() {
                        const updated = $(this).attr('name').replace(/new_attendees\[(?:\d+|__INDEX__)\]\[(\w+)\]/, 'new_attendees[' + i + '][$1]');
                        $(this).attr('name', updated);
                    });
                });
                $rows.find('.remove-extra-row').prop('disabled', $rows.length === 1);
            }

            $('#add-extra-attendee').on('click', function() {
                const $clone = $('#extra-row-clone').clone().removeAttr('id').removeClass('d-none');
                $clone.find(':input').prop('disabled', false).val('');
                const tempIndex = Date.now();
                $clone.find('[name]').each(function() {
                    $(this).attr('name', $(this).attr('name').replace('__INDEX__', tempIndex));
                });
                $extraTbody.append($clone);
                reindexExtraRows();
            });

            $extraTbody.on('click', '.remove-extra-row', function() {
                $(this).closest('tr').remove();
                reindexExtraRows();
            });

            const $reviewForm = $('#reviewForm');

            $reviewForm.on('submit', function(e) {
                if (!validateAttendanceForm()) {
                    e.preventDefault();
                    return false;
                }
                $('#extra-row-clone').remove();
            });

            reindexExtraRows();

            const nextIdx = {
                perutusan: $('#tbl-pengerusi tbody tr').not('.clone-row').length,
                discussion: $('#tbl-perbincangan tbody tr').not('.clone-row').length,
                other_matters: $('#tbl-hal tbody tr').not('.clone-row').length,
                meeting_postponement: $('#tbl-penutup tbody tr').not('.clone-row').length,
            };

            function renumberSection($table) {
                const section = $table.data('section');
                const $rows = $table.find('tbody tr').not('.clone-row');
                $rows.each(function(i) {
                    const $row = $(this);
                    $row.find('.row-index').text(i + 1);
                    $row.find(`input[name^="${section}"][name$="[issue]"]`).attr('name', `${section}[${i}][issue]`);
                    $row.find(`input[name^="${section}"][name$="[action]"]`).attr('name', `${section}[${i}][action]`);
                });
                $rows.find('.btn-del').prop('disabled', $rows.length === 1);
                nextIdx[section] = $rows.length;
            }

            $(document).on('click', '.add-row', function() {
                const target = $(this).data('target');
                const clone = $(this).data('clone');
                const $table = $(target);
                const section = $table.data('section');
                const $clone = $(clone).clone(true, true).removeAttr('id').removeClass('d-none clone-row');
                $clone.find(':input').prop('disabled', false).val('');

                const currentIndex = nextIdx[section] || 0;
                $clone.find(`[name="${section}[0][issue]"]`).attr('name', `${section}[${currentIndex}][issue]`);
                $clone.find(`[name="${section}[0][action]"]`).attr('name', `${section}[${currentIndex}][action]`);

                $table.find('tbody').append($clone);
                renumberSection($table);
            });

            $(document).on('click', '.btn-del', function() {
                const $table = $(this).closest('table');
                $(this).closest('tr').remove();
                renumberSection($table);
            });

            $('.section-table').each(function() {
                renumberSection($(this));
            });

            $('#preview_btn').on('click', function(e) {
                e.preventDefault();
                const $form = $('#reviewForm');
                if (!$form.length) {
                    alert('Borang tidak ditemui.');
                    return;
                }

                if (!validateAttendanceForm()) {
                    return;
                }

                const previewForm = $('<form>', {
                    method: 'POST',
                    action: '{{ route('permohonan-vesel.keputusan-minit-mesyuarat.preview.post', $application->id) }}',
                    target: '_blank'
                });

                const tokenInput = $form.find('input[name="_token"]').first();
                if (tokenInput.length) {
                    previewForm.append($('<input>', {
                        type: 'hidden',
                        name: '_token',
                        value: tokenInput.val()
                    }));
                }

                const fields = ['meeting_title', 'meeting_date', 'meeting_time', 'meeting_location', 'chairperson_name', 'secretary_name', 'reference_number'];
                fields.forEach(function(name) {
                    const $input = $form.find(`[name="${name}"]`).first();
                    if ($input.length) {
                        previewForm.append($('<input>', { type: 'hidden', name, value: $input.val() }));
                    }
                });

                $form.find('input[name^="attendees"], input[name^="new_attendees"], input[name^="perutusan"], input[name^="discussion"], input[name^="other_matters"], input[name^="meeting_postponement"]').each(function() {
                    const $input = $(this);
                    if ($input.is(':disabled')) {
                        return;
                    }
                    if ($input.is(':radio') && !$input.is(':checked')) {
                        return;
                    }
                    previewForm.append($('<input>', {
                        type: 'hidden',
                        name: $input.attr('name'),
                        value: $input.val()
                    }));
                });

                $('body').append(previewForm);
                previewForm.trigger('submit');
                previewForm.remove();
            });

            const successMessage = @json(session('success'));
            if (successMessage) {
                alert(successMessage);
            }

            const errorMessage = @json(session('error'));
            if (errorMessage) {
                alert(errorMessage);
            }
        });
    </script>
@endpush
