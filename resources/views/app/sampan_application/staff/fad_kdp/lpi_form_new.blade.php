@extends('layouts.app')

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
                        <small>Laporan LPI - FA(D)</small>
                    </div>
                </div>
            </div>

            <!-- Applicant Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="javascript:void(0);" enctype="multipart/form-data" id="lpiForm">
                @csrf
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
                            <span class="nav-link" id="maklumatperalatan-tab" data-bs-target="#maklumatperalatan" type="button"
                                aria-controls="maklumatperalatan" aria-selected="false">
                                Maklumat Peralatan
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

                        <!-- Include all tab partials -->
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-vesel')
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-enjin')
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-peralatan')
                        @include('app.sampan_application.staff.fad_kdp.partials.peralatan-pelayaran')
                        @include('app.sampan_application.staff.fad_kdp.partials.peralatan-keselamatan')
                        @include('app.sampan_application.staff.fad_kdp.partials.kelengkapan-menangkap-ikan')
                        @include('app.sampan_application.staff.fad_kdp.partials.butiran-pemeriksaan')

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
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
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
    // Prevent form from being submitted normally
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('lpiForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submit prevented - use JavaScript buttons instead');
            });
        }

        // Setup tab navigation
        const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                tabLinks.forEach(tab => {
                    tab.classList.remove('active');
                    tab.setAttribute('aria-selected', 'false');
                });
                
                // Add active class to clicked tab
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');
                
                // Hide all tab content
                const tabContents = document.querySelectorAll('.tab-pane');
                tabContents.forEach(content => {
                    content.classList.remove('show', 'active');
                });
                
                // Show the target tab content
                const targetId = this.getAttribute('data-bs-target');
                const targetContent = document.querySelector(targetId);
                if (targetContent) {
                    targetContent.classList.add('show', 'active');
                }
            });
        });

// Handle "Next" buttons (go to next tab)
document.querySelectorAll('.nextBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        const currentTrigger = document.querySelector('.nav-tabs .nav-link.active');
        const nextTrigger = currentTrigger.parentElement.nextElementSibling?.querySelector('.nav-link');
        if (nextTrigger) {
            const nextTab = new bootstrap.Tab(nextTrigger);
            nextTab.show();
        }
    });
});

// Handle "Prev" buttons (go to previous tab)
document.querySelectorAll('.prevBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        const currentTrigger = document.querySelector('.nav-tabs .nav-link.active');
        const prevTrigger = currentTrigger.parentElement.previousElementSibling?.querySelector('.nav-link');
        if (prevTrigger) {
            const prevTab = new bootstrap.Tab(prevTrigger);
            prevTab.show();
        }
    });
});

        
    });
</script>
@endsection

