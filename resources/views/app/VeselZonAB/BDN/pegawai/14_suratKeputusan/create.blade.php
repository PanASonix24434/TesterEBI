@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="container-fluid py-4">
        <div class="app-content-area">
            <div class="mb-5">
                <h3 class="mb-0">Menjana Surat Keputusan</h3>
            </div>

        {{-- Pemohon General Details --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Maklumat Pemohon</h5>
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width: 18%;">Nama:</th>
                        <td>{{ $applications->user->name ?? '-' }}</td>
                        <th style="width: 18%;">Kad Pengenalan:</th>
                        <td>{{ $applications->user->username ?? '-' }}</td>
                        <th style="width: 18%;">Vessel:</th>
                        <td>{{ $applications->vessel->no_pendaftaran ?? '-' }}</td>
                    </tr>
                </table>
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
                            <label class="form-label fw-bold">Nombor Fail General Arrangement (GA):</label>
                            <div>
                                @if(isset($applications->general_arrangement_path) && $applications->general_arrangement_path)
                                    <a href="{{ Storage::url($applications->general_arrangement_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Fail GA
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ship Surveyor yang dilantik:</label>
                            <div>
                                @if(isset($applications->ship_surveyor_path) && $applications->ship_surveyor_path)
                                    <a href="{{ Storage::url($applications->ship_surveyor_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Ship Surveyor
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surat Tempahan shipyard:</label>
                            <div>
                                @if(isset($applications->appointment_shipyard_letter_path) && $applications->appointment_shipyard_letter_path)
                                    <a href="{{ Storage::url($applications->appointment_shipyard_letter_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Surat Tempahan
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Cadangan shipyard / Ship Builder:</label>
                            <div>
                                @if(isset($applications->ship_builder_path) && $applications->ship_builder_path)
                                    <a href="{{ Storage::url($applications->ship_builder_path) }}" class="btn btn-outline-success btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Cadangan Shipyard
                                    </a>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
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
                    <form action="{{ route('vessel-application-veselzonab-bic.result-letter-generation.submit', $applications->id) }}" method="POST" autocomplete="off">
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
