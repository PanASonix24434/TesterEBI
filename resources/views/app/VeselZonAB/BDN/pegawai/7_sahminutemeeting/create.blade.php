@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header" style="background:#0984f4;">
                    <h3 class="mb-0 text-center" style="color:white;font-size:2rem;">
                        Semakan Maklumat Minit Mesyuarat <span style="font-style:italic;">Kick-off</span> Projek
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Papar Dokumen -->
                    <div class="mb-2">
                            <a href="" class="text-primary" style="font-size:1rem;" target="_blank">
                                <i class="fas fa-file-alt"></i>
                                Papar Dokumen Minit Mesyuarat <span style="font-style:italic;">Kick-off</span> Projek
                            </a>
                    </div>
                    <!-- SEMAKAN FORM (read only) -->
                    <form method="POST" action="{{ route('vessel-application-veselzonab-bic.kickoff-minute-decision.submit', $applications->application_id) }}">
                        @csrf
                        <div class="card mb-3">
                            <div class="card-header" style="background:#0984f4">
                                <span class="text-white" style="font-size:1.5rem;">Maklumat Minit Mesyuarat</span>
                            </div>
                            <div class="card-body" style="background:#f9f9f9;">
                                <div class="form-group">
                                    <label><b>Nombor Rujukan Minit Mesyuarat</b></label>
                                    <input type="text" class="form-control" value="{{ $applications->reference_no }}" readonly />
                                </div>
                                <div class="form-group">
                                    <label><b>Tarikh Minit</b></label>
                                    <div class="input-group">
                                        <input type="date" class="form-control" value="{{ $applications->mesyuarat_date }}" readonly />
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-3">
                            <div class="card-header" style="background:#0984f4">
                                <span class="text-white" style="font-size:1.5rem;">Maklumat Projek</span>
                            </div>
                            <div class="card-body" style="background:#f9f9f9;">
                                <div class="form-group">
                                    <label><b>Nama limbungan</b></label>
                                    <input type="text" class="form-control" value="{{ $applications->limbungan_name }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label><b>Lokasi limbungan</b></label>
                                    <input type="text" class="form-control" value="{{ $applications->limbungan_location }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label><b>Daerah limbungan</b></label>
                                    <input type="text" class="form-control" value="{{ $applications->limbungan_district }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label><b>Negeri limbungan</b></label>
                                    <input type="text" class="form-control" value="{{ $applications->limbungan_state }}" readonly>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label><b>Tarikh Mula Projek</b></label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" value="{{ $applications->start_project }}" readonly>
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label><b>Tarikh Jangka Siap Projek</b></label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" value="{{ $applications->end_project }}" readonly>
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label><b>Tempoh Masa Projek</b></label>
                                        <input type="text" class="form-control" value="{{ $applications->duration ? $applications->duration  : '' }}" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox -->
                        <div class="card mb-3">
                            <div class="card-header" style="background:#0984f4">
                                <span class="text-white" style="font-size:1.5rem;">Perakuan</span>
                            </div>
                            <div class="card-body" style="background:#f9f9f9;">
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confirmation_status" id="statusLengkap" value="1" {{ old('confirmation_status', $application->decision_flag ?? '') == '1' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusLengkap">Sah</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confirmation_status" id="statusTidakLengkap" value="0" {{ old('confirmation_status', $application->decision_flag ?? '') == '0' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakLengkap">Tidak Sah</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confirmation_status" id="statusTidakLengkap" value="0" {{ old('confirmation_status', $application->decision_flag ?? '') == '0' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                                    <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Ulasan ...">{{ old('ulasan', $application->ulasan ?? '') }}</textarea>
                                </div>
                            </div>    
                            <div class="text-center" style="margin: 25px 0 20px 0;">
                            <button type="submit" class="btn btn-primary px-4">Hantar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
