@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Preserve existing title and header styles */
        h1, h2, h3, h4, h5, h6 {
            margin-bottom: 0.5rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .page-header h1,
        .page-header h2,
        .page-header h3 {
            color: inherit;
            margin-bottom: 0;
        }

        /* Main layout containers with overflow fix */
        #app-content {
            width: 100%;
            position: relative;
        }

        .app-content-area {
            width: 100%;
            padding: 20px;
            overflow: visible;
        }
        
        .container-fluid {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0 20px;
            box-sizing: border-box;
            overflow-x: hidden;
        }

        /* Content wrapper fixes */
        .row {
            margin-right: 0;
            margin-left: 0;
            width: 100%;
        }

        /* Make content area flexible */
        .col-12.col-lg-8 {
            width: 100%;
            max-width: 100%;
            padding: 0 15px;
            box-sizing: border-box;
        }

        /* Table with horizontal scroll when needed */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0;
            padding: 0;
        }

        /* Card styles with proper spacing */
        .card {
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            overflow: hidden;
        }

        .card-header {
            padding: 1rem 1.25rem;
            margin: 0;
            background-color: inherit;
            border-bottom: 1px solid rgba(0,0,0,0.125);
        }

        .card-body {
            padding: 1.25rem;
        }

        /* Responsive grid fixes */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -10px;
            margin-left: -10px;
        }

        .col-12 {
            position: relative;
            width: 100%;
            padding-right: 10px;
            padding-left: 10px;
        }

        /* Button visibility fix */
        .btn {
            position: relative;
            display: inline-block;
            white-space: nowrap;
        }

        /* Original styles preserved */
        .full-width-card {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .full-width-container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Navigation buttons and responsive layout */
        .btn {
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 140px;
            padding: 0.5rem 1.5rem;
        }

        .btn i {
            margin-right: 0.5rem;
        }

        .d-flex.flex-wrap.gap-2 {
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .container-fluid {
                margin-left: 10px;
                margin-right: 10px;
            }
            
            .btn {
                padding: 0.375rem 1rem;
                font-size: 0.875rem;
                width: auto;
                min-width: 120px;
            }

            .d-flex.flex-wrap.gap-2 {
                gap: 0.5rem !important;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 0 10px;
            }
            
            .app-content-area {
                padding: 10px;
            }

            .col-12.col-lg-8 {
                padding: 0 5px;
            }

            .card-body {
                padding: 15px 10px;
            }

            .btn {
                width: auto;
                min-width: auto;
                padding: 0.375rem 0.75rem;
            }
        }

        /* Ensure form elements don't overflow */
        .form-control, .form-select {
            max-width: 100%;
            width: 100%;
            box-sizing: border-box;
        }

    </style>
@endpush

@section('content')
<form id="form-profile-update" method="POST" enctype="multipart/form-data" action="{{ route('profile.storeprofileuser') }}">
    @csrf
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
        <div class="container-fluid full-width-container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="">Permohonan Perolehan Vesel SKL (Bina Baru Dalam Negara)</h3>
                    </div>
                </div>
            </div>
                <!-- row -->
                <div class="row">
                    <div class="col-12 col-lg-8 width-full">
                        <!-- card -->
                        <div class="card mb-4 full-width-card">
                            {{-- Blue Header Section --}}
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" style="background-color: #007bff !important;">
                                <h5 class="mb-0 text-white">Senarai Lesen SKL</h5>
                                <button type="button" class="btn btn-light btn-sm" id="btn_tambah" onclick="handleTambah()" disabled>
                                    <i class="fas fa-plus"></i> Tambah
                                </button>
                            </div>
                            
                            {{-- Filter Section --}}
                            <div class="card-body" style="background-color: white;">
                                <div class="row align-items-end mb-3">
                                    <div class="col-md-4">
                                        <label for="selected_skl" class="form-label mb-2"><strong>Pilih Lesen SKL Untuk Permohonan Vesel yang Baru</strong></label>
                                        <select class="form-select" id="selected_skl" name="selected_skl" onchange="loadSelectedSklDetails()">
                                            <option value="">Pilih Lesen SKL...</option>
                                            @if(isset($user_skl_licenses) && count($user_skl_licenses) > 0)
                                                @foreach($user_skl_licenses as $skl)
                                                    <option value="{{ $skl->id }}"
                                                            data-no-lesen="{{ $skl->no_lesen_skl }}"
                                                            data-quota-used="{{ $skl->getCurrentVesselCount() }}"
                                                            data-quota-total="{{ $skl->kuota_maksimum }}"
                                                            data-quota-full="{{ $skl->isQuotaFull() ? 'true' : 'false' }}">
                                                        {{ $skl->no_lesen_skl }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label mb-2"><strong>Baki Kuota</strong></label>
                                        <div class="d-flex align-items-center">
                                            <span id="baki_kuota_display" class="form-control bg-light">-</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                            </div>
                            {{-- Table Section --}}
                            <div class="card-body" style="padding: 0%; background-color: white;" id="vessel_list_section">
                                <div class="table-responsive">
                                    <table class="table mb-0 table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%"><b>Bil</b></th>
                                                <th width="30%"><b>No. Pendaftaran Vessel</b></th>
                                                <th width="30%"><b>Keluasan Projek</b></th>
                                                <th width="35%"><b>Paparan</b></th>
                                            </tr>
                                        </thead>
                                        <tbody id="vessel_table_body">
                                            <!-- Vessel data will be populated here by JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="no_vessel_message" class="text-center text-muted py-5">
                                    <p>Tiada vesel didaftarkan.</p>
                                    <small>Sila pilih lesen SKL untuk melihat senarai vesel.</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

@endsection

@push('scripts')
<script>
    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });

    // Load selected SKL details
    function loadSelectedSklDetails() {
        const selectedSkl = document.getElementById('selected_skl');
        const bakiKuotaDisplay = document.getElementById('baki_kuota_display');
        const btnTambah = document.getElementById('btn_tambah');

        if (!selectedSkl.value) {
            bakiKuotaDisplay.textContent = '-';
            if (btnTambah) btnTambah.disabled = true;
            clearVesselDisplay();
            return;
        }

        const selectedOption = selectedSkl.options[selectedSkl.selectedIndex];
        const quotaUsed = parseInt(selectedOption.getAttribute('data-quota-used') || '0');
        const quotaTotal = parseInt(selectedOption.getAttribute('data-quota-total') || '0');
        const isQuotaFull = selectedOption.getAttribute('data-quota-full') === 'true';

        // Update quota display
        bakiKuotaDisplay.textContent = quotaUsed + '/' + quotaTotal;

        // Enable/Disable Tambah button based on quota
        if (btnTambah) {
            if (isQuotaFull || quotaUsed >= quotaTotal) {
                btnTambah.disabled = true;
                btnTambah.title = 'Kuota penuh - tidak boleh menambah vesel baru';
            } else {
                btnTambah.disabled = false;
                btnTambah.title = 'Tambah permohonan vesel baru';
            }
        }

        // Load vessels for this SKL
        loadVesselsForSkl(selectedSkl.value);
    }

    // Handle Tambah button click - navigate to senarai page with selected SKL
    function handleTambah() {
        const selectedSkl = document.getElementById('selected_skl');

        if (!selectedSkl.value) {
            alert('Sila pilih lesen SKL terlebih dahulu');
            return;
        }

        // Navigate to senarai permohonan page with selected SKL ID
        window.location.href = '/permohonanperolehanveselskl/permohonan/senarai?skl_id=' + selectedSkl.value;
    }
    
    // Show SKL registration form (Scenario 2) - moved to line 659
    
    // Hide SKL registration form - moved to line 669
    
    // Create new SKL (Scenario 2)
    function createNewSkl() {
        const formData = new FormData();
        formData.append('no_lesen_skl', document.getElementById('new_skl_no').value);
        formData.append('keluasan', document.getElementById('new_skl_keluasan').value);
        formData.append('jenis_sistem_kultur_laut', document.getElementById('new_skl_jenis_sistem').value);
        formData.append('jenis_ternakan', document.getElementById('new_skl_jenis_ternakan').value);
        formData.append('lokasi', document.getElementById('new_skl_lokasi').value);
        formData.append('tarikh_keluar', document.getElementById('new_skl_tarikh_mula').value);
        formData.append('tarikh_tamat', document.getElementById('new_skl_tarikh_tamat').value);
        
        const sijilFile = document.getElementById('new_skl_sijil').files[0];
        if (sijilFile) {
            formData.append('sijil_skl', sijilFile);
        }
        
        fetch('/api/skl/create', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('Lesen SKL berjaya didaftarkan! Sila pilih lesen SKL dari dropdown dan klik "Seterusnya" untuk meneruskan permohonan.');
                hideSklForm();
                
                // Add the new SKL to dropdown
                const dropdown = document.getElementById('selected_skl');
                if (dropdown && data.skl) {
                    const option = document.createElement('option');
                    option.value = data.skl.id;
                    option.textContent = data.skl.no_lesen_skl;
                    option.setAttribute('data-no-lesen', data.skl.no_lesen_skl);
                    option.setAttribute('data-quota-used', '0');
                    option.setAttribute('data-quota-total', data.skl.kuota_maksimum || '5');
                    option.setAttribute('data-quota-full', 'false');
                    dropdown.appendChild(option);
                    
                    // Auto-select the newly created SKL
                    dropdown.value = data.skl.id;
                    
                    // Load details for the newly selected SKL
                    loadSelectedSklDetails();
                    
                    // Ensure button is enabled after selection
                    const btnSeterusnya = document.getElementById('btn_seterusnya');
                    if (btnSeterusnya) {
                        btnSeterusnya.disabled = false;
                        console.log('Seterusnya button enabled after SKL creation');
                    }
                }
            } else {
                alert('Ralat: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error creating SKL:', error);
            if (error.errors) {
                let errorMessages = [];
                Object.keys(error.errors).forEach(field => {
                    errorMessages.push(field + ': ' + error.errors[field].join(', '));
                });
                alert('Ralat validasi:\n' + errorMessages.join('\n'));
            } else if (error.message) {
                alert('Ralat: ' + error.message);
            } else {
                alert('Ralat berlaku semasa mendaftar lesen SKL.');
            }
        });
    }

    function loadVesselsForSkl(sklId) {
        console.log('Loading vessels for SKL ID:', sklId);
        // Make AJAX request to get vessels for the selected SKL
        fetch(`/api/skl/${sklId}/vessels`)
            .then(response => response.json())
            .then(data => {
                console.log('Vessels API response:', data);
                if (data.success) {
                    console.log('Found vessels:', data.vessels.length);
                    updateVesselList(data.vessels || []);
                } else {
                    console.error('Error loading vessels:', data.message);
                    clearVesselDisplay();
                }
            })
            .catch(error => {
                console.error('Error loading vessels:', error);
                clearVesselDisplay();
            });
    }
    
    // Show quota full message
    function showQuotaFullMessage() {
        const vesselSection = document.getElementById('vessel_list_section');
        vesselSection.innerHTML = `
            <div class="text-center py-4">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <h5>Kuota Vesel Penuh</h5>
                    <p>Lesen SKL ini telah mencapai kuota maksimum vesel. Tidak dapat menambah vesel baharu.</p>
                </div>
            </div>
        `;
    }
    
    // Hide quota full message
    function hideQuotaFullMessage() {
        // Reset vessel list section to normal table view
        const vesselSection = document.getElementById('vessel_list_section');
        vesselSection.innerHTML = `
            <div class="table-responsive">
                <table class="table mb-0 table-centered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th><b>Bil</b></th>
                            <th><b>No. Pendaftaran Vessel</b></th>
                        </tr>
                    </thead>
                    <tbody id="vessel_table_body">
                        <!-- Vessel data will be populated here by JavaScript -->
                    </tbody>
                </table>
            </div>
        `;
    }

    // Update quota display section (deprecated - keeping for compatibility)
    function updateQuotaDisplay(quotaData) {
        // This function is deprecated but kept for compatibility
        console.log('updateQuotaDisplay called with:', quotaData);
    }

    // Update vessel list table
    function updateVesselList(vessels) {
        console.log('updateVesselList called with:', vessels);
        const vesselTableBody = document.getElementById('vessel_table_body');
        const noVesselMessage = document.getElementById('no_vessel_message');
        
        console.log('vessel_table_body element:', vesselTableBody);
        console.log('no_vessel_message element:', noVesselMessage);
        
        if (!vesselTableBody) {
            console.error('vessel_table_body element not found!');
            return;
        }

        // Clear existing rows
        vesselTableBody.innerHTML = '';
        
        if (vessels && vessels.length > 0) {
            console.log('Adding', vessels.length, 'vessels to table');
            vessels.forEach((vessel, index) => {
                const row = createVesselRow(vessel, index + 1);
                vesselTableBody.appendChild(row);
                console.log('Added vessel row:', vessel.no_pendaftaran);
            });
            
            if (noVesselMessage) {
                noVesselMessage.style.display = 'none';
            }
        } else {
            console.log('No vessels to display');
            if (noVesselMessage) {
                noVesselMessage.style.display = 'block';
            }
        }
    }

    // Create vessel table row
    function createVesselRow(vessel, index) {
        const row = document.createElement('tr');
        row.style.cursor = 'pointer';

        // Get the current selected SKL ID
        const selectedSkl = document.getElementById('selected_skl');
        const sklId = selectedSkl ? selectedSkl.value : '';

        row.innerHTML = `
            <td>${index}</td>
            <td>${vessel.no_pendaftaran || '-'}</td>
            <td>${vessel.keluasan_projek ? vessel.keluasan_projek + ' m²' : '-'}</td>
            <td>
                <button type="button" class="btn btn-sm" style="background-color: transparent; border: none;" onclick="viewVesselDetails('${sklId}')">
                    <i class="fas fa-search" style="color: #000;"></i>
                </button>
            </td>
        `;
        return row;
    }

    function viewVesselDetails(sklId) {
        if (!sklId) {
            alert('Sila pilih lesen SKL terlebih dahulu');
            return;
        }

        // Navigate to senarai permohonan page with selected SKL ID
        window.location.href = '/permohonanperolehanveselskl/permohonan/senarai?skl_id=' + sklId;
    }

    // Show loading state
    function showLoadingState() {
        const statusLesen = document.getElementById('status_lesen');
        const quotaVesel = document.getElementById('quota_vesel');
        
        if (statusLesen) statusLesen.value = 'Memuatkan...';
        if (quotaVesel) quotaVesel.value = 'Memuatkan kuota...';
    }

    // Clear quota display
    function clearQuotaDisplay() {
        const statusLesen = document.getElementById('status_lesen');
        const quotaVesel = document.getElementById('quota_vesel');
        const vesselTableBody = document.getElementById('vessel_table_body');
        const noVesselMessage = document.getElementById('no_vessel_message');
        
        if (statusLesen) statusLesen.value = '';
        if (quotaVesel) quotaVesel.value = '';
        
        if (vesselTableBody) {
            vesselTableBody.innerHTML = '';
        }
        
        if (noVesselMessage) {
            noVesselMessage.style.display = 'none';
        }
    }

    // Show error message
    function showError(message) {
        alert(message);
        clearQuotaDisplay();
    }

    // Show quota modal with detailed information
    function showQuotaModal(noLesenSkl) {
        // Create and show modal with detailed quota breakdown
        const modalHtml = `
            <div class="modal fade" id="quotaModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Butiran Kuota Lesen SKL: ${noLesenSkl}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div id="modal_loading">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                                    <p class="mt-2">Memuatkan maklumat kuota...</p>
                                </div>
                            </div>
                            <div id="modal_content" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        const existingModal = document.getElementById('quotaModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('quotaModal'));
        modal.show();
        
        // Load quota details
        loadQuotaDetails(noLesenSkl);
    }

    // Load detailed quota information for modal
    function loadQuotaDetails(noLesenSkl) {
        fetch('/api/license-quota-details/' + noLesenSkl)
            .then(response => response.json())
            .then(data => {
                const modalLoading = document.getElementById('modal_loading');
                const modalContent = document.getElementById('modal_content');
                
                modalLoading.style.display = 'none';
                modalContent.style.display = 'block';
                
                if (data.success) {
                    displayQuotaDetails(data, modalContent);
                } else {
                    modalContent.innerHTML = '<div class="alert alert-danger">Tidak dapat memuat maklumat kuota</div>';
                }
            })
            .catch(error => {
                const modalLoading = document.getElementById('modal_loading');
                const modalContent = document.getElementById('modal_content');
                
                modalLoading.style.display = 'none';
                modalContent.style.display = 'block';
                modalContent.innerHTML = '<div class="alert alert-danger">Ralat sistem</div>';
            });
    }

    // Display quota details in modal
    function displayQuotaDetails(data, container) {
        const quota = data.quota;
        const vessels = data.vessels || [];
        
        const quotaHtml = `
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h4 class="text-primary">${quota.used}/${quota.total}</h4>
                            <p class="mb-0">Vesel Didaftarkan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-${quota.remaining > 0 ? 'success' : 'warning'}">
                        <div class="card-body text-center">
                            <h4 class="text-${quota.remaining > 0 ? 'success' : 'warning'}">${quota.remaining}</h4>
                            <p class="mb-0">Kuota Tersisa</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <h6>Senarai Vesel Didaftarkan:</h6>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Bil</th>
                            <th>No. Pendaftaran Vessel</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${vessels.length > 0 
                            ? vessels.map((vessel, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td><strong>${vessel.no_pendaftaran || '-'}</strong></td>
                                </tr>
                            `).join('')
                            : '<tr><td colspan="2" class="text-center text-muted">Tiada vesel didaftarkan</td></tr>'
                        }
                    </tbody>
                </table>
            </div>
        `;
        
        container.innerHTML = quotaHtml;
    }

    // Toggle between existing and new SKL license input
    function toggleSklInput() {
        const licenseType = document.getElementById('skl_license_type').value;
        const existingSection = document.getElementById('existing_license_section');
        const newSection = document.getElementById('new_license_section');
        const quotaSection = document.getElementById('quota_section');
        const uploadSection = document.getElementById('upload_section');
        const vesselListSection = document.getElementById('vessel_list_section');
        const noVesselMessage = document.getElementById('no_vessel_message');
        const vesselTableBody = document.getElementById('vessel_table_body');

        if (licenseType === 'existing') {
            // Show existing license dropdown
            existingSection.style.display = 'block';
            newSection.style.display = 'none';
            quotaSection.style.display = 'block';
            uploadSection.style.display = 'none';
            
            // Show vessel list for existing license
            if (vesselTableBody) vesselTableBody.style.display = '';
            noVesselMessage.style.display = 'none';
            
            // Update quota and vessels for selected license
            updateQuotaAndVessels();
            
        } else {
            // Show new license input
            existingSection.style.display = 'none';
            newSection.style.display = 'block';
            quotaSection.style.display = 'none';
            uploadSection.style.display = 'block';
            
            // Hide vessel list for new license
            vesselTableBody.style.display = 'none';
            noVesselMessage.style.display = 'block';
        }
    }

    // Update quota and vessel list based on selected SKL license
    function updateQuotaAndVessels() {
        const selectedOption = document.querySelector('#no_lesen_skl_existing option:checked');
        const quotaInput = document.getElementById('baki_kuota');
        const vesselTableBody = document.getElementById('vessel_table_body');
        
        if (selectedOption) {
            // Update quota
            const quota = selectedOption.getAttribute('data-quota') || '1/3';
            quotaInput.value = quota;
            
            // Update vessel list
            const vessels = selectedOption.getAttribute('data-vessels');
            if (vessels) {
                try {
                    const vesselData = JSON.parse(vessels);
                    updateVesselTable(vesselData);
                } catch (e) {
                    console.error('Error parsing vessel data:', e);
                    updateVesselTable([]);
                }
            } else {
                updateVesselTable([]);
            }
        }
    }

    // Update vessel table with dynamic data - only show Bil and No. Pendaftaran Vessel
    function updateVesselTable(vesselData) {
        const vesselTableBody = document.getElementById('vessel_table_body');
        
        if (vesselData && vesselData.length > 0) {
            let tableHTML = '';
            vesselData.forEach((vessel, index) => {
                tableHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${vessel.no || vessel.no_pendaftaran || '-'}</strong></td>
                    </tr>
                `;
            });
            vesselTableBody.innerHTML = tableHTML;
        } else {
            // Show message when no vessels
            vesselTableBody.innerHTML = `
                <tr>
                    <td colspan="2" class="text-center text-muted">Tiada vesel didaftarkan</td>
                </tr>
            `;
        }
    }

    // Scenario 2: Show SKL form for new license
    function showSklForm() {
        const sklFormSection = document.getElementById('skl_form_section');
        const selectedSkl = document.getElementById('selected_skl');
        const btnSeterusnya = document.getElementById('btn_seterusnya');
        
        // Clear SKL selection if element exists
        if (selectedSkl) {
            selectedSkl.value = '';
        }
        
        // Show SKL form if element exists
        if (sklFormSection) {
            sklFormSection.style.display = 'block';
        }
        
        // Disable next button until SKL is created and selected
        if (btnSeterusnya) {
            btnSeterusnya.disabled = true;
        }
        
        // Clear vessel display
        clearVesselDisplay();
    }
    
    function hideSklForm() {
        const sklFormSection = document.getElementById('skl_form_section');
        const btnSeterusnya = document.getElementById('btn_seterusnya');
        
        if (sklFormSection) {
            sklFormSection.style.display = 'none';
        }
        if (btnSeterusnya) {
            btnSeterusnya.disabled = true;
        }
    }
    
    // Scenario 1: Add vessel to selected SKL
    function addVesselToSkl() {
        const selectedSkl = document.getElementById('selected_skl');
        if (!selectedSkl.value) {
            alert('Sila pilih lesen SKL terlebih dahulu');
            return;
        }
        
        const vesselFormSection = document.getElementById('vessel_form_section');
        const sklFormSection = document.getElementById('skl_form_section');
        
        // Hide SKL form and show vessel form
        sklFormSection.style.display = 'none';
        vesselFormSection.style.display = 'block';
    }
    
    function hideVesselForm() {
        document.getElementById('vessel_form_section').style.display = 'none';
    }
    
    // Save new SKL data (Scenario 2)
    function saveSklData() {
        const formData = new FormData();
        formData.append('no_lesen_skl', document.getElementById('new_no_lesen_skl').value);
        formData.append('keluasan', document.getElementById('new_keluasan').value);
        formData.append('jenis_sistem_kultur_laut', document.getElementById('new_jenis_sistem').value);
        formData.append('jenis_ternakan', document.getElementById('new_jenis_ternakan').value);
        formData.append('tarikh_keluar', document.getElementById('new_tarikh_keluar').value);
        formData.append('tarikh_tamat', document.getElementById('new_tarikh_tamat').value);
        formData.append('lokasi', document.getElementById('new_lokasi').value);
        
        // Add file if selected
        const fileInput = document.getElementById('new_sijil_skl');
        if (fileInput.files[0]) {
            formData.append('sijil_skl', fileInput.files[0]);
        }
        
        // Basic validation
        const requiredFields = ['no_lesen_skl', 'keluasan', 'jenis_sistem_kultur_laut', 'jenis_ternakan', 'tarikh_keluar', 'tarikh_tamat', 'lokasi'];
        for (let field of requiredFields) {
            if (!formData.get(field)) {
                alert('Sila lengkapkan semua maklumat yang diperlukan');
                return;
            }
        }
        
        // Add CSRF token
        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'));
        
        // Send to backend
        fetch('/api/skl/create', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Maklumat SKL telah disimpan berjaya! Sila tekan "Seterusnya" untuk meneruskan.');
                // Store SKL ID for later use
                window.selectedSklId = data.skl.id;
            } else {
                alert('Ralat: ' + data.message);
                if (data.errors) {
                    console.error('Validation errors:', data.errors);
                }
            }
        })
        .catch(error => {
            alert('Ralat sistem: Tidak dapat menyimpan maklumat SKL');
            console.error('Error:', error);
        });
    }
    
    // Add vessel data (Scenario 1)
    function addVesselData() {
        const vesselNo = document.getElementById('new_vessel_no').value;
        const vesselArea = document.getElementById('new_vessel_area').value;
        const selectedSkl = document.getElementById('selected_skl').value;
        
        if (!vesselNo || !vesselArea) {
            alert('Sila lengkapkan maklumat vesel');
            return;
        }
        
        if (!selectedSkl) {
            alert('Ralat: Tiada lesen SKL dipilih');
            return;
        }
        
        const formData = new FormData();
        formData.append('skl_id', selectedSkl);
        formData.append('vessel_no', vesselNo);
        formData.append('area', vesselArea);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'));
        
        // Send to backend
        fetch('/api/vessel/add-to-skl', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Vesel telah ditambah berjaya! Sila tekan "Seterusnya" untuk meneruskan.');
                hideVesselForm();
                // Refresh vessel list
                loadSelectedSklDetails();
            } else {
                alert('Ralat: ' + data.message);
                if (data.errors) {
                    console.error('Validation errors:', data.errors);
                }
            }
        })
        .catch(error => {
            alert('Ralat sistem: Tidak dapat menambah vesel');
            console.error('Error:', error);
        });
    }
    
    // Clear vessel display
    function clearVesselDisplay() {
        const vesselTableBody = document.getElementById('vessel_table_body');
        const noVesselMessage = document.getElementById('no_vessel_message');

        if (vesselTableBody) {
            vesselTableBody.innerHTML = '';
        }
        if (noVesselMessage) {
            noVesselMessage.style.display = 'block';
        }
    }

    // Auto-calculate quota based on keluasan (SDS Business Rule)
    function calculateQuotaBasedOnKeluasan() {
        const keluasanInput = document.getElementById('new_skl_keluasan');
        const quotaInput = document.getElementById('new_skl_kuota');
        const jenisTermakanSelect = document.getElementById('new_skl_jenis_ternakan');
        const jenisSistemSelect = document.getElementById('new_skl_jenis_sistem');

        if (keluasanInput && quotaInput) {
            const keluasan = parseFloat(keluasanInput.value) || 0;
            const jenisTermakan = jenisTermakanSelect ? jenisTermakanSelect.value : '';
            const jenisSistem = jenisSistemSelect ? jenisSistemSelect.value : '';
            let quota;

            // SDS Business Rules ONLY apply to "sangkar ternakan ikan sahaja"
            // Quota calculation only for Ikan + Sangkar Terapung
            if (jenisTermakan === 'Ikan' && jenisSistem === 'Sangkar Terapung') {
                // < 3,000 m² = max 1 unit vesel SKL
                // 3,000 – 6,000 m² = max 2 unit vesel SKL
                // > 6,000 m² = max 3 unit vesel SKL
                if (keluasan < 3000) {
                    quota = 1;
                } else if (keluasan >= 3000 && keluasan <= 6000) {
                    quota = 2;
                } else if (keluasan > 6000) {
                    quota = 3;
                } else {
                    quota = 1; // default
                }
            } else {
                // For Kerang, Siput Sudu, or other systems - different rules may apply
                // Set to 1 as default, can be adjusted based on other requirements
                quota = 1;
            }

            quotaInput.value = quota;
        }
    }

    // Initialize quota calculation when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const keluasanInput = document.getElementById('new_skl_keluasan');
        const jenisTermakanSelect = document.getElementById('new_skl_jenis_ternakan');
        const jenisSistemSelect = document.getElementById('new_skl_jenis_sistem');

        if (keluasanInput) {
            // Add event listener for real-time calculation
            keluasanInput.addEventListener('input', calculateQuotaBasedOnKeluasan);
            keluasanInput.addEventListener('change', calculateQuotaBasedOnKeluasan);
        }

        if (jenisTermakanSelect) {
            jenisTermakanSelect.addEventListener('change', calculateQuotaBasedOnKeluasan);
        }

        if (jenisSistemSelect) {
            jenisSistemSelect.addEventListener('change', calculateQuotaBasedOnKeluasan);
        }
    });

    // Action button functions for SKL profile management (deprecated)

    function simpanProfile() {
        // Save current profile data
        if (confirm('Adakah anda pasti untuk menyimpan maklumat profil SKL ini?')) {
            alert('Maklumat profil SKL berjaya disimpan.');
            // Here you can add AJAX call to save profile data
        }
    }

    function kemaskiniProfile() {
        // Edit profile data
        if (confirm('Adakah anda ingin mengemaskini maklumat profil SKL ini?')) {
            // Redirect to profile edit page or enable edit mode
            window.location.href = '{{ url("/profile/skl/edit") }}';
        }
    }

    // View vessel details function  
    function viewDetails(vesselId) {
        // Show vessel details modal or redirect to details page
        alert('Viewing details for vessel ID: ' + vesselId);
        // You can implement modal or redirect functionality here
    }

    // Generate Surat Keputusan function
    function generateSuratKeputusan(applicationId) {
        if (confirm('Adakah anda ingin menjana Surat Keputusan untuk permohonan ini? Ini akan memberitahu FAD, KCSPT dan PPL bahawa Surat Keputusan telah dijana.')) {
            // Show loading state
            const button = event.target.closest('button');
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menjana...';
            button.disabled = true;
            
            // Create a form to submit the generate request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/pk-spt/generate-surat-keputusan/' + applicationId;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Download Surat Keputusan function
    function downloadSuratKeputusan(applicationId) {
        if (confirm('Adakah anda ingin memuat turun Surat Keputusan untuk permohonan ini?')) {
            // Create a temporary form to submit the download request
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '/pk-spt/download-surat-keputusan/' + applicationId;
            form.target = '_blank'; // Open in new tab
            
            // Add CSRF token if needed for security
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Download Surat Keputusan function for Pemohon (specific for applicant)
    function downloadSuratKeputusanPemohon(applicationId) {
        if (confirm('Adakah anda ingin memuat turun Surat Keputusan untuk permohonan ini?')) {
            // Create a temporary form to submit the download request
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '/pk-spt/download-surat-keputusan-pemohon/' + applicationId;
            form.target = '_blank'; // Open in new tab
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Appeal Application function
    function appealApplication(applicationId) {
        if (confirm('Adakah anda ingin membuat rayuan untuk permohonan ini? Rayuan akan dikaji semula oleh pihak berwajib.')) {
            // Show loading state
            const button = event.target.closest('button');
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            button.disabled = true;
            
            // Create a form to submit the appeal request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/skl/appeal/' + applicationId;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Initialize the form on page load
    $(document).ready(function() {
        // Set initial state
        updateQuotaAndVessels();
    });
</script>
@endpush
