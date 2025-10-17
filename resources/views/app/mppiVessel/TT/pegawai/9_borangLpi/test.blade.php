@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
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
                        <h3 class="mb-0">Laporan LPI 1B/95</h3>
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

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Borang Laporan LPI</h4>
                </div>

                <div class="card-body">

                    <!-- Tab headers -->
                    <ul class="nav nav-tabs" id="LPITab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <span class="nav-link active" id="maklumatpemilik-tab" data-bs-target="#maklumatpemilik"
                                type="button" aria-controls="maklumatpemilik" aria-selected="true">
                                Maklumat Pemilik
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="maklumatveselLPI-tab" data-bs-target="#maklumatveselLPI"
                                type="button" aria-controls="maklumatveselLPI" aria-selected="false">
                                Maklumat Vesel
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="maklumatenjin-tab" data-bs-target="#maklumatenjin" type="button"
                                aria-controls="maklumatenjin" aria-selected="false">
                                Maklumat Enjin
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="alatpelayaran-tab" data-bs-target="#alatpelayaran" type="button"
                                aria-controls="alatpelayaran" aria-selected="false">
                                Peralatan Pelayaran
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="alatkeselamatan-tab" data-bs-target="#alatkeselamatan"
                                type="button" aria-controls="alatkeselamatan" aria-selected="false">
                                Peralatan Keselamatan
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="kelengkapan-tab" data-bs-target="#kelengkapan" type="button"
                                aria-controls="kelengkapan" aria-selected="false">
                                Kelengkapan Menangkap Ikan
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="butiranpemeriksaan-tab" data-bs-target="#butiranpemeriksaan"
                                type="button" aria-controls="butiranpemeriksaan" aria-selected="false">
                                Butiran Pemeriksaan
                            </span>
                        </li>
                    </ul>


                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="LPITabContent">

                        <!-- 1.Maklumat Pemilik Tab-->
                        <div class="tab-pane fade show active" id="maklumatpemilik" role="tabpanel"
                            aria-labelledby="maklumatpemilik-tab">

                            <div class="card-body">

                                <div class="form-row">
                                    <!-- No. Pendaftaran Vesel) -->
                                    <div class="form-group">
                                        <label for="pendaftaran_vesel" class="form-label">No. Pendaftaran
                                            Vesel</label>
                                        <input type="text" class="form-control" id="pendaftaran_vesel"
                                            name="pendaftaran_vesel" value="No. Pendaftaran Vesel" readonly>
                                    </div>

                                    <!-- Pangkalan -->
                                    <div class="form-group">
                                        <label for="pangkalan" class="form-label">Pangkalan</label>
                                        <input type="text" class="form-control" id="pangkalan" name="pangkalan"
                                            value="Pangkalan" readonly>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <!-- Nama Pemilik Vesel -->
                                    <div class="form-group">
                                        <label for="pemilik_vesel" class="form-label">Nama Pemilik Vesel</label>
                                        <input type="text" class="form-control" id="pemilik_vesel" name="pemilik_vesel"
                                            value="Nama Pemilik Vesel" readonly>
                                    </div>

                                    <!-- No. K/P / No. Pendaftaran Syarikat -->
                                    <div class="form-group">
                                        <label for="no_kpPendaftaranSyarikat" class="form-label">No. K/P / No.
                                            Pendaftaran
                                            Syarikat</label>
                                        <input type="text" class="form-control" id="no_kpPendaftaranSyarikat"
                                            name="no_kpPendaftaranSyarikat" value="No. K/P / No. Pendaftaran Syarikat"
                                            readonly>
                                    </div>
                                </div>

                                <!-- Button to go to next tab -->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn1">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>


                        <!-- 2.Maklumat Vesel Tab-->
                        <div class="tab-pane fade" id="maklumatveselLPI" role="tabpanel"
                            aria-labelledby="maklumatvesel-tab">

                            <div class="card-body">

                                <!-- Paku Penanda Lebar -->
                                <h5>1. Paku Penanda Lebar</h5>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Paku Penanda Lebar</td>
                                            <td>
                                                <select id="paku_penanda_lebar" name="paku_penanda_lebar"
                                                    class="form-select" required>
                                                    <option value="">Silih Pilih</option>
                                                    <option value="ada">Ada</option>
                                                    <option value="tiada">Tiada</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea id="paku_penanda_lebar_ulasan"
                                                    name="paku_penanda_lebar_ulasan" class="form-control" rows="3"
                                                    placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Rumah Kemudi -->
                                <div class="mt-8">
                                    <h5>2. Rumah Kemudi</h5>
                                </div>


                                <table class="table table-bordered mt-3">
                                    <tbody>

                                        <tr>
                                            <td style="width: 23%;">Dicat dengan betul <span
                                                    class="text-danger">*</span></td>
                                            <td>
                                                <select id="dicat_betul" name="dicat_betul" class="form-select"
                                                    required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat dengan terang <span
                                                    class="text-danger">*</span></td>
                                            <td>
                                                <select id="dicat_terang" name="dicat_terang" class="form-select"
                                                    required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Kod Zon <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <select id="kod_zon" name="kod_zon" class="form-select" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="A">Ada</option>
                                                    <option value="B">Tiada</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Huruf Kod Zon <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <select id="kod_zon" name="kod_zon" class="form-select" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="A">A</option>
                                                    <option value="B">B</option>
                                                    <option value="C">C</option>
                                                    <option value="C2">C2</option>
                                                    <option value="C3">C3</option>
                                                    <option value="SKL">S</option>
                                                    <option value="P">P</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Di atas bumbung <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <select id="di_atas_bumbung" name="di_atas_bumbung" class="form-select"
                                                    required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ada">Ada</option>
                                                    <option value="tiada">Tiada</option>
                                                </select>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea id="rumah_kemudi_ulasan" name="rumah_kemudi_ulasan"
                                                    class="form-control" placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>


                                <!-- Tanda Penukul Besi -->
                                <div class="mt-8">
                                    <h5>3. Tanda Penukul Besi</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Tanda di Bahagian Laluan <span
                                                    class="text-danger">*</span></td>
                                            <td>
                                                <select id="tanda_di_bahagian_laluan" name="tanda_di_bahagian_laluan"
                                                    class="form-select" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Huruf Kod Tanda <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <input type="text" id="huruf_kod_tanda" name="huruf_kod_tanda"
                                                    class="form-control" placeholder="Huruf Kod Tanda">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea id="tanda_penukul_besi_ulasan"
                                                    name="tanda_penukul_besi_ulasan" class="form-control" rows="3"
                                                    placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- No. Pendaftaran Vesel -->
                                <div class="mt-8">
                                    <h5>4. No. Pendaftaran Vesel</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Ditebuk <span class="text-danger">*</span></td>
                                            <td>
                                                <select class="form-select" name="ditebuk" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat Dengan Terang <span
                                                    class="text-danger">*</span></td>
                                            <td>
                                                <select class="form-select" name="dicat_terang_vesel" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea name="ulasan_vesel" class="form-control" rows="3"
                                                    placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Quick Response (QR) Code -->
                                <div class="mt-8">
                                    <h5>5. Quick Response(QR) Code</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Dipasang</td>
                                            <td>
                                                <select class="form-select" name="dipasang" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Imbasan</td>
                                            <td>
                                                <select class="form-select" name="imbasan" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="berfungsi">Berfungsi</option>
                                                    <option value="tidakberfungsi">Tidak Berfungsi</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea name="ulasan_qr" class="form-control" rows="3"
                                                    placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Untuk vesel pukat tunda berlesen sahaja -->
                                <div class="mt-8">
                                    <h5>6. (Untuk vesel pukat tunda berlesen sahaja)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Jalur Putih di rumah kemudi</td>
                                            <td>
                                                <select class="form-select" name="jalur_putih" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat Dengan Terang</td>
                                            <td>
                                                <select class="form-select" name="dicat_terang_kemudi" required>
                                                    <option value="">Sila Pilih</option>
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Bilangan <em>Net Drum</em></td>
                                            <td>
                                                <input type="text" name="bilangan_net_drum" class="form-control"
                                                    placeholder="Bilangan Net Drum">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <textarea name="ulasan_kemudi" class="form-control" rows="3"
                                                    placeholder="Ulasan..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Ukuran Dimensi Vesel (UDV) -->
                                <div class="mt-8">
                                    <h5>7. Ukuran Dimensi Vesel (UDV)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Saiz</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td> Panjang (m)<span class="text-danger">*</span></td>
                                            <td><input type="text" class="form-control" name="panjang"
                                                    placeholder="Panjang (m)"></td>
                                        </tr>
                                        <tr>
                                            <td> Lebar (m)<span class="text-danger">*</span> </td>
                                            <td><input type="text" class="form-control" name="lebar"
                                                    placeholder="Lebar (m)">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Dalam (m)<span class="text-danger">*</span> </td>
                                            <td><input type="text" class="form-control" name="dalam"
                                                    placeholder="Dalam (m)">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Muatan (GRT)<span class="text-danger">*</span> </td>
                                            <td><input type="text" class="form-control" name="muatan"
                                                    placeholder="Muatan (GRT)"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Ukuran Geometri Vesel (UGV) -->
                                <div class="mt-8">
                                    <h5>8. Ukuran Geometri Vesel (UGV)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Saiz</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td> A </td>
                                            <td><input type="text" class="form-control" name="ukuran_a"
                                                    placeholder="Ukuran A">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> B </td>
                                            <td><input type="text" class="form-control" name="ukuran_b"
                                                    placeholder="Ukuran B">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> C </td>
                                            <td><input type="text" class="form-control" name="ukuran_c"
                                                    placeholder="Ukuran C">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> D </td>
                                            <td><input type="text" class="form-control" name="ukuran_d"
                                                    placeholder="Ukuran D">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> E </td>
                                            <td><input type="text" class="form-control" name="ukuran_e"
                                                    placeholder="Ukuran E">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> F </td>
                                            <td><input type="text" class="form-control" name="ukuran_f"
                                                    placeholder="Ukuran F">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Gambar Vesel -->
                                <div class="mt-8">
                                    <h5>9. Gambar Vesel</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar Sisi Kiri<span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <input type="file" name="gambar_sisi_kiri" class="form-control"
                                                    required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Sisi Kanan<span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <input type="file" name="gambar_sisi_kanan" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Hadapan</td>
                                            <td>
                                                <input type="file" name="gambar_hadapan" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Belakang</td>
                                            <td>
                                                <input type="file" name="gambar_belakang" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Keseluruhan</td>
                                            <td>
                                                <input type="file" name="gambar_keseluruhan" class="form-control"
                                                    required>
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

                            </div>
                        </div>

                        <!-- 3.Maklumat Enjin Tab-->
                        <div class="tab-pane fade" id="maklumatenjin" role="tabpanel"
                            aria-labelledby="maklumatenjin-tab">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Spesifikasi</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td> Jenama<span class="text-danger">*</span> </td>
                                            <td>
                                                <select name="jenama" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="jenama_Cummins">CUMMINS</option>
                                                    <option value="jenama_Nissan">NISSAN</option>
                                                    <option value="jenama_Hino">HINO</option>
                                                    <option value="jenama_Mitsubishi">MITSUBISHI</option>
                                                    <option value="jenama_Weichai">WEICHAI</option>
                                                    <option value="jenama_Yanmar">YANMAR</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Model<span class="text-danger">*</span> </td>
                                            <td>
                                                <input type="text" name="model" class="form-control"
                                                    placeholder="Model">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Turbo<span class="text-danger">*</span> </td>
                                            <td>
                                                <select name="turbo" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ada">Ada</option>
                                                    <option value="tiada">Tiada</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
                                            <td>
                                                <input type="text" name="kuasa_kuda" class="form-control"
                                                    placeholder="Kuasa Kuda (hp)">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> No. Enjin<span class="text-danger">*</span> </td>
                                            <td>
                                                <input type="text" name="no_enjin" class="form-control"
                                                    placeholder="No. Enjin">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Penandaan Enjin Vesel (PEV) </td>
                                            <td>
                                                <select name="penandaan_pev" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ada">Ada</option>
                                                    <option value="tiada">Tiada</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> No. PEV<span class="text-danger">*</span> </td>
                                            <td>
                                                <input type="text" name="no_enjin" class="form-control"
                                                    placeholder="No. PEV">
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
                                            <td style="width: 23%;">Gambar Enjin <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <input type="file" name="gambar_enjin" class="form-control" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <input type="file" name="gambar_no_enjin" class="form-control" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
                                            <td>
                                                <input type="file" name="gambar_penanda_pev" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Turbo</td>
                                            <td>
                                                <input type="file" name="gambar_turbo" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Generator</td>
                                            <td>
                                                <input type="file" name="gambar_generator" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn2">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn3">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <!-- 4.Peralatan Pelayaran Tab-->
                        <div class="tab-pane fade" id="alatpelayaran" role="tabpanel"
                            aria-labelledby="alatpelayaran-tab">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 8.95%;">Alatan</td>
                                            <td style="width: 10%;">Status</td>
                                            <td style="width: 10%;">Kuantiti</td>
                                            <td style="width: 10%;">Keadaan</td>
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
                                            <td><input type="number" name="kuantiti_lampu" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_mtu" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_ais" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td>
                                                <select name="status_gps" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="ada">Ada</option>
                                                    <option value="tiada">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="kuantiti_gps" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="keadaan_gps" class="form-select">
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
                                            <td style="width: 23%;">Gambar MTU/AIS</td>
                                            <td>
                                                <input type="file" name="gambar_mtu_ais" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                                            <td>
                                                <input type="file" name="gambar_lampu" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar QR Code</td>
                                            <td>
                                                <input type="file" name="gambar_qr" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn3">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn4">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <!-- 5.Peralatan Keselamatan Tab-->
                        <div class="tab-pane fade" id="alatkeselamatan" role="tabpanel"
                            aria-labelledby="alatkeselamatan-tab">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 8.95%;">Alatan</td>
                                            <td style="width: 10%;">Status</td>
                                            <td style="width: 10%;">Kuantiti</td>
                                            <td style="width: 10%;">Keadaan</td>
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
                                            <td><input type="number" name="kuantiti_jaket" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_boya" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_alat" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_rakit" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td><input type="number" name="kuantiti_radio" class="form-control"
                                                    placeholder="">
                                            </td>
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
                                            <td style="width: 23%;">Gambar Jaket Keselamatan</td>
                                            <td>
                                                <input type="file" name="gambar_jaket_keselamatan" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Alat Pemadam Api</td>
                                            <td>
                                                <input type="file" name="gambar_alat_pemadam_api" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn4">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn5">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <!-- 6.Kelengkapan Menangkap Ikan Tab-->
                        <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Alatan</td>
                                            <td>Status</td>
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
                                            <td>Bilangan Petak Ikan</td>
                                            <td>
                                                <input type="text" name="petak_ikan" class="form-control"
                                                    placeholder="Bilangan Petak Ikan">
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

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn5">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="button" class="btn btn-primary" id="seterusnyaBtn6">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <!-- 6.Butiran Pemeriksaan Tab-->
                        <div class="tab-pane fade" id="butiranpemeriksaan" role="tabpanel"
                            aria-labelledby="butiranpemeriksaan-tab">

                            <div class="card-body">

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">Keadaan vesel</td>
                                            <td>
                                                <select name="keadaan_vesel" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="baik">Baik</option>
                                                    <option value="sederhana">Sederhana</option>
                                                    <option value="buruk">Buruk</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Ketulienan Vesel</td>
                                            <td>
                                                <select name="ketulinan_vesel" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="asal">Asal</option>
                                                    <option value="bukanasal">Bukan Asal</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Jenis kulit</td>
                                            <td>
                                                <select name="jenis_kulit" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="kayu">Kayu</option>
                                                    <option value="keluli">Keluli</option>
                                                    <option value="gentiankaca">Gentian Kaca</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Status Kulit</td>
                                            <td>
                                                <select name="jenis_vesel" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="binabarutempatan">Bina Baru Tempatan</option>
                                                    <option value="binabaruluar">Bina Baru Luar Negara</option>
                                                    <option value="terpakaitempatan">Terpakai Temapatan</option>
                                                    <option value="terpakailuar">Terpakai Luar Negara</option>

                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Tarikh pemeriksaan</td>
                                            <td>
                                                <input type="date" name="tarikh_pemeriksaan" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Lokasi Pemeriksaan Vesel</td>
                                            <td>
                                                <input type="text" name="lokasi" class="form-control"
                                                    placeholder="Lokasi Pemeriksaan">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Borang kehadiran</td>
                                            <td>
                                                <input type="file" name="borang_kehadiran" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                                            <td>
                                                <input type="file" name="gambar_vesel_semak" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Gambar Pemeriksa dan Pemilik</td>
                                            <td>
                                                <input type="file" name="gambar_pemeriksa_pemilik" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-center gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn6">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-custom">
                                        <i class="fa fa-save"></i> Simpan</button>
                                    <button type="submit" class="btn btn-success"> <i class="fa fa-paper-plane"></i>
                                        Hantar</button>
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
    // Event listener for Seterusnya button to go to Maklumat Vesel tab
    document.getElementById('seterusnyaBtn1').addEventListener('click', function() {
        var maklumatVeselTab = new bootstrap.Tab(document.getElementById('maklumatveselLPI-tab'));
        maklumatVeselTab.show(); // Switch to the Maklumat Vesel tab
    });

    // Event listener for Kembali button to go back to Maklumat Pemilik tab
    document.getElementById('kembaliBtn1').addEventListener('click', function() {
        var maklumatPemilikTab = new bootstrap.Tab(document.getElementById('maklumatpemilik-tab'));
        maklumatPemilikTab.show(); // Switch back to Maklumat Pemilik tab
    });

    // Event listener for Seterusnya button to go to Maklumat Enjin tab
    document.getElementById('seterusnyaBtn2').addEventListener('click', function() {
        var maklumatEnjinTab = new bootstrap.Tab(document.getElementById('maklumatenjin-tab'));
        maklumatEnjinTab.show(); // Switch to the Maklumat Enjin tab
    });

    // Event listener for Kembali button to go back to Maklumat Vesel tab
    document.getElementById('kembaliBtn2').addEventListener('click', function() {
        var maklumatVeselTab = new bootstrap.Tab(document.getElementById('maklumatveselLPI-tab'));
        maklumatVeselTab.show(); // Switch back to Maklumat Vesel tab
    });

    // Event listener for Seterusnya button to go to Peralatan Pelayaran tab
    document.getElementById('seterusnyaBtn3').addEventListener('click', function() {
        var peralatanPelayaranTab = new bootstrap.Tab(document.getElementById('alatpelayaran-tab'));
        peralatanPelayaranTab.show(); // Switch to the Peralatan Pelayaran tab
    });

    // Event listener for Kembali button to go back to Maklumat Enjin tab
    document.getElementById('kembaliBtn3').addEventListener('click', function() {
        var maklumatEnjinTab = new bootstrap.Tab(document.getElementById('maklumatenjin-tab'));
        maklumatEnjinTab.show(); // Switch back to Maklumat Enjin tab
    });

    // Event listener for Seterusnya button to go to Peralatan Keselamatan tab
    document.getElementById('seterusnyaBtn4').addEventListener('click', function() {
        var peralatanKeselamatanTab = new bootstrap.Tab(document.getElementById('alatkeselamatan-tab'));
        peralatanKeselamatanTab.show(); // Switch to the Peralatan Keselamatan tab
    });

    // Event listener for Kembali button to go back to Peralatan Pelayaran tab
    document.getElementById('kembaliBtn4').addEventListener('click', function() {
        var peralatanPelayaranTab = new bootstrap.Tab(document.getElementById('alatpelayaran-tab'));
        peralatanPelayaranTab.show(); // Switch back to Peralatan Pelayaran tab
    });

    // Event listener for Seterusnya button to go to Kelengkapan Menangkap Ikan tab
    document.getElementById('seterusnyaBtn5').addEventListener('click', function() {
        var kelengkapanTab = new bootstrap.Tab(document.getElementById('kelengkapan-tab'));
        kelengkapanTab.show(); // Switch to the Kelengkapan Menangkap Ikan tab
    });

    // Event listener for Kembali button to go back to Peralatan Keselamatan tab
    document.getElementById('kembaliBtn5').addEventListener('click', function() {
        var peralatanKeselamatanTab = new bootstrap.Tab(document.getElementById('alatkeselamatan-tab'));
        peralatanKeselamatanTab.show(); // Switch back to Peralatan Keselamatan tab
    });

    // Event listener for Seterusnya button to go to Butiran Pemeriksaan tab
    document.getElementById('seterusnyaBtn6').addEventListener('click', function() {
        var butiranPemeriksaanTab = new bootstrap.Tab(document.getElementById('butiranpemeriksaan-tab'));
        butiranPemeriksaanTab.show(); // Switch to the Butiran Pemeriksaan tab
    });

    // Event listener for Kembali button to go back to Kelengkapan Menangkap Ikan tab
    document.getElementById('kembaliBtn6').addEventListener('click', function() {
        var kelengkapanTab = new bootstrap.Tab(document.getElementById('kelengkapan-tab'));
        kelengkapanTab.show(); // Switch back to Kelengkapan Menangkap Ikan tab
    });
</script>
@endpush
