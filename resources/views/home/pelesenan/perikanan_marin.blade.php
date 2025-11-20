@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .row > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body ul {
            flex: 1;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>KELULUSAN PEROLEHAN VESEL</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Perolehan Vesel C2</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel C3</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel MPPI</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel Angkut</a></li>
                                    <li><a href="#">Permohonan Lesen Sampan</a></li>
                                    <li><a href="#">Lain-Lain Permohonan Perolehan Vesel</a></li>
                                    <li><a href="#">Permohonan Lanjutan Tempoh Sah Kelulusan Perolehan</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>PENDAFTARAN PELESENAN VESEL</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Zon A</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Zon B</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Zon C</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Zon C2</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Zon C3</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel MPPI</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Angkut</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Sampan</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Khas</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-12"></div>

                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>AKTIVITI PELESENAN</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Vesel</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Sampan</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Tamat Tempoh Lebih Daripada 1 Tahun</a></li>
                                    <li><a href="#">Permohonan Ganti Kulit</a></li>
                                    <li><a href="#">Permohonan Pembatalan Lesen Vesel</a></li>
                                    <li><a href="#">Permohonan Penggantian Lesen / Geran</a></li>
                                    <li><a href="#">Permohonan Tukar No. Pendaftaran Vesel</a></li>
                                    <li><a href="#">Permohonan Pembantu Taikong</a></li>
                                    <li><a href="#">Permohonan Tukar Tinplate</a></li>
                                    <li><a href="#">Laporan Vesel Tidak Beroperasi</a></li>
                                    <li><a href="#">Permohonan Lesen Pukat Tunda Musim Tengkujuh</a></li>
                                    <li><a href="#">Permohonan Pelupusan Vesel</a></li>
                                    <li><a href="#">Permohonan Geran Vesel</a></li>
                                    <li><a href="#">Permohonan Pindah Pangkalan Tetap</a></li>
                                    <li><a href="#">Permohonan Pindah Pangkalan Sementara</a></li>
                                    <li><a href="#">Permohonan Pangkalan Tambahan C3</a></li>
                                    <li><a href="#">Permohonan Lesen Peralatan Tambahan</a></li>
                                    <li><a href="{{ route('tukar_zon.permohonan.index') }}">Permohonan Tukar Zon</a></li>
                                    <li><a href="#">Permohonan Ubahsuai Muatan Vesel</a></li>
                                    <li><a href="#">Permohonan Tukar Peralatan Utama</a></li>
                                    <li><a href="#">Permohonan Ganti Enjin Vesel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>KRU</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Pendaftaran Nelayan</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Kad Pendaftaran Nelayan</a></li>
                                    <li><a href="#">Permohonan Gantian Kad Pendaftaran Nelayan</a></li>
                                    <li><a href="#">Permohonan Pembatalan Pendaftaran Nelayan</a></li>
                                    <li><a href="#">Permohonan Kebenaran Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="#">Permohonan Kelulusan Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="#">Permohonan Pembatalan Penggunaan Kru Bukan Warganegara</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-12"></div>

                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>SIJIL LALUAN PELAYARAN</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Sijil Laluan Pelayaran Domestik</a></li>
                                    <li><a href="#">Permohonan Sijil Laluan Pelayaran Luar Negara</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>MAKLUMAT SOKONGAN</b></label>
                                <ul>
                                    <li><a href="#">Pengiraan Mata Kesalahan</a></li>
                                    <li><a href="#">Surat Tunjuk Sebab</a></li>
                                    <li><a href="#">Sijil PANTAS</a></li>
                                    <li><a href="#">Pengurusan Stok SSD</a></li>
                                    <li><a href="#">Status Stok Semasa</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('pelesenan2.index') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Pelesenan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
