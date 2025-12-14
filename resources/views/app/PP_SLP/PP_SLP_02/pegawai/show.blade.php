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
                                        <input type="text" class="form-control readonly" value="PERMOHONAN SIJIL LALUAN PELAYARAN (SLP) LUAR NEGARA" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">No. Rujukan Permohonan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->reference_number ?? '—' }}" readonly>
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
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-dokumen" role="tab">Maklumat Dokumen</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-status" role="tab">Status Permohonan</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-tindakan" role="tab">Tindakan</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Maklumat Permohonan -->
                                <div class="tab-pane fade show active" id="tab-permohonan" role="tabpanel">
                                    <!-- First Row: No Vesel and Tujuan Permohonan -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">No Vesel</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->vessel->vessel_no ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Tujuan Permohonan</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->application_type }}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Second Row: Tarikh Dijangka Tiba (Half Width) -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Tarikh Dijangka Tiba</label>
                                                <input type="text" class="form-control readonly" value="{{ optional($application->tarikh_dijangka_tiba)->format('d/m/Y') }}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Horizontal Divider -->
                                    <hr style="border-top: 2px solid #dee2e6; margin: 25px 0;">

                                    <!-- Third Section: Remaining Fields with Vertical Divider -->
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-6" style="border-right: 2px solid #dee2e6; padding-right: 20px;">
                                            <div class="mb-3">
                                                <label class="form-label">Negara Pangkalan Mula</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->negeriPangkalanMula->name ?? $application->negeri_pangkalan_mula ?? '-' }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Pangkalan Mula</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->pangkalan_mula }}" readonly>
                                            </div>
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-md-6" style="padding-left: 20px;">
                                            <div class="mb-3">
                                                <label class="form-label">Negara Pangkalan Akhir</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->negeriPangkalanAkhir->name ?? 'Malaysia' }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Daerah Pangkalan Akhir</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->daerahPangkalanAkhir->name ?? '-' }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Pangkalan Akhir</label>
                                                <input type="text" class="form-control readonly" value="{{ $application->pangkalanAkhirJetty->name ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Pemilik -->
                                <div class="tab-pane fade" id="tab-pemilik" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Pemilik Vesel / Syarikat</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->pemilik_vesel_syarikat }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Warganegara</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->warganegara }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Vesel / Peralatan -->
                                <div class="tab-pane fade" id="tab-vesel" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>Maklumat Vesel</h5>
                                            <p class="text-muted">Maklumat vesel berdasarkan pilihan vesel anda.</p>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Negara Asal Vesel</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->vesel_origin_country ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Jenis Kulit Vesel</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->vessel_body_type ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Panjang (m)</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->length ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Lebar (m)</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->width ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dalam (m)</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->depth ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Muatan (grt)</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->grt ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Pangkalan Asal Vesel</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->vesel_origin_base ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Jenama</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->jenama_enjin ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Model</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->model_enjin ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Kuasa Kuda Enjin (kk)</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->kuasa_kuda_enjin ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">No Enjin</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->nombor_enjin ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Bilangan Petak Ikan</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->vessel->bilangan_petak_ikan ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <h5 class="mt-4">Senarai Peralatan:</h5>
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
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>Maklumat Tekong</h5>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Tekong</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_name }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">No. Kad Pengenalan / No. Passport</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_passport_ic }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Warganegara</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_nationality }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Alamat</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_address1 }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Poskod</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_postcode }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Bandar</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_city }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">Negara</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekong_country ?? 'Malaysia' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">Negeri</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekongState->name ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">Daerah</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->tekongDistrict->name ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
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
                                        </div>
                                    </div>
                                </div>

                                <!-- Senarai Kru -->
                                <div class="tab-pane fade" id="tab-kru" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">                                                    
                                            <!-- Bilangan Kru -->
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Bilangan Kru:</label>
                                                        <input type="text" class="form-control readonly" value="{{ $application->bilangan_kru }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Senarai Kru Table -->
                                            <div class="mb-3">
                                                <h6>Senarai Kru:</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th width="5%">Bil</th>
                                                                <th width="15%">Nama Kru</th>
                                                                <th width="12%">Warganegara</th>
                                                                <th width="12%">Tarikh Lahir</th>
                                                                <th width="10%">Jantina</th>
                                                                <th width="20%">Nombor Kad Pengenalan / Nombor Pasport</th>
                                                                <th width="10%">Jawatan</th>
                                                                <th width="8%">Pilihan</th>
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
                                            </div>
                                            
                                            <!-- Document Sokongan -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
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
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Dokumen -->
                                <div class="tab-pane fade" id="tab-dokumen" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="mb-3">Senarai Dokumen:</h5>

                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 5%;">Bil</th>
                                                            <th style="width: 50%;">Dokumen</th>
                                                            <th style="width: 30%;">Keterangan</th>
                                                            <th style="width: 15%;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($documents as $index => $doc)
                                                            <tr>
                                                                <td class="text-center">{{ $index + 1 }}</td>
                                                                <td>{{ $doc->file_name }}</td>
                                                                <td>{{ $doc->keterangan }}</td>
                                                                <td class="text-center">
                                                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                        <i class="fas fa-eye"></i> Lihat
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="4" class="text-center">- Tiada dokumen -</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Permohonan (Pegawai Timeline) -->
                                <div class="tab-pane fade" id="tab-status" role="tabpanel">
                                    <h4 class="mb-4">Status Terkini Permohonan</h4>

                                    @php
                                        use Illuminate\Support\Facades\Schema;
                                        use Illuminate\Support\Facades\DB;

                                        $history = collect();
                                        if (Schema::hasTable('slp_luar_negara_step_history')) {
                                            $history = DB::table('slp_luar_negara_step_history')
                                                ->where('application_id', $application->id)
                                                ->orderBy('created_at', 'asc')
                                                ->get();
                                        }

                                        $workflowSteps = [
                                            'DIHANTAR' => ['name' => 'PERMOHONAN DIHANTAR', 'role' => 'PEMOHON', 'color' => 'success'],
                                            'DISEMAK FAD' => ['name' => 'PERMOHONAN DISEMAK', 'role' => 'FAD(D)', 'color' => 'primary'],
                                            'DILULUSKAN' => ['name' => 'PERMOHONAN DILULUSKAN', 'role' => 'PEGAWAI', 'color' => 'success'],
                                            'DITOLAK' => ['name' => 'PERMOHONAN DITOLAK', 'role' => 'PEGAWAI', 'color' => 'danger'],
                                        ];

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
                                                @php $meta = $workflowSteps[$item->status] ?? ['name' => $item->status, 'role' => '-', 'color' => 'secondary']; @endphp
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
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="alert alert-info">Tiada rekod status.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <!-- Tindakan -->
                                <div class="tab-pane fade" id="tab-tindakan" role="tabpanel">
                                    @if (!$isFadPangkalanMula && !$isFadPangkalanAkhir && !$isKdpPangkalanMula && !$isKdpPangkalanAkhir)
                                    <h4 class="mb-3">
                                        @if ($isPpldPpt)
                                            Semakan Permohonan (PPLD/PPT)
                                        @elseif ($isKcldKct)
                                            Sokongan Permohonan (KCLD/KCT)
                                        @elseif ($isPkSpt)
                                            Keputusan Permohonan (PK SPT)
                                        @elseif ($isKdp)
                                            Pengesahan Vesel (KDP)
                                        @elseif ($isFad)
                                            Bukti Vesel (FAD)
                                        @else
                                            Semakan Permohonan
                                        @endif
                                    </h4>
                                    @endif
                                    @if (!$isFadPangkalanMula && !$isFadPangkalanAkhir && !$isKdpPangkalanMula && !$isKdpPangkalanAkhir)
                                    <div class="mb-3">
                                        <label class="form-label d-block">
                                            @if ($isPkSpt)
                                                Keputusan bagi permohonan ini adalah :
                                            @else
                                                Maklumat dan Dokumen Permohonan :
                                            @endif
                                        </label>
                                        @if ($isPkSpt)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="ppn_lulus" value="DILULUSKAN">
                                                <label class="form-check-label" for="ppn_lulus">Diluluskan</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="ppn_tidak_lulus" value="TIDAK_DILULUSKAN">
                                                <label class="form-check-label" for="ppn_tidak_lulus">Tidak Diluluskan</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="ppn_tidak_lengkap" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="ppn_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        @elseif ($isPpldPpt)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="ppld_lengkap" value="LENGKAP">
                                                <label class="form-check-label" for="ppld_lengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="ppld_tidak_lengkap" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="ppld_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        @elseif ($isKcldKct)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kcld_sokong" value="SOKONG">
                                                <label class="form-check-label" for="kcld_sokong">Sokong</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kcld_tidak_sokong" value="TIDAK_SOKONG">
                                                <label class="form-check-label" for="kcld_tidak_sokong">Tidak Sokong</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kcld_tidak_lengkap" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="kcld_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        @elseif ($isFadPangkalanMula)
                                            <!-- FAD Pangkalan Mula shows tables instead of radio buttons -->
                                            <p class="text-muted">Sila lengkapkan maklumat di bawah sebelum menghantar permohonan.</p>
                                        @elseif ($isKdp)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_sokong" value="SOKONG">
                                                <label class="form-check-label" for="kdp_sokong">Sokong</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_tidak_sokong" value="TIDAK_SOKONG">
                                                <label class="form-check-label" for="kdp_tidak_sokong">Tidak Sokong</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_tidak_lengkap" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="kdp_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        @elseif ($isKcldKct)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="negeri_lengkap" value="LENGKAP">
                                                <label class="form-check-label" for="negeri_lengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="negeri_tidak_lengkap" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="negeri_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        @else
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="semakan_lengkap" value="LENGKAP">
                                                <label class="form-check-label" for="semakan_lengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="semakan_tidak" value="TIDAK_LENGKAP">
                                                <label class="form-check-label" for="semakan_tidak">Tidak Lengkap</label>
                                            </div>
                                        @endif
                                    </div>
                                    @endif

                                    @if (!$isFadPangkalanMula && !$isFadPangkalanAkhir && !$isKdpPangkalanMula && !$isKdpPangkalanAkhir)
                                    <div class="mb-3">
                                        <label class="form-label" for="semakan_ulas">Ulasan</label>
                                        <textarea id="semakan_ulas" class="form-control" rows="6"></textarea>
                                    </div>
                                    @endif

                                    @if ($isFadPangkalanMula)
                                    <!-- FAD Pangkalan Mula Tindakan -->
                                    <div class="mb-4">
                                        <h4 class="mb-3 text-primary" style="border-bottom: 2px solid #007bff; padding-bottom: 10px;">Bukti Vesel Keluar</h4>
                                        
                                        <!-- Bukti Vesel Keluar Section -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0">Gambar / Dokumen Bukti Vesel Keluar :</h6>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#buktiVeselModal">
                                                    <i class="fas fa-plus"></i> Tambah
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama Fail</th>
                                                            <th>Keterangan</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="bukti-vesel-table">
                                                        <tr>
                                                            <td></td>
                                                            <td>- Tiada -</td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($isKdpPangkalanMula)
                                    <!-- KDP Pangkalan Mula Tindakan -->
                                    <div class="mb-4">
                                        <h4 class="mb-3 text-primary" style="border-bottom: 2px solid #007bff; padding-bottom: 10px;">Pengesahan Vesel Keluar</h4>
                                        
                                        <!-- Display Bukti Vesel Data (Read-only) -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Gambar / Dokumen Bukti Vesel Keluar :</h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama Fail</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if($buktiVeselKeluar->count() > 0)
                                                            @foreach($buktiVeselKeluar as $bukti)
                                                            <tr>
                                                                <td>
                                                                    @if($bukti->file_path)
                                                                        <a href="{{ asset('storage/' . $bukti->file_path) }}" target="_blank" class="text-primary">{{ $bukti->file_name }}</a>
                                                                    @else
                                                                        {{ $bukti->file_name }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ $bukti->keterangan }}</td>
                                                            </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="2" class="text-center">- Tiada -</td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        
                                        <!-- Maklumat dan Dokumen Permohonan -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Maklumat dan Dokumen Permohonan :</h6>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_lengkap" value="1">
                                                <label class="form-check-label" for="kdp_lengkap">
                                                    Lengkap
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_tidak_lengkap" value="2">
                                                <label class="form-check-label" for="kdp_tidak_lengkap">
                                                    Tidak Lengkap
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <!-- Ulasan -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Ulasan :</h6>
                                            <textarea class="form-control" id="semakan_ulas" rows="4" placeholder="Masukkan ulasan..."></textarea>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($isKdpPangkalanAkhir)
                                    <!-- KDP Pangkalan Akhir Tindakan -->
                                    <div class="mb-4">
                                        <h4 class="mb-3 text-primary" style="border-bottom: 2px solid #007bff; padding-bottom: 10px;">Pengesahan Vesel Masuk</h4>
                                        
                                        <!-- Display Bukti Vesel Data (Read-only) -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Gambar / Dokumen Bukti Vesel Masuk :</h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama Fail</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if($buktiVeselMasuk->count() > 0)
                                                            @foreach($buktiVeselMasuk as $bukti)
                                                            <tr>
                                                                <td>
                                                                    @if($bukti->file_path)
                                                                        <a href="{{ asset('storage/' . $bukti->file_path) }}" target="_blank" class="text-primary">{{ $bukti->file_name }}</a>
                                                                    @else
                                                                        {{ $bukti->file_name }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ $bukti->keterangan }}</td>
                                                            </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="2" class="text-center">- Tiada -</td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        
                                        <!-- Maklumat dan Dokumen Permohonan -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Maklumat dan Dokumen Permohonan :</h6>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_akhir_lengkap" value="1">
                                                <label class="form-check-label" for="kdp_akhir_lengkap">
                                                    Lengkap
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="semakan_status" id="kdp_akhir_tidak_lengkap" value="2">
                                                <label class="form-check-label" for="kdp_akhir_tidak_lengkap">
                                                    Tidak Lengkap
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <!-- Ulasan -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">Ulasan :</h6>
                                            <textarea class="form-control" id="semakan_ulas" rows="4" placeholder="Masukkan ulasan..."></textarea>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($isFadPangkalanAkhir)
                                    <!-- FAD Pangkalan Akhir Tindakan -->
                                    <div class="mb-4">
                                        <h4 class="mb-3 text-primary" style="border-bottom: 2px solid #007bff; padding-bottom: 10px;">Bukti Vesel Masuk</h4>
                                        
                                        <!-- Bukti Vesel Masuk Section -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0">Gambar / Dokumen Bukti Vesel Masuk :</h6>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#buktiVeselMasukModal">
                                                    <i class="fas fa-plus"></i> Tambah
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama Fail</th>
                                                            <th>Keterangan</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="bukti-vesel-masuk-table">
                                                        <tr>
                                                            <td></td>
                                                            <td>- Tiada -</td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('slp-luar-negara.pegawai.index') }}" class="btn btn-light" style="border: 1px solid #dee2e6;">Kembali</a>
                                        <div class="text-end">
                                            <button type="button" class="btn btn-secondary me-2" onclick="submitSemakan('save')">Simpan</button>
                                            <button type="button" class="btn btn-primary" onclick="submitSemakan('submit', '{{ $isPpldPpt ? 'PPLD_PPT' : ($isKcldKct ? 'KCLD_KCT' : ($isPkSpt ? 'PK_SPT' : ($isFadPangkalanMula ? 'FAD_PANGKALAN_MULA' : ($isKdpPangkalanMula ? 'KDP_PANGKALAN_MULA' : ($isFadPangkalanAkhir ? 'FAD_PANGKALAN_AKHIR' : ($isKdpPangkalanAkhir ? 'KDP_PANGKALAN_AKHIR' : ($isFad ? 'FAD' : 'KDP'))))))) }}')">Hantar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 text-center">
                                <a href="{{ route('slp-luar-negara.pegawai.index') }}" class="btn btn-light" style="border: 1px solid #dee2e6;">Kembali</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($isFadPangkalanMula)
<!-- Bukti Vesel Keluar Modal -->
<div class="modal fade" id="buktiVeselModal" tabindex="-1" aria-labelledby="buktiVeselModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="buktiVeselModalLabel">Gambar / Dokumen Bukti Vesel Keluar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="buktiVeselForm">
                    <div class="mb-3">
                        <label for="bukti_file" class="form-label">Dokumen Bukti Vesel Keluar *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="bukti_file" placeholder="Pilih Fail" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('bukti_file_input').click()">Browse</button>
                            <input type="file" class="form-control d-none" id="bukti_file_input" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="bukti_keterangan" class="form-label">Keterangan *</label>
                        <textarea class="form-control" id="bukti_keterangan" rows="3" placeholder="Masukkan keterangan dokumen"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary" onclick="addBuktiVesel()">Tambah</button>
            </div>
        </div>
    </div>
</div>

@endif

@if ($isFadPangkalanAkhir)
<!-- Bukti Vesel Masuk Modal -->
<div class="modal fade" id="buktiVeselMasukModal" tabindex="-1" aria-labelledby="buktiVeselMasukModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="buktiVeselMasukModalLabel">Gambar / Dokumen Bukti Vesel Masuk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="buktiVeselMasukForm">
                    <div class="mb-3">
                        <label for="bukti_masuk_file" class="form-label">Dokumen Bukti Vesel Masuk *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="bukti_masuk_file" placeholder="Pilih Fail" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('bukti_masuk_file_input').click()">Browse</button>
                            <input type="file" class="form-control d-none" id="bukti_masuk_file_input" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="bukti_masuk_keterangan" class="form-label">Keterangan *</label>
                        <textarea class="form-control" id="bukti_masuk_keterangan" rows="3" placeholder="Masukkan keterangan dokumen"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary" onclick="addBuktiVeselMasuk()">Tambah</button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
console.log('JavaScript loaded for user: {{ auth()->user()->id ?? "unknown" }}');
function submitSemakan(action, stage) {
    const status = document.querySelector('input[name="semakan_status"]:checked');
    const remarksElement = document.getElementById('semakan_ulas');
    const remarks = remarksElement ? remarksElement.value.trim() : '';
    
    // For any FAD stage (FAD, FAD_PANGKALAN_MULA, FAD_PANGKALAN_AKHIR), status selection is not required
    const isFadStage = ((stage || '') + '').indexOf('FAD') === 0;
    if (!status && !isFadStage) { 
        alert('Sila pilih status semakan.'); 
        return; 
    }
    
    const formData = new FormData();
    formData.append('status', status ? status.value : 'LENGKAP');
    formData.append('remarks', remarks);
    formData.append('action', action || 'save');
    @php
        $defaultStage = $isPpldPpt ? 'PPLD_PPT' : ($isKcldKct ? 'KCLD_KCT' : ($isPkSpt ? 'PK_SPT' : ($isFadPangkalanMula ? 'FAD_PANGKALAN_MULA' : ($isKdpPangkalanMula ? 'KDP_PANGKALAN_MULA' : ($isFadPangkalanAkhir ? 'FAD_PANGKALAN_AKHIR' : ($isKdpPangkalanAkhir ? 'KDP_PANGKALAN_AKHIR' : ($isFad ? 'FAD' : 'KDP')))))));
    @endphp
    const defaultStage = '{{ $defaultStage }}';
    formData.append('stage', stage || defaultStage);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Add bukti vesel files if in FAD Pangkalan Mula or Akhir stage
    if (isFadStage && typeof buktiVeselData !== 'undefined' && buktiVeselData.length > 0) {
        // Append actual file objects
        buktiVeselData.forEach((item, index) => {
            if (item.file) {
                formData.append(`bukti_files[${index}]`, item.file);
                formData.append(`bukti_keterangan[${index}]`, item.keterangan);
            }
        });
    }
    
    // Same for FAD Pangkalan Akhir (bukti vesel masuk)
    if (typeof buktiVeselMasukData !== 'undefined' && buktiVeselMasukData.length > 0) {
        buktiVeselMasukData.forEach((item, index) => {
            if (item.file) {
                formData.append(`bukti_masuk_files[${index}]`, item.file);
                formData.append(`bukti_masuk_keterangan[${index}]`, item.keterangan);
            }
        });
    }
    
    console.log('Submitting semakan:', {
        url: '{{ url('/slp-luar-negara/pegawai') }}/{{ $application->id }}/semakan',
        data: Object.fromEntries(formData.entries())
    });
    
    fetch('{{ url('/slp-luar-negara/pegawai') }}/{{ $application->id }}/semakan', {
        method: 'POST',
        body: formData
    }).then(r => {
        console.log('Response status:', r.status);
        return r.json();
    }).then(resp => {
        console.log('Response data:', resp);
        if (resp.success) {
            alert('Semakan disimpan.');
            window.location.reload();
        } else {
            alert(resp.message || 'Gagal menyimpan semakan.');
        }
    }).catch(err => {
        console.error('Network error:', err);
        alert('Ralat rangkaian.');
    });
}

@if ($isFadPangkalanMula)
// FAD Pangkalan Mula specific functions
let buktiVeselData = [];

// File input handler
document.getElementById('bukti_file_input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('bukti_file').value = file.name;
    }
});

// Add Bukti Vesel
function addBuktiVesel() {
    const file = document.getElementById('bukti_file_input').files[0];
    const keterangan = document.getElementById('bukti_keterangan').value.trim();
    
    if (!file) {
        alert('Sila pilih fail dokumen.');
        return;
    }
    
    // Check file size (10MB limit)
    const maxSize = 10 * 1024 * 1024; // 10MB in bytes
    if (file.size > maxSize) {
        alert('Saiz fail terlalu besar. Maksimum 10MB sahaja.');
        return;
    }
    
    if (!keterangan) {
        alert('Sila masukkan keterangan.');
        return;
    }
    
    const newItem = {
        id: Date.now(),
        fileName: file.name,
        fileSize: (file.size / 1024 / 1024).toFixed(2) + ' MB',
        keterangan: keterangan,
        file: file,
        uploadDate: new Date().toLocaleString('ms-MY')
    };
    
    buktiVeselData.push(newItem);
    updateBuktiVeselTable();
    
    // Reset form
    document.getElementById('buktiVeselForm').reset();
    document.getElementById('bukti_file').value = '';
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('buktiVeselModal')).hide();
    
    alert('Dokumen berjaya ditambah!');
}

// Update Bukti Vesel Table
function updateBuktiVeselTable() {
    const tbody = document.getElementById('bukti-vesel-table');
    
    if (buktiVeselData.length === 0) {
        tbody.innerHTML = '<tr><td></td><td>- Tiada -</td><td></td></tr>';
        return;
    }
    
    tbody.innerHTML = buktiVeselData.map((item, index) => `
        <tr>
            <td>${item.fileName}</td>
            <td>${item.keterangan}</td>
            <td>
                <button class="btn btn-sm btn-danger" onclick="removeBuktiVesel(${item.id})">Padam</button>
            </td>
        </tr>
    `).join('');
}

// View Bukti Vesel
function viewBuktiVesel(id) {
    const item = buktiVeselData.find(item => item.id === id);
    if (item && item.file) {
        // Create a new window to view the file
        const url = URL.createObjectURL(item.file);
        window.open(url, '_blank');
    }
}

// Remove Bukti Vesel
function removeBuktiVesel(id) {
    if (confirm('Adakah anda pasti mahu memadam dokumen ini?')) {
        buktiVeselData = buktiVeselData.filter(item => item.id !== id);
        updateBuktiVeselTable();
        alert('Dokumen telah dipadam.');
    }
}

@endif

@if ($isFadPangkalanAkhir)
// FAD Pangkalan Akhir specific functions
let buktiVeselMasukData = [];

// File input handler for browse button
document.getElementById('bukti_masuk_file_input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('bukti_masuk_file').value = file.name;
    }
});

// Add Bukti Vesel Masuk
function addBuktiVeselMasuk() {
    const fileInput = document.getElementById('bukti_masuk_file_input');
    const keterangan = document.getElementById('bukti_masuk_keterangan').value.trim();
    
    if (!fileInput.files[0] || !keterangan) {
        alert('Sila lengkapkan semua medan yang diperlukan.');
        return;
    }
    
    const file = fileInput.files[0];
    
    // Check file size (10MB limit)
    const maxSize = 10 * 1024 * 1024; // 10MB in bytes
    if (file.size > maxSize) {
        alert('Saiz fail terlalu besar. Maksimum 10MB sahaja.');
        return;
    }
    
    const newItem = {
        id: Date.now(),
        file_name: file.name,
        file_size: (file.size / 1024).toFixed(2) + ' KB',
        keterangan: keterangan,
        file: file // Store the actual file object
    };
    
    buktiVeselMasukData.push(newItem);
    updateBuktiVeselMasukTable();
    
    // Reset form
    document.getElementById('buktiVeselMasukForm').reset();
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('buktiVeselMasukModal')).hide();
    
    alert('Dokumen berjaya ditambah!');
}

// Update Bukti Vesel Masuk Table
function updateBuktiVeselMasukTable() {
    const tbody = document.getElementById('bukti-vesel-masuk-table');
    
    if (buktiVeselMasukData.length === 0) {
        tbody.innerHTML = '<tr><td></td><td>- Tiada -</td><td></td></tr>';
        return;
    }
    
    tbody.innerHTML = buktiVeselMasukData.map((item, index) => `
        <tr>
            <td>${item.file_name}</td>
            <td>${item.keterangan}</td>
            <td>
                <button class="btn btn-sm btn-danger" onclick="removeBuktiVeselMasuk(${item.id})">
                    <i class="fas fa-trash"></i> Padam
                </button>
            </td>
        </tr>
    `).join('');
}

// Remove Bukti Vesel Masuk
function removeBuktiVeselMasuk(id) {
    if (confirm('Adakah anda pasti mahu memadam dokumen ini?')) {
        buktiVeselMasukData = buktiVeselMasukData.filter(item => item.id !== id);
        updateBuktiVeselMasukTable();
    }
}
@endif
</script>
@endpush


