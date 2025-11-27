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
<!-- Page Content -->
<div id="app-content">

    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                        <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                    </div>
                </div>
                <div class="col-md-6 align-content-center">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.keputusan-01.index') }}">{{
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
                                        <!-- Left Column -->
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
                                                    <tr>
                                                        <td>Nama Vesel</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->pindahMilikOwnership->vessel_nama ?? 'TIADA NAMA' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        </div>

                                        <!-- Right Column -->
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
                                                        <td>Tarikh Permohonan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->created_at?->format('d-m-Y') ?? 'TIDAK DIKETAHUI' }}"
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

                                <!-- Decision Form -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Keputusan PPW
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pindahMilik.keputusan-01.store', $application->id) }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Keputusan <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="decision" id="decision" required>
                                                            <option value="">SILA PILIH</option>
                                                            <option value="APPROVE">LULUS - Teruskan ke Peringkat Kebangsaan (FA(N))</option>
                                                            <option value="REJECT">TOLAK - Permohonan Ditolak</option>
                                                            <option value="HEBAHAN">HEBAHAN - Memerlukan Proses Hebahan (6 Bulan)</option>
                                                            <option value="ATF">ATF - Memerlukan Authorization To Fish</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Catatan</label>
                                                        <textarea class="form-control" name="remarks" rows="4" placeholder="Sila nyatakan sebab/catatan keputusan"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Decision Info -->
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <div class="alert alert-info" id="decision-info" style="display: none;">
                                                        <strong>Nota:</strong>
                                                        <p id="decision-description"></p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12 text-right">
                                                    <a href="{{ route('pindahMilik.keputusan-01.index') }}" class="btn btn-secondary">KEMBALI</a>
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
    $(document).ready(function() {
        // Show decision description based on selection
        $('#decision').on('change', function() {
            var decision = $(this).val();
            var descriptions = {
                'APPROVE': 'Permohonan akan diteruskan ke peringkat semakan FA(N) (Fisheries Administrator National).',
                'REJECT': 'Permohonan akan ditolak dan pemohon akan dimaklumkan melalui notifikasi.',
                'HEBAHAN': 'Permohonan akan melalui proses Hebahan selama 6 bulan. Sekiranya tiada bantahan, permohonan akan diteruskan.',
                'ATF': 'Permohonan memerlukan Authorization To Fish (ATF). Permohonan akan melalui proses ATF terlebih dahulu.'
            };

            if (decision && descriptions[decision]) {
                $('#decision-description').text(descriptions[decision]);
                $('#decision-info').show();
            } else {
                $('#decision-info').hide();
            }
        });

        // Display success message from Laravel session
        var msgSuccess = @json(Session::get('success'));
        if (msgSuccess) {
            alert(msgSuccess);
        }

        // Display error message from Laravel session
        var msgError = @json(Session::get('error'));
        if (msgError) {
            alert(msgError);
        }
    });
</script>
@endpush
