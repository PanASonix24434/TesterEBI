<!DOCTYPE html>
<html>
<head>
    <style>
        @page {

        
        }
        body { 
            font-family: Arial; 
            font-size: 18px;
            margin-bottom: 20mm;
        }

        .content{
            font-size:16px;
            margin-left: 50px;
            margin-right:50px;
            margin-top:10px;
            text-align: justify;
            page-break-inside: avoid;
        }

        .rujukan{
            width: 300px; 
            font-size:18px;
            margin-right: auto;
        }

        hr{
            margin-bottom: 0px;
            margin-top : 0px;
        }

        .footer {
            position: fixed;
            bottom: 5mm;
            left: 0;
            right: 0;
            height: 10mm;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
        }

        .va-top{
            vertical-align: top;
        }

        .border-table{
            width:100%;
            border: 1px solid black; 
            border-collapse: collapse; 
            text-align: center;
            font-weight: bold;

        }

        .border-table td,
        .border-table th{
            border: 1px solid black; 

        }

        .ta-justify{
            text-align: justify;
        }

        .pl-20{
            padding-left: 20px;
        }

        .header{
            margin:0px !important;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="rujukan" style="margin-left:auto;margin-right:unset">
        <table>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Rujukan Kami</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$rujukan}}</td>
            </tr>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Tarikh</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$tarikh_lulus}}</td>
            </tr>
        </table>
    </div>
    
     <div style="text-align: center;">
    <img src="{{ public_path('images/jata - Copy.png') }}" alt="Logo Jata" style="width: 100px;">
    </div>

    <h2 style="text-align: center">NOTIS PEMBERITAHUAN PEMBUKAAN KAWASAN BENIH KERANG SEMULAJADI JABATAN PERIKANAN NEGERI {{strtoupper($data->state->name)}}</h2>

    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">1.</td>
                <td class="ta-justify">
                    Pada menjalankan kuasa yang diberikan di bawah akta Perikanan 1985 Peraturan 8(1)(2), Peraturan-peraturan
                    Perikanan (Pemuliharaan Dan Kultur Kerang) 2022. Pengarah Perikanan Negeri {{$data->state->name}} dengan ini
                    mengisytiharkan kawasan <b>Benih Kerang Semulajadi</b> seperti yang ditunjukkan dalam Lampiran 1 (Peta Berkembar) dan 
                    akan dibuka untuk tujuan pengutipan kerang yang bermula {{$data->start_date->format('d F')}} hingga {{$data->end_date->format('d F Y')}}
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">2.</td>
                <td class="ta-justify">
                    <b>Pengeluaran Lesen</b><br>
                    Nelayan-nelayan yang hendak memohon lesen hendaklah memenuhi syarat-syarat berikut:
                    <table>
                        <tr>
                            <td style="vertical-align: top; width: 20px;">a)</td>
                            <td class="ta-justify">
                                Lesen hanya akan dikeluarkan kepada nelayan tempatan, keutamaan diberi kepada mereka yang
                                bermastautin di kawasan <b>{{$data->hub->name}}</b>.
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">b)</td>
                            <td class="ta-justify">
                                Hanya nelayan yang mempunyai lesen sampan <b>berjentera sangkut</b> dan <b>enjin dalam</b>
                                yang sah dan berdaftar dengan Jabatan Perikanan serta mereka yang bekerja di atas sampan berkenaan
                                layak memohon.
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">c)</td>
                            <td class="ta-justify">
                                Pemohon hendaklah datang sendiri dan mengisi borang permohonan yang boleh diperolehi di pejabat 
                                Perikanan Daerah {{$data->district->name}} pada tarikh dan masa di bawah.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
    </div>

    <div class="content">
        <table style="width:100%">
            <tr>
                <td style="vertical-align: top; width: 20px;">3.</td>
                <td>
                    <b>Dokumen Permohonan dan Bayaran</b>
                    <table style="width:100%">
                        <tr>
                            <td style="vertical-align: top; width: 20px;">a)</td>
                            <td>Kad Pengenalan</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">b)</td>
                            <td>Kad Pengenalan Vesel</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">c)</td>
                            <td>Buku Lesen Vesel dan Peralatan Menangkap Ikan</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">d)</td>
                            <td>
                                Harga Lesen adalah seperti Berikut:-
                                <table style="width:80%">
                                    <tr>
                                        <td style="vertical-align: top; width: 30px;">(i)</td>
                                        <td style="text-align: left;">Lesen Menggunakan Tangguk Tangan</td>
                                        <td style="text-align: right;">RM20.00</td>
                                    </tr>
                                    <tr>
                                        <td style="vertical-align: top;">(ii)</td>
                                        <td style="text-align: left;">Lesen Menggunakan Tangguk Bergalah</td>
                                        <td style="text-align: right;">RM50.00</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
    </div>
    <br>
    <div style="page-break-before: always;"></div>
    <div class="rujukan">
        <table>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Rujukan Kami</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$rujukan}}</td>
            </tr>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Tarikh</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$tarikh_lulus}}</td>
            </tr>
        </table>
    </div>
    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">4.</td>
                <td>
                    <b>Tarikh Pengeluaran Lesen Mengambil Kerang</b><br>
                    Jadual Pengeluaran lesen dan tempat adalah seperti di bawah:
                    <table class="border-table" style="margin-top:10px;">
                        <thead style="font-weight: bold; background-color: #e0e0e0;">
                            <tr>
                                <th>Tarikh</th>
                                <th>Tempat</th>
                                <th>Masa</th>
                            </tr>
                        </thead>
                        <tbody style="font-weight: bold;">
                            <tr>
                                <td>{{ strtoupper($data->issued_date->format('d F Y')) }} ({{ strtoupper(\Carbon\Carbon::parse($data->issued_date)->locale('ms')->isoFormat('dddd')) }})</td>
                                <td>Pejabat Perikanan Daerah {{$data->district->name}}</td>
                                <td>8.30 pagi hingga 12.30 tengah hari</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>
    <br>
    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">5.</td>
                <td>
                    <b>Lokasi Pengambilan Kerang Semulajadi</b><br>
                    Koordinat Kawasan Pengutipan Benih Kerang Semulajadi yang dibenarkan adalah seperti yang tentera
                    di Lampiran 1. Pengambilan Benih Kerang Semulajadi hendaklah mematuhi syarat-syarat di Lampiran 2
                </td>
            </tr>
        </table>
    </div>
    <br>
    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">6.</td>
                <td>
                    <b>Peralatan yang dibenarkan Untuk Pengambilan Benih Kerang Semulajadi </b><br>
                    Peralatan yang dibenarkan ialah <b>Tagguk tangan dan Tangguk Bergalah</b> sahaja. 
                </td>
            </tr>
        </table>
    </div>
    <br>
    <div class="content">
        <table>
            <tr>
                <td style="vertical-align: top; width: 20px;">7.</td>
                <td>
                    <b>Kawasan Pendaratan </b><br>
                    Kawasan pendaratan Benih kerang semulajadi yang dibenarkan adalah di Pengkalan <b>{{$data->hub->name}}</b> sahaja.
                    
                </td>
            </tr>
        </table>
    </div>
    <br>

    <div class="content">
        <table>
            <tr>
                <td>
                    Sekian, terima kasih.
                    <br><br>
                    <strong>
                        "MELAKAKU MAJU JAYA,RAKYAT BAHAGIA,MENGGAMIT DUNIA"
                        <br>
                        "BUAT LAKSANA TUAH,BERANI LAKSANA JEBAT"
                        <br>
                        "MALAYSIA MADANI"
                        <br>
                        "BERKHIDMAT UNTUK NEGARA"
                        <br><br>
                        Saya yang menjalankan amanah,
                        <br><br><br><br>
                        ______________________________
                        <br><br>
                        ({{$data->signature_name}})<br>
                        {!! nl2br(str_replace(['\\r\\n', '\\n', '\\r'], "\n",e($data->signature_title))) !!}<br>
                    </strong>
                </td>
            </tr>
        </table>
    </div>
    <br><br>
    
    <div style="page-break-before: always;"></div>
    <div class="rujukan">
        <table>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Rujukan Kami</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$rujukan}}</td>
            </tr>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Tarikh</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$tarikh_lulus}}</td>
            </tr>
        </table>
    </div>
    <div class="content">
        <div style="text-align:right"><strong>LAMPIRAN 1</strong></div>
        <br>
        <div style="text-align: center;font-size:17px;">
            <strong>
                KAWASAN MENGUTIP BENIH KERANG SEMULAJADI DI KAWASAN {{ strtoupper($data->hub->name) }}, 
                DAERAH {{ strtoupper($data->district->name) }},
                NEGERI {{ strtoupper($data->state->name) }}
            </strong>
        </div>
        <br>
        <table style=" border-collapse: separate; font-size:20px; border: 1px solid black; width:100%;">
            <thead>
            <tr>
                <th style="border: 1px solid black; vertical-align: middle; text-align: center;">Titik</th>
                <th style="border: 1px solid black; vertical-align: middle; text-align: center;">Latitud</th>
                <th style="border: 1px solid black; vertical-align: middle; text-align: center;">Longitud</th>
            </tr>
            </thead>
            <tbody>
      @php
// Convert JSON string to array
$locations = is_array($data->location) || is_object($data->location)
    ? $data->location
    : json_decode($data->location, true) ?? [];
@endphp

@foreach ($locations as $location)
    <tr>
        <td class="va-top" style="border: 1px solid black; vertical-align: middle; text-align: center;">
            {{ chr(64 + $loop->iteration) }}.
        </td>
        <td class="ta-justify pl-20" style="border: 1px solid black; vertical-align: middle; text-align: center;">
            {!! \App\Models\Helper::convertCoordinateToDMS($location['latitude'], true) !!}
        </td>
        <td style="border: 1px solid black; vertical-align: middle; text-align: center;">
            {!! \App\Models\Helper::convertCoordinateToDMS($location['longitude'], false) !!}
        </td>
    </tr>
@endforeach
            </tbody>
        </table>
    </div>

    
    <div style="page-break-before: always;"></div>
    <div class="rujukan">
        <table>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Rujukan Kami</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$rujukan}}</td>
            </tr>
            <tr>
                <td style="text-align: left; white-space: nowrap;"><b>Tarikh</b></td>
                <td style="text-align: left; white-space: nowrap;">:</td>
                <td style="text-align: left;">{{$tarikh_lulus}}</td>
            </tr>
        </table>
    </div>
    <div class="content">
        <div style="text-align:right"><strong>LAMPIRAN 2</strong></div>
        <br>
        <div style="text-align: center;font-size:20px;">
            <strong>
                <u>SYARAT-SYARAT BAGI LESEN MENGUTIP BENIH KERANG SEMULAJADI</u>
            </strong>
        </div>
        <br>
        <table style="border-spacing: 0 10px; border-collapse: separate;font-size:20px">
            <tbody>
                <tr>
                    <td class="va-top">1.</td>
                    <td class="ta-justify pl-20">
                         Kawasan mengutip benih kerang semulajadi adalah seperti yang dilakarkan dalam peta di Lampiran A.
                    </td>
                </tr>
                <tr style="padding-top: 40px">
                    <td class="va-top">2.</td>
                    <td class="ta-justify pl-20">
                       Hanya kerang yang berukuran lebih daripada 25 milimeter yang diukur mengikut garis lurus yang melintang 
                       bahagian cengkerang yang paling lebar boleh diambil.
                    </td>
                </tr>
                <tr>
                    <td class="va-top">3.</td>
                    <td class="ta-justify pl-20">
                        Tempoh pengutipan Benih kerang semulajadi, peralatan yang dibenarkan dan kawasan pendaratan adalah seperti yang dinyatakan
                        dalam <b>Notis Pemberitahuan Pembukaan Kawasan Benih Kerang Semulajadi</b>.
                    </td>
                </tr>
                <tr>
                    <td class="va-top">4.</td>
                    <td class="ta-justify pl-20"> 
                        Pengutipan benih hanya dibenarkan dalam tempoh waktu <b>6.00 pagi hingga 6.00 petang sahaja.</b>
                    </td>
                </tr>
                <tr>
                    <td class="va-top">5.</td>
                    <td class="ta-justify pl-20"> 
                        Pemegang Lesen Mengambil Benih Kerang Semulajadi perlu menghantar laporan Benih kerang semulajadi kepada
                        Pegawai Perikanan Daerah dalam tempoh masa tujuh(7) hari selepas tempoh kutipan bagi Pengeluaran
                        lesen tersebut yang mengandungi:
                    </td>
                </tr>
                <tr>
                    <td class="va-top"></td>
                    <td class="ta-justify pl-20"> 
                        <table style="border: 1px solid black; border-collapse: collapse; width: 100%;">
                            <thead style="background-color: #e0e0e0;">
                                <tr>
                                    <th style="border: 1px solid black; background-color: #e0e0e0;">Hari Kutipan</th>
                                    <th style="border: 1px solid black; background-color: #e0e0e0;">Tarikh</th>
                                    <th style="border: 1px solid black; background-color: #e0e0e0;">Jumlah Kutipan Kerang (KG)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">1.</td>
                                    <td style="border: 1px solid black;"></td>
                                    <td style="border: 1px solid black;"></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">2.</td>
                                    <td style="border: 1px solid black;"></td>
                                    <td style="border: 1px solid black;"></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">3.</td>
                                    <td style="border: 1px solid black;"></td>
                                    <td style="border: 1px solid black;"></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">4.</td>
                                    <td style="border: 1px solid black;"></td>
                                    <td style="border: 1px solid black;"></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid black; text-align: center; background-color: #e0e0e0;" colspan="2">Jumlah</td>
                                    <td style="border: 1px solid black; background-color: #e0e0e0;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                
            </tbody>
        </table>
        <br><br><br><hr>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script('
                $text = __(":pageNum/:pageCount", ["pageNum" => $PAGE_NUM, "pageCount" => $PAGE_COUNT]);
                $font = null;
                $size = 9;
                $color = array(0,0,0);
                $word_space = 0.0;  //  default
                $char_space = 0.0;  //  default
                $angle = 0.0;   //  default
 
                // Compute text width to center correctly
                $textWidth = $fontMetrics->getTextWidth($text, $font, $size);
 
                $x = ($pdf->get_width() - $textWidth - 40);
                $y = $pdf->get_height() - 70;
 
                $pdf->text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
            ');
        }
    </script>
</body>
</html>
`