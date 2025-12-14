<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Keputusan Permohonan SLP Luar Negara</title>
</head>
<body style="font-family: 'Times New Roman', serif; font-size:14pt; color:#000; margin: 30px;">

	<!-- Jata Negara -->
	<div style="text-align: center; margin-bottom: 20px;">
		<img src="{{ $message->embed(public_path('images/jata.png')) }}" alt="Jata Negara" style="width: 200px; height: auto;">
	</div>

	<!-- Header -->
	<div style="text-align: center; margin-bottom: 30px;">
		<strong>JABATAN PERIKANAN MALAYSIA</strong><br>
		KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>
		<em>(Department of Fisheries Malaysia, Ministry of Agriculture and Food Security)</em><br>
		<strong>BAHAGIAN KEJURUTERAAN</strong><br>
		WISMA TANI, ARAS 4, 4G1, NO. 30, PERSIARAN PERDANA, PRESINT 4<br>
		62628 PUTRAJAYA
	</div>

	<!-- Ref Info -->
	<div style="margin-bottom: 20px;">
		<p><strong>Ruj. Kami:</strong> {{ $reference_number ?? '-' }}</p>
		<p><strong>Tarikh:</strong> {{ $date }}</p>
	</div>

	<!-- Body -->
	<div style="margin-bottom: 20px;">
		<p><strong>Assalamualaikum & Salam Sejahtera YBhg. Dato/Dr./Tuan/Puan,</strong></p>
		<p><strong>KEPUTUSAN PERMOHONAN {{ $application_type }} SIJIL LALUAN PELAYARAN (SLP) LUAR NEGARA BAGI VESEL NO. PENDAFTARAN {{ $vessel_no ?? '-' }}</strong></p>
		<p>Dengan segala hormatnya merujuk kepada perkara di atas dan permohonan YBhg. Dato/Dr./Tuan/Puan bernombor rujukan {{ $reference_number ?? '-' }} bertarikh {{ $application_date }} adalah berkaitan.</p>
		<p>2. Dimaklumkan bahawa permohonan {{ $application_type }} Sijil Laluan Pelayaran (SLP) Luar Negara untuk vesel tersebut telah disemak dan diproses. Butiran permohonan adalah seperti berikut:</p>
	</div>

	<!-- Table -->
	<table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 20px;">
		<tr>
			<th align="left">No. Rujukan</th>
			<td>{{ $reference_number ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">Nama Pemohon</th>
			<td>{{ $applicant_name ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">No. Pendaftaran Vesel</th>
			<td>{{ $vessel_no ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">Pangkalan Mula</th>
			<td>{{ $pangkalan_mula ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">Pangkalan Akhir</th>
			<td>{{ $pangkalan_akhir ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">Tarikh Dijangka Tiba</th>
			<td>{{ $tarikh_dijangka_tiba ?? '-' }}</td>
		</tr>
		<tr>
			<th align="left">Tarikh Permohonan</th>
			<td>{{ $application_date }}</td>
		</tr>
		<tr>
			<th align="left">Keputusan</th>
			<td><strong style="color: {{ $status == 'DILULUSKAN' ? '#28a745' : '#dc3545' }};">{{ $status }}</strong></td>
		</tr>
		<tr>
			<th align="left">Tarikh Keputusan</th>			
			<td>{{ $date }}</td>
		</tr>
	</table>

	@if($status != 'DILULUSKAN' && isset($remarks) && $remarks)
	<div style="margin-bottom: 20px;">
		<p><strong>Ulasan:</strong></p>
		<p style="padding: 10px; border-left: 3px solid #dc3545; background-color: #f8f9fa; margin-left: 20px;">
			{{ $remarks }}
		</p>
	</div>
	@endif

	@if($status == 'DILULUSKAN')
	<div style="margin-bottom: 20px;">
		<p>3. Permohonan anda telah DILULUSKAN. Sila menunggu untuk proses seterusnya.</p>
	</div>
	@else
	<div style="margin-bottom: 20px;">
		<p>3. Sila ambil tindakan yang sewajarnya berdasarkan ulasan yang diberikan.</p>
	</div>
	@endif

	<p><b>"BERKHIDMAT UNTUK NEGARA"</b></p>

	<p>Sekian, Terima Kasih.</p>

	<div class="signature">
		<p>Daripada,</p>
		<div class="signature-name" style="margin-top: 50px;">
			{{ $officer_name ?? 'Pegawai Bertugas' }}
		</div>
		<div class="signature-title">
			{{ $officer_title ?? 'Pengarah Kanan Bahagian Kejuruteraan' }},<br>
			Jabatan Perikanan Malaysia,<br>
			Aras 1-6, Blok Menara 4G2,<br>
			Presint 4, 62628 Putrajaya.
		</div>
	</div>

	<div class="disclaimer" style="margin-top: 30px; padding: 10px; background-color: #f0f0f0; border-left: 3px solid #666;">
		<small>Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.</small>
	</div>

</body>
</html>

