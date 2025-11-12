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

        /* Tabs clickable */
        .nav-tabs .nav-link {
            cursor: pointer;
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
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">Laporan LPI 1B/95</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FA(D)</small>
                        </div>
                    </div>



                </div>

                <!-- Applicant Information Card -->
                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <form method="POST" action="javascript:void(0);" enctype="multipart/form-data" id="lpiForm">
                    @csrf
                    <div class="card">
                        <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                            <h4 class="mb-0 text-white">Borang Laporan LPI</h4>
                        </div>

                        <div class="card-body">

                            <!-- Tab headers -->
                            <ul class="nav nav-tabs" id="LPITab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <span class="nav-link active" id="maklumatveselLPI-tab"
                                        data-bs-target="#maklumatveselLPI" type="button" aria-controls="maklumatveselLPI"
                                        aria-selected="true">
                                        Maklumat Vesel
                                    </span>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <span class="nav-link" id="maklumatenjin-tab" data-bs-target="#maklumatenjin"
                                        type="button" aria-controls="maklumatenjin" aria-selected="false">
                                        Maklumat Enjin
                                    </span>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <span class="nav-link" id="maklumatperalatan-tab" data-bs-target="#maklumatperalatan"
                                        type="button" aria-controls="maklumatperalatan" aria-selected="false">
                                        Maklumat Peralatan
                                    </span>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <span class="nav-link" id="alatpelayaran-tab" data-bs-target="#alatpelayaran"
                                        type="button" aria-controls="alatpelayaran" aria-selected="false">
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

                                <!-- Include all tab partials -->
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.maklumat_vesel')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.maklumat_enjin')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.peralatan')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.peralatan_pelayaran')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.peralatan_keselamatan')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.kelengkapan')
                                @include('app.application.PP_PPV_08_A.partials.borangLpi.butiran_pemeriksaan')

                            </div>

                        </div>
                </form>
            </div>
        </div>
    </div>

    <!-- File View Modal -->
    <div class="modal fade" id="fileViewModal" tabindex="-1" aria-labelledby="fileViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fileViewModalLabel">Lihat Fail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="fileViewContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="#" id="downloadFileLink" class="btn btn-primary" target="_blank">
                        <i class="fa fa-download"></i> Muat Turun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewModalLabel">Lihat Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="imagePreviewModalImg" src="" alt="Gambar" class="img-fluid" style="max-height: 500px;">
                </div>
            </div>
        </div>
    </div>

    <script>
        function activateTab(tabId) {
            const sanitizedId = tabId.startsWith('#') ? tabId.substring(1) : tabId;
            const tabLinks = document.querySelectorAll('#LPITab .nav-link');
            const tabContents = document.querySelectorAll('#LPITabContent .tab-pane');

            tabLinks.forEach(link => {
                const target = link.getAttribute('data-bs-target') || '';
                const targetId = target.startsWith('#') ? target.substring(1) : target;
                const isActive = targetId === sanitizedId;

                link.classList.toggle('active', isActive);
                link.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            tabContents.forEach(content => {
                const isActive = content.id === sanitizedId;
                content.classList.toggle('show', isActive);
                content.classList.toggle('active', isActive);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('lpiForm');
            const saveUrl = "{{ route('special-vessel-application-new.laporan-lpi.save', $application->id) }}";
            const submitUrl = "{{ route('special-vessel-application-new.laporan-lpi.submit', $application->id) }}";

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                });
            }

            const tabLinks = document.querySelectorAll('#LPITab .nav-link');
            tabLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-bs-target');
                    if (target) {
                        activateTab(target);
                    }
                });
            });

            const activeLink = document.querySelector('#LPITab .nav-link.active');
            if (activeLink) {
                const target = activeLink.getAttribute('data-bs-target');
                if (target) {
                    activateTab(target);
                }
            }

            window.submitLpiForm = async function (action, options = {}) {
                if (!form) {
                    console.error('LPI form not found');
                    return;
                }

                const stayOnTab = options.stayOnTab || null;
                const confirmMessage = options.confirmMessage || null;

                if (action === 'submit' && confirmMessage && !window.confirm(confirmMessage)) {
                    return;
                }

                if (form.dataset.submitting === 'true') {
                    return;
                }

                form.dataset.submitting = 'true';

                const formData = new FormData(form);
                formData.append('action', action);

                const csrfTokenInput = form.querySelector('input[name="_token"]');
                const csrfToken = csrfTokenInput ? csrfTokenInput.value : '';

                try {
                    const response = await fetch(action === 'submit' ? submitUrl : saveUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok || !data || data.success !== true) {
                        let message = data && data.message ? data.message : 'Ralat semasa memproses borang.';

                        if (data && data.errors) {
                            const errorMessages = Object.values(data.errors).flat();
                            if (errorMessages.length > 0) {
                                message = errorMessages.join('\n');
                            }
                        }

                        throw new Error(message);
                    }

                    if (action === 'submit') {
                        alert(data.message || 'Borang LPI berjaya dihantar.');
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        } else {
                            window.location.reload();
                        }
                    } else {
                        if (stayOnTab) {
                            activateTab(stayOnTab);
                        }
                        alert(data.message || 'Borang LPI berjaya disimpan.');
                    }
                } catch (error) {
                    console.error('Submit LPI error:', error);
                    alert(error.message || 'Ralat semasa memproses borang.');
                    if (stayOnTab) {
                        activateTab(stayOnTab);
                    }
                } finally {
                    form.dataset.submitting = 'false';
                }
            };
        });
    </script>
@endsection
@push('styles')
    <style type="text/css">
        .btn-custom {
            background-color: #28a745;
            color: white;
        }

        .btn-custom:hover {
            background-color: #218838;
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

        /* Allow navigation between tabs */
        .nav-tabs .nav-link {
            cursor: pointer;
        }

        .applicant-info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .info-value {
            color: #212529;
            margin-bottom: 0;
        }

        .file-upload-container {
            position: relative;
        }

        .file-view-link {
            margin-left: 10px;
            font-size: 0.9em;
        }

        .file-view-link a {
            color: #007bff;
            text-decoration: none;
        }

        .file-view-link a:hover {
            text-decoration: underline;
        }

        .file-status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 500;
        }

        .file-status.uploaded {
            background-color: #d4edda;
            color: #155724;
        }

        .file-status.not-uploaded {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
@endpush