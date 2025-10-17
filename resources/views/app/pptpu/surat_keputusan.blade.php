<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Surat Keputusan</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
            font-size: 10pt;
        }
        .letter-header {
            margin-bottom: 20px;
        }
        .letter-body {
            margin-top: 20px;
        }
        .letter-body table {
            margin-left: auto;
            margin-right: auto;
        }
        #last_footer {
            margin-left: auto;
            margin-right: auto;
        }
        .letter-title {
            font-weight: bold;
            text-transform: uppercase;
            margin: 20px 0;
        }
        .letter-footer {
            margin-top: 40px;
        }
        .watermark {
            text-align: center;
            font-weight: bold;
            color: #999;
            opacity: 0.6;
            margin-top: 10px;
        }
        .signature {
            margin-top: 30px;
            font-weight: bold;
        }
        
    </style>
</head>
<body onload="window.print()">
    <div class="container my-5">
        <!-- Header -->
        <div class="row letter-header">
            <div class="col-6">
            <p class="mb-0 fw-bold">{{ $application->user_name ?? '-' }}</p>
            <p class="mb-0">{{ $application->address1 ?? '-' }}, {{ $application->address2 ?? '-' }}, {{ $application->address3 ?? '-' }}, {{ $application->poskod ?? '-' }}</p>
            <p class="mb-0">{{ $application->district_name ?? '-' }}, {{ $application->state_name ?? '-' }}</p>
            </div>
            <div class="col-6 text-end">
            <p class="mb-0">Ruj.Kami : {{ $application->no_rujukan ?? '-' }}</p>
            <p class="mb-0">Tarikh : {{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('d M Y') : '-' }}</p>
            </div>
        </div>

        <!-- Greeting -->
        <p>Tuan,</p>

        <!-- Title -->
        <p class="letter-title">
            @if($application->rayuan_at)
                Rayuan Permohonan Tukar Peralatan Menangkap Ikan Utama (@if($application->jenis_peralatan == 1) Tradisi @elseif($application->jenis_peralatan == 2) Moden @else - @endif)
            @else
                Permohonan Tukar Peralatan Menangkap Ikan Utama (@if($application->jenis_peralatan == 1) Tradisi @elseif($application->jenis_peralatan == 2) Moden @else - @endif)
            @endif
        </p>

        <!-- Body -->
        <div class="letter-body">
            <p>Dengan hormatnya perkara di atas adalah dirujuk.</p>
            <p>1. Keputusan permohonan adalah seperti berikut :-</p>

            <div class="d-flex justify-content-center">
                <table class="table table-borderless w-75">
                    <tbody>
                        <tr>
                            <td>1.1 No. Permohonan</td>
                            <td>: T0{{$application->id}}</td>
                        </tr>
                        <tr>
                            <td>1.2 No. Kad Pendaftaran Nelayan</td>
                            <td>: Tidak berkenaan</td>
                        </tr>
                        <tr>
                            <td>1.3 No Tetap Vesel</td>
                            <td>: {{ $application->vessel_no ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>1.4 Keputusan</td>
                            <td>: <span class="fw-bold">
                                @php
                                    if ($application->status_permohonan == 5) {
                                        echo 'LULUS';
                                    } elseif ($application->status_permohonan == 14) {
                                        echo 'LULUS RAYUAN';
                                    } elseif ($application->status_permohonan == 15) {
                                        echo 'RAYUAN TIDAK LULUS';
                                    } else {
                                        echo 'TIDAK LULUS';
                                    }
                                @endphp
                            </span></td>
                        </tr>
                        <tr>
                            <td>1.5 Syarat Kelulusan (jika ada)</td>
                            <td>: Sila rujuk pada lampiran yang disertakan.</td>
                        </tr>
                        <tr>
                            <td>1.6</td>
                            <td>: Sila hubungi Pejabat Perikanan Daerah untuk tindakan selanjutnya.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="letter-footer">
            <p>Sekian, terima kasih.</p>
            <p>Saya yang menurut perintah,</p>

            <div class="signature">
            ( Nama Pegawai )<br>
            PENGARAH PERIKANAN NEGERI<br>
            Negeri
            </div>

            <p class="mt-4">s.k.<br>
            KDP - makluman dan tindakan
            </p>

            
        </div>

        <div class="row text-center mt-5">
            <p class="note">Surat ini cetakan komputer dan tidak perlu ditandatangani</p>
            <p class="watermark">PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
        </div>

        <!-- Lampiran Page -->
        <div class="container my-2">
        <div class="row">
            <div class="col-8">
            <h6 class="fw-bold">LAMPIRAN</h6>
            </div>
            <div class="col-4 text-end">
            <p class="mb-0">Ruj.Kami : {{ $application->no_rujukan ?? '-' }}</p>
            <p class="mb-0">Tarikh : {{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('d M Y') : '-' }}</p>
            </div>
        </div>

        <div class="mt-4">
            <p><strong>1. Syarat-syarat kelulusan</strong></p>
            <ol class="mt-2">
            <li>Kelulusan ini sah untuk tempoh satu (1) bulan dari tarikh surat ini dikeluarkan dan selepas tempoh tersebut kelulusan ini terbatal dengan sendirinya.</li>
            <li>Menyediakan dua (2) keping gambar pemegang lesen berukuran kad pengenalan.</li>
            <li>Menyediakan dua (2) keping gambar vesel berukuran 3 R.</li>
            <li>Fi lesen dijelaskan.</li>
            <li>Mematuhi semua syarat kelulusan yang ditetapkan. Sebarang kegagalan untuk mematuhi syarat-syarat yang dikenakan akan membolehkan Jabatan menarik balik kelulusan yang dikeluarkan. Jabatan tidak akan bertanggungjawab ke atas sebarang masalah yang dihadapi.</li>
            </ol>
        </div>
        </div>

    </div>
    
</body>
</html>