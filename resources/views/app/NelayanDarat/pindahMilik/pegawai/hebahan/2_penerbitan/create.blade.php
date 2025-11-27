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
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.hebahan.penerbitan-01.index') }}">{{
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

                                <!-- Hebahan Details Card -->
                                @if($hebahanNotice)
                                <div class="card card-warning">
                                    <div class="card-header">
                                        Butiran Hebahan
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">Status Hebahan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td><span class="badge badge-info">{{ $hebahanNotice->hebahan_status }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tempoh Hebahan</td>
                                                        <td>:</td>
                                                        <td><strong>{{ $hebahanNotice->hebahan_period_days ?? 30 }} hari</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Disemak Oleh</td>
                                                        <td>:</td>
                                                        <td>{{ $hebahanNotice->reviewer->name ?? 'N/A' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">Tarikh Semakan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>{{ $hebahanNotice->reviewed_at ? \Carbon\Carbon::parse($hebahanNotice->reviewed_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        @if($hebahanNotice->hebahan_details)
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h6>Butiran Hebahan:</h6>
                                                <div class="form-control" style="min-height: 80px; background-color: #f8f9fa;">
                                                    {{ $hebahanNotice->hebahan_details }}
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <br>
                                @endif

                                <!-- Publication Form -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Penerbitan Hebahan
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pindahMilik.hebahan.penerbitan-01.store', $application->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Tarikh Penerbitan <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="publication_date" required>
                                                        <small class="form-text text-muted">Tarikh hebahan diterbitkan</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>No. Rujukan Penerbitan</label>
                                                        <input type="text" class="form-control" name="publication_reference" placeholder="Contoh: HB/2024/001">
                                                        <small class="form-text text-muted">No. rujukan penerbitan (jika ada)</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Medium Penerbitan</label>
                                                        <textarea class="form-control" name="publication_medium" rows="3" placeholder="Nyatakan medium penerbitan (contoh: Akhbar Harian Metro, Papan Kenyataan Pejabat, Laman Web Rasmi)"></textarea>
                                                        <small class="form-text text-muted">Senaraikan semua medium yang digunakan untuk penerbitan hebahan</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Muat Naik Bukti Penerbitan (PDF/Gambar)</label>
                                                        <input type="file" class="form-control" name="publication_file" accept=".pdf,.jpg,.jpeg,.png">
                                                        <small class="form-text text-muted">Maksimum 10MB. Format: PDF, JPG, PNG</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Catatan</label>
                                                        <textarea class="form-control" name="remarks" rows="4" placeholder="Catatan tambahan (jika ada)"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="alert alert-warning mt-3">
                                                <strong><i class="fa fa-exclamation-triangle"></i> Perhatian:</strong>
                                                Setelah penerbitan, tempoh bantahan akan bermula. Pastikan semua maklumat adalah tepat sebelum menyimpan.
                                                @if($hebahanNotice)
                                                <br><br>
                                                <strong>Tarikh akhir bantahan:</strong>
                                                {{ \Carbon\Carbon::now()->addDays($hebahanNotice->hebahan_period_days ?? 30)->format('d/m/Y') }}
                                                ({{ $hebahanNotice->hebahan_period_days ?? 30 }} hari dari tarikh penerbitan)
                                                @endif
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12 text-right">
                                                    <a href="{{ route('pindahMilik.hebahan.penerbitan-01.index') }}" class="btn btn-secondary">KEMBALI</a>
                                                    <button type="submit" class="btn btn-primary">SIMPAN PENERBITAN</button>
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
    });
</script>
@endpush
