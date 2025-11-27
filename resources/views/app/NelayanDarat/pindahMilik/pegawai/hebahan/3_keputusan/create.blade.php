@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-primary {
        background-color: #007bff !important;
        border-color: #007bff !important;
        color: white !important;
    }
    .btn-primary:hover {
        background-color: #0056b3 !important;
        border-color: #0056b3 !important;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                        <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                    </div>
                </div>
                <div class="col-md-6 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.hebahan.keputusan-01.index') }}">{{
                                    \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary card-tabs">
                            <div class="card-header"></div>
                            <div class="card-body">
                               <div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Pemilik Asal</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ strtoupper($application->user->name ?? 'TIDAK DIKETAHUI') }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Kad Pengenalan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->user->icno ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Pendaftaran Vesel</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? 'TIADA NO. PENDAFTARAN' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Jenis Permohonan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->applicationType->name_ms ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Rujukan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->no_rujukan ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Status</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->applicationStatus->name_ms ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <!-- Publication Summary Card -->
                                @if($hebahanNotice)
                                <div class="card card-warning">
                                    <div class="card-header">
                                        Ringkasan Penerbitan Hebahan
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">Status Hebahan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td><span class="badge badge-success">{{ $hebahanNotice->hebahan_status }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tarikh Penerbitan</td>
                                                        <td>:</td>
                                                        <td>{{ $hebahanNotice->publication_date ? \Carbon\Carbon::parse($hebahanNotice->publication_date)->format('d/m/Y') : 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tempoh Hebahan</td>
                                                        <td>:</td>
                                                        <td><strong>{{ $hebahanNotice->hebahan_period_days ?? 30 }} hari</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tarikh Akhir Bantahan</td>
                                                        <td>:</td>
                                                        <td class="text-danger">
                                                            <strong>{{ $hebahanNotice->objection_deadline ? \Carbon\Carbon::parse($hebahanNotice->objection_deadline)->format('d/m/Y') : 'N/A' }}</strong>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">No. Rujukan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>{{ $hebahanNotice->publication_reference ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Medium Penerbitan</td>
                                                        <td>:</td>
                                                        <td>{{ $hebahanNotice->publication_medium ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Diterbitkan Oleh</td>
                                                        <td>:</td>
                                                        <td>{{ $hebahanNotice->publisher->name ?? 'N/A' }}</td>
                                                    </tr>
                                                    @if($hebahanNotice->publication_file_path)
                                                    <tr>
                                                        <td colspan="3">
                                                            <a href="{{ asset('storage/' . $hebahanNotice->publication_file_path) }}" target="_blank" class="btn btn-sm btn-info">
                                                                <i class="fa fa-file-pdf"></i> Lihat Bukti Penerbitan
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>

                                        <hr>

                                        @if($hebahanNotice->objection_deadline)
                                        @php
                                            $deadline = \Carbon\Carbon::parse($hebahanNotice->objection_deadline);
                                            $now = \Carbon\Carbon::now();
                                            $daysRemaining = $now->diffInDays($deadline, false);
                                        @endphp
                                        <div class="alert {{ $daysRemaining > 0 ? 'alert-info' : 'alert-success' }}">
                                            <strong><i class="fa fa-calendar"></i> Status Tempoh Bantahan:</strong>
                                            @if($daysRemaining > 0)
                                                Masih dalam tempoh bantahan. Tinggal <strong>{{ $daysRemaining }} hari</strong> lagi.
                                            @else
                                                Tempoh bantahan telah tamat pada {{ $deadline->format('d/m/Y') }}.
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <br>
                                @endif

                                <!-- Decision Form -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Keputusan Selepas Tempoh Hebahan
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pindahMilik.hebahan.keputusan-01.store', $application->id) }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Status Bantahan <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="decision" id="decision" required>
                                                            <option value="">SILA PILIH</option>
                                                            <option value="NO_OBJECTION">TIADA BANTAHAN</option>
                                                            <option value="HAS_OBJECTION">ADA BANTAHAN</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Bilangan Bantahan</label>
                                                        <input type="number" class="form-control" name="objection_count" id="objection_count" min="0" value="0">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row" id="objection-details" style="display: none;">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Ringkasan Bantahan</label>
                                                        <textarea class="form-control" name="objection_summary" rows="6" placeholder="Nyatakan ringkasan bantahan yang diterima, termasuk isu-isu yang dibangkitkan..."></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row" id="final-decision-row" style="display: none;">
                                                <div class="col-md-12">
                                                    <div class="alert alert-warning">
                                                        <strong><i class="fa fa-exclamation-triangle"></i> Keputusan Muktamad Diperlukan</strong><br>
                                                        Bantahan telah diterima. Sila buat keputusan sama ada untuk meneruskan permohonan atau menolaknya.
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Keputusan Muktamad <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="final_decision" id="final_decision">
                                                            <option value="">SILA PILIH</option>
                                                            <option value="PROCEED">TERUSKAN - Bantahan tidak mempengaruhi keputusan</option>
                                                            <option value="REJECT">TOLAK - Kembalikan kepada PPW</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Catatan</label>
                                                        <textarea class="form-control" name="remarks" rows="4" placeholder="Catatan tambahan (jika ada)"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12 text-right">
                                                    <a href="{{ route('pindahMilik.hebahan.keputusan-01.index') }}" class="btn btn-secondary">KEMBALI</a>
                                                    <button type="submit" class="btn btn-primary">HANTAR KEPUTUSAN</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <br>

                                <!-- Application History Log -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Log Sejarah Permohonan
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tarikh</th>
                                                        <th>Status</th>
                                                        <th>Catatan</th>
                                                        <th>Diproses Oleh</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($applicationLogs as $log)
                                                    <tr>
                                                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                                        <td>{{ $log->applicationStatus->name_ms ?? 'N/A' }}</td>
                                                        <td>{{ $log->remarks }}</td>
                                                        <td>{{ $log->creator->name ?? 'SISTEM' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">TIADA REKOD</td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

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
    document.addEventListener("DOMContentLoaded", function() {
        var msgSuccess = @json(Session::get('success'));
        if (msgSuccess) { alert(msgSuccess); }
        var msgError = @json(Session::get('error'));
        if (msgError) { alert(msgError); }

        // Show/hide objection details based on decision
        $('#decision').on('change', function() {
            if ($(this).val() === 'HAS_OBJECTION') {
                $('#objection-details').show();
                $('#final-decision-row').show();
                $('#final_decision').prop('required', true);
            } else {
                $('#objection-details').hide();
                $('#final-decision-row').hide();
                $('#final_decision').prop('required', false);
            }
        });
    });
</script>
@endpush
