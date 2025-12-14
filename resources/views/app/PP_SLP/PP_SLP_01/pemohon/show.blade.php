@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-label { font-weight: 600; margin-bottom: 0.5rem; }
        .tab-content { border: 1px solid #dee2e6; border-top: none; padding: 1.5rem; background-color: #fff; }
        .readonly { background-color: #f8f9fa; }
    </style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan</h3>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-10">

                            <!-- Header Summary (top info) -->
                            <div class="p-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Pemohon</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->user->name ?? '-' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">No. Kad Pengenalan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->user->username ?? '-' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Permohonan</label>
                                        <input type="text" class="form-control readonly" value="PERMOHONAN SIJIL LALUAN PELAYARAN (SLP) DOMESTIK" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">No. Rujukan Permohonan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->reference_number ?? '—' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Pejabat Permohonan</label>
                                        <input type="text" class="form-control readonly" value="PEJABAT PERIKANAN DAERAH BATU PAHAT" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->status->name ?? '—' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tarikh Permohonan</label>
                                        <input type="text" class="form-control readonly" value="{{ optional($application->created_at)->format('d-m-Y H:i:s') }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabs (same as create) -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tab-permohonan" role="tab">Maklumat Permohonan</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-pemilik" role="tab">Maklumat Pemilik</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-vesel" role="tab">Maklumat Vesel / Peralatan</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-tekong" role="tab">Maklumat Tekong</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-kru" role="tab">Senarai Kru</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-status" role="tab">Status Permohonan</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Maklumat Permohonan -->
                                <div class="tab-pane fade show active" id="tab-permohonan" role="tabpanel">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Tujuan Permohonan</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->application_type }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tarikh Dijangka Tiba</label>
                                            <input type="text" class="form-control readonly" value="{{ optional($application->tarikh_dijangka_tiba)->format('d/m/Y') }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Vesel</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->vessel_no ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nombor Siri Permit</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->nombor_siri_permit ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Daerah Pangkalan Mula</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->daerah_pangkalan_mula }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Daerah Pangkalan Akhir</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->daerah_pangkalan_akhir }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Pangkalan Mula</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->pangkalan_mula }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Pangkalan Akhir</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->pangkalan_akhir }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Pemilik -->
                                <div class="tab-pane fade" id="tab-pemilik" role="tabpanel">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Pemilik Vesel / Syarikat</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->pemilik_vesel_syarikat }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Warganegara</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->warganegara }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Vesel / Peralatan -->
                                <div class="tab-pane fade" id="tab-vesel" role="tabpanel">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Negara Asal Vesel</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->vesel_origin_country ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Jenis Kulit Vesel</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->vessel_body_type ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Panjang (m)</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->length ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Lebar (m)</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->width ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Dalam (m)</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->depth ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Muatan (grt)</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->grt ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Pangkalan Asal Vesel</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->vesel_origin_base ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Jenama</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->jenama_enjin ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Model</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->model_enjin ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Kuasa Kuda Enjin (kk)</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->kuasa_kuda_enjin ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">No Enjin</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->nombor_enjin ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Bilangan Petak Ikan</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->vessel->bilangan_petak_ikan ?? '-' }}" readonly>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <h5>Senarai Peralatan:</h5>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Bil</th>
                                                            <th>Peralatan</th>
                                                            <th>Bilangan Peralatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($equipment as $idx => $item)
                                                            <tr>
                                                                <td>{{ $idx + 1 }}</td>
                                                                <td>{{ $item->name }}</td>
                                                                <td>{{ $item->quantity }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center">Tiada peralatan direkodkan.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Tekong -->
                                <div class="tab-pane fade" id="tab-tekong" role="tabpanel">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Nama Tekong</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_name }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">No. Kad Pengenalan / No. Passport</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_passport_ic }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Warganegara</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_nationality }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Alamat</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_address1 }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Poskod</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_postcode }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Bandar</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_city }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Negara</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekong_country ?? 'Malaysia' }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Negeri</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekongState->name ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Daerah</label>
                                            <input type="text" class="form-control readonly" value="{{ $application->tekongDistrict->name ?? '-' }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Dokumen KP / Passport</label>
                                            @if($application->tekong_document_path)
                                                <div>
                                                    <a href="{{ asset('storage/' . $application->tekong_document_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-file"></i> Lihat Dokumen
                                                    </a>
                                                </div>
                                            @else
                                                <input type="text" class="form-control readonly" value="-" readonly>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Senarai Kru -->
                                <div class="tab-pane fade" id="tab-kru" role="tabpanel">
                                    <div class="mb-3">
                                        <label class="form-label">Bilangan Kru</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->bilangan_kru }}" readonly>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>Nama Kru</th>
                                                    <th>Warganegara</th>
                                                    <th>Tarikh Lahir</th>
                                                    <th>Jantina</th>
                                                    <th>No. KP / Pasport</th>
                                                    <th>Jawatan</th>
                                                    <th>Pilihan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($crewData as $i => $crew)
                                                    <tr>
                                                        <td>{{ $i + 1 }}</td>
                                                        <td><input class="form-control readonly" value="{{ $crew['name'] ?? '' }}" readonly></td>
                                                        <td><input class="form-control readonly" value="{{ $crew['nationality'] ?? '' }}" readonly></td>
                                                        <td><input class="form-control readonly" value="{{ $crew['birthdate'] ?? '' }}" readonly></td>
                                                        <td><input class="form-control readonly" value="{{ $crew['gender'] ?? '' }}" readonly></td>
                                                        <td><input class="form-control readonly" value="{{ $crew['id'] ?? '' }}" readonly></td>
                                                        <td><input class="form-control readonly" value="{{ $crew['position'] ?? '' }}" readonly></td>
                                                        <td class="text-center">
                                                            <input type="checkbox" class="form-check-input" disabled {{ !empty($crew['selected']) ? 'checked' : '' }}>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center">Tiada rekod kru.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Dokumen Sokongan</label>
                                            @if($application->kru_document_path)
                                                <div>
                                                    <a href="{{ asset('storage/' . $application->kru_document_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-file"></i> Lihat Dokumen
                                                    </a>
                                                </div>
                                            @else
                                                <input type="text" class="form-control readonly" value="-" readonly>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Permohonan -->
                                <div class="tab-pane fade" id="tab-status" role="tabpanel">
                                    <h4 class="mb-4">Status Terkini Permohonan</h4>

                                    @php
                                        use Illuminate\Support\Facades\Schema;
                                        use Illuminate\Support\Facades\DB;

                                        $history = collect();
                                        if (Schema::hasTable('slp_domestik_step_history')) {
                                            $history = DB::table('slp_domestik_step_history')
                                                ->where('application_id', $application->id)
                                                ->orderBy('created_at', 'asc')
                                                ->get();
                                        }

                                        $workflowSteps = [
                                            'DIHANTAR' => ['name' => 'PERMOHONAN DIHANTAR', 'role' => 'PEMOHON', 'color' => 'success'],
                                            'DISEMAK FAD' => ['name' => 'PERMOHONAN DISEMAK', 'role' => 'FAD(D)', 'color' => 'primary'],
                                            'SOKONG KDP' => ['name' => 'PERMOHONAN DISOKONG', 'role' => 'KDP', 'color' => 'info'],
                                            'DIKEMBALIKAN KEPADA FAD(D)' => ['name' => 'DIKEMBALIKAN KEPADA FAD(D)', 'role' => 'KDP', 'color' => 'warning'],
                                            'DILULUSKAN' => ['name' => 'PERMOHONAN DILULUSKAN', 'role' => 'PPN', 'color' => 'success'],
                                            'TIDAK DILULUSKAN' => ['name' => 'PERMOHONAN TIDAK DILULUSKAN', 'role' => 'PPN', 'color' => 'danger'],
                                            'DIKEMBALIKAN UNTUK LENGKAPKAN' => ['name' => 'DIKEMBALIKAN UNTUK LENGKAPKAN', 'role' => 'PPN', 'color' => 'warning'],
                                            'LENGKAP FAD PANGKALAN MULA' => ['name' => 'LENGKAP FAD PANGKALAN MULA', 'role' => 'FAD(D)', 'color' => 'success'],
                                            'TIDAK LENGKAP FAD PANGKALAN MULA' => ['name' => 'TIDAK LENGKAP FAD PANGKALAN MULA', 'role' => 'FAD(D)', 'color' => 'warning'],
                                            'LENGKAP KDP PANGKALAN MULA' => ['name' => 'LENGKAP KDP PANGKALAN MULA', 'role' => 'KDP', 'color' => 'success'],
                                            'TIDAK LENGKAP KDP PANGKALAN MULA' => ['name' => 'TIDAK LENGKAP KDP PANGKALAN MULA', 'role' => 'KDP', 'color' => 'warning'],
                                            'LENGKAP FAD PANGKALAN AKHIR' => ['name' => 'LENGKAP FAD PANGKALAN AKHIR', 'role' => 'FAD(D)', 'color' => 'success'],
                                            'TIDAK LENGKAP FAD PANGKALAN AKHIR' => ['name' => 'TIDAK LENGKAP FAD PANGKALAN AKHIR', 'role' => 'FAD(D)', 'color' => 'warning'],
                                            'LENGKAP KDP PANGKALAN AKHIR' => ['name' => 'LENGKAP KDP PANGKALAN AKHIR', 'role' => 'KDP', 'color' => 'success'],
                                            'TIDAK LENGKAP KDP PANGKALAN AKHIR' => ['name' => 'TIDAK LENGKAP KDP PANGKALAN AKHIR', 'role' => 'KDP', 'color' => 'warning'],
                                        ];

                                        // Ensure initial "DIHANTAR" entry exists based on submitted_at
                                        $hasInitial = $history->firstWhere('status', 'DIHANTAR');
                                        if ($application->submitted_at && !$hasInitial) {
                                            $history->prepend((object) [
                                                'status' => 'DIHANTAR',
                                                'remarks' => null,
                                                'created_at' => $application->submitted_at,
                                            ]);
                                        }
                                    @endphp

                                    <div class="position-relative">
                                        <div class="position-absolute" style="left: 20px; top: 0; bottom: 0; width: 2px; background-color: #e9ecef;"></div>

                                        <div class="timeline-items">
                                            @forelse($history as $item)
                                                @php
                                                    $meta = $workflowSteps[$item->status] ?? ['name' => $item->status, 'role' => '-', 'color' => 'secondary'];
                                                @endphp
                                                <div class="d-flex mb-4" style="position: relative;">
                                                    <div style="width: 40px; text-align:center;">
                                                        <span class="badge bg-{{ $meta['color'] }}" style="width:10px;height:10px;border-radius:50%;display:inline-block;margin-top:6px;"></span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <span class="badge bg-{{ $meta['color'] }}">{{ $meta['name'] }}</span>
                                                            </div>
                                                            <small class="text-muted">{{ optional($item->created_at)->format('d M Y, H:i') }}</small>
                                                        </div>
                                                        <div class="mt-2">
                                                            <strong>Status :</strong>
                                                            <span class="ms-2 badge bg-{{ $meta['color'] }}">{{ $meta['name'] }}</span>
                                                        </div>
                                                        @if (($item->status ?? '') === 'DIHANTAR')
                                                            <div class="mt-2">
                                                                <strong>Tarikh Permohonan :</strong>
                                                                <span class="ms-2">{{ optional($item->created_at ?? $application->submitted_at)->format('d M Y, H:i') }}</span>
                                                            </div>
                                                        @else
                                                            <div class="mt-2">
                                                                <strong>Ulasan :</strong>
                                                                <span class="ms-2">{{ $item->remarks ?: '-' }}</span>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Action Links -->
                                                        @php
                                                            // Check if there are documents for this status
                                                            $hasDocuments = false;
                                                            $documentCount = 0;
                                                            
                                                            if (strpos($item->status ?? '', 'PANGKALAN') !== false) {
                                                                // Check for documents around this status time
                                                                $statusTime = \Carbon\Carbon::parse($item->created_at);
                                                                $documentCount = \App\Models\SlpDomestik\BuktiVesel::where('application_id', $application->id)
                                                                    ->where('created_at', '>=', $statusTime->copy()->subHours(24))
                                                                    ->where('created_at', '<=', $statusTime->copy()->addHours(24))
                                                                    ->count();
                                                                
                                                                // Fallback: check if any documents exist at all
                                                                if ($documentCount === 0) {
                                                                    $documentCount = \App\Models\SlpDomestik\BuktiVesel::where('application_id', $application->id)->count();
                                                                }
                                                                
                                                                $hasDocuments = $documentCount > 0;
                                                            }
                                                            
                                                            // Check if there's meaningful content for View More
                                                            $hasViewMore = false;
                                                            if ($item->remarks && trim($item->remarks) !== '-' && trim($item->remarks) !== '') {
                                                                $hasViewMore = true;
                                                            }
                                                            // Also show View More for current stage tindakan
                                                            if ($application->current_stage && $application->current_stage !== 'PEMOHON' && $application->current_stage !== 'COMPLETED') {
                                                                $hasViewMore = true;
                                                            }
                                                        @endphp
                                                        
                                                        @if($hasViewMore || $hasDocuments)
                                                            <div class="mt-3">
                                                                @if($hasViewMore)
                                                                    <a href="{{ route('slp-domestik.permohonan.status.details', [$application->id, $item->id ?? '']) }}" class="btn btn-sm btn-outline-primary me-2">
                                                                        <i class="fas fa-eye"></i> View More
                                                                    </a>
                                                                @endif
                                                                @if($hasDocuments)
                                                                    <a href="{{ route('slp-domestik.permohonan.document.view', [$application->id, $item->id ?? '']) }}" class="btn btn-sm btn-outline-secondary me-2">
                                                                        <i class="fas fa-file-alt"></i> View Document ({{ $documentCount }})
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="alert alert-info">Tiada rekod status.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 text-center">
                                <a href="{{ route('slp-domestik.permohonan.index') }}" class="btn btn-light" style="border: 1px solid #dee2e6;">Kembali</a>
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
// Activate tab based on URL hash
document.addEventListener('DOMContentLoaded', function() {
	const hash = window.location.hash;
	if (hash) {
		const tabTrigger = document.querySelector(`a[href="${hash}"]`);
		if (tabTrigger) {
			const tab = new bootstrap.Tab(tabTrigger);
			tab.show();
		}
	}
});
</script>
@endpush

