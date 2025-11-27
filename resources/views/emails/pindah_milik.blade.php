<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Pindah Milik</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            background-color: #f8f9fa;
            padding: 20px;
            margin: 20px 0;
        }
        .info-box {
            background-color: white;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
        }
        .info-box strong {
            display: inline-block;
            width: 150px;
        }
        .alert {
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #6c757d;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        ul li {
            padding: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ config('app.name') }}</h2>
            <p>Sistem e-Lesen Perikanan</p>
        </div>

        <div class="content">
            <p>Assalamualaikum dan Salam Sejahtera,</p>
            <p><strong>{{ strtoupper($application->user->name ?? 'PEMOHON') }}</strong></p>

            @if($messageType === 'application_received')
                <div class="alert alert-success">
                    <strong>✓ Permohonan Anda Telah Diterima</strong>
                </div>
                <p>Kami dengan sukacitanya memaklumkan bahawa permohonan <strong>Pindah Milik</strong> anda telah diterima dan sedang dalam proses semakan.</p>

            @elseif($messageType === 'application_approved')
                <div class="alert alert-success">
                    <strong>✓ Tahniah! Permohonan Anda Telah Diluluskan</strong>
                </div>
                <p>Kami dengan sukacitanya memaklumkan bahawa permohonan <strong>Pindah Milik</strong> anda telah <strong>DILULUSKAN</strong>.</p>

            @elseif($messageType === 'application_rejected')
                <div class="alert alert-danger">
                    <strong>✗ Permohonan Tidak Diluluskan</strong>
                </div>
                <p>Kami dengan kesal memaklumkan bahawa permohonan <strong>Pindah Milik</strong> anda tidak dapat diluluskan pada ketika ini.</p>
                @if(isset($additionalData['rejection_reason']))
                    <p><strong>Sebab:</strong> {{ $additionalData['rejection_reason'] }}</p>
                @endif

            @elseif($messageType === 'document_issue')
                <div class="alert alert-warning">
                    <strong>⚠ Dokumen Perlu Dikemaskini</strong>
                </div>
                <p>Terdapat isu dengan dokumen yang dikemukakan. Sila semak dan kemaskini dokumen anda.</p>
                @if(isset($additionalData['issues']))
                    <p><strong>Isu yang dikesan:</strong></p>
                    <ul>
                        @foreach($additionalData['issues'] as $issue)
                            <li>• {{ $issue }}</li>
                        @endforeach
                    </ul>
                @endif

            @elseif($messageType === 'inspection_scheduled')
                <div class="alert alert-info">
                    <strong>ℹ Pemeriksaan LPI Telah Dijadualkan</strong>
                </div>
                <p>Pemeriksaan Luar Pelabuhan dan Insurans (LPI) untuk permohonan anda telah dijadualkan.</p>
                @if(isset($additionalData['inspection_date']))
                    <div class="info-box">
                        <strong>Tarikh:</strong> {{ $additionalData['inspection_date'] }}<br>
                        <strong>Masa:</strong> {{ $additionalData['inspection_time'] ?? 'Akan diberitahu kemudian' }}<br>
                        <strong>Lokasi:</strong> {{ $additionalData['inspection_location'] ?? 'Akan diberitahu kemudian' }}
                    </div>
                @endif

            @elseif($messageType === 'inspection_completed')
                <div class="alert alert-success">
                    <strong>✓ Pemeriksaan LPI Selesai</strong>
                </div>
                <p>Pemeriksaan LPI untuk permohonan anda telah selesai dijalankan.</p>

            @elseif($messageType === 'fault_detected')
                <div class="alert alert-warning">
                    <strong>⚠ Kesilapan Dikesan</strong>
                </div>
                <p>Terdapat kesilapan yang perlu diperbaiki. Sila ambil tindakan yang diperlukan.</p>
                @if(isset($additionalData['faults']))
                    <p><strong>Senarai kesilapan:</strong></p>
                    <ul>
                        @foreach($additionalData['faults'] as $fault)
                            <li>• {{ $fault }}</li>
                        @endforeach
                    </ul>
                @endif

            @elseif($messageType === 'atf_required')
                <div class="alert alert-info">
                    <strong>ℹ Authorization To Fish (ATF) Diperlukan</strong>
                </div>
                <p>Permohonan anda memerlukan Authorization To Fish (ATF). Proses tambahan sedang dijalankan.</p>

            @elseif($messageType === 'hebahan_published')
                <div class="alert alert-info">
                    <strong>ℹ Hebahan Awam Telah Diterbitkan</strong>
                </div>
                <p>Hebahan awam untuk permohonan anda telah diterbitkan.</p>
                @if(isset($additionalData['objection_deadline']))
                    <div class="info-box">
                        <strong>Tarikh Akhir Bantahan:</strong> {{ $additionalData['objection_deadline'] }}<br>
                        <strong>Tempoh:</strong> {{ $additionalData['hebahan_period'] ?? '30' }} hari
                    </div>
                @endif

            @elseif($messageType === 'payment_required')
                <div class="alert alert-warning">
                    <strong>💰 Pembayaran Diperlukan</strong>
                </div>
                <p>Permohonan anda telah diluluskan. Sila lakukan pembayaran untuk meneruskan proses.</p>
                @if(isset($additionalData['payment_amount']))
                    <div class="info-box">
                        <strong>Jumlah Bayaran:</strong> RM {{ number_format($additionalData['payment_amount'], 2) }}
                    </div>
                @endif

            @elseif($messageType === 'payment_confirmed')
                <div class="alert alert-success">
                    <strong>✓ Pembayaran Telah Disahkan</strong>
                </div>
                <p>Pembayaran anda telah disahkan. Lesen sedang dalam proses pencetakan.</p>

            @elseif($messageType === 'license_ready')
                <div class="alert alert-success">
                    <strong>✓ Lesen Sedia Untuk Diambil</strong>
                </div>
                <p>Lesen Pindah Milik anda telah sedia. Sila ambil di pejabat perikanan daerah.</p>

            @endif

            <div class="info-box">
                <strong>No. Rujukan:</strong> {{ $application->no_rujukan }}<br>
                <strong>Jenis Permohonan:</strong> {{ $application->applicationType->name_ms ?? 'Pindah Milik' }}<br>
                <strong>Status Semasa:</strong> {{ $application->applicationStatus->name_ms ?? 'N/A' }}<br>
                <strong>Tarikh Permohonan:</strong> {{ $application->created_at->format('d/m/Y') }}
            </div>

            @if(isset($additionalData['next_action']))
                <div class="alert alert-info">
                    <strong>Tindakan Seterusnya:</strong><br>
                    {{ $additionalData['next_action'] }}
                </div>
            @endif

            @if(isset($additionalData['remarks']))
                <p><strong>Catatan:</strong></p>
                <p>{{ $additionalData['remarks'] }}</p>
            @endif

            <p>Untuk semakan status permohonan, sila log masuk ke sistem e-Lesen di <a href="{{ config('app.url') }}">{{ config('app.url') }}</a></p>

            <p>Untuk sebarang pertanyaan, sila hubungi:</p>
            <ul>
                <li>Email: {{ config('app.support_email', 'support@fisheries.gov.my') }}</li>
                <li>Telefon: {{ config('app.support_phone', '03-XXXX XXXX') }}</li>
            </ul>

            <p>Terima kasih.</p>
        </div>

        <div class="footer">
            <p>Yang benar,</p>
            <p><strong>{{ config('app.name') }}</strong></p>
            <p>Jabatan Perikanan Malaysia</p>
            <hr>
            <p style="font-size: 10px; color: #999;">
                Email ini dijana secara automatik. Sila jangan membalas terus ke email ini.
            </p>
        </div>
    </div>
</body>
</html>
