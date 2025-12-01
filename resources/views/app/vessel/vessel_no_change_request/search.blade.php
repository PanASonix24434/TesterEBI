@extends('layouts.app')

@section('content')
<div class="container-fluid app-content-area">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card">
                <div class="card-header bg-primary d-flex align-items-center justify-content-between">
                    <h5 class="mb-0" style="color:white;">Cari Vesel - Tukar Pendaftaran Vesel</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('vessel.vessel-change-request.search') }}" class="mb-4">
                        <div class="mb-3">
                            <label class="form-label">No. Vesel / No. Rujukan / No. KP / Nama Pemilik</label>
                            <input type="text" class="form-control" name="q" value="{{ $search ?? '' }}" placeholder="Contoh: VN-RE642 atau VCR-... atau 900101... atau Ali">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Cari</button>
                            <a href="{{ route('vessel.vessel-change-request.search') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>

                    @if(isset($applications) && $applications instanceof \Illuminate\Pagination\LengthAwarePaginator && $applications->count() === 0 && ($search ?? '') !== '')
                        <div class="alert alert-info">Tiada permohonan ditemui untuk carian: <strong>{{ $search }}</strong></div>
                    @endif

                    @if(isset($applications) && $applications->count() > 0)
                    @php
                        // Officer status labels for search results
                        $labelsOfficer = [
                            'submitted'               => 'Permohonan Baharu',
                            'reviewed_by_ppl'         => 'Semakan Dokumen',
                            'reviewed_by_kcl'         => 'Semakan Negeri',
                            'reviewed_by_pk'          => 'Semakan PK(SPT)',
                            'set_tarikh_lpi'          => 'Cadang Tarikh Pemeriksaan (Pemohon)',
                            'sahkan_tarikh_lpi'       => 'Sahkan Tarikh Pemeriksaan',
                            'tarikh_periksa_lpi'      => 'Tetapkan Tarikh Pemeriksaan',
                            'laporan_lpi'             => 'Laporan LPI',
                            'review_lpi'              => 'Semakan LPI',
                            'input_ssd_lama'          => 'Input SSD (Lama)',
                            'input_resit'             => 'Terimaan Bayaran',
                            'input_ssd_cetak_lesen'   => 'Cetak Lesen',
                        ];
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th style="width:50px;">#</th>
                                    <th>No. Rujukan</th>
                                    <th>No. Vesel Asal</th>
                                    <th>No. Vesel Baharu</th>
                                    <th>Nama Pemilik</th>
                                    <th>Status</th>
                                    <th>Tarikh Mohon</th>
                                    <th style="width:100px;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $i => $app)
                                @php
                                    $currentKey = $app->workflow_step ?: $app->status;
                                    $isNegative = (int)($app->workflow_negative ?? 0) === 1;
                                    $baseLabel = $labelsOfficer[$currentKey] ?? strtoupper(str_replace('_',' ',$currentKey));
                                    $displayLabel = $isNegative ? 'Tidak Lengkap - ' . $baseLabel : $baseLabel;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ ($applications->firstItem() ?? 1) + $i }}</td>
                                    <td>{{ $app->no_rujukan }}</td>
                                    <td>{{ $app->no_pendaftaran_vesel }}</td>
                                    <td>{{ $app->no_vesel }}</td>
                                    <td>{{ $app->nama_pemilik }}</td>
                                    <td>
                                        <span class="badge bg-{{ $isNegative ? 'danger' : 'primary' }}">{{ $displayLabel }}</span>
                                    </td>
                                    <td>{{ $app->tarikh_mohon ? \Carbon\Carbon::parse($app->tarikh_mohon)->format('d/m/Y') : ($app->created_at ? $app->created_at->format('d/m/Y') : '-') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('vessel.vessel-change-request.view', $app->id) }}" class="btn {{ $isNegative ? 'btn-danger' : 'btn-success' }} fw-bold d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-search"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $applications->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


