<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $mail_title }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
        }
        .email-header {
            margin-bottom: 30px;
        }
        .email-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .email-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        .email-from, .email-to {
            flex: 1;
        }
        .email-date {
            text-align: right;
        }
        .coat-of-arms {
            text-align: center;
            margin: 30px 0;
        }
        .coat-of-arms img {
            width: 80px;
            height: auto;
        }
        .ministry-name {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
            color: #333;
        }
        .content { 
            margin-top: 30px; 
        }
        .salutation {
            margin-bottom: 20px;
        }
        .application-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            width: 200px;
            color: #333;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .instructions {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .signature { 
            margin-top: 50px; 
        }
        .signature-name {
            font-weight: bold;
            margin-top: 30px;
        }
        .signature-title {
            margin-top: 5px;
            color: #666;
        }
        .disclaimer {
            font-style: italic;
            color: #666;
            font-size: 12px;
            margin-top: 30px;
            text-align: center;
        }
        .highlight {
            background-color: #ffffcc;
            padding: 2px 4px;
            border-radius: 3px;
        }
    </style>
</head>
<body>

    <div class="coat-of-arms">
        <img src="/images/logo_jata_dof.png" alt="Jata DOF">
    </div>

    <div style="margin-bottom: 20px;">
        <p><strong>Ruj. Kami:</strong> {{ $application->ref_no ?? '-' }}</p>
        <p><strong>Tarikh:</strong> {{ $date }}</p>
    </div>



    

    <div style="margin-bottom: 20px;">
        <p><strong>Tuan,</strong></p>
        <p><strong>BUTIRAN BAYARAN LESEN VESEL MENUNGGU PERANTI PENGUMPUL IKAN (MPPI) BINA BARU TEMPATAN BAGI OPERASI VESEL INDUK {{ $application->vessel->no_pendaftaran ?? '-' }} ({{ $laporan->udv_tonnage ?? '-' }} GRT - Zon {{ $application->vessel->zon ?? '-' }})</strong></p>
        <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
    </div>

    <p>2.   Adalah dimaklumkan bahawa <strong>Permohonan Lesen Vesel MPPI</strong> melalui <strong>Sistem eLesen Perikanan Jabatan Perikanan Malaysia</strong> telah diluluskan dan bayaran perlu dibuat untuk pengeluaran lesen.</p>

    <div class="application-details">
        <h4 style="margin-top: 0; color: #333;">Maklumat Permohonan:</h4>
        <div class="detail-row">
            <div class="detail-label">Nombor Rujukan:</div>
            <div class="detail-value"><strong>{{ $application->ref_no ?? '-' }}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">No. Vesel:</div>
            <div class="detail-value"><strong>{{ $application->vessel->no_pendaftaran ?? '-' }}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nama Pemilik Vesel:</div>
            <div class="detail-value"><strong>{{ $application->user->name ?? '-' }}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">No. K/P / No. Pendaftaran Syarikat:</div>
            <div class="detail-value"><strong>{{ $application->user->username ?? '-' }}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Tarikh Kelulusan:</div>
            <div class="detail-value"><strong>{{ $date }}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status Permohonan:</div>
            <div class="detail-value">
                <strong class="highlight">LULUS</strong>
            </div>
        </div>
    </div>

    <div class="instructions">
        <h4 style="margin-top: 0; color: #333;">Butiran Bayaran:</h4>
        <div class="detail-row">
            <div class="detail-label">Jenis Lesen:</div>
            <div class="detail-value"><strong>Lesen Vesel MPPI Bina Baru Tempatan</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Tempoh Lesen:</div>
            <div class="detail-value"><strong>12 Bulan</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Jumlah Bayaran:</div>
            <div class="detail-value">
                <strong style="font-size: 18px; color: #dc3545;">RM {{ number_format($payment_amount ?? 500, 2) }}</strong>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nombor PIN Bayaran:</div>
            <div class="detail-value">
                <strong style="font-size: 18px; color: #28a745; letter-spacing: 2px;">{{ $payment_pin ?? 'XXXX-XXXX-XXXX-XXXX' }}</strong>
            </div>
        </div>
    </div>

    <div class="instructions">
        <h4 style="margin-top: 0; color: #333;">Arahan Pembayaran:</h4>
        <p>3.   Untuk makluman tuan, bayaran hendaklah dibuat di <strong>Pejabat Perikanan Daerah</strong> yang berkenaan mengikut lokasi pangkalan vesel tuan.</p>
        
        <p>4.   <strong>Nombor PIN Bayaran</strong> di atas adalah diperlukan untuk pengesahan pembayaran. Sila simpan nombor PIN ini dengan selamat dan bawa bersama semasa membuat bayaran.</p>
        
        <p>5.   Semasa membuat bayaran di Pejabat Perikanan Daerah, sila tunjukkan:</p>
        <ul>
            <li>Surat butiran bayaran ini</li>
            <li>Nombor PIN Bayaran</li>
            <li>Kad Pengenalan atau dokumen pengenalan diri</li>
            <li>Nombor Rujukan Permohonan: <strong>{{ $application->ref_no ?? '-' }}</strong></li>
        </ul>
        
        <p>6.   Setelah pembayaran dibuat, resit pembayaran akan dikeluarkan oleh Pejabat Perikanan Daerah.</p>
        
        <p>7.   Lesen vesel MPPI akan dikeluarkan selepas pembayaran disahkan dan diproses oleh Pejabat Perikanan Daerah.</p>
        
        <p>8.	Bayaran mesti dibuat dalam tempoh 30 hari dari tarikh surat ini. Kelulusan akan dibatalkan jika bayaran tidak dibuat dalam tempoh yang ditetapkan. Untuk pertanyaan lanjut, sila hubungi Pejabat Perikanan Daerah.
    </div>

    <p>Sekian, Terima Kasih.</p>

    <div class="signature">
        <p>Daripada,</p>
        <div class="signature-name">
            Pentadbir Sistem eLesen Perikanan
        </div>
        <div class="signature-title">
            Jabatan Perikanan Malaysia,<br>
            Aras 1-6, Blok Menara 4G2,<br>
            Presint 4, 62628 Putrajaya.
        </div>
    </div>

    <div class="disclaimer">
        <p style="margin-top: 20px; font-style: italic; color: #666;">
            Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.
        </p>
    </div>