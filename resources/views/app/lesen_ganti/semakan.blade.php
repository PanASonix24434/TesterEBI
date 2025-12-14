@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
@php
    $userRole = $userRole ?? (auth()->user()->roles->first()->name ?? '');
    $dokumenReviewerMap = [
        'fa_d_review'             => 'FA (D)',
        'kdp_review'              => 'KDP',
        'fa_n_review'             => 'FA (N)',
    ];

    $sokonganReviewerMap = [
        'ppw_review'              => 'PPW',
        'kcspt_n_review'          => 'KCSPT(N)',
    ];

    $keputusanReviewerMap = [
        'ppn_jpls_decision'       => ['PPN', 'JPLS'],
        'kdp_decision'            => 'KDP',
        'pk_spt_review'           => 'PK(SPT)',
    ];

    // $dokumenReviewer = ['FA (D)', 'KDP', 'FA (N)'];
    // $sokonganReviewer = ['PPW', 'KCSPT(N)'];
    // $keputusanReviewer = ['PPN', 'JPLS'];
@endphp

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Semakan Dokumen & Ulasan</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" action="{{ route('licenseReplacement.hantarSemakan', $replacement->id) }}">
                            @csrf
                            <div class="form-row mb-4">
                                <!-- Pemilik Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="pemilikVesel" class="col-sm-3 col-form-label">Pemilik Vesel</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="pemilikVesel" value="{{ $replacement->vessel->owner->name ?? '-' }}" disabled>
                                        </div>
                                    </div>
                                </div>

                                <!-- No. Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="noVesel" class="col-sm-2 col-form-label">No. Vesel</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="noVesel" value="{{ $replacement->vessel->vessel_no }}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Need to render this according to role 
                            FA(D) - Dokumen
                            KDP - Dokumen
                            PPW (Sarawak) - Sokongan
                            FA(N) - Dokumen
                            KCSPT(N) - Sokongan
                            PPN/ JPLS - Keputusan
                            -->
                            <div class="form-row mb-4">
                                {{-- Semakan --}}
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="semakan" class="col-sm-3 col-form-label">Semakan</label>
                                        <div class="col-sm-7">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanLengkap" value="lengkap" required>
                                                <label class="form-check-label" for="semakanLengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanTidakLengkap" value="tidak_lengkap">
                                                <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Dokumen --}}
                                @php
                                    $currentStatus = $replacement->status;
                                    $allowedRoles = $dokumenReviewerMap[$currentStatus] ?? [];
                                    $allowedRoles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
                                @endphp
                                @if ($userRole && in_array($userRole, $allowedRoles))
                                    <div class="col-md-6">
                                        <div class="form-group row align-items-center">
                                            <label for="dokumen" class="col-sm-2 col-form-label">Dokumen</label>
                                            <div class="col-sm-5">
                                                <select class="form-control" name="dokumen" id="dokumenDropdown" style="width: 100%;">
                                                    <option value="">Please Choose</option>
                                                    @if($replacement->replacement_type === 'rosak')
                                                        <option value="lain_lain_dokumen">Gambar Lesen</option>
                                                    @elseif($replacement->replacement_type === 'hilang')
                                                        <option value="laporan_polis">Laporan Polis</option>
                                                        <option value="akuan_sumpah">Akuan Sumpah</option>
                                                        <option value="lain_lain_dokumen">Lain-Lain Dokumen</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Sokongan --}}
                                @php
                                    $currentStatus = $replacement->status;
                                    $allowedRoles = $sokonganReviewerMap[$currentStatus] ?? [];
                                    $allowedRoles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
                                @endphp
                                @if ($userRole && in_array($userRole, $allowedRoles))
                                    <div class="col-md-6" id="sokonganDiv" style="display: none;">
                                        <div class="form-group row align-items-center">
                                            <label for="sokongan" class="col-sm-2 col-form-label">Sokongan</label>
                                            <div class="col-sm-5">
                                                <select class="form-control" name="sokongan" style="width: 100%;">
                                                    <option value="">Please Choose</option>
                                                    <option value="1">Sokong</option>
                                                    <option value="0">Tidak Sokong</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Keputusan --}}
                                @php
                                    $currentStatus = $replacement->status;
                                    $allowedRoles = $keputusanReviewerMap[$currentStatus] ?? [];
                                    $allowedRoles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
                                @endphp
                                @if ($userRole && in_array($userRole, $allowedRoles))
                                    <div class="col-md-6" id="keputusanDiv" style="display: none;">
                                        <div class="form-group row align-items-center">
                                            <label for="keputusan" class="col-sm-2 col-form-label">Keputusan</label>
                                            <div class="col-sm-5">
                                                <select class="form-control" name="keputusan" style="width: 100%;">
                                                    <option value="">Please Choose</option>
                                                    <option value="lulus">Lulus</option>
                                                    <option value="tidak_lulus">Tidak Lulus</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Document Display Area -->
                            <div id="documentDisplayArea" style="display: none;" class="mb-4">
                                <hr class="my-4">
                                <h5>Dokumen</h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div id="documentViewer" class="border" style="min-height: 400px; padding: 10px;">
                                                <!-- Document will be displayed here -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Checklist -->
                            <div id="documentChecklist" style="display: none;" class="mb-4">
                                <hr class="my-4">
                                <h5>Senarai Dokumen Dilihat</h5>
                                <div id="checklistItems">
                                    <!-- Checklist items will be populated here -->
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="ulasan">Ulasan</label>
                                <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                            </div>
                            <div class="form-group text-center">
                                <button type="button" class="btn btn-dark" onclick="window.history.back();">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-success" id="hantarButton" style="display: none;"
                                    onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Aliran Kerja</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th><b>@sortablelink('name', 'Nama')</b></th>
                                        <th><b>@sortablelink('created_at', 'Tarikh')</b></th>
                                        <th><b>@sortablelink('reviewer_role', 'Jawatan')</b></th>
                                        <th><b>@sortablelink('review_status', 'Status')</b></th>
                                        <th><b>@sortablelink('comment', 'Ulasan')</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($replacement->reviews as $review)
                                    <tr>
                                        <td>{{ $review->reviewer->name }}</td>
                                        <td>{{ $review->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $review->reviewer_role }}</td>
                                        <td>{{ $review->review_status === 'lengkap'
                                                    ? 'Lengkap'
                                                    : 'Tidak Lengkap' }}
                                        </td>
                                        <td>{{ $review->comments }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                      <td colspan="8" class="text-center py-4">
                                          <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                          <p class="text-muted">Tiada aliran kerja dijumpai.</p>
                                      </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        $(document).ready(function() {
            var viewedDocuments = [];
            var requiredDocuments = [];
            var applicationType = '{{ $replacement->replacement_type }}';
            var buttonShouldBeVisible = false;
            var hasDokumenAccess = false;
            var dropdownInteracted = false;

            // Check if user has dokumen access
            @php
                $currentStatusForDokumen = $replacement->status;
                $allowedRolesForDokumen = $dokumenReviewerMap[$currentStatusForDokumen] ?? [];
                $allowedRolesForDokumen = is_array($allowedRolesForDokumen) ? $allowedRolesForDokumen : [$allowedRolesForDokumen];
                $userHasDokumenAccess = $userRole && in_array($userRole, $allowedRolesForDokumen);
            @endphp
            hasDokumenAccess = {{ $userHasDokumenAccess ? 'true' : 'false' }};

            // Set required documents based on application type (only if user has dokumen access)
            if (hasDokumenAccess) {
                if (applicationType === 'rosak') {
                    requiredDocuments = ['lain_lain_dokumen'];
                } else if (applicationType === 'hilang') {
                    requiredDocuments = ['laporan_polis', 'akuan_sumpah'];
                }
            }

            // Initialize checklist
            function initializeChecklist() {
                var checklistHtml = '';
                requiredDocuments.forEach(function(doc) {
                    var docName = getDocumentName(doc);
                    checklistHtml += '<div class="form-check">' +
                        '<input class="form-check-input" type="checkbox" id="check_' + doc + '" disabled>' +
                        '<label class="form-check-label" for="check_' + doc + '">' + docName + '</label>' +
                        '</div>';
                });
                $('#checklistItems').html(checklistHtml);
                $('#documentChecklist').show();
            }

            function getDocumentName(value) {
                var names = {
                    'lain_lain_dokumen': 'Gambar Lesen', // For rosak type, this represents Gambar Lesen
                    'laporan_polis': 'Laporan Polis',
                    'akuan_sumpah': 'Akuan Sumpah'
                };

                // For hilang type, lain_lain_dokumen should show as "Lain-Lain Dokumen"
                if (value === 'lain_lain_dokumen' && applicationType === 'hilang') {
                    return 'Lain-Lain Dokumen';
                }

                return names[value] || value;
            }

            function updateButtonVisibility() {
                if (buttonShouldBeVisible) {
                    $('#hantarButton').show();
                } else {
                    $('#hantarButton').hide();
                }
            }

            function checkAllDocumentsViewed() {
                // If user doesn't have dokumen access, always show button
                if (!hasDokumenAccess) {
                    buttonShouldBeVisible = true;
                } else if (dropdownInteracted) {
                    // If user has interacted with dropdown, show button regardless of document existence
                    buttonShouldBeVisible = true;
                } else if (viewedDocuments.length === requiredDocuments.length && viewedDocuments.length > 0) {
                    // Traditional logic: all required documents viewed
                    buttonShouldBeVisible = true;
                } else {
                    buttonShouldBeVisible = false;
                }
                updateButtonVisibility();
            }

            // Initialize checklist on page load - always show if user has dokumen dropdown
            @php
                $currentStatusForChecklist = $replacement->status;
                $allowedRolesForChecklist = $dokumenReviewerMap[$currentStatusForChecklist] ?? [];
                $allowedRolesForChecklist = is_array($allowedRolesForChecklist) ? $allowedRolesForChecklist : [$allowedRolesForChecklist];
            @endphp
            @if ($userRole && in_array($userRole, $allowedRolesForChecklist))
            if (requiredDocuments.length > 0) {
                initializeChecklist();
            }
            @endif

            // Initial button visibility check
            checkAllDocumentsViewed();

            // Semakan radio change
            $('input[name="semakan"]').change(function() {
                var selectedValue = $(this).val();

                if (selectedValue === 'lengkap') {
                    $('#sokonganDiv').show();
                    $('#keputusanDiv').show();
                } else {
                    $('#sokonganDiv').hide();
                    $('#keputusanDiv').hide();
                }

                // Maintain hantar button visibility if all documents viewed
                checkAllDocumentsViewed();
            });

            // Handle other form changes to maintain hantar button visibility
            $('select[name="sokongan"], select[name="keputusan"], textarea[name="ulasan"]').on('change input', function() {
                updateButtonVisibility(); // Use direct update instead of rechecking
            });

            // Handle specific input changes that might affect button state
            $('input[name="semakan"], select[name="dokumen"]').on('change', function() {
                setTimeout(function() {
                    checkAllDocumentsViewed();
                }, 50);
            });

            // Protect button from being hidden by other scripts
            setInterval(function() {
                if (buttonShouldBeVisible && !$('#hantarButton').is(':visible')) {
                    $('#hantarButton').show();
                }
            }, 500);

            // Document dropdown change
            $('#dokumenDropdown').change(function() {
                var selectedValue = $(this).val();

                // Mark that user has interacted with dropdown
                dropdownInteracted = true;

                if (selectedValue) {
                    fetchDocument(selectedValue);
                } else {
                    $('#documentDisplayArea').hide();
                    // Even if no value selected, user has interacted, so check button visibility
                    checkAllDocumentsViewed();
                }
            });

            function fetchDocument(documentType) {
                var replacementId = '{{ $replacement->id }}';

                $.ajax({
                    url: '{{ route("licenseReplacement.ambilDokumen", $replacement->id) }}',
                    type: 'GET',
                    data: { document_type: documentType },
                    beforeSend: function() {
                        $('#documentViewer').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat dokumen...</div>');
                        $('#documentDisplayArea').show();
                    },
                    success: function(response) {
                        if (response.success) {
                            // Display multiple documents
                            var documentHtml = '';

                            if (response.files && response.files.length > 0) {
                                documentHtml += '<h6>Jumlah fail: ' + response.total_files + '</h6>';

                                response.files.forEach(function(file, index) {
                                    documentHtml += '<div class="mb-3 border p-2">';
                                    documentHtml += '<h6>Fail ' + (index + 1) + ': ' + file.file_name + '</h6>';

                                    if (file.file_extension === 'pdf') {
                                        documentHtml += '<embed src="' + file.file_url + '" type="application/pdf" width="100%" height="400px" />';
                                    } else if (['jpg', 'jpeg', 'png', 'gif'].includes(file.file_extension)) {
                                        documentHtml += '<img src="' + file.file_url + '" class="img-fluid" style="max-width: 100%; height: auto;" />';
                                    } else {
                                        documentHtml += '<div class="text-center"><i class="fa fa-file"></i><br><a href="' + file.file_url + '" target="_blank">Klik untuk muat turun dokumen</a></div>';
                                    }

                                    documentHtml += '</div>';
                                });
                            }

                            $('#documentViewer').html(documentHtml);
                            $('#documentDisplayArea').show();

                            // Mark document as viewed (only if it's a required document)
                            if (!viewedDocuments.includes(documentType) && requiredDocuments.includes(documentType)) {
                                viewedDocuments.push(documentType);
                                $('#check_' + documentType).prop('checked', true);
                                checkAllDocumentsViewed();
                            } else if (!requiredDocuments.includes(documentType)) {
                                // Still trigger check for non-required documents to maintain state
                                checkAllDocumentsViewed();
                            }

                        } else {
                            $('#documentViewer').html('<div class="text-center text-danger"><i class="fa fa-exclamation-triangle"></i> ' + response.message + '</div>');
                            $('#documentDisplayArea').show();
                        }
                    },
                    error: function() {
                        $('#documentViewer').html('<div class="text-center text-danger"><i class="fa fa-exclamation-triangle"></i> Ralat semasa memuat dokumen.</div>');
                        $('#documentDisplayArea').show();
                        // User has interacted with dropdown, check button visibility even on error
                        checkAllDocumentsViewed();
                    }
                });
            }
        });

</script>   
@endpush
