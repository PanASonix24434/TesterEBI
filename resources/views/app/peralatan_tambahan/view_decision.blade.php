@extends('layouts.app')

@section('content')

@php
  $isViewOnly = empty($canEdit) || !$canEdit;
  $formId = 'pppt01Form';
  $navSelector = '#pppt01Tabs';
@endphp

<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h3 class="mb-0">Permohonan Lesen Peralatan Menangkap Ikan Tambahan</h3>
                        <small>Permohonan Lesen Peralatan Tambahan</small>
                    </div>
                </div>
            </div>

            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Permohonan
                            </div>
                            <div class="card-body">

                                <form
                                  id="{{ $formId }}"
                                  method="POST"
                                  action="{{ route('peralatan-tambahan.store') }}"
                                  enctype="multipart/form-data"
                                  data-wizard-key="peralatan-tambahan"
                                  data-wizard-nav="{{ $navSelector }}"
                                  data-view-only="{{ $isViewOnly ? '1' : '0' }}"
                                  data-session-success="{{ session('success') }}"
                                  data-session-error="{{ session('error') }}"
                                  data-success-url="{{ route('peralatan-tambahan.create', ['vessel' => $vessel->id ?? null]) }}"
                                >
                                  @csrf
                                  <input type="hidden" name="vessel_id" value="{{ $vessel->id }}">

                                <ul class="nav nav-tabs mb-4" id="pppt01Tabs" role="tablist">
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="maklumat-tab" type="button" role="tab" style="pointer-events: none;">
                                      Maklumat Permohonan
                                    </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="dokumen-tab" type="button" role="tab" style="pointer-events: none;">
                                      Dokumen
                                    </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="perakuan-tab" type="button" role="tab" style="pointer-events: none;">
                                      Perakuan
                                    </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="keputusan-tab" type="button" role="tab" style="pointer-events: none;">
                                      Keputusan Permohonan
                                    </button>
                                  </li>
                                </ul>

                                <div class="tab-content">

                                  {{-- ===================== Tab 1: Maklumat Permohonan ===================== --}}
                                  <div class="tab-pane fade" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">

                                      <div class="form-content-wrapper">
                                        <h5 class="fw-bold mb-0">Butiran Vesel, Peralatan dan Ulasan Pemohon</h5>
                                        <small class="text-muted">Maklumat permohonan peralatan tambahan</small>
                                        <hr>

                                        {{-- Vesel (read-only) --}}
                                        <div class="row g-3 mb-3">
                                          <div class="col-md-6">
                                            <label class="form-label">Vesel</label>
                                            <input type="text" class="form-control" value="{{ $vessel->no_pendaftaran }}" readonly>
                                          </div>
                                        </div>

                                        <div class="mb-3">
                                          <div class="mb-2">
                                            <label class="form-label d-block">Jenis Peralatan <span class="text-danger">*</span></label>
                                          </div>
                                          <div>
                                            @php
                                              $eqOld = old('equipment_type', $prefill['equipment_type_id'] ?? '');
                                            @endphp
                                            <select
                                              class="form-select"
                                              name="equipment_type"
                                              @disabled($isViewOnly)
                                              data-field-label="Jenis Peralatan"
                                              data-required="true"
                                              required
                                            >
                                              <option value="" disabled {{ $eqOld === '' ? 'selected' : '' }}>-- Sila Pilih --</option>
                                              @foreach($equipmentTypes as $t)
                                                <option value="{{ $t->id }}" {{ (string)$eqOld === (string)$t->id ? 'selected' : '' }}>
                                                  {{ $t->label ?? $t->name ?? $t->id }}
                                                </option>
                                              @endforeach
                                            </select>
                                          </div>
                                        </div>

                                        <div class="row g-3">
                                          <div class="col-12">
                                            <label class="form-label">Ulasan <span class="text-danger">*</span></label>
                                            <textarea
                                              class="form-control"
                                              name="remarks"
                                              rows="5"
                                              placeholder="Masukkan ulasan permohonan..."
                                              @disabled($isViewOnly)
                                              data-field-label="Ulasan"
                                              data-required="true"
                                              required
                                            >{{ old('remarks', $prefill['remarks'] ?? '') }}</textarea>
                                          </div>
                                        </div>

                                        <div class="button-group-center mt-4">
                                          <button
                                            type="button"
                                            class="btn btn-secondary"
                                            data-form-action="save"
                                            data-extra-fields='[{"name":"action","value":"save"}]'
                                            data-skip-validation="1"
                                            @disabled($isViewOnly)
                                          >
                                            <i class="fa fa-save me-1"></i> Simpan
                                          </button>

                                          <button
                                            type="button"
                                            class="btn btn-primary btn-next-tab"
                                            data-next-tab="#dokumen"
                                          >
                                            Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                          </button>
                                        </div>
                                      </div>
                                  </div>

                                  {{-- ===================== Tab 2: Dokumen ===================== --}}
                                  <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                    <div class="form-content-wrapper">
                                      <h5 class="fw-bold mb-0">Dokumen Sokongan</h5>
                                      <small class="text-muted">Dokumen sokongan yang dikemukakan</small>
                                      <hr>

                                      <div class="row g-3">
                                        <div class="col-12">
                                          <label class="form-label">Muat Naik Dokumen Sokongan</label>
                                          <input
                                            type="file"
                                            class="form-control"
                                            name="supporting_documents[]"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                            multiple
                                            @disabled($isViewOnly)
                                          >
                                          <small class="text-muted d-block mt-2">
                                            Format dibenarkan: PDF, DOC, DOCX, JPG, JPEG, PNG. Saiz maksimum: 10MB setiap fail.
                                          </small>
                                        </div>

                                        @if(!empty($prefill['supporting_documents']) && is_array($prefill['supporting_documents']))
                                          <div class="col-12 mt-3">
                                            <h6 class="mb-3">Dokumen Yang Telah Dimuat Naik</h6>
                                            <div class="uploaded-documents-list">
                                              @foreach($prefill['supporting_documents'] as $index => $document)
                                                @php
                                                  $fileExtension = strtolower(pathinfo($document['original_name'] ?? '', PATHINFO_EXTENSION));
                                                  $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']);
                                                  $isPdf = $fileExtension === 'pdf';
                                                  $isDoc = in_array($fileExtension, ['doc', 'docx']);
                                                  $fileSize = isset($document['size']) ? number_format($document['size'] / 1024, 2) : 'N/A';
                                                @endphp

                                                <div class="document-item" data-document-index="{{ $index }}">
                                                  <div class="document-icon">
                                                    @if($isImage)
                                                      <i class="fas fa-image text-success"></i>
                                                    @elseif($isPdf)
                                                      <i class="fas fa-file-pdf text-danger"></i>
                                                    @elseif($isDoc)
                                                      <i class="fas fa-file-word text-primary"></i>
                                                    @else
                                                      <i class="fas fa-file text-secondary"></i>
                                                    @endif
                                                  </div>
                                                  <div class="document-details">
                                                    <div class="document-name">{{ $document['original_name'] ?? 'Unknown' }}</div>
                                                    <div class="document-size">{{ $fileSize }} KB</div>
                                                  </div>
                                                  <div class="document-actions">
                                                    @if(isset($document['path']))
                                                      @unless($isViewOnly)
                                                        <button type="button"
                                                           class="btn btn-sm btn-outline-danger btn-delete-document"
                                                           data-document-index="{{ $index }}"
                                                           data-document-name="{{ $document['original_name'] ?? 'document' }}"
                                                           title="Padam dokumen">
                                                          <i class="fas fa-trash"></i>
                                                        </button>
                                                      @endunless
                                                    @endif
                                                  </div>
                                                </div>
                                              @endforeach
                                            </div>
                                          </div>
                                        @endif
                                      </div>

                                      <div class="button-group-center mt-4">
                                        <button
                                          type="button"
                                          class="btn btn-light btn-prev-tab"
                                          data-prev-tab="#maklumat"
                                        >
                                          <i class="fa fa-arrow-left me-1"></i> Kembali
                                        </button>

                                        <button
                                          type="button"
                                          class="btn btn-secondary"
                                          data-form-action="save"
                                          data-extra-fields='[{"name":"action","value":"save"}]'
                                          data-skip-validation="1"
                                          @disabled($isViewOnly)
                                        >
                                          <i class="fa fa-save me-1"></i> Simpan
                                        </button>

                                        <button
                                          type="button"
                                          class="btn btn-primary btn-next-tab"
                                          data-next-tab="#perakuan"
                                        >
                                          Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                        </button>
                                      </div>
                                    </div>
                                  </div>

                                  {{-- ===================== Tab 3: Perakuan ===================== --}}
                                  <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                    <div class="form-content-wrapper">
                                      <h5 class="fw-bold mb-0">Perakuan</h5>
                                      <small class="text-muted">Perakuan pemohon</small>
                                      <hr>

                                      <div class="perakuan-box">
                                        <div class="form-check mb-3">
                                          <input
                                            class="form-check-input"
                                            type="checkbox"
                                            value="1"
                                            id="ack"
                                            name="ack"
                                            data-field-label="Perakuan Pemohon"
                                            data-required="true"
                                            @checked(old('ack', $isViewOnly))
                                            @disabled($isViewOnly)
                                            @unless($isViewOnly) required @endunless
                                          >
                                          <label class="form-check-label" for="ack">
                                            Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                            Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan Perikanan Malaysia (DOF) boleh menolak permohonan saya
                                            dan tindakan undang-undang boleh dikenakan ke atas saya.
                                          </label>
                                        </div>
                                      </div>

                                      <div class="button-group-center">
                                        <button
                                          type="button"
                                          class="btn btn-light btn-prev-tab"
                                          data-prev-tab="#dokumen"
                                        >
                                          <i class="fa fa-arrow-left me-1"></i> Kembali
                                        </button>
                                        <button
                                          type="button"
                                          class="btn btn-primary btn-next-tab"
                                          data-next-tab="#keputusan"
                                        >
                                          Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                        </button>
                                      </div>
                                    </div>
                                  </div>

                                  {{-- ===================== Tab 4: Keputusan Permohonan ===================== --}}
                                  <div class="tab-pane fade show active" id="keputusan" role="tabpanel" aria-labelledby="keputusan-tab">
                                    <div class="form-content-wrapper">
                                      <h5 class="fw-bold mb-0">Keputusan Permohonan</h5>
                                      <small class="text-muted">Status keputusan permohonan anda</small>
                                      <hr>

                                      @php
                                        // Check for rayuan approval
                                        $isRayuanApproved = false;
                                        if (isset($rayuan) && $rayuan && $rayuan->workflow_status === 'COMPLETED' && $rayuan->status === 'APPROVED') {
                                          $isRayuanApproved = true;
                                        }

                                        $finalStatus = $isRayuanApproved ? 'APPROVED' : $appStatus;
                                        $statusText = $finalStatus === 'APPROVED' ? 'DILULUSKAN' : 'TIDAK LULUS';
                                        $statusColor = $finalStatus === 'APPROVED' ? 'success' : 'danger';
                                        $applicationTypeText = $isRayuanApproved ? 'Rayuan' : 'Permohonan';
                                      @endphp

                                      <p class="mb-4">
                                        Dengan sukacitanya dimaklumkan bahawa status {{ strtolower($applicationTypeText) }} anda bagi
                                        <strong>Permohonan Lesen Peralatan Menangkap Ikan Tambahan</strong> telah
                                        <strong class="text-{{ $statusColor }}">{{ $statusText }}</strong> mengikut syarat yang telah ditetapkan.
                                      </p>

                                      <p class="mb-2">Untuk butiran dan maklumat lanjut, sila rujuk:</p>
                                      <p class="mb-4">
                                        <a href="{{ route('peralatan-tambahan.result', ['application' => $latestApp->id ?? '']) }}"
                                           target="_blank"
                                           class="surat-keputusan-link">
                                          <i class="fas fa-file-pdf me-2"></i>Surat Keputusan Permohonan
                                        </a>
                                      </p>

                                      <div class="button-group-center mt-4">
                                        <button
                                          type="button"
                                          class="btn btn-light btn-prev-tab"
                                          data-prev-tab="#perakuan"
                                        >
                                          <i class="fa fa-arrow-left me-1"></i> Kembali
                                        </button>
                                      </div>
                                    </div>
                                  </div>

                                </div> {{-- /tab-content --}}
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.form-action-modals', [
  'formId' => $formId,
  'prefix' => 'peralatan-tambahan',
  'successUrl' => route('peralatan-tambahan.create')
])

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="delete-document-modal" tabindex="-1" aria-labelledby="delete-document-modal-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="delete-document-modal-label">Padam Dokumen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Adakah anda pasti mahu memadam dokumen <strong id="document-to-delete-name"></strong>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Batal</button>
        <button type="button" class="btn btn-danger" id="confirm-delete-document-btn">Padam</button>
      </div>
    </div>
  </div>
</div>

<style>
  .section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1E293B;
    margin-bottom: 1rem;
  }

  /* Surat Keputusan link style */
  .surat-keputusan-link {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
  }

  .surat-keputusan-link:hover {
    color: #0a58ca;
    text-decoration: underline;
  }

  .button-group-center {
    display: flex;
    justify-content: center !important;
    gap: 10px;
    align-items: center;
  }

  .btn-light {
    background: #1E293B !important;
    border: 1px solid #1E293B !important;
    color: white !important;
    box-shadow: none !important;
  }

  .btn-light:hover,
  .btn-light:focus,
  .btn-light:active,
  .btn-light:focus-visible {
    background: #1E293B !important;
    border: 1px solid #1E293B !important;
    color: white !important;
    box-shadow: none !important;
  }

  .btn-secondary {
    background: #007BFF !important;
    border: 1px solid #007BFF !important;
    color: white !important;
    box-shadow: none !important;
  }

  .btn-secondary:hover,
  .btn-secondary:focus,
  .btn-secondary:active,
  .btn-secondary:focus-visible {
    background: #007BFF !important;
    border: 1px solid #007BFF !important;
    color: white !important;
    box-shadow: none !important;
  }

  .btn-primary {
    background: #F0F4F5 !important;
    border: 1px solid #F0F4F5 !important;
    color: #1E293B !important;
    box-shadow: none !important;
  }

  .btn-primary:hover,
  .btn-primary:focus,
  .btn-primary:active,
  .btn-primary:focus-visible {
    background: #F0F4F5 !important;
    border: 1px solid #F0F4F5 !important;
    color: #1E293B !important;
    box-shadow: none !important;
  }

  .btn-success {
    background: #198754 !important;
    border: 1px solid #198754 !important;
    color: white !important;
    box-shadow: none !important;
  }

  .btn-success:hover,
  .btn-success:focus,
  .btn-success:active,
  .btn-success:focus-visible {
    background: #198754 !important;
    border: 1px solid #198754 !important;
    color: white !important;
    box-shadow: none !important;
  }

  /* Disabled button styles */
  button:disabled,
  button[disabled] {
    opacity: 0.6;
    cursor: not-allowed !important;
    pointer-events: auto !important;
  }

  button:disabled:hover,
  button[disabled]:hover {
    opacity: 0.6 !important;
    cursor: not-allowed !important;
  }
</style>

@push('scripts')
@once
  <script src="{{ asset('js/form-enhancements.js') }}"></script>
@endonce
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ackCheckbox = document.getElementById('ack');
    const submitButton = document.getElementById('btnHantarAck');

    if (ackCheckbox && submitButton) {
      const toggleState = () => {
        submitButton.disabled = !ackCheckbox.checked;
      };

      toggleState();
      ackCheckbox.addEventListener('change', toggleState);
    }

    // Note: Keputusan tab is already set as active by default in this view

    // Restore active tab after page reload (for save action) - disabled for decision view
    const savedTabId = sessionStorage.getItem('peralatan-tambahan-active-tab');
    if (savedTabId) {
      // Hide all tabs
      document.querySelectorAll('.tab-pane').forEach(tab => {
        tab.classList.remove('show', 'active');
      });

      // Show saved tab
      const savedTab = document.querySelector(savedTabId);
      if (savedTab) {
        savedTab.classList.add('show', 'active');
      }

      // Update tab button states
      document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
      });
      const tabButton = document.querySelector(`#${savedTabId.substring(1)}-tab`);
      if (tabButton) {
        tabButton.classList.add('active');
      }

      // Clear the saved tab after restoring
      sessionStorage.removeItem('peralatan-tambahan-active-tab');
    }

    // Save current active tab before form submission (for save actions only)
    document.querySelectorAll('[data-form-action="save"]').forEach(saveBtn => {
      saveBtn.addEventListener('click', function() {
        const currentTab = this.closest('.tab-pane');
        if (currentTab && currentTab.id) {
          sessionStorage.setItem('peralatan-tambahan-active-tab', `#${currentTab.id}`);
        }
      });
    });

    // Helper function to collect invalid fields in a container
    function collectInvalidFields(container) {
      const invalid = [];
      const processedRadio = new Set();
      const elements = container.querySelectorAll('input, select, textarea');

      elements.forEach((el) => {
        if (el.disabled || el.closest('[data-skip-validation="true"]')) {
          return;
        }
        if (!el.required && !el.dataset.required) {
          return;
        }

        if (el.type === 'radio') {
          if (processedRadio.has(el.name)) return;
          processedRadio.add(el.name);
          const group = container.querySelectorAll(`input[type="radio"][name="${el.name}"]`);
          const checked = Array.from(group).some((radio) => radio.checked);
          if (!checked) {
            invalid.push(el.dataset.fieldLabel || el.name);
          }
          return;
        }

        if (el.type === 'checkbox') {
          if (!el.checked) {
            invalid.push(el.dataset.fieldLabel || el.name);
          }
          return;
        }

        if (el.value === '' || el.value === null) {
          invalid.push(el.dataset.fieldLabel || el.name);
        }
      });

      return invalid;
    }

    // Handle tab navigation for Seterusnya buttons
    document.querySelectorAll('.btn-next-tab').forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();

        // Validate current tab before navigating
        const currentPane = this.closest('.tab-pane');
        if (currentPane) {
          const invalid = collectInvalidFields(currentPane);
          if (invalid.length > 0) {
            const listHtml = `<strong>Sila lengkapkan medan wajib berikut:</strong><ul class="mb-0 mt-2">${invalid.map((text) => `<li>${text}</li>`).join('')}</ul>`;
            const failureModalEl = document.getElementById('peralatan-tambahan-failure-modal');
            if (failureModalEl) {
              const messageNode = failureModalEl.querySelector('.modal-failure-text');
              if (messageNode) {
                messageNode.innerHTML = listHtml;
              }
              const modalInstance = bootstrap.Modal.getOrCreateInstance(failureModalEl);
              modalInstance.show();
            } else {
              alert('Sila lengkapkan medan wajib:\n' + invalid.join('\n'));
            }
            return;
          }
        }

        const nextTabId = this.getAttribute('data-next-tab');
        if (nextTabId) {
          // Hide current active tab
          document.querySelectorAll('.tab-pane').forEach(tab => {
            tab.classList.remove('show', 'active');
          });
          // Show next tab
          const nextTab = document.querySelector(nextTabId);
          if (nextTab) {
            nextTab.classList.add('show', 'active');
          }
          // Update tab button states
          document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
          });
          const tabButton = document.querySelector(`[aria-labelledby="${nextTabId.substring(1)}-tab"]`)?.previousElementSibling?.querySelector('.nav-link') ||
                           document.querySelector(`#${nextTabId.substring(1)}-tab`);
          if (tabButton) {
            tabButton.classList.add('active');
          }
          // Scroll to top
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    });

    // Handle tab navigation for Kembali buttons
    document.querySelectorAll('.btn-prev-tab').forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
        const prevTabId = this.getAttribute('data-prev-tab');
        if (prevTabId) {
          // Hide current active tab
          document.querySelectorAll('.tab-pane').forEach(tab => {
            tab.classList.remove('show', 'active');
          });
          // Show previous tab
          const prevTab = document.querySelector(prevTabId);
          if (prevTab) {
            prevTab.classList.add('show', 'active');
          }
          // Update tab button states
          document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
          });
          const tabButton = document.querySelector(`#${prevTabId.substring(1)}-tab`);
          if (tabButton) {
            tabButton.classList.add('active');
          }
        }
      });
    });

    // Handle document deletion
    let deletedDocuments = [];
    const deleteModalEl = document.getElementById('delete-document-modal');
    const deleteModal = new bootstrap.Modal(deleteModalEl);
    const documentNameEl = document.getElementById('document-to-delete-name');
    const confirmDeleteBtn = document.getElementById('confirm-delete-document-btn');
    let documentToDelete = null;

    document.querySelectorAll('.btn-delete-document').forEach(button => {
      button.addEventListener('click', function() {
        const documentIndex = this.getAttribute('data-document-index');
        const documentName = this.getAttribute('data-document-name');
        const documentItem = this.closest('.document-item');

        documentToDelete = { index: documentIndex, name: documentName, item: documentItem };

        if (documentNameEl) {
            documentNameEl.textContent = documentName;
        }
        deleteModal.show();
      });
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (documentToDelete) {
                deletedDocuments.push(documentToDelete.index);

                if (documentToDelete.item) {
                    documentToDelete.item.style.transition = 'opacity 0.3s';
                    documentToDelete.item.style.opacity = '0';
                    setTimeout(() => {
                        documentToDelete.item.remove();
                        const remainingDocs = document.querySelectorAll('.document-item');
                        if (remainingDocs.length === 0) {
                            const docSection = document.querySelector('.uploaded-documents-list').closest('.col-12');
                            if (docSection) {
                                docSection.remove();
                            }
                        }
                    }, 300);
                }

                deleteModal.hide();
                documentToDelete = null;
            }
        });
    }

    // Add deleted documents to form submission
    const form = document.getElementById('{{ $formId }}');
    if (form) {
      form.addEventListener('submit', function() {
        // Remove any existing deleted_documents input
        const existingInput = form.querySelector('input[name="deleted_documents"]');
        if (existingInput) {
          existingInput.remove();
        }

        // Add new input if there are deleted documents
        if (deletedDocuments.length > 0) {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'deleted_documents';
          input.value = JSON.stringify(deletedDocuments);
          form.appendChild(input);
        }
      });

      // Also handle it when form is submitted via modal confirmations
      document.querySelectorAll('[data-form-action]').forEach(actionBtn => {
        actionBtn.addEventListener('click', function() {
          // Remove any existing deleted_documents input
          const existingInput = form.querySelector('input[name="deleted_documents"]');
          if (existingInput) {
            existingInput.remove();
          }

          // Add new input if there are deleted documents
          if (deletedDocuments.length > 0) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'deleted_documents';
            input.value = JSON.stringify(deletedDocuments);
            form.appendChild(input);
          }
        });
      });
    }
  });
</script>
@endpush

@endsection