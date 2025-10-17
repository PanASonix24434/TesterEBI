@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Uniform dropdown width */
        .user-select-dropdown {
            width: 100% !important;
            min-width: 250px;
        }
        
        /* Ensure table cells have consistent width */
        .table td {
            vertical-align: middle;
        }
        
        /* Make the second column (dropdown column) consistent width */
        .table td:last-child {
            width: 60%;
        }
        
        /* Make the first column (label column) consistent width */
        .table td:first-child {
            width: 40%;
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
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">PENGESAHAN TARIKH PEMERIKSAAN VESEL MPPI</h3>
                            <small>Permohonan Vesel MPPI (Terpakai Tempatan) - PPL/PPLD</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>


                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                    </div>
                    <div class="card-body" style="margin-left:10px; margin-right:10px;">
                        <form action="{{ route('mppi-vessel-application-veselzonab-tt.vessel-inspection-meeting-decision.submit', $id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Tarikh Mesyuarat (readonly) -->
                            <div class="form-group mb-3"> {{-- Added mb-3 for spacing --}}
                                <label for="current_meeting_date">Cadangan Tarikh</label>
                                <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date"
                                    value="{{ \Carbon\Carbon::parse($meeting_date)->format('d/m/Y') ?? '-' }}"
                                    readonly>
                            </div>

                            <!-- New: Cadangan Masa -->
                            <div class="form-group mb-3"> {{-- Added mb-3 for spacing --}}
                                <label for="meeting_time">Cadangan Masa</label>
                                <input type="text" class="form-control" id="meeting_time" name="meeting_time"
                                    value="{{ optional($kickoff->meeting_time)->format('h:i A') ?? '-' }}"
                                    readonly>
                            </div>

                            <!-- New: Cadangan Limbungan -->
                            <div class="form-group mb-3"> {{-- Added mb-3 for spacing --}}
                                <label for="shipyard">Cadangan Limbungan</label>
                                <input type="text" class="form-control" id="shipyard" name="shipyard"
                                    value="{{ $kickoff->shipyard_suggestion ?? '-' }}"
                                    readonly>
                            </div>

                            <!-- 2. Persetujuan: Ya / Tidak (radio) -->
                            <div class="form-group mb-3"> {{-- Added mb-3 for spacing --}}
                                <label for="persetujuan">Persetujuan</label><br>
                                <div class="form-check form-check-inline">
                                    <input type="radio" id="persetujuan_ya" name="persetujuan" value="ya" class="form-check-input" checked>
                                    <label class="form-check-label" for="persetujuan_ya">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" id="persetujuan_tidak" name="persetujuan" value="tidak" class="form-check-input">
                                    <label class="form-check-label" for="persetujuan_tidak">Tidak</label>
                                </div>
                            </div>

                            <!-- 3. Tarikh Baru (only enabled if Tidak is chosen) -->
                            <div class="form-group mb-3" id="tarikh_baru_group" style="display: none;"> {{-- Hidden by default --}}
                                <label for="tarikh_baru">Sila Masukkan Tarikh Baru</label>
                                <input type="date" class="form-control" id="tarikh_baru" name="tarikh_baru"
                                    min="{{ $today }}"> {{-- Removed disabled, JS will handle --}}
                                    @error('tarikh_baru')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                
                                <label for="masa_baru" class="mt-3">Sila Masukkan Masa Baru</label>
                                <input type="time" class="form-control" id="masa_baru" name="masa_baru">
                                    @error('masa_baru')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                            </div>

                            <div class="mb-4">
                                <div>
                                    <h4>Jemputan</h4>
                                </div>

                                <table class="table table-bordered mt-3"> {{-- Added table-bordered and mt-3 for basic styling --}}
                                    <tbody>
                                    

                                        {{-- Ahli Mesyuarat Section --}}
                                        <tr>
                                            <th colspan="2" class="table-primary">Pegawai Pemeriksa:</th>
                                        </tr>
                                        <tr>
                                            <td><label for="kc_pk_kej_id">KC(KEJ)/ P(KEJ)</label></td>
                                            <td>
                                                <select name="kc_pk_kej_id" id="kc_pk_kej_select" class="form-control user-select-dropdown">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="kcld_kcl_id">KCL/KCLD/PPL/PPLD</label></td>
                                            <td>
                                                <select name="kcld_kcl_id" id="kcld_kcl_select" class="form-control user-select-dropdown">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="ppn_daerah_id">PPN</label></td>
                                            <td>
                                                <select name="ppn_daerah_id" id="ppn_daerah_select" class="form-control user-select-dropdown">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="kdp_fa_limbungan_id">KDP/ FA</label></td>
                                            <td>
                                                <select name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_select" class="form-control user-select-dropdown">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- 5. Submit button -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Hantar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let ya = document.getElementById('persetujuan_ya');
        let tidak = document.getElementById('persetujuan_tidak');
        let tarikhBaruInput = document.getElementById('tarikh_baru');
        let masaBaruInput = document.getElementById('masa_baru');
        let tarikhBaruGroup = document.getElementById('tarikh_baru_group'); // Get the parent div

        function toggleTarikh() {
            if (tidak.checked) {
                tarikhBaruGroup.style.display = 'block'; // Show the group
                tarikhBaruInput.removeAttribute('disabled'); // Enable the input
                tarikhBaruInput.setAttribute('required', 'required'); // Make it required
                masaBaruInput.removeAttribute('disabled'); // Enable the time input
                masaBaruInput.setAttribute('required', 'required'); // Make it required
            } else {
                tarikhBaruGroup.style.display = 'none'; // Hide the group
                tarikhBaruInput.setAttribute('disabled', 'disabled'); // Disable the input
                tarikhBaruInput.removeAttribute('required'); // Remove required
                tarikhBaruInput.value = ''; // Clear the value
                masaBaruInput.setAttribute('disabled', 'disabled'); // Disable the time input
                masaBaruInput.removeAttribute('required'); // Remove required
                masaBaruInput.value = ''; // Clear the time value
            }
        }

        // Add event listeners to both radio buttons
        ya.addEventListener('change', toggleTarikh);
        tidak.addEventListener('change', toggleTarikh);

        // Call on page load to set initial state based on default 'Ya' selection
        toggleTarikh();

        // Optional: If you use jQuery for other parts and want to ensure it's loaded
        // if (typeof jQuery != 'undefined') {
        //     // Your jQuery-dependent scripts here if any
        // }
    });
</script>
@endpush
