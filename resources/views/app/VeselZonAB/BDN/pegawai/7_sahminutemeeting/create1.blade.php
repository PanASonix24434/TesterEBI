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

        /* Read-only form styling */
        .form-control[readonly] {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #495057;
        }

        .readonly-field {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            color: #495057;
            min-height: 38px;
            display: flex;
            align-items: center;
        }

        .attendance-table {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .attendance-table thead th {
            background-color: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 16px 12px;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .attendance-table tbody tr {
            border: none;
            transition: all 0.2s ease;
        }

        .attendance-table tbody tr:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .attendance-table tbody td {
            border: none;
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }

        .attendance-table tbody tr:last-child td {
            border-bottom: none;
        }

        .attendance-row td:first-child {
            background-color: #f8f9fa;
            font-size: 16px;
        }

        .attendance-row td:nth-child(2) {
            font-size: 15px;
            color: #212529;
        }

        .attendance-row td:nth-child(3) {
            font-size: 14px;
            color: #6c757d;
        }

        .badge-pill {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        /* Tab flow control styles */
        .nav-link.disabled {
            opacity: 0.5;
            pointer-events: none;
            cursor: not-allowed;
        }

        .nav-link.disabled:hover {
            background-color: transparent !important;
            border-color: transparent !important;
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
                            <h3 class="mb-0">Pengesahan Minit Mesyuarat Kick-off Pembinaan Vesel</h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru Dalam Negara) - PPN</small>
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
                            Semakan Pegawai
                        </div>

                        <div class="card-body">

                            @include('app.VeselZonAB.BDN.pegawai.basicInfo', [])

                        </div>
                                <div class="card-header bg-primary">
                                    Minit Mesyuarat - Pengesahan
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
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">
                                                Tindakan
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="meetingTabsContent">
                                        <!-- Tab 1: Maklumat Pendahuluan -->
                                        <div class="tab-pane fade show active" id="pendahuluan" role="tabpanel" aria-labelledby="pendahuluan-tab">
                                            <br>
                                            <!-- Nombor Rujukan (read-only) -->
                                            <div class="mb-3">
                                                <label for="reference_no" class="form-label">Nombor Rujukan Mesyuarat</label>
                                                <div class="readonly-field">
                                                    {{ $meeting->reference_no ?? '-' }}
                                                </div>
                                            </div>

                                            <!-- Tajuk Mesyuarat -->
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Tajuk Mesyuarat</label>
                                                <div class="readonly-field">
                                                    {{ $meeting->title ?? '-' }}
                                                </div>
                                            </div>

                                            <!-- Tarikh & Masa -->
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="date" class="form-label">Tarikh</label>
                                                    <div class="readonly-field">
                                                        {{ $meeting->date ? \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') : '-' }}
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="time" class="form-label">Masa</label>
                                                    <div class="readonly-field">
                                                        @if($meeting->time)
                                                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $meeting->time)->format('g:i A') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pengerusi -->
                                            <div class="mb-3">
                                                <label for="mc" class="form-label">Pengerusi</label>
                                                <div class="readonly-field">
                                                    {{ $meeting->mc ?? '-' }}
                                                </div>
                                            </div>

                                            <!-- Tempat / Lokasi -->
                                            <div class="mb-3">
                                                <label for="location" class="form-label">Tempat / Lokasi</label>
                                                <div class="readonly-field">
                                                    {{ $meeting->location ?? '-' }}
                                                </div>
                                            </div>

                                            <!-- Pencatat -->
                                            <div class="mb-3">
                                                <label for="note_taker" class="form-label">Pencatat</label>
                                                <div class="readonly-field">
                                                    {{ $meeting->note_taker ?? '-' }}
                                                </div>
                                            </div>

                                            <hr>

                                            <!-- ========== JADUAL 1: PESERTA TETAP ========== -->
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
                                                        @forelse($invitations as $index => $invitation)
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>
                                                                    <span class="fw-medium">{{ $invitation->name }}</span>
                                                                </td>
                                                                <td>{{ $invitation->position }}</td>
                                                                <td>
                                                                    <div class="d-flex gap-3">
                                                                        @if($invitation->status === 'hadir')
                                                                            <span class="badge badge-success badge-pill px-3 py-2">
                                                                                <i class="fas fa-check-circle mr-1"></i>Hadir
                                                                            </span>
                                                                        @else
                                                                            <span class="badge badge-danger badge-pill px-3 py-2">
                                                                                <i class="fas fa-times-circle mr-1"></i>Tidak Hadir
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
                                                                <td>{{ $attendee->name ?? '-' }}</td>
                                                                <td>{{ $attendee->position ?? '-' }}</td>
                                                                <td>
                                                                    @if($attendee->status === 'hadir')
                                                                        <span class="badge badge-success badge-pill px-3 py-2">
                                                                            <i class="fas fa-check-circle mr-1"></i>Hadir
                                                                        </span>
                                                                    @else
                                                                        <span class="badge badge-danger badge-pill px-3 py-2">
                                                                            <i class="fas fa-times-circle mr-1"></i>Tidak Hadir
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
                                            <br>
                                            <hr>

                                            <!-- Navigation Buttons -->
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" onclick="goToNextTab()">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tab 2: Maklumat Lain-lain -->
                                        <div class="tab-pane fade" id="lainlain" role="tabpanel" aria-labelledby="lainlain-tab">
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
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($contents->where('section', 'pengerusi') as $index => $content)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->perkara ?? '-' }}
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->tindakan ?? '-' }}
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
                                                        @forelse($contents->where('section', 'perbincangan') as $index => $content)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->perkara ?? '-' }}
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->tindakan ?? '-' }}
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
                                                        @forelse($contents->where('section', 'hal') as $index => $content)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->perkara ?? '-' }}
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->tindakan ?? '-' }}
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
                                                        @forelse($contents->where('section', 'penutup') as $index => $content)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>
                                                                <div class="readonly-field">
                                                                    {{ $content->perkara ?? '-' }}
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

                                            <br>
                                            <hr>

                                            <!-- Navigation Buttons -->
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" onclick="goToPreviousTab()">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-dark" onclick="goToNextTab()">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tab 3: Tindakan -->
                                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                            <br>
                                            <h5 class="mb-3">Status Pengesahan <span class="text-danger">*</span></h5>
                                            
                                            <form action="{{ route('mppi-vessel-application-veselzonab.kickoff-minute-decision.submit', $application->id) }}" method="POST" id="semakan_form">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $application->id }}">
                                                <input type="hidden" name="action_type" id="action_type" value="">
                                                
                                                <div class="form-group">
                                                    <div class="mt-2">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="review_status" id="status_sah" value="1" {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '1' ? 'checked' : '' }} required>
                                                            <label class="form-check-label" for="status_sah">
                                                                Sah
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="review_status" id="status_tidak_sah" value="2" {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '2' ? 'checked' : '' }} required>
                                                            <label class="form-check-label" for="status_tidak_sah">
                                                                Tidak Sah
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="review_status" id="status_tidak_lengkap" value="0" {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '0' ? 'checked' : '' }} required>
                                                            <label class="form-check-label" for="status_tidak_lengkap">
                                                                Tidak Lengkap
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="semakan_remarks">Ulasan <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="semakan_remarks" name="ulasan" rows="4" placeholder="Masukkan ulasan pengesahan..." required>{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                                </div>
                                                <br>
                                                <hr>

                                                <div class="d-flex justify-content-between gap-2 mt-4">
                                                    <button type="button" class="btn btn-dark" onclick="goToPreviousTab()">
                                                        <i class="fa fa-arrow-left"></i> Kembali
                                                    </button>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-primary" onclick="saveAsDraft()">
                                                            <i class="fa fa-save"></i> Simpan
                                                        </button>
                                                        <button type="button" class="btn btn-info" onclick="previewSemakan()">
                                                            <i class="fa fa-eye"></i> Previu
                                                        </button>
                                                        <button type="button" class="btn btn-success" onclick="submitSemakan()">
                                                            <i class="fa fa-paper-plane"></i> Hantar
                                                        </button>
                                                    </div>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab flow control
    let currentTabIndex = 0;
    let tabsUnlocked = false;
    const tabButtons = document.querySelectorAll('#meetingTabs button[data-bs-toggle="tab"]');
    const totalTabs = tabButtons.length;

    // Initialize tab states
    function initializeTabs() {
        tabButtons.forEach((tab, index) => {
            if (index === 0) {
                // First tab is enabled initially
                tab.classList.remove('disabled');
                tab.style.pointerEvents = 'auto';
                tab.style.opacity = '1';
            } else {
                // All other tabs are disabled initially
                tab.classList.add('disabled');
                tab.style.pointerEvents = 'none';
                tab.style.opacity = '0.5';
            }
        });
    }

    // Enable next tab
    function enableNextTab() {
        if (currentTabIndex < totalTabs - 1) {
            currentTabIndex++;
            const nextTab = tabButtons[currentTabIndex];
            nextTab.classList.remove('disabled');
            nextTab.style.pointerEvents = 'auto';
            nextTab.style.opacity = '1';
            
            // Lock all previous tabs when moving to next tab
            for (let i = 0; i < currentTabIndex; i++) {
                const prevTab = tabButtons[i];
                prevTab.classList.add('disabled');
                prevTab.style.pointerEvents = 'none';
                prevTab.style.opacity = '0.5';
            }
        }
    }

    // Unlock all tabs
    function unlockAllTabs() {
        tabsUnlocked = true;
        tabButtons.forEach(tab => {
            tab.classList.remove('disabled');
            tab.style.pointerEvents = 'auto';
            tab.style.opacity = '1';
        });
    }

    // Tab click handler
    function handleTabClick(event) {
        const clickedTab = event.target.closest('button[data-bs-toggle="tab"]');
        const tabIndex = Array.from(tabButtons).indexOf(clickedTab);
        
        // If tabs are not unlocked, block ALL navigation except the current tab
        if (!tabsUnlocked) {
            if (tabIndex !== currentTabIndex) {
                event.preventDefault();
                event.stopPropagation();
                alert('Sila lengkapkan tab semasa terlebih dahulu sebelum beralih ke tab seterusnya.');
                return false;
            }
        }
        
        // Always block disabled tabs
        if (clickedTab.classList.contains('disabled')) {
            event.preventDefault();
            event.stopPropagation();
            alert('Sila lengkapkan tab semasa terlebih dahulu sebelum beralih ke tab seterusnya.');
            return false;
        }
    }

    // Add click listeners to all tab buttons
    tabButtons.forEach(tab => {
        tab.addEventListener('click', handleTabClick);
    });

    // Listen for tab show events to detect when user reaches the last tab
    document.addEventListener('shown.bs.tab', function(event) {
        const activeTab = event.target;
        const tabIndex = Array.from(tabButtons).indexOf(activeTab);
        
        if (tabIndex !== -1) {
            currentTabIndex = tabIndex;
            
            // If user reaches the last tab (Tindakan), unlock all tabs
            if (tabIndex === totalTabs - 1) {
                unlockAllTabs();
            }
        }
    });

    // Initialize tabs
    initializeTabs();

    // Function to unlock all tabs when user reaches the last tab
    window.unlockAllTabs = function() {
        unlockAllTabs();
    };

    // Function to enable next tab (call this when user completes current tab)
    window.enableNextTab = function() {
        enableNextTab();
    };

    // Function to go to next tab (for Seterusnya button)
    window.goToNextTab = function() {
        if (currentTabIndex < totalTabs - 1) {
            // Enable next tab first
            enableNextTab();
            // Navigate to next tab
            const nextTab = tabButtons[currentTabIndex];
            if (nextTab) {
                const tab = new bootstrap.Tab(nextTab);
                tab.show();
                // Check if we've reached the last tab and unlock all tabs
                if (currentTabIndex === totalTabs - 1) {
                    unlockAllTabs();
                }
            }
        }
    };

    // Function to go to previous tab (for Kembali button)
    window.goToPreviousTab = function() {
        // Only allow navigation if tabs are unlocked
        if (tabsUnlocked && currentTabIndex > 0) {
            // Navigate to previous tab
            const prevTab = tabButtons[currentTabIndex - 1];
            if (prevTab) {
                const tab = new bootstrap.Tab(prevTab);
                tab.show();
                currentTabIndex = currentTabIndex - 1;
            }
        } else if (!tabsUnlocked) {
            alert('Sila lengkapkan tab semasa terlebih dahulu sebelum beralih ke tab seterusnya.');
        }
    };
});

function saveAsDraft() {
    document.getElementById('action_type').value = 'draft';
    document.getElementById('semakan_form').action = "{{ route('mppi-vessel-application-veselzonab.kickoff-minute-decision.save', $application->id) }}";
    document.getElementById('semakan_form').submit();
}

function previewSemakan() {
    // Open the minute meeting template using the meetingController preview method
    console.log('Opening preview for application ID:', '{{ $application->id }}');
    const previewUrl = '{{ route("test.test1.preview", $meeting->id ?? "0") }}?t=' + Date.now();
    console.log('Preview URL:', previewUrl);
    window.open(previewUrl, '_blank');
}

function submitSemakan() {
    const statusSah = document.getElementById('status_sah');
    const statusTidakSah = document.getElementById('status_tidak_sah');
    const statusTidakLengkap = document.getElementById('status_tidak_lengkap');

    if (!statusSah.checked && !statusTidakSah.checked && !statusTidakLengkap.checked) {
        alert('Sila pilih status pengesahan');
        return;
    }

    document.getElementById('action_type').value = 'submit';
    document.getElementById('semakan_form').action = "{{ route('mppi-vessel-application-veselzonab.kickoff-minute-decision.submit', $application->id) }}";
    document.getElementById('semakan_form').submit();
}
</script>

<!-- Approval Document Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
    <div class="modal-content" style="border: none; box-shadow: none;">
      <div class="modal-header" style="border: none; background: #f8f9fa;">
        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 ms-2">Memuatkan dokumen...</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Approval Modal functionality
const approvalModal = document.getElementById('approvalModal');
const approvalModalBody = document.getElementById('approvalModalBody');
const approvalNoLinks = document.querySelectorAll('.approval-no-link');

approvalNoLinks.forEach(link => {
    link.addEventListener('click', function() {
        const documentUrl = this.getAttribute('data-document-url');
        
        if (documentUrl && documentUrl !== '') {
            // Show loading spinner
            approvalModalBody.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
                </div>
            `;
            
            // Load PDF document
            setTimeout(() => {
                approvalModalBody.innerHTML = `
                    <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                `;
            }, 500);
        } else {
            // Show no document message
            approvalModalBody.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                </div>
            `;
        }
    });
});

// Reset modal content when closed
approvalModal.addEventListener('hidden.bs.modal', function () {
    approvalModalBody.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuatkan dokumen...</p>
        </div>
    `;
});
</script>
@endpush
