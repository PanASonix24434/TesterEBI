@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* You can add custom styles here if needed */
        /* Example: .some-custom-class { color: red; } */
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
                            <h3 class="mb-0">PENGESAHAN TARIKH PENDAFTARAN VESEL MPPI</h3>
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
                        <form action="{{ route('mppi-vessel-application-veselzonab-tt.inspection-meeting-decision.submit', $id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Tarikh Mesyuarat (readonly) -->
                            <div class="form-group mb-3"> {{-- Added mb-3 for spacing --}}
                                <label for="current_meeting_date">Cadangan Tarikh</label>
                                <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date"
                                    value="{{ \Carbon\Carbon::parse($kickoff->meeting_date)->format('d/m/Y') ?? '-' }}"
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
                            </div>

                            <!-- 3b. New Details (only enabled if Tidak is chosen) -->
                            <div class="form-group mb-3" id="new_details_group" style="display: none;">
                                <label for="new_time">Sila Masukkan Masa Baru</label>
                                <input type="time" class="form-control" id="new_time" name="new_time">

                                <label for="new_place" class="mt-2">Sila Masukkan Tempat Baru</label>
                                <input type="text" class="form-control" id="new_place" name="new_place" placeholder="Contoh: Limbungan XYZ">
                            </div>

                            <div class="mb-4">
                                <h4>Jemputan</h4>
                                <div class="form-group">
                                    <label for="pengerusi_id" class="font-weight-bold">Pilih Pengerusi (PK(KEJ))</label>
                                    <select name="pengerusi_id" id="pengerusi_select" class="form-control user-select-dropdown" required>
                                        <option value="">-- Pilihan Nama --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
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
        let tarikhBaruGroup = document.getElementById('tarikh_baru_group');
        let newDetailsGroup = document.getElementById('new_details_group');
        let newTimeInput = document.getElementById('new_time');
        let newPlaceInput = document.getElementById('new_place');

        function toggleTarikh() {
            if (tidak.checked) {
                tarikhBaruGroup.style.display = 'block';
                tarikhBaruInput.removeAttribute('disabled');
                tarikhBaruInput.setAttribute('required', 'required');

                // Show new details
                newDetailsGroup.style.display = 'block';
                newTimeInput.removeAttribute('disabled');
                newTimeInput.setAttribute('required', 'required');
                newPlaceInput.removeAttribute('disabled');
                newPlaceInput.setAttribute('required', 'required');
            } else {
                tarikhBaruGroup.style.display = 'none';
                tarikhBaruInput.setAttribute('disabled', 'disabled');
                tarikhBaruInput.removeAttribute('required');
                tarikhBaruInput.value = '';

                // Hide new details
                newDetailsGroup.style.display = 'none';
                newTimeInput.setAttribute('disabled', 'disabled');
                newTimeInput.removeAttribute('required');
                newTimeInput.value = '';
                newPlaceInput.setAttribute('disabled', 'disabled');
                newPlaceInput.removeAttribute('required');
                newPlaceInput.value = '';
            }
        }

        ya.addEventListener('change', toggleTarikh);
        tidak.addEventListener('change', toggleTarikh);

        toggleTarikh();
    });
</script>
@endpush
