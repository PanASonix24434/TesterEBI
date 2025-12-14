@php
    $maklumatPeribadi = [
        'Nama' => data_get($permohonan, 'pemohon_nama', 'Tidak tersedia'),
        'No. Kad Pengenalan / No. Pendaftaran Syarikat' => data_get($permohonan, 'pemohon_nokp', 'Tidak tersedia'),
        'Umur' => data_get($permohonan, 'pemohon_umur', 'Tidak tersedia'),
        'Jantina' => data_get($permohonan, 'pemohon_jantina', 'Tidak tersedia'),
        'Agama' => data_get($permohonan, 'pemohon_agama', 'Tidak tersedia'),
        'Bangsa' => data_get($permohonan, 'pemohon_bangsa', 'Tidak tersedia'),
        'Status Perkahwinan' => data_get($permohonan, 'pemohon_status_perkahwinan', 'Tidak tersedia'),
        'Status OKU' => data_get($permohonan, 'pemohon_status_oku', 'Tidak tersedia'),
        'Status Bumiputera' => data_get($permohonan, 'pemohon_status_bumiputera', 'Tidak tersedia'),
        'Emel' => data_get($permohonan, 'pemohon_emel', 'Tidak tersedia'),
    ];

    $maklumatPerhubungan = [
        'No. Telefon' => data_get($permohonan, 'pemohon_telefon', 'Tidak tersedia'),
        'No. Telefon (Kedua)' => data_get($permohonan, 'pemohon_telefon_kedua', 'Tidak tersedia'),
        'No. Telefon Pejabat' => data_get($permohonan, 'pemohon_telefon_pejabat', 'Tidak tersedia'),
    ];

    $alamatKediaman = [
        'Alamat' => data_get($permohonan, 'pemohon_alamat_kediaman', data_get($permohonan, 'pemohon_alamat', 'Tidak tersedia')),
        'Poskod' => data_get($permohonan, 'pemohon_poskod_kediaman', 'Tidak tersedia'),
        'Daerah' => data_get($permohonan, 'pemohon_daerah_kediaman', 'Tidak tersedia'),
        'Negeri' => data_get($permohonan, 'pemohon_negeri_kediaman', 'Tidak tersedia'),
        'Parlimen' => data_get($permohonan, 'pemohon_parlimen', 'Tidak tersedia'),
        'Kerusi Parlimen' => data_get($permohonan, 'pemohon_kerusi_parlimen', 'Tidak tersedia'),
    ];

    $alamatSurat = [
        'Alamat' => data_get($permohonan, 'pemohon_alamat_surat', data_get($permohonan, 'pemohon_alamat', 'Tidak tersedia')),
        'Poskod' => data_get($permohonan, 'pemohon_poskod_surat', 'Tidak tersedia'),
        'Daerah' => data_get($permohonan, 'pemohon_daerah_surat', 'Tidak tersedia'),
        'Negeri' => data_get($permohonan, 'pemohon_negeri_surat', 'Tidak tersedia'),
    ];
@endphp

<div class="tab-section">
    <h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
    <small class="text-muted">Maklumat peribadi pemohon</small>
    <hr>
    <div class="semakan-detail-container p-2 border rounded bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                <tbody>
                    @foreach ($maklumatPeribadi as $label => $value)
                        <tr>
                            <td class="col-md-4 table-primary">{{ $label }}</td>
                            <td>{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="tab-section">
    <h5 class="fw-bold mb-0">Maklumat Perhubungan</h5>
    <small class="text-muted">Nombor telefon dan emel pemohon</small>
    <hr>
    <div class="semakan-detail-container p-2 border rounded bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                <tbody>
                    @foreach ($maklumatPerhubungan as $label => $value)
                        <tr>
                            <td class="col-md-4 table-primary">{{ $label }}</td>
                            <td>{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="tab-section">
    <h5 class="fw-bold mb-0">Alamat Kediaman</h5>
    <small class="text-muted">Alamat lengkap tempat tinggal</small>
    <hr>
    <div class="semakan-detail-container p-2 border rounded bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                <tbody>
                    @foreach ($alamatKediaman as $label => $value)
                        <tr>
                            <td class="col-md-4 table-primary">{{ $label }}</td>
                            <td>{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="tab-section">
    <h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
    <small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
    <hr>
    <div class="semakan-detail-container p-2 border rounded bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                <tbody>
                    @foreach ($alamatSurat as $label => $value)
                        <tr>
                            <td class="col-md-4 table-primary">{{ $label }}</td>
                            <td>{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

