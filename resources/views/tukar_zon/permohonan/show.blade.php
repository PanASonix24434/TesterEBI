@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
@php
    $isViewOnly = empty($canEdit);
    $formId = 'permohonanForm';
    $navSelector = '#permohonanTabs';
    $zones = ['A', 'B', 'C'];
    $activeTab = $activeTab ?? '#butiran';
    $showIncompleteModal = $showIncompleteModal ?? false;
    $incompleteFields = $incompleteFields ?? [];
    $showDecisionTab = $showDecisionTab ?? false;
    $decisionMeta = $decisionMeta ?? null;
    $latestRayuan = $latestRayuan ?? null;
    $rayuanDocuments = $rayuanDocuments ?? collect();
    $canSubmitRayuan = $canSubmitRayuan ?? false;
@endphp

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Permohonan Tukar Zon</h3>
                <small>Permohonan Tukar Zon</small>
            </div>
        </div>
    </div>
</div>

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
                    action="{{ route('tukar_zon.permohonan.update', $permohonan) }}"
                    enctype="multipart/form-data"
                    data-wizard-key="permohonan"
                    data-wizard-nav="{{ $navSelector }}"
                    data-readonly="{{ $isViewOnly ? '1' : '0' }}"
                    novalidate
                >
                    @csrf

                    <input type="hidden" name="action" id="formAction" value="">
                    <input type="hidden" name="target_tab" id="targetTab" value="{{ $activeTab }}">

                    <ul class="nav nav-tabs nav-tabs--permohonan mb-4" id="permohonanTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === '#butiran' ? 'active' : '' }}" type="button" role="tab" data-target="#butiran" disabled>
                                Butiran Permohonan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === '#dokumen' ? 'active' : '' }}" type="button" role="tab" data-target="#dokumen" disabled>
                                Dokumen
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === '#perakuan' ? 'active' : '' }}" type="button" role="tab" data-target="#perakuan" disabled>
                                Perakuan
                            </button>
                        </li>
                        @if ($showDecisionTab)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab === '#keputusan' ? 'active' : '' }}" type="button" role="tab" data-target="#keputusan" disabled>
                                    Keputusan
                                </button>
                            </li>
                        @endif
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade {{ $activeTab === '#butiran' ? 'show active' : '' }}" id="butiran" role="tabpanel">
                            <h6 class="section-title">Butiran Permohonan Tukar Zon</h6>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">No. Rujukan</label>
                                    <input type="text" class="form-control" value="{{ $permohonan->reference_no ?? '—' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tarikh Permohonan</label>
                                    <input type="text" class="form-control" value="{{ optional($permohonan->application_date)->format('d/m/Y') ?? 'Belum dihantar' }}" readonly>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">No. Vesel</label>
                                    <input type="text" class="form-control" value="{{ $permohonan->vessel_no }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label d-block">Tukar Ke Zon <span class="text-danger">*</span></label>
                                    <select class="form-select" name="requested_zone" @disabled($isViewOnly)>
                                        <option value="" disabled @selected(!old('requested_zone', $permohonan->zone_requested))>Pilih Zon</option>
                                        @foreach ($zones as $zone)
                                            <option value="{{ $zone }}" @selected($zone === old('requested_zone', $permohonan->zone_requested))>{{ $zone }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label d-block">Alasan Penukaran Zon <span class="text-danger">*</span></label>
                                    <textarea class="form-control" rows="4" placeholder="Masukkan alasan untuk permohonan penukaran zon..." name="reasons" @disabled($isViewOnly)>{{ old('reasons', $permohonan->reasons) }}</textarea>
                                </div>
                            </div>

                            @if($latestRayuan)
                                <div class="row g-3 mt-3">
                                    <div class="col-md-12">
                                        <label class="form-label d-block">Alasan Rayuan</label>
                                        <textarea class="form-control" rows="4" readonly>{{ $latestRayuan->justification }}</textarea>
                                    </div>
                                </div>
                            @endif

                            <div class="button-group-center mt-4">
                                <button type="button" class="btn btn-step btn-step-secondary" data-form-action="save_butiran" data-next-tab="#butiran" @disabled($isViewOnly)>
                                    <i class="fa fa-save me-1"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-step btn-step-primary btn-next-tab" data-next-tab="#dokumen" data-form-action="next_dokumen">
                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === '#dokumen' ? 'show active' : '' }}" id="dokumen" role="tabpanel">
                            <h6 class="section-title">Dokumen Sokongan</h6>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label d-block">Muat Naik Dokumen Sokongan <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="supporting_documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" @disabled($isViewOnly)>
                                    <small class="text-muted d-block mt-2">Format dibenarkan: PDF, DOC, DOCX, JPG, JPEG, PNG. Saiz maksimum: 10MB setiap fail.</small>
                                </div>
                            </div>

                            @if($documents->isNotEmpty())
                                <div class="uploaded-documents-list mt-4">
                                    <h6 class="mb-3">Dokumen Yang Telah Dimuat Naik</h6>
                                    @foreach ($documents as $document)
                                        @php
                                            $extension = strtolower(pathinfo($document->original_name, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
                                            $isPdf = $extension === 'pdf';
                                            $isDoc = in_array($extension, ['doc', 'docx']);
                                            $sizeKb = number_format(($document->size ?? 0) / 1024, 2);
                                            $viewUrl = route('tukar_zon.permohonan.documents.show', [$permohonan, $document]);
                                        @endphp
                                        <div class="document-item" data-document-index="{{ $document->id }}">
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
                                                <div class="document-name">{{ $document->original_name }}</div>
                                                <div class="document-size">{{ $sizeKb }} KB</div>
                                            </div>
                                            <div class="document-actions">
                                                <a href="{{ $viewUrl }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @unless($isViewOnly)
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger btn-delete-document"
                                                        data-delete-url="{{ route('tukar_zon.permohonan.documents.destroy', [$permohonan, $document]) }}"
                                                        data-document-name="{{ $document->original_name }}"
                                                        title="Padam dokumen">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endunless
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted mt-3 mb-0">Tiada dokumen dimuat naik.</p>
                            @endif

                            @if($rayuanDocuments->isNotEmpty())
                                <div class="uploaded-documents-list mt-5">
                                    <h6 class="mb-3">Dokumen Rayuan</h6>
                                    @foreach ($rayuanDocuments as $rayuanDocument)
                                        @php
                                            $extension = strtolower(pathinfo($rayuanDocument->original_name, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
                                            $isPdf = $extension === 'pdf';
                                            $isDoc = in_array($extension, ['doc', 'docx']);
                                            $sizeKb = number_format(($rayuanDocument->size ?? 0) / 1024, 2);
                                            $viewUrl = route('tukar_zon.permohonan.rayuan.documents.show', [$permohonan, $rayuanDocument]);
                                            $downloadUrl = route('tukar_zon.permohonan.rayuan.documents.download', [$permohonan, $rayuanDocument]);
                                        @endphp
                                        <div class="document-item" data-document-index="rayuan-{{ $rayuanDocument->id }}">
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
                                                <div class="document-name">{{ $rayuanDocument->original_name }}</div>
                                                @if($rayuanDocument->description)
                                                    <div class="document-description text-muted">{{ $rayuanDocument->description }}</div>
                                                @endif
                                                <div class="document-size">{{ $sizeKb }} KB</div>
                                            </div>
                                            <div class="document-actions">
                                                <a href="{{ $viewUrl }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ $downloadUrl }}" class="btn btn-sm btn-outline-secondary" title="Muat turun">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="button-group-center mt-4">
                                <button type="button" class="btn btn-step btn-step-dark btn-prev-tab" data-prev-tab="#butiran">
                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-step btn-step-secondary" data-form-action="save_documents" data-next-tab="#dokumen" @disabled($isViewOnly)>
                                    <i class="fa fa-save me-1"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-step btn-step-primary btn-next-tab" data-next-tab="#perakuan" data-form-action="next_perakuan">
                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === '#perakuan' ? 'show active' : '' }}" id="perakuan" role="tabpanel">
                            <h6 class="section-title">Perakuan Pemohon</h6>

                            <div class="perakuan-box">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="ack" name="ack" data-field-label="Perakuan Pemohon" @checked(old('ack', $isViewOnly)) @disabled($isViewOnly) @unless($isViewOnly) required @endunless>
                                    <label class="form-check-label" for="ack">
                                        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan Perikanan Malaysia boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan.
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="conditional_approval" name="conditional_approval" value="1" @checked(old('conditional_approval', $isViewOnly)) @disabled($isViewOnly) @unless($isViewOnly) required @endunless>
                                    <label class="form-check-label" for="conditional_approval">
                                        Permohonan ini jika diluluskan akan menjadi <strong>kelulusan bersyarat</strong> iaitu perlu membuat permohonan ubahsuai vesel/ganti kulit.
                                    </label>
                                </div>
                            </div>

                            <div class="button-group-center">
                                <button type="button" class="btn btn-step btn-step-dark btn-prev-tab" data-prev-tab="#dokumen">
                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-step btn-step-success" id="btnHantarAck" data-form-action="submit" data-next-tab="#perakuan" disabled @if($isViewOnly) data-readonly="1" @endif>
                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                </button>
                            </div>
                        </div>
                        @if ($showDecisionTab)
                            @include('tukar_zon.permohonan.partials.decision-tab', [
                                'isActive' => $activeTab === '#keputusan',
                                'decisionMeta' => $decisionMeta,
                                'permohonan' => $permohonan,
                                'canSubmitRayuan' => $canSubmitRayuan,
                            ])
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-document-btn">Padam</button>
            </div>
        </div>
    </div>
</div>

{{-- Incomplete Modal --}}
<div class="modal fade" id="incomplete-modal" tabindex="-1" aria-labelledby="incomplete-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="incomplete-modal-label">Maklumat Tidak Lengkap</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Sila lengkapkan medan wajib berikut:</p>
                <ul class="mb-0">
                    @foreach($incompleteFields as $field)
                        <li>{{ $field }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Status Modal --}}
@if(session('status'))
    <div class="modal fade" id="status-modal" tabindex="-1" aria-labelledby="status-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="status-modal-label">Makluman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        <i class="fa fa-check-circle text-success me-2"></i>{{ session('status') }}
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Submit Confirmation Modal --}}
<div class="modal fade" id="submit-confirm-modal" tabindex="-1" aria-labelledby="submit-confirm-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="submit-confirm-modal-label">Hantar Permohonan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Adakah anda pasti mahu menghantar permohonan ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmSubmitButton">Hantar</button>
            </div>
        </div>
    </div>
</div>

<form id="deleteDocumentForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('#permohonanTabs button[data-target]');
            const tabPanes = document.querySelectorAll('.tab-content .tab-pane');
            const form = document.getElementById('{{ $formId }}');
            const actionInput = document.getElementById('formAction');
            const targetInput = document.getElementById('targetTab');
            const submitButton = document.getElementById('btnHantarAck');
            const ackCheckbox = document.getElementById('ack');
            const conditionalCheckbox = document.getElementById('conditional_approval');

            const confirmModalEl = document.getElementById('submit-confirm-modal');
            const confirmSubmitButton = document.getElementById('confirmSubmitButton');
            const incompleteModalEl = document.getElementById('incomplete-modal');
            const statusModalEl = document.getElementById('status-modal');

            let confirmModalInstance = null;
            let incompleteModalInstance = null;
            let statusModalInstance = null;

            if (window.bootstrap) {
                if (confirmModalEl) {
                    confirmModalInstance = new window.bootstrap.Modal(confirmModalEl);
                }
                if (incompleteModalEl) {
                    incompleteModalInstance = new window.bootstrap.Modal(incompleteModalEl);
                }
                if (statusModalEl) {
                    statusModalInstance = new window.bootstrap.Modal(statusModalEl);
                }
            }

            const wizard = {
                isReadOnly: form.dataset.readonly === '1',
                goTo(targetSelector) {
                    tabButtons.forEach(button => button.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('show', 'active'));

                    const targetButton = document.querySelector(`#permohonanTabs button[data-target="${targetSelector}"]`);
                    const targetPane = document.querySelector(targetSelector);

                    if (targetButton) {
                        targetButton.classList.add('active');
                    }
                    if (targetPane) {
                        targetPane.classList.add('show', 'active');
                    }
                    targetInput.value = targetSelector;
                },
                setAction(action) {
                    actionInput.value = action;
                },
                submit(action, nextTab) {
                    this.setAction(action);
                    targetInput.value = nextTab;
                    form.submit();
                },
                openConfirmation(action, nextTab) {
                    if (! confirmModalInstance) {
                        form.submit();
                        return;
                    }

                    confirmModalInstance.show();

                    confirmSubmitButton.addEventListener('click', () => {
                        confirmModalInstance.hide();
                        this.submit(action, nextTab);
                    }, { once: true });
                },
                showIncompleteModal() {
                    if (incompleteModalInstance) {
                        incompleteModalInstance.show();
                    }
                },
                showStatusModal() {
                    if (statusModalInstance) {
                        statusModalInstance.show();
                    }
                }
            };

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const target = button.dataset.target;
                    wizard.goTo(target);
                });
            });

            document.querySelectorAll('.btn-next-tab').forEach(button => {
                button.addEventListener('click', () => {
                    const nextTab = button.dataset.nextTab;
                    const formAction = button.dataset.formAction;

                    if (wizard.isReadOnly && nextTab === '#perakuan') {
                        wizard.goTo(nextTab);
                        return;
                    }

                    if (formAction === 'submit') {
                        wizard.openConfirmation(formAction, nextTab);
                        return;
                    }

                    wizard.submit(formAction, nextTab);
                });
            });

            document.querySelectorAll('.btn-prev-tab').forEach(button => {
                button.addEventListener('click', () => {
                    const prevTab = button.dataset.prevTab;
                    wizard.goTo(prevTab);
                });
            });

            const toggleSubmitButton = () => {
                if (! submitButton) return;

                const ready =
                    (ackCheckbox?.checked ?? false) &&
                    (conditionalCheckbox?.checked ?? false);

                submitButton.toggleAttribute('disabled', ! ready);
            };

            ackCheckbox?.addEventListener('change', toggleSubmitButton);
            conditionalCheckbox?.addEventListener('change', toggleSubmitButton);
            toggleSubmitButton();

            const deleteModalEl = document.getElementById('delete-document-modal');
            const deleteModalName = document.getElementById('document-to-delete-name');
            const confirmDeleteButton = document.getElementById('confirm-delete-document-btn');
            const deleteForm = document.getElementById('deleteDocumentForm');

            let deleteModalInstance = null;
            if (window.bootstrap && deleteModalEl) {
                deleteModalInstance = new window.bootstrap.Modal(deleteModalEl);
            }

            document.querySelectorAll('.btn-delete-document').forEach(button => {
                button.addEventListener('click', () => {
                    const documentName = button.dataset.documentName;
                    const deleteUrl = button.dataset.deleteUrl;

                    if (deleteModalName) {
                        deleteModalName.textContent = documentName;
                    }

                    confirmDeleteButton.addEventListener('click', () => {
                        if (deleteForm) {
                            deleteForm.setAttribute('action', deleteUrl);
                            deleteForm.submit();
                        }
                    }, { once: true });

                    deleteModalInstance?.show();
                });
            });

            @if($showIncompleteModal)
                wizard.showIncompleteModal();
            @endif

            @if(session('status'))
                wizard.showStatusModal();
            @endif
        });
    </script>
@endpush

