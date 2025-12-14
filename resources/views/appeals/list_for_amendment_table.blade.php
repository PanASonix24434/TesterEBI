@php
    $user = auth()->user();
    $userRole = strtolower($user->peranan ?? '');
    
    // Use the isOfficer value passed from controller, don't recalculate
    // $isOfficer is already set by the controller
@endphp

<div class="table-responsive">
    <table class="table table-sm w-100 align-middle mb-0 text-nowrap">
        <thead class="table-light text-secondary small text-uppercase">
            <tr>
                <th class="text-center" style="width: 50px;">Bil</th>
                @if($isOfficer)
<<<<<<< HEAD
                    <th style="width: 120px;">No. Rujukan</th>
                    <th style="width: 100px;">No. Vesel</th>
                    <th style="width: 80px;">Zon</th>
                    <th>Nama Permohonan</th>
                    <th style="width: 120px;">Tarikh Permohonan</th>
                    <th style="width: 150px;">Status</th>
                    <th class="text-center" style="width: 80px;">Tindakan</th>
                @else
                    {{-- Applicant view columns --}}
                    <th style="width: 120px;">No. Rujukan</th>
                    <th style="width: 100px;">No. Vesel</th>
                    <th style="width: 80px;">Zon</th>
                    <th>Nama Permohonan</th>
                    <th style="width: 120px;">Tarikh Permohonan</th>
                    <th style="width: 150px;">Status</th>
=======
                    <th style="width: 140px;">No. Rujukan</th>
                    <th>Nama Permohonan</th>
                    <th style="width: 150px;">Nama Pemohon</th>
                    <th style="width: 100px;">Negeri</th>
                    <th style="width: 100px;">Daerah</th>
                    <th style="width: 140px;">Tarikh Kemaskini</th>
                    <th style="width: 120px;">Status Permohonan</th>
                    <th class="text-center" style="width: 80px;">Tindakan</th>
                @else
                    {{-- Applicant view columns --}}
                    <th>No. Rujukan</th>
                    <th>Nama Permohonan</th>
                    <th>Tarikh Kemaskini</th>
                    <th>Status Permohonan</th>
>>>>>>> testerebi/pali_MS04&MS05_2
                    <th class="text-center" style="width: 80px;">Tindakan</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($appeals as $i => $app)
                @php
                    // Get reference number (No. Rujukan)
                    $refNumber = $app->ref_number ?? 'APP-' . str_pad($app->id, 6, '0', STR_PAD_LEFT);
                    
                    // Get application name based on type
                    $namaPermohonan = 'Lain-lain';
                    if ($app->perakuan) {
                        if ($app->perakuan->type === 'kvp07') {
                            $namaPermohonan = 'Permohonan Rayuan Pindaan Syarat';
                        } elseif ($app->perakuan->type === 'kvp08') {
                            $namaPermohonan = 'Permohonan Lanjut Tempoh Sah Kelulusan Perolehan';
                        }
                    }
                    
                    // Status configuration for different user roles
<<<<<<< HEAD
                    // Updated to use only green (positive) and red (negative) colors
                    $statusConfig = [
                        'submitted' => [
                            'ppl' => ['text' => 'Menunggu semakan', 'class' => 'success'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'success'], 
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'success'],
                            'applicant' => ['text' => 'Dihantar', 'class' => 'success']
                        ],
                        'ppl_review' => [
                            'ppl' => ['text' => 'Dalam semakan', 'class' => 'success'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'success'],
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'success'],
                            'applicant' => ['text' => 'Menunggu semakan', 'class' => 'success']
                        ],
                        'kcl_review' => [
                            'ppl' => ['text' => 'Selesai disemak', 'class' => 'success'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'success'],
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'success'],
                            'applicant' => ['text' => 'Menunggu sokongan', 'class' => 'success']
=======
                    $statusConfig = [
                        'submitted' => [
                            'ppl' => ['text' => 'Menunggu semakan', 'class' => 'warning'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'warning'], 
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'warning'],
                            'applicant' => ['text' => 'Dihantar', 'class' => 'primary']
                        ],
                        'ppl_review' => [
                            'ppl' => ['text' => 'Dalam semakan', 'class' => 'info'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'warning'],
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'warning'],
                            'applicant' => ['text' => 'Menunggu semakan', 'class' => 'primary']
                        ],
                        'kcl_review' => [
                            'ppl' => ['text' => 'Selesai disemak', 'class' => 'success'],
                            'kcl' => ['text' => 'Menunggu sokongan', 'class' => 'warning'],
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'warning'],
                            'applicant' => ['text' => 'Menunggu sokongan', 'class' => 'primary']
>>>>>>> testerebi/pali_MS04&MS05_2
                        ],
                        'pk_review' => [
                            'ppl' => ['text' => 'Selesai disemak', 'class' => 'success'],
                            'kcl' => ['text' => 'Selesai disokong', 'class' => 'success'],
<<<<<<< HEAD
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'success'],
                            'applicant' => ['text' => 'Menunggu keputusan', 'class' => 'success']
                        ],
                        'ppl_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'danger']
                        ],
                        'kcl_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'danger']
                        ],
                        'pk_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'danger']
=======
                            'pk' => ['text' => 'Menunggu keputusan', 'class' => 'warning'],
                            'applicant' => ['text' => 'Menunggu keputusan', 'class' => 'primary']
                        ],
                        'ppl_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'warning']
                        ],
                        'kcl_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'warning']
                        ],
                        'pk_incomplete' => [
                            'all' => ['text' => 'Perlu dikemaskini', 'class' => 'warning']
>>>>>>> testerebi/pali_MS04&MS05_2
                        ],
                        'approved' => [
                            'all' => ['text' => 'Diluluskan', 'class' => 'success']
                        ],
                        'rejected' => [
                            'all' => ['text' => 'Tidak Diluluskan', 'class' => 'danger']
                        ]
                    ];
                    
                    // Determine user role type for status display
                    $roleType = 'applicant';
                    if (strpos($userRole, 'pegawai perikanan') !== false) {
                        $roleType = 'ppl';
                    } elseif (strpos($userRole, 'ketua cawangan') !== false) {
                        $roleType = 'kcl';  
                    } elseif (strpos($userRole, 'pengarah kanan') !== false) {
                        $roleType = 'pk';
                    }
                    
<<<<<<< HEAD
                    // Use new dual status system
                    // Show pegawai_status for officers, workflow-based status for applicants
                    if ($isOfficer) {
                        $statusText = $app->pegawai_status ?? 'Permohonan Diterima';
                    } else {
                        // Determine status based on workflow stages for applicant role
                        $pkSemakanStatus = $app->pk_semakan_status ?? '';
                        $pkDecision = $app->pk_decision ?? '';
                        $kclStatus = $app->kcl_status ?? '';
                        $kclSupport = $app->kcl_support ?? '';
                        $pplStatus = $app->ppl_status ?? '';
                        
                        // Priority order: Final decisions first, then current stage decisions, then workflow progress
                        if ($pkDecision === 'Diluluskan') {
                            $statusText = 'DILULUSKAN';
                        } elseif ($pkDecision === 'Tidak Diluluskan') {
                            $statusText = 'TIDAK LULUS';
                        } elseif ($kclSupport === 'Tidak Sokong') {
                            $statusText = 'TIDAK DISOKONG';
                        } elseif ($pplStatus === 'Tidak Lengkap') {
                            $statusText = 'TIDAK LENGKAP';
                        } elseif (!empty($app->pk_submitted_at)) {
                            // PK stage completed but no decision yet
                            $statusText = 'DIPROSES NEGERI';
                        } elseif (!empty($app->kcl_submitted_at)) {
                            // KCL stage completed, now in PK stage
                            $statusText = 'DIPROSES NEGERI';
                        } elseif (!empty($app->ppl_submitted_at)) {
                            // PPL stage completed, now in KCL stage
                            $statusText = 'DIPROSES DAERAH';
                        } elseif (!empty($app->submitted_at)) {
                            // Application submitted, now in PPL stage
                            $statusText = 'DIHANTAR';
                        } else {
                            // Default status
                            $statusText = 'DIHANTAR';
                        }
                    }
                    
                    // Determine status class based on status text
                    $statusClass = 'primary'; // default
                    if (in_array($statusText, ['DILULUSKAN', 'Diluluskan'])) {
                        $statusClass = 'success';
                    } elseif (in_array($statusText, ['TIDAK LULUS', 'TIDAK DISOKONG', 'TIDAK LENGKAP', 'TIDAK LULUS', 'Ditolak', 'Tidak Diluluskan', 'Perlu dikemaskini'])) {
                        $statusClass = 'danger';
                    } elseif (strpos($statusText, 'Semakan') !== false || strpos($statusText, 'Diproses') !== false || strpos($statusText, 'DIHANTAR') !== false) {
                        $statusClass = 'primary';
                    }
                    
                    $statusDisplay = ['text' => $statusText, 'class' => $statusClass];
                @endphp
                
                <tr class="align-middle hover-row">
                    <td class="text-center text-muted">
                        @php
                            // Calculate days since application was received
                            $daysSinceReceived = $app->created_at->diffInDays(now());
                            $indicatorClass = '';
                            
                            if ($daysSinceReceived > 14) {
                                $indicatorClass = 'dc3545'; // red - >14 days
                            } elseif ($daysSinceReceived >= 8) {
                                $indicatorClass = 'ffc107'; // warning - 8-14 days
                            } else {
                                $indicatorClass = '6c757d'; // gray - 0-7 days
                            }
                        @endphp
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <div class="rounded-circle" style="width: 8px; height: 8px; background-color: #{{ $indicatorClass }};"></div>
                            {{ $i + 1 }}
                        </div>
                    </td>
                    
                    {{-- Unified View Columns --}}
                    <td class="fw-medium">{{ $refNumber }}</td>
                    <td>{{ $app->perakuan->no_vesel ?? 'V' . str_pad($app->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $app->perakuan->zon ?? 'C' }}</td>
                    <td>{{ $namaPermohonan }}</td>
                    <td>{{ $app->created_at ? $app->created_at->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $statusDisplay['class'] }} text-white" style="border-radius: 4px;">
                            {{ $statusDisplay['text'] }}
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $incompleteStatuses = ['ppl_incomplete', 'kcl_incomplete', 'pk_incomplete'];
                        @endphp
                        
                        @if(in_array($app->status, $incompleteStatuses))
                            <button type="button" 
                                    class="btn btn-sm" style="background-color: #dc3545; color: #fff; border: 1px solid #dc3545; border-radius: 4px;" 
                                    title="Edit/Kemaskini"
                                    onclick="window.location.href='{{ route('appeals.edit', ['id' => $app->id]) }}'">
                                <i class="fas fa-edit" style="color: #fff;"></i>
                            </button>
                        @elseif($app->status === 'approved')
                            <div class="btn-group" role="group">
                                <button type="button" 
                                        class="btn btn-sm" style="background-color: #0052af; color: #fff; border: 1px solid #0052af; border-radius: 4px;" 
                                        title="Lihat Status"
                                        onclick="handleTindakanClick('{{ $app->id }}')">
                                    <i class="fas fa-search" style="color: #fff;"></i>
                                </button>
                                <a href="{{ route('appeals.print_letter', $app->id) }}" 
                                   target="_blank"
                                   class="btn btn-sm" style="background-color: #5da5eb; color: #000; border: 1px solid #ddd; border-radius: 4px;" 
                                   title="Cetak Surat">
                                    <i class="fas fa-print" style="color: #000;"></i>
                                </a>
                                <a href="{{ route('appeals.download_letter_pdf', $app->id) }}" 
                                   class="btn btn-sm" style="background-color: #3cdccd; color: #000; border: 1px solid #ddd; border-radius: 4px;" 
                                   title="Muat Turun">
                                    <i class="fas fa-download" style="color: #000;"></i>
                                </a>
                            </div>
                        @else
                            <button type="button" 
                                    class="btn btn-sm" style="background-color: #0052af; color: #fff; border: 1px solid #0052af; border-radius: 4px;" 
                                    title="Lihat Status"
                                    onclick="handleTindakanClick('{{ $app->id }}')">
                                <i class="fas fa-search" style="color: #fff;"></i>
                            </button>
                        @endif
                    </td>
                </tr>
                
                {{-- Status Details Row (only for Pelesen) - Will be loaded via AJAX --}}
                @if(!$isOfficer)
                <tr id="status-details-{{ $app->id }}" class="status-details-row" style="display: none;">
                    <td colspan="5" class="p-0">
                        <div id="status-content-{{ $app->id }}" class="status-content-placeholder">
                            <div class="text-center p-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-2 text-muted">Memuatkan status...</div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endif
=======
                    // Get status display
                    $statusDisplay = $statusConfig[$app->status][$roleType] ?? 
                                   $statusConfig[$app->status]['all'] ?? 
                                   ['text' => ucfirst(str_replace('_', ' ', $app->status)), 'class' => 'secondary'];
                @endphp
                
                <tr class="align-middle hover-row">
                    <td class="text-center text-muted">{{ $i + 1 }}</td>
                    
                    @if($isOfficer)
                        {{-- Officer View Columns --}}
                        <td class="fw-medium">{{ $refNumber }}</td>
                        <td>{{ $namaPermohonan }}</td>
                        <td>{{ $app->applicant->name ?? $app->applicant->username ?? '-' }}</td>
                        <td>{{ $app->perakuan->negeri_limbungan_baru ?? auth()->user()->state_id ?? '-' }}</td>
                        <td>{{ $app->perakuan->daerah_baru ?? auth()->user()->district ?? '-' }}</td>
                        <td>{{ $app->updated_at ? $app->updated_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $statusDisplay['class'] }} text-white">
                                {{ $statusDisplay['text'] }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('appeals.role_review', ['id' => $app->id]) }}" 
                               class="btn btn-sm btn-light border shadow-sm" title="Lihat Permohonan">
                                <i class="fas fa-eye text-primary"></i>
                            </a>
                        </td>
                    @else
                        {{-- Applicant View Columns for KPV-07/KPV-08 --}}
                        <td class="fw-medium">{{ $refNumber }}</td>
                        <td>{{ $namaPermohonan }}</td>
                        <td>{{ $app->updated_at ? $app->updated_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            @php
                                // Applicant-specific status configuration for KPV-07/KPV-08
                                $applicantStatusConfig = [
                                    'submitted' => ['text' => 'Dihantar', 'class' => 'primary'],
                                    'ppl_review' => ['text' => 'Menunggu semakan', 'class' => 'primary'],
                                    'kcl_review' => ['text' => 'Menunggu sokongan', 'class' => 'primary'],
                                    'pk_review' => ['text' => 'Menunggu keputusan', 'class' => 'primary'],
                                    'ppl_incomplete' => ['text' => 'Perlu dikemaskini', 'class' => 'warning'],
                                    'kcl_incomplete' => ['text' => 'Perlu dikemaskini', 'class' => 'warning'],
                                    'pk_incomplete' => ['text' => 'Perlu dikemaskini', 'class' => 'warning'],
                                    'approved' => ['text' => 'Diluluskan', 'class' => 'success'],
                                    'rejected' => ['text' => 'Tidak Diluluskan', 'class' => 'danger'],
                                    'draft' => ['text' => 'Draft', 'class' => 'secondary']
                                ];
                                
                                $applicantStatus = $applicantStatusConfig[$app->status] ?? 
                                                 ['text' => ucfirst(str_replace('_', ' ', $app->status)), 'class' => 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $applicantStatus['class'] }} text-white">
                                {{ $applicantStatus['text'] }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $incompleteStatuses = ['ppl_incomplete', 'kcl_incomplete', 'pk_incomplete'];
                            @endphp
                            @if(in_array($app->status, $incompleteStatuses))
                                <a href="{{ route('appeals.edit', ['id' => $app->id]) }}" 
                                   class="btn btn-sm btn-warning border shadow-sm" title="Edit/Kemaskini">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @else
                                <a href="{{ route('appeals.role_review', ['id' => $app->id]) }}" 
                                   class="btn btn-sm btn-light border shadow-sm" title="Lihat">
                                    <i class="fas fa-pencil text-primary"></i>
                                </a>
                            @endif
                        </td>
                    @endif
                </tr>
>>>>>>> testerebi/pali_MS04&MS05_2
            @empty
                <tr>
                    <td colspan="{{ $isOfficer ? '9' : '6' }}" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                        Tiada permohonan untuk dipaparkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<<<<<<< HEAD

<script>
// Handle Tindakan button click - redirect to appropriate review page based on review type or role
function handleTindakanClick(appealId) {
    console.log('Tindakan button clicked for appeal:', appealId);
    
    // Get review type from PHP (if set via URL parameter ?review=ppl/kcl/pk)
    const reviewType = '{{ $reviewType ?? "" }}';
    console.log('Review type:', reviewType);
    
    // Priority 1: If we're in review mode, route to the specific review page
    if (reviewType === 'ppl') {
        console.log('Routing to PPL review page');
        window.location.href = `{{ url('/appeals/ppl-review') }}/${appealId}`;
        return;
    } else if (reviewType === 'kcl') {
        console.log('Routing to KCL review page');
        window.location.href = `{{ url('/appeals/kcl-review') }}/${appealId}`;
        return;
    } else if (reviewType === 'pk') {
        console.log('Routing to PK review page');
        window.location.href = `{{ url('/appeals/pk-review') }}/${appealId}`;
        return;
    }
    
    // Priority 2: Fall back to user role detection if not in review mode
    const userRole = '{{ $userRole ?? "" }}';
    console.log('User role:', userRole);
    
    // Check for officer roles and redirect to their review pages
    if (userRole.includes('pegawai perikanan')) {
        // PPL Officer - redirect to PPL review page
        window.location.href = `{{ url('/appeals/ppl-review') }}/${appealId}`;
    } else if (userRole.includes('ketua cawangan')) {
        // KCL Officer - redirect to KCL review page
        window.location.href = `{{ url('/appeals/kcl-review') }}/${appealId}`;
    } else if (userRole.includes('pengarah kanan')) {
        // PK Officer - redirect to PK review page
        window.location.href = `{{ url('/appeals/pk-review') }}/${appealId}`;
    } else {
        // Applicant - redirect to status page
        window.location.href = `{{ url('/appeals') }}/${appealId}/status`;
    }
}
</script>
=======
>>>>>>> testerebi/pali_MS04&MS05_2
