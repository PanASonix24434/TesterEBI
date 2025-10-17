@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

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

    /* Sequential tab flow - disable direct tab clicks initially */
    .nav-tabs .nav-link {
        cursor: pointer;
    }
    
    .nav-tabs .nav-link.locked {
        pointer-events: none;
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .nav-tabs .nav-link.locked:hover {
        background-color: #f8f9fa !important;
        border-color: #dee2e6 !important;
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
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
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
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value">
                                <b class="approval-no-link" style="cursor: pointer; color: #007bff; text-decoration: underline;" 
                                   data-bs-toggle="modal" data-bs-target="#approvalModal" 
                                   data-document-url="{{ isset($application->general_arrangement_path) && $application->general_arrangement_path ? Storage::url($application->general_arrangement_path) : '' }}">
                                    {{ $application->approval_no ?? '-' }}
                                </b>
                            </p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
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
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.maklumat-vesel')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.maklumat-enjin')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.maklumat-peralatan')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.peralatan-pelayaran')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.peralatan-keselamatan')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.kelengkapan-menangkap-ikan')
                        @include('app.VeselZonAB.BDN.pegawai.17_borangLpi.partials.butiran-pemeriksaan')

                    </div>

                </div>

                <!-- Dynamic Form Action Buttons -->
                <div class="card-footer text-center">
                    <div class="d-flex justify-content-center gap-3" id="form-buttons" style="display: none;">
                        <!-- Buttons are now handled in individual tab partials -->
                    </div>
                </div>
            </form>
        </div>
                </div>
            </div>

<script>
// Form validation function for LPI form
function validateLPIForm() {
    const errors = [];
    const fieldMappings = {
        // Maklumat Vesel - Required fields
        'ditebuk': 'Ditebuk',
        'dicat_terang_vesel': 'Dicat dengan terang',
        'di_atas_bumbung': 'Di atas bumbung',
        'paku_penanda_lebar': 'Paku penanda lebar',
        'tanda_di_bahagian_laluan': 'Tanda di bahagian laluan',
        'tin_plate_ada': 'Tin Plate - Ada',
        'dipasang': 'Tin Plate - Dipasang',
        'kod_zon': 'Kod Zon',
        'huruf_kod_zon': 'Huruf Kod Zon',
        'panjang': 'Panjang (m)',
        'lebar': 'Lebar (m)',
        'dalam': 'Dalam (m)',
        'ukuran_a': 'Ukuran A (m)',
        'ukuran_b': 'Ukuran B (m)',
        'ukuran_c': 'Ukuran C (m)',
        'ukuran_d': 'Ukuran D (m)',
        'ukuran_e': 'Ukuran E (m)',
        'ukuran_f': 'Ukuran F (m)',
        'gambar_keseluruhan': 'Gambar Keseluruhan',
        'gambar_sisi_kiri': 'Gambar Sisi Kiri',
        
        // Maklumat Enjin - Required fields
        'jenama': 'Jenama',
        'model': 'Model',
        'turbo': 'Turbo',
        'no_enjin': 'No. Enjin',
        'penandaan_pev': 'Penandaan Enjin Vesel (PEV)',
        'gambar_enjin': 'Gambar Enjin',
        'gambar_no_enjin': 'Gambar No. Enjin',
        
        // Peralatan Pelayaran - Required fields
        'status_lampu': 'Lampu Pelayaran - Status',
        'status_mtu': 'MTU - Status',
        'status_ais': 'AIS - Status',
        'status_gps': 'GPS - Status',
        'status_cctv': 'CCTV/EMS - Status',
        
        // Peralatan Keselamatan - Required fields
        'status_jaket': 'Jaket keselamatan - Status',
        'status_boya': 'Boya keselamatan - Status',
        'status_alat': 'Alat pemadam api - Status',
        'status_rakit': 'Rakit Keselamatan - Status',
        'status_radio': 'Radio Wireless - Status'
    };

    Object.keys(fieldMappings).forEach(fieldName => {
        // Handle file inputs
        if (fieldName.startsWith('gambar_')) {
            const fileInput = document.querySelector(`input[name="${fieldName}"]`);
            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                errors.push(fieldMappings[fieldName]);
            }
        } 
        // Handle select inputs (dropdowns)
        else if (fieldName.includes('status_') || fieldName === 'jenama' || fieldName === 'turbo' || fieldName === 'penandaan_pev' || 
                 fieldName === 'ditebuk' || fieldName === 'dicat_terang_vesel' || fieldName === 'di_atas_bumbung' ||
                 fieldName === 'paku_penanda_lebar' || fieldName === 'tanda_di_bahagian_laluan' || 
                 fieldName === 'tin_plate_ada' || fieldName === 'dipasang' || fieldName === 'kod_zon' || 
                 fieldName === 'huruf_kod_zon') {
            const select = document.querySelector(`select[name="${fieldName}"]`);
            if (!select || !select.value || select.value.trim() === '' || select.value === 'null') {
                errors.push(fieldMappings[fieldName]);
            }
        } 
        // Handle text/number inputs
        else {
            const input = document.querySelector(`input[name="${fieldName}"], textarea[name="${fieldName}"]`);
            if (!input || !input.value || input.value.trim() === '') {
                errors.push(fieldMappings[fieldName]);
            }
        }
    });
    
    return errors;
}

function showValidationModal(errors) {
    const validationErrors = document.getElementById('validationErrors');
    validationErrors.innerHTML = '';
    
    errors.forEach(error => {
        const li = document.createElement('li');
        li.innerHTML = `<i class="fas fa-times-circle text-danger me-2"></i>${error}`;
        li.className = 'mb-2';
        validationErrors.appendChild(li);
    });

    const validationModal = new bootstrap.Modal(document.getElementById('validationModal'));
    validationModal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    // Sequential Tab Flow Implementation
    const tabOrder = [
        'maklumatveselLPI-tab',
        'maklumatenjin-tab', 
        'maklumatperalatan-tab',
        'alatpelayaran-tab',
        'alatkeselamatan-tab',
        'kelengkapan-tab',
        'butiranpemeriksaan-tab'
    ];
    
    let currentTabIndex = 0;
    let allTabsUnlocked = false;
    
    // Initialize tab locking
    function initializeTabLocking() {
        const tabButtons = document.querySelectorAll('#LPITab .nav-link');
        
        // Lock all tabs except the first one
        tabButtons.forEach((btn, index) => {
            if (index > 0) {
                btn.classList.add('locked');
            }
        });
        
        // Prevent direct tab clicks initially
        tabButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!allTabsUnlocked && this.classList.contains('locked')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    }
    
    // Function to show a specific tab
    function showTab(tabId) {
        // Remove active from all tabs
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.classList.remove('active');
            tab.setAttribute('aria-selected', 'false');
        });
        
        // Hide all tab content
        document.querySelectorAll('.tab-pane').forEach(content => {
            content.classList.remove('show', 'active');
        });
        
        // Activate selected tab
        const targetTab = document.getElementById(tabId);
        if (targetTab) {
            targetTab.classList.add('active');
            targetTab.setAttribute('aria-selected', 'true');
            
            // Show corresponding content
            const targetId = targetTab.getAttribute('data-bs-target');
            const targetContent = document.querySelector(targetId);
            if (targetContent) {
                targetContent.classList.add('show', 'active');
            }
            
            // Update current tab index
            currentTabIndex = tabOrder.indexOf(tabId);
        }
    }
    
    // Function to unlock next tab
    function unlockNextTab() {
        if (currentTabIndex < tabOrder.length - 1) {
            const nextTabId = tabOrder[currentTabIndex + 1];
            const nextTab = document.getElementById(nextTabId);
            if (nextTab) {
                nextTab.classList.remove('locked');
            }
        }
    }
    
    // Function to unlock all tabs (when reaching the last tab)
    function unlockAllTabs() {
        allTabsUnlocked = true;
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.classList.remove('locked');
        });
    }
    
    // Global function to handle tab navigation (for buttons)
    window.navigateToTab = function(tabId) {
        if (allTabsUnlocked || tabOrder.indexOf(tabId) <= currentTabIndex) {
            showTab(tabId);
        }
    };

    // Function to navigate to next tab without saving
    window.navigateToNextTab = function() {
        if (currentTabIndex < tabOrder.length - 1) {
            const nextTabId = tabOrder[currentTabIndex + 1];
            showTab(nextTabId);
            unlockNextTab();
            
            // If we've reached the last tab, unlock all tabs
            if (currentTabIndex === tabOrder.length - 1) {
                unlockAllTabs();
            }
        }
    };
    
    // Initialize the tab locking system
    initializeTabLocking();

    // Global function to handle all button actions
    window.submitForm = function(action) {
        // Validate form for submit action (Hantar button)
        if (action === 'submit') {
            const errors = validateLPIForm();
            if (errors.length > 0) {
                showValidationModal(errors);
                return;
            }
            
            if (!confirm('Adakah anda pasti untuk menghantar borang ini? Ini akan mengadvance workflow ke stage seterusnya.')) {
                return;
            }
        }
        
        const form = document.getElementById('lpiForm');
        const formData = new FormData(form);
        
        let url;
        let successMessage;
        let redirectUrl;
        
        switch(action) {
            case 'save':
                url = "{{ route('mppi-vessel-application-veselzonab.lpi-form.save', $application->id) }}";
                successMessage = 'Borang LPI berjaya disimpan!';
                redirectUrl = "{{ route('mppi-vessel-application-veselzonab.lpi-form.index') }}";
                break;
                
            case 'next':
                // Just navigate to next tab without saving
                navigateToNextTab();
                return;
                
            case 'submit':
                url = "{{ route('mppi-vessel-application-veselzonab.lpi-form.save', $application->id) }}";
                successMessage = 'Borang LPI berjaya dihantar dan workflow berjaya diadvance!';
                redirectUrl = "{{ route('mppi-vessel-application-veselzonab.lpi-form.index') }}";
                break;
                
            default:
                console.error('Unknown action:', action);
                return;
        }
        
        // Show loading state
        const button = event.target;
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sedang Memproses...';
        button.disabled = true;
        
        // Submit form via AJAX
        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'HTTP error ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert(successMessage);
                
                // Handle navigation for 'next' action
                if (action === 'next') {
                    // Navigate to next tab based on current active tab
                    const currentTab = document.querySelector('.nav-link.active');
                    if (currentTab) {
                        const currentTabId = currentTab.getAttribute('id');
                        let nextTabId;
                        
                        // Define tab navigation sequence
                        switch(currentTabId) {
                            case 'maklumatveselLPI-tab':
                                nextTabId = 'maklumatenjin-tab';
                                break;
                            case 'maklumatenjin-tab':
                                nextTabId = 'maklumatperalatan-tab';
                                break;
                            case 'maklumatperalatan-tab':
                                nextTabId = 'alatpelayaran-tab';
                                break;
                            case 'alatpelayaran-tab':
                                nextTabId = 'alatkeselamatan-tab';
                                break;
                            case 'alatkeselamatan-tab':
                                nextTabId = 'kelengkapan-tab';
                                break;
                            case 'kelengkapan-tab':
                                nextTabId = 'butiranpemeriksaan-tab';
                                break;
                            default:
                                console.log('Unknown current tab:', currentTabId);
                                return;
                        }
                        
                        // Navigate to next tab
                        const nextTabElement = document.getElementById(nextTabId);
                        if (nextTabElement) {
                            // Remove active class from all tabs
                            document.querySelectorAll('.nav-link').forEach(tab => {
                                tab.classList.remove('active');
                                tab.setAttribute('aria-selected', 'false');
                            });
                            
                            // Add active class to next tab
                            nextTabElement.classList.add('active');
                            nextTabElement.setAttribute('aria-selected', 'true');
                            
                            // Hide all tab content
                            document.querySelectorAll('.tab-pane').forEach(content => {
                                content.classList.remove('show', 'active');
                            });
                            
                            // Show the next tab content
                            const targetId = nextTabElement.getAttribute('data-bs-target');
                            const targetContent = document.querySelector(targetId);
                            if (targetContent) {
                                targetContent.classList.add('show', 'active');
                            }
                        }
                    }
                } else if (redirectUrl) {
                    // Redirect if specified (for save and submit actions)
                    window.location.href = redirectUrl;
                }
            } else {
                alert('Gagal memproses borang: ' + (data.message || 'Ralat tidak diketahui'));
            }
        })
        .catch(error => {
            console.error('Error processing form:', error);
            alert('Ralat teknikal: ' + (error.message || 'Ralat tidak diketahui'));
        })
        .finally(() => {
            // Restore button state
            button.innerHTML = originalText;
            button.disabled = false;
        });
    };
    
    // Global function for "Kembali" button navigation
    window.navigateToPreviousTab = function() {
        if (currentTabIndex > 0) {
            const prevTabId = tabOrder[currentTabIndex - 1];
            showTab(prevTabId);
        }
    };
});
</script>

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

        // Initialize field states on page load
        initializeFieldStates();
    });

    // Function to toggle Lampu fields
    function toggleLampuFields() {
        const statusSelect = document.getElementById('status_lampu');
        const quantityInput = document.getElementById('kuantiti_lampu');
        const conditionSelect = document.getElementById('keadaan_lampu');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle MTU fields
    function toggleMTUFields() {
        const statusSelect = document.getElementById('status_mtu');
        const quantityInput = document.getElementById('kuantiti_mtu');
        const conditionSelect = document.getElementById('keadaan_mtu');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle AIS fields
    function toggleAISFields() {
        const statusSelect = document.getElementById('status_ais');
        const quantityInput = document.getElementById('kuantiti_ais');
        const conditionSelect = document.getElementById('keadaan_ais');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle GPS fields
    function toggleGPSFields() {
        const statusSelect = document.getElementById('status_gps');
        const quantityInput = document.getElementById('kuantiti_gps');
        const conditionSelect = document.getElementById('keadaan_gps');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle CCTV fields
    function toggleCCTVFields() {
        const statusSelect = document.getElementById('status_cctv');
        const quantityInput = document.getElementById('kuantiti_cctv');
        const conditionSelect = document.getElementById('keadaan_cctv');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Initialize field states based on current values
    function initializeFieldStates() {
        // Check if there are existing values and enable/disable fields accordingly
        setTimeout(() => {
            toggleLampuFields();
            toggleMTUFields();
            toggleAISFields();
            toggleGPSFields();
            toggleCCTVFields();
            toggleJaketFields();
            toggleBoyaFields();
            toggleAlatFields();
            toggleRakitFields();
            toggleRadioFields();
            toggleTurboFields();
            togglePEVFields();
        }, 100);
    }

    // Function to toggle Jaket fields
    function toggleJaketFields() {
        console.log('toggleJaketFields called');
        const statusSelect = document.getElementById('status_jaket');
        const quantityInput = document.getElementById('kuantiti_jaket');
        const conditionSelect = document.getElementById('keadaan_jaket');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle Boya fields
    function toggleBoyaFields() {
        const statusSelect = document.getElementById('status_boya');
        const quantityInput = document.getElementById('kuantiti_boya');
        const conditionSelect = document.getElementById('keadaan_boya');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle Alat Pemadam Api fields
    function toggleAlatFields() {
        console.log('toggleAlatFields called');
        const statusSelect = document.getElementById('status_alat');
        const quantityInput = document.getElementById('kuantiti_alat');
        const conditionSelect = document.getElementById('keadaan_alat');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle Rakit fields
    function toggleRakitFields() {
        const statusSelect = document.getElementById('status_rakit');
        const quantityInput = document.getElementById('kuantiti_rakit');
        const conditionSelect = document.getElementById('keadaan_rakit');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle Radio fields
    function toggleRadioFields() {
        const statusSelect = document.getElementById('status_radio');
        const quantityInput = document.getElementById('kuantiti_radio');
        const conditionSelect = document.getElementById('keadaan_radio');
        
        if (statusSelect.value === '1') { // Ada
            quantityInput.disabled = false;
            conditionSelect.disabled = false;
            quantityInput.required = true;
            conditionSelect.required = true;
        } else {
            quantityInput.disabled = true;
            conditionSelect.disabled = true;
            quantityInput.required = false;
            conditionSelect.required = false;
            quantityInput.value = '';
            conditionSelect.value = '';
        }
    }

    // Function to toggle Turbo fields
    function toggleTurboFields() {
        const turboSelect = document.getElementById('turbo');
        const kuasaKudaInput = document.querySelector('input[name="kuasa_kuda"]');
        
        if (turboSelect.value === '1') { // Ada
            kuasaKudaInput.disabled = false;
            kuasaKudaInput.required = true;
        } else {
            kuasaKudaInput.disabled = true;
            kuasaKudaInput.required = false;
            kuasaKudaInput.value = '';
        }
    }

    // Function to toggle PEV fields
    function togglePEVFields() {
        const pevSelect = document.getElementById('penandaan_pev');
        const pevNoInput = document.getElementById('no_pev');
        
        if (pevSelect.value === '1') { // Ada
            pevNoInput.disabled = false;
            pevNoInput.required = true;
        } else {
            pevNoInput.disabled = true;
            pevNoInput.required = false;
            pevNoInput.value = '';
        }
    }

    // Approval Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const approvalModal = document.getElementById('approvalModal');
        const approvalModalBody = document.getElementById('approvalModalBody');
        const approvalNoLinks = document.querySelectorAll('.approval-no-link');

        approvalNoLinks.forEach(link => {
            link.addEventListener('click', function() {
                const documentUrl = this.getAttribute('data-document-url');
                
                if (documentUrl && documentUrl !== '') {
                    // Show loading spinner
                    approvalModalBody.innerHTML = `
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuatkan dokumen...</p>
                        </div>
                    `;
                    
                    // Load PDF document
                    setTimeout(() => {
                        approvalModalBody.innerHTML = `
                            <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                        `;
                    }, 500);
                } else {
                    // Show no document message
                    approvalModalBody.innerHTML = `
                        <div class="text-center">
                            <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                        </div>
                    `;
                }
            });
        });

        // Reset modal content when closed
        approvalModal.addEventListener('hidden.bs.modal', function () {
            approvalModalBody.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
                </div>
            `;
        });
    });
    
</script>
@endsection

<!-- Validation Modal -->
<div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title text-white" id="validationModalLabel">
          <i class="fas fa-exclamation-triangle"></i> Maklumat Tidak Lengkap
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar laporan:</p>
        <ul id="validationErrors" class="list-unstyled mb-0">
          <!-- Validation errors will be populated here -->
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Approval Document Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
    <div class="modal-content" style="border: none; box-shadow: none;">
      <div class="modal-header" style="border: none; background: #f8f9fa;">
        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 ms-2">Memuatkan dokumen...</p>
        </div>
      </div>
    </div>
  </div>
</div>

