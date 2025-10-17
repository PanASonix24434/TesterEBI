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
                            <h3 class="mb-0">Pengesahan Tarikh Mesyuarat Kick-off Pembinaan Vesel MPPI</h3>
                            <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - PPL/PPLD</small>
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
                            <p class="info-label">Vesel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>


                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                    </div>
                    <div class="card-body" style="margin-left:10px; margin-right:10px;">
                        <form id="meetingForm" method="POST">
                            @csrf
                            <!-- Meeting Details Section -->
                            <div class="mb-3">
                                <label for="current_meeting_date" class="form-label fw-bold">Cadangan Tarikh</label>
                                <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date"
                                       value="{{ isset($kickoff->suggested_date) ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('d/m/Y') : '-' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="meeting_time" class="form-label fw-bold">Cadangan Masa</label>
                                <input type="text" class="form-control" id="meeting_time" name="meeting_time"
                                       value="{{ isset($kickoff->meeting_time) ? \Carbon\Carbon::parse($kickoff->meeting_time)->format('h:i A') : '-' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="meeting_place" class="form-label fw-bold">Tempat Mesyuarat</label>
                                <input type="text" class="form-control" id="meeting_place" name="meeting_place"
                                       value="{{ old('meeting_place', $kickoff->meeting_place ?? '') }}" placeholder="Masukkan tempat mesyuarat">
                            </div>
                            <!-- Persetujuan Section -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">Persetujuan</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="persetujuan" id="ya" value="ya" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'ya' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="ya">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="persetujuan" id="tidak" value="tidak" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'tidak' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tidak">Tidak</label>
                                </div>
                            </div>
                            <!-- New Date/Time Fields (hidden by default, shown if 'tidak' is selected) -->
                            <div id="newDateFields" style="display: none;">
                                <div class="mb-3">
                                    <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                    <input type="date" class="form-control" id="newdate" name="newdate" value="{{ old('newdate', $kickoff->new_date ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                    <input type="time" class="form-control" id="new_meeting_time" name="new_meeting_time" value="{{ old('new_meeting_time', $kickoff->new_meeting_time ?? '') }}">
                                </div>
                            </div>
                            <!-- End Meeting Details Section -->
                            <table class="table" style="table-layout: fixed; width: 100%;">
                            <label for="shipyard" class="form-label fw-bold">Senarai Jemputan</label>
                                <tr>
                                    <th colspan="2" class="table-primary">Pengerusi:</th>
                                </tr>
                                <tr>
                                    <td style="width: 30%;"><label for="pk_spt_id">PK(SPT)</label></td>
                                    <td style="width: 70%;">
                                        <select name="pk_spt_id" id="pk_spt_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
                                </tr>
                                <tr>
                                    <td><label for="pkej_id">PK(KEJ)</label></td>
                                    <td>
                                        <select name="pkej_id" id="pkej_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="kcld_kcl_id">KCL/KCLD</label></td>
                                    <td>
                                        <select name="kcld_kcl_id" id="kcld_kcl_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ppn_id">KC(KEJ)/P(KEJ)</label></td>
                                    <td>
                                        <select name="ppn_id" id="ppn_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="kdp_fa_daerah_id">PPN (Pangkalan)</label></td>
                                    <td>
                                        <select name="kdp_fa_daerah_id" id="kdp_fa_daerah_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="kdp_fa_limbungan_id">PPN (Limbungan)</label></td>
                                    <td>
                                        <select name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="kc_kej_daerah_id">KDP/ FA (Pangkalan)</label></td>
                                    <td>
                                        <select name="kc_kej_daerah_id" id="kc_kej_daerah_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="kc_kej_limbungan_id">KDP/ FA (Limbungan)</label></td>
                                    <td>
                                        <select name="kc_kej_limbungan_id" id="kc_kej_limbungan_select" class="form-control">
                                            <option value="">Pilihan Nama</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="submitSave()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" onclick="submitHantar()">
                                    Hantar
                                </button>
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
    const ya = document.getElementById('ya');
    const tidak = document.getElementById('tidak');
    const newDateFields = document.getElementById('newDateFields');
    const newdate = document.getElementById('newdate');
    const new_meeting_time = document.getElementById('new_meeting_time');

    function toggleNewFields() {
        if (tidak.checked) {
            newDateFields.style.display = 'block';
            newdate.required = true;
            new_meeting_time.required = true;
        } else {
            newDateFields.style.display = 'none';
            newdate.required = false;
            new_meeting_time.required = false;
        }
    }

    ya.addEventListener('change', toggleNewFields);
    tidak.addEventListener('change', toggleNewFields);
    // Initialize on page load
    toggleNewFields();
});

function submitSave() {
    var form = document.getElementById('meetingForm');
    form.action = "{{ route('mppi-vessel-application-bdn.confirm-meeting.save', $application->id) }}";
    form.submit();
}
function submitHantar() {
    var form = document.getElementById('meetingForm');
    form.action = "{{ route('mppi-vessel-application-bdn.confirm-meeting.submit', $application->id) }}";
    form.submit();
}
</script>
@endpush