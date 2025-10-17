@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Colored age dot beside the Bil number */
        .age-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin-left: .4rem;
            border-radius: 50%;
            vertical-align: middle;
        }

        /* 10+ days */
        /* Optional: tighten the legend spacing */
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: .4rem;
            vertical-align: middle;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">Minit Mesyuarat Kick-off Pembinaan Vesel Zon A/B</h3>
                            <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(N)</small>
                        </div>
                    </div>
                    </div>

                <!-- Include jQuery (must be before our script) -->
                <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Minit Mesyuarat
                                </div>

                                <div class="card-body">
                                    <!-- Tab Navigation -->
                                    <ul class="nav nav-tabs" id="meetingTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pendahuluan-tab" data-bs-toggle="tab" data-bs-target="#pendahuluan" type="button" role="tab" aria-controls="pendahuluan" aria-selected="true">
                                                Maklumat Pendahuluan
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="lainlain-tab" data-bs-toggle="tab" data-bs-target="#lainlain" type="button" role="tab" aria-controls="lainlain" aria-selected="false">
                                                Maklumat Lain-lain
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="meetingTabsContent">
                                        <!-- Tab 1: Maklumat Pendahuluan -->
                                        <div class="tab-pane fade show active" id="pendahuluan" role="tabpanel" aria-labelledby="pendahuluan-tab">
                                            <form action="{{ route('test.test1.meetings.store') }}" method="POST" id="attendance-form">
                                                @csrf
                                                
                                                {{-- Application ID --}}
                                                <input type="hidden" name="application_id" value="{{ $application->id ?? old('application_id') ?? '' }}">

                                                <!-- Nombor Rujukan (auto-generated) -->
                                                <div class="mb-3">
                                                    <label for="reference_no" class="form-label">Nombor Rujukan Mesyuarat <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" id="reference_no" name="reference_no" class="form-control"
                                                            value="{{ $meeting->reference_no ?? $generatedRefNo ?? 'Akan dijana secara automatik' }}" readonly required>
                                                        <span class="input-group-text" id="ref-status">
                                                            @if($meeting->reference_no ?? $generatedRefNo)
                                                                <i class="fa fa-check text-success" title="Reference number generated"></i>
                                                            @else
                                                                <i class="fa fa-clock text-warning" title="Will be generated automatically"></i>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <small class="form-text text-muted">Format: MM1-ddmmyy-xx (xx = urutan harian)</small>
                                                </div>

                                                <!-- Tajuk Mesyuarat -->
                                                <div class="mb-3">
                                                    <label for="title" class="form-label">Tajuk Mesyuarat <span class="text-danger">*</span></label>
                                                    <input type="text" id="title" name="title" class="form-control"
                                                        placeholder="Contoh: Mesyuarat Bulanan Projek A" value="{{ $meeting->title ?? old('title') }}" required>
                                                </div>

                                                <!-- Tarikh & Masa -->
                                                <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="date" class="form-label">Tarikh <span class="text-danger">*</span></label>
                                                        <input type="date" id="date" name="date" class="form-control" placeholder="Contoh: 2025-09-21" value="{{ $meeting->date ?? date('Y-m-d') }}" required>
                                            </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="time" class="form-label">Masa <span class="text-danger">*</span></label>
                                                        <input type="time" id="time" name="time" class="form-control" placeholder="Contoh: 10:00" value="{{ $meeting->time ?? old('time') }}" required>
                                                    </div>
                                                </div>

                                                <!-- Pencatat -->
                                                <div class="mb-3">
                                                    <label for="note_taker" class="form-label">Pencatat <span class="text-danger">*</span></label>
                                                    <input type="text" id="note_taker" name="note_taker" class="form-control"
                                                        placeholder="Contoh: Ahmad bin Ali" value="{{ $meeting->note_taker ?? old('note_taker') }}" required>
                                                </div>

                                                <!-- Tempat / Lokasi -->
                                                <div class="mb-3">
                                                    <label for="location" class="form-label">Tempat / Lokasi <span class="text-danger">*</span></label>
                                                    <input type="text" id="location" name="location" class="form-control"
                                                        placeholder="Contoh: Bilik Mesyuarat Utama, Tingkat 3" value="{{ $meeting->location ?? old('location') }}" required>
                                                </div>

                                                <!-- Pengerusi -->
                                                <div class="mb-3">
                                                    <label for="mc" class="form-label">Pengerusi <span class="text-danger">*</span></label>
                                                    <input type="text" id="mc" name="mc" class="form-control"
                                                        placeholder="Contoh: Puan Noraini bt. Osman" value="{{ $meeting->mc ?? old('mc') }}" required>
                                                </div>

                                                <hr>

                                                <!-- ========== JADUAL 1: PESERTA TETAP ========== -->
                                                <h5 class="mb-2">Senarai Kehadiran (Peserta Tetap)</h5>
                                                <p class="text-muted small mb-2">Ditetapkan daripada jemputan rasmi - <span class="text-danger">*Wajib pilih status kehadiran untuk setiap peserta</span></p>

                                                <div class="table-responsive rounded-3 mb-3 border">
                                                    <table class="mb-3 table align-middle" id="attendance-fixed-table">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width:60px;">Bil.</th>
                                                                <th>Nama</th>
                                                                <th>Jawatan</th>
                                                                <th style="min-width:260px;">Status Kehadiran <span class="text-danger">*</span></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($invitations as $index => $invitation)
                                                                <tr>
                                                                    <td>{{ $index + 1 }}</td>
                                                                    <td>
                                                                        <span class="fw-medium">{{ $invitation->name }}</span>
                                                                        <input type="hidden" name="fixed_attendance[{{ $index }}][attendee_id]"
                                                                            value="{{ $invitation->id }}">
                                                                        <input type="hidden" name="fixed_attendance[{{ $index }}][name]"
                                                                            value="{{ $invitation->name }}">
                                                                        <input type="hidden" name="fixed_attendance[{{ $index }}][position]"
                                                                            value="{{ $invitation->position }}">
                                                                    </td>
                                                                    <td>{{ $invitation->position }}</td>
                                                                    <td>
                                                                        <div class="d-flex gap-3">
                                                                            <label class="form-check me-3">
                                                                                <input class="form-check-input" type="radio"
                                                                                    name="fixed_attendance[{{ $index }}][status]" value="hadir"
                                                                                    {{ $invitation->status === 'hadir' ? 'checked' : '' }} required>
                                                                                Hadir
                                                                            </label>
                                                                            <label class="form-check">
                                                                                <input class="form-check-input" type="radio"
                                                                                    name="fixed_attendance[{{ $index }}][status]" value="tidak_hadir"
                                                                                    {{ $invitation->status === 'tidak_hadir' ? 'checked' : '' }}>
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
                                                    <table class="mb-3 table align-middle" id="attendance-extra-table">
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
                                                                // Prefer old input if validation failed; else use $extraAttendees
                                                                $rows = old('extra_attendance', $extraAttendees ?? []);
                                                            @endphp

                                                            @forelse ($rows as $i => $row)
                                                                <tr>
                                                                    <td class="row-index">{{ $loop->iteration }}</td>
                                                                    <td>
                                                                        @if (isset($row['id']) || (is_object($row) && $row->id))
                                                                            <input type="hidden" name="extra_attendance[{{ $i }}][id]"
                                                                                value="{{ is_array($row) ? $row['id'] : $row->id }}">
                                                                        @endif
                                                                        {{-- Always hadir --}}
                                                                        <input type="hidden" name="extra_attendance[{{ $i }}][status]" value="hadir">
                                                                        <input type="text" class="form-control"
                                                                            name="extra_attendance[{{ $i }}][name]"
                                                                            value="{{ is_array($row) ? $row['name'] ?? '' : $row->name }}"
                                                                            placeholder="Contoh: Nama Penuh">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control"
                                                                            name="extra_attendance[{{ $i }}][position]"
                                                                            value="{{ is_array($row) ? $row['position'] ?? '' : $row->position }}"
                                                                            placeholder="Contoh: Jawatan">
                                                                    </td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-extra-row">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                {{-- No rows → render 1 empty row at index 0 (status auto=hadir) --}}
                                                                <tr>
                                                                    <td class="row-index">1</td>
                                                                    <td>
                                                                        <input type="hidden" name="extra_attendance[0][status]" value="hadir">
                                                                        <input type="text" class="form-control" name="extra_attendance[0][name]"
                                                                            placeholder="Contoh: Nama Penuh">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" name="extra_attendance[0][position]"
                                                                            placeholder="Contoh: Jawatan">
                                                                    </td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-extra-row" disabled>
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            @endforelse

                                                            {{-- Hidden clone row (disabled so it never submits) --}}
                                                            <tr id="extra-row-clone" class="d-none">
                                                                <td class="row-index"></td>
                                                                <td>
                                                                    <input type="hidden" name="extra_attendance[__INDEX__][status]" value="hadir" disabled>
                                                                    <input type="text" class="form-control" name="extra_attendance[__INDEX__][name]"
                                                                        placeholder="Contoh: Nama Penuh" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="extra_attendance[__INDEX__][position]"
                                                                        placeholder="Contoh: Jawatan" disabled>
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

                                                <div class="card-footer d-flex justify-content-end mt-4">
                                                    <!-- Butang Kembali -->
                                                    <a href="{{ url()->previous() }}" class="btn bg-dark">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </a>
                                                    <button type="button" class="btn btn-primary ms-1" id="next-tab-btn">
                                                        Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                        <!-- Tab 2: Maklumat Lain-lain -->
                                        <div class="tab-pane fade" id="lainlain" role="tabpanel" aria-labelledby="lainlain-tab">
                                            <form action="{{ route('test.test1.meetingsContent.store', ['meeting_id' => request('meeting_id')]) }}" method="POST" id="content-form">
                                                @csrf
                                                
                                                {{-- IMPORTANT: include meeting_id --}}
                                                <input type="hidden" name="meeting_id" value="{{ $meeting->id ?? old('meeting_id') }}">

                                                {{-- ======================= KANDUNGAN MINIT MESYUARAT ======================= --}}

                                                <br>

                                                {{-- ========== UCAPAN PENGERUSI (Perkara + Tindakan) ========== --}}
                                                <h5 class="mb-2">Ucapan Pengerusi</h5>
                                                <div class="table-responsive rounded-3 mb-3 border">
                                                    <table class="section-table mb-3 table align-middle" id="tbl-pengerusi" data-section="pengerusi">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width:60px;">Bil.</th>
                                                                <th>Perkara</th>
                                                                <th>Tindakan</th>
                                                                <th style="width:70px;">Padam</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {{-- Dynamic rows based on saved content --}}
                                                            @forelse($contents->where('section', 'pengerusi') as $index => $content)
                                                            <tr>
                                                                <td class="row-index">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][{{ $index }}][perkara]"
                                                                        placeholder="Contoh: Ucapan aluan & objektif mesyuarat" 
                                                                        value="{{ $content->perkara ?? old('sections.pengerusi.' . $index . '.perkara') }}" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][{{ $index }}][tindakan]"
                                                                        placeholder="Contoh: Edar agenda kepada semua"
                                                                        value="{{ $content->tindakan ?? old('sections.pengerusi.' . $index . '.tindakan') }}">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ $contents->where('section', 'pengerusi')->count() <= 1 ? 'disabled' : '' }}>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            {{-- Default empty row if no content --}}
                                                            <tr>
                                                                <td class="row-index">1</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][0][perkara]"
                                                                        placeholder="Contoh: Ucapan aluan & objektif mesyuarat" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][0][tindakan]"
                                                                        placeholder="Contoh: Edar agenda kepada semua">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @endforelse

                                                            {{-- CLONE TEMPLATE (hidden + disabled inputs) --}}
                                                            <tr id="row-clone-pengerusi" class="d-none clone-row">
                                                                <td class="row-index"></td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][0][perkara]"
                                                                        placeholder="Perkara" required disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[pengerusi][0][tindakan]"
                                                                        placeholder="Tindakan" disabled>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex mb-2 gap-2">
                                                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-pengerusi"
                                                        data-clone="#row-clone-pengerusi">
                                                        <i class="fa fa-plus me-1"></i> Tambah Baris
                                                    </button>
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
                                                                <th style="width:70px;">Padam</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {{-- Dynamic rows based on saved content --}}
                                                            @forelse($contents->where('section', 'perbincangan') as $index => $content)
                                                            <tr>
                                                                <td class="row-index">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][{{ $index }}][perkara]"
                                                                        placeholder="Contoh: Status kemajuan modul A" 
                                                                        value="{{ $content->perkara ?? old('sections.perbincangan.' . $index . '.perkara') }}" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][{{ $index }}][tindakan]"
                                                                        placeholder="Contoh: Sedia laporan mingguan"
                                                                        value="{{ $content->tindakan ?? old('sections.perbincangan.' . $index . '.tindakan') }}">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ $contents->where('section', 'perbincangan')->count() <= 1 ? 'disabled' : '' }}>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            {{-- Default empty row if no content --}}
                                                            <tr>
                                                                <td class="row-index">1</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][0][perkara]"
                                                                        placeholder="Contoh: Status kemajuan modul A" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][0][tindakan]"
                                                                        placeholder="Contoh: Sedia laporan mingguan">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @endforelse

                                                            {{-- CLONE TEMPLATE --}}
                                                            <tr id="row-clone-perbincangan" class="d-none clone-row">
                                                                <td class="row-index"></td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][0][perkara]"
                                                                        placeholder="Perkara" required disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[perbincangan][0][tindakan]"
                                                                        placeholder="Tindakan" disabled>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex mb-2 gap-2">
                                                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-perbincangan"
                                                        data-clone="#row-clone-perbincangan">
                                                        <i class="fa fa-plus me-1"></i> Tambah Baris
                                                    </button>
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
                                                                <th style="width:70px;">Padam</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {{-- Dynamic rows based on saved content --}}
                                                            @forelse($contents->where('section', 'hal') as $index => $content)
                                                            <tr>
                                                                <td class="row-index">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][{{ $index }}][perkara]"
                                                                        placeholder="Contoh: Pengumuman cuti syarikat" 
                                                                        value="{{ $content->perkara ?? old('sections.hal.' . $index . '.perkara') }}" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][{{ $index }}][tindakan]"
                                                                        placeholder="Contoh: Edarkan notis rasmi"
                                                                        value="{{ $content->tindakan ?? old('sections.hal.' . $index . '.tindakan') }}">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ $contents->where('section', 'hal')->count() <= 1 ? 'disabled' : '' }}>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            {{-- Default empty row if no content --}}
                                                            <tr>
                                                                <td class="row-index">1</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][0][perkara]"
                                                                        placeholder="Contoh: Pengumuman cuti syarikat" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][0][tindakan]"
                                                                        placeholder="Contoh: Edarkan notis rasmi">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @endforelse

                                                            {{-- CLONE TEMPLATE --}}
                                                            <tr id="row-clone-hal" class="d-none clone-row">
                                                                <td class="row-index"></td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][0][perkara]"
                                                                        placeholder="Perkara" required disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[hal][0][tindakan]"
                                                                        placeholder="Tindakan" disabled>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex mb-2 gap-2">
                                                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-hal"
                                                        data-clone="#row-clone-hal">
                                                        <i class="fa fa-plus me-1"></i> Tambah Baris
                                                    </button>
                                                </div>

                                                {{-- ========== PENUTUP (Perkara sahaja) ========== --}}
                                                <h5 class="mb-2">Penutup</h5>
                                                <div class="table-responsive rounded-3 mb-3 border">
                                                    <table class="section-table mb-3 table align-middle" id="tbl-penutup" data-section="penutup">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width:60px;">Bil.</th>
                                                                <th>Perkara</th>
                                                                <th style="width:70px;">Padam</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {{-- Dynamic rows based on saved content --}}
                                                            @forelse($contents->where('section', 'penutup') as $index => $content)
                                                            <tr>
                                                                <td class="row-index">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[penutup][{{ $index }}][perkara]"
                                                                        placeholder="Contoh: Ucapan terima kasih & masa tamat" 
                                                                        value="{{ $content->perkara ?? old('sections.penutup.' . $index . '.perkara') }}" required>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" {{ $contents->where('section', 'penutup')->count() <= 1 ? 'disabled' : '' }}>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            {{-- Default empty row if no content --}}
                                                            <tr>
                                                                <td class="row-index">1</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[penutup][0][perkara]"
                                                                        placeholder="Contoh: Ucapan terima kasih & masa tamat" required>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del" disabled>
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            @endforelse

                                                            {{-- CLONE TEMPLATE --}}
                                                            <tr id="row-clone-penutup" class="d-none clone-row">
                                                                <td class="row-index"></td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="sections[penutup][0][perkara]"
                                                                        placeholder="Perkara" required disabled>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-del">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex mb-2 gap-2">
                                                    <button type="button" class="btn btn-primary btn-sm add-row" data-target="#tbl-penutup"
                                                        data-clone="#row-clone-penutup">
                                                        <i class="fa fa-plus me-1"></i> Tambah Baris
                                                    </button>
                                                </div>

                                                <div class="card-footer d-flex justify-content-end mt-4">
                                                    <!-- Butang Kembali -->
                                                    <a href="{{ url()->previous() }}" class="btn bg-dark">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </a>
                                                    <!-- Butang Preview -->
                                                    <button type="button" class="btn btn-info ms-1" id="preview-btn">
                                                        <i class="fa fa-eye me-1"></i> Preview
                                                    </button>
                                                    <!-- Butang Hantar -->
                                                    <button type="submit" class="btn btn-success ms-1">
                                                        <i class="fa fa-paper-plane me-1"></i> Hantar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Auto-uppercase text inputs
            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            // Update status icon when reference number changes
            function updateRefStatus() {
                const refNo = $('#reference_no').val();
                if (refNo && !refNo.includes('akan dijana') && !refNo.includes('Akan dijana')) {
                    $('#ref-status').html('<i class="fa fa-check text-success" title="Reference number generated"></i>');
                } else {
                    $('#ref-status').html('<i class="fa fa-clock text-warning" title="Will be generated automatically"></i>');
                }
            }

            // Call on page load
            updateRefStatus();

            // Auto-activate tab if specified in URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            if (activeTab === 'lainlain') {
                $('#lainlain-tab').tab('show');
            }

            // ========== FORM VALIDATION FUNCTIONS ==========
            
            // Validate attendance form
            function validateAttendanceForm() {
                let hasSelection = false;
                let hasUnselected = false;
                let unselectedNames = [];
                
                // Check if there are any fixed attendees
                const fixedRows = $('#attendance-fixed-table tbody tr').not(':has(.text-muted)');
                
                if (fixedRows.length === 0) {
                    alert('Tiada peserta tetap ditemui. Sila pastikan jemputan mesyuarat telah dibuat terlebih dahulu.');
                    return false;
                }
                
                // Check each fixed attendee row
                fixedRows.each(function() {
                    const $row = $(this);
                    const name = $row.find('td:nth-child(2) span').text().trim();
                    const hasChecked = $row.find('input[type="radio"]:checked').length > 0;
                    
                    if (!hasChecked) {
                        hasUnselected = true;
                        unselectedNames.push(name);
                    } else {
                        hasSelection = true;
                    }
                });
                
                if (hasUnselected) {
                    const message = 'Sila pilih status kehadiran untuk peserta berikut:\n\n' + 
                                  unselectedNames.join('\n') + 
                                  '\n\nSemua peserta tetap perlu mempunyai status kehadiran yang dipilih.';
                    alert(message);
                    return false;
                }
                
                return true;
            }
            
            // ========== TAB NAVIGATION SCRIPTS ==========
            
            // Handle "Seterusnya" button click to save first form and switch to next tab
            $('#next-tab-btn').on('click', function(e) {
                e.preventDefault();
                
                // Validate attendance form before submission
                if (!validateAttendanceForm()) {
                    return false;
                }
                
                // Submit the first form (attendance-form) to save meeting data
                $('#attendance-form').submit();
            });

            // Handle "Preview" button click to save data first, then open template in new tab
            $('#preview-btn').on('click', function(e) {
                e.preventDefault(); // Prevent default form submission
                
                // Get the meeting_id from the hidden input or URL parameter
                const meetingId = $('input[name="meeting_id"]').val() || new URLSearchParams(window.location.search).get('meeting_id');
                
                if (!meetingId) {
                    alert('Meeting ID tidak ditemui. Sila pastikan data mesyuarat telah disimpan terlebih dahulu.');
                    return;
                }
                
                // Create a temporary form to save data via AJAX
                const formData = new FormData($('#content-form')[0]);
                
                // Submit form data via AJAX to save first
                $.ajax({
                    url: $('#content-form').attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // After successful save, open preview in new tab
                        const previewUrl = '{{ route("test.test1.preview", ["meeting_id" => ":meeting_id"]) }}'.replace(':meeting_id', meetingId);
                        window.open(previewUrl, '_blank');
                    },
                    error: function(xhr) {
                        alert('Ralat semasa menyimpan data: ' + (xhr.responseText || 'Sila cuba lagi.'));
                    }
                });
            });

            // ========== ATTENDANCE FORM SCRIPTS ==========
            
            // Mark all fixed attendees as present
            $('#mark-fixed-present').on('click', function() {
                $('#attendance-fixed-table input[value="hadir"]').prop('checked', true);
            });

            // Extra attendees management
            const $tbody = $('#attendance-extra-table tbody');

            function reindexExtraRows() {
                const $rows = $tbody.children('tr').not('#extra-row-clone');

                $rows.each(function(i) {
                    $(this).find('.row-index').text(i + 1);

                    // Rename all input names to contiguous indices (handles digits or __INDEX__)
                    $(this).find('[name]').each(function() {
                        const prev = $(this).attr('name');
                        const next = prev.replace(
                            /extra_attendance\[(?:\d+|__INDEX__)]\[(\w+)]/,
                            'extra_attendance[' + i + '][$1]'
                        );
                        if (next !== prev) $(this).attr('name', next);
                    });
                });

                // Disable remove if only one row remains
                $rows.find('.remove-extra-row').prop('disabled', $rows.length === 1);
            }

            $('#add-extra-attendee').on('click', function() {
                const $clone = $('#extra-row-clone').clone().removeAttr('id').removeClass('d-none');

                // Enable inputs (including hidden status)
                $clone.find(':input').prop('disabled', false);

                // Temporary unique index to avoid any name collisions before reindex
                const tempIdx = Date.now();
                $clone.find('[name]').each(function() {
                    $(this).attr('name', $(this).attr('name').replace('__INDEX__', tempIdx));
                });

                $tbody.append($clone);
                reindexExtraRows();
            });

            $tbody.on('click', '.remove-extra-row', function() {
                $(this).closest('tr').remove();
                reindexExtraRows();
            });

            // Safety: ensure the template never submits
            $('form').on('submit', function() {
                $('#extra-row-clone').remove();
            });

            // Initial normalize
            reindexExtraRows();

            // ========== CONTENT FORM SCRIPTS ==========
            
            // Track next index per section; first visible row uses [0]
            let nextIdx = {
                pengerusi: 1,
                perbincangan: 1,
                hal: 1,
                penutup: 1
            };

            // Renumber visible rows AND input names to [0..n-1] for a section
            function renumberSection($table) {
                const section = $table.data('section');
                const $rows = $table.find('tbody tr').not('.clone-row');

                $rows.each(function(i) {
                    const $row = $(this);
                    $row.find('.row-index').text(i + 1);

                    // perkara
                    $row.find(`input[name^="sections[${section}]"][name$="[perkara]"]`)
                        .attr('name', `sections[${section}][${i}][perkara]`);

                    // tindakan (may not exist for penutup)
                    $row.find(`input[name^="sections[${section}]"][name$="[tindakan]"]`)
                        .attr('name', `sections[${section}][${i}][tindakan]`);
                });

                // Disable delete button if only one row left
                $rows.find('.btn-del').prop('disabled', $rows.length === 1);

                // Update nextIdx to append after the last current index
                nextIdx[section] = $rows.length;
            }

            // Add a new row from the section's hidden template
            function addRow($btn) {
                const targetSel = $btn.data('target');
                const cloneSel = $btn.data('clone');

                const $table = $(targetSel);
                const section = $table.data('section');
                const $clone = $(cloneSel);

                const $new = $clone.clone(true, true).removeAttr('id').removeClass('d-none clone-row');

                // enable inputs + clear values
                $new.find(':input').prop('disabled', false).each(function() {
                    if (this.type === 'text') this.value = '';
                });

                // Set names to nextIdx before appending, then renumber all to keep sequence tight
                const i = nextIdx[section];
                $new.find(`[name="sections[${section}][0][perkara]"]`)
                    .attr('name', `sections[${section}][${i}][perkara]`);
                $new.find(`[name="sections[${section}][0][tindakan]"]`)
                    .attr('name', `sections[${section}][${i}][tindakan]`);

                $table.find('tbody').append($new);

                // After any add, renumber to keep [0..n-1]
                renumberSection($table);
            }

            // Wire add buttons (one handler for all)
            $(document).on('click', '.add-row', function() {
                addRow($(this));
            });

            // Delete row
            $(document).on('click', '.btn-del', function() {
                const $table = $(this).closest('table');
                $(this).closest('tr').remove();
                renumberSection($table);
            });

            // Init all sections
            $('.section-table').each(function() {
                renumberSection($(this));
            });

            // ========== ALERT MESSAGES ==========
            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }

            var msgError = @json(Session::get('error'));
            if (msgError) {
                alert(msgError);
            }
        });
    </script>
@endpush
