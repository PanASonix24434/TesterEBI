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
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.atf.keputusan-01.index') }}">{{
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

                                <!-- ATF Review Summary Card -->
                                @if($atfCondition)
                                <div class="card card-warning">
                                    <div class="card-header">
                                        Ringkasan Semakan dan Sokongan ATF
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">Status ATF</td>
                                                        <td class="col-md-1">:</td>
                                                        <td><span class="badge badge-success">{{ $atfCondition->atf_status }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Disemak Oleh</td>
                                                        <td>:</td>
                                                        <td>{{ $atfCondition->reviewer->name ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tarikh Semakan</td>
                                                        <td>:</td>
                                                        <td>{{ $atfCondition->reviewed_at ? \Carbon\Carbon::parse($atfCondition->reviewed_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td class="col-md-4">Disokong Oleh</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>{{ $atfCondition->supporter->name ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tarikh Sokongan</td>
                                                        <td>:</td>
                                                        <td>{{ $atfCondition->supported_at ? \Carbon\Carbon::parse($atfCondition->supported_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <h6>Syarat-Syarat ATF yang Telah Ditetapkan:</h6>
                                                <div class="form-control" style="min-height: 100px; background-color: #f8f9fa;">
                                                    {{ $atfCondition->conditions ?? 'Tiada syarat dinyatakan' }}
                                                </div>
                                            </div>
                                        </div>

                                        @if($atfCondition->support_remarks)
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <h6>Ulasan Sokongan:</h6>
                                                <div class="form-control" style="min-height: 80px; background-color: #f8f9fa;">
                                                    {{ $atfCondition->support_remarks }}
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <br>
                                @endif

                                <!-- ATF Final Decision Form -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Keputusan Muktamad ATF
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pindahMilik.atf.keputusan-01.store', $application->id) }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Syarat-Syarat Muktamad (Jika ada pindaan)</label>
                                                        <textarea class="form-control" name="final_conditions" rows="6" placeholder="Nyatakan syarat-syarat muktamad yang telah dipinda atau tambahan (jika ada)...">{{ $atfCondition->conditions ?? '' }}</textarea>
                                                        <small class="form-text text-muted">Kosongkan jika tiada pindaan kepada syarat-syarat sedia ada</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Tempoh Sah ATF (Bulan)</label>
                                                        <input type="number" class="form-control" name="atf_validity_period" min="1" max="36" placeholder="Contoh: 12">
                                                        <small class="form-text text-muted">Nyatakan tempoh sah ATF dalam bulan (1-36 bulan)</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Keputusan <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="decision" required>
                                                            <option value="">SILA PILIH</option>
                                                            <option value="APPROVE">LULUSKAN - Hantar ke peringkat kebangsaan (FA(N))</option>
                                                            <option value="REJECT">TOLAK - Kembalikan kepada PPW</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Catatan Tambahan</label>
                                                        <textarea class="form-control" name="remarks" rows="4" placeholder="Catatan tambahan (jika ada)"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12 text-right">
                                                    <a href="{{ route('pindahMilik.atf.keputusan-01.index') }}" class="btn btn-secondary">KEMBALI</a>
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
    });
</script>
@endpush
