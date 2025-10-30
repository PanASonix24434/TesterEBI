@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Standardized tabs styling (align with other PP_PPV_04_A pages) */
        .nav-tabs .nav-link:not(.active) { color: white !important; pointer-events: none; }
        .nav-link { border-bottom: none !important; }
        .nav.nav-tabs { border-bottom: none !important; }
        .nav-tabs-2 .nav-link.active { background-color: #f0f0f0 !important; color: #333 !important; }

        .form-control { border-radius: 5px; }
        .form-row { display: flex; justify-content: space-between; gap: 20px; }
        .form-group { flex: 1; }
        .form-label { font-weight: bold; }
        .download-link { color: #007bff; text-decoration: none; }
        .download-link:hover { text-decoration: underline; }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">Maklumat Tarikh Mesyuarat <em>Kick-off</em> Projek</h3>
                            <small>Tarikh Mesyuarat - Pemohon</small>
                        </div>
                    </div>


 <div class="col-md-6">
                    </div>
                </div>

                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary">
                                <h5 class="mb-0" style="color:white;">Cadangan</h5>
                            </div>
                            <div class="card-body">

                                {{-- //---------------------------------------------------------------------------// --}}

                                <div class="form-container">
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        {{ $errors->first() }}
                                    </div>
                                @endif
                                {{-- <form action="{{ route('permohonan-vesel.tarikh-kickoff-entry.submit') }}" method="POST" enctype="multipart/form-data"> --}}
                                <form action="{{ route('permohonan-vesel.permohonan.date_kickoff.submit') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="uuid" value="{{ $application->id ?? '' }}">

                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Cadang Tarikh Pemeriksaan<span class="text-danger">*</span></label><br>
                                                <small class="text-muted">Pilih tarikh &amp; masa baharu untuk pemeriksaan. Tarikh lampau tidak
                                                    dibenarkan.</small>
                                            </div>

                                            <div class="row mb-3">
                                                <!-- Tarikh -->
                                                <div class="col-md-6">
                                                    <input type="date" class="form-control" id="inspection_date_new" name="inspection_date_new"
                                                        min="{{ $today }}" value="{{ old('inspection_date_new') }}" required>
                                                </div>
                                                <!-- Masa -->
                                                <div class="col-md-6">
                                                    <input type="time" class="form-control" id="inspection_time_new" name="inspection_time_new" value="{{ old('inspection_time_new') }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lokasi / Tempat Pemeriksaan -->
                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Lokasi / Tempat Pemeriksaan <span class="text-danger">*</span></label> <br>
                                                <small class="text-muted">Nyatakan lokasi/tempat untuk dilakukan pemeriksaan.</small>
                                            </div>
                                            <input type="text" class="form-control" name="inspection_location" placeholder="Masukkan lokasi pemeriksaan"
                                                value="{{ old('inspection_location') }}" required>
                                        </div>

                                        <hr>

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration" value="1" {{ old('declaration') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-success px-4" disabled><i class="fa fa-paper-plane"></i>
                                                Hantar</button>
                                        </div>
                                    <script>
                                        const checkbox = document.getElementById('declarationCheckbox');
                                        const submitBtn = document.getElementById('submitBtn');

                                        checkbox.addEventListener('change', function() {
                                            submitBtn.disabled = !this.checked;
                                        });

                                        if (checkbox.checked) {
                                            submitBtn.disabled = false;
                                        }
                                    </script>
                                </form>
                                </div>

                            {{-- //---------------------------------------------------------------------------// --}}

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection


