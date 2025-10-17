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
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .form-label {
        font-weight: bold;
    }

    .form-control {
        border-radius: 5px;
    }

    /* Change the font color of inactive tabs to white without affecting other areas */
    .nav-tabs .nav-link:not(.active) {
        color: white !important;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav.nav-tabs {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    /* Change the background color of the active tab to a subtle grey */
    .nav-tabs-2 .nav-link.active {
        background-color: #f0f0f0 !important;
        /* Light grey color */
        color: #333 !important;
        /* Darker text color for the active tab */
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
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Pengesahan Dokumen General Arrangment (GA)</h3>
                        <small>Pengesahan Dokumen - P(KEJ)</small>
                    </div>
                </div>
                <!-- <div class="col-md-3 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="#">Pengesahan Dokumen</a></li>
                            <li class="breadcrumb-item active" aria-current="page">General Arrangement (GA)</li>
                        </ol>
                    </nav>
                </div> -->
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Maklumat Umum</h4>
                </div>

                <div class="card-body">

                    <div class="form-row">
                        <!-- Nombor Kelulusan Perolehan -->
                        <div class="form-group">
                            <label for="nombor_kelulusan" class="form-label fw-bold">Nombor Kelulusan
                                Perolehan</label>
                            <input type="text" class="form-control" id="nombor_kelulusan" name="nombor_kelulusan"
                                value="Nombor Kelulusan Perolehan" readonly>
                        </div>

                        <!-- Nombor Pendaftaran Vesel -->
                        <div class="form-group">
                            <label for="no_pendaftaranvesel" class="form-label">Nombor Pendaftaran Vesel</label>
                            <input type="text" class="form-control" id="no_pendaftaranvesel" name="no_pendaftaranvesel"
                                value="Nombor Pendaftaran Vesel" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Nama Pemilik Vesel -->
                        <div class="form-group">
                            <label for="pemilik_vesel" class="form-label fw-bold">Nama Pemilik Vesel</label>
                            <input type="text" class="form-control" id="pemilik_vesel" name="pemilik_vesel"
                                value="Nama Pemilik Vesel" readonly>
                        </div>

                        <!-- Jenis Permohonan -->
                        <div class="form-group">
                            <label for="jenis_permohonan" class="form-label">Jenis Permohonan</label>
                            <input type="text" class="form-control" id="jenis_permohonan" name="jenis_permohonan"
                                value="Jenis Permohonan" readonly>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tab headers -->
            <div class="card card-primary">
                <div class="card-header bg-primary pb-0">

                    <ul class="nav nav-tabs" id="pengesahanGATab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <span class="nav-link active" id="pengesahandokumen-tab" data-bs-target="#pengesahandokumen"
                                type="button" aria-controls="pengesahandokumen" aria-selected="true">
                                Pengesahan Dokumen
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="perakuan-tab" data-bs-target="#perakuan" type="button"
                                aria-controls="perakuan" aria-selected="false">
                                Perakuan
                            </span>
                        </li>
                    </ul>

                </div>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="pengesahanGATabContent">

                    <!-- 1.Pengesahan Dokumen Tab-->
                    <div class="tab-pane fade show active" id="pengesahandokumen" role="tabpanel"
                        aria-labelledby="pengesahandokumen-tab">

                        <div class="card-body">

                            <!-- Cadangan Limbungan -->
                            <div class="form-group">
                                <label for="cadangan_limbungan" class="form-label">Cadangan Limbungan</label>
                                <input type="text" class="form-control" id="cadangan_limbungan"
                                    name="cadangan_limbungan" value="Cadangan Limbungan" readonly>
                            </div>

                            <div class="form-row">
                                <!-- General Arrangement (GA) -->
                                <div class="form-group mt-4 ml-2">
                                    <label for="general_arrangement" class="form-label">Link General Arrangement
                                        (GA)</label>
                                    <input type="text" class="form-control" id="general_arrangement"
                                        name="general_arrangement" readonly>
                                </div>

                                <!-- Surat Tempahan Limbungan -->
                                <div class="form-group mt-4">
                                    <label for="surat_tempahan" class="form-label">Link Surat Tempahan
                                        Limbungan</label>
                                    <input type="text" class="form-control" id="surat_tempahan" name="surat_tempahan"
                                        readonly>
                                </div>
                            </div>

                            <!-- Button to go to next tab -->
                            <div class="d-flex justify-content-center gap-2 mt-8">
                                <button type="button" class="btn btn-primary" id="seterusnyaBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>

                        </div>
                    </div>

                    <!-- 1.Perakuan Tab-->
                    <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">

                        <div class="card-body">

                            <!-- Semakan Radio Button -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Semakan</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="semakan" id="sah" value="Sah"
                                        onclick="toggleFields()">
                                    <label class="form-check-label" for="sah">Sah</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="semakan" id="tidaksah"
                                        value="Tidak Sah" onclick="toggleFields()">
                                    <label class="form-check-label" for="tidaksah">Tidak Sah</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="semakan" id="tidakLengkap"
                                        value="Tidak Lengkap" onclick="toggleFields()">
                                    <label class="form-check-label" for="tidakLengkap">Tidak Lengkap</label>
                                </div>
                            </div>

                            <!-- No. Pengesahan Dokumen -->
                            <div class="mb-3 mt-7" id="nopengesahanDiv">
                                <label for="nopengesahan_dokumen" class="form-label fw-bold">Nombor Pengesahan
                                    Dokumen</label>
                                <input type="text" class="form-control" id="nopengesahan_dokumen"
                                    name="nopengesahan_dokumen" placeholder="Nombor Penesahan Dokumen" required>
                            </div>

                            <!-- Ulasan -->
                            <div class="mb-3 mt-7" id="ulasanDiv" style="display: none;">
                                <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                <textarea class="form-control" id="ulasan" name="ulasan" rows="4"
                                    placeholder="Sila berikan ulasan"></textarea>
                            </div>

                            <!-- Action Button-->
                            <div class="d-flex justify-content-center gap-2 mt-8">
                                <button type="button" class="btn btn-dark" id="kembaliBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-custom">
                                    <i class="fa fa-save"></i> Simpan</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                            </div>

                            </form>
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
    function toggleFields() {
        const sah = document.getElementById("sah").checked;
        const tidaksah = document.getElementById("tidaksah").checked || document.getElementById("tidakLengkap").checked;

        // Show the "No. Pengesahan Dokumen" when 'Sah' is selected
        document.getElementById("nopengesahanDiv").style.display = sah ? "block" : "none";

        // Show the "Ulasan" text area when 'Tidak Sah' or 'Tidak Lengkap' is selected
        document.getElementById("ulasanDiv").style.display = tidaksah ? "block" : "none";
    }

    // Initialize the state when the page loads
    window.onload = function() {
        toggleFields();
    };

    // Event listener for Seterusnya button to go to Status Semakan tab
    document.getElementById('seterusnyaBtn').addEventListener('click', function() {
        // Switch to the Status Semakan tab
        var perakuanTab = new bootstrap.Tab(document.getElementById('perakuan-tab'));
        perakuanTab.show();
    });

    // Event listener for Kembali button to go to Semakan Dokumen tab
    document.getElementById('kembaliBtn').addEventListener('click', function() {
        // Switch back to the Semakan Dokumen tab
        var pengesahanDokumenTab = new bootstrap.Tab(document.getElementById('pengesahandokumen-tab'));
        pengesahanDokumenTab.show();
    });
</script>
@endpush
