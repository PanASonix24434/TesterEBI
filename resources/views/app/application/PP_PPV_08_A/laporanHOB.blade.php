@extends('layouts.app')

@push('styles')
<style>
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table textarea {
        resize: vertical;
        min-height: 80px;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    /* Remove the pointer cursor on hover */
    .nav-tabs .nav-link:not(.active) {
        pointer-events: none;
        /* Disable any mouse interaction */
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan <em>Hygiene On Board</em> (HOB) Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KCBIO(N)</small>
                    </div>
                </div>
                <!-- <div class="col-md-3 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="#">Laporan Pemantauan Kemajuan Pembinaan Vesel</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Ship Surveyor</li>
                        </ol>
                    </nav>
                </div> -->
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Borang Laporan HOB</h4>
                </div>

                <div class="card-body">

                    <ul class="nav nav-tabs" id="HOBTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="strukturbinaan-tab" data-bs-target="#strukturbinaan"
                                type="button" aria-controls="strukturbinaan" aria-selected="true">
                                1. STRUKTUR BINAAN VESEL BAHARU
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="peralatan-tab" data-bs-target="#peralatan" type="button"
                                aria-controls="peralatan" aria-selected="false">
                                2. PERALATAN
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="perakuanpegawai-tab" data-bs-target="#perakuanpegawai"
                                type="button" aria-controls="perakuanpegawai" aria-selected="false">
                                3. PERAKUAN PEGAWAI
                            </button>
                        </li>
                    </ul>


                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="vesselTabContent">

                        <!-- 1. STRUKTUR BINAAN VESEL BAHARU Tab-->
                        <div class="tab-pane fade show active" id="strukturbinaan" role="tabpanel"
                            aria-labelledby="strukturbinaan-tab">

                            @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Ralat pengesahan input:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('special-vessel-application-new.laporan-hob.submit-1') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="uuid" value="{{ $hobReport->uuid }}">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <th style="width: 5%;">Bil.</th>
                                            <th style="width: 25%;">Keperluan</th>
                                            <th style="width: 35%;">Kepatuhan</th>
                                            <th style="width: 35%;">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <!-- Row 1 -->
                                        <tr>
                                            <td>1.</td>
                                            <td><strong>Pelan susun atur vesel (<em>General Arrangement</em> / GA) yang
                                                    telah diperakui oleh Bhg. Kejuruteraan DOF</strong></td>
                                            <td>
                                                <textarea name="patuh_11" class="form-control"
                                                    placeholder="Kepatuhan GA" required>{{ old('patuh_11', $hobReport->patuh_11) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_11" class="form-control"
                                                    placeholder="Catatan GA">{{ old('catat_11', $hobReport->catat_11) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 2 -->
                                        <tr>
                                            <td>2.</td>
                                            <td><strong>Tandas</strong></td>
                                            <td>
                                                <textarea name="patuh_12" class="form-control"
                                                    placeholder="Kepatuhan Tandas" required>{{ old('patuh_12', $hobReport->patuh_12) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_12" class="form-control"
                                                    placeholder="Catatan Tandas">{{ old('catat_12', $hobReport->catat_12) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 3 -->
                                        <tr>
                                            <td>3.</td>
                                            <td><strong>Sinki</strong> <br><em>(First Old Kit)</em></td>
                                            <td>
                                                <textarea name="patuh_13" class="form-control"
                                                    placeholder="Kepatuhan Sinki" required>{{ old('patuh_13', $hobReport->patuh_13) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_13" class="form-control"
                                                    placeholder="Catatan Sinki">{{ old('catat_13', $hobReport->catat_13) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 4 -->
                                        <tr>
                                            <td>4.</td>
                                            <td><strong>Ruang tidur/rehat berdasarkan Pekeliling Pelesenan Bil. 9 Tahun
                                                    2021 bertarikh 22.10.2021.</strong></td>
                                            <td>
                                                <textarea name="patuh_14" class="form-control"
                                                    placeholder="Kepatuhan Tidur/Rehat" required>{{ old('patuh_14', $hobReport->patuh_14) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_14" class="form-control"
                                                    placeholder="Catatan Tidur/Rehat">{{ old('catat_14', $hobReport->catat_14) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 5 -->
                                        <tr>
                                            <td>5.</td>
                                            <td><strong>Petak Ikan dicat dengan cat ‘<em>epoxy food grade</em>’ atau cat
                                                    ‘<em>suitable for drinking water</em>’</strong></td>
                                            <td>
                                                <textarea name="patuh_15" class="form-control"
                                                    placeholder="Kepatuhan Petak Ikan" required>{{ old('patuh_15', $hobReport->patuh_15) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_15" class="form-control"
                                                    placeholder="Catatan Petak Ikan">{{ old('catat_15', $hobReport->catat_15) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 6 -->
                                        <tr>
                                            <td>6.</td>
                                            <td><strong>Sistem Penyejuk Ikan </strong> <br>(RSW / <em>flake Ice</em> /
                                                <em>deep freezer)</em>
                                            </td>
                                            <td>
                                                <textarea name="patuh_16" class="form-control"
                                                    placeholder="Kepatuhan Sistem Penyejuk Ikan" required>{{ old('patuh_16', $hobReport->patuh_16) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_16" class="form-control"
                                                    placeholder="Catatan Sistem Penyejuk Ikan">{{ old('catat_16', $hobReport->catat_16) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 7 -->
                                        <tr>
                                            <td>7.</td>
                                            <td><strong>Kawasan Pengendalian Ikan dicat dengan cat ‘<em>epoxy food
                                                        grade</em>’ atau cat ‘<em>suitable for drinking water</em>’ dan
                                                    dilengkapi dengan struktur pelindung </strong></td>
                                            <td>
                                                <textarea name="patuh_17" class="form-control"
                                                    placeholder="Kepatuhan Kawasan Pengendalian Ikan"
                                                    required>{{ old('patuh_17', $hobReport->patuh_17) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_17" class="form-control"
                                                    placeholder="Catatan Kawasan Pengendalian Ikan">{{ old('catat_17', $hobReport->catat_17) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 8 -->
                                        <tr>
                                            <td>8.</td>
                                            <td><strong>Pengasingan di antara kawasan petak ikan dan dek kemudi / enjin
                                                </strong> <br>(bendul / <em>coaming)</em></td>
                                            <td>
                                                <textarea name="patuh_18" class="form-control"
                                                    placeholder="Kepatuhan Pengasingan" required>{{ old('patuh_18', $hobReport->patuh_18) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_18" class="form-control"
                                                    placeholder="Catatan Pengasingan">{{ old('catat_18', $hobReport->catat_18) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 9 -->
                                        <tr>
                                            <td>9.</td>
                                            <td><strong>Tempat Penyimpanan peralatan dan bahan kimia</strong></td>
                                            <td>
                                                <textarea name="patuh_19" class="form-control"
                                                    placeholder="Kepatuhan Tempat Penyimpanan" required>{{ old('patuh_19', $hobReport->patuh_19) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_19" class="form-control"
                                                    placeholder="Catatan Tempat Penyimpanan">{{ old('catat_19', $hobReport->catat_19) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 10 -->
                                        <tr>
                                            <td>10.</td>
                                            <td><strong>Kemudahan bekalan simpanan air tawar</strong></td>
                                            <td>
                                                <textarea name="patuh_110" class="form-control"
                                                    placeholder="Kepatuhan Kemudahan" required>{{ old('patuh_110', $hobReport->patuh_110) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_110" class="form-control"
                                                    placeholder="Catatan Kemudahan">{{ old('catat_110', $hobReport->catat_110) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 11 -->
                                        <tr>
                                            <td>11.</td>
                                            <td><strong>Ruang Memasak</strong></td>
                                            <td>
                                                <textarea name="patuh_111" class="form-control"
                                                    placeholder="Kepatuhan Ruang Memasak" required>{{ old('patuh_111', $hobReport->patuh_111) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_111" class="form-control"
                                                    placeholder="Catatan Ruang Memasak">{{ old('catat_111', $hobReport->catat_111) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 12 -->
                                        <tr>
                                            <td>12.</td>
                                            <td><strong>Papan Tunda yang tidak mudah berkarat</strong></td>
                                            <td>
                                                <textarea name="patuh_112" class="form-control"
                                                    placeholder="Kepatuhan Papan Tunda" required>{{ old('patuh_112', $hobReport->patuh_112) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_112" class="form-control"
                                                    placeholder="Catatan Papan Tunda">{{ old('catat_112', $hobReport->catat_112) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 13 -->
                                        <tr>
                                            <td>13.</td>
                                            <td><strong>Lampu yang bertutup</strong></td>
                                            <td>
                                                <textarea name="patuh_113" class="form-control"
                                                    placeholder="Kepatuhan Lampu" required>{{ old('patuh_113', $hobReport->patuh_113) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_113" class="form-control"
                                                    placeholder="Catatan Lampu">{{ old('catat_113', $hobReport->catat_113) }}</textarea>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn1">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                                </form>

                            </div>
                        </div>

                        <!-- 2. PERALATAN Tab-->
                        <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">

                            @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Ralat pengesahan input:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('special-vessel-application-new.laporan-hob.submit-2') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="uuid" value="{{ $hobReport->uuid }}">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <th style="width: 5%;">Bil.</th>
                                            <th style="width: 25%;">Keperluan</th>
                                            <th style="width: 35%;">Kepatuhan</th>
                                            <th style="width: 35%;">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <!-- Row 1 -->
                                        <tr>
                                            <td>1.</td>
                                            <td><strong>Alat MTU Bertauliah yang berfungsi dan aktif</strong></td>
                                            <td>
                                                <textarea name="patuh_21" class="form-control"
                                                    placeholder="Kepatuhan Alat MTU" required>{{ old('patuh_21', $hobReport->patuh_21) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_21" class="form-control"
                                                    placeholder="Catatan Alat MTU">{{ old('catat_21', $hobReport->catat_21) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 2 -->
                                        <tr>
                                            <td>2.</td>
                                            <td><strong>Peralatan Pengendalian Ikan yang tidak mudah berkarat</strong>
                                                <br>(seperti penyodok, pisau, tong ikan)
                                            </td>
                                            <td>
                                                <textarea name="patuh_22" class="form-control"
                                                    placeholder="Kepatuhan Peralatan Pengendalian Ikan"
                                                    required>{{ old('patuh_22', $hobReport->patuh_22) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_22" class="form-control"
                                                    placeholder="Catatan Peralatan Pengendalian Ikan">{{ old('catat_22', $hobReport->catat_22) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 3 -->
                                        <tr>
                                            <td>3.</td>
                                            <td><strong>Tong Sampah</strong></td>
                                            <td>
                                                <textarea name="patuh_23" class="form-control"
                                                    placeholder="Kepatuhan Tong Sampah" required>{{ old('patuh_23', $hobReport->patuh_23) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_23" class="form-control"
                                                    placeholder="Catatan Tong Sampah">{{ old('catat_23', $hobReport->catat_23) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 4 -->
                                        <tr>
                                            <td>4.</td>
                                            <td><strong>Alat Pemadam Api</strong></td>
                                            <td>
                                                <textarea name="patuh_24" class="form-control"
                                                    placeholder="Kepatuhan Alat Pemadam Api" required>{{ old('patuh_24', $hobReport->patuh_24) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_24" class="form-control"
                                                    placeholder="Catatan Alat Pemadam Api">{{ old('catat_24', $hobReport->catat_24) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 5 -->
                                        <tr>
                                            <td>5.</td>
                                            <td><strong>Jaket Keselamatan yang mencukupi</strong></td>
                                            <td>
                                                <textarea name="patuh_25" class="form-control"
                                                    placeholder="Kepatuhan Jaket Keselamatan" required>{{ old('patuh_25', $hobReport->patuh_25) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_25" class="form-control"
                                                    placeholder="Catatan Jaket Keselamatan">{{ old('catat_25', $hobReport->catat_25) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 6 -->
                                        <tr>
                                            <td>6.</td>
                                            <td><strong>Peti Kecemasan</strong> <br><em>(First Aidt)</em></td>
                                            <td>
                                                <textarea name="patuh_26" class="form-control"
                                                    placeholder="Kepatuhan Peti Kecemasan" required>{{ old('patuh_26', $hobReport->patuh_26) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_26" class="form-control"
                                                    placeholder="Catatan Peti Kecemasan">{{ old('catat_26', $hobReport->catat_26) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 7 -->
                                        <tr>
                                            <td>7.</td>
                                            <td><strong>Pam Air yang berasingan dengan <em>Bilges Water
                                                        Pump</em></strong></td>
                                            <td>
                                                <textarea name="patuh_27" class="form-control"
                                                    placeholder="Kepatuhan Pam Air" required>{{ old('patuh_27', $hobReport->patuh_27) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_27" class="form-control"
                                                    placeholder="Catatan Pam Air">{{ old('catat_27', $hobReport->catat_27) }}</textarea>
                                            </td>
                                        </tr>

                                        <!-- Row 8 -->
                                        <tr>
                                            <td>8.</td>
                                            <td><strong>Apron / Sarung Tangan / Kasut But dan lain-lain keperluan bagi
                                                    pengedalian ikan</strong></td>
                                            <td>
                                                <textarea name="patuh_28" class="form-control"
                                                    placeholder="Kepatuhan Keperluan" required>{{ old('patuh_28', $hobReport->patuh_28) }}</textarea>
                                            </td>
                                            <td>
                                                <textarea name="catat_28" class="form-control"
                                                    placeholder="Catatan Keperluan" required>{{ old('catat_28', $hobReport->catat_28) }}</textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn1">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn2">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                                </form>

                            </div>
                        </div>


                        <!-- 3. PERAKUAN PEGAWAI Tab-->
                        <div class="tab-pane fade" id="perakuanpegawai" role="tabpanel"
                            aria-labelledby="perakuanpegawai-tab">

                            @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Ralat pengesahan input:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('special-vessel-application-new.laporan-hob.submit-3') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="uuid" value="{{ $hobReport->uuid }}">

                            <div class="card-body">

                                <!-- Ulasan Field -->
                                <div class="mb-3">
                                    <label for="ulasan" class="form-label">Ulasan</label>
                                    <textarea class="form-control" id="ulasan" name="ulasan_kcbio" rows="4"
                                        placeholder="Sila berikan ulasan">{{ old('ulasan_kcbio', $hobReport->ulasan_kcbio) }}</textarea>
                                </div>

                                <!-- Checkbox for Agreement -->
                                <div class="mt-4">
                                    <div class="text-center gap-2 mt-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="akuan_kcbio"
                                                id="agreement" value="1" {{ old('akuan_kcbio', $hobReport->akuan_kcbio) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="agreement">
                                                Disahkan maklumat adalah seperti pemeriksaan dijalankan.
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn2">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom" name="action" value="save">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="submit" class="btn btn-success" name="action" value="submit"> <i class="fa fa-paper-plane"></i>
                                        Hantar</button>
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
@endsection

@push('scripts')
<script>
    // Event listener for Seterusnya button to go to Struktur Binaan Vesel Baru tab
    document.getElementById('seterusnyaBtn1').addEventListener('click', function() {
        var peralatanTab = new bootstrap.Tab(document.getElementById('peralatan-tab'));
        peralatanTab.show(); // Switch to theStruktur Binaan Vesel Baru tab
    });

    // Event listener for Kembali button to go back to Peralatan tab
    document.getElementById('kembaliBtn1').addEventListener('click', function() {
        var strukturbinaanTab = new bootstrap.Tab(document.getElementById('strukturbinaan-tab'));
        strukturbinaanTab.show(); // Switch back to Peralatan tab
    });

    // Event listener for Seterusnya button to go to Perakuan Pegawai tab
    document.getElementById('seterusnyaBtn2').addEventListener('click', function() {
        var perakuanPegawaiTab = new bootstrap.Tab(document.getElementById('perakuanpegawai-tab'));
        perakuanPegawaiTab.show(); // Switch to the Perakuan tab
    });

    // Event listener for Kembali button to go back to Struktur Binaan Vesel Baru tab
    document.getElementById('kembaliBtn2').addEventListener('click', function() {
        var peralatanTab = new bootstrap.Tab(document.getElementById('peralatan-tab'));
        peralatanTab.show(); // Switch back to Struktur Binaan Vesel Baru tab
    });
</script>
@endpush
