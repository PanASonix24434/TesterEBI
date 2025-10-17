@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .row-align {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table textarea {
        resize: vertical;
        min-height: 80px;
    }



    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        overflow: hidden;
    }

    .form-grid>div {
        border-bottom: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
    }

    .form-grid>div:nth-child(odd) {
        border-right: 1px solid #dee2e6;
        font-weight: 600;
        background: #f8f9fa;
    }

    /* Remove bottom border for last row */
    .form-grid>div:nth-last-child(-n+2) {
        border-bottom: none;
    }

    /* For the textarea to span full width */
    .textarea-container {
        grid-column: 1 / -1;
        padding: 0.75rem 1rem;
        border-top: 1px solid #dee2e6;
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
                        <h3 class="mb-0">Borang Laporan LPI 1B/95</h3>
                        <small>Laporan LPI - FA(D)</small>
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

            <!-- Tab headers -->
            <ul class="nav nav-tabs" id="laporanTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="maklumatpemilik-tab" data-bs-toggle="tab" data-bs-target="#maklumatpemilik" type="button" role="tab" aria-controls="maklumatpemilik" aria-selected="true">
                        Maklumat Pemilik
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="maklumatvesel-tab" data-bs-toggle="tab" data-bs-target="#maklumatvesel" type="button" role="tab" aria-controls="maklumatvesel" aria-selected="false">
                        Maklumat Vesel
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="maklumatenjin-tab" data-bs-toggle="tab" data-bs-target="#maklumatenjin" type="button" role="tab" aria-controls="maklumatenjin" aria-selected="false">
                        Maklumat Enjin
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="alatpelayaran-tab" data-bs-toggle="tab" data-bs-target="#alatpelayaran" type="button" role="tab" aria-controls="alatpelayaran" aria-selected="false">
                        Peralatan Pelayaran
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="alatkeselamatan-tab" data-bs-toggle="tab" data-bs-target="#alatkeselamatan" type="button" role="tab" aria-controls="alatkeselamatan" aria-selected="false">
                        Peralatan Keselamatan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" data-bs-target="#kelengkapan" type="button" role="tab" aria-controls="kelengkapan" aria-selected="false">
                        Kelengkapan Menangkap Ikan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="butiranpemeriksaan-tab" data-bs-toggle="tab" data-bs-target="#butiranpemeriksaan" type="button" role="tab" aria-controls="butiranpemeriksaan" aria-selected="false">
                        Butiran Pemeriksaan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="semakanlpi-tab" data-bs-toggle="tab" data-bs-target="#semakanlpi" type="button" role="tab" aria-controls="semakanlpi" aria-selected="false">
                        Semakan LPI
                    </button>
                </li>
            </ul>


            <!-- Tab Content -->
            <div class="tab-content mt-3" id="laporanTabContent">

                <!-- 1.Maklumat Pemilik Tab-->
                <div class="tab-pane fade show active" id="maklumatpemilik" role="tabpanel" aria-labelledby="maklumatpemilik-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Maklumat Pemilik</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <div class="form-row">
                                <!-- No. Pendaftaran Vesel) -->
                                <div class="form-group">
                                    <label for="pendaftaran_vesel" class="form-label">No. Pendaftaran Vesel</label>
                                    <input type="text" class="form-control" id="pendaftaran_vesel" name="pendaftaran_vesel" value="{{ $registration_no->no_pendaftaran ?? 'Autofilled' }}" readonly>
                                </div>

                                <!-- Pangkalan -->
                                <div class="form-group">
                                    <label for="pangkalan" class="form-label">Pangkalan</label>
                                    <input type="text" class="form-control" id="pangkalan" name="pangkalan" value="Pangkalan" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <!-- Nama Pemilik Vesel -->
                                <div class="form-group">
                                    <label for="pemilik_vesel" class="form-label">Nama Pemilik Vesel</label>
                                    <input type="text" class="form-control" id="pemilik_vesel" name="pemilik_vesel" value="{{ $user->name ?? 'Autofilled' }}" disabled>
                                </div>

                                <!-- No. K/P / No. Pendaftaran Syarikat -->
                                <div class="form-group">
                                    <label for="no_kpPendaftaranSyarikat" class="form-label">No. K/P / No. Pendaftaran Syarikat</label>
                                    <input type="text" class="form-control" id="no_kpPendaftaranSyarikat" name="no_kpPendaftaranSyarikat" value="{{ $user->username ?? 'Autofilled' }}" disabled>
                                </div>
                            </div>



                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 2.Maklumat Vesel Tab-->
                <div class="tab-pane fade" id="maklumatvesel" role="tabpanel" aria-labelledby="maklumatvesel-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Maklumat Vesel</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-maklumat-vesel', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <!-- Paku Penanda Lebar -->
                            <h5>Paku Penanda Lebar</h5>

                            <div class="form-grid">

                                <div>Paku Penanda Lebar</div>
                                <div>
                                    <select id="paku_penanda_lebar" name="paku_penanda_lebar" class="form-select" required>
                                        <option value="">Silih Pilih</option>
                                        <option value="ada">Ada</option>
                                        <option value="tiada">Tiada</option>
                                    </select>
                                </div>

                                <div class="textarea-container">
                                    <textarea id="paku_penanda_lebar_ulasan" name="paku_penanda_lebar_ulasan" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>

                            </div>

                            <!-- Rumah Kemudi -->
                            <div class="mt-8">
                                <h5>Rumah Kemudi</h5>
                            </div>


                            <div class="form-grid">

                                <div>Dicat dengan betul</div>
                                <div>
                                    <select id="dicat_betul" name="dicat_betul" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="ya">Ya</option>
                                        <option value="tidak">Tidak</option>
                                    </select>
                                </div>

                                <div>Dicat dengan terang</div>
                                <div>
                                    <select id="dicat_terang" name="dicat_terang" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="ya">Ya</option>
                                        <option value="tidak">Tidak</option>
                                    </select>
                                </div>

                                <div>Kod Zon</div>
                                <div>
                                    <select id="dicat_terang" name="dicat_terang" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="ya">Ada</option>
                                        <option value="tidak">Tiada</option>
                                    </select>
                                </div>

                                <div>Zon</div>
                                <div>
                                    <select id="kod_zon" name="kod_zon" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="C2">C2</option>
                                        <option value="C3">C3</option>
                                        <option value="SKL">SKL</option>
                                        <option value="Zon A/B">Zon A/B</option>
                                    </select>
                                </div>

                                <div>Di atas bumbung</div>
                                <div>
                                    <select id="di_atas_bumbung" name="di_atas_bumbung" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="ada">Ada</option>
                                        <option value="tiada">Tiada</option>
                                    </select>
                                </div>

                                <div class="textarea-container">
                                    <textarea id="rumah_kemudi_ulasan" name="rumah_kemudi_ulasan" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>

                            </div>

                            <!-- Tanda Penukul Besi -->
                            <div class="mt-8">
                                <h5>Tanda Penukul Besi</h5>
                            </div>

                            <div class="form-grid">

                                <div>Tanda di Bahagian Laluan</div>
                                <div>
                                    <select id="tanda_di_bahagian_laluan" name="tanda_di_bahagian_laluan" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="ya">Ya</option>
                                        <option value="tidak">Tidak</option>
                                    </select>
                                </div>

                                <div>Huruf Kod Tanda</div>
                                <div>
                                    <input type="text" id="huruf_kod_tanda" name="huruf_kod_tanda" class="form-control" placeholder="Huruf Kod Tanda">
                                </div>

                                <div class="textarea-container">
                                    <textarea id="tanda_penukul_besi_ulasan" name="tanda_penukul_besi_ulasan" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>

                            </div>

                            <!-- No. Pendaftaran Vesel -->
                            <div class="mt-8">
                                <h5>No. Pendaftaran Vesel</h5>
                            </div>

                            <div class="form-grid">

                                <div>Ditebuk</div>
                                <div>
                                    <select class="form-select" name="ditebuk" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div>Dicat Dengan Terang</div>
                                <div>
                                    <select class="form-select" name="dicat_terang_vesel" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div class="textarea-container">
                                    <textarea name="ulasan_vesel" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>
                            </div>

                            <!-- Quick Response(QR) Code -->
                            <div class="mt-8">
                                <h5>Quick Response(QR) Code</h5>
                            </div>

                            <div class="form-grid">

                                <div>Dipasang</div>
                                <div>
                                    <select class="form-select" name="dipasang" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div>Imbasan</div>
                                <div>
                                    <select class="form-select" name="imbasan" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div class="textarea-container">
                                    <textarea name="ulasan_qr" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>
                            </div>

                            <!-- Untuk vesel pukat tunda berlesen sahaja -->
                            <div class="mt-8">
                                <h5>(Untuk vesel pukat tunda berlesen sahaja)</h5>
                            </div>

                            <div class="form-grid">

                                <div>Jalur Putih di rumah kemudi</div>
                                <div>
                                    <select class="form-select" name="jalur_putih" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div>Dicat Dengan Terang</div>
                                <div>
                                    <select class="form-select" name="dicat_terang_kemudi" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="yes">Ya</option>
                                        <option value="no">Tidak</option>
                                    </select>
                                </div>

                                <div>Bilangan <em>Net Drum</em></div>
                                <div>
                                    <input type="text" name="bilangan_net_drum" class="form-control" placeholder="Bilangan Net Drum">
                                </div>

                                <div class="textarea-container">
                                    <textarea name="ulasan_kemudi" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>
                            </div>

                            <!-- Ukuran Dimensi Vesel (UDV) -->
                            <div class="mt-8">
                                <h5>Ukuran Dimensi Vesel (UDV)</h5>
                            </div>

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Saiz</th>
                                        <th>Semasa Diperiksa</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>Panjang (m)</td>
                                        <td><input type="text" class="form-control" name="panjang" placeholder="Panjang (m)"></td>
                                    </tr>
                                    <tr>
                                        <td>Lebar (m)</td>
                                        <td><input type="text" class="form-control" name="lebar" placeholder="Lebar (m)"></td>
                                    </tr>
                                    <tr>
                                        <td>Dalam (m)</td>
                                        <td><input type="text" class="form-control" name="dalam" placeholder="Dalam (m)"></td>
                                    </tr>
                                    <tr>
                                        <td>Muatan (GRT)</td>
                                        <td><input type="text" class="form-control" name="muatan" placeholder="Muatan (GRT)"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Ukuran Geometri Vesel (UGV) -->
                            <div class="mt-8">
                                <h5>Ukuran Geometri Vesel (UGV)</h5>
                            </div>

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Saiz</th>
                                        <th>Semasa Diperiksa</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>A</td>
                                        <td><input type="text" class="form-control" name="ukuran_a" placeholder="Ukuran A"></td>
                                    </tr>
                                    <tr>
                                        <td>B</td>
                                        <td><input type="text" class="form-control" name="ukuran_b" placeholder="Ukuran B"></td>
                                    </tr>
                                    <tr>
                                        <td>C</td>
                                        <td><input type="text" class="form-control" name="ukuran_c" placeholder="Ukuran C"></td>
                                    </tr>
                                    <tr>
                                        <td>D</td>
                                        <td><input type="text" class="form-control" name="ukuran_d" placeholder="Ukuran D"></td>
                                    </tr>
                                    <tr>
                                        <td>E</td>
                                        <td><input type="text" class="form-control" name="ukuran_e" placeholder="Ukuran E"></td>
                                    </tr>
                                    <tr>
                                        <td>F</td>
                                        <td><input type="text" class="form-control" name="ukuran_f" placeholder="Ukuran F"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Gambar Vesel -->
                            <div class="mt-8">
                                <h5>Gambar Vesel</h5>
                            </div>

                            <table class="table table-bordered mt-3">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Gambar Sisi Kiri <span class="text-danger">*</span></th>
                                        <td>
                                            <input type="file" name="gambar_sisi_kiri" class="form-control" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Keseluruhan <span class="text-danger">*</span></th>
                                        <td>
                                            <input type="file" name="gambar_keseluruhan" class="form-control" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Sisi Kanan</th>
                                        <td>
                                            <input type="file" name="gambar_sisi_kanan" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Hadapan</th>
                                        <td>
                                            <input type="file" name="gambar_hadapan" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Belakang</th>
                                        <td>
                                            <input type="file" name="gambar_belakang" class="form-control">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 3.Maklumat Enjin Tab-->
                <div class="tab-pane fade" id="maklumatenjin" role="tabpanel" aria-labelledby="maklumatenjin-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Maklumat Enjin</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-maklumat-enjin', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Spesifikasi</th>
                                        <th>Semasa Diperiksa</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>Jenama</td>
                                        <td>
                                            <select name="jenama" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <!-- Add options here -->
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Model</td>
                                        <td>
                                            <input type="text" name="model" class="form-control" placeholder="Model">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Turbo</td>
                                        <td>
                                            <select name="turbo" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Kuasa Kuda (hp)</td>
                                        <td>
                                            <input type="text" name="kuasa_kuda" class="form-control" placeholder="Kuasa Kuda (hp)">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>No. Enjin</td>
                                        <td>
                                            <input type="text" name="no_enjin" class="form-control" placeholder="No. Enjin">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Penandaan Enjin Vesel (PEV)</td>
                                        <td>
                                            <select name="penandaan_pev" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Gambar Enjin -->
                            <div class="mt-8">
                                <h5 class="mt-5">Gambar Enjin</h5>
                            </div>

                            <table class="table table-bordered mt-3">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Gambar Enjin <span class="text-danger">*</span></th>
                                        <td>
                                            <input type="file" name="gambar_enjin" class="form-control" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar No. Enjin <span class="text-danger">*</span></th>
                                        <td>
                                            <input type="file" name="gambar_no_enjin" class="form-control" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Penanda Enjin Vesel (PEV)</th>
                                        <td>
                                            <input type="file" name="gambar_penanda_pev" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Turbo</th>
                                        <td>
                                            <input type="file" name="gambar_turbo" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Generator</th>
                                        <td>
                                            <input type="file" name="gambar_generator" class="form-control">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 4.Peralatan Pelayaran Tab-->
                <div class="tab-pane fade" id="alatpelayaran" role="tabpanel" aria-labelledby="alatpelayaran-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Peralatan Pelayaran</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-peralatan-pelayaran', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <div>
                                <h5>Pelayaran</h5>
                            </div>

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Alatan</th>
                                        <th>Status</th>
                                        <th>Kuantiti</th>
                                        <th>Keadaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Lampu Pelayaran (hijau/merah)</td>
                                        <td>
                                            <select name="status_lampu" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_lampu" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_lampu" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>MTU</td>
                                        <td>
                                            <select name="status_mtu" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_mtu" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_mtu" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>AIS</td>
                                        <td>
                                            <select name="status_ais" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_ais" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_ais" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>GPS</td>
                                        <td colspan="3">
                                            <select name="status_gps" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Gambar MTU/AIS</th>
                                        <td>
                                            <input type="file" name="gambar_mtu_ais" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Lampu Pelayaran</th>
                                        <td>
                                            <input type="file" name="gambar_lampu" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar QR Code</th>
                                        <td>
                                            <input type="file" name="gambar_qr" class="form-control">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 5.Peralatan Keselamatan Tab-->
                <div class="tab-pane fade" id="alatkeselamatan" role="tabpanel" aria-labelledby="alatkeselamatan-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Peralatan Keselamatan</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-peralatan-keselamatan', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <h5>Peralatan Keselamatan</h5>

                            <table class="table table-bordered mt-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>Alatan</th>
                                        <th>Status</th>
                                        <th>Kuantiti</th>
                                        <th>Keadaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Jaket keselamatan</td>
                                        <td>
                                            <select name="status_jaket" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_jaket" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_jaket" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Boya keselamatan</td>
                                        <td>
                                            <select name="status_boya" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_boya" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_boya" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Alat pemadam api</td>
                                        <td>
                                            <select name="status_alat" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_alat" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_alat" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Rakit Keselamatan</td>
                                        <td>
                                            <select name="status_rakit" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_rakit" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_rakit" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Radio Wireless</td>
                                        <td>
                                            <select name="status_radio" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kuantiti_radio" class="form-control" placeholder=""></td>
                                        <td>
                                            <select name="keadaan_radio" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="baik">Baik</option>
                                                <option value="rosak">Rosak</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Gambar Jaket Keselamatan</th>
                                        <td>
                                            <input type="file" name="gambar_jaket_keselamatan" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Alat Pemadam Api</th>
                                        <td>
                                            <input type="file" name="gambar_alat_pemadam_api" class="form-control">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 6.Kelengkapan Menangkap Ikan Tab-->
                <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Kelengkapan Menangkap Ikan</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-kelengkapan-menangkap-ikan', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <h5>Kelengkapan Menangkap Ikan</h5>

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Alatan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Echo Sounder</td>
                                        <td>
                                            <select name="echo_sounder" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Sonar</td>
                                        <td>
                                            <select name="sonar" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Net Hauler</td>
                                        <td>
                                            <select name="net_hauler" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Power Block</td>
                                        <td>
                                            <select name="power_block" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Petak Ikan</td>
                                        <td>
                                            <input type="text" name="petak_ikan" class="form-control" placeholder="Petak ikan">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>RSW</td>
                                        <td>
                                            <select name="rsw" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <option value="ada">Ada</option>
                                                <option value="tiada">Tiada</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 6.Butiran Pemeriksaan Tab-->
                <div class="tab-pane fade" id="butiranpemeriksaan" role="tabpanel" aria-labelledby="butiranpemeriksaan-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Butiran Pemeriksaan</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-butiran-pemeriksaan', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <h5>Butiran Pemeriksaan</h5>

                            <table class="table table-bordered mt-3">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Keadaan vesel</th>
                                        <td>
                                            <select name="keadaan_vesel" class="form-select">
                                                <option value="">Sila Pilih</option>
                                                <!-- Add options -->
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Asal vesel</th>
                                        <td>
                                            <select name="asal_vesel" class="form-select">
                                                <option value="">Sila Pilih</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Jenis kulit</th>
                                        <td>
                                            <select name="jenis_kulit" class="form-select">
                                                <option value="">Sila Pilih</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Vesel (jenis vesel)</th>
                                        <td>
                                            <select name="jenis_vesel" class="form-select">
                                                <option value="">Sila Pilih</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tarikh pemeriksaan</th>
                                        <td>
                                            <input type="date" name="tarikh_pemeriksaan" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Lokasi</th>
                                        <td>
                                            <input type="text" name="lokasi" class="form-control" placeholder="Lokasi">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Borang kehadiran</th>
                                        <td>
                                            <input type="file" name="borang_kehadiran" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Vesel Semasa Pemeriksaan</th>
                                        <td>
                                            <input type="file" name="gambar_vesel_semak" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gambar Pemeriksa dan Pemilik</th>
                                        <td>
                                            <input type="file" name="gambar_pemeriksa_pemilik" class="form-control">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- 8.Semakan LPI Tab-->
                <div class="tab-pane fade" id="semakanlpi" role="tabpanel" aria-labelledby="semakanlpi-tab">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Semakan LPI</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('mppi-vessel-application-veselzonab.lpi-review.save-semakan-lpi', $application->id) }}" enctype="multipart/form-data">
                                @csrf

                            <h5>Semakan LPI</h5>

                            <div class="form-grid">
                                <div>Status Semakan</div>
                                <div>
                                    <select name="review_status" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="1">Lulus</option>
                                        <option value="0">Tidak Lulus</option>
                                    </select>
                                </div>

                                <div>Ulasan</div>
                                <div>
                                    <textarea name="ulasan" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                                </div>

                                <div>Semakan Dokumen</div>
                                <div>
                                    <textarea name="semakan_dokumen" class="form-control" rows="3" placeholder="Semakan dokumen..."></textarea>
                                </div>

                                <div>Semakan Fizikal</div>
                                <div>
                                    <textarea name="semakan_fizikal" class="form-control" rows="3" placeholder="Semakan fizikal..."></textarea>
                                </div>

                                <div>Semakan Keselamatan</div>
                                <div>
                                    <textarea name="semakan_keselamatan" class="form-control" rows="3" placeholder="Semakan keselamatan..."></textarea>
                                </div>

                                <div>Semakan Peralatan</div>
                                <div>
                                    <textarea name="semakan_peralatan" class="form-control" rows="3" placeholder="Semakan peralatan..."></textarea>
                                </div>

                                <div>Semakan Kelengkapan</div>
                                <div>
                                    <textarea name="semakan_kelengkapan" class="form-control" rows="3" placeholder="Semakan kelengkapan..."></textarea>
                                </div>

                                <div>Semakan Butiran</div>
                                <div>
                                    <textarea name="semakan_butiran" class="form-control" rows="3" placeholder="Semakan butiran..."></textarea>
                                </div>

                                <div>Keputusan Semakan</div>
                                <div>
                                    <select name="keputusan_semakan" class="form-select" required>
                                        <option value="">Sila Pilih</option>
                                        <option value="lulus">Lulus</option>
                                        <option value="tidak_lulus">Tidak Lulus</option>
                                        <option value="perlu_tambah_baik">Perlu Tambah Baik</option>
                                    </select>
                                </div>

                                <div>Cadangan Tindakan</div>
                                <div>
                                    <textarea name="cadangan_tindakan" class="form-control" rows="3" placeholder="Cadangan tindakan..."></textarea>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-5">
                                <button type="submit" class="btn btn-custom" name="save_button">Simpan</button>
                                <button type="submit" class="btn btn-primary" name="submit_button">Hantar</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>


@push('scripts')
<script>
// Function to save tab data via AJAX
function saveTabData(url, formData, callback) {
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Berjaya!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                if (callback) callback();
            } else {
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Ralat!',
                    text: response.message || 'Ralat semasa menyimpan data'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Ralat!',
                text: 'Ralat semasa menyimpan data'
            });
        }
    });
}

// Save Maklumat Vesel (Tab 2)
$('#maklumatvesel').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-maklumat-vesel", $application->id) }}', formData);
});

// Save Maklumat Enjin (Tab 3)
$('#maklumatenjin').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-maklumat-enjin", $application->id) }}', formData);
});

// Save Peralatan Pelayaran (Tab 4)
$('#alatpelayaran').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-peralatan-pelayaran", $application->id) }}', formData);
});

// Save Peralatan Keselamatan (Tab 5)
$('#alatkeselamatan').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-peralatan-keselamatan", $application->id) }}', formData);
});

// Save Kelengkapan Menangkap Ikan (Tab 6)
$('#kelengkapan').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-kelengkapan-menangkap-ikan", $application->id) }}', formData);
});

// Save Butiran Pemeriksaan (Tab 7)
$('#butiranpemeriksaan').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-butiran-pemeriksaan", $application->id) }}', formData);
});

// Save Semakan LPI (Tab 8)
$('#semakanlpi').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    saveTabData('{{ route("mppi-vessel-application-veselzonab.lpi-review.save-semakan-lpi", $application->id) }}', formData);
});

// Handle save button clicks for each tab
$('button[name="save_button"]').on('click', function(e) {
    e.preventDefault();
    var activeTab = $('.tab-pane.active');
    var formData = new FormData(activeTab.find('form')[0]);
    
    // Determine which tab is active and call appropriate save function
    var tabId = activeTab.attr('id');
    var saveUrl = '';
    
    switch(tabId) {
        case 'maklumatvesel':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-maklumat-vesel", $application->id) }}';
            break;
        case 'maklumatenjin':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-maklumat-enjin", $application->id) }}';
            break;
        case 'alatpelayaran':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-peralatan-pelayaran", $application->id) }}';
            break;
        case 'alatkeselamatan':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-peralatan-keselamatan", $application->id) }}';
            break;
        case 'kelengkapan':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-kelengkapan-menangkap-ikan", $application->id) }}';
            break;
        case 'butiranpemeriksaan':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-butiran-pemeriksaan", $application->id) }}';
            break;
        case 'semakanlpi':
            saveUrl = '{{ route("mppi-vessel-application-veselzonab.lpi-review.save-semakan-lpi", $application->id) }}';
            break;
        default:
            // For maklumatpemilik tab, use the existing save functionality
            $('#saveForm').submit();
            return;
    }
    
    if (saveUrl) {
        saveTabData(saveUrl, formData);
    }
});

// Handle submit button clicks
$('button[name="submit_button"]').on('click', function(e) {
    e.preventDefault();
    var activeTab = $('.tab-pane.active');
    var tabId = activeTab.attr('id');
    
    // For now, just submit the main form
    // You can add validation here if needed
    $('form[action*="submit"]').submit();
});

// Initialize tooltips and other Bootstrap components
$(document).ready(function() {
    // Enable tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add loading state to buttons
    $('button[type="submit"]').on('click', function() {
        var $btn = $(this);
        var originalText = $btn.text();
        $btn.prop('disabled', true).text('Menyimpan...');
        
        // Re-enable after a delay (in case of errors)
        setTimeout(function() {
            $btn.prop('disabled', false).text(originalText);
        }, 5000);
    });
});
</script>
@endpush
