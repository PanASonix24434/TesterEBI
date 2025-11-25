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
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan LPI 1B/95</h3>
                        <small>Laporan LPI - FA(D)</small>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>

            <!-- Applicant Information Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>No Pendaftaran Vesel</strong></label>
                                <input type="text" class="form-control" value="{{ $application->no_pendaftaran_vesel_1 ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>Pangkalan</strong></label>
                                <input type="text" class="form-control" value="{{ $application->pelabuhan_asal_vesel_1 ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>Nama Pemilik Vesel</strong></label>
                                <input type="text" class="form-control" value="{{ $application->jenis_pemilikan === 'syarikat' ? ($application->nama_syarikat ?? '-') : ($application->applicant_name ?? '-') }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>Kad Pengenalan / No Syarikat</strong></label>
                                <input type="text" class="form-control" value="{{ $application->jenis_pemilikan === 'syarikat' ? ($application->no_pendaftaran_syarikat ?? '-') : ($application->ic ?? '-') }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Borang Laporan LPI</h4>
                </div>

                <div class="card-body">

                    <!-- Tab headers -->
                    <ul class="nav nav-tabs" id="LPITab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <span class="nav-link active" id="maklumatveselLPI-tab" data-bs-target="#maklumatveselLPI"
                                type="button" aria-controls="maklumatveselLPI" aria-selected="true">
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
                        <!-- Maklumat Vesel Tab -->
                        <div class="tab-pane fade show active" id="maklumatveselLPI" role="tabpanel" aria-labelledby="maklumatveselLPI-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.maklumat_vesel')
                        </div>
                        <!-- Maklumat Enjin Tab -->
                        <div class="tab-pane fade" id="maklumatenjin" role="tabpanel" aria-labelledby="maklumatenjin-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.maklumat_enjin')
                        </div>
                        <!-- Peralatan Pelayaran Tab -->
                        <div class="tab-pane fade" id="alatpelayaran" role="tabpanel" aria-labelledby="alatpelayaran-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.peralatan_pelayaran')
                        </div>
                        <!-- Peralatan Keselamatan Tab -->
                        <div class="tab-pane fade" id="alatkeselamatan" role="tabpanel" aria-labelledby="alatkeselamatan-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.peralatan_keselamatan')
                        </div>
                        <!-- Kelengkapan Menangkap Ikan Tab -->
                        <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.kelengkapan')
                        </div>
                        <!-- Butiran Pemeriksaan Tab -->
                        <div class="tab-pane fade" id="butiranpemeriksaan" role="tabpanel" aria-labelledby="butiranpemeriksaan-tab">
                            @include('app.skl.terpakai.borang-lpi.partials.butiran_pemeriksaan')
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
    // Function to save data via AJAX
    function saveTabData(url, formData, successCallback) {
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berjaya!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert(data.message);
                }
                // Execute callback if provided
                if (successCallback) successCallback();
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Ralat!',
                    text: error.message || 'Ralat semasa menyimpan data'
                });
            } else {
                alert('Ralat semasa menyimpan data: ' + error.message);
            }
        });
    }

    // Function to save data with files via AJAX
    function saveTabDataWithFiles(url, formData, successCallback) {
        console.log('saveTabDataWithFiles called with URL:', url);
        console.log('FormData before sending:', formData);

        // Add CSRF token to FormData
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berjaya!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert(data.message);
                }
                // Execute callback if provided
                if (successCallback) successCallback();
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Ralat!',
                    text: error.message || 'Ralat semasa menyimpan data'
                });
            } else {
                alert('Ralat semasa menyimpan data: ' + error.message);
            }
        });
    }

    // Function to collect form data from current tab (for tabs without files)
    function collectFormData(tabId) {
        const formData = {};
        const tab = document.getElementById(tabId);
        const inputs = tab.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            if (input.name && input.value !== '') {
                if (input.type === 'checkbox') {
                    formData[input.name] = input.checked;
                } else {
                    formData[input.name] = input.value;
                }
            }
        });

        return formData;
    }

    // Function to collect form data with files (for final submission)
    function collectFormDataWithFiles(tabId) {
        const formData = new FormData();
        const tab = document.getElementById(tabId);
        const inputs = tab.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            if (input.name) {
                if (input.type === 'file') {
                    if (input.files.length > 0) {
                        formData.append(input.name, input.files[0]);
                    }
                } else if (input.type === 'checkbox') {
                    formData.append(input.name, input.checked);
                } else if (input.value !== '') {
                    formData.append(input.name, input.value);
                }
            }
        });

        return formData;
    }

    // Event listener for Simpan button in Maklumat Vesel tab
    const simpanBtn1 = document.getElementById('simpanBtn1');
    if (simpanBtn1) {
        simpanBtn1.addEventListener('click', function() {
            const formData = collectFormDataWithFiles('maklumatveselLPI');
            saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-maklumat-vesel", $application->id) }}', formData, function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berjaya!',
                        text: 'Maklumat vesel berjaya disimpan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Maklumat vesel berjaya disimpan');
                }
            });
        });
    }

    // Event listener for Seterusnya button to go to Maklumat Enjin tab
    const seterusnyaBtn2 = document.getElementById('seterusnyaBtn2');
    if (seterusnyaBtn2) {
        seterusnyaBtn2.addEventListener('click', function() {
            const formData = collectFormDataWithFiles('maklumatveselLPI');
            saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-maklumat-vesel", $application->id) }}', formData, function() {
                var maklumatEnjinTab = new bootstrap.Tab(document.getElementById('maklumatenjin-tab'));
                maklumatEnjinTab.show();
            });
        });
    }

    // Event listener for Kembali button to go back to Maklumat Vesel tab
    const kembaliBtn1 = document.getElementById('kembaliBtn1');
    if (kembaliBtn1) {
        kembaliBtn1.addEventListener('click', function() {
            var maklumatVeselTab = new bootstrap.Tab(document.getElementById('maklumatveselLPI-tab'));
            maklumatVeselTab.show();
        });
    }

    // Event listener for Seterusnya button to go to Peralatan Pelayaran tab
    const seterusnyaBtn3 = document.getElementById('seterusnyaBtn3');
    if (seterusnyaBtn3) {
        seterusnyaBtn3.addEventListener('click', function() {
            const formData = collectFormDataWithFiles('maklumatenjin');
            saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-maklumat-enjin", $application->id) }}', formData, function() {
                var peralatanPelayaranTab = new bootstrap.Tab(document.getElementById('alatpelayaran-tab'));
                peralatanPelayaranTab.show();
            });
        });
    }

    // Event listener for Kembali button to go back to Maklumat Enjin tab
    const kembaliBtn2 = document.getElementById('kembaliBtn2');
    if (kembaliBtn2) {
        kembaliBtn2.addEventListener('click', function() {
            var maklumatEnjinTab = new bootstrap.Tab(document.getElementById('maklumatenjin-tab'));
            maklumatEnjinTab.show();
        });
    }

    // Event listener for Seterusnya button to go to Peralatan Keselamatan tab
    const seterusnyaBtn4 = document.getElementById('seterusnyaBtn4');
    if (seterusnyaBtn4) {
        seterusnyaBtn4.addEventListener('click', function() {
            const formData = collectFormData('alatpelayaran');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-peralatan-pelayaran", $application->id) }}', formData, function() {
                var peralatanKeselamatanTab = new bootstrap.Tab(document.getElementById('alatkeselamatan-tab'));
                peralatanKeselamatanTab.show();
            });
        });
    }

    // Event listener for Kembali button to go back to Peralatan Pelayaran tab
    const kembaliBtn3 = document.getElementById('kembaliBtn3');
    if (kembaliBtn3) {
        kembaliBtn3.addEventListener('click', function() {
            var peralatanPelayaranTab = new bootstrap.Tab(document.getElementById('alatpelayaran-tab'));
            peralatanPelayaranTab.show();
        });
    }

    // Event listener for Seterusnya button to go to Kelengkapan Menangkap Ikan tab
    const seterusnyaBtn5 = document.getElementById('seterusnyaBtn5');
    if (seterusnyaBtn5) {
        seterusnyaBtn5.addEventListener('click', function() {
            const formData = collectFormData('alatkeselamatan');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-peralatan-keselamatan", $application->id) }}', formData, function() {
                var kelengkapanTab = new bootstrap.Tab(document.getElementById('kelengkapan-tab'));
                kelengkapanTab.show();
            });
        });
    }

    // Event listener for Kembali button to go back to Peralatan Keselamatan tab
    const kembaliBtn4 = document.getElementById('kembaliBtn4');
    if (kembaliBtn4) {
        kembaliBtn4.addEventListener('click', function() {
            var peralatanKeselamatanTab = new bootstrap.Tab(document.getElementById('alatkeselamatan-tab'));
            peralatanKeselamatanTab.show();
        });
    }

    // Event listener for Seterusnya button to go to Butiran Pemeriksaan tab
    const seterusnyaBtn6 = document.getElementById('seterusnyaBtn6');
    if (seterusnyaBtn6) {
        seterusnyaBtn6.addEventListener('click', function() {
            const formData = collectFormData('kelengkapan');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-kelengkapan-menangkap-ikan", $application->id) }}', formData, function() {
                var butiranPemeriksaanTab = new bootstrap.Tab(document.getElementById('butiranpemeriksaan-tab'));
                butiranPemeriksaanTab.show();
            });
        });
    }

    // Event listener for Kembali button to go back to Kelengkapan Menangkap Ikan tab
    const kembaliBtn5 = document.getElementById('kembaliBtn5');
    if (kembaliBtn5) {
        kembaliBtn5.addEventListener('click', function() {
            var kelengkapanTab = new bootstrap.Tab(document.getElementById('kelengkapan-tab'));
            kelengkapanTab.show();
        });
    }

    // Event listener for Kembali button to go back to Kelengkapan Menangkap Ikan tab
    const kembaliBtn6 = document.getElementById('kembaliBtn6');
    if (kembaliBtn6) {
        kembaliBtn6.addEventListener('click', function() {
            var kelengkapanTab = new bootstrap.Tab(document.getElementById('kelengkapan-tab'));
            kelengkapanTab.show();
        });
    }

    // Handle individual Simpan buttons for each tab
    // Simpan button for Maklumat Enjin
    const simpanBtn2 = document.getElementById('simpanBtn2');
    if (simpanBtn2) {
        simpanBtn2.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Engine Simpan button clicked'); // Debug log
            const formData = collectFormDataWithFiles('maklumatenjin');
            console.log('FormData collected:', formData); // Debug log
            saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-maklumat-enjin", $application->id) }}', formData);
        });
    }

    // Simpan button for Peralatan Pelayaran
    const simpanBtn3 = document.getElementById('simpanBtn3');
    if (simpanBtn3) {
        simpanBtn3.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = collectFormData('alatpelayaran');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-peralatan-pelayaran", $application->id) }}', formData);
        });
    }

    // Simpan button for Peralatan Keselamatan
    const simpanBtn4 = document.getElementById('simpanBtn4');
    if (simpanBtn4) {
        simpanBtn4.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = collectFormData('alatkeselamatan');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-peralatan-keselamatan", $application->id) }}', formData);
        });
    }

    // Simpan button for Kelengkapan Menangkap Ikan
    const simpanBtn5 = document.getElementById('simpanBtn5');
    if (simpanBtn5) {
        simpanBtn5.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = collectFormData('kelengkapan');
            saveTabData('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-kelengkapan-menangkap-ikan", $application->id) }}', formData);
        });
    }

    // Handle Simpan button for Butiran Pemeriksaan (intermediate save)
    const simpanBtn6 = document.getElementById('simpanBtn6');
    if (simpanBtn6) {
        simpanBtn6.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = collectFormDataWithFiles('butiranpemeriksaan');
            // This is an intermediate save, not final submission
            saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-butiran-pemeriksaan", $application->id) }}', formData, function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berjaya!',
                        text: 'Data berjaya disimpan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        });
    }

    // Handle Hantar button (final submission)
    document.querySelector('.btn-success').addEventListener('click', function(e) {
        e.preventDefault();
        const formData = collectFormDataWithFiles('butiranpemeriksaan');
        // Add final submission flag
        formData.append('final_submission', '1');
        saveTabDataWithFiles('{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.save-butiran-pemeriksaan", $application->id) }}', formData, function() {
            // Redirect or show success message
            window.location.href = '{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.index") }}';
        });
    });
</script>
@endpush
