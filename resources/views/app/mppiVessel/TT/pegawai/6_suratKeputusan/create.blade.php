@extends('layouts.app')

@push('styles')
<style>
    /* Custom primary color based on the provided image */
    .card-header.bg-primary, .bg-primary {
        background: #4F3B84 !important; /* Deep purple from the image */
    }
    .text-white {
        color: #fff !important;
    }

    /* Apply the new primary color to Bootstrap's default btn-primary */
    .btn-primary {
        background-color: #4F3B84; /* Deep purple */
        border-color: #4F3B84;
        color: white;
    }
    .btn-primary:hover {
        background-color: #402D6E; /* Slightly darker hover state */
        border-color: #402D6E;
    }
    /* Note: The final "Hantar" button uses btn-success. Keeping its default green
             unless explicitly told to change it to purple like the list page's action button. */


    /* Sticky header for pemohon details */
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 99;
        background-color: #fff; /* Ensure background to cover content when sticky */
        border-bottom: 1px solid #dee2e6; /* Optional: a subtle border */
    }
    /* Padding adjustments for sticky header card body */
    .sticky-header .card-body {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .sticky-header .form-control {
        background-color: #e9ecef; /* Light grey background for disabled inputs */
        cursor: default; /* Not clickable */
        border: 1px solid #ced4da; /* Ensure default border */
    }
    .sticky-header b {
        color: #495057; /* Darker grey for labels */
    }

    /* General card and section header styles for consistency */
    .card .card-header {
        padding: 1rem 1.25rem; /* Standard Bootstrap card header padding */
    }
    .card .card-body {
        padding: 1.25rem; /* Standard Bootstrap card body padding */
    }
    h4.section-title {
        background-color: #f8f9fa; /* Light background for section titles */
        padding: 1rem; /* Padding around the text */
        margin-top: 1.5rem; /* Space above */
        margin-bottom: 1.5rem; /* Space below */
        border-bottom: 1px solid #e9ecef; /* Subtle line below */
        text-align: center; /* Center the text */
        font-weight: 500; /* Medium font weight */
    }

    /* Custom button for document links (Keeping this blue, as it's not a primary action button) */
    .btn-document {
        background-color: #17a2b8; /* Info blue */
        color: white;
        border-color: #17a2b8;
        padding: 0.25rem 0.75rem; /* Smaller padding */
        font-size: 0.875rem; /* Smaller font */
        display: inline-flex; /* Align text vertically */
        align-items: center;
        justify-content: center;
    }
    .btn-document:hover {
        background-color: #138496;
        border-color: #138496;
    }

    /* Style for the "Tiada file dimuatnaik" placeholder */
    .empty-file-placeholder {
        background-color: #f8f9fa; /* Light grey background */
        border: 1px solid #c9b1f2; /* Light purple border from image */
        border-radius: 0.25rem; /* Standard Bootstrap border-radius */
        padding: 0.375rem 0.75rem; /* Standard Bootstrap form-control padding */
        color: #6c757d; /* Muted text color */
        cursor: default; /* Indicate it's not editable */
        resize: none; /* Prevent manual resizing */
        min-height: calc(1.5em + 0.75rem + 2px); /* Match default form-control height */
        line-height: 1.5; /* Match default form-control line-height */
        display: flex; /* For vertical alignment */
        align-items: center; /* For vertical alignment */
        width: 100%; /* Take full width */
    }

    /* Small text for explanations */
    small {
        color: #6c757d;
    }

    /* Adjust nav-tabs for better appearance */
    .nav-tabs .nav-item .nav-link {
        color: #495057; /* Default tab text color */
    }
    .nav-tabs .nav-item .nav-link.active {
        color: #4F3B84; /* Active tab text color to match primary */
        border-color: #dee2e6 #dee2e6 #fff; /* Bootstrap default border for active tab */
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="container-fluid py-4">
        <div class="app-content-area">
            <div class="mb-5">
                <h3 class="mb-0">Penjanaan Surat Keputusan </h3>
                <small>Permohonan Vesel MPPI (Terpakai Tempatan) - PK(SPT)</small>
            </div>

        {{-- Pemohon General Details --}}
        <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $applications->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $applications->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $applications->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $applications->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $applications->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="tab1-link" data-bs-toggle="tab" data-bs-target="#content-tab1" type="button" role="tab">Dokumen Pemohon</button></li>
            <li class="nav-item"><button class="nav-link" id="tab2-link" data-bs-toggle="tab" data-bs-target="#content-tab2" type="button" role="tab">Status</button></li>
            <li class="nav-item"><button class="nav-link" id="tab3-link" data-bs-toggle="tab" data-bs-target="#content-tab3" type="button" role="tab">Tindakan</button></li>
        </ul>

        <div class="tab-content" id="myTabContent">

            {{-- Dokumen Pemohon Tab --}}
            <div class="tab-pane fade show active" id="content-tab1" role="tabpanel" aria-labelledby="tab1-link">
                <div class="card card-body shadow-sm">
                    <h6 class="fw-bold mb-4 text-primary">Dokumen Pemohon</h6>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Geran Vesel (Vesel Terpakai Pelesenan)</label>
                            <div>
                                @if(isset($applications->general_arrangement_path) && $applications->general_arrangement_path)
                                    <a href="{{ Storage::url($applications->general_arrangement_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surat jual beli vessel terpakai dan enjin/ akuan sumpah</label>
                            <div>
                                @if(isset($applications->ship_surveyor_path) && $applications->ship_surveyor_path)
                                    <a href="{{ Storage::url($applications->ship_surveyor_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surat Tempahan shipyard</label>
                            <div>
                                @if(isset($applications->appointment_shipyard_letter_path) && $applications->appointment_shipyard_letter_path)
                                    <a href="{{ Storage::url($applications->appointment_shipyard_letter_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div> 
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Limbungan</label>
                            <div>
                                <input class="form-control" id="shipyard" type="text" value="{{ $applications->shipyard ?? 'Autofilled' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Tab --}}
            <div class="tab-pane fade" id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">
                <div class="card card-body shadow-sm bg-light">
                    <h6 class="fw-bold mb-1 text-primary">Status Permohonan</h6>
                    <small class="text-muted">
                        Status semasa permohonan, termasuk tarikh penghantaran, semakan, dan kelulusan.
                    </small>
                    <hr>
                    <div class="timeline">
                        @if ($applicationLogs->isEmpty())
                            <div class="text-muted text-center">
                                <i class="bi bi-exclamation-circle"></i>
                                <p>Tiada Rekod</p>
                            </div>
                        @else
                            @php $prevDate = null; $count = 0; @endphp
                            @foreach ($applicationLogs as $log)
                                @php $count++; @endphp
                                @if ($log->created_at->format('d/m/Y') !== $prevDate)
                                    @php $prevDate = $log->created_at->format('d/m/Y'); @endphp
                                    <div class="time-label my-2">
                                        <span class="badge rounded-pill bg-secondary">{{ $prevDate }}</span>
                                    </div>
                                @endif

                                <div>
                                    <div class="card mb-2 border-0 shadow-xs">
                                        <div class="card-body py-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="text-muted me-3">
                                                    <i class="fas fa-clock"></i> {{ $log->created_at->format('h:i:s A') }}
                                                </span>
                                                <span class="fw-bold" style="color:#1f2d3d">
                                                    Status: 
                                                    <span class="ms-1">{{ $log->application->name_ms ?? 'Tidak Diketahui' }}</span>
                                                </span>
                                            </div>
                                            {{-- Flags --}}
                                            @php $flagBadges = []; @endphp
                                            @if (!is_null($log->review_flag))
                                                @php $flagBadges[] =
                                                '<span class="badge '.($log->review_flag ? 'bg-success' : 'bg-danger').'">'.($log->review_flag? 'LENGKAP':'TIDAK LENGKAP').'</span>'; @endphp
                                            @endif
                                            @if (!is_null($log->support_flag))
                                                @php $flagBadges[] =
                                                '<span class="badge '.($log->support_flag ? 'bg-success' : 'bg-danger').'">'.($log->support_flag? 'DISOKONG':'TIDAK DISOKONG').'</span>'; @endphp
                                            @endif
                                            @if (!is_null($log->decision_flag))
                                                @php $flagBadges[] =
                                                '<span class="badge '.($log->decision_flag ? 'bg-success' : 'bg-danger').'">'.($log->decision_flag? 'LULUS':'TIDAK LULUS').'</span>'; @endphp
                                            @endif
                                            @if (!is_null($log->confirmation_flag))
                                                @php $flagBadges[] =
                                                '<span class="badge '.($log->confirmation_flag ? 'bg-success' : 'bg-danger').'">'.($log->confirmation_flag? 'DISAHKAN':'TIDAK DISAHKAN').'</span>'; @endphp
                                            @endif

                                            @if(count($flagBadges))
                                            <div class="mb-2">{!! implode(' <span>/</span> ', $flagBadges) !!}</div>
                                            @endif

                                            {{-- Ulasan --}}
                                            @if (!empty($log->remarks))
                                            <div class="mb-2">
                                                <span class="fw-bold me-1">Ulasan:</span>
                                                <span class="text-dark">{!! nl2br(e($log->remarks)) !!}</span>
                                            </div>
                                            @endif

                                            {{-- Details toggle --}}
                                            <div>
                                                <a href="javascript:void(0)" onclick="toggleDetails('details{{ $count }}', this)" class="btn btn-sm btn-outline-primary">
                                                    Detail <i class="fas fa-angle-down"></i>
                                                </a>
                                            </div>
                                            <div id="details{{ $count }}" class="mt-2" style="display: none;">
                                                <div class="card card-body bg-secondary bg-opacity-10 border-0">
                                                    <div><strong>Pelaku:</strong> {{ strtoupper($log->creator->name ?? 'Tidak Diketahui') }}</div>
                                                    <div><strong>Jawatan:</strong>
                                                        @if($log->creator && optional($log->creator->userRoles)->isNotEmpty())
                                                            {{ $log->creator->userRoles->pluck('name')->join(', ') }}
                                                        @else
                                                            Tidak Diketahui
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        <div class="text-center my-3">
                            <i class="fas fa-clock text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tindakan Tab --}}
            <div class="tab-pane fade" id="content-tab3" role="tabpanel" aria-labelledby="tab3-link">
                <div class="card card-body shadow-sm">
                    <h6 class="fw-bold mb-4 text-primary"></h6>
                    <form action="{{ route('mppi-vessel-application-tt.result-letter-generation.submit', $applications->id) }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="mb-3">
    <label class="form-label">Keputusan</label>
    <div>
        {{-- This div is empty, can be removed or left as is --}}
    </div>
    <div>
        {{-- Removed 'form-check-inline' from all three divs --}}
        {{-- Fixed unique IDs for each radio input --}}
        
        <div class="form-check"> {{-- No 'form-check-inline' here --}}
            <input class="form-check-input" type="radio" name="review_status" id="statusDiluluskan" value="1" {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }} required>
            <label class="form-check-label" for="statusDiluluskan">Diluluskan</label>
        </div>
        <div class="form-check"> {{-- No 'form-check-inline' here --}}
            <input class="form-check-input" type="radio" name="review_status" id="statusTidakDiluluskan" value="0" {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }} required>
            <label class="form-check-label" for="statusTidakDiluluskan">Tidak Diluluskan</label>
        </div>
        <div class="form-check"> {{-- No 'form-check-inline' here --}}
            {{-- IMPORTANT: Value for "Tidak Lengkap" was '-1' but checked against '2'. Changed value to '2' to match the condition, assuming '2' is the correct stored value for 'Tidak Lengkap'. If '-1' is the correct value, change the condition instead. --}}
            <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkapOption" value="2" {{ old('review_status', $log->review_flag ?? '') == '2' ? 'checked' : '' }} required>
            <label class="form-check-label" for="statusTidakLengkapOption">Tidak Lengkap</label>
        </div>
    </div>
</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                            <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Ulasan ...">{{ old('ulasan', $logs->ulasan ?? '') }}</textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Hantar</button>
                        </div>                       
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
function toggleDetails(detailsId, button) {
    const details = document.getElementById(detailsId);
    if (details.style.display === "none") {
        details.style.display = "block";
        button.innerHTML = 'Detail <i class="fas fa-angle-up"></i>';
    } else {
        details.style.display = "none";
        button.innerHTML = 'Detail <i class="fas fa-angle-down"></i>';
    }
}
</script>
@endsection