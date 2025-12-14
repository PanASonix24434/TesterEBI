@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        /* Override Simpan button color */
        #btnSaveActive {
            background-color: #007BFF !important;
            border-color: #007BFF !important;
            color: white !important;
        }

        #btnSaveActive:hover {
            background-color: #0056b3 !important;
            border-color: #0056b3 !important;
        }
    </style>
@endpush

@php
    // Ensure draftData is always defined
    $draftData = $draftData ?? [];
@endphp

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Pemeriksaan Fizikal – Tukar Zon</h3>
                    <small>Pegawai Pemeriksa (FA(D))</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>Borang Pemeriksaan LPI</span>
                @if (! app()->environment('production'))
                    <form method="POST" action="{{ route('tukar_zon.semakan.seed-inspection', $permohonan) }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="fa fa-magic me-1"></i> Isi Data Ujian
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body">

                @if (session('seed_success'))
                    <div class="alert alert-success">
                        {{ session('seed_success') }}
                    </div>
                @endif

                                    @include('tukar_zon.semakan.partials.basic-info', ['permohonan' => $permohonan])

                                    <!---->
                                    <div class="mb-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="true">Maklumat Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="enjin-tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                                    aria-controls="enjin" aria-selected="false">Maklumat Enjin</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="peralatan-tab" data-bs-toggle="tab" href="#peralatan" role="tab"
                                                    aria-controls="peralatan" aria-selected="false">Peralatan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="pelayaran-tab" data-bs-toggle="tab" href="#pelayaran" role="tab"
                                                    aria-controls="pelayaran" aria-selected="false">Peralatan Pelayaran</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="keselamatan-tab" data-bs-toggle="tab" href="#keselamatan" role="tab"
                                                    aria-controls="keselamatan" aria-selected="false">Peralatan Keselamatan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" href="#kelengkapan" role="tab"
                                                    aria-controls="kelengkapan" aria-selected="false">Kelengkapan Menangkap Ikan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="pemeriksaan-tab" data-bs-toggle="tab" href="#pemeriksaan" role="tab"
                                                    aria-controls="pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                                            </li>

                                        </ul>

                                        <div class="tab-content p-4" id="myTabContent">

                                            <div class="tab-pane fade show active" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                <form action="" id="form_maklumat_vesel">
                                                    @include('borangLpi.maklumat_vesel', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                                <form action="" id="form-maklumat_enjin">
                                                    @include('borangLpi.maklumat_enjin', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                             <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                                                <form action="" id="form-peralatan">
                                                    @include('borangLpi.peralatan', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="pelayaran" role="tabpanel" aria-labelledby="pelayaran-tab">
                                                <form action="" id="form_peralatan_pelayaran">
                                                    @include('borangLpi.peralatan_pelayaran', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>

                                            </div>

                                            <div class="tab-pane fade" id="keselamatan" role="tabpanel" aria-labelledby="keselamatan-tab">
                                                <form action="" id="form_peralatan_keselamatan">
                                                    @include('borangLpi.peralatan_keselamatan', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
                                                <form action="" id="form_kelengkapan">
                                                    @include('borangLpi.kelengkapan', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="pemeriksaan" role="tabpanel" aria-labelledby="pemeriksaan-tab">
                                                <form action="" id="form_butiran_pemeriksaan">
                                                    @include('borangLpi.butiran_pemeriksaan', [
                                                        'permohonan' => $permohonan,
                                                        'inspection' => $inspection,
                                                        'draftData' => $draftData ?? []
                                                    ])
                                                </form>
                                            </div>

                                        </div>

                                    </div>

                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </button>

                        <button type="button" id="btnSaveActive" class="btn btn-primary d-none">
                            <i class="fa fa-save me-1"></i> Simpan
                        </button>

                        <button type="button" id="btnNextTab" class="btn btn-light">
                            Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                        </button>

                        <button type="button" id="btnSubmit" class="btn btn-success d-none">
                            <i class="fa fa-paper-plane me-1"></i> Hantar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Success Modal --}}
            <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">
                      <i class="fa fa-check-circle me-2 text-success"></i>Berjaya
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">
                    <p class="modal-message mb-0"></p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                  </div>
                </div>
              </div>
            </div>

            {{-- Error Modal --}}
            <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">
                      <i class="fa fa-exclamation-circle me-2 text-danger"></i>Ralat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">
                    <p class="modal-message mb-0"></p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>

            {{-- Submit Confirmation Modal --}}
            <div class="modal fade" id="submitConfirmModal" tabindex="-1" aria-labelledby="submitConfirmModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="submitConfirmModalLabel">
                      <i class="fa fa-question-circle me-2 text-primary"></i>Pengesahan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-0">Adakah anda pasti untuk menghantar laporan pemeriksaan ini?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" id="confirmSubmitBtn">
                      <i class="fa fa-paper-plane me-1"></i> Hantar
                    </button>
                  </div>
                </div>
              </div>
            </div>

            {{-- Delete File Confirmation Modal --}}
            <div class="modal fade" id="deleteFileModal" tabindex="-1" aria-labelledby="deleteFileModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="deleteFileModalLabel">
                      <i class="fa fa-trash me-2 text-danger"></i>Padam Fail
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-0">Adakah anda pasti mahu memadam fail <strong id="fileToDeleteName"></strong>?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteFileBtn">
                      <i class="fa fa-trash me-1"></i> Padam
                    </button>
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
                    // Global variables and helper functions
                    const appBaseUrl = '{{ url(trim(config('app.url_prefix'), '/')) }}/tukar-zon';

                    // Modal helper functions (global scope)
                    function showSuccessModal(message) {
                        const modal = document.getElementById('successModal');
                        if (!modal) return;
                        const messageEl = modal.querySelector('.modal-message');
                        if (messageEl) messageEl.textContent = message;
                        const successModal = new bootstrap.Modal(modal);
                        successModal.show();
                    }

                    function showErrorModal(message) {
                        const modal = document.getElementById('errorModal');
                        if (!modal) return;
                        const messageEl = modal.querySelector('.modal-message');
                        if (messageEl) messageEl.textContent = message;
                        const errorModal = new bootstrap.Modal(modal);
                        errorModal.show();
                    }

                    // File deletion handler
                    document.addEventListener('DOMContentLoaded', function() {
                        let fileToDelete = null;
                        const deleteModal = new bootstrap.Modal(document.getElementById('deleteFileModal'));
                        const fileNameEl = document.getElementById('fileToDeleteName');
                        const confirmDeleteBtn = document.getElementById('confirmDeleteFileBtn');

                        // Handle delete button clicks
                        document.addEventListener('click', function(e) {
                            const deleteBtn = e.target.closest('.btn-delete-file');
                            if (!deleteBtn) return;

                            e.preventDefault();
                            const fieldName = deleteBtn.getAttribute('data-field-name');
                            const fileName = deleteBtn.getAttribute('data-file-name');
                            const documentItem = deleteBtn.closest('.document-item');

                            fileToDelete = { fieldName, fileName, documentItem };

                            if (fileNameEl) fileNameEl.textContent = fileName;
                            deleteModal.show();
                        });

                        // Handle confirm delete
                        if (confirmDeleteBtn) {
                            confirmDeleteBtn.addEventListener('click', function() {
                                if (!fileToDelete) return;

                                const applicationId = '{{ $permohonan->id ?? "" }}';

                                // Send delete request to backend
                                fetch(`${appBaseUrl}/semakan/${applicationId}/delete-inspection-file`, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        field_name: fileToDelete.fieldName
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    deleteModal.hide();

                                    if (data.success) {
                                        // Remove file display from UI
                                        if (fileToDelete.documentItem) {
                                            fileToDelete.documentItem.style.opacity = '0';
                                            setTimeout(() => {
                                                const uploadedDocumentsList = fileToDelete.documentItem.closest('.uploaded-documents-list');
                                                if (uploadedDocumentsList) {
                                                    uploadedDocumentsList.remove();
                                                }
                                            }, 300);
                                        }
                                        showSuccessModal(data.message || 'Fail berjaya dipadam.');
                                    } else {
                                        showErrorModal(data.message || 'Gagal memadam fail.');
                                    }

                                    fileToDelete = null;
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    deleteModal.hide();
                                    showErrorModal('Ralat berlaku semasa memadam fail.');
                                    fileToDelete = null;
                                });
                            });
                        }
                    });
                </script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const draftData = @json($draftData ?? []);

                        if (!draftData || Array.isArray(draftData) || typeof draftData !== 'object' || Object.keys(draftData).length === 0) {
                            return;
                        }

                        applyDraftData(draftData);

                        function applyDraftData(data) {
                            Object.entries(data).forEach(([key, value]) => {
                                if (value === null || typeof value === 'undefined') {
                                    return;
                                }

                                if (Array.isArray(value)) {
                                    const arrayFields = document.querySelectorAll(`[name="${key}[]"]`);
                                    if (arrayFields.length) {
                                        arrayFields.forEach((field, index) => {
                                            if (typeof value[index] !== 'undefined') {
                                                assignValue(field, value[index]);
                                            }
                                        });
                                    }
                                    return;
                                }

                                const fields = document.querySelectorAll(`[name="${key}"]`);
                                if (!fields.length) {
                                    return;
                                }

                                fields.forEach((field) => assignValue(field, value));
                            });
                        }

                        function assignValue(field, value) {
                            if (!field) {
                                return;
                            }

                            const typeAttr = (field.type || '').toLowerCase();
                            const tagName = field.tagName.toLowerCase();

                            if (typeAttr === 'file') {
                                return;
                            }

                            const stringValue = value === null || typeof value === 'undefined' ? '' : String(value);

                            if (typeAttr === 'radio' || typeAttr === 'checkbox') {
                                if (field.value == stringValue) {
                                    field.checked = true;
                                }
                                return;
                            }

                            field.value = stringValue;

                            if (typeAttr === 'select-one' || typeAttr === 'select-multiple') {
                                field.dispatchEvent(new Event('change', { bubbles: true }));
                                return;
                            }

                            if (tagName === 'textarea' || typeAttr === 'text' || typeAttr === 'number' || typeAttr === 'date') {
                                field.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        }
                    });
                </script>
                <script type="text/javascript">
                    $(document).ready(function() {

                        $("input[type=text], textarea").each(function() {
                            const currentVal = $(this).val();
                            if (currentVal && typeof currentVal === "string") {
                                $(this).val(currentVal.toUpperCase());
                            }
                        });

                        $(document).on('input', "input[type=text], textarea", function() {
                            $(this).val(function(_, val) {
                                return val.toUpperCase();
                            });
                        });
                    });
                </script>

                <!-- Skrip gabungan: Tab + Butang Simpan Dinamik + Restore + Mesej -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // ===== Controller messages =====
                        const msgSuccess = @json(Session::get('success'));
                        const msgError = @json(Session::get('error'));

                        // ===== KONFIG =====
                        const TAB_ID = 'myTab';
                        const tabContainer = document.getElementById(TAB_ID);
                        if (!tabContainer) return;

                        const btnPrev = document.getElementById('btnPrevTab'); // Kembali
                        const btnNext = document.getElementById('btnNextTab'); // Seterusnya
                        const btnSend = document.getElementById('btnSubmit'); // Hantar

                        const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
                        const VISITED_KEY = `tabs:${TAB_ID}:visited`;

                        const tabs = Array.from(tabContainer.querySelectorAll('.nav-link'));

                        if (tabs.length === 0) {
                            btnPrev && btnPrev.classList.add('d-none');
                            btnNext && btnNext.classList.add('d-none');
                            btnSend && btnSend.classList.remove('d-none');
                            return;
                        }

                        const panes = tabs.map((tab) => {
                            const target = tab.getAttribute('data-bs-target') || tab.getAttribute('href');
                            if (!target || !target.startsWith('#')) return null;
                            return document.querySelector(target);
                        });

                        let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));

                        const savedTarget = sessionStorage.getItem(ACTIVE_KEY);
                        let currentIndex = tabs.findIndex(tab => (tab.getAttribute('data-bs-target') || tab.getAttribute('href')) === savedTarget);
                        if (currentIndex < 0) {
                            currentIndex = tabs.findIndex(tab => tab.classList.contains('active'));
                        }
                        if (currentIndex < 0) {
                            currentIndex = 0;
                        }

                        function persistTarget(target) {
                            if (!target) return;
                            visited.add(target);
                            sessionStorage.setItem(ACTIVE_KEY, target);
                            sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                        }

                        function applyState() {
                            tabs.forEach((tab, idx) => {
                                const isActive = idx === currentIndex;
                                tab.classList.toggle('active', isActive);
                                tab.classList.toggle('disabled', !isActive);
                                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                                tab.setAttribute('aria-disabled', !isActive ? 'true' : 'false');
                                tab.setAttribute('tabindex', isActive ? '0' : '-1');

                                const pane = panes[idx];
                                if (pane) {
                                    pane.classList.toggle('show', isActive);
                                    pane.classList.toggle('active', isActive);
                                }
                            });

                            const isFirst = currentIndex === 0;
                            const isLast = currentIndex === tabs.length - 1;

                            if (btnPrev) {
                                btnPrev.classList.toggle('d-none', isFirst);
                                btnPrev.disabled = isFirst;
                            }
                            if (btnNext) {
                                btnNext.classList.toggle('d-none', isLast);
                                btnNext.disabled = isLast;
                            }
                            if (btnSend) {
                                btnSend.classList.toggle('d-none', !isLast);
                            }

                            if (tabs.length === 1) {
                                btnPrev && btnPrev.classList.add('d-none');
                                btnNext && btnNext.classList.add('d-none');
                                btnSend && btnSend.classList.remove('d-none');
                            }
                        }

                        function dispatchTabChange() {
                            const activeTab = tabs[currentIndex] || null;
                            const target = activeTab ? (activeTab.getAttribute('data-bs-target') || activeTab.getAttribute('href')) : null;
                            tabContainer.dispatchEvent(new CustomEvent('tz:tab-change', {
                                detail: {
                                    index: currentIndex,
                                    tab: activeTab,
                                    target
                                }
                            }));
                        }

                        function showIndex(index) {
                            if (index < 0 || index >= tabs.length) return;
                            currentIndex = index;
                            const target = tabs[currentIndex].getAttribute('data-bs-target') || tabs[currentIndex].getAttribute('href');
                            persistTarget(target);
                            applyState();
                            dispatchTabChange();
                        }

                        persistTarget(tabs[currentIndex].getAttribute('data-bs-target') || tabs[currentIndex].getAttribute('href'));
                        applyState();
                        dispatchTabChange();

                        // Halang klik header tab bila disabled dan kawal navigasi manual
                        tabContainer.addEventListener('click', (e) => {
                            const link = e.target.closest('.nav-link');
                            if (!link) return;

                            const idx = tabs.indexOf(link);
                            if (idx === -1) return;

                            if (link.classList.contains('disabled') && idx !== currentIndex) {
                                e.preventDefault();
                                e.stopPropagation();
                                return;
                            }

                            if (idx !== currentIndex) {
                                e.preventDefault();
                                showIndex(idx);
                            }
                        });

                        // Simpan tab aktif SEBELUM submit (kekal di tab sama bila error)
                        document.querySelectorAll('form').forEach(form => {
                            form.addEventListener('submit', () => {
                                const activeTarget = tabs[currentIndex].getAttribute('data-bs-target') || tabs[currentIndex].getAttribute('href');
                                if (activeTarget) {
                                    sessionStorage.setItem(ACTIVE_KEY, activeTarget);
                                    visited.add(activeTarget);
                                    sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                                }
                            }, {
                                capture: true
                            });
                        });

                        // Prev/Next/Hantar
                        btnPrev && btnPrev.addEventListener('click', () => showIndex(currentIndex - 1));
                        btnNext && btnNext.addEventListener('click', () => showIndex(currentIndex + 1));
                        btnSend && btnSend.addEventListener('click', () => {
                            // Show confirmation modal
                            const submitModal = new bootstrap.Modal(document.getElementById('submitConfirmModal'));
                            submitModal.show();
                        });

                        document.getElementById('confirmSubmitBtn')?.addEventListener('click', function() {
                            const submitModal = bootstrap.Modal.getInstance(document.getElementById('submitConfirmModal'));
                            submitModal.hide();

                            const allFormData = new FormData();

                            const forms = document.querySelectorAll('.tab-pane form[id]');
                            forms.forEach(form => {
                                const formData = new FormData(form);
                                for (let [key, value] of formData.entries()) {
                                    allFormData.append(key, value);
                                }
                            });

                            // Create a new form
                            const newForm = document.createElement('form');
                            newForm.method = 'POST';
                            newForm.action = '{{ route("tukar_zon.semakan.submit-inspection", $permohonan->id) }}';

                            // Add CSRF token
                            const csrfInput = document.createElement('input');
                            csrfInput.type = 'hidden';
                            csrfInput.name = '_token';
                            csrfInput.value = '{{ csrf_token() }}';
                            newForm.appendChild(csrfInput);

                            // Add form data
                            for (let [key, value] of allFormData.entries()) {
                                if (value instanceof File && value.name === '') continue;
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = key;
                                input.value = value;
                                newForm.appendChild(input);
                            }

                            // Append to body and submit
                            document.body.appendChild(newForm);
                            newForm.submit();
                        });

                        // Papar messages selepas semua restore/sync siap
                        setTimeout(() => {
                            if (msgSuccess) showSuccessModal(msgSuccess);
                            if (msgError) showErrorModal(msgError);
                        }, 0);
                    });
                </script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const tabContainer = document.getElementById('myTab');
                        const btnSave = document.getElementById('btnSaveActive');
                        if (!tabContainer || !btnSave) return;

                        // (Opsyenal) label berbeza ikut tab
                        const LABEL_MAP = {
                            vesel: 'Simpan Maklumat Vesel',
                            enjin: 'Simpan Maklumat Enjin',
                            peralatan: 'Simpan Peralatan',
                            pelayaran: 'Simpan Peralatan Pelayaran',
                            keselamatan: 'Simpan Peralatan Keselamatan',
                            kelengkapan: 'Simpan Kelengkapan',
                            pemeriksaan: 'Simpan Butiran Pemeriksaan'
                        };
                        const labelSpan = btnSave.querySelector('.btn-label');

                        function syncUnifiedSaveButton() {
                            // Cari pane aktif
                            const pane = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                            if (!pane) {
                                btnSave.classList.add('d-none');
                                btnSave.removeAttribute('data-form-id');
                                return;
                            }
                            // Cari borang dalam pane aktif
                            const form = pane.querySelector('form[id]');
                            if (form && form.id) {
                                btnSave.setAttribute('data-form-id', form.id);
                                btnSave.classList.remove('d-none');
                                if (labelSpan) labelSpan.textContent = LABEL_MAP[pane.id] || 'Simpan';
                            } else {
                                btnSave.classList.add('d-none');
                                btnSave.removeAttribute('data-form-id');
                            }
                        }

                        // Handle Save button click
                        btnSave.addEventListener('click', function(e) {
                            e.preventDefault();

                            const formId = btnSave.getAttribute('data-form-id');
                            if (!formId) {
                                showErrorModal('Tiada borang untuk disimpan.');
                                return;
                            }

                            const form = document.getElementById(formId);
                            if (!form) {
                                showErrorModal('Borang tidak dijumpai.');
                                return;
                            }

                            // Get form data
                            const formData = new FormData(form);
                            const applicationId = '{{ $permohonan->id ?? "" }}';

                            // Disable button during save
                            btnSave.disabled = true;

                            // Send AJAX request
                            fetch(`${appBaseUrl}/semakan/${applicationId}/save-inspection`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin',
                                body: formData
                            })
                            .then(async response => {
                                const contentType = response.headers.get('content-type') || '';
                                if (contentType.includes('application/json')) {
                                    return response.json();
                                }
                                const text = await response.text();
                                return {
                                    success: response.ok,
                                    message: text || 'Tidak dapat membaca maklum balas pelayan.'
                                };
                            })
                            .then(data => {
                                if (data.success) {
                                    if (data.files) {
                                        updateInspectionDocumentLists(form, data.files);
                                    }
                                    clearFileInputs(form);

                                    const successModalEl = document.getElementById('successModal');
                                    if (successModalEl) {
                                        successModalEl.addEventListener('hidden.bs.modal', function handleHidden() {
                                            successModalEl.removeEventListener('hidden.bs.modal', handleHidden);
                                            window.location.reload();
                                        });
                                    }

                                    showSuccessModal(data.message || 'Data berjaya disimpan.');
                                } else {
                                    showErrorModal(data.message || 'Gagal menyimpan data.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                showErrorModal('Ralat berlaku semasa menyimpan data.');
                            })
                            .finally(() => {
                                // Re-enable button
                                btnSave.disabled = false;
                            });
                        });

                        function clearFileInputs(form) {
                            if (!form) return;
                            form.querySelectorAll('input[type="file"]').forEach(input => {
                                input.value = '';
                            });
                        }

                        function updateInspectionDocumentLists(form, filesMap) {
                            if (!filesMap || typeof filesMap !== 'object') return;

                            Object.entries(filesMap).forEach(([fieldName, documents]) => {
                                const input = form.querySelector(`[name="${fieldName}"]`);
                                if (!input) {
                                    return;
                                }

                                const container = ensureDocumentsContainer(input);
                                if (!container) {
                                    return;
                                }

                                container.innerHTML = '';

                                if (!Array.isArray(documents) || documents.length === 0) {
                                    container.classList.add('d-none');
                                    return;
                                }

                                documents.forEach(doc => {
                                    container.appendChild(renderDocumentItem(fieldName, doc));
                                });

                                container.classList.remove('d-none');
                            });
                        }

                        function ensureDocumentsContainer(input) {
                            const holder = input.closest('td') || input.parentElement;
                            if (!holder) {
                                return null;
                            }

                            let wrapper = holder.querySelector('.uploaded-documents-wrapper');
                            if (!wrapper) {
                                let existingList = holder.querySelector('.uploaded-documents-list');

                                wrapper = document.createElement('div');
                                wrapper.className = 'uploaded-documents-wrapper mt-3';

                                const heading = document.createElement('h6');
                                heading.className = 'mb-2';
                                heading.textContent = 'Dokumen Yang Telah Dimuat Naik';
                                wrapper.appendChild(heading);

                                if (existingList) {
                                    existingList.classList.remove('mt-3');
                                    wrapper.appendChild(existingList);
                                    holder.appendChild(wrapper);
                                } else {
                                    const list = document.createElement('div');
                                    list.className = 'uploaded-documents-list';
                                    wrapper.appendChild(list);
                                    holder.appendChild(wrapper);
                                }
                            }

                            return wrapper.querySelector('.uploaded-documents-list');
                        }

                        function renderDocumentItem(fieldName, doc) {
                            const item = document.createElement('div');
                            item.className = 'document-item';
                            item.setAttribute('data-field-name', fieldName);
                            const docName = doc && doc.name ? doc.name : '';
                            if (docName) {
                                item.setAttribute('data-file-name', docName);
                            }

                            const iconWrapper = document.createElement('div');
                            iconWrapper.className = 'document-icon';
                            const icon = document.createElement('i');
                            icon.className = `fas ${getIconClass(docName)}`;
                            iconWrapper.appendChild(icon);

                            const details = document.createElement('div');
                            details.className = 'document-details';

                            const nameEl = document.createElement('div');
                            nameEl.className = 'document-name';
                            nameEl.textContent = docName || 'Dokumen';

                            const sizeEl = document.createElement('div');
                            sizeEl.className = 'document-size';
                            const docSize = doc && typeof doc.size !== 'undefined' ? Number(doc.size) : null;
                            sizeEl.textContent = Number.isFinite(docSize) && docSize > 0
                                ? formatFileSize(docSize)
                                : 'Fail telah dimuat naik';

                            details.appendChild(nameEl);
                            details.appendChild(sizeEl);

                            const actions = document.createElement('div');
                            actions.className = 'document-actions';

                            const deleteBtn = document.createElement('button');
                            deleteBtn.type = 'button';
                            deleteBtn.className = 'btn btn-sm btn-outline-danger btn-delete-file';
                            deleteBtn.setAttribute('data-field-name', fieldName);
                            deleteBtn.setAttribute('data-file-name', docName || '');
                            deleteBtn.setAttribute('title', 'Padam fail');
                            deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
                            actions.appendChild(deleteBtn);

                            item.appendChild(iconWrapper);
                            item.appendChild(details);
                            item.appendChild(actions);

                            return item;
                        }

                        function getIconClass(filename) {
                            if (!filename) {
                                return 'fa-file text-secondary';
                            }

                            const parts = filename.split('.');
                            const extension = parts.length > 1 ? parts.pop().toLowerCase() : '';

                            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension)) {
                                return 'fa-image text-success';
                            }

                            if (extension === 'pdf') {
                                return 'fa-file-pdf text-danger';
                            }

                            if (['doc', 'docx'].includes(extension)) {
                                return 'fa-file-word text-primary';
                            }

                            if (['xls', 'xlsx', 'csv'].includes(extension)) {
                                return 'fa-file-excel text-success';
                            }

                            return 'fa-file text-secondary';
                        }

                        function formatFileSize(value) {
                            const bytes = Number(value);
                            if (!Number.isFinite(bytes) || bytes <= 0) {
                                return '0 KB';
                            }
                            const units = ['B', 'KB', 'MB', 'GB'];
                            let size = bytes;
                            let unitIndex = 0;
                            while (size >= 1024 && unitIndex < units.length - 1) {
                                size /= 1024;
                                unitIndex++;
                            }
                            return `${size.toFixed(unitIndex === 0 ? 0 : 1)} ${units[unitIndex]}`;
                        }

                        // Init + event bila tab bertukar
                        syncUnifiedSaveButton();
                        tabContainer.addEventListener('shown.bs.tab', syncUnifiedSaveButton);
                        tabContainer.addEventListener('tz:tab-change', syncUnifiedSaveButton);
                        // Pastikan sync selepas microtask (kelas .show/.active kadang2 set sedikit lewat)
                        setTimeout(syncUnifiedSaveButton, 0);
                    });
                </script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                <style>
                .inspection-images-grid {
                  background: #f8f9fa;
                  padding: 20px;
                  border-radius: 8px;
                }

                .image-upload-section {
                  background: white;
                  padding: 15px;
                  border-radius: 6px;
                  border: 1px solid #e9ecef;
                }

                .image-upload-section .form-label {
                  font-weight: 600;
                  color: #495057;
                  margin-bottom: 10px;
                }

                .section-subtitle {
                  color: #495057;
                  font-size: 1rem;
                  font-weight: 600;
                  margin-bottom: 20px;
                  padding-bottom: 10px;
                  border-bottom: 2px solid #007bff;
                }

                .form-label {
                  font-weight: 500;
                  color: #495057;
                  margin-bottom: 8px;
                }

                .form-control, .form-select {
                  border: 1px solid #ced4da;
                  border-radius: 6px;
                  padding: 10px 12px;
                  font-size: 0.9rem;
                }

                .form-control:focus, .form-select:focus {
                  border-color: #86b7fe;
                  box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
                }

                .table-bordered {
                  border: 1px solid #e9ecef;
                }

                .table-bordered th,
                .table-bordered td {
                  border: 1px solid #e9ecef;
                  padding: 12px;
                }

                .table-bordered thead th {
                  background-color: #f8f9fa;
                  font-weight: 600;
                  color: #495057;
                }

                /* Uploaded documents display styles */
                .uploaded-documents-wrapper h6 {
                  font-weight: 600;
                  color: #495057;
                }

                .uploaded-documents-list {
                  display: flex;
                  flex-direction: column;
                  gap: 12px;
                  margin-top: 10px;
                }

                .document-item {
                  display: flex;
                  align-items: center;
                  background: #f8f9fa;
                  border: 1px solid #e9ecef;
                  border-radius: 6px;
                  padding: 12px;
                  transition: background-color 0.2s ease;
                }

                .document-item:hover {
                  background: #e9ecef;
                }

                .document-icon {
                  min-width: 40px;
                  font-size: 1.5rem;
                  margin-right: 15px;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                }

                .document-details {
                  flex: 1;
                }

                .document-name {
                  font-weight: 500;
                  color: #212529;
                  font-size: 0.9rem;
                }

                .document-size {
                  font-size: 0.8rem;
                  color: #6c757d;
                }

                .document-actions .btn {
                  padding: 4px 8px;
                }
                </style>
            @endpush
