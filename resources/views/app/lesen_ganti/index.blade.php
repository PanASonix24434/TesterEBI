@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .select2-container {
            width: 100% !important;
        }
        /* Fix dropdown z-index issues in modal */
        .modal .dropdown-menu {
            z-index: 1060 !important;
        }
        
        /* Ensure select2 dropdowns appear above modal */
        .select2-container {
            z-index: 1060 !important;
        }
        
        .select2-dropdown {
            z-index: 1060 !important;
        }
        
        /* Fix for form-control select dropdowns */
        #mohonModal .form-control {
            position: relative;
            z-index: 1052 !important;
        }
        
        /* Ensure modal content has proper stacking */
        .modal-content {
            position: relative;
            z-index: 1051;
        }
        
        /* Fix modal backdrop z-index */
        .modal-backdrop {
            z-index: 1040 !important;
        }
        
        /* Specific fix for select elements in modal */
        #mohonModal select.form-control {
            z-index: 1052 !important;
            position: relative !important;
        }
        
        /* Ensure modal dialog is above backdrop */
        .modal-dialog {
            z-index: 1052;
        }
    </style>
@endpush

@section('content')
    @php
        $userRole = $userRole ?? (auth()->user()->roles->first()->name ?? '');
        $reviewRoleMap = [
            'fa_d_review' => 'FA (D)',
            'kdp_review' => 'KDP',
            'ppw_review' => 'PPW',
            'fa_n_review' => 'FA (N)',
            'kcspt_n_review' => 'KCSPT(N)',
            'ppn_jpls_review' => ['PPN', 'JPLS'],
            'ppn_jpls_decision' => ['PPN', 'JPLS'],
            'pk_spt_review' => 'PK(SPT)',
            'kdp_decision' => 'KDP',
        ];

        $examStatus = [
            'kdp_exam_date' => 'KDP',
            'p_kej_exam_date' => 'P(KEJ)',
        ];

        $reportStatus = [
            'fa_d_exam_report' => 'FA (D)',
        ];

        $engineerReportStatus = [
            'p_kej_exam_report' => 'P(KEJ)',
        ];

        $inputSsdNo = [
            'kdp_input_old_ssd' => 'KDP',
            'kdp_input_new_ssd' => 'KDP',
        ];

        $paymentStatus = [
            'payment' => 'FA (D)',
        ];

        $paymentReviewStatus = [
            'kdp_payment_review' => 'KDP',
        ];

        $printLicense = [
            'print_license' => 'KDP',
        ];

        $rayuanStatus = [
            'ppl_ppld_ppt_review' => ['PPL', 'PPLD', 'PPT'],
            'kcl_kcld_kct_review' => ['KCL', 'KCLD', 'KCT'],
            'kcl_kcld_kct_exam_review' => ['KCL', 'KCLD', 'KCT'],
        ];
    @endphp

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Penggantian Lesen/Geran</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <!-- card -->
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <span class="fw-bold mb-0">Senarai Permohonan</span>
                                        @if ($userRole === 'Pemohon' || $userRole === 'Pengurus Vesel')
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mohonModal">
                                                Mohon
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Results Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Bil.</th>
                                                    <th class="text-center"><b>@sortablelink('vessel_registration_number', 'No. Vesel')</b></th>
                                                    <th class="text-center"><b>@sortablelink('vessel_zone', 'Zon Vesel')</b></th>
                                                    <th class="text-center"><b>@sortablelink('replacement_type', 'Nama Permohonan')</b></th>
                                                    <th class="text-center"><b>@sortablelink('created_at', 'Tarikh Pemohonan')</b></th>
                                                    <th class="text-center"><b>@sortablelink('status', 'Status')</b></th>
                                                    <th class="text-center">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($replacementApplications as $replacementApplication)
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ ($replacementApplications->currentPage() - 1) * $replacementApplications->perPage() + $loop->iteration }}
                                                        </td>
                                                        <td class="text-center">{{ $replacementApplication->vessel->vessel_no ?? '-' }}</td>
                                                        <td class="text-center">{{ $replacementApplication->vessel->zone ?? '-' }}</td>
                                                        <td class="text-center">
                                                            {{ $replacementApplication->replacement_type === 'rosak'
                                                                ? 'Permohonan Baru Lesen Rosak'
                                                                : 'Permohonan Baru Lesen Hilang/Musnah' }}
                                                        </td>
                                                        <td class="text-center">{{ $replacementApplication->created_at->format('d/m/Y') }}</td>
                                                        <td class="text-center">{!! $replacementApplication->getStatusBadge($userRole) !!}</td>
                                                        <td class="text-center">
                                                            @if (
                                                                $replacementApplication->status == 'kdp_review' ||
                                                                    $replacementApplication->status == 'fa_n_review' ||
                                                                    $replacementApplication->status == 'kcspt_n_review')
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.semaklaporanLPI', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-primary" title="Lihat">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            @elseif($replacementApplication->status == 'kdp_decision')
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.lihatButiranBayaran', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-primary" title="Lihat">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            @elseif($replacementApplication->status == 'ppl_ppld_ppt_review' || $replacementApplication->status == 'ppn_jpls_review' || $replacementApplication->status == 'kcl_kcld_kct_review' || $replacementApplication->status == 'p_kej_exam_date' || $replacementApplication->status == 'p_kej_exam_report' )
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.lihatRayuan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-primary" title="Lihat">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            @elseif($replacementApplication->status == 'kcl_kcld_kct_exam_review' || $replacementApplication->status == 'pk_spt_review')
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.lihatKejuruteraan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-primary" title="Lihat">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            @elseif($replacementApplication->status !== 'pemohon_draft')
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.show', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-primary" title="Lihat">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @if ($replacementApplication->status === 'pemohon_draft')
                                                                <div class="btn-group">
                                                                    @if ($replacementApplication->replacement_type === 'hilang')
                                                                        <a href="{{ route('licenseReplacement.hilang', $replacementApplication->id) }}"
                                                                            class="btn btn-sm btn-warning" title="Kemaskini">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                    @else
                                                                        <a href="{{ route('licenseReplacement.rosak', $replacementApplication->id) }}"
                                                                            class="btn btn-sm btn-warning" title="Kemaskini">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                            @if ($replacementApplication->status === 'rayuan')
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.rayuan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Rayuan">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $currentStatus = $replacementApplication->status;
                                                                $allowedRoles = $reviewRoleMap[$currentStatus] ?? [];
                                                                $allowedRoles = is_array($allowedRoles)
                                                                    ? $allowedRoles
                                                                    : [$allowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $allowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.semakan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Semak">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $examAllowedRoles = $examStatus[$currentStatus] ?? [];
                                                                $examAllowedRoles = is_array($examAllowedRoles)
                                                                    ? $examAllowedRoles
                                                                    : [$examAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $examAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.tarikhLPI', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Pinda Tarikh">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $reportAllowedRoles =
                                                                    $reportStatus[$currentStatus] ?? [];
                                                                $reportAllowedRoles = is_array($reportAllowedRoles)
                                                                    ? $reportAllowedRoles
                                                                    : [$reportAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $reportAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.laporanLPI', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning"
                                                                        title="Isi Laporan LPI">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $inputSsdAllowedRoles =
                                                                    $inputSsdNo[$currentStatus] ?? [];
                                                                $inputSsdAllowedRoles = is_array($inputSsdAllowedRoles)
                                                                    ? $inputSsdAllowedRoles
                                                                    : [$inputSsdAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $inputSsdAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.lesenLama', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Input No SSD">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $paymentAllowedRoles =
                                                                    $paymentStatus[$currentStatus] ?? [];
                                                                $paymentAllowedRoles = is_array($paymentAllowedRoles)
                                                                    ? $paymentAllowedRoles
                                                                    : [$paymentAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $paymentAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.butiranBayaran', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning"
                                                                        title="Input No Resit Bayaran">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $paymentReviewAllowedRoles =
                                                                    $paymentReviewStatus[$currentStatus] ?? [];
                                                                $paymentReviewAllowedRoles = is_array(
                                                                    $paymentReviewAllowedRoles,
                                                                )
                                                                    ? $paymentReviewAllowedRoles
                                                                    : [$paymentReviewAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $paymentReviewAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.semakBayaran', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning"
                                                                        title="Semakan Bayaran">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $printLicenseAllowedRoles =
                                                                    $printLicense[$currentStatus] ?? [];
                                                                $printLicenseAllowedRoles = is_array(
                                                                    $printLicenseAllowedRoles,
                                                                )
                                                                    ? $printLicenseAllowedRoles
                                                                    : [$printLicenseAllowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $printLicenseAllowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.cetakLesen', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning"
                                                                        title="Semakan Bayaran">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $currentStatus = $replacementApplication->status;
                                                                $allowedRoles = $rayuanStatus[$currentStatus] ?? [];
                                                                $allowedRoles = is_array($allowedRoles)
                                                                    ? $allowedRoles
                                                                    : [$allowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $allowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.semakRayuan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Semak">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @php
                                                                $currentStatus = $replacementApplication->status;
                                                                $allowedRoles =
                                                                    $engineerReportStatus[$currentStatus] ?? [];
                                                                $allowedRoles = is_array($allowedRoles)
                                                                    ? $allowedRoles
                                                                    : [$allowedRoles];
                                                            @endphp
                                                            @if ($userRole && in_array($userRole, $allowedRoles))
                                                                <div class="btn-group">
                                                                    <a href="{{ route('licenseReplacement.kejuruteraan', $replacementApplication->id) }}"
                                                                        class="btn btn-sm btn-warning" title="Isi Laporan">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @if($replacementApplication->pin_no && $userRole === 'Pemohon')
                                                                <div class="mt-2">
                                                                    <small class="text-muted">No. Pin: <strong>{{ $replacementApplication->pin_no }}</strong></small>
                                                                </div>
                                                            @endif
                                                            @if($userRole !== 'Pemohon' && $userRole !== 'Pengurus Vesel')
                                                                @php
                                                                    $daysHeld = $replacementApplication->updated_at->diffInDays(now());
                                                                    $badgeClass = 'badge-secondary';
                                                                    $badgeText = $daysHeld . ' hari';
                                                                    
                                                                    if ($daysHeld >= 10) {
                                                                        $badgeClass = 'badge-danger';
                                                                    } elseif ($daysHeld >= 5) {
                                                                        $badgeClass = 'badge-warning';
                                                                    }
                                                                @endphp
                                                                <div class="mt-2">
                                                                    <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                                                </div>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4">
                                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                            <p class="text-muted">Tiada rekod penggantian lesen dijumpai.
                                                            </p>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $replacementApplications->appends(request()->query())->links() }}
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Permohonan Penggantian Lesen -->
    <div class="modal fade" id="mohonModal" tabindex="-1" aria-labelledby="mohonModalLabel" aria-hidden="true" style="z-index: 1050;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="z-index: 1051;">
                <div class="modal-header">
                    <h5 class="modal-title" id="mohonModalLabel">Permohonan Penggantian Lesen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('licenseReplacement.mohon') }}" id="mohonForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenisPermohonan" class="form-label">Jenis Permohonan <span class="text-danger">*</span></label>
                                    <select class="form-control" id="jenisPermohonan" name="tab" required>
                                        <option value="">-- Pilih Jenis Permohonan --</option>
                                        <option value="hilang">Permohonan Baru Lesen Hilang/Musnah</option>
                                        <option value="rosak">Permohonan Baru Lesen Rosak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="noVesel" class="form-label">No. Vesel <span class="text-danger">*</span></label>
                                    <select class="form-control" id="noVesel" name="vessel_id" required>
                                        <option value="">-- Pilih No. Vesel --</option>
                                        @foreach($userVessels as $vessel)
                                            <option value="{{ $vessel->id }}">{{ $vessel->vessel_no }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="action" value="simpan" class="btn btn-primary">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).on('input', "input[type=text]", function() {
            $(this).val(function(_, val) {
                return val.toUpperCase();
            });
        });

        // Modal functionality
        $(document).ready(function() {
            // Initialize modal dropdowns
            $('#mohonModal').on('shown.bs.modal', function() {
                // Force refresh of select elements
                $('#jenisPermohonan, #noVesel').each(function() {
                    $(this).focus().blur();
                });
            });

            // Show/hide SSD No field based on application type
            $('#jenisPermohonan').change(function() {
                var jenisValue = $(this).val();
                
                if (jenisValue === 'rosak') {
                    $('#ssdNoSection').show();
                } else {
                    $('#ssdNoSection').hide();
                }
            });

            // Form submission with AJAX
            $('#mohonForm').submit(function(e) {
                e.preventDefault();
                
                if (!confirm('Simpan Permohonan?')) {
                    return false;
                }

                var formData = new FormData(this);
                
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#mohonModal').modal('hide');
                        if (response.redirect_url) {
                            alert(response.message);
                            window.location.href = response.redirect_url;
                        } else {
                            alert('Permohonan berjaya disimpan.');
                            location.reload(); // Refresh the page to update the table
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            var errorMessage = 'Terdapat ralat:\n';
                            for (var field in errors) {
                                errorMessage += '• ' + errors[field][0] + '\n';
                            }
                            alert(errorMessage);
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            alert(xhr.responseJSON.message);
                        } else {
                            alert('Terdapat ralat. Sila cuba lagi.');
                        }
                    }
                });
            });

            // Reset form when modal is closed
            $('#mohonModal').on('hidden.bs.modal', function() {
                $('#mohonForm')[0].reset();
                $('#ssdNoSection').hide();
            });
        });
    </script>
    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif
    @if (session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
    @endif
@endpush
