@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Standardized tabs styling (align with other PP_PPV_04_A pages) */
    .nav-tabs .nav-link:not(.active) { color: white !important; pointer-events: none; }
    .nav-link { border-bottom: none !important; }
    .nav.nav-tabs { border-bottom: none !important; }
    .nav-tabs-2 .nav-link.active { background-color: #f0f0f0 !important; color: #333 !important; }
    /* Consistent form spacing */
    .form-label { font-weight: bold; }
    /* Input group (Bootstrap 5 style) */
    .input-group > .input-group-text { border-top-left-radius: 0; border-bottom-left-radius: 0; }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Menjana Surat Jemputan Mesyuarat <em>Kick-off</em> Projek</h3>
                        <small>Jana Surat Jemputan Mesyuarat - KC(N)</small>
                    </div>
                </div>


<div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp

            @include('app.application.PP_PPV_04_A.partials.basicInfo', [])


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
    form.action = "{{ route('tarikh-kickoff.jemputan.submit') }}";
    form.submit();
}
function submitHantar() {
    var form = document.getElementById('meetingForm');
    form.action = "{{ route('tarikh-kickoff.jemputan.submit') }}";
    form.submit();
}
</script>
@endpush


            {{-- </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Surat Jemputan Mesyuarat <em>Kick-off</em> Projek</h5>
                </div>

                @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

 <form action="{{ route('tarikh-kickoff.jemputan.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="uuid" value="{{ $kickoff->uuid }}">
                <div class="card-body">


                    <!-- GA Document Link -->
                    <div class="mb-3">
                        @if (!empty($application->general_arrangement_path))
                            <a href="{{ Storage::url($application->general_arrangement_path) }}" target="_blank" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-alt"></i> Lihat Dokumen Pelan Lakaran (GA)
                            </a>
                        @else
                            <span class="text-muted">Tiada dokumen GA dimuat naik</span>
                        @endif
                    </div>
                    
                    <!-- Kick-off meeting date (readonly) -->
                    <div class="mb-3">
                        <label for="meeting_date" class="form-label fw-bold">Tarikh Mesyuarat <span class="text-italic">Kick-off</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="meeting_date" name="meeting_date" value="{{ $meeting_date ?? '-' }}" readonly>
                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h5 class="mb-3">Pemilihan Jemputan</h5>

                        <div class="mb-3">
                            <label for="pengerusi_select" class="form-label fw-bold">PK(SPT) (Pengerusi)</label>
                            <select name="pengerusi_id" id="pengerusi_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user) {{-- Changed $nama to $user for clarity -}}
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="pk_kej_select" class="form-label fw-bold">PK(KEJ)</label>
                            <select name="pk_kej_id" id="pk_kej_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                 <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kc_kej_p_kej_select" class="form-label fw-bold">KC(KEJ)/ P(KEJ)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kcld_kcl_select" class="form-label fw-bold">KCLD/KCL</label>
                            <select name="kcld_kcl_id" id="kcld_kcl_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kc_kej_p_kej_select" class="form-label fw-bold">PPLD/PPL (Urusetia)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="ppn_select" class="form-label fw-bold">PPN (Pangkalan)</label>
                            <select name="ppn_id" id="ppn_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kc_kej_p_kej_select" class="form-label fw-bold">PPN (Limbungan)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kdp_fa_select" class="form-label fw-bold">KDP/ FA (Daerah) (Pangkalan)</label>
                            <select name="kdp_fa_id" id="kdp_fa_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>                       
                        </div>

                        <div class="mb-3">
                            <label for="kdp_fa_select" class="form-label fw-bold">KDP/ FA (Daerah) (Limbungan)</label>
                            <select name="kdp_fa_id" id="kdp_fa_select" class="form-select">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>                       
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-secondary">Previu</button>
                        <button type="submit" class="btn btn-primary">Hantar</button>
                    </div>

                    {{-- <!-- Papar Dokumen General Arrangment (GA) pemohon -->
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="dokumen_ga" class="form-label"> Link Paparan Dokumen General Arrangment (GA)
                                Pemohon</label>
                        </div>
                    </div>

                    <!-- Tarikh Mesyuarat Kick-off Projek -->
                    <div class="mb-3 mt-4">
                        <label for="tarikh_mesyuaratkickoff" class="form-label fw-bold">Tarikh Mesyuarat
                            <em>Kick-off</em> Projek pemohon</label>
                        <input type="date" class="form-control" id="tarikh_mesyuaratkickoff"
                            name="tarikh_mesyuaratkickoff" value="{{ $kickoff->cadangan_tarikh_mesyuarat_baru }}" readonly>
                    </div>

                    <div class="mt-8">
                        <h5>Senarai Jemputan Mesyuarat:</h5>
                    </div>

                    <!-- PPN Pangkalan -->
                    <div class="form-group mt-2">
                        <label for="ppn_pangkalan" class="form-label fw-bold">1. PPN Pangkalan (Pengerusi)</label>
                        <select class="form-select" id="ppn_pangkalan" name="ppn_pangkalan" required>
                            <option value="">Pilih PPN Pangkalan</option>
                            <option value="Pangkalan_1">Pangkalan 1</option>
                            <option value="Pangkalan_2">Pangkalan 2</option>
                        </select>
                    </div>

                    <!-- PPN (Limbungan) -->
                    <div class="form-group mt-4">
                        <label for="ppn_limbungan" class="form-label fw-bold">2. PPN (Limbungan)</label>
                        <select class="form-select" id="ppn_limbungan" name="ppn_limbungan" required>
                            <option value="">Pilih PPN</option>
                            <option value="PPN_1">PPN 1</option>
                            <option value="PPN_2">PPN 2</option>
                        </select>
                    </div>

                    <!-- KCSPT(N) -->
                    <div class="form-group mt-4">
                        <label for="kcsptN" class="form-label fw-bold">3. KCSPT(N)</label>
                        <select class="form-select" id="kcsptN" name="kcspt_n" required>
                            <option value="">Pilih KCSPT(N)</option>
                            <option value="KCSPT_1">KCSPT 1</option>
                            <option value="KCSPT_2">KCSPT 2</option>
                        </select>
                    </div>

                    <!-- KCBIO(N) -->
                    <div class="form-group mt-4">
                        <label for="kcbioN" class="form-label fw-bold">4. KCBIO(N)</label>
                        <select class="form-select" id="kcbioN" name="kcbio_n" required>
                            <option value="">Pilih KCBIOT(N)</option>
                            <option value="KCBIOT_1">KCBIOT 1</option>
                            <option value="KCBIOT_2">KCBIOT 2</option>
                        </select>
                    </div>

                    <!-- KDP (Limbungan) -->
                    <div class="form-group mt-4">
                        <label for="kdp_limbungan" class="form-label fw-bold">5. KDP (Limbungan)</label>
                        <select class="form-select" id="kdp_limbungan" name="kdp_limbungan" required>
                            <option value="">Pilih KDP</option>
                            <option value="KDP_1">KDP 1</option>
                            <option value="KDP_2">KDP 2</option>
                        </select>
                    </div>

                    <!-- KDP/FA (Pangkalan) -->
                    <div class="form-group mt-4">
                        <label for="kdp_fa_pangkalan" class="form-label fw-bold">6. KDP/FA (Pangkalan)</label>
                        <select class="form-select" id="kdp_fa_pangkalan" name="kdp_fa_pangkalan" required>
                            <option value="">Pilih KDP/FA</option>
                            <option value="KDP/FA_1">KDP/FA 1</option>
                            <option value="KDP/FA_2">KDP/FA 2</option>
                        </select>
                    </div>

                    <!-- PK(KEJ) -->
                    <div class="form-group mt-4">
                        <label for="pkKEJ" class="form-label fw-bold">7. PK(KEJ)</label>
                        <select class="form-select" id="pkKEJ" name="pk_kej" required>
                            <option value="">Pilih PK(KEJ)</option>
                            <option value="PK(KEJ)_1">PK(KEJ) 1</option>
                            <option value="PK(KEJ)_2">PK(KEJ) 2</option>
                        </select>
                    </div>

                    <!-- KC(KEJ)/P(KEJ) -->
                    <div class="form-group mt-4">
                        <label for="kcKEJ_pKEJ" class="form-label fw-bold">8. KC(KEJ)/P(KEJ)</label>
                        <select class="form-select" id="pkKEJ" name="kc_kej_p_kej" required>
                            <option value="">Pilih KC(KEJ)/P(KEJ)</option>
                            <option value="KC(KEJ)/P(KEJ)_1">KC(KEJ)/P(KEJ) 1</option>
                            <option value="KC(KEJ)/P(KEJ)_2">KC(KEJ)/P(KEJ) 2</option>
                        </select>
                    </div>

                    <!-- Pemohon -->
                    <div class="form-group mt-4">
                        <label for="pemohon" class="form-label fw-bold">9. Pemohon</label>
                        <input type="text" class="form-control" id="pemohon" name="pemohon" value="{{ $application->	nama_pemilik_vesel }}" readonly>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-center gap-2 mt-8">
                        <button type="submit" class="btn btn-success"> <i class="fa fa-paper-plane"></i>
                            Hantar</button>
                    </div>
                    </form> -}}


                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // You can add any additional JavaScript code for functionality if needed
</script>
@endpush --}}
