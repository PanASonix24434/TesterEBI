@extends('layouts.app')

@push('styles')
<style type="text/css">
    .nav-link {
        border-bottom: none !important;
    }

    .nav.nav-tabs {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    .custom-nav-link:hover {
        background-color: white !important;
    }

    .custom-nav-link {
        pointer-events: none;
    }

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
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.laporanLpi-01.index') }}">{{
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
                                                        <td>Tarikh Pemeriksaan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->inspection_date ? \Carbon\Carbon::parse($application->inspection_date)->format('d-m-Y') : 'BELUM DITETAPKAN' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="card card-primary">
                                    <div class="card-header pb-0">
                                        <ul class="nav nav-tabs" id="inspection-tabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="tab1-link" data-toggle="tab" href="#tab1" role="tab">
                                                    Maklumat Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="tab2-link" data-toggle="tab" href="#tab2" role="tab">
                                                    Maklumat Enjin</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="tab3-link" data-toggle="tab" href="#tab3" role="tab">
                                                    Peralatan Keselamatan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="tab4-link" data-toggle="tab" href="#tab4" role="tab">
                                                    Peralatan Menangkap Ikan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="tab5-link" data-toggle="tab" href="#tab5" role="tab">
                                                    Pengesahan Pemeriksaan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab6-link">
                                                    Log Sejarah</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="tab-content" id="inspection-tabs-content">
                                        <!-- Tab 1: Vessel Info -->
                                        <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                                            <div class="card-body">
                                                <form id="form-maklumat-vesel">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Panjang (Meter)</label>
                                                                <input type="number" step="0.01" class="form-control" name="panjang"
                                                                    value="{{ $inspection->vessel_length ?? $vessel->length ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Lebar (Meter)</label>
                                                                <input type="number" step="0.01" class="form-control" name="lebar"
                                                                    value="{{ $inspection->vessel_width ?? $vessel->width ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Dalam (Meter)</label>
                                                                <input type="number" step="0.01" class="form-control" name="dalam"
                                                                    value="{{ $inspection->vessel_depth ?? $vessel->depth ?? '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Tan Kasar</label>
                                                                <input type="number" step="0.01" class="form-control" name="tan_kasar"
                                                                    value="{{ $inspection->gross_tonnage ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tan Bersih</label>
                                                                <input type="number" step="0.01" class="form-control" name="tan_bersih"
                                                                    value="{{ $inspection->net_tonnage ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12 text-right">
                                                            <button type="submit" class="btn btn-primary">SIMPAN MAKLUMAT VESEL</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Tab 2: Engine Info -->
                                        <div class="tab-pane fade" id="tab2" role="tabpanel">
                                            <div class="card-body">
                                                <form id="form-maklumat-enjin">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Jenama Enjin</label>
                                                                <input type="text" class="form-control" name="engine_brand"
                                                                    value="{{ $inspection->engine_brand ?? $engine->brand ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Model Enjin</label>
                                                                <input type="text" class="form-control" name="engine_model"
                                                                    value="{{ $inspection->engine_model ?? $engine->model ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Kuasa Enjin (HP)</label>
                                                                <input type="number" step="0.01" class="form-control" name="engine_power"
                                                                    value="{{ $inspection->engine_power ?? $engine->power ?? '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>No. Siri Enjin</label>
                                                                <input type="text" class="form-control" name="engine_serial_no"
                                                                    value="{{ $inspection->engine_serial_no ?? $engine->serial_number ?? '' }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tahun Enjin</label>
                                                                <input type="number" class="form-control" name="engine_year"
                                                                    value="{{ $inspection->engine_year ?? $engine->year ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12 text-right">
                                                            <button type="submit" class="btn btn-primary">SIMPAN MAKLUMAT ENJIN</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Tab 3: Safety Equipment -->
                                        <div class="tab-pane fade" id="tab3" role="tabpanel">
                                            <div class="card-body">
                                                <form id="form-peralatan-keselamatan">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <p class="font-weight-bold">Sila tandakan peralatan keselamatan yang terdapat di kapal:</p>
                                                            @foreach($equipmentList as $id => $name)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="safety_equipment[]" value="{{ $id }}" id="safety_{{ $id }}">
                                                                    <label class="form-check-label" for="safety_{{ $id }}">
                                                                        {{ $name }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-md-12 text-right">
                                                            <button type="submit" class="btn btn-primary">SIMPAN PERALATAN KESELAMATAN</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Tab 4: Fishing Equipment -->
                                        <div class="tab-pane fade" id="tab4" role="tabpanel">
                                            <div class="card-body">
                                                <form id="form-peralatan-menangkap-ikan">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <p class="font-weight-bold">Sila tandakan peralatan menangkap ikan yang terdapat di kapal:</p>
                                                            @foreach($equipmentList as $id => $name)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="fishing_equipment[]" value="{{ $id }}" id="fishing_{{ $id }}">
                                                                    <label class="form-check-label" for="fishing_{{ $id }}">
                                                                        {{ $name }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-md-12 text-right">
                                                            <button type="submit" class="btn btn-primary">SIMPAN PERALATAN MENANGKAP IKAN</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Tab 5: Inspection Confirmation -->
                                        <div class="tab-pane fade" id="tab5" role="tabpanel">
                                            <div class="card-body">
                                                <form id="form-pengesahan-pemeriksaan" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Keputusan Pemeriksaan <span class="text-danger">*</span></label>
                                                                <select class="form-control" name="inspection_result" required>
                                                                    <option value="">SILA PILIH</option>
                                                                    <option value="LULUS" {{ ($inspection->inspection_result ?? '') == 'LULUS' ? 'selected' : '' }}>LULUS</option>
                                                                    <option value="TIDAK LULUS" {{ ($inspection->inspection_result ?? '') == 'TIDAK LULUS' ? 'selected' : '' }}>TIDAK LULUS</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Nama Pemeriksa <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="inspector_name"
                                                                    value="{{ $inspection->inspector_name ?? '' }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Catatan</label>
                                                                <textarea class="form-control" name="inspection_remarks" rows="4">{{ $inspection->inspection_remarks ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Gambar Pemeriksaan</label>
                                                                <input type="file" class="form-control" name="inspection_photos[]" accept="image/*" multiple>
                                                                <small class="form-text text-muted">Anda boleh memuat naik beberapa gambar. Maksimum 5MB setiap fail.</small>
                                                            </div>
                                                            @if(isset($inspection) && $inspection->inspection_photos)
                                                                <div class="mt-2">
                                                                    <p class="font-weight-bold">Gambar Sedia Ada:</p>
                                                                    @foreach(json_decode($inspection->inspection_photos) as $photo)
                                                                        <img src="{{ asset('storage/' . $photo) }}" class="img-thumbnail mr-2" style="max-width: 150px;">
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-md-12 text-right">
                                                            <button type="submit" class="btn btn-primary">SIMPAN PENGESAHAN</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Tab 6: History Log (Read-only) -->
                                        <div class="tab-pane fade" id="tab6" role="tabpanel">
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

                                <br>

                                <!-- Final Submission -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <form action="{{ route('pindahMilik.laporanLpi-01.store', $application->id) }}" method="POST">
                                            @csrf
                                            <div class="text-right">
                                                <a href="{{ route('pindahMilik.laporanLpi-01.index') }}" class="btn btn-secondary">KEMBALI</a>
                                                <button type="submit" class="btn btn-success">HANTAR LAPORAN LPI</button>
                                            </div>
                                        </form>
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
        // Form submission for vessel info
        $('#form-maklumat-vesel').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route("pindahMilik.laporanLpi-01.storeMaklumatVesel", $application->id) }}',
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        });

        // Form submission for engine info
        $('#form-maklumat-enjin').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route("pindahMilik.laporanLpi-01.storeMaklumatEnjin", $application->id) }}',
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        });

        // Form submission for safety equipment
        $('#form-peralatan-keselamatan').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route("pindahMilik.laporanLpi-01.storePeralatanKeselamatan", $application->id) }}',
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        });

        // Form submission for fishing equipment
        $('#form-peralatan-menangkap-ikan').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route("pindahMilik.laporanLpi-01.storePeralatanMenangkapIkan", $application->id) }}',
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        });

        // Form submission for inspection confirmation
        $('#form-pengesahan-pemeriksaan').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: '{{ route("pindahMilik.laporanLpi-01.storePengesahanPemeriksaan", $application->id) }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        });

        // Display success message
        var msgSuccess = @json(Session::get('success'));
        if (msgSuccess) {
            alert(msgSuccess);
        }

        // Display error message
        var msgError = @json(Session::get('error'));
        if (msgError) {
            alert(msgError);
        }
    });
</script>
@endpush
