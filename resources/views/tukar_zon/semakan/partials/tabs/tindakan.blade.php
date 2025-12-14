@php
    $user = auth()->user();
    $userRole = $user?->pegawai_role;
    $isRayuanFlow = $isRayuanFlow ?? false;
    $rayuan = $rayuan ?? null;
    $isFad = $userRole === 'FA(D)';
    $isKdp = $userRole === 'KDP';
    $isPpw = $userRole === 'PPW';
    $isFan = $userRole === 'FA(N)';
    $isKcspt = $userRole === 'KCSPT(N)';
    $isPpn = $userRole === 'PPN/JPLS';
    $isPpl = $userRole === 'PPL/PPLD/PPT';
    $isKcl = $userRole === 'KCL/KCLD/KCT';
    $isPkspt = $userRole === 'PK(SPT)';
    $canAct = $isFad || $isKdp || $isPpw || $isFan || $isKcspt || $isPpn || $isPpl || $isKcl || $isPkspt;
    $isKdpPaymentVerificationStage = $isKdp && $permohonan->status === 'Kelulusan - Pengesahan Resit';
    $isKdpPostApprovalStage = $isKdp && $permohonan->status === 'Kelulusan - Rekod SSD';
    $isKdpPrintStage = $isKdp && $permohonan->status === 'Cetak Lesen';
    $isFadPaymentStage = $isFad && $permohonan->status === 'Kelulusan - Resit Bayaran';
    $isPostInspectionStage = $isKdp && $permohonan->status === 'Pemeriksaan Selesai';
    $isSchedulingStage = $isKdp && ! $isPostInspectionStage && ! $isKdpPostApprovalStage && ! $isKdpPaymentVerificationStage && ! $isKdpPrintStage;

    $historyStatus = $reviewHistory->status ?? null;
    $storedRemarks = $reviewHistory->ulasan ?? '';
    $selectedFlag = old('review_flag', match ($historyStatus) {
        'Lengkap' => '1',
        'Tidak Lengkap' => '0',
        default => null,
    });
    $remarksValue = \Illuminate\Support\Str::upper(old('remarks', $storedRemarks ?? ''));
    $supportSelected = old('support_flag', $reviewHistory?->pejabat ?? null);
    $decisionSelected = old('decision_flag', $reviewHistory?->negeri ?? null);
    $paymentConfirmationValue = old('payment_confirmation', $reviewHistory?->pejabat ? strtolower($reviewHistory->pejabat) : null);

    $roleSlug = match (true) {
        $isFad => 'fad',
        $isKdp => 'kdp',
        $isPpw => 'ppw',
        $isFan => 'fan',
        $isKcspt => 'kcspt',
        $isPpn => 'ppn-jpls',
        $isPpl => 'ppl',
        $isKcl => 'kcl',
        $isPkspt => 'pkspt',
        default => 'unknown',
    };

    // Defaults for KDP scheduling data
    $inspectionDate = null;
    $inspectionPlace = null;
    $locationOptions = [];
    $internalFixedRoles = [];
    $internalFixedOfficerOptions = [];
    $internalExtraRoleOptions = [];
    $internalUserMap = [];
    $externalRoleOptions = [];
    $externalUserMap = [];
    $internalFixedAssignments = [];
    $internalExtraAssignments = [];
    $externalExtraAssignments = [];
    $internalExtraStart = 0;
    $externalExtraStart = 0;

    if ($isSchedulingStage) {
        $savedInspection = $permohonan->inspection;
        $inspectionDate = old('inspection_date', $savedInspection?->inspection_date?->format('Y-m-d'));
        $inspectionPlace = old('inspection_place', $savedInspection?->inspection_place);

        $locationOptions = [
            ['value' => 'LIMBUNGAN_ABC', 'label' => 'Limbungan ABC'],
            ['value' => 'LIMBUNGAN_DEF', 'label' => 'Limbungan DEF'],
            ['value' => 'PELABUHAN_KLANG', 'label' => 'Pelabuhan Klang'],
            ['value' => 'KUANTAN', 'label' => 'Kuantan'],
            ['value' => 'JOHOR', 'label' => 'Johor'],
        ];

        $internalFixedRoles = [
            ['label' => 'Pegawai Pemeriksa 1', 'role_key' => 'pegawai_pemeriksa_1'],
            ['label' => 'Pegawai Pemeriksa 2', 'role_key' => 'pegawai_pemeriksa_2'],
        ];

        $internalFixedOfficerOptions = [
            ['id' => '1', 'name' => 'Ahmad bin Ali'],
            ['id' => '2', 'name' => 'Siti binti Hassan'],
            ['id' => '3', 'name' => 'Farid bin Karim'],
        ];

        $internalExtraRoleOptions = [
            ['value' => 'role_teknikal', 'label' => 'Pegawai Teknikal'],
            ['value' => 'role_jurutera', 'label' => 'Jurutera Pemeriksa'],
            ['value' => 'role_operasi', 'label' => 'Pegawai Operasi'],
        ];

        $internalUserMap = [
            'role_teknikal' => [
                ['id' => '11', 'name' => 'Razali Ismail'],
                ['id' => '12', 'name' => 'Sofia Mohamed'],
            ],
            'role_jurutera' => [
                ['id' => '21', 'name' => 'Azman Ali'],
                ['id' => '22', 'name' => 'Nurul Izzah'],
            ],
            'role_operasi' => [
                ['id' => '31', 'name' => 'Hakim Rahman'],
                ['id' => '32', 'name' => 'Melissa Chan'],
            ],
        ];

        $externalRoleOptions = [
            ['value' => 'role_luar_teknikal', 'label' => 'Pegawai Teknikal Luar'],
            ['value' => 'role_luar_operasi', 'label' => 'Pegawai Operasi Luar'],
        ];

        $externalUserMap = [
            'role_luar_teknikal' => [
                ['id' => '901', 'name' => 'Faizal Rahman'],
                ['id' => '902', 'name' => 'Tan Li Yi'],
            ],
            'role_luar_operasi' => [
                ['id' => '903', 'name' => 'Imran Zaki'],
                ['id' => '904', 'name' => 'Goh Mei Lin'],
            ],
        ];

        // Load saved assignments from database
        $savedInternalFixed = [];
        $savedInternalExtra = [];
        $savedExternalExtra = [];

        if ($savedInspection && $savedInspection->assignments) {
            foreach ($savedInspection->assignments as $assignment) {
                $data = [
                    'role_key' => $assignment->role_key,
                    'user_id' => $assignment->user_id,
                ];

                if ($assignment->assignment_type === 'internal_fixed') {
                    $savedInternalFixed[] = $data;
                } elseif ($assignment->assignment_type === 'internal_extra') {
                    $savedInternalExtra[] = $data;
                } elseif ($assignment->assignment_type === 'external_extra') {
                    $savedExternalExtra[] = [
                        'role_key' => $assignment->role_key,
                        'user_id' => $assignment->user_id,
                        'email' => $assignment->email,
                    ];
                }
            }
        }

        // Default internal fixed if no saved data
        if (empty($savedInternalFixed)) {
            $savedInternalFixed = [
                ['role_key' => 'pegawai_pemeriksa_1', 'user_id' => ''],
                ['role_key' => 'pegawai_pemeriksa_2', 'user_id' => ''],
            ];
        }

        $internalFixedAssignments = old('assigned_internal_fixed', $savedInternalFixed);
        $internalExtraAssignments = array_values(old('assigned_internal_extra', $savedInternalExtra));
        $externalExtraAssignments = array_values(old('assigned_external_extra', $savedExternalExtra));

        $internalExtraStart = count($internalExtraAssignments);
        $externalExtraStart = count($externalExtraAssignments);
    }
@endphp

<div class="tab-section tindakan-section">
    @if (! (($isFad && $isFadPaymentStage) || ($isKdp && $isKdpPaymentVerificationStage)))
        <h5 class="fw-bold mb-0">
            @if ($isFad)
                Tindakan: Semakan Dokumen
            @elseif ($isKdp)
                @if ($isKdpPostApprovalStage)
                    Tindakan: Nombor SSD Lesen Lama
                @elseif ($isPostInspectionStage)
                    Tindakan: Semakan Laporan &amp; Keputusan
                @elseif ($isSchedulingStage)
                    Tindakan: Semakan Permohonan &amp; Penjadualan Pemeriksaan
                @else
                    Tindakan: Semakan Permohonan
                @endif
            @elseif ($isPpw || $isFan)
                Tindakan: Sokongan &amp; Ulasan
            @else
                Tindakan: Semakan Dokumen
            @endif
        </h5>
        <small class="text-muted">
            @if ($isFad)
                Bahagian ini membolehkan anda merekod status semakan dokumen permohonan yang telah diterima.
            @elseif ($isKdp)
                @if ($isKdpPostApprovalStage)
                    Bahagian ini membolehkan anda merekodkan nombor siri SSD lesen lama pemohon selepas kelulusan.
                @elseif ($isPostInspectionStage)
                    Bahagian ini membolehkan anda menyemak keputusan pemeriksaan dan merekod keputusan susulan.
                @elseif ($isSchedulingStage)
                    Bahagian ini membolehkan anda menyemak permohonan dan menetapkan cadangan tarikh, lokasi serta penugasan pemeriksaan vesel.
                @else
                    Bahagian ini membolehkan anda merekod status semakan permohonan ini.
                @endif
            @elseif ($isPpw || $isFan)
                Bahagian ini membolehkan anda mengesahkan semakan, sokongan, serta ulasan bagi permohonan ini.
            @else
                Bahagian ini membolehkan anda merekod status semakan dokumen permohonan yang telah diterima.
            @endif
        </small>
        <hr>
    @endif

    @if ($canAct)
        @if ($isFad)
            @if ($isFadPaymentStage)
                @include('tukar_zon.semakan.partials.tabs.fad-receipts', [
                    'permohonan' => $permohonan,
                    'roleSlug' => $roleSlug,
                    'receipts' => $receipts ?? collect(),
                ])
            @else
                <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                    </div>

                    <div class="d-flex mb-2 gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="semakan_1" value="1" @checked($selectedFlag === '1')>
                            <label class="form-check-label" for="semakan_1">Lengkap</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="semakan_2" value="0" @checked($selectedFlag === '0')>
                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                        </div>
                    </div>
                    @error('review_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                    </div>

                    <textarea
                        name="remarks"
                        id="remarksField"
                        rows="4"
                        class="form-control mb-2"
                        placeholder="Masukkan ulasan..."
                    >{{ trim($remarksValue) }}</textarea>
                    @error('remarks')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </form>
            @endif

        @elseif ($isKdp)
            @if ($isKdpPaymentVerificationStage)
                <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <div class="mb-3 ps-0">
                        <h5 class="fw-bold mb-0">Tindakan: Pengesahan Resit Pembayaran</h5>
                        <small class="text-muted">Semakan & Pengesahan Resit Pembayaran.</small>
                    </div>

                    @forelse (($receipts ?? collect()) as $index => $receipt)
                        <div class="card shadow-sm border mb-3">
                            <div class="card-body">
                                <div class="fw-bold mb-2">Butiran Resit</div>
                                <div class="border rounded p-2 mb-3">
                                    <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                                        <tbody>
                                            <tr>
                                                <td class="table-primary col-md-3">No. Resit</td>
                                                <td>{{ $receipt->receipt_no ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="table-primary">Tarikh Resit</td>
                                                <td>{{ optional($receipt->receipt_date)->format('d/m/Y') ?? '—' }}</td>
                                            </tr>
                                            @if (! empty($receipt->attachment_path))
                                                <tr>
                                                    <td class="table-primary">Lampiran Resit</td>
                                                    <td>
                                                        <a href="{{ asset('storage/' . $receipt->attachment_path) }}" class="btn btn-sm btn-primary" target="_blank">
                                                            <i class="fa fa-file"></i> Lihat
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td class="table-primary">Jumlah (RM)</td>
                                                <td>{{ number_format((float) $receipt->total_amount, 2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="fw-bold mb-2">Senarai Item</div>
                                <div class="border rounded p-2">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-primary">
                                            <tr>
                                                <th style="width:60px;">Bil.</th>
                                                <th>Item / Perihal</th>
                                                <th style="width:150px;" class="text-end">Amaun (RM)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($receipt->items as $itemIndex => $item)
                                                <tr>
                                                    <td class="text-center">{{ $itemIndex + 1 }}</td>
                                                    <td>{{ \Illuminate\Support\Str::upper($item->description ?? '—') }}</td>
                                                    <td class="text-end">{{ number_format((float) $item->amount, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">Tiada item direkodkan.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning">
                            Tiada resit direkodkan untuk semakan.
                        </div>
                    @endforelse

                    <hr class="my-4">

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sahkan status semakan resit.</small>
                    </div>

                    <div class="d-flex mb-2 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="kdpSemakanLengkap" value="1" @checked($selectedFlag === '1') required>
                            <label class="form-check-label" for="kdpSemakanLengkap">Lengkap</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="kdpSemakanTidakLengkap" value="0" @checked($selectedFlag === '0') required>
                            <label class="form-check-label" for="kdpSemakanTidakLengkap">Tidak Lengkap</label>
                        </div>
                    </div>
                    @error('review_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <div id="kdpPaymentConfirmationSection" style="{{ $selectedFlag === '1' ? '' : 'display:none;' }}">
                        <div class="mb-3 ps-0">
                            <label class="fw-bold mb-0">Pengesahan Bayaran <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sahkan status pembayaran rasmi.</small>
                        </div>

                        <div class="d-flex mb-2 gap-4 flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_confirmation" id="kdpBayaranSah" value="sah" @checked($paymentConfirmationValue === 'sah')>
                                <label class="form-check-label" for="kdpBayaranSah">Sah</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_confirmation" id="kdpBayaranTidakSah" value="tidak_sah" @checked($paymentConfirmationValue === 'tidak_sah')>
                                <label class="form-check-label" for="kdpBayaranTidakSah">Tidak Sah</label>
                            </div>
                        </div>
                        @error('payment_confirmation')
                            <div class="text-danger small mb-3">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini.</small>
                    </div>
                    <textarea
                        name="remarks"
                        id="remarksField"
                        rows="4"
                        class="form-control mb-3"
                        placeholder="Masukkan ulasan..."
                        required
                    >{{ trim($remarksValue) }}</textarea>
                    @error('remarks')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </form>
            @elseif ($isKdpPrintStage)
                @php
                    $pinNumber = $permohonan->pin_number ?? '';
                    $licenseNumber = $permohonan->reference_no ?? 'LESEN-000000';
                    $licenseLogsCollection = ($licensePrintLogs ?? collect())->values();
                    $existingSerials = $licenseLogsCollection->pluck('serial_number')->map(fn ($value) => strtoupper($value))->values();
                    $licenseAttempts = $licenseLogsCollection->count();
                    $licenseResult = $permohonan->license_print_result;
                    $existingSerial = $permohonan->license_print_serial ? strtoupper($permohonan->license_print_serial) : null;
                    $licenseStatusLabel = match ($licenseResult) {
                        'lulus' => 'Lulus',
                        'rosak' => 'Rosak',
                        default => 'Belum dicetak',
                    };
                    $licenseStatusClass = match ($licenseResult) {
                        'lulus' => 'badge bg-success status-badge text-white',
                        'rosak' => 'badge bg-danger status-badge text-white',
                        default => 'badge bg-secondary status-badge text-white',
                    };
                @endphp

                <form
                    id="tindakanForm"
                    method="POST"
                    action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}"
                    data-role="{{ $roleSlug }}"
                    data-print-stage="1"
                    data-print-pin="{{ $pinNumber }}"
                    data-print-log-url="{{ route('tukar_zon.semakan.print-license.log', $permohonan) }}"
                    novalidate
                >
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <h5 class="fw-bold mb-0">Tindakan: Cetak Lesen</h5>
                    <small class="text-muted">
                        Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
                    </small>
                    <hr class="mb-3">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="printPinInput" class="form-label fw-bold">No. PIN</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="printPinInput" placeholder="Masukkan PIN">
                                <button type="button" class="btn btn-outline-secondary" id="printVerifyPinButton">Sahkan PIN</button>
                            </div>
                            <div id="printPinError" class="text-danger small d-none mt-1">PIN tidak sah.</div>
                            <div id="printPinSuccess" class="text-success small d-none mt-1">PIN disahkan.</div>
                        </div>
                    </div>

                    <div id="printPinAlert" class="mb-3 d-none"></div>

                    <div
                        class="cetakan-wrap d-none"
                        data-wrap-id="lesen"
                        data-label="Lesen"
                        data-used-serials="{{ e($existingSerials->toJson()) }}"
                        data-attempt="{{ $licenseAttempts }}"
                        data-result="{{ $licenseResult ?? '' }}"
                        data-current-serial="{{ $existingSerial ?? '' }}"
                    >
                        <div class="fw-bold mb-2">Cetakan Lesen</div>
                        <div class="table-responsive rounded border p-2">
                            <table class="table table-borderless align-middle mb-0 cetakan-table">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="min-width:160px;">No. Lesen</th>
                                        <th style="min-width:220px;">Siri Kertas Lesen</th>
                                        <th style="width:160px;">Tindakan</th>
                                        <th class="text-center">Status</th>
                                        <th style="width:110px;">Rekod</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr data-row-id="lesen">
                                        <td class="license-number">{{ $licenseNumber }}</td>
                                        <td>
                                            <input
                                                type="text"
                                                class="form-control form-control-sm serial-input"
                                                placeholder="Contoh: SLP-001234"
                                                value="{{ $existingSerial ?? '' }}"
                                                @if ($licenseResult === 'lulus') readonly @endif
                                            >
                                            <div class="invalid-feedback">Siri diperlukan &amp; tidak boleh diguna semula.</div>
                                        </td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $licenseResult === 'lulus' ? 'btn-success' : 'btn-secondary' }} action-print"
                                                data-modal-target="printModal-lesen"
                                                @if ($licenseResult === 'lulus') disabled data-locked="1" @else disabled @endif
                                            >
                                                {{ $licenseResult === 'lulus' ? 'Telah Dicetak' : 'Cetak' }}
                                            </button>
                                        </td>
                                        <td class="status-cell text-center">
                                            <span class="{{ $licenseStatusClass }}">{{ $licenseStatusLabel }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-secondary view-history" data-bs-toggle="collapse" data-bs-target="#history-lesen" aria-expanded="false" aria-controls="history-lesen">
                                                <i class="fa fa-list"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-light collapse" id="history-lesen">
                                        <td colspan="5">
                                            <div class="p-2">
                                                <div class="fw-bold mb-2">Rekod Cetakan</div>
                                                <div class="table-responsive">
                                                    <table class="table table-borderless table-sm history-table mb-0">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <th>Bil</th>
                                                                <th>Masa</th>
                                                                <th>Siri Kertas</th>
                                                                <th>Keputusan</th>
                                                                <th>Sebab Rosak</th>
                                                                <th>Catatan</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($licenseLogsCollection as $index => $log)
                                                                <tr>
                                                                    <td>{{ $index + 1 }}</td>
                                                                    <td>{{ optional($log->created_at)->format('d/m/Y H:i:s') }}</td>
                                                                    <td>{{ strtoupper($log->serial_number) }}</td>
                                                                    <td>{{ strtoupper($log->result === 'lulus' ? 'Lulus' : 'Rosak') }}</td>
                                                                    <td>{{ $log->defect_reason ? strtoupper($log->defect_reason) : '—' }}</td>
                                                                    <td>{{ $log->notes ? strtoupper($log->notes) : '—' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>

                {{-- Modal: Cetak Lesen --}}
                <div class="modal fade" id="printModal-lesen" tabindex="-1" aria-labelledby="printModal-lesenLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold" id="printModal-lesenLabel"><i class="fa fa-print me-1"></i> Sahkan Hasil Cetakan Lesen</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <div class="small text-muted mb-2">
                                    No Lesen: <span class="fw-semibold cetakan-modal-lic">—</span><br>
                                    Siri Kertas: <span class="fw-semibold cetakan-modal-serial">—</span>
                                </div>

                                <div class="rounded border p-2">
                                    <div class="form-check">
                                        <input class="form-check-input cetakan-res-ok" type="radio" name="print_result_lesen" value="ok" checked>
                                        <label class="form-check-label">Lulus (Tiada Kecacatan)</label>
                                    </div>
                                    <hr class="my-2">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input cetakan-res-defect" type="radio" name="print_result_lesen" value="defect">
                                        <label class="form-check-label">Rosak / Kecacatan</label>
                                    </div>

                                    <div class="cetakan-defect-fields ps-3" style="display:none;">
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Sebab Kecacatan</label>
                                            <select class="form-select form-select-sm cetakan-defect-reason">
                                                <option value="">-- Pilih sebab --</option>
                                                <option value="Cetakan pudar/bergaris">Cetakan pudar/bergaris</option>
                                                <option value="Kertas koyak/kedut">Kertas koyak/kedut</option>
                                                <option value="Kertas tersumbat">Kertas tersumbat</option>
                                                <option value="Penjajaran senget">Penjajaran senget</option>
                                                <option value="Lain-lain">Lain-lain</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Catatan (pilihan)</label>
                                            <textarea class="form-control form-control-sm cetakan-defect-note" rows="2" placeholder="Nyatakan butiran ringkas..."></textarea>
                                        </div>
                                        <div class="text-danger small d-none cetakan-defect-error">Sebab kecacatan diperlukan.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-primary cetakan-confirm-btn">Sahkan &amp; Rekod</button>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($isKdpPostApprovalStage)
                <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. Siri SSD Lesen Baru <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                name="no_siri_ssd"
                                placeholder="Masukkan nombor siri SSD lesen baru"
                                value="{{ old('no_siri_ssd', optional($permohonan->pemohonProfile)->no_siri_ssd_lesen) }}"
                                data-field-label="No. Siri SSD Lesen Baru"
                                required
                            >
                            <small class="text-muted">Sila rekodkan nombor siri SSD lesen baru pemohon.</small>
                            @error('no_siri_ssd')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            @elseif ($isPostInspectionStage)
                <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Semakan Keputusan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sahkan status keputusan selepas menerima laporan pemeriksaan</small>
                    </div>

                    <div class="d-flex mb-3 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="postInspectionLengkap" value="1" @checked($selectedFlag === '1') required>
                            <label class="form-check-label" for="postInspectionLengkap">Lengkap</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="postInspectionTidakLengkap" value="0" @checked($selectedFlag === '0') required>
                            <label class="form-check-label" for="postInspectionTidakLengkap">Tidak Lengkap</label>
                        </div>
                    </div>
                    @error('review_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Nyatakan ulasan ringkas berdasarkan penilaian laporan pemeriksaan</small>
                    </div>

                    <textarea
                        name="remarks"
                        id="remarksField"
                        rows="4"
                        class="form-control mb-2"
                        placeholder="Masukkan ulasan..."
                    >{{ trim($remarksValue) }}</textarea>
                    @error('remarks')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </form>
            @else
                <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                    @csrf
                    <input type="hidden" name="action" id="tindakanAction" value="">

                    <div class="mb-3 pl-0">
                        <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                    </div>

                    <div class="d-flex mb-4 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkap" value="1" onchange="handleSemakanChange()" @checked($selectedFlag === '1') required>
                            <label class="form-check-label" for="semakanLengkap">Lengkap</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkap" value="0" onchange="handleSemakanChange()" @checked($selectedFlag === '0') required>
                            <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
                        </div>
                    </div>
                    @error('review_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <div id="inspectionDateSection" style="{{ $selectedFlag === '1' ? '' : 'display:none;' }}">
                        <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Cadangan Tarikh Pemeriksaan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Masukkan tarikh cadangan untuk pemeriksaan vesel</small>
                        </div>
                        <input
                            type="date"
                            name="inspection_date"
                            id="dateCadang"
                            class="form-control mb-3"
                            min="{{ now()->toDateString() }}"
                            value="{{ $inspectionDate }}"
                            data-kdp-toggle
                        >

                        <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Cadangan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Pilih lokasi cadangan pemeriksaan</small>
                        </div>
                        <select name="inspection_place" id="placeCadang" class="form-select mb-4" data-kdp-toggle>
                            <option value="" selected disabled>Sila pilih tempat pemeriksaan</option>
                            @foreach ($locationOptions as $option)
                                <option value="{{ $option['value'] }}" @selected($inspectionPlace === $option['value'])>{{ $option['label'] }}</option>
                            @endforeach
                        </select>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-0">A. Penugasan (Dalam Sistem)</h5>
                            <small class="text-muted">Tetapkan pegawai pemeriksa yang berdaftar dalam sistem.</small>
                        </div>
                        <div class="p-2 border rounded">
                            <table class="table table-borderless mb-0 align-middle" id="tblDalam">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="col-md-4">Peranan</th>
                                        <th>Pegawai</th>
                                        <th class="text-end" style="width:64px;">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody id="tblDalamBody">
                                    @foreach ($internalFixedRoles as $index => $role)
                                        <tr>
                                            <td class="table-primary">
                                                {{ $role['label'] }}
                                                <input type="hidden" name="assigned_internal_fixed[{{ $index }}][role_key]" value="{{ $role['role_key'] }}">
                                            </td>
                                            <td>
                                                <select class="form-select" name="assigned_internal_fixed[{{ $index }}][user_id]" data-kdp-toggle>
                                                    <option value="" selected>Sila pilih pegawai</option>
                                                    @foreach ($internalFixedOfficerOptions as $option)
                                                        <option value="{{ $option['id'] }}" @selected(data_get($internalFixedAssignments[$index] ?? [], 'user_id') == $option['id'])>{{ $option['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td></td>
                                        </tr>
                                    @endforeach

                                @foreach ($internalExtraAssignments as $extraIndex => $assignment)
                                    <tr class="extra-row">
                                        <td class="table-primary">
                                            <label class="visually-hidden">Peranan</label>
                                            <select class="form-select role-select" name="assigned_internal_extra[{{ $extraIndex }}][role_key]" required data-kdp-toggle>
                                                <option value="" selected disabled>Sila pilih peranan</option>
                                                @foreach ($internalExtraRoleOptions as $option)
                                                    <option value="{{ $option['value'] }}" @selected(data_get($assignment, 'role_key') === $option['value'])>{{ $option['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <label class="visually-hidden">Pegawai</label>
                                            <select class="form-select user-select" name="assigned_internal_extra[{{ $extraIndex }}][user_id]" @if(empty(data_get($assignment, 'user_id'))) disabled @endif required data-kdp-toggle>
                                                <option value="" selected disabled>Sila pilih pegawai</option>
                                                @if (!empty(data_get($assignment, 'role_key')))
                                                    @foreach ($internalUserMap[data_get($assignment, 'role_key')] ?? [] as $officer)
                                                        <option value="{{ $officer['id'] }}" @selected(data_get($assignment, 'user_id') == $officer['id'])>{{ $officer['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-danger btn-del" title="Buang">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddDalam">
                                <i class="fa fa-plus"></i> Tambah Peranan (Dalam Sistem)
                            </button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5 class="fw-bold mb-0">B. Penugasan (Luar Sistem)</h5>
                        <small class="text-muted">Isi maklumat pegawai luar sistem jika diperlukan.</small>
                    </div>
                    <div class="p-2 border rounded">
                        <table class="table table-borderless mb-0 align-middle" id="tblLuar">
                            <thead class="table-warning">
                                <tr>
                                    <th class="col-md-4">Peranan</th>
                                    <th>Pegawai</th>
                                    <th>Emel</th>
                                    <th class="text-end" style="width:64px;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="tblLuarBody">
                                @foreach ($externalExtraAssignments as $extraIndex => $assignment)
                                    <tr class="extra-row">
                                        <td class="table-warning">
                                            <label class="visually-hidden">Peranan</label>
                                            <select class="form-select role-select" name="assigned_external_extra[{{ $extraIndex }}][role_key]" required data-kdp-toggle>
                                                <option value="" selected disabled>Sila pilih peranan</option>
                                                @foreach ($externalRoleOptions as $option)
                                                    <option value="{{ $option['value'] }}" @selected(data_get($assignment, 'role_key') === $option['value'])>{{ $option['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <label class="visually-hidden">Pegawai</label>
                                            <select class="form-select user-select" name="assigned_external_extra[{{ $extraIndex }}][user_id]" @if(empty(data_get($assignment, 'user_id'))) disabled @endif required data-kdp-toggle>
                                                <option value="" selected disabled>Sila pilih pegawai</option>
                                                @if (!empty(data_get($assignment, 'role_key')))
                                                    @foreach ($externalUserMap[data_get($assignment, 'role_key')] ?? [] as $officer)
                                                        <option value="{{ $officer['id'] }}" @selected(data_get($assignment, 'user_id') == $officer['id'])>{{ $officer['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <input type="email" class="form-control email-input" name="assigned_external_extra[{{ $extraIndex }}][email]" value="{{ data_get($assignment, 'email') }}" placeholder="contoh@domain.com" @if(empty(data_get($assignment, 'user_id'))) disabled @endif required data-kdp-toggle>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-danger btn-del" title="Buang">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddLuar">
                                <i class="fa fa-plus"></i> Tambah Peranan (Luar Sistem)
                            </button>
                        </div>
                    </div>
                </div>

                        <div class="mb-3 pl-0 mt-4">
                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                        </div>
                        <textarea
                            name="remarks"
                            id="remarksField"
                            rows="4"
                            class="form-control mb-4"
                            placeholder="Masukkan ulasan..."
                        >{{ trim($remarksValue) }}</textarea>
                        @error('remarks')
                            <div class="text-danger small mb-3">{{ $message }}</div>
                        @enderror
                    </div>
                </form>

                <template id="tplDalam">
                    <tr class="extra-row">
                        <td class="table-primary">
                            <label class="visually-hidden">Peranan</label>
                            <select class="form-select role-select" name="assigned_internal_extra[0][role_key]" required data-kdp-toggle>
                                <option value="" selected disabled>Sila pilih peranan</option>
                                @foreach ($internalExtraRoleOptions as $option)
                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <label class="visually-hidden">Pegawai</label>
                            <select class="form-select user-select" name="assigned_internal_extra[0][user_id]" required disabled data-kdp-toggle>
                                <option value="" selected disabled>Sila pilih pegawai</option>
                            </select>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-danger btn-del" title="Buang">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </template>

                <template id="tplLuar">
                    <tr class="extra-row">
                        <td class="table-warning">
                            <label class="visually-hidden">Peranan</label>
                            <select class="form-select role-select" name="assigned_external_extra[0][role_key]" required data-kdp-toggle>
                                <option value="" selected disabled>Sila pilih peranan</option>
                                @foreach ($externalRoleOptions as $option)
                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <label class="visually-hidden">Pegawai</label>
                            <select class="form-select user-select" name="assigned_external_extra[0][user_id]" required disabled data-kdp-toggle>
                                <option value="" selected disabled>Sila pilih pegawai</option>
                            </select>
                        </td>
                        <td>
                            <input type="email" class="form-control email-input" name="assigned_external_extra[0][email]" placeholder="contoh@domain.com" required disabled data-kdp-toggle>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-danger btn-del" title="Buang">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </template>
            @endif
        @elseif ($isPpw || $isFan)
            <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                @csrf
                <input type="hidden" name="action" id="tindakanAction" value="">

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                </div>

                <div class="d-flex mb-3 gap-4 flex-wrap">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkapSokongan" value="1" @checked($selectedFlag === '1') required>
                        <label class="form-check-label" for="semakanLengkapSokongan">Lengkap</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkapSokongan" value="0" @checked($selectedFlag === '0') required>
                        <label class="form-check-label" for="semakanTidakLengkapSokongan">Tidak Lengkap</label>
                    </div>
                </div>
                @error('review_flag')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <div id="sokonganSection" style="{{ $selectedFlag === '1' ? '' : 'display:none;' }}">
                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
                    </div>

                    <div class="d-flex mb-3 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="support_flag" id="supportYes" value="1" @checked($supportSelected === '1')>
                            <label class="form-check-label" for="supportYes">Sokong</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="support_flag" id="supportNo" value="0" @checked($supportSelected === '0')>
                            <label class="form-check-label" for="supportNo">Tidak Sokong</label>
                        </div>
                    </div>
                    @error('support_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
                </div>
                <textarea
                    name="remarks"
                    id="remarksField"
                    rows="4"
                    class="form-control mb-3"
                    placeholder="Masukkan ulasan..."
                >{{ trim($remarksValue) }}</textarea>
                @error('remarks')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror
            </form>
        @elseif ($isKcspt || $isPpl)
            <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                @csrf
                <input type="hidden" name="action" id="tindakanAction" value="">

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                </div>

                <div class="d-flex mb-3 gap-4 flex-wrap">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkapGeneric" value="1" @checked($selectedFlag === '1') required>
                        <label class="form-check-label" for="semakanLengkapGeneric">Lengkap</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkapGeneric" value="0" @checked($selectedFlag === '0') required>
                        <label class="form-check-label" for="semakanTidakLengkapGeneric">Tidak Lengkap</label>
                    </div>
                </div>
                @error('review_flag')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                </div>
                <textarea
                    name="remarks"
                    id="remarksField"
                    rows="4"
                    class="form-control mb-3"
                    placeholder="Masukkan ulasan..."
                >{{ trim($remarksValue) }}</textarea>
                @error('remarks')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror
            </form>
        @elseif ($isPpn || $isKcl)
            <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                @csrf
                <input type="hidden" name="action" id="tindakanAction" value="">

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                </div>

                <div class="d-flex mb-3 gap-4 flex-wrap">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkapSokonganLanjutan" value="1" @checked($selectedFlag === '1') required>
                        <label class="form-check-label" for="semakanLengkapSokonganLanjutan">Lengkap</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkapSokonganLanjutan" value="0" @checked($selectedFlag === '0') required>
                        <label class="form-check-label" for="semakanTidakLengkapSokonganLanjutan">Tidak Lengkap</label>
                    </div>
                </div>
                @error('review_flag')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <div id="sokonganSection" style="{{ $selectedFlag === '1' ? '' : 'display:none;' }}">
                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila nyatakan sokongan anda untuk permohonan ini</small>
                    </div>

                    <div class="d-flex mb-3 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="support_flag" id="supportYesLanjutan" value="1" @checked($supportSelected === '1')>
                            <label class="form-check-label" for="supportYesLanjutan">Sokong</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="support_flag" id="supportNoLanjutan" value="0" @checked($supportSelected === '0')>
                            <label class="form-check-label" for="supportNoLanjutan">Tidak Sokong</label>
                        </div>
                    </div>
                    @error('support_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
                </div>
                <textarea
                    name="remarks"
                    id="remarksField"
                    rows="4"
                    class="form-control mb-3"
                    placeholder="Masukkan ulasan..."
                >{{ trim($remarksValue) }}</textarea>
                @error('remarks')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror
            </form>
        @elseif ($isPkspt)
            <form id="tindakanForm" method="POST" action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}" data-role="{{ $roleSlug }}" novalidate>
                @csrf
                <input type="hidden" name="action" id="tindakanAction" value="">

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                </div>

                <div class="d-flex mb-3 gap-4 flex-wrap">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkapPkspt" value="1" @checked($selectedFlag === '1') required>
                        <label class="form-check-label" for="semakanLengkapPkspt">Lengkap</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkapPkspt" value="0" @checked($selectedFlag === '0') required>
                        <label class="form-check-label" for="semakanTidakLengkapPkspt">Tidak Lengkap</label>
                    </div>
                </div>
                @error('review_flag')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <div id="decisionSection" style="{{ $selectedFlag === '1' ? '' : 'display:none;' }}">
                    <div class="mb-3 ps-0">
                        <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila pilih keputusan akhir permohonan ini</small>
                    </div>

                    <div class="d-flex mb-3 gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="decision_flag" id="decisionLulus" value="lulus" @checked($decisionSelected === 'lulus')>
                            <label class="form-check-label" for="decisionLulus">Lulus</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="decision_flag" id="decisionTidakLulus" value="tidak" @checked($decisionSelected === 'tidak')>
                            <label class="form-check-label" for="decisionTidakLulus">Tidak Lulus</label>
                        </div>
                    </div>
                    @error('decision_flag')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 ps-0">
                    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/keputusan ini</small>
                </div>
                <textarea
                    name="remarks"
                    id="remarksField"
                    rows="4"
                    class="form-control mb-3"
                    placeholder="Masukkan ulasan..."
                >{{ trim($remarksValue) }}</textarea>
                @error('remarks')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror
            </form>
        @endif

        <div class="modal fade" id="confirmHantarModal" tabindex="-1" aria-labelledby="confirmHantarModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmHantarModalLabel">Sahkan Tindakan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Adakah anda pasti mahu menghantar keputusan semakan ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="confirmHantarButton">Hantar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="validationModalLabel">Makluman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Sila lengkapkan semua medan wajib sebelum menghantar semakan.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Akses tindakan semakan disediakan untuk pegawai FA(D) dan KDP sahaja.
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            #inspectionDateSection .border {
                border-style: solid !important;
            }

            #inspectionDateSection table thead th {
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.02em;
            }

            #inspectionDateSection .btn.btn-outline-primary {
                border-style: dashed;
            }

            .receipt-table td {
                padding-top: 0.9rem;
                padding-bottom: 0.9rem;
                vertical-align: middle;
            }

            .receipt-table .form-control,
            .receipt-table .input-group-text {
                border-radius: 0.5rem;
            }

            .receipt-table input[type="file"] {
                max-width: 320px;
            }

            .badge.bg-primary-subtle {
                background-color: #e0e7ff !important;
                color: #1d4ed8 !important;
            }

            .cetakan-table .serial-input {
                min-width: 220px;
            }

            .cetakan-table .status-badge {
                font-size: 0.75rem;
            }

            .history-table th,
            .history-table td {
                white-space: nowrap;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function () {
                function initTindakanModule() {
                    var form = document.getElementById('tindakanForm');

                    if (!form) {
                        window.semakanTindakan = {
                            hasForm: false,
                            save: function () { return false; },
                            showConfirm: function () { return false; },
                            submitConfirmed: function () { return false; }
                        };

                        document.dispatchEvent(new CustomEvent('semakan:tindakan-ready'));
                        return;
                    }

                    form.addEventListener('submit', function () {
                        document.dispatchEvent(new CustomEvent('semakan:form-submitted'));
                    }, { once: true });

                    var actionInput = document.getElementById('tindakanAction');
                    var confirmButton = document.getElementById('confirmHantarButton');
                    var modalElement = document.getElementById('confirmHantarModal');
                    var modalInstance = modalElement ? new bootstrap.Modal(modalElement) : null;
                    var validationModalElement = document.getElementById('validationModal');
                    var validationModalInstance = validationModalElement ? new bootstrap.Modal(validationModalElement) : null;
                    var validationModalBody = validationModalElement ? validationModalElement.querySelector('.modal-body') : null;
                    var defaultValidationMessage = validationModalBody ? validationModalBody.textContent.trim() : '';
                    var role = form.getAttribute('data-role') || '';
                    var paymentStage = form.getAttribute('data-payment-stage') || '';

                    function setupFadReceipts(formElement) {
                        var receiptsContainer = document.getElementById('receiptCards');
                        var addReceiptButton = document.getElementById('btnAddReceipt');
                        var receiptTemplate = document.getElementById('receiptCardTemplate');
                        var grandTotalInput = document.getElementById('receiptsGrandTotal');
                        var itemModalElement = document.getElementById('receiptItemModal');
                        var itemModalForm = document.getElementById('receiptItemForm');
                        var itemDescriptionInput = document.getElementById('receiptItemDescription');
                        var itemAmountInput = document.getElementById('receiptItemAmount');
                        var itemModalInstance = itemModalElement ? new bootstrap.Modal(itemModalElement) : null;
                        var activeWrapper = null;
                        var nextReceiptIndex = parseInt(formElement.getAttribute('data-next-index') || '0', 10);

                        if (!receiptsContainer) {
                            return null;
                        }

                        function parseAmount(value) {
                            var number = parseFloat(value);
                            return Number.isFinite(number) ? number : 0;
                        }

                        function formatAmount(value) {
                            return parseAmount(value).toFixed(2);
                        }

                        function getReceiptWrappers() {
                            return Array.from(receiptsContainer.querySelectorAll('.receipt-card-wrapper'));
                        }

                        function updateGrandTotal() {
                            if (!grandTotalInput) {
                                return;
                            }
                            var total = getReceiptWrappers().reduce(function (sum, wrapper) {
                                var totalInput = wrapper.querySelector('.receipt-total-input');
                                return sum + parseAmount(totalInput ? totalInput.value : 0);
                            }, 0);
                            grandTotalInput.value = formatAmount(total);
                        }

                        function insertEmptyRow(tbody) {
                            if (!tbody || tbody.querySelector('.receipt-item-empty')) {
                                return;
                            }
                            var emptyRow = document.createElement('tr');
                            emptyRow.className = 'receipt-item-empty';
                            var cell = document.createElement('td');
                            cell.colSpan = 4;
                            cell.className = 'text-center text-muted';
                            cell.textContent = 'Tiada item direkodkan.';
                            emptyRow.appendChild(cell);
                            tbody.appendChild(emptyRow);
                        }

                        function renumberItemRows(wrapper) {
                            var tbody = wrapper.querySelector('tbody[data-items-wrapper]');
                            if (!tbody) {
                                return;
                            }
                            var rows = Array.from(tbody.querySelectorAll('tr[data-item-key]'));
                            rows.forEach(function (row, index) {
                                row.dataset.itemKey = String(index);
                                var numberCell = row.querySelector('td.text-center');
                                if (numberCell) {
                                    numberCell.textContent = index + 1;
                                }
                                row.querySelectorAll('input[name]').forEach(function (input) {
                                    input.name = input.name.replace(/\[items\]\[\d+\]/, '[items][' + index + ']');
                                });
                            });
                            wrapper.dataset.nextItemIndex = String(rows.length);
                            if (!rows.length) {
                                insertEmptyRow(tbody);
                            }
                        }

                        function updateReceiptTotal(wrapper) {
                            var totalInput = wrapper.querySelector('.receipt-total-input');
                            if (!totalInput) {
                                return;
                            }
                            var tbody = wrapper.querySelector('tbody[data-items-wrapper]');
                            var rows = tbody ? Array.from(tbody.querySelectorAll('tr[data-item-key]')) : [];
                            var total = rows.reduce(function (sum, row) {
                                var amountInput = row.querySelector('input[name$="[amount]"]');
                                return sum + parseAmount(amountInput ? amountInput.value : 0);
                            }, 0);
                            totalInput.value = formatAmount(total);
                        }

                        function renumberReceipts() {
                            var wrappers = getReceiptWrappers();
                            wrappers.forEach(function (wrapper, index) {
                                var numberSpan = wrapper.querySelector('.receipt-number');
                                if (numberSpan) {
                                    numberSpan.textContent = index + 1;
                                }
                                var removeButton = wrapper.querySelector('.btn-remove-receipt');
                                if (removeButton) {
                                    if (wrappers.length === 1) {
                                        removeButton.setAttribute('disabled', 'disabled');
                                    } else {
                                        removeButton.removeAttribute('disabled');
                                    }
                                }
                            });
                        }

                        function addItemToWrapper(wrapper, description, amount) {
                            var receiptKey = wrapper.getAttribute('data-receipt-key') || '';
                            var tbody = wrapper.querySelector('tbody[data-items-wrapper]');
                            if (!tbody) {
                                return;
                            }

                            var nextIndex = parseInt(wrapper.getAttribute('data-next-item-index') || '0', 10);
                            var row = document.createElement('tr');
                            row.dataset.itemKey = String(nextIndex);

                            var numberCell = document.createElement('td');
                            numberCell.className = 'text-center';

                            var descriptionCell = document.createElement('td');
                            var formattedDescription = description.toUpperCase();
                            descriptionCell.textContent = formattedDescription;

                            var amountCell = document.createElement('td');
                            amountCell.className = 'text-end';
                            amountCell.textContent = formatAmount(amount);

                            var actionCell = document.createElement('td');
                            actionCell.className = 'text-end';
                            var removeItemButton = document.createElement('button');
                            removeItemButton.type = 'button';
                            removeItemButton.className = 'btn btn-sm btn-outline-danger btn-remove-item';
                            removeItemButton.innerHTML = '<i class="fa fa-trash"></i>';
                            actionCell.appendChild(removeItemButton);

                            var hiddenCell = document.createElement('td');
                            hiddenCell.className = 'd-none';
                            var hiddenDescription = document.createElement('input');
                            hiddenDescription.type = 'hidden';
                            hiddenDescription.name = 'receipts[' + receiptKey + '][items][' + nextIndex + '][description]';
                            hiddenDescription.value = formattedDescription;
                            var hiddenAmount = document.createElement('input');
                            hiddenAmount.type = 'hidden';
                            hiddenAmount.name = 'receipts[' + receiptKey + '][items][' + nextIndex + '][amount]';
                            hiddenAmount.value = formatAmount(amount);
                            hiddenCell.appendChild(hiddenDescription);
                            hiddenCell.appendChild(hiddenAmount);

                            var emptyRow = tbody.querySelector('.receipt-item-empty');
                            if (emptyRow) {
                                emptyRow.remove();
                            }

                            row.appendChild(numberCell);
                            row.appendChild(descriptionCell);
                            row.appendChild(amountCell);
                            row.appendChild(actionCell);
                            row.appendChild(hiddenCell);

                            tbody.appendChild(row);
                            renumberItemRows(wrapper);
                            updateReceiptTotal(wrapper);
                            updateGrandTotal();
                        }

                        function bindReceiptWrapper(wrapper) {
                            if (!wrapper) {
                                return;
                            }
                            var addItemButton = wrapper.querySelector('.btn-add-item');
                            var removeReceiptButton = wrapper.querySelector('.btn-remove-receipt');

                            if (addItemButton && itemModalInstance) {
                                addItemButton.addEventListener('click', function () {
                                    activeWrapper = wrapper;
                                    if (itemModalForm) {
                                        itemModalForm.reset();
                                    }
                                    itemModalInstance.show();
                                    if (itemDescriptionInput) {
                                        setTimeout(function () {
                                            itemDescriptionInput.focus();
                                        }, 150);
                                    }
                                });
                            }

                            if (removeReceiptButton) {
                                removeReceiptButton.addEventListener('click', function () {
                                    if (removeReceiptButton.disabled) {
                                        return;
                                    }
                                    wrapper.remove();
                                    renumberReceipts();
                                    updateGrandTotal();
                                });
                            }

                            wrapper.addEventListener('click', function (event) {
                                var removeItemBtn = event.target.closest('.btn-remove-item');
                                if (!removeItemBtn) {
                                    return;
                                }
                                event.preventDefault();
                                var row = removeItemBtn.closest('tr[data-item-key]');
                                if (row) {
                                    row.remove();
                                    renumberItemRows(wrapper);
                                    updateReceiptTotal(wrapper);
                                    updateGrandTotal();
                                }
                            });

                            var totalInput = wrapper.querySelector('.receipt-total-input');
                            if (totalInput) {
                                totalInput.addEventListener('change', function () {
                                    totalInput.value = formatAmount(totalInput.value);
                                    updateGrandTotal();
                                });
                                totalInput.addEventListener('input', function () {
                                    updateGrandTotal();
                                });
                            }

                            renumberItemRows(wrapper);
                            updateReceiptTotal(wrapper);
                        }

                        function addReceiptCard() {
                            if (!receiptTemplate) {
                                return;
                            }
                            var templateContent = receiptTemplate.content
                                ? receiptTemplate.content.cloneNode(true)
                                : null;

                            if (!templateContent) {
                                var tempContainer = document.createElement('div');
                                tempContainer.innerHTML = receiptTemplate.innerHTML;
                                templateContent = document.createDocumentFragment();
                                while (tempContainer.firstChild) {
                                    templateContent.appendChild(tempContainer.firstChild);
                                }
                            }

                            var wrapper = templateContent.querySelector('.receipt-card-wrapper');
                            if (!wrapper) {
                                return;
                            }

                            var receiptKey = String(nextReceiptIndex);
                            nextReceiptIndex += 1;
                            formElement.setAttribute('data-next-index', String(nextReceiptIndex));

                            wrapper.setAttribute('data-receipt-key', receiptKey);
                            wrapper.setAttribute('data-next-item-index', '0');

                            templateContent.querySelectorAll('[name]').forEach(function (input) {
                                input.name = input.name.replace(/__KEY__/g, receiptKey);
                            });

                            templateContent.querySelectorAll('.receipt-number').forEach(function (span) {
                                span.textContent = getReceiptWrappers().length + 1;
                            });

                            receiptsContainer.appendChild(templateContent);
                            var newWrapper = receiptsContainer.querySelector('.receipt-card-wrapper:last-child');
                            bindReceiptWrapper(newWrapper);
                            renumberReceipts();
                            updateGrandTotal();
                        }

                        function validateBeforeSubmit() {
                            var wrappers = getReceiptWrappers();
                            if (!wrappers.length) {
                                return {
                                    ok: false,
                                    message: 'Sila tambah sekurang-kurangnya satu resit.'
                                };
                            }

                            for (var i = 0; i < wrappers.length; i += 1) {
                                var wrapper = wrappers[i];
                                var items = wrapper.querySelectorAll('tbody[data-items-wrapper] tr[data-item-key]');
                                if (!items.length) {
                                    return {
                                        ok: false,
                                        message: 'Sila tambah sekurang-kurangnya satu item bagi setiap resit.'
                                    };
                                }
                                var fileInput = wrapper.querySelector('input[type="file"]');
                                var existingAttachmentInput = wrapper.querySelector('input[name$="[existing_attachment]"]');
                                var hasExistingAttachment = existingAttachmentInput && existingAttachmentInput.value;
                                var hasNewFile = fileInput && fileInput.files && fileInput.files.length > 0;
                                if (!hasExistingAttachment && !hasNewFile) {
                                    return {
                                        ok: false,
                                        message: 'Lampiran resit diperlukan untuk setiap resit sebelum dihantar.'
                                    };
                                }
                            }

                            return { ok: true };
                        }

                        if (addReceiptButton) {
                            addReceiptButton.addEventListener('click', function () {
                                addReceiptCard();
                            });
                        }

                        if (itemModalForm && itemModalInstance && itemModalElement) {
                            itemModalForm.addEventListener('submit', function (event) {
                                event.preventDefault();
                                if (!activeWrapper) {
                                    itemModalInstance.hide();
                                    return;
                                }

                                if (!itemModalForm.checkValidity()) {
                                    itemModalForm.reportValidity();
                                    return;
                                }

                                var description = itemDescriptionInput ? itemDescriptionInput.value.trim() : '';
                                var amount = itemAmountInput ? parseAmount(itemAmountInput.value) : 0;

                                if (!description) {
                                    if (itemDescriptionInput) {
                                        itemDescriptionInput.focus();
                                    }
                                    return;
                                }

                                addItemToWrapper(activeWrapper, description, amount);
                                itemModalInstance.hide();
                                itemModalForm.reset();
                                activeWrapper = null;
                            });

                            itemModalElement.addEventListener('hidden.bs.modal', function () {
                                activeWrapper = null;
                                if (itemModalForm) {
                                    itemModalForm.reset();
                                }
                            });
                        }

                        getReceiptWrappers().forEach(function (wrapper) {
                            bindReceiptWrapper(wrapper);
                        });
                        renumberReceipts();
                        updateGrandTotal();

                        return {
                            validateBeforeSubmit: validateBeforeSubmit
                        };
                    }

                    var fadModule = null;
                    if (role === 'fad' && paymentStage === 'receipts') {
                        fadModule = setupFadReceipts(form);
                    }

                    window.semakanTindakan = {
                        hasForm: true,
                        save: function () {
                            if (actionInput) {
                                actionInput.value = 'save';
                            }
                            form.submit();
                            return true;
                        },
                        showConfirm: function () {
                            if (!modalInstance) {
                                return false;
                            }

                            if (fadModule && typeof fadModule.validateBeforeSubmit === 'function') {
                                var fadValidation = fadModule.validateBeforeSubmit();
                                if (!fadValidation.ok) {
                                    if (validationModalBody && fadValidation.message) {
                                        validationModalBody.textContent = fadValidation.message;
                                    }
                                    if (validationModalInstance) {
                                        validationModalInstance.show();
                                    }
                                    return false;
                                }
                            }

                            if (!form.checkValidity()) {
                                if (typeof form.reportValidity === 'function') {
                                    form.reportValidity();
                                }

                                if (validationModalBody && defaultValidationMessage) {
                                    validationModalBody.textContent = defaultValidationMessage;
                                }

                                if (validationModalInstance) {
                                    validationModalInstance.show();
                                }

                                return false;
                            }

                            if (validationModalBody && defaultValidationMessage) {
                                validationModalBody.textContent = defaultValidationMessage;
                            }

                            modalInstance.show();
                            return true;
                        },
                        submitConfirmed: function () {
                            if (actionInput) {
                                actionInput.value = 'submit';
                            }
                            form.submit();
                            return true;
                        }
                    };

                    if (confirmButton && modalInstance) {
                        confirmButton.addEventListener('click', function () {
                            modalInstance.hide();
                            window.semakanTindakan.submitConfirmed();
                        });
                    }

                    if (role === 'kdp') {
                        if (form.dataset.printStage === '1') {
                            setupCetakLesen(form);
                            document.dispatchEvent(new CustomEvent('semakan:tindakan-ready'));
                            return;
                        }

                        var idxDalam = {{ $internalExtraStart ?? 0 }};
                        var idxLuar = {{ $externalExtraStart ?? 0 }};
                        var internalUsersByRole = @json($internalUserMap ?? []);
                        var externalUsersByRole = @json($externalUserMap ?? []);

                        var section = document.getElementById('inspectionDateSection');
                        var dateInput = document.getElementById('dateCadang');
                        var placeSelect = document.getElementById('placeCadang');
                        var btnAddDalam = document.getElementById('btnAddDalam');
                        var btnAddLuar = document.getElementById('btnAddLuar');
                        var tblDalam = document.getElementById('tblDalam');
                        var tblDalamBody = document.getElementById('tblDalamBody');
                        var tblLuar = document.getElementById('tblLuar');
                        var tblLuarBody = document.getElementById('tblLuarBody');
                        var tplDalam = document.getElementById('tplDalam');
                        var tplLuar = document.getElementById('tplLuar');
                        var paymentConfirmationSection = document.getElementById('kdpPaymentConfirmationSection');
                        var paymentConfirmationRadios = Array.from(form.querySelectorAll('input[name="payment_confirmation"]'));
                        var reviewRadios = Array.from(form.querySelectorAll('input[name="review_flag"]'));

                        function togglePaymentConfirmationSection() {
                            if (!paymentConfirmationSection) {
                                return;
                            }
                            var selected = form.querySelector('input[name="review_flag"]:checked');
                            var show = selected && selected.value === '1';
                            paymentConfirmationSection.style.display = show ? 'block' : 'none';
                            paymentConfirmationRadios.forEach(function (radio) {
                                radio.required = show;
                                if (!show) {
                                    radio.checked = false;
                                }
                            });
                        }

                        function markInitialState(target) {
                            if (!target) {
                                return;
                            }
                            target.querySelectorAll('[data-kdp-toggle]').forEach(function (field) {
                                if (!field.dataset.wasDisabled) {
                                    field.dataset.wasDisabled = field.disabled ? '1' : '0';
                                }
                            });
                        }

                        function handleSemakanChange() {
                            var selected = form.querySelector('input[name="review_flag"]:checked');
                            var show = selected && selected.value === '1';
                            if (section) {
                                section.style.display = show ? 'block' : 'none';
                                section.querySelectorAll('[data-kdp-toggle]').forEach(function (field) {
                                    if (!show) {
                                        field.dataset.wasDisabled = field.disabled ? '1' : '0';
                                        field.disabled = true;
                                    } else {
                                        field.disabled = field.dataset.wasDisabled === '1';
                                    }
                                });
                            }
                            if (!show) {
                                if (dateInput) {
                                    dateInput.value = '';
                                }
                                if (placeSelect) {
                                    placeSelect.selectedIndex = 0;
                                }
                            }
                        }

                        window.handleSemakanChange = handleSemakanChange;

                        reviewRadios.forEach(function (radio) {
                            radio.addEventListener('change', function () {
                                handleSemakanChange();
                                togglePaymentConfirmationSection();
                            });
                        });

                        togglePaymentConfirmationSection();

                        function populateUsers(selectEl, roleId, sourceMap) {
                            if (!selectEl) {
                                return;
                            }
                            selectEl.innerHTML = '';

                            var placeholder = document.createElement('option');
                            placeholder.textContent = 'Sila pilih pegawai';
                            placeholder.disabled = true;
                            placeholder.selected = true;
                            selectEl.appendChild(placeholder);

                            var users = sourceMap[roleId] || [];
                            users.forEach(function (user) {
                                var option = document.createElement('option');
                                option.value = user.id;
                                option.textContent = user.name;
                                selectEl.appendChild(option);
                            });

                            selectEl.disabled = users.length === 0;
                        }

                        function renumberRows(tbody, baseKey) {
                            if (!tbody) {
                                return;
                            }
                            Array.from(tbody.querySelectorAll('tr')).forEach(function (row, index) {
                                var numberCell = row.querySelector('td[data-row-number]');
                                if (numberCell) {
                                    numberCell.textContent = index + 1;
                                }

                                row.querySelectorAll('[name]').forEach(function (input) {
                                    input.name = input.name.replace(new RegExp(baseKey + '\\[\\d+\\]'), baseKey + '[' + index + ']');
                                });
                            });
                        }

                        function bindInternalRow(row) {
                            var roleSelect = row.querySelector('.role-select');
                            var userSelect = row.querySelector('.user-select');
                            var deleteButton = row.querySelector('.btn-del');

                            if (roleSelect) {
                                roleSelect.addEventListener('change', function () {
                                    populateUsers(userSelect, roleSelect.value, internalUsersByRole);
                                });
                            }

                            if (deleteButton) {
                                deleteButton.addEventListener('click', function () {
                                    row.remove();
                                    renumberRows(tblDalamBody, 'assigned_internal_extra');
                                });
                            }

                            markInitialState(row);
                        }

                        function bindExternalRow(row) {
                            var roleSelect = row.querySelector('.role-select');
                            var userSelect = row.querySelector('.user-select');
                            var emailInput = row.querySelector('.email-input');
                            var deleteButton = row.querySelector('.btn-del');

                            if (roleSelect) {
                                roleSelect.addEventListener('change', function () {
                                    populateUsers(userSelect, roleSelect.value, externalUsersByRole);
                                    if (emailInput) {
                                        emailInput.disabled = true;
                                        emailInput.value = '';
                                    }
                                });
                            }

                            if (userSelect) {
                                userSelect.addEventListener('change', function () {
                                    if (emailInput) {
                                        emailInput.disabled = false;
                                    }
                                });
                            }

                            if (deleteButton) {
                                deleteButton.addEventListener('click', function () {
                                    row.remove();
                                    renumberRows(tblLuarBody, 'assigned_external_extra');
                                });
                            }

                            markInitialState(row);
                        }

                        function addRowDalam() {
                            if (!tplDalam || !tblDalamBody) {
                                return;
                            }
                            idxDalam += 1;
                            var clone = tplDalam.content.cloneNode(true);
                            clone.querySelectorAll('[name]').forEach(function (input) {
                                input.name = input.name.replace(/\[0\]/g, '[' + idxDalam + ']');
                            });
                            var row = clone.querySelector('tr');
                            tblDalamBody.appendChild(clone);
                            bindInternalRow(row);
                            renumberRows(tblDalamBody, 'assigned_internal_extra');
                        }

                        function addRowLuar() {
                            if (!tplLuar || !tblLuarBody) {
                                return;
                            }
                            idxLuar += 1;
                            var clone = tplLuar.content.cloneNode(true);
                            clone.querySelectorAll('[name]').forEach(function (input) {
                                input.name = input.name.replace(/\[0\]/g, '[' + idxLuar + ']');
                            });
                            var row = clone.querySelector('tr');
                            tblLuarBody.appendChild(clone);
                            bindExternalRow(row);
                            renumberRows(tblLuarBody, 'assigned_external_extra');
                        }

                        if (btnAddDalam) {
                            btnAddDalam.addEventListener('click', addRowDalam);
                        }

                        if (btnAddLuar) {
                            btnAddLuar.addEventListener('click', addRowLuar);
                        }

                        if (tblDalamBody) {
                            Array.from(tblDalamBody.querySelectorAll('tr.extra-row')).forEach(bindInternalRow);
                            renumberRows(tblDalamBody, 'assigned_internal_extra');
                        }

                        if (tblLuarBody) {
                            Array.from(tblLuarBody.querySelectorAll('tr.extra-row')).forEach(bindExternalRow);
                            renumberRows(tblLuarBody, 'assigned_external_extra');
                        }

                        markInitialState(section);
                        handleSemakanChange();

                        if (dateInput && !dateInput.min) {
                            dateInput.min = new Date().toISOString().split('T')[0];
                        }
                    }

                    function setupCetakLesen(formElement) {
                        var requiredPin = (formElement.dataset.printPin || '').trim();
                        var pinInput = document.getElementById('printPinInput');
                        var verifyButton = document.getElementById('printVerifyPinButton');
                        var pinError = document.getElementById('printPinError');
                        var pinSuccess = document.getElementById('printPinSuccess');
                        var pinAlert = document.getElementById('printPinAlert');
                        var wraps = Array.from(document.querySelectorAll('.cetakan-wrap'));
                        var wrapStates = {};
                        var logEndpoint = formElement.dataset.printLogUrl || '';
                        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                        if (!pinInput || !verifyButton) {
                            return;
                        }

                        wraps.forEach(function (wrap) {
                            initCetakanWrap(wrap);
                            if ((wrap.dataset.result || '') !== 'lulus') {
                                setWrapLocked(wrap.dataset.wrapId, true);
                            }
                        });

                        verifyButton.addEventListener('click', function () {
                            verifyPin();
                        });

                        pinInput.addEventListener('keydown', function (event) {
                            if (event.key === 'Enter') {
                                event.preventDefault();
                                verifyPin();
                            }
                        });

                        function verifyPin() {
                            var entered = (pinInput.value || '').trim();

                            if (!requiredPin) {
                                pinError.classList.remove('d-none');
                                pinError.textContent = 'PIN belum ditetapkan.';
                                pinSuccess.classList.add('d-none');
                                return;
                            }

                            var ok = entered === requiredPin;
                            pinError.classList.toggle('d-none', ok);
                            pinSuccess.classList.toggle('d-none', ! ok);

                            if (! ok) {
                                return;
                            }

                            showPrintAlert('primary', 'Setiap siri kertas lesen adalah unik dan akan direkod untuk setiap cubaan cetakan.');

                            wraps.forEach(function (wrap) {
                                var currentResult = wrap.dataset.result || '';
                                if (currentResult === 'lulus') {
                                    wrap.classList.remove('d-none');
                                    return;
                                }
                                unlockWrap(wrap.dataset.wrapId);
                            });

                            pinInput.setAttribute('readonly', 'readonly');
                            verifyButton.disabled = true;
                            verifyButton.classList.remove('btn-outline-secondary');
                            verifyButton.classList.add('btn-success');
                            verifyButton.innerHTML = '<i class="fa fa-check me-1"></i> Disahkan';
                        }

                        function showPrintAlert(type, message) {
                            if (!pinAlert) {
                                return;
                            }

                            var icon = 'fa-info-circle';
                            if (type === 'success') {
                                icon = 'fa-check-circle';
                            } else if (type === 'warning' || type === 'danger') {
                                icon = 'fa-exclamation-triangle';
                            } else if (type === 'primary') {
                                icon = 'fa-shield-alt';
                            }

                            pinAlert.innerHTML = '<div class="alert alert-' + type + ' d-flex align-items-center" role="alert">'
                                + '<i class="fa ' + icon + ' me-2"></i>'
                                + '<div>' + message + '</div>'
                                + '</div>';
                            pinAlert.classList.remove('d-none');
                        }

                        function initCetakanWrap(wrap) {
                            if (!wrap) {
                                return;
                            }

                            var wrapId = wrap.getAttribute('data-wrap-id');
                            if (!wrapId) {
                                return;
                            }

                            var row = wrap.querySelector('tr[data-row-id]');
                            var serialInput = row?.querySelector('.serial-input');
                            var actionButton = row?.querySelector('.action-print');
                            var statusBadge = row?.querySelector('.status-badge');
                            var historyBody = wrap.querySelector('.history-table tbody');
                            var modalTarget = actionButton?.dataset.modalTarget || null;
                            var licenseText = row?.querySelector('.license-number')?.textContent?.trim() || '—';

                            wrapStates[wrapId] = {
                                wrapId: wrapId,
                                wrap: wrap,
                                row: row,
                                serialInput: serialInput,
                                actionButton: actionButton,
                                statusBadge: statusBadge,
                                historyBody: historyBody,
                                modalTarget: modalTarget,
                                licenseText: licenseText,
                                usedSerials: new Set(),
                                attempts: 0
                            };

                            var initialSerials = [];
                            try {
                                initialSerials = JSON.parse(wrap.getAttribute('data-used-serials') || '[]');
                            } catch (error) {
                                initialSerials = [];
                            }
                            initialSerials.forEach(function (serial) {
                                wrapStates[wrapId].usedSerials.add(serial);
                            });

                            var initialAttempt = parseInt(wrap.getAttribute('data-attempt') || initialSerials.length || '0', 10);
                            wrapStates[wrapId].attempts = Number.isFinite(initialAttempt) ? initialAttempt : 0;

                            var currentSerial = wrap.getAttribute('data-current-serial') || '';
                            if (currentSerial && serialInput && !serialInput.value) {
                                serialInput.value = currentSerial;
                            }

                            var currentResult = wrap.getAttribute('data-result') || '';
                            if (currentResult === 'lulus') {
                                wrap.classList.remove('d-none');
                                setWrapLocked(wrapId, true);
                                serialInput?.setAttribute('readonly', 'readonly');
                                updateStatusBadge(wrapStates[wrapId], 'Lulus', 'badge bg-success status-badge text-white');
                                if (actionButton) {
                                    actionButton.textContent = 'Telah Dicetak';
                                    actionButton.classList.remove('btn-secondary', 'btn-primary');
                                    actionButton.classList.add('btn-success');
                                    actionButton.setAttribute('disabled', 'disabled');
                                }
                            } else if (currentResult === 'rosak') {
                                wrap.classList.remove('d-none');
                                updateStatusBadge(wrapStates[wrapId], 'Rosak', 'badge bg-danger status-badge text-white');
                                setWrapLocked(wrapId, false);
                            }

                            if (actionButton) {
                                actionButton.addEventListener('click', function () {
                                    handleActionClick(wrapId);
                                });
                            }

                            if (modalTarget) {
                                var modalEl = document.getElementById(modalTarget);
                                setupModal(modalEl);
                            }
                        }

                        function setWrapLocked(wrapId, locked) {
                            var state = wrapStates[wrapId];
                            if (!state) {
                                return;
                            }

                            if (locked) {
                                state.serialInput?.setAttribute('disabled', 'disabled');
                                state.actionButton?.classList.remove('btn-primary', 'btn-success');
                                state.actionButton?.classList.add('btn-secondary');
                                state.actionButton?.setAttribute('disabled', 'disabled');
                            } else {
                                state.serialInput?.removeAttribute('disabled');
                                state.serialInput?.removeAttribute('readonly');
                                state.actionButton?.classList.remove('btn-secondary');
                                state.actionButton?.classList.add('btn-primary');
                                state.actionButton?.removeAttribute('disabled');
                            }
                        }

                        function unlockWrap(wrapId) {
                            var state = wrapStates[wrapId];
                            if (!state) {
                                return;
                            }
                            state.wrap.classList.remove('d-none');
                            setWrapLocked(wrapId, false);
                        }

                        function handleActionClick(wrapId) {
                            var state = wrapStates[wrapId];
                            if (!state || !state.actionButton || !state.serialInput || state.actionButton.disabled) {
                                return;
                            }

                            var serial = (state.serialInput.value || '').trim();
                            var valid = serial.length > 0 && ! state.usedSerials.has(serial);
                            state.serialInput.classList.toggle('is-invalid', ! valid);

                            if (! valid) {
                                if (! serial.length) {
                                    state.serialInput.focus();
                                }
                                return;
                            }

                            var modalId = state.modalTarget;
                            var modalEl = modalId ? document.getElementById(modalId) : null;
                            if (!modalEl) {
                                return;
                            }

                            modalEl.dataset.wrapId = wrapId;
                            modalEl.dataset.serial = serial;
                            modalEl.dataset.license = state.licenseText;

                            var licSpan = modalEl.querySelector('.cetakan-modal-lic');
                            var serialSpan = modalEl.querySelector('.cetakan-modal-serial');
                            if (licSpan) {
                                licSpan.textContent = state.licenseText;
                            }
                            if (serialSpan) {
                                serialSpan.textContent = serial;
                            }

                            resetModal(modalEl);

                            var modalInstance = window.bootstrap?.Modal.getOrCreateInstance(modalEl);
                            modalInstance?.show();
                        }

                        function resetModal(modalEl) {
                            var okRadio = modalEl.querySelector('.cetakan-res-ok');
                            var defectRadio = modalEl.querySelector('.cetakan-res-defect');
                            if (okRadio) {
                                okRadio.checked = true;
                            }
                            if (defectRadio) {
                                defectRadio.checked = false;
                            }

                            var defectFields = modalEl.querySelector('.cetakan-defect-fields');
                            if (defectFields) {
                                defectFields.style.display = 'none';
                            }

                            var reasonSel = modalEl.querySelector('.cetakan-defect-reason');
                            if (reasonSel) {
                                reasonSel.value = '';
                            }
                            var noteEl = modalEl.querySelector('.cetakan-defect-note');
                            if (noteEl) {
                                noteEl.value = '';
                            }
                            var errEl = modalEl.querySelector('.cetakan-defect-error');
                            if (errEl) {
                                errEl.classList.add('d-none');
                            }
                        }

                        function setupModal(modalEl) {
                            if (!modalEl || modalEl.dataset.initialized === '1') {
                                return;
                            }
                            modalEl.dataset.initialized = '1';

                            var okRadio = modalEl.querySelector('.cetakan-res-ok');
                            var defectRadio = modalEl.querySelector('.cetakan-res-defect');
                            var defectFields = modalEl.querySelector('.cetakan-defect-fields');

                            [okRadio, defectRadio].forEach(function (radio) {
                                if (!radio) {
                                    return;
                                }
                                radio.addEventListener('change', function () {
                                    if (!defectFields) {
                                        return;
                                    }
                                    if (defectRadio && defectRadio.checked) {
                                        defectFields.style.display = '';
                                    } else {
                                        defectFields.style.display = 'none';
                                        var errEl = modalEl.querySelector('.cetakan-defect-error');
                                        errEl?.classList.add('d-none');
                                    }
                                });
                            });

                            var confirmBtn = modalEl.querySelector('.cetakan-confirm-btn');
                            if (confirmBtn) {
                                confirmBtn.addEventListener('click', function () {
                                    handleConfirm(modalEl);
                                });
                            }
                        }

                        function handleConfirm(modalEl) {
                            var wrapId = modalEl.dataset.wrapId;
                            var serial = modalEl.dataset.serial;
                            var state = wrapStates[wrapId];
                            if (!state || !serial) {
                                return;
                            }

                            var defectRadio = modalEl.querySelector('.cetakan-res-defect');
                            var isDefect = defectRadio ? defectRadio.checked : false;
                            var reasonSel = modalEl.querySelector('.cetakan-defect-reason');
                            var noteEl = modalEl.querySelector('.cetakan-defect-note');
                            var errEl = modalEl.querySelector('.cetakan-defect-error');
                            var reason = '';
                            var note = '';

                            if (isDefect) {
                                reason = reasonSel ? reasonSel.value.trim() : '';
                                note = noteEl ? noteEl.value.trim() : '';
                                if (!reason) {
                                    if (errEl) {
                                        errEl.classList.remove('d-none');
                                    }
                                    return;
                                }
                                errEl?.classList.add('d-none');
                            }

                            var confirmBtn = modalEl.querySelector('.cetakan-confirm-btn');
                            var originalBtnText = confirmBtn ? confirmBtn.innerHTML : '';
                            if (confirmBtn) {
                                confirmBtn.disabled = true;
                                confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Merekod...';
                            }

                            state.serialInput.classList.remove('is-invalid');

                            if (!logEndpoint) {
                                if (confirmBtn) {
                                    confirmBtn.disabled = false;
                                    confirmBtn.innerHTML = originalBtnText;
                                }
                                window.alert('Konfigurasi cetakan tidak lengkap.');
                                return;
                            }

                            var payload = {
                                serial_number: serial,
                                result: isDefect ? 'rosak' : 'lulus',
                                defect_reason: isDefect ? reason : null,
                                notes: isDefect ? note : null,
                                pin_number: requiredPin,
                            };

                            fetch(logEndpoint, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify(payload),
                            })
                            .then(async function (response) {
                                var data = null;
                                try {
                                    data = await response.json();
                                } catch (error) {
                                    data = null;
                                }

                                if (!response.ok || !data || data.success !== true) {
                                    var message = (data && data.message) ? data.message : 'Ralat semasa merekod cetakan lesen.';
                                    window.alert(message);
                                    if (confirmBtn) {
                                        confirmBtn.disabled = false;
                                        confirmBtn.innerHTML = originalBtnText;
                                    }
                                    return;
                                }

                                state.usedSerials.add(serial);
                                state.attempts = data.history?.attempt ?? (state.attempts + 1);

                                appendHistoryRow(state, {
                                    attempt: data.history?.attempt,
                                    timestamp: data.history?.timestamp,
                                    serial: data.history?.serial,
                                    result: data.history?.result_label,
                                    reason: data.history?.reason,
                                    note: data.history?.note,
                                });

                                updateStatusBadge(state, data.badge?.text || (isDefect ? 'Rosak' : 'Lulus'), data.badge?.class || null);

                                if (isDefect) {
                                    state.serialInput.value = '';
                                    state.serialInput.focus();
                                    setWrapLocked(wrapId, false);
                                    if (state.actionButton) {
                                        state.actionButton.textContent = 'Cetak';
                                        state.actionButton.classList.remove('btn-success');
                                        state.actionButton.classList.add('btn-primary');
                                    }
                                    state.wrap.dataset.result = 'rosak';
                                    showPrintAlert('warning', 'Cetakan rosak direkodkan. Sila cuba semula dengan siri baharu.');
                                } else {
                                    state.serialInput.value = data.serial_number || serial;
                                    state.serialInput.setAttribute('readonly', 'readonly');
                                    setWrapLocked(wrapId, true);
                                    if (state.actionButton) {
                                        state.actionButton.textContent = 'Telah Dicetak';
                                        state.actionButton.classList.remove('btn-primary', 'btn-secondary');
                                        state.actionButton.classList.add('btn-success');
                                        state.actionButton.setAttribute('disabled', 'disabled');
                                    }
                                    state.wrap.dataset.result = 'lulus';
                                    showPrintAlert('success', 'Cetakan lesen berjaya direkodkan.');
                                    if (data.pdf_url) {
                                        window.open(data.pdf_url, '_blank');
                                    }
                                }

                                var instance = window.bootstrap?.Modal.getInstance(modalEl);
                                instance?.hide();

                                if (confirmBtn) {
                                    confirmBtn.disabled = false;
                                    confirmBtn.innerHTML = originalBtnText;
                                }
                            })
                            .catch(function () {
                                window.alert('Ralat sambungan semasa merekod cetakan.');
                                if (confirmBtn) {
                                    confirmBtn.disabled = false;
                                    confirmBtn.innerHTML = originalBtnText;
                                }
                            });
                        }

                        function appendHistoryRow(state, payload) {
                            if (!state.historyBody) {
                                return;
                            }
                            var attemptNumber = payload.attempt ?? (state.attempts + 1);
                            var timestamp = payload.timestamp || new Date().toLocaleString();
                            var row = document.createElement('tr');
                            row.innerHTML = '<td>' + attemptNumber + '</td>'
                                + '<td>' + timestamp + '</td>'
                                + '<td>' + (payload.serial || '—') + '</td>'
                                + '<td>' + (payload.result || '—') + '</td>'
                                + '<td>' + (payload.reason || '—') + '</td>'
                                + '<td>' + (payload.note || '—') + '</td>';
                            state.historyBody.appendChild(row);
                            state.attempts = attemptNumber;
                        }

                        function updateStatusBadge(state, result, className) {
                            if (!state.statusBadge) {
                                return;
                            }
                            state.statusBadge.textContent = result;
                            if (className) {
                                state.statusBadge.className = className;
                                return;
                            }
                            state.statusBadge.classList.remove('bg-secondary', 'bg-success', 'bg-danger', 'text-dark', 'text-white');
                            if (result === 'Lulus') {
                                state.statusBadge.classList.add('bg-success', 'text-white');
                            } else if (result === 'Rosak') {
                                state.statusBadge.classList.add('bg-danger', 'text-white');
                            } else {
                                state.statusBadge.classList.add('bg-secondary', 'text-white');
                            }
                        }
                    }
                    var supportRoles = ['ppw', 'fan', 'ppn-jpls', 'kcl'];
                    if (supportRoles.includes(role)) {
                        var sokonganSection = document.getElementById('sokonganSection');
                        var sokonganRadios = Array.from(form.querySelectorAll('input[name="support_flag"]'));

                        function toggleSokonganSection() {
                            var selected = form.querySelector('input[name="review_flag"]:checked');
                            var show = selected && selected.value === '1';

                            if (sokonganSection) {
                                sokonganSection.style.display = show ? 'block' : 'none';
                            }

                            sokonganRadios.forEach(function (radio) {
                                radio.required = show;
                                if (!show) {
                                    radio.checked = false;
                                }
                            });
                        }

                        Array.from(form.querySelectorAll('input[name="review_flag"]')).forEach(function (radio) {
                            radio.addEventListener('change', toggleSokonganSection);
                        });

                        toggleSokonganSection();
                    }

                    if (role === 'pkspt') {
                        var decisionSection = document.getElementById('decisionSection');
                        var decisionRadios = Array.from(form.querySelectorAll('input[name="decision_flag"]'));

                        function toggleDecisionSection() {
                            var selected = form.querySelector('input[name="review_flag"]:checked');
                            var show = selected && selected.value === '1';

                            if (decisionSection) {
                                decisionSection.style.display = show ? 'block' : 'none';
                            }

                            decisionRadios.forEach(function (radio) {
                                radio.required = show;
                                if (!show) {
                                    radio.checked = false;
                                }
                            });
                        }

                        Array.from(form.querySelectorAll('input[name="review_flag"]')).forEach(function (radio) {
                            radio.addEventListener('change', toggleDecisionSection);
                        });

                        toggleDecisionSection();
                    }

                    document.dispatchEvent(new CustomEvent('semakan:tindakan-ready'));
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initTindakanModule);
                } else {
                    initTindakanModule();
                }
            })();
        </script>
    @endpush
@endonce
