@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Senarai Permohonan Tukar Zon</h3>
                <small>Permohonan Tukar Zon</small>
            </div>
            <button type="button" class="btn btn-add-application" data-bs-toggle="modal" data-bs-target="#confirmAddPermohonanModal">
                <i class="fa fa-plus me-1"></i> Tambah
            </button>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Senarai Permohonan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-permohonan">
                        <thead>
                            <tr>
                                <th class="text-center">Bil</th>
                                <th>No. Rujukan</th>
                                <th>No. Vesel</th>
                                <th class="text-center">Zon</th>
                                <th>Nama Permohonan</th>
                                <th>Tarikh Permohonan</th>
                                <th>Status</th>
                                <th class="text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusStyles = [
                                    'Permohonan Belum Dihantar' => ['label' => 'Permohonan Belum Dihantar', 'class' => 'badge-danger-custom'],
                                    'Permohonan Dihantar' => ['label' => 'Permohonan Dihantar', 'class' => 'badge-success-custom'],
                                    'Permohonan Diterima' => ['label' => 'Permohonan Diterima', 'class' => 'badge-success-custom'],
                                    'Draf' => ['label' => 'Draf', 'class' => 'badge-info-custom'],
                                    'Menunggu Semakan' => ['label' => 'Menunggu Semakan', 'class' => 'badge-info-custom'],
                                    'Di Pulangkan' => ['label' => 'Permohonan Dipulangkan', 'class' => 'badge-danger-custom'],
                                    'Diluluskan' => ['label' => 'Permohonan Diluluskan', 'class' => 'badge-success-custom'],
                                    'Permohonan Diluluskan' => ['label' => 'Permohonan Diluluskan', 'class' => 'badge-success-custom'],
                                    'Kelulusan - Rekod SSD' => ['label' => 'Permohonan Diluluskan', 'class' => 'badge-success-custom'],
                                    'Kelulusan - Resit Bayaran' => ['label' => 'Permohonan Diluluskan', 'class' => 'badge-success-custom'],
                                    'Permohonan Tidak Diluluskan PK(SPT)' => ['label' => 'Permohonan Tidak Lulus', 'class' => 'badge-danger-custom'],
                                ];

                                $rayuanApprovedStatuses = [
                                    'Permohonan Diluluskan',
                                    'Kelulusan - Rekod SSD',
                                    'Kelulusan - Resit Bayaran',
                                    'Kelulusan - Pengesahan Resit',
                                    'Cetak Lesen',
                                ];

                                $rayuanRejectedStatuses = [
                                    'Permohonan Tidak Diluluskan PK(SPT)',
                                    'Permohonan Tidak Disokong PPW',
                                    'Permohonan Tidak Disokong FA(N)',
                                    'Permohonan Tidak Disokong PPN/JPLS',
                                    'Permohonan Tidak Disokong KCL/KCLD/KCT',
                                ];
                            @endphp
                            @forelse ($applications as $application)
                                @php
                                    $status = $application->status ?? 'Permohonan Belum Dihantar';
                                    $statusMeta = $statusStyles[$status] ?? ['label' => $status, 'class' => 'badge-danger-custom'];
                                    $submissionDate = $application->application_date;
                                    $latestRayuan = $application->latestRayuan ?? null;
                                    $rayuanStatus = $latestRayuan?->status;
                                    $hasActiveRayuan = $latestRayuan && in_array($rayuanStatus, ['Submitted', 'In Review'], true);

                                    if ($latestRayuan && in_array($status, $rayuanApprovedStatuses, true)) {
                                        $statusMeta = ['label' => 'Rayuan Diluluskan', 'class' => 'badge-success-custom'];
                                    } elseif ($latestRayuan && in_array($status, $rayuanRejectedStatuses, true)) {
                                        $statusMeta = ['label' => 'Rayuan Tidak Diluluskan', 'class' => 'badge-danger-custom'];
                                    } elseif ($hasActiveRayuan) {
                                        $statusMeta = ['label' => 'Rayuan Dihantar', 'class' => 'badge-success-custom'];
                                    } elseif ($rayuanStatus === 'Approved') {
                                        $statusMeta = ['label' => 'Rayuan Diluluskan', 'class' => 'badge-success-custom'];
                                    } elseif ($rayuanStatus === 'Rejected') {
                                        $statusMeta = ['label' => 'Rayuan Tidak Diluluskan', 'class' => 'badge-danger-custom'];
                                    }
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $application->reference_no ?? '—' }}</td>
                                    <td>{{ $application->vessel_no ?? '—' }}</td>
                                    <td class="text-center">{{ $application->zone ?? $application->vessel?->zone ?? '—' }}</td>
                                    <td>Permohonan Tukar Zon</td>
                                    <td>
                                        @if ($submissionDate instanceof \Carbon\CarbonInterface)
                                            {{ $submissionDate->format('d/m/Y') }}
                                        @elseif(!empty($submissionDate))
                                            {{ \Illuminate\Support\Carbon::parse($submissionDate)->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">Belum dihantar</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusMeta['class'] }}">
                                            {{ $statusMeta['label'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('tukar_zon.permohonan.show', $application) }}" class="btn-action btn-sm" title="Lihat">
                                                <i class="fa fa-search"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Tiada permohonan. Klik butang <strong>"Tambah"</strong> untuk memulakan permohonan baharu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if (session('status'))
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Berjaya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ session('status') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if (session('show_draft_exists_modal'))
    <div class="modal fade" id="draftExistsModal" tabindex="-1" aria-labelledby="draftExistsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="draftExistsModalLabel">Amaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Permohonan telah ditambah. Sila selesaikan permohonan sebelum ini terlebih dahulu sebelum membuat permohonan baru.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if (session('show_missing_vessel_modal'))
    <div class="modal fade" id="missingVesselModal" tabindex="-1" aria-labelledby="missingVesselModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="missingVesselModalLabel">Makluman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Rekod vesel tidak ditemui. Sila lengkapkan maklumat vesel sebelum memulakan permohonan baharu.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if (session('show_active_permohonan_modal'))
    <div class="modal fade" id="activePermohonanModal" tabindex="-1" aria-labelledby="activePermohonanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="activePermohonanModalLabel">Makluman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Permohonan terdahulu masih dalam proses. Sila tunggu sehingga proses tersebut selesai sebelum menambah permohonan baharu.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="modal fade" id="confirmAddPermohonanModal" tabindex="-1" aria-labelledby="confirmAddPermohonanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmAddPermohonanModalLabel">Permohonan Baharu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($hasActivePermohonan)
                    <div class="alert alert-warning mb-0" role="alert">
                        Permohonan terdahulu masih dalam proses. Sila tunggu sehingga proses tersebut selesai sebelum menambah permohonan baharu.
                    </div>
                @else
                    <p class="mb-0">Adakah anda pasti mahu menambah permohonan baharu?</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                @unless($hasActivePermohonan)
                    <form action="{{ route('tukar_zon.permohonan.store') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-primary">Teruskan</button>
                    </form>
                @endunless
            </div>
        </div>
    </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if (session('status') || session('show_draft_exists_modal') || session('show_missing_vessel_modal') || session('show_active_permohonan_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.bootstrap) {
                    @if (session('status'))
                        const successModalEl = document.getElementById('successModal');
                        if (successModalEl) {
                            new window.bootstrap.Modal(successModalEl).show();
                        }
                    @endif

                    @if (session('show_draft_exists_modal'))
                        const draftModalEl = document.getElementById('draftExistsModal');
                        if (draftModalEl) {
                            new window.bootstrap.Modal(draftModalEl).show();
                        }
                    @endif

                    @if (session('show_missing_vessel_modal'))
                        const missingVesselModalEl = document.getElementById('missingVesselModal');
                        if (missingVesselModalEl) {
                            new window.bootstrap.Modal(missingVesselModalEl).show();
                        }
                    @endif

                    @if (session('show_active_permohonan_modal'))
                        const activeModalEl = document.getElementById('activePermohonanModal');
                        if (activeModalEl) {
                            new window.bootstrap.Modal(activeModalEl).show();
                        }
                    @endif
                }
            });
        </script>
    @endif
@endpush

