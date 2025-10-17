<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan 100% Pembinaan Vesel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .bg-primary {
            background-color: #3b258b !important;
        }
        .text-primary { 
            color: #3b258b !important; 
        }
        .table th { 
            width: 250px;
            background-color: #f8f9fa;
        }
        .card {
            max-width: 1200px;
            margin: 0 auto;
        }
        @media print {
            body {
                padding: 0;
            }
            .card {
                box-shadow: none !important;
                border: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Laporan 100% Pembinaan Vesel</h3>
        </div>
        <div class="card-body">
            <h5 class="mb-3">Maklumat Pemohon</h5>
            <table class="table table-bordered align-middle mb-4">
                <tr>
                    <th>Nama</th>
                    <td>{{ $applications->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>No KP</th>
                    <td>{{ $applications->user->username ?? '-' }}</td>
                </tr>
                <tr>
                    <th>No Telefon</th>
                    <td>{{ $applications->user->mobile_contact_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>
                        {{ $applications->user->address1 ?? '' }}<br>
                        {{ $applications->user->address2 ?? '' }}<br>
                        {{ $applications->user->postcode ?? '' }},
                        {{ $applications->user->district ?? '' }},
                        {{ $applications->user->state ?? '' }}
                    </td>
                </tr>
            </table>

            <h5 class="mb-3">Maklumat Laporan</h5>
            <table class="table table-bordered align-middle mb-4">
                <tr><th>Tarikh Mesyuarat</th><td>{{ $laporan->date_meeting ?? '-' }}</td></tr>
                <tr><th>Masa Mesyuarat</th><td>{{ $laporan->time_meeting ?? '-' }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $laporan->location ?? '-' }}</td></tr>
                <tr><th>Pangkalan</th><td>{{ $laporan->base ?? '-' }}</td></tr>
                <tr><th>Pegawai</th><td>{{ $laporan->officer_incharge ?? '-' }}</td></tr>
                <tr><th>Tempat Bertugas</th><td>{{ $laporan->place_incharge ?? '-' }}</td></tr>
                <tr>
                    <th>Ukuran Dimensi Vesel (UDV)</th>
                    <td>
                        Panjang: {{ $laporan->udv_length ?? '-' }} m<br>
                        Lebar: {{ $laporan->udv_width ?? '-' }} m<br>
                        Dalam: {{ $laporan->udv_depth ?? '-' }} m<br>
                        Tanan: {{ $laporan->udv_tonnage ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Ukuran Geometri Vesel (UGV)</th>
                    <td>
                        A: {{ $laporan->ugv_a ?? '-' }} m<br>
                        B: {{ $laporan->ugv_b ?? '-' }} m<br>
                        C: {{ $laporan->ugv_c ?? '-' }} m<br>
                        D: {{ $laporan->ugv_d ?? '-' }} m<br>
                        E: {{ $laporan->ugv_e ?? '-' }} m<br>
                        F: {{ $laporan->ugv_f ?? '-' }} m
                    </td>
                </tr>
                <tr><th>No GA</th><td>{{ $laporan->GA_no ?? '-' }}</td></tr>
                <tr><th>Tarikh GA</th><td>{{ $laporan->GA_date ?? '-' }}</td></tr>
                <tr>
                    <th>Maklumat Enjin</th>
                    <td>
                        Jenama: {{ $laporan->engine_brand ?? '-' }}<br>
                        Model: {{ $laporan->engine_model ?? '-' }}<br>
                        Kuasa Kuda: {{ $laporan->horsepower ?? '-' }}<br>
                        No. Enjin: {{ $laporan->engine_no ?? '-' }}<br>
                        Turbo: {{ ($laporan->has_turbo ?? 0) ? 'Ada' : 'Tiada' }}<br>
                        Keadaan: {{ ($laporan->is_brand_new ?? 0) ? 'Baru' : 'Terpakai' }}<br>
                        Penandaan Enjin Vesel (PEV): {{ ($laporan->engine_pev ?? 0) ? 'Ada' : 'Tiada' }}<br>
                        No. PEV: {{ $laporan->engine_pev_no ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Tangki Minyak</th>
                    <td>
                        Unit: {{ $laporan->fueltank_unit ?? '-' }}<br>
                        Kapasiti: {{ $laporan->fueltank_capacity ?? '-' }} Liter
                    </td>
                </tr>
                <tr>
                    <th>Generator</th>
                    <td>
                        HP: {{ $laporan->generator_hp ?? '-' }}<br>
                        Kuasa: {{ $laporan->generator_power ?? '-' }} kW
                    </td>
                </tr>
                <tr>
                    <th>Gambar Vesel</th>
                    <td>
                        Kanan: @if($laporan->vessel_picture_right_path)<a href="{{ asset('storage/' . $laporan->vessel_picture_right_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Kiri: @if($laporan->vessel_picture_left_path)<a href="{{ asset('storage/' . $laporan->vessel_picture_left_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Hadapan: @if($laporan->vessel_picture_front_path)<a href="{{ asset('storage/' . $laporan->vessel_picture_front_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Belakang: @if($laporan->vessel_picture_back_path)<a href="{{ asset('storage/' . $laporan->vessel_picture_back_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Keseluruhan: @if($laporan->vessel_picture_overall_path)<a href="{{ asset('storage/' . $laporan->vessel_picture_overall_path) }}" target="_blank">Lihat</a>@else - @endif
                    </td>
                </tr>
                <tr>
                    <th>Gambar Enjin</th>
                    <td>
                        Gambar Enjin: @if($laporan->engine_pic_path)<a href="{{ asset('storage/' . $laporan->engine_pic_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Gambar No. Enjin: @if($laporan->engine_no_pic_path)<a href="{{ asset('storage/' . $laporan->engine_no_pic_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Gambar PEV: @if($laporan->engine_pev_no_pic_path)<a href="{{ asset('storage/' . $laporan->engine_pev_no_pic_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Gambar Turbo: @if($laporan->engine_turbo_pic_path)<a href="{{ asset('storage/' . $laporan->engine_turbo_pic_path) }}" target="_blank">Lihat</a>@else - @endif <br>
                        Gambar Generator: @if($laporan->engine_generator_pic_path)<a href="{{ asset('storage/' . $laporan->engine_generator_pic_path) }}" target="_blank">Lihat</a>@else - @endif
                    </td>
                </tr>
                <tr><th>Ulasan</th><td>{{ $laporan->remarks ?? '-' }}</td></tr>
                <tr><th>Pengesahan</th><td>{{ ($laporan->is_confirm ?? 0) ? 'Disahkan' : 'Belum Disahkan' }}</td></tr>
                <tr><th>Disediakan oleh</th><td>{{ $laporan->created_by ?? '-' }}</td></tr>
                <tr><th>Kemaskini Terakhir</th><td>{{ $laporan->updated_by ?? '-' }}</td></tr>
                <tr><th>Dibuang oleh</th><td>{{ $laporan->deleted_by ?? '-' }}</td></tr>
                <tr><th>Tarikh Dicipta</th><td>{{ $laporan->created_at ?? '-' }}</td></tr>
                <tr><th>Tarikh Kemaskini</th><td>{{ $laporan->updated_at ?? '-' }}</td></tr>
                <tr><th>Tarikh Hapus</th><td>{{ $laporan->deleted_at ?? '-' }}</td></tr>
            </table>
            
            <!-- Optional: Print/Close buttons -->
            <div class="mt-4 no-print">
                <button class="btn btn-primary" onclick="window.print()">Print</button>
                <button class="btn btn-secondary" onclick="window.close()">Close</button>
            </div>
        </div>
    </div>
</body>
</html>