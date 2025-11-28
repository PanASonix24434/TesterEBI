@php
    $meeting = $minuteMeeting ?? null;
@endphp

@if (!$meeting)
    <div class="alert alert-warning" role="alert">
        Tiada rekod minit mesyuarat ditemui untuk permohonan ini.
    </div>
@else
    @php
        $fixedAttendees = collect($meeting->fixedAttendees ?? []);
        $extraAttendees = collect($meeting->extraAttendees ?? []);
        $pengerusiItems = collect($meeting->messages ?? []);
        $perbincanganItems = collect($meeting->discussions ?? []);
        $halItems = collect($meeting->otherMatters ?? []);
        $penutupItems = collect($meeting->postponements ?? []);

        $resolveAttendancePresence = function ($record) {
            if (is_null($record)) {
                return false;
            }

            $presentValue = data_get($record, 'is_present');
            if (!is_null($presentValue)) {
                return (bool) $presentValue;
            }

            $statusValue = data_get($record, 'status');
            if (!is_null($statusValue)) {
                return strtolower((string) $statusValue) === 'hadir';
            }

            return false;
        };
    @endphp

    @push('styles')
        <style>
            .readonly-field {
                padding: 0.5rem 0.75rem;
                background-color: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 0.5rem;
                min-height: 38px;
                display: flex;
                align-items: center;
                color: #212529;
                font-size: 0.95rem;
            }
            .badge.badge-pill {
                border-radius: 50rem;
            }
            .minute-meeting-card .table > :not(caption) > * > * {
                vertical-align: middle;
            }
        </style>
    @endpush

    <div class="card minute-meeting-card">
        <div class="card-body">
            <div class="mt-3">
                <h4 class="mb-3">Maklumat Pendahuluan</h4>

                        {{-- Nombor Rujukan (read-only) --}}
                        <div class="mb-3">
                            <label for="reference_no" class="form-label">Nombor Rujukan Mesyuarat</label>
                            <div class="readonly-field">
                                {{ $meeting->reference_number ?? '-' }}
                            </div>
                        </div>

                        {{-- Tajuk Mesyuarat --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Tajuk Mesyuarat</label>
                            <div class="readonly-field">
                                {{ $meeting->meeting_title ?? '-' }}
                            </div>
                        </div>

                        {{-- Tarikh & Masa --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Tarikh</label>
                                <div class="readonly-field">
                                    {{ $meeting->meeting_date ? \Carbon\Carbon::parse($meeting->meeting_date)->format('d/m/Y') : '-' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time" class="form-label">Masa</label>
                                <div class="readonly-field">
                                    {{ $meeting->meeting_time ? \Carbon\Carbon::parse($meeting->meeting_time)->format('g:i A') : '-' }}
                                </div>
                            </div>
                        </div>

                        {{-- Pencatat --}}
                        <div class="mb-3">
                            <label for="note_taker" class="form-label">Pencatat</label>
                            <div class="readonly-field">
                                {{ $meeting->secretary_name ?? '-' }}
                            </div>
                        </div>

                        {{-- Tempat / Lokasi --}}
                        <div class="mb-3">
                            <label for="location" class="form-label">Tempat / Lokasi</label>
                            <div class="readonly-field">
                                {{ $meeting->meeting_location ?? '-' }}
                            </div>
                        </div>

                        {{-- Pengerusi --}}
                        <div class="mb-3">
                            <label for="mc" class="form-label">Pengerusi</label>
                            <div class="readonly-field">
                                {{ $meeting->chairperson_name ?? '-' }}
                            </div>
                        </div>

                        <hr>

                        {{-- ========== JADUAL 1: PESERTA TETAP ========== --}}
                        <h5 class="mb-2">Senarai Kehadiran (Peserta Tetap)</h5>
                        <p class="text-muted small mb-2">Ditetapkan daripada jemputan rasmi</p>

                        <div class="table-responsive rounded-3 mb-3 border">
                            <table class="mb-3 table align-middle" id="attendance-fixed-table">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:60px;">Bil.</th>
                                        <th>Nama</th>
                                        <th>Jawatan</th>
                                        <th style="min-width:260px;">Status Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($fixedAttendees as $index => $invitation)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="fw-medium">{{ $invitation->name ?? ($invitation->user->name ?? '-') }}</span>
                                            </td>
                                            <td>{{ $invitation->position ?? '-' }}</td>
                                            <td>
                                                <div class="d-flex gap-3">
                                                    @php $isPresent = $resolveAttendancePresence($invitation); @endphp
                                                    @if($isPresent)
                                                        <span class="badge bg-success text-uppercase badge-pill px-3 py-2">
                                                            <i class="fas fa-check-circle me-1"></i>Hadir
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger text-uppercase badge-pill px-3 py-2">
                                                            <i class="fas fa-times-circle me-1"></i>Tidak Hadir
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                       </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">Tiada peserta tetap ditemui.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <h5 class="mb-2">Senarai Kehadiran (Peserta Tambahan)</h5>
                        <p class="text-muted small mb-2">Tetamu luar jemputan</p>

                        <div class="table-responsive rounded-3 border">
                            <table class="mb-3 table align-middle" id="attendance-extra-table">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:60px;">Bil.</th>
                                        <th>Nama</th>
                                        <th>Jawatan</th>
                                        <th style="width:70px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($extraAttendees as $index => $attendee)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $attendee['name'] ?? $attendee->name ?? '-' }}</td>
                                            <td>{{ $attendee['position'] ?? $attendee->position ?? '-' }}</td>
                                            <td>
                                                @php $isPresent = $resolveAttendancePresence($attendee); @endphp
                                                @if($isPresent)
                                                    <span class="badge bg-success text-uppercase badge-pill px-3 py-2">
                                                        <i class="fas fa-check-circle me-1"></i>Hadir
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger text-uppercase badge-pill px-3 py-2">
                                                        <i class="fas fa-times-circle me-1"></i>Tidak Hadir
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">Tiada peserta tambahan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- ======================= KANDUNGAN MINIT MESYUARAT ======================= --}}

                        <div class="mt-5">
                            <h4 class="mb-3">Maklumat Lain-lain</h4>

                            {{-- ========== UCAPAN PENGERUSI (Perkara + Tindakan) ========== --}}
                            <h5 class="mb-2">Ucapan Pengerusi</h5>
                            <div class="table-responsive rounded-3 mb-3 border">
                                <table class="section-table mb-3 table align-middle" id="tbl-pengerusi" data-section="pengerusi">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">Bil.</th>
                                            <th>Perkara</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pengerusiItems as $index => $content)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->issue ?? $content->perkara ?? '-' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->action ?? $content->tindakan ?? '-' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-muted text-center">Tiada data ucapan pengerusi.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- ========== PERBINCANGAN (Perkara + Tindakan) ========== --}}
                            <h5 class="mb-2">Perbincangan</h5>
                            <div class="table-responsive rounded-3 mb-3 border">
                                <table class="section-table mb-3 table align-middle" id="tbl-perbincangan" data-section="perbincangan">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">Bil.</th>
                                            <th>Perkara</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($perbincanganItems as $index => $content)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->issue ?? $content->perkara ?? '-' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->action ?? $content->tindakan ?? '-' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-muted text-center">Tiada data perbincangan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- ========== HAL-HAL LAIN (Perkara + Tindakan) ========== --}}
                            <h5 class="mb-2">Hal-hal Lain</h5>
                            <div class="table-responsive rounded-3 mb-3 border">
                                <table class="section-table mb-3 table align-middle" id="tbl-hal" data-section="hal">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">Bil.</th>
                                            <th>Perkara</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($halItems as $index => $content)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->issue ?? $content->perkara ?? '-' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->action ?? $content->tindakan ?? '-' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-muted text-center">Tiada data hal-hal lain.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- ========== PENUTUP (Perkara sahaja) ========== --}}
                            <h5 class="mb-2">Penutup</h5>
                            <div class="table-responsive rounded-3 mb-3 border">
                                <table class="section-table mb-3 table align-middle" id="tbl-penutup" data-section="penutup">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">Bil.</th>
                                            <th>Perkara</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($penutupItems as $index => $content)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="readonly-field">
                                                        {{ $content->issue ?? $content->perkara ?? '-' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-muted text-center">Tiada data penutup.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- <div class="mt-5">
                            <h4 class="mb-3">Tindakan</h4>
                            <h5 class="mb-3">Status Semakan</h5>
                            @isset($tindakanContent)
                                {!! $tindakanContent !!}
                            @else
                                <p class="text-muted">Sila rujuk seksyen tindakan yang disediakan di bawah atau pada halaman ini.</p>
                            @endisset
                        </div> --}}
                </div>
            </div>
        </div>
    </div>
@endif




{{-- @if (!isset($minuteMeeting) || !$minuteMeeting)
    <div class="alert alert-warning" role="alert">
        Tiada rekod minit mesyuarat ditemui untuk permohonan ini.
    </div>
@else
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0 text-white">Maklumat Pendahuluan</h4>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tajuk Mesyuarat</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->meeting_title ?? '-' }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tarikh</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->meeting_date ? \Carbon\Carbon::parse($minuteMeeting->meeting_date)->format('d/m/Y') : '-' }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Masa</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->meeting_time ? \Carbon\Carbon::parse($minuteMeeting->meeting_time)->format('H:i') : '-' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tempat / Lokasi</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->meeting_location ?? '-' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. Rujukan Minit</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->reference_number ?? '-' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pengerusi</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->chairperson_name ?? '-' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pencatat</label>
                    <input type="text" class="form-control" value="{{ $minuteMeeting->secretary_name ?? '-' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kehadiran</label>
                    <textarea class="form-control" rows="3" readonly>{{ $minuteMeeting->attendance ?? '-' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tidak Hadir dengan Maaf</label>
                    <textarea class="form-control" rows="3" readonly>{{ $minuteMeeting->absentees ?? '-' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary">
            <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
        </div>
        <div class="card-body">
            @if ($minuteMeeting->messages && $minuteMeeting->messages->count() > 0)
                @foreach ($minuteMeeting->messages as $index => $message)
                    <div class="row align-items-center mb-2">
                        <div class="col-md-1 text-center">
                            <span class="bil-number">1.{{ $index + 1 }}</span>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $message->issue ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $message->action ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                @endforeach
            @else
                <div class="row align-items-center mb-2">
                    <div class="col-md-1 text-center">
                        <span class="bil-number">1.1</span>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0 text-white">2.0 Perbincangan</h4>
        </div>
        <div class="card-body">
            @if ($minuteMeeting->discussions && $minuteMeeting->discussions->count() > 0)
                @foreach ($minuteMeeting->discussions as $index => $discussion)
                    <div class="row align-items-center mb-2">
                        <div class="col-md-1 text-center">
                            <span class="bil-number">2.{{ $index + 1 }}</span>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $discussion->issue ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $discussion->action ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                @endforeach
            @else
                <div class="row align-items-center mb-2">
                    <div class="col-md-1 text-center">
                        <span class="bil-number">2.1</span>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0 text-white">3.0 Hal-Hal Lain</h4>
        </div>
        <div class="card-body">
            @if ($minuteMeeting->otherMatters && $minuteMeeting->otherMatters->count() > 0)
                @foreach ($minuteMeeting->otherMatters as $index => $otherMatter)
                    <div class="row align-items-center mb-2">
                        <div class="col-md-1 text-center">
                            <span class="bil-number">3.{{ $index + 1 }}</span>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $otherMatter->issue ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" value="{{ $otherMatter->action ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                @endforeach
            @else
                <div class="row align-items-center mb-2">
                    <div class="col-md-1 text-center">
                        <span class="bil-number">3.1</span>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0 text-white">4.0 Penutup</h4>
        </div>
        <div class="card-body">
            @if ($minuteMeeting->postponements && $minuteMeeting->postponements->count() > 0)
                @foreach ($minuteMeeting->postponements as $index => $postponement)
                    <div class="row align-items-center mb-2">
                        <div class="col-md-1 text-center">
                            <span class="bil-number">4.{{ $index + 1 }}</span>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" value="{{ $postponement->issue ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                @endforeach
            @else
                <div class="row align-items-center mb-2">
                    <div class="col-md-1 text-center">
                        <span class="bil-number">4.1</span>
                    </div>
                    <div class="col-md-8">
                        <input type="text" class="form-control" value="Tiada data" readonly>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            @endif
        </div>
    </div>
@endif --}}
