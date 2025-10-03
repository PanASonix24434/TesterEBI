<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <script src="{{ asset('js/app.js') }}" defer></script>
    @endif

    @stack('styles')
</head>

<body>
    <div class="min-h-screen bg-gray-100">
        <main>
            @yield('content')
            <div class="container">
                <h1>Partial Pages</h1>
                <ul>
                    <li><a href="/basic-info">Basic Info</a></li>
                    <li><a href="/borang-lpi">Borang LPI</a></li>
                    <li><a href="/borang-pemeriksaan">Borang Pemeriksaan</a></li>
                </ul>

                <h2>PP GE 01 A - Process Flow</h2>

                <h3>1. Applicant Submission</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pemohon/create">New Application (Permohonan Baru)</a></li>
                    <li><a href="/pp-ge-01-a/pemohon/appeal">Appeal (Rayuan)</a></li>
                </ul>

                <h3>2. Officer Review & Verification</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanDokumen">Document Check (Semakan Dokumen)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanUlasan">Review Check (Semakan Ulasan)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanPengesahan100">100% Confirmation Check (Semakan Pengesahan 100)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SokonganUlasan">Support Review (Sokongan Ulasan)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanUlasanFAN">Review Check FAN (Semakan Ulasan FAN)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanUlasanKCSPTN">Review Check KCSPTN (Semakan Ulasan KCSPTN)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanUlasanPPW">Review Check PPW (Semakan Ulasan PPW)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SokonganUlasanKCSPTN">Support Review KCSPTN (Sokongan Ulasan KCSPTN)</a></li>
                </ul>

                <h3>3. Inspection Scheduling & Confirmation</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pemohon/create_suggestInspecttionDate100">Suggest Inspection Date (Key-in Tarikh Pemeriksaan)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/PindaTarikhJemputan">Amend Invitation Date (Pinda Tarikh Jemputan)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/PindaTarikh100">Amend Date 100 (Pinda Tarikh 100)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanPengesahan100">100% Confirmation Check (Semakan Pengesahan 100)</a></li>
                </ul>

                <h3>4. Inspection & Reporting</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pegawai/PemeriksaanLPI">LPI Inspection (Pemeriksaan LPI)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/PemeriksaanLPI_2">LPI Inspection 2 (Pemeriksaan LPI 2)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/LaporanLPI_3">LPI Report 3 (Laporan LPI 3)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/LaporanPemeriksaan100">100% Inspection Report (Laporan Pemeriksaan 100)</a></li>
                    <li><a href="/pp-ge-01-a/pemohon/create-uploadNewGA">Upload New GA (Muatnaik Gambar Enjin)</a></li>
                    <li><a href="/pp-ge-01-a/pemohon/create-agreeVesselNumber">Agree Vessel Number (Setuju No. Vesel)</a></li>
                    <li><a href="/pp-ge-01-a/pemohon/create-registerInspection">Register Inspection (Daftar Pemeriksaan)</a></li>
                </ul>

                <h3>5. Decision & Approval</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pegawai/Keputusan">Decision (Keputusan)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/KeputusanRayuanPPN">Decision Appeal PPN (Keputusan Rayuan PPN)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/PengesahanPematuhanPelesenan">Licensing Compliance Confirmation (Pengesahan Pematuhan Pelesenan)</a></li>
                </ul>

                <h3>6. License & Payment</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pegawai/CetakLesen">Print License (Cetak Lesen)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SerahLesenGeran">Handover License Grant (Serah Lesen Geran)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/PengesahanBayaran">Payment Confirmation (Pengesahan Bayaran)</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/ResitPembayaran">Payment Receipt (Resit Pembayaran)</a></li>
                </ul>

                <h3>7. Other</h3>
                <ul>
                    <li><a href="/pp-ge-01-a/pemohon/index">Pemohon Index</a></li>
                    <li><a href="/pp-ge-01-a/pemohon/reject">Reject</a></li>
                    <li><a href="/pp-ge-01-a/pegawai/SemakanDokumen_2">Document Check 2 (Semakan Dokumen 2)</a></li>
                </ul>
            </div>
        </main>
    </div>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif

    @stack('scripts')
</body>

</html>
