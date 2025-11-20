<?php

namespace App\Http\Controllers\TukarZon;

use App\Http\Controllers\Controller;
use App\Models\TukarZon\LicensePrintLog;
use App\Models\TukarZon\PemohonProfile;
use App\Models\TukarZon\Permohonan;
use App\Models\TukarZon\PermohonanInspection;
use App\Models\TukarZon\PermohonanInspectionAssignment;
use App\Models\TukarZon\PermohonanReceipt;
use App\Models\TukarZon\PermohonanReceiptItem;
use App\Models\TukarZon\PermohonanRayuan;
use App\Models\TukarZon\PermohonanStatusHistory;
use App\Models\TukarZon\VesselInspection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class SemakanController extends Controller
{
    private const STATUS_POST_APPROVAL_KDP = 'Kelulusan - Rekod SSD';
    private const STATUS_PRINT_LICENSE_KDP = 'Cetak Lesen';
    private const STATUS_PAYMENT_VERIFICATION_KDP = 'Kelulusan - Pengesahan Resit';
    private const STATUS_POST_APPROVAL_FAD = 'Kelulusan - Resit Bayaran';
    private const HISTORY_TITLE_SSD = 'Rekod SSD Lesen Lama';
    private const HISTORY_TITLE_RESIT = 'Rekod Resit Bayaran';
    private const HISTORY_TITLE_LICENSE_PRINT = 'Cetak Lesen';
    private const HISTORY_TITLE_KDP_RECEIPT = 'Pengesahan Resit Bayaran';

    public function index(): View
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $userRole = $user->getTukarZonPegawaiRole();

        $pageTitle = 'Semakan Permohonan Tukar Zon';
        $moduleName = 'PP-TZ-01';

        $legend = [
            ['label' => '0–4 hari', 'color' => '#6c757d'],
            ['label' => '≥ 5 hari', 'color' => '#f7c948'],
            ['label' => '≥ 10 hari', 'color' => '#dc3545'],
        ];

        $statusFilter = match ($userRole) {
            'FA(D)' => ['Permohonan Dihantar', 'Permohonan Diterima', 'Pemeriksaan Vesel - Daerah', 'Dipulangkan Kepada Pemohon', self::STATUS_POST_APPROVAL_FAD],
            'KDP' => ['Semakan Dokumen - Daerah', 'Pemeriksaan Selesai', self::STATUS_PAYMENT_VERIFICATION_KDP, self::STATUS_POST_APPROVAL_KDP, self::STATUS_PRINT_LICENSE_KDP],
            'PPW' => ['Semakan Sokongan - PPW'],
            'FA(N)' => ['Semakan Sokongan - FA(N)'],
            'KCSPT(N)' => ['Semakan Sokongan - KCSPT(N)'],
            'PPN/JPLS' => ['Semakan Sokongan - PPN/JPLS'],
            'PPL/PPLD/PPT' => ['Semakan Sokongan - PPL/PPLD/PPT'],
            'KCL/KCLD/KCT' => ['Semakan Sokongan - KCL/KCLD/KCT'],
            'PK(SPT)' => ['Semakan Keputusan - PK(SPT)'],
            default => [
                'Permohonan Diterima',
                'Semakan Dokumen - Daerah',
                'Pemeriksaan Vesel - Daerah',
                'Pemeriksaan Selesai',
                'Semakan Sokongan - PPW',
                'Semakan Sokongan - FA(N)',
                'Semakan Sokongan - KCSPT(N)',
                'Semakan Sokongan - PPN/JPLS',
                'Semakan Sokongan - PPL/PPLD/PPT',
                'Semakan Sokongan - KCL/KCLD/KCT',
                'Semakan Keputusan - PK(SPT)',
                'Permohonan Tidak Disokong PPW',
                'Permohonan Tidak Disokong FA(N)',
                'Permohonan Tidak Disokong PPN/JPLS',
                'Permohonan Tidak Disokong KCL/KCLD/KCT',
                'Permohonan Tidak Diluluskan PK(SPT)',
                'Permohonan Diluluskan',
                self::STATUS_PAYMENT_VERIFICATION_KDP,
                self::STATUS_POST_APPROVAL_KDP,
                self::STATUS_PRINT_LICENSE_KDP,
                self::STATUS_POST_APPROVAL_FAD,
                'Dipulangkan Kepada Pemohon',
            ],
        };

        $statusMeta = [
            'Permohonan Dihantar' => ['label' => 'Permohonan Dihantar', 'class' => 'bg-success'],
            'Permohonan Diterima' => ['label' => 'Permohonan Diterima', 'class' => 'bg-success'],
            'Semakan Dokumen - Daerah' => ['label' => 'Semakan Dokumen - Daerah', 'class' => 'bg-success'],
            'Pemeriksaan Vesel - Daerah' => ['label' => 'Pemeriksaan Vesel - Daerah', 'class' => 'bg-success'],
            'Pemeriksaan Selesai' => ['label' => 'Pemeriksaan Selesai', 'class' => 'bg-primary'],
            'Dipulangkan Kepada Pemohon' => ['label' => 'Dipulangkan Kepada Pemohon', 'class' => 'bg-danger'],
            'Semakan Sokongan - PPW' => ['label' => 'Menunggu Sokongan PPW', 'class' => 'bg-info'],
            'Semakan Sokongan - FA(N)' => ['label' => 'Menunggu Sokongan FA(N)', 'class' => 'bg-info'],
            'Semakan Sokongan - KCSPT(N)' => ['label' => 'Menunggu Semakan KCSPT(N)', 'class' => 'bg-info'],
            'Semakan Sokongan - PPN/JPLS' => ['label' => 'Menunggu Sokongan PPN/JPLS', 'class' => 'bg-info'],
            'Semakan Sokongan - PPL/PPLD/PPT' => ['label' => 'Menunggu Semakan PPL/PPLD/PPT', 'class' => 'bg-info'],
            'Semakan Sokongan - KCL/KCLD/KCT' => ['label' => 'Menunggu Sokongan KCL/KCLD/KCT', 'class' => 'bg-info'],
            'Semakan Keputusan - PK(SPT)' => ['label' => 'Menunggu Keputusan PK(SPT)', 'class' => 'bg-info'],
            'Permohonan Tidak Disokong PPW' => ['label' => 'Tidak Disokong PPW', 'class' => 'bg-danger'],
            'Permohonan Tidak Disokong FA(N)' => ['label' => 'Tidak Disokong FA(N)', 'class' => 'bg-danger'],
            'Permohonan Tidak Disokong PPN/JPLS' => ['label' => 'Tidak Disokong PPN/JPLS', 'class' => 'bg-danger'],
            'Permohonan Tidak Disokong KCL/KCLD/KCT' => ['label' => 'Tidak Disokong KCL/KCLD/KCT', 'class' => 'bg-danger'],
            'Permohonan Tidak Diluluskan PK(SPT)' => ['label' => 'Tidak Diluluskan PK(SPT)', 'class' => 'bg-danger'],
            'Permohonan Diluluskan' => ['label' => 'Permohonan Diluluskan', 'class' => 'bg-success'],
            self::STATUS_PAYMENT_VERIFICATION_KDP => ['label' => 'Kelulusan - Pengesahan Resit', 'class' => 'bg-success'],
            self::STATUS_POST_APPROVAL_KDP => ['label' => 'Kelulusan - Rekod SSD', 'class' => 'bg-success'],
            self::STATUS_PRINT_LICENSE_KDP => ['label' => 'Cetak Lesen', 'class' => 'bg-success'],
            self::STATUS_POST_APPROVAL_FAD => ['label' => 'Kelulusan - Resit Bayaran', 'class' => 'bg-success'],
        ];

        $applications = Permohonan::query()
            ->with(['vessel', 'pemohonProfile', 'latestRayuan'])
            ->whereIn('status', $statusFilter)
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Permohonan $permohonan) use ($statusMeta) {
                $submittedAt = $permohonan->submitted_at
                    ?? $permohonan->application_date
                    ?? $permohonan->created_at;

                $submittedAt = $submittedAt ? Carbon::parse($submittedAt) : null;
                $ageInDays = $submittedAt ? $submittedAt->diffInDays(now()) : 0;

                $latestRayuan = $permohonan->latestRayuan;
                $hasActiveRayuan = $latestRayuan && in_array(
                    $latestRayuan->status,
                    ['Submitted', 'In Review'],
                    true
                );

                if ($hasActiveRayuan) {
                    $finalApprovalStatuses = [
                        self::STATUS_POST_APPROVAL_KDP,
                        self::STATUS_PAYMENT_VERIFICATION_KDP,
                        self::STATUS_PRINT_LICENSE_KDP,
                        self::STATUS_POST_APPROVAL_FAD,
                        'Permohonan Diluluskan',
                    ];

                    $finalRejectionStatuses = [
                        'Permohonan Tidak Diluluskan PK(SPT)',
                        'Permohonan Tidak Disokong PPN/JPLS',
                        'Permohonan Tidak Disokong KCL/KCLD/KCT',
                    ];

                    if (in_array($permohonan->status, $finalApprovalStatuses, true)
                        || in_array($permohonan->status, $finalRejectionStatuses, true)) {
                        $hasActiveRayuan = false;
                    }
                }

                $meta = $hasActiveRayuan
                    ? ['label' => 'Rayuan Diterima', 'class' => 'bg-success']
                    : ($statusMeta[$permohonan->status] ?? [
                        'label' => $permohonan->status ?? 'Tidak Diketahui',
                        'class' => 'bg-secondary',
                    ]);

                return [
                    'id' => $permohonan->id,
                    'reference_no' => $permohonan->reference_no ?? '—',
                    'vessel_no' => $permohonan->vessel_no ?? '—',
                    'zone' => $permohonan->zone ?? $permohonan->vessel?->zone ?? '—',
                    'name' => 'Permohonan Tukar Zon',
                    'submitted_at' => $submittedAt,
                    'status_label' => $meta['label'],
                    'status_class' => $meta['class'],
                    'indicator_color' => $this->indicatorColor($ageInDays),
                ];
            })
            ->values();

        return view('tukar_zon.semakan.index', compact('pageTitle', 'moduleName', 'legend', 'applications'));
    }

    public function show(Permohonan $permohonan): View
    {
        $currentUser = Auth::user();
        if (! $currentUser?->isTukarZonPegawai()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $userRole = $currentUser->getTukarZonPegawaiRole();

        $permohonan->load([
            'documents' => fn ($query) => $query->latest(),
            'lpiInspections' => fn ($query) => $query->orderByDesc('tarikh_pemeriksaan'),
            'engineeringInspections' => fn ($query) => $query->orderByDesc('tarikh_pemeriksaan'),
            'statusHistories' => fn ($query) => $query->orderBy('happened_at'),
            'inspection.assignments',
            'vessel',
            'pemohonProfile',
            'user',
            'rayuans' => fn ($query) => $query
                ->orderByDesc('submitted_at')
                ->orderByDesc('created_at')
                ->with(['documents' => fn ($docQuery) => $docQuery->orderBy('created_at')]),
        ]);

        $user = Auth::user();
        $userRole = $user->getTukarZonPegawaiRole();

        // Check if FA(D) should see inspection form instead of regular semakan
        if ($userRole === 'FA(D)' && $permohonan->status === 'Pemeriksaan Vesel - Daerah') {
            // Get or create inspection record
            $inspection = VesselInspection::firstOrCreate(
                [
                    'permohonan_id' => $permohonan->id,
                    'inspection_type' => 'LPI',
                ],
                [
                    'no_pendaftaran' => $permohonan->vessel_no,
                    'pegawai' => $user->name,
                    'status' => 'Draft',
                ]
            );

            $draftData = $inspection->draft_data ?? [];

            return view('tukar_zon.semakan.inspection', [
                'permohonan' => $permohonan,
                'inspection' => $inspection,
                'draftData' => $draftData,
                'isReadOnly' => false,
            ]);
        }

        $rayuanCollection = ($permohonan->rayuans ?? collect())->sortByDesc(
            function (PermohonanRayuan $rayuan) {
                return $rayuan->submitted_at ?? $rayuan->created_at;
            }
        );

        $activeRayuan = $rayuanCollection->first(function (PermohonanRayuan $rayuan) {
            return in_array($rayuan->status, ['Submitted', 'In Review'], true);
        });

        if ($activeRayuan && $activeRayuan->status === 'Submitted') {
            $activeRayuan->update(['status' => 'In Review']);
        }

        $latestRayuan = $rayuanCollection->first();
        $currentRayuan = $activeRayuan ?? $latestRayuan;
        $isRayuanFlow = $activeRayuan !== null;
        $rayuanDocuments = $currentRayuan?->documents ?? collect();
        $rayuanSubmittedAt = optional($currentRayuan?->submitted_at)->copy()
            ?? optional($currentRayuan?->created_at)->copy();

        // Get review history specific to current user role
        $historyTitle = match ($userRole) {
            'PPW' => 'Keputusan PPW',
            'FA(N)' => 'Keputusan FA(N)',
            'KCSPT(N)' => 'Semakan KCSPT(N)',
            'PPN/JPLS' => 'Keputusan PPN/JPLS',
            'PPL/PPLD/PPT' => 'Semakan PPL/PPLD/PPT',
            'KCL/KCLD/KCT' => 'Keputusan KCL/KCLD/KCT',
            'PK(SPT)' => 'Keputusan PK(SPT)',
            default => 'Semakan Dokumen',
        };

        if ($userRole === 'KDP' && $permohonan->status === self::STATUS_PAYMENT_VERIFICATION_KDP) {
            $historyTitle = self::HISTORY_TITLE_KDP_RECEIPT;
        } elseif ($userRole === 'KDP' && $permohonan->status === self::STATUS_PRINT_LICENSE_KDP) {
            $historyTitle = self::HISTORY_TITLE_LICENSE_PRINT;
        } elseif ($userRole === 'KDP' && $permohonan->status === self::STATUS_POST_APPROVAL_KDP) {
            $historyTitle = self::HISTORY_TITLE_SSD;
        } elseif ($userRole === 'FA(D)' && $permohonan->status === self::STATUS_POST_APPROVAL_FAD) {
            $historyTitle = self::HISTORY_TITLE_RESIT;
        }

        $reviewHistoryCollection = $permohonan->statusHistories
            ->where('title', $historyTitle)
            ->where('peranan', $userRole);

        if ($isRayuanFlow && $currentRayuan && $rayuanSubmittedAt) {
            $reviewHistoryCollection = $reviewHistoryCollection->filter(
                function ($history) use ($rayuanSubmittedAt) {
                    $timestamp = $history->happened_at ?? $history->created_at;

                    return $timestamp instanceof Carbon
                        ? $timestamp->greaterThanOrEqualTo($rayuanSubmittedAt)
                        : false;
                }
            );
        }

        $reviewHistory = $reviewHistoryCollection
            ->sortByDesc(function ($history) {
                $timestamp = $history->happened_at ?? $history->created_at;

                return $timestamp instanceof Carbon ? $timestamp->getTimestamp() : 0;
            })
            ->first();
        $activeTab = session('semakan_active_tab', '#tab-pemohon');

        $veselSenarai = collect([
            [
                'no_pendaftaran' => $permohonan->vessel_no ?? '—',
                'nama' => $permohonan->vessel_name ?? 'Tidak tersedia',
                'jenis' => $permohonan->vessel_type ?? 'Tidak tersedia',
                'tahun' => $permohonan->vessel_year_built ?? 'Tidak tersedia',
                'status' => $permohonan->vessel_license_status ?? 'Tidak tersedia',
            ],
        ]);

        $rekodLpi = $permohonan->lpiInspections->map(function ($inspection) use ($permohonan) {
            return [
                'no_pendaftaran' => $inspection->no_pendaftaran ?? $permohonan->vessel_no ?? '—',
                'tarikh_pemeriksaan' => optional($inspection->tarikh_pemeriksaan)->format('d M Y') ?? '—',
                'tarikh_sah' => optional($inspection->tarikh_sah)->format('d M Y') ?? '—',
                'pegawai' => $inspection->pegawai ?? '—',
                'status' => $inspection->status ?? 'Dalam Proses',
            ];
        })->values();

        $rekodKejuruteraan = $permohonan->engineeringInspections->map(function ($inspection) use ($permohonan) {
            return [
                'no_pendaftaran' => $inspection->no_pendaftaran ?? $permohonan->vessel_no ?? '—',
                'tarikh_pemeriksaan' => optional($inspection->tarikh_pemeriksaan)->format('d M Y') ?? '—',
                'tarikh_sah' => optional($inspection->tarikh_sah)->format('d M Y') ?? '—',
                'pegawai' => $inspection->pegawai ?? '—',
                'status' => $inspection->status ?? 'Dalam Proses',
            ];
        })->values();

        $statusTimeline = $permohonan->statusHistories
            ->sortBy('happened_at')
            ->map(function ($history) {
                return [
                    'title' => $history->title,
                    'status' => $history->status,
                    'ulasan' => $history->ulasan,
                    'pelaku' => $history->pelaku,
                    'peranan' => $history->peranan,
                    'datetime' => optional($history->happened_at)->format('Y-m-d H:i:s') ?? Carbon::now()->toDateTimeString(),
                ];
            })
            ->reverse()
            ->values();

        if ($statusTimeline->isEmpty()) {
            $fallbackDate = $permohonan->submitted_at
                ?? ($permohonan->application_date ? Carbon::parse($permohonan->application_date) : null)
                ?? $permohonan->created_at;

            $statusTimeline = collect([
                [
                    'title' => 'Hantar Permohonan',
                    'status' => 'Dihantar',
                    'ulasan' => 'Permohonan diterima sistem.',
                    'pelaku' => $permohonan->pemohon_nama ?? 'Pemohon',
                    'peranan' => 'Pemohon',
                    'negeri' => $permohonan->pemohon_negeri_kediaman,
                    'pejabat' => null,
                    'datetime' => optional($fallbackDate)->format('Y-m-d H:i:s'),
                ],
            ])->values();
        }

        $receipts = $permohonan->receipts()->with('items')->get();
        $licensePrintLogs = $permohonan->licensePrintLogs()->orderBy('created_at')->get();

        return view('tukar_zon.semakan.show', [
            'permohonan' => $permohonan,
            'documents' => $permohonan->documents,
            'rayuan' => $currentRayuan,
            'latestRayuan' => $latestRayuan,
            'isRayuanFlow' => $isRayuanFlow,
            'rayuanDocuments' => $rayuanDocuments,
            'rayuanSubmittedAt' => $rayuanSubmittedAt,
            'veselSenarai' => $veselSenarai,
            'rekodLpi' => $rekodLpi,
            'rekodKejuruteraan' => $rekodKejuruteraan,
            'statusTimeline' => $statusTimeline,
            'reviewHistory' => $reviewHistory,
            'activeTab' => $activeTab,
            'receipts' => $receipts,
            'licensePrintLogs' => $licensePrintLogs,
        ]);
    }

    public function vessel(Permohonan $permohonan): View
    {
        if (! Auth::user()?->isPegawai()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $profilVesel = (object) [
            'no_pendaftaran' => $permohonan->vessel_no ?? '—',
            'nama' => $permohonan->vessel_name ?? 'Sri Laut 1',
            'kapal_kelas' => $permohonan->vessel_class ?? 'Kelas B',
            'kapal_kategori' => $permohonan->vessel_type ?? 'Bot Pukat Tunda',
            'kapal_no_sijil' => 'SJF-2024-001',
            'kapal_tarikh_sijil' => '12 Ogos 2024',
            'kapal_status' => $permohonan->vessel_license_status ?? 'Aktif',
            'tempat_didaftar' => 'Pelabuhan Lumut',
            'tempat_simpanan' => 'Jeti Kampung Acheh',
            'tahun_bina' => $permohonan->vessel_year_built ?? 2015,
        ];

        $vesselLicenses = collect([
            [
                'license_no' => 'L001',
                'tarikh_mula' => '01 Jan 2025',
                'tarikh_tamat' => '31 Dis 2025',
                'kelas' => 'Kelas B',
                'kategori' => 'Perikanan Laut Dalam',
                'status' => 'Sah',
            ],
            [
                'license_no' => 'L002',
                'tarikh_mula' => '01 Jan 2024',
                'tarikh_tamat' => '31 Dis 2024',
                'kelas' => 'Kelas B',
                'kategori' => 'Perikanan Laut Dalam',
                'status' => 'Tidak Sah',
            ],
        ]);

        $kulitRecords = collect([
            [
                'bil' => 1,
                'no_sijil' => 'KULIT-2023-001',
                'tarikh_pemeriksaan' => '20 Jul 2025',
                'tarikh_sah' => '20 Jul 2026',
                'pemeriksa' => 'Ir. Azlan Musa',
                'status' => 'Sah',
            ],
            [
                'bil' => 2,
                'no_sijil' => 'KULIT-2022-014',
                'tarikh_pemeriksaan' => '18 Jun 2024',
                'tarikh_sah' => '18 Jun 2025',
                'pemeriksa' => 'Ir. Melissa Tan',
                'status' => 'Dalam Proses',
            ],
        ]);

        $enjinRecords = collect([
            [
                'bil' => 1,
                'jenis' => 'Cummins KTA19-M',
                'no_siri' => 'CKM-8891',
                'kuasa' => '700 HP',
                'status' => 'Sah',
            ],
            [
                'bil' => 2,
                'jenis' => 'Mitsubishi S6R2',
                'no_siri' => 'MS6-2210',
                'kuasa' => '500 HP',
                'status' => 'Dalam Proses',
            ],
        ]);

        $peralatanRecords = collect([
            [
                'nama' => 'Sistem GPS',
                'model' => 'Furuno GP-39',
                'status' => 'Berfungsi',
            ],
            [
                'nama' => 'Radio VHF',
                'model' => 'Icom M330',
                'status' => 'Berfungsi',
            ],
            [
                'nama' => 'Radar',
                'model' => 'Garmin GMR Fantom 18',
                'status' => 'Selenggaraan',
            ],
        ]);

        $crewRecords = collect([
            [
                'nama' => 'Ahmad Fauzi',
                'jawatan' => 'Nakhoda',
                'no_kp' => '800101-05-1234',
                'nationality' => 'Malaysian',
                'status' => 'Aktif',
            ],
            [
                'nama' => 'Johan Rizal',
                'jawatan' => 'Pembantu Nakhoda',
                'no_kp' => '820202-05-5678',
                'nationality' => 'Malaysian',
                'status' => 'Aktif',
            ],
            [
                'nama' => 'Rahman Ali',
                'jawatan' => 'ABK',
                'no_kp' => '830303-10-1111',
                'nationality' => 'Malaysian',
                'status' => 'Tidak Aktif',
            ],
            [
                'nama' => 'Raju Kumar',
                'jawatan' => 'ABK',
                'no_kp' => 'A1234567',
                'nationality' => 'Non-Malaysian',
                'status' => 'Aktif',
            ],
        ]);

        $pangkalanRecords = collect([
            [
                'lokasi' => 'Jeti Kampung Acheh',
                'jenis' => 'Pangkalan Tetap',
                'koordinat' => '4.2000°N, 100.7000°E',
            ],
            [
                'lokasi' => 'Pelabuhan Lumut',
                'jenis' => 'Pangkalan Operasi',
                'koordinat' => '4.2350°N, 100.6290°E',
            ],
        ]);

        $kesalahanRecords = collect([
            [
                'tarikh' => '12 Mei 2023',
                'jenis' => 'Tidak Memasang AIS',
                'tindakan' => 'Kompaun - RM1,000',
            ],
            [
                'tarikh' => '7 Okt 2022',
                'jenis' => 'Kru Melebihi Kuota',
                'tindakan' => 'Amaran Bertulis',
            ],
        ]);

        $pendaratanRecords = collect([
            [
                'tarikh' => '02 Okt 2025',
                'lokasi' => 'PPKTL Teluk Batik',
                'hasil' => 'Ikan Pelagik - 2.5 tan',
            ],
            [
                'tarikh' => '18 Sep 2025',
                'lokasi' => 'PPKTL Kampung Acheh',
                'hasil' => 'Ikan Demersal - 1.8 tan',
            ],
        ]);

        return view('tukar_zon.semakan.vesel', compact(
            'permohonan',
            'profilVesel',
            'vesselLicenses',
            'kulitRecords',
            'enjinRecords',
            'peralatanRecords',
            'crewRecords',
            'pangkalanRecords',
            'kesalahanRecords',
            'pendaratanRecords'
        ));
    }

    public function tindakan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        \Log::info('=== TINDAKAN START ===');
        \Log::info('Request data:', $request->all());

        $user = Auth::user();

        if (! $user?->isTukarZonPegawai()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $userRole = $user->getTukarZonPegawaiRole();
        \Log::info('User role: ' . $userRole);

        $allowedRoles = [
            'FA(D)',
            'KDP',
            'PPW',
            'FA(N)',
            'KCSPT(N)',
            'PPN/JPLS',
            'PPL/PPLD/PPT',
            'KCL/KCLD/KCT',
            'PK(SPT)',
        ];

        if (! in_array($userRole, $allowedRoles, true)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if ($userRole === 'KDP' && $permohonan->status === self::STATUS_POST_APPROVAL_KDP) {
            return $this->handlePostApprovalSsd($request, $permohonan);
        }

        if ($userRole === 'KDP' && $permohonan->status === self::STATUS_PAYMENT_VERIFICATION_KDP) {
            return $this->handleKdpPaymentVerification($request, $permohonan);
        }

        if ($userRole === 'FA(D)' && $permohonan->status === self::STATUS_POST_APPROVAL_FAD) {
            return $this->handlePostApprovalPayment($request, $permohonan);
        }

        // Base validation rules
        $rules = [
            'review_flag' => ['required', Rule::in(['1', '0'])],
            'remarks' => ['required', 'string', 'max:1000'],
            'action' => ['nullable', Rule::in(['save', 'submit'])],
        ];

        // Add KDP-specific validation rules
        if ($userRole === 'KDP' && $permohonan->status !== 'Pemeriksaan Selesai') {
            // Only validate inspection fields when review_flag is '1' (Lengkap)
            if ($request->input('review_flag') === '1') {
                $rules['inspection_date'] = ['required', 'date', 'after_or_equal:today'];
                $rules['inspection_place'] = ['required', 'string'];
                $rules['assigned_internal_fixed'] = ['required', 'array', 'min:2', 'max:2'];
                $rules['assigned_internal_fixed.*.role_key'] = ['required', 'string'];
                $rules['assigned_internal_fixed.*.user_id'] = ['required', 'exists:users,id'];
                $rules['assigned_internal_extra'] = ['nullable', 'array'];
                $rules['assigned_internal_extra.*.role_key'] = ['required_with:assigned_internal_extra.*.user_id', 'string'];
                $rules['assigned_internal_extra.*.user_id'] = ['required_with:assigned_internal_extra.*.role_key', 'exists:users,id'];
                $rules['assigned_external_extra'] = ['nullable', 'array'];
                $rules['assigned_external_extra.*.role_key'] = ['required_with:assigned_external_extra.*.user_id', 'string'];
                $rules['assigned_external_extra.*.user_id'] = ['required_with:assigned_external_extra.*.role_key', 'exists:users,id'];
                $rules['assigned_external_extra.*.email'] = ['required_with:assigned_external_extra.*.user_id', 'email'];
            }
        }

        if (in_array($userRole, ['PPW', 'FA(N)', 'PPN/JPLS', 'KCL/KCLD/KCT'], true)) {
            $supportRules = [Rule::in(['1', '0'])];
            $supportRules[] = $request->input('review_flag') === '1' ? 'required' : 'nullable';
            $rules['support_flag'] = $supportRules;
        }
        if ($userRole === 'PK(SPT)') {
            $decisionRules = [Rule::in(['lulus', 'tidak'])];
            $decisionRules[] = $request->input('review_flag') === '1' ? 'required' : 'nullable';
            $rules['decision_flag'] = $decisionRules;
        }

        $validated = $request->validate($rules, [], [
            'review_flag' => 'Semakan',
            'remarks' => 'Ulasan',
            'inspection_date' => 'Tarikh Pemeriksaan',
            'inspection_place' => 'Lokasi Pemeriksaan',
            'support_flag' => 'Sokongan',
            'decision_flag' => 'Keputusan',
        ]);

        $action = $validated['action'] ?? 'save';
        $isComplete = $validated['review_flag'] === '1';
        $remarks = Str::upper(trim($validated['remarks']));
        $now = now();
        $supportFlag = $request->input('support_flag');
        $decisionFlag = $request->input('decision_flag');
        $requiresPpw = $this->vesselRequiresPpw($permohonan);

        \Log::info('Action: ' . $action);
        \Log::info('Is complete: ' . ($isComplete ? 'YES' : 'NO'));
        \Log::info('Remarks: ' . $remarks);

        // Save review status history
        \Log::info('Saving review status history...');
        $historyTitle = match ($userRole) {
            'PPW' => 'Keputusan PPW',
            'FA(N)' => 'Keputusan FA(N)',
            'KCSPT(N)' => 'Semakan KCSPT(N)',
            'PPN/JPLS' => 'Keputusan PPN/JPLS',
            'PPL/PPLD/PPT' => 'Semakan PPL/PPLD/PPT',
            'KCL/KCLD/KCT' => 'Keputusan KCL/KCLD/KCT',
            'PK(SPT)' => 'Keputusan PK(SPT)',
            default => 'Semakan Dokumen',
        };

        $historyPayload = [
            'status' => $isComplete ? 'Lengkap' : 'Tidak Lengkap',
            'ulasan' => $remarks,
            'pelaku' => $user->name,
            'peranan' => $userRole,
            'negeri' => null,
            'pejabat' => null,
            'happened_at' => $now,
        ];

        if (in_array($userRole, ['PPW', 'FA(N)', 'PPN/JPLS', 'KCL/KCLD/KCT'], true)) {
            $historyPayload['pejabat'] = $supportFlag ?? null;
        }

        if ($userRole === 'PK(SPT)') {
            $historyPayload['negeri'] = $decisionFlag ?? null;
        }

        PermohonanStatusHistory::updateOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'title' => $historyTitle,
                'peranan' => $userRole,
            ],
            $historyPayload
        );

        // Handle KDP inspection data (save for both 'save' and 'submit' actions)
        if ($userRole === 'KDP' && $permohonan->status !== 'Pemeriksaan Selesai') {
            \Log::info('KDP role detected, handling inspection data...');
            if ($isComplete) {
                \Log::info('Complete - saving inspection data');
                // Save inspection data when complete
                $inspection = PermohonanInspection::updateOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'inspection_date' => $validated['inspection_date'],
                        'inspection_place' => $validated['inspection_place'],
                    ]
                );

                // Delete old assignments
                $inspection->assignments()->delete();

                // Save internal fixed assignments
                if (! empty($validated['assigned_internal_fixed'])) {
                    foreach ($validated['assigned_internal_fixed'] as $assignment) {
                        PermohonanInspectionAssignment::create([
                            'permohonan_inspection_id' => $inspection->id,
                            'role_key' => $assignment['role_key'],
                            'assignment_type' => 'internal_fixed',
                            'user_id' => $assignment['user_id'],
                        ]);
                    }
                }

                // Save internal extra assignments
                if (! empty($validated['assigned_internal_extra'])) {
                    foreach ($validated['assigned_internal_extra'] as $assignment) {
                        PermohonanInspectionAssignment::create([
                            'permohonan_inspection_id' => $inspection->id,
                            'role_key' => $assignment['role_key'],
                            'assignment_type' => 'internal_extra',
                            'user_id' => $assignment['user_id'],
                        ]);
                    }
                }

                // Save external extra assignments
                if (! empty($validated['assigned_external_extra'])) {
                    foreach ($validated['assigned_external_extra'] as $assignment) {
                        PermohonanInspectionAssignment::create([
                            'permohonan_inspection_id' => $inspection->id,
                            'role_key' => $assignment['role_key'],
                            'assignment_type' => 'external_extra',
                            'user_id' => $assignment['user_id'],
                            'email' => $assignment['email'],
                        ]);
                    }
                }
            } else {
                \Log::info('Not complete - deleting old inspection data');
                // Delete inspection data when not complete (Tidak Lengkap)
                $existingInspection = PermohonanInspection::where('permohonan_id', $permohonan->id)->first();
                if ($existingInspection) {
                    \Log::info('Found existing inspection ID: ' . $existingInspection->id . ', deleting...');
                    $existingInspection->delete(); // This will cascade delete assignments
                    \Log::info('Deleted successfully');
                } else {
                    \Log::info('No existing inspection found');
                }
            }
        }

        if ($action === 'submit') {
            \Log::info('Action is SUBMIT, processing submission...');
            // Handle FAD submission
            if ($userRole === 'FA(D)') {
                if ($isComplete) {
                    $permohonan->status = 'Semakan Dokumen - Daerah';
                    $nextHistory = [
                        'title' => 'Serahan Kepada KDP',
                        'status' => 'Dalam Semakan',
                        'ulasan' => $remarks,
                    ];
                    $successMessage = 'Permohonan dihantar kepada KDP untuk semakan.';
                } else {
                    $permohonan->status = 'Dipulangkan Kepada Pemohon';
                    $nextHistory = [
                        'title' => 'Permohonan Dipulangkan',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => $remarks,
                    ];
                    $successMessage = 'Permohonan dipulangkan kepada pemohon untuk kemaskini.';
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => null,
                        'happened_at' => $now,
                    ]
                );

                $titleToRemove = $isComplete ? 'Permohonan Dipulangkan' : 'Serahan Kepada KDP';
                PermohonanStatusHistory::where('permohonan_id', $permohonan->id)
                    ->where('title', $titleToRemove)
                    ->delete();
            }
            // Handle KDP submission
            elseif ($userRole === 'KDP') {
                if ($permohonan->status === 'Pemeriksaan Selesai') {
                    if ($isComplete) {
                        if ($requiresPpw) {
                            $permohonan->status = 'Semakan Sokongan - PPW';
                            $nextHistory = [
                                'title' => 'Rujukan Kepada PPW',
                                'status' => 'Menunggu Sokongan',
                                'ulasan' => 'PERMOHONAN DIRUJUK KEPADA PPW UNTUK SOKONGAN.',
                            ];
                        } else {
                            $permohonan->status = 'Semakan Sokongan - FA(N)';
                            $nextHistory = [
                                'title' => 'Rujukan Kepada FA(N)',
                                'status' => 'Menunggu Sokongan',
                                'ulasan' => 'PERMOHONAN DIRUJUK KEPADA FA(N) UNTUK KEPUTUSAN.',
                            ];
                        }
                        $successMessage = 'Semakan telah dihantar.';
                    } else {
                        $permohonan->status = 'Pemeriksaan Vesel - Daerah';
                        $nextHistory = [
                            'title' => 'Pemeriksaan Semula Diperlukan',
                            'status' => 'Tidak Lengkap',
                            'ulasan' => 'PEMERIKSAAN SEMULA DIPERLUKAN OLEH FA(D).',
                        ];
                        $successMessage = 'Permohonan dikembalikan untuk pemeriksaan semula.';
                    }
                } else {
                    if ($isComplete) {
                        $permohonan->status = 'Pemeriksaan Vesel - Daerah';
                        $nextHistory = [
                            'title' => 'Pemeriksaan Dijadualkan',
                            'status' => 'Menunggu Pemeriksaan',
                            'ulasan' => 'PEMERIKSAAN TELAH DIJADUALKAN.',
                        ];
                        $successMessage = 'Pemeriksaan berjaya dijadualkan.';
                    } else {
                        // Return to FA(D) for further review
                        $permohonan->status = 'Permohonan Diterima';
                        $nextHistory = [
                            'title' => 'Dipulangkan Kepada FA(D)',
                            'status' => 'Tidak Lengkap',
                            'ulasan' => 'PERMOHONAN DIPULANGKAN KEPADA FA(D) UNTUK SEMAKAN SEMULA.',
                        ];
                        $successMessage = 'Permohonan dipulangkan kepada FA(D) untuk semakan semula.';
                    }
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => null,
                        'happened_at' => $now,
                    ]
                );

                if (! $isComplete && $permohonan->status !== 'Pemeriksaan Vesel - Daerah') {
                    // Remove inspection if returning to applicant
                    PermohonanStatusHistory::where('permohonan_id', $permohonan->id)
                        ->where('title', 'Pemeriksaan Dijadualkan')
                        ->delete();
                }
            }
            elseif ($userRole === 'PPW') {
                if ($isComplete) {
                    if ($supportFlag === '1') {
                        $permohonan->status = 'Semakan Sokongan - FA(N)';
                        $nextHistory = [
                            'title' => 'Rujukan Kepada FA(N)',
                            'status' => 'Menunggu Sokongan',
                            'ulasan' => 'PERMOHONAN DIRUJUK KEPADA FA(N) UNTUK KEPUTUSAN.',
                        ];
                    } else {
                        $permohonan->status = 'Permohonan Tidak Disokong PPW';
                        $nextHistory = [
                            'title' => 'Keputusan PPW',
                            'status' => 'Tidak Sokong',
                            'ulasan' => 'PERMOHONAN TIDAK DISOKONG PPW.',
                        ];
                    }
                } else {
                    $permohonan->status = 'Semakan Dokumen - Daerah';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada KDP',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA KDP UNTUK SEMAKAN SEMULA.',
                    ];
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => $supportFlag,
                        'happened_at' => $now,
                    ]
                );

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada KDP untuk semakan.';
            }
            elseif ($userRole === 'FA(N)') {
                if ($isComplete) {
                    if ($supportFlag === '1') {
                        $permohonan->status = 'Semakan Sokongan - KCSPT(N)';
                        $nextHistory = [
                            'title' => 'Rujukan Kepada KCSPT(N)',
                            'status' => 'Menunggu Semakan',
                            'ulasan' => 'PERMOHONAN DIRUJUK KEPADA KCSPT(N) UNTUK SEMAKAN.',
                        ];
                    } else {
                        $permohonan->status = 'Permohonan Tidak Disokong FA(N)';
                        $nextHistory = [
                            'title' => 'Keputusan FA(N)',
                            'status' => 'Tidak Sokong',
                            'ulasan' => 'PERMOHONAN TIDAK DISOKONG OLEH FA(N).',
                        ];
                    }
                } else {
                    $permohonan->status = 'Semakan Sokongan - PPW';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada PPW',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA PPW UNTUK SEMAKAN LANJUT.',
                    ];
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => $supportFlag,
                        'happened_at' => $now,
                    ]
                );

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada PPW untuk semakan.';
            }
            elseif ($userRole === 'KCSPT(N)') {
                if ($isComplete) {
                    $permohonan->status = 'Semakan Sokongan - PPN/JPLS';
                    $nextHistory = [
                        'title' => 'Rujukan Kepada PPN/JPLS',
                        'status' => 'Menunggu Sokongan',
                        'ulasan' => 'PERMOHONAN DIRUJUK KEPADA PPN/JPLS UNTUK KEPUTUSAN.',
                    ];
                } else {
                    $permohonan->status = 'Semakan Sokongan - FA(N)';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada FA(N)',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA FA(N) UNTUK SEMAKAN LANJUT.',
                    ];
                }

                $permohonan->save();

                if (isset($nextHistory)) {
                    PermohonanStatusHistory::updateOrCreate(
                        [
                            'permohonan_id' => $permohonan->id,
                            'title' => $nextHistory['title'],
                            'peranan' => $userRole,
                        ],
                        [
                            'status' => $nextHistory['status'],
                            'ulasan' => Str::upper($nextHistory['ulasan']),
                            'pelaku' => $user->name,
                            'peranan' => $userRole,
                            'negeri' => null,
                            'pejabat' => null,
                            'happened_at' => $now,
                        ]
                    );
                }

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada FA(N) untuk semakan.';
            }
            elseif ($userRole === 'PPN/JPLS') {
                if ($isComplete) {
                    if ($supportFlag === '1') {
                        $permohonan->status = 'Semakan Sokongan - PPL/PPLD/PPT';
                        $nextHistory = [
                            'title' => 'Rujukan Kepada PPL/PPLD/PPT',
                            'status' => 'Menunggu Semakan',
                            'ulasan' => 'PERMOHONAN DIRUJUK KEPADA PPL/PPLD/PPT UNTUK SEMAKAN LANJUT.',
                        ];
                    } else {
                        $permohonan->status = 'Permohonan Tidak Disokong PPN/JPLS';
                        $nextHistory = [
                            'title' => 'Keputusan PPN/JPLS',
                            'status' => 'Tidak Sokong',
                            'ulasan' => 'PERMOHONAN TIDAK DISOKONG OLEH PPN/JPLS.',
                        ];
                    }
                } else {
                    $permohonan->status = 'Semakan Sokongan - KCSPT(N)';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada KCSPT(N)',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA KCSPT(N) UNTUK SEMAKAN LANJUT.',
                    ];
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => $supportFlag,
                        'happened_at' => $now,
                    ]
                );

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada KCSPT(N) untuk semakan.';
            }
            elseif ($userRole === 'PPL/PPLD/PPT') {
                if ($isComplete) {
                    $permohonan->status = 'Semakan Sokongan - KCL/KCLD/KCT';
                    $nextHistory = [
                        'title' => 'Rujukan Kepada KCL/KCLD/KCT',
                        'status' => 'Menunggu Sokongan',
                        'ulasan' => 'PERMOHONAN DIRUJUK KEPADA KCL/KCLD/KCT UNTUK KEPUTUSAN.',
                    ];
                } else {
                    $permohonan->status = 'Semakan Sokongan - PPN/JPLS';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada PPN/JPLS',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA PPN/JPLS UNTUK SEMAKAN LANJUT.',
                    ];
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => null,
                        'happened_at' => $now,
                    ]
                );

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada PPN/JPLS untuk semakan.';
            }
            elseif ($userRole === 'KCL/KCLD/KCT') {
                if ($isComplete) {
                    if ($supportFlag === '1') {
                        $permohonan->status = 'Semakan Keputusan - PK(SPT)';
                        $nextHistory = [
                            'title' => 'Rujukan Kepada PK(SPT)',
                            'status' => 'Menunggu Keputusan',
                            'ulasan' => 'PERMOHONAN DIRUJUK KEPADA PK(SPT) UNTUK KEPUTUSAN AKHIR.',
                        ];
                    } else {
                        $permohonan->status = 'Permohonan Tidak Disokong KCL/KCLD/KCT';
                        $nextHistory = [
                            'title' => 'Keputusan KCL/KCLD/KCT',
                            'status' => 'Tidak Sokong',
                            'ulasan' => 'PERMOHONAN TIDAK DISOKONG OLEH KCL/KCLD/KCT.',
                        ];
                    }
                } else {
                    $permohonan->status = 'Semakan Sokongan - PPL/PPLD/PPT';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada PPL/PPLD/PPT',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA PPL/PPLD/PPT UNTUK SEMAKAN LANJUT.',
                    ];
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => null,
                        'pejabat' => $supportFlag,
                        'happened_at' => $now,
                    ]
                );

                $successMessage = $isComplete
                    ? 'Semakan telah dihantar.'
                    : 'Permohonan dikembalikan kepada PPL/PPLD/PPT untuk semakan.';
            }
            elseif ($userRole === 'PK(SPT)') {
                $rayuanOutcome = null;

                if ($isComplete) {
                    if ($decisionFlag === 'lulus') {
                        $permohonan->status = self::STATUS_POST_APPROVAL_KDP;

                        if (! $permohonan->pin_number) {
                            $permohonan->pin_number = $this->generatePinNumber();
                        }

                        $nextHistory = [
                            'title' => 'Permohonan Diluluskan',
                            'status' => 'Diluluskan',
                            'ulasan' => 'PERMOHONAN DILULUSKAN OLEH PK(SPT).',
                        ];
                        $successMessage = 'Permohonan diluluskan dan dihantar kepada KDP.';
                        $rayuanOutcome = 'Approved';
                    } else {
                        $permohonan->status = 'Permohonan Tidak Diluluskan PK(SPT)';
                        $nextHistory = [
                            'title' => 'Keputusan PK(SPT)',
                            'status' => 'Tidak Lulus',
                            'ulasan' => 'PERMOHONAN TIDAK DILULUSKAN OLEH PK(SPT).',
                        ];
                        $successMessage = 'Permohonan tidak diluluskan.';
                        $rayuanOutcome = 'Rejected';
                    }
                } else {
                    $permohonan->status = 'Semakan Sokongan - KCL/KCLD/KCT';
                    $nextHistory = [
                        'title' => 'Rujukan Semula Kepada KCL/KCLD/KCT',
                        'status' => 'Tidak Lengkap',
                        'ulasan' => 'PERMOHONAN DIKEMBALIKAN KEPADA KCL/KCLD/KCT UNTUK SEMAKAN LANJUT.',
                    ];
                    $successMessage = 'Permohonan dikembalikan kepada KCL/KCLD/KCT untuk semakan.';
                }

                $permohonan->save();

                PermohonanStatusHistory::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'title' => $nextHistory['title'],
                        'peranan' => $userRole,
                    ],
                    [
                        'status' => $nextHistory['status'],
                        'ulasan' => Str::upper($nextHistory['ulasan']),
                        'pelaku' => $user->name,
                        'peranan' => $userRole,
                        'negeri' => $decisionFlag,
                        'pejabat' => null,
                        'happened_at' => $now,
                    ]
                );

                if ($rayuanOutcome) {
                    $this->updateLatestRayuanStatus($permohonan, $rayuanOutcome);
                }
            }

            return redirect()
                ->route('tukar_zon.semakan.index')
                ->with('tindakan_success', $successMessage);
        }

        \Log::info('Action is SAVE, redirecting to show page...');
        \Log::info('=== TINDAKAN END ===');

        return redirect()
            ->route('tukar_zon.semakan.show', $permohonan)
            ->with('tindakan_saved', true)
            ->with('semakan_active_tab', '#tab-tindakan');
    }

    public function setActiveTab(Request $request)
    {
        $validated = $request->validate([
            'active_tab' => ['required', 'string'],
        ]);

        session(['semakan_active_tab' => $validated['active_tab']]);

        return response()->json(['success' => true]);
    }

    private function updateLatestRayuanStatus(Permohonan $permohonan, string $status): void
    {
        $rayuan = $permohonan->rayuans()
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at')
            ->first();

        if (! $rayuan) {
            return;
        }

        if ($rayuan->status === $status) {
            return;
        }

        if (! in_array($rayuan->status, ['Submitted', 'In Review', $status], true)) {
            return;
        }

        $rayuan->status = $status;
        $rayuan->save();
    }

    public function saveInspection(Request $request, Permohonan $permohonan): JsonResponse
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai() || $user->getTukarZonPegawaiRole() !== 'FA(D)') {
            abort(Response::HTTP_FORBIDDEN);
        }

        // Get or create vessel inspection record
        $inspection = VesselInspection::firstOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'inspection_type' => 'LPI',
            ],
            [
                'no_pendaftaran' => $permohonan->vessel_no,
                'pegawai' => $user->name,
                'status' => 'Draft',
            ]
        );

        // Get all form data except files
        $formData = $request->except(['_token']);

        // Handle file uploads
        $uploadedFiles = $inspection->uploaded_files ?? [];

        foreach ($request->allFiles() as $fieldName => $file) {
            if ($file && $file->isValid()) {
                // Store file in storage/app/inspections/{permohonan_id}
                $path = $file->store("tz/inspections/{$permohonan->id}", 'local');

                if (! isset($uploadedFiles[$fieldName])) {
                    $uploadedFiles[$fieldName] = [];
                }

                $uploadedFiles[$fieldName][] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'uploaded_at' => now()->toDateTimeString(),
                ];

                // Remove file data from form data
                unset($formData[$fieldName]);
            }
        }

        // Merge existing draft data with new form data
        $existingData = $inspection->draft_data ?? [];
        $mergedData = array_merge($existingData, $formData);

        // Update inspection record
        $inspection->draft_data = $mergedData;
        $inspection->uploaded_files = $uploadedFiles;
        $inspection->save();

        // Prepare response with file info for UI update
        $filesForResponse = [];
        foreach ($uploadedFiles as $fieldName => $files) {
            $filesForResponse[$fieldName] = collect($files)->map(function ($file) {
                return [
                    'name' => $file['name'],
                    'size' => $file['size'],
                ];
            })->toArray();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data berjaya disimpan.',
            'files' => $filesForResponse,
        ]);
    }

    public function seedInspection(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai() || $user->getTukarZonPegawaiRole() !== 'FA(D)') {
            abort(Response::HTTP_FORBIDDEN);
        }

        $inspection = VesselInspection::firstOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'inspection_type' => 'LPI',
            ],
            [
                'no_pendaftaran' => $permohonan->vessel_no,
                'pegawai' => $user->name,
                'status' => 'Draft',
            ]
        );

        $now = now();

        $sampleData = [
            'width_marker_nail' => '1',
            'width_marker_nail_comment' => 'Penanda lebar jelas kelihatan.',
            'pilot_house_paint_true' => '1',
            'pilot_house_paint_bright' => '1',
            'pilot_house_has_zone_code' => '1',
            'pilot_house_alphabet' => 'A',
            'pilot_house_on_roof' => '1',
            'pilot_house_comment' => 'Kod zon jelas pada bumbung.',
            'iron_hammer_marker' => '1',
            'iron_hammer_alphabet' => 'B',
            'iron_hammer_comment' => 'Tanda penukul besi dalam keadaan baik.',
            'registration_number_is_punch' => '1',
            'registration_number_punch_comment' => 'Nombor pukul kemas.',
            'registration_number_is_paint' => '1',
            'registration_number_paint_comment' => 'Cat jelas kelihatan.',
            'tinplate' => '1',
            'tinplate_comment' => 'Tinplate dipasang dan sah.',
            'has_qr_code' => '1',
            'qr_code_is_working' => '1',
            'qr_code_comment' => 'Kod boleh diimbas.',
            'has_white_stripes' => '1',
            'white_stripes_is_bright' => '1',
            'white_stripes_comment' => 'Garis putih terang.',
            'main_equipment_id' => 'engine',
            'equipment_marker' => '1',
            'ada_item' => 'tidak',
            'shipping_lights_status' => '1',
            'mtu_status' => '1',
            'mtu_quantity' => '1',
            'mtu_condition' => 'baik',
            'engine_brand' => 'Yanmar',
            'engine_model' => 'YANMAR 400',
            'engine_has_turbo' => '1',
            'turbo_hp' => '400',
            'engine_no' => 'EN-TEST-001',
            'engine_turbo_comment' => 'Turbo dalam keadaan baik.',
            'has_pev' => '0',
            'has_generator' => '0',
            'keadaan_vesel' => 'baik',
            'ketulinan_vesel' => 'asal',
            'jenis_kulit' => 'kayu',
            'jenis_vesel' => 'binabarutempatan',
            'tarikh_pemeriksaan' => $now->toDateString(),
            'lokasi' => 'Pelabuhan Klang',
            'nota_pemeriksaan' => 'Data ujian – semua komponen diperiksa secara simulasi.',
        ];

        $files = [
            'tinplate_path' => 'tinplate-sample.jpg',
            'vessel_picture_left_path' => 'vessel-left.jpg',
            'vessel_picture_overall_path' => 'vessel-overall.jpg',
            'mtu_ais_picture_path' => 'mtu-ais.jpg',
            'engine_picture_path' => 'engine.jpg',
            'engine_no_picture_path' => 'engine-no.jpg',
            'gambar_vesel_semak' => 'gambar-vesel.jpg',
            'gambar_pemeriksa_pemilik' => 'gambar-pemeriksa.jpg',
            'borang_kehadiran' => 'borang-kehadiran.pdf',
        ];

        $disk = Storage::disk('local');
        $uploadPath = "tz/inspections/{$permohonan->id}";
        $disk->makeDirectory($uploadPath);

        $uploadedFiles = $inspection->uploaded_files ?? [];

        foreach ($files as $field => $fileName) {
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);
            $storedPath = $uploadPath.'/seed-'.$field.'.'.($extension ?: 'dat');

            if (! $disk->exists($storedPath)) {
                $disk->put($storedPath, 'Sample inspection file for testing purposes.');
            }

            $sampleData[$field] = $storedPath;
            $sampleData[$field.'_original_name'] = $fileName;

            $uploadedFiles[$field] = [[
                'name' => $fileName,
                'path' => $storedPath,
                'size' => $disk->size($storedPath),
                'uploaded_at' => $now->toDateTimeString(),
            ]];
        }

        $inspection->draft_data = array_merge($inspection->draft_data ?? [], $sampleData);
        $inspection->uploaded_files = $uploadedFiles;
        $inspection->status = $inspection->status ?? 'Draft';
        $inspection->pegawai = $user->name;
        $inspection->save();

        return back()->with('seed_success', 'Data ujian borang LPI telah diisi. Sila semak dan hantar.');
    }

    public function submitInspection(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai() || $user->getTukarZonPegawaiRole() !== 'FA(D)') {
            abort(Response::HTTP_FORBIDDEN);
        }

        // Get or create vessel inspection record
        $inspection = VesselInspection::firstOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'inspection_type' => 'LPI',
            ],
            [
                'no_pendaftaran' => $permohonan->vessel_no,
                'pegawai' => $user->name,
            ]
        );

        // Get all form data
        $formData = $request->except(['_token']);

        // Merge with existing data
        $existingData = $inspection->draft_data ?? [];
        $mergedData = array_merge($existingData, $formData);

        // Update inspection record
        $inspection->draft_data = $mergedData;
        $inspection->status = 'Completed';
        $inspection->tarikh_pemeriksaan = now();
        $inspection->tarikh_sah = now()->addYear();
        $inspection->pegawai = $user->name;
        $inspection->save();

        // Update permohonan status
        $permohonan->status = 'Pemeriksaan Selesai';
        $permohonan->save();

        // Create status history
        PermohonanStatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'title' => 'Pemeriksaan Selesai',
            'status' => 'Lengkap',
            'ulasan' => 'PEMERIKSAAN FIZIKAL TELAH SELESAI DILAKSANAKAN.',
            'pelaku' => $user->name,
            'peranan' => $userRole,
            'happened_at' => now(),
        ]);

        return redirect()
            ->route('tukar_zon.semakan.index')
            ->with('tindakan_success', 'Laporan pemeriksaan berjaya dihantar.');
    }

    public function deleteInspectionFile(Request $request, Permohonan $permohonan): JsonResponse
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai() || $user->getTukarZonPegawaiRole() !== 'FA(D)') {
            abort(Response::HTTP_FORBIDDEN);
        }

        $validated = $request->validate([
            'field_name' => ['required', 'string'],
        ]);

        $inspection = VesselInspection::where('permohonan_id', $permohonan->id)
            ->where('inspection_type', 'LPI')
            ->first();

        if (! $inspection) {
            return response()->json([
                'success' => false,
                'message' => 'Rekod pemeriksaan tidak dijumpai.',
            ], 404);
        }

        $uploadedFiles = $inspection->uploaded_files ?? [];
        $fieldName = $validated['field_name'];

        if (isset($uploadedFiles[$fieldName])) {
            // Delete all files for this field from storage
            foreach ($uploadedFiles[$fieldName] as $file) {
                if (isset($file['path']) && Storage::exists($file['path'])) {
                    Storage::delete($file['path']);
                }
            }

            // Remove from uploaded_files array
            unset($uploadedFiles[$fieldName]);
            $inspection->uploaded_files = $uploadedFiles;
            $inspection->save();

            return response()->json([
                'success' => true,
                'message' => 'Fail berjaya dipadam.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Fail tidak dijumpai.',
        ], 404);
    }

    public function showLpiReport(Request $request, Permohonan $permohonan): View|Response
    {
        $inspection = $permohonan->lpiInspections()->where('status', 'Completed')->firstOrFail();
        $draftData = $inspection->draft_data ?? [];
        $isDownload = $request->boolean('download');

        $viewData = [
            'permohonan' => $permohonan,
            'inspection' => $inspection,
            'draftData' => $draftData,
            'isReadOnly' => true,
            'isPdf' => $isDownload,
        ];

        if ($isDownload) {
            $pdf = Pdf::loadView('tukar_zon.semakan.laporan-lpi', $viewData);

            return $pdf->download('laporan-lpi-' . $permohonan->reference_no . '.pdf');
        }

        return view('tukar_zon.semakan.laporan-lpi', $viewData);
    }

    private function vesselRequiresPpw(Permohonan $permohonan): bool
    {
        $stateCandidates = [
            data_get($permohonan->vessel, 'state'),
            data_get($permohonan->vessel, 'home_port_state'),
            $permohonan->pemohon_negeri_kediaman,
            $permohonan->pemohon_negeri_surat,
        ];

        foreach ($stateCandidates as $state) {
            if (! $state) {
                continue;
            }

            if (Str::upper(trim($state)) === 'SARAWAK') {
                return true;
            }
        }

        return false;
    }

    private function handlePostApprovalSsd(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $validated = $request->validate([
            'no_siri_ssd' => ['required', 'string', 'max:30'],
            'action' => ['nullable', Rule::in(['save', 'submit'])],
        ], [], [
            'no_siri_ssd' => 'No. Siri SSD Lesen Baru',
        ]);

        $serialNumber = Str::upper(trim($validated['no_siri_ssd']));
        $profile = $permohonan->pemohonProfile;

        if ($profile) {
            $profile->update(['no_siri_ssd_lesen' => $serialNumber]);
        } else {
            PemohonProfile::create([
                'user_id' => $permohonan->user_id,
                'no_siri_ssd_lesen' => $serialNumber,
            ]);
        }

        $action = $validated['action'] ?? 'save';

        if ($action === 'save') {
            return redirect()
                ->route('tukar_zon.semakan.show', $permohonan)
                ->with('tindakan_saved', true)
                ->with('semakan_active_tab', '#tab-tindakan');
        }

        $permohonan->status = self::STATUS_PRINT_LICENSE_KDP;
        $permohonan->save();

        PermohonanStatusHistory::updateOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'title' => self::HISTORY_TITLE_LICENSE_PRINT,
                'peranan' => 'KDP',
            ],
            [
                'status' => 'Dalam Proses',
                'ulasan' => Str::upper('SEDIA UNTUK CETAKAN LESEN'),
                'pelaku' => Auth::user()?->name,
                'negeri' => null,
                'pejabat' => null,
                'happened_at' => now(),
            ]
        );

        PermohonanStatusHistory::updateOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'title' => self::HISTORY_TITLE_SSD,
                'peranan' => 'KDP',
            ],
            [
                'status' => 'Lengkap',
                'ulasan' => Str::upper('NO. SIRI SSD: ' . $serialNumber),
                'pelaku' => Auth::user()?->name,
                'peranan' => 'KDP',
                'negeri' => null,
                'pejabat' => null,
                'happened_at' => now(),
            ]
        );

        return redirect()
            ->route('tukar_zon.semakan.index')
            ->with('tindakan_success', 'Nombor siri SSD lesen baru berjaya dihantar.');
    }

    private function handlePostApprovalPayment(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $action = $request->input('action', 'save');

        $existingReceipts = $permohonan->receipts()->get()->keyBy('id');

        $validator = Validator::make(
            $request->all(),
            [
                'receipts' => ['required', 'array', 'min:1'],
                'receipts.*.id' => [
                    'nullable',
                    'integer',
                    Rule::exists('tz_permohonan_receipts', 'id')->where('permohonan_id', $permohonan->id),
                ],
                'receipts.*.receipt_no' => ['required', 'string', 'max:50'],
                'receipts.*.receipt_date' => ['required', 'date', 'before_or_equal:today'],
                'receipts.*.total_amount' => ['required', 'numeric', 'min:0'],
                'receipts.*.items' => ['required', 'array', 'min:1'],
                'receipts.*.items.*.description' => ['required', 'string', 'max:255'],
                'receipts.*.items.*.amount' => ['required', 'numeric', 'min:0'],
                'receipts.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'action' => ['nullable', Rule::in(['save', 'submit'])],
            ],
            [],
            [
                'receipts' => 'Resit',
                'receipts.*.receipt_no' => 'No. Resit',
                'receipts.*.receipt_date' => 'Tarikh Resit',
                'receipts.*.total_amount' => 'Jumlah Resit',
                'receipts.*.items' => 'Item Resit',
                'receipts.*.items.*.description' => 'Perihal Item',
                'receipts.*.items.*.amount' => 'Amaun Item',
                'receipts.*.file' => 'Lampiran Resit',
            ]
        );

        $validator->after(function ($validator) use ($request, $existingReceipts) {
            $receipts = $request->input('receipts', []);
            if (! is_array($receipts)) {
                return;
            }

            foreach ($receipts as $key => $receipt) {
                $items = data_get($receipt, 'items', []);
                if (! is_array($items) || ! count($items)) {
                    $validator->errors()->add("receipts.$key.items", 'Sila tambah sekurang-kurangnya satu item bagi resit ini.');
                    continue;
                }

                $receiptId = (int) data_get($receipt, 'id');
                $existingModel = $receiptId ? $existingReceipts->get($receiptId) : null;
                $hasExistingAttachment = (bool) ($existingModel?->attachment_path);
                $hasNewFile = $request->hasFile("receipts.$key.file");

                if (! $hasExistingAttachment && ! $hasNewFile) {
                    $validator->errors()->add("receipts.$key.file", 'Lampiran resit diperlukan.');
                }

                $totalFromItems = collect($items)->sum(function ($item) {
                    return (float) data_get($item, 'amount', 0);
                });

                if ($totalFromItems <= 0) {
                    $validator->errors()->add("receipts.$key.total_amount", 'Jumlah resit mesti melebihi 0.');
                }
            }
        });

        $validated = $validator->validate();
        $receiptsInput = $validated['receipts'];

        $savedReceipts = [];
        $grandTotal = 0;
        $submittedIds = [];
        $firstReceiptSummary = null;

        DB::transaction(function () use ($request, $permohonan, $receiptsInput, $existingReceipts, &$savedReceipts, &$grandTotal, &$submittedIds, &$firstReceiptSummary) {
            foreach ($receiptsInput as $key => $receiptData) {
                $receiptId = data_get($receiptData, 'id');
                $receiptModel = null;

                if ($receiptId && $existingReceipts->has((int) $receiptId)) {
                    $receiptModel = $existingReceipts->get((int) $receiptId);
                }

                if (! $receiptModel) {
                    $receiptModel = new PermohonanReceipt();
                }

                $receiptModel->permohonan_id = $permohonan->id;
                $receiptModel->receipt_no = Str::upper(trim((string) $receiptData['receipt_no']));
                $receiptModel->receipt_date = Carbon::parse($receiptData['receipt_date']);

                $itemsPayload = collect($receiptData['items'])
                    ->map(function ($item) {
                        $description = Str::upper(trim((string) data_get($item, 'description', '')));
                        $amount = round((float) data_get($item, 'amount', 0), 2);

                        return [
                            'description' => $description,
                            'amount' => $amount,
                        ];
                    })
                    ->all();

                $totalAmount = round(collect($itemsPayload)->sum(fn ($item) => $item['amount']), 2);
                $receiptModel->total_amount = $totalAmount;

                $uploadedFile = $request->file("receipts.$key.file");
                if ($uploadedFile) {
                    if ($receiptModel->attachment_path) {
                        Storage::disk('public')->delete($receiptModel->attachment_path);
                    }

                    $storedPath = $uploadedFile->store('tz/permohonan/'.$permohonan->id.'/receipts', 'public');
                    $receiptModel->attachment_path = $storedPath;
                    $receiptModel->attachment_name = $uploadedFile->getClientOriginalName();
                }

                $receiptModel->save();

                $receiptModel->items()->delete();
                $receiptModel->items()->createMany($itemsPayload);

                $submittedIds[] = $receiptModel->id;
                $grandTotal += $totalAmount;

                if (! $firstReceiptSummary) {
                    $firstReceiptSummary = [
                        'receipt_no' => $receiptModel->receipt_no,
                        'receipt_date' => $receiptModel->receipt_date,
                        'attachment_path' => $receiptModel->attachment_path,
                        'attachment_name' => $receiptModel->attachment_name,
                    ];
                }

                $savedReceipts[] = $receiptModel->fresh('items');
            }

            $idsToDelete = $existingReceipts->keys()->diff($submittedIds)->all();
            if (! empty($idsToDelete)) {
                $permohonan->receipts()
                    ->whereIn('id', $idsToDelete)
                    ->get()
                    ->each(function (PermohonanReceipt $receipt) {
                        if ($receipt->attachment_path) {
                            Storage::disk('public')->delete($receipt->attachment_path);
                        }
                        $receipt->delete();
                    });
            }

            $permohonan->payment_receipt_no = $firstReceiptSummary['receipt_no'] ?? null;
            $permohonan->payment_receipt_date = $firstReceiptSummary['receipt_date'] ?? null;
            $permohonan->payment_receipt_amount = round($grandTotal, 2);
            $permohonan->payment_receipt_attachment = $firstReceiptSummary['attachment_path'] ?? null;
            $permohonan->payment_receipt_attachment_name = $firstReceiptSummary['attachment_name'] ?? null;
            $permohonan->save();
        });

        if ($action === 'save') {
            return redirect()
                ->route('tukar_zon.semakan.show', $permohonan)
                ->with('tindakan_saved', true)
                ->with('semakan_active_tab', '#tab-tindakan');
        }

        $permohonan->status = self::STATUS_PAYMENT_VERIFICATION_KDP;
        $permohonan->save();

        $historySummary = collect($savedReceipts)->map(function (PermohonanReceipt $receipt) {
            $date = optional($receipt->receipt_date)->format('d/m/Y');
            $amount = number_format((float) $receipt->total_amount, 2);

            return sprintf('%s (%s) - RM%s', $receipt->receipt_no, $date, $amount);
        })->implode('; ');

        PermohonanStatusHistory::updateOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'title' => self::HISTORY_TITLE_RESIT,
                'peranan' => 'FA(D)',
            ],
            [
                'status' => 'Lengkap',
                'ulasan' => Str::upper($historySummary),
                'pelaku' => Auth::user()?->name,
                'peranan' => 'FA(D)',
                'negeri' => null,
                'pejabat' => null,
                'happened_at' => now(),
            ]
        );

        return redirect()
            ->route('tukar_zon.semakan.index')
            ->with('tindakan_success', 'Maklumat resit bayaran berjaya dihantar kepada KDP untuk pengesahan.');
    }

    public function recordLicensePrint(Request $request, Permohonan $permohonan)
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai() || $user->getTukarZonPegawaiRole() !== 'KDP') {
            abort(Response::HTTP_FORBIDDEN);
        }

        if ($permohonan->status !== self::STATUS_PRINT_LICENSE_KDP) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan ini tidak berada pada peringkat cetakan lesen.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validated = $request->validate([
            'serial_number' => ['required', 'string', 'max:64'],
            'result' => ['required', Rule::in(['lulus', 'rosak'])],
            'defect_reason' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'pin_number' => ['required', 'string'],
        ], [], [
            'serial_number' => 'Siri Kertas',
            'defect_reason' => 'Sebab Kecacatan',
            'notes' => 'Catatan',
            'pin_number' => 'PIN',
        ]);

        if (! hash_equals($permohonan->pin_number ?? '', $validated['pin_number'])) {
            return response()->json([
                'success' => false,
                'message' => 'PIN tidak sah atau tidak sepadan.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $serialNumber = Str::upper(trim($validated['serial_number']));

        $duplicateSerial = LicensePrintLog::where('serial_number', $serialNumber)->exists();
        if ($duplicateSerial) {
            return response()->json([
                'success' => false,
                'message' => 'Siri kertas ini telah digunakan dan tidak boleh diguna semula.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $result = $validated['result'];
        $reason = $result === 'rosak' ? Str::upper(trim((string) ($validated['defect_reason'] ?? ''))) : null;
        $notes = $result === 'rosak' ? trim((string) ($validated['notes'] ?? '')) : null;
        if ($notes) {
            $notes = Str::upper($notes);
        }

        $log = LicensePrintLog::create([
            'permohonan_id' => $permohonan->id,
            'serial_number' => $serialNumber,
            'result' => $result,
            'defect_reason' => $reason,
            'notes' => $notes,
            'recorded_by' => $user->id,
        ]);

        $attempt = $permohonan->licensePrintLogs()->count();

        $statusBadgeClass = 'badge bg-danger status-badge text-white';
        $statusBadgeText = 'Rosak';
        $pdfUrl = null;
        $historyTitle = strtoupper($result) === 'LULUS' ? 'Cetakan Lesen Diluluskan' : 'Cetakan Lesen Rosak';

        $historyNote = sprintf(
            'SIRI: %s; HASIL: %s%s',
            $serialNumber,
            Str::upper($result),
            $reason ? '; SEBAB: ' . $reason : ''
        );

        if ($result === 'lulus') {
            $permohonan->license_print_serial = $serialNumber;
            $permohonan->license_print_result = 'lulus';
            $permohonan->license_printed_at = now();
            $permohonan->status = 'Permohonan Diluluskan';
            $permohonan->save();

            PermohonanStatusHistory::updateOrCreate(
                [
                    'permohonan_id' => $permohonan->id,
                    'title' => self::HISTORY_TITLE_LICENSE_PRINT,
                    'peranan' => 'KDP',
                ],
                [
                    'status' => 'Lengkap',
                    'ulasan' => Str::upper($historyNote),
                    'pelaku' => $user->name,
                    'negeri' => null,
                    'pejabat' => null,
                    'happened_at' => now(),
                ]
            );

            $statusBadgeClass = 'badge bg-success status-badge text-white';
            $statusBadgeText = 'Lulus';
            $pdfUrl = route('tukar_zon.semakan.print-license.pdf', $permohonan);
            session()->flash('tindakan_success', 'Cetakan lesen berjaya direkodkan.');
        } else {
            $permohonan->license_print_result = 'rosak';
            $permohonan->license_print_serial = null;
            $permohonan->license_printed_at = null;
            $permohonan->save();

            PermohonanStatusHistory::updateOrCreate(
                [
                    'permohonan_id' => $permohonan->id,
                    'title' => self::HISTORY_TITLE_LICENSE_PRINT,
                    'peranan' => 'KDP',
                ],
                [
                    'status' => 'Dalam Proses',
                    'ulasan' => Str::upper($historyNote),
                    'pelaku' => $user->name,
                    'negeri' => null,
                    'pejabat' => null,
                    'happened_at' => now(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'history' => [
                'attempt' => $attempt,
                'timestamp' => optional($log->created_at)->format('d/m/Y H:i:s'),
                'serial' => $serialNumber,
                'result_label' => strtoupper($result) === 'LULUS' ? 'Lulus' : 'Rosak',
                'reason' => $reason ?: '—',
                'note' => $notes ? Str::upper($notes) : '—',
            ],
            'badge' => [
                'text' => $statusBadgeText,
                'class' => $statusBadgeClass,
            ],
            'result' => $result,
            'pdf_url' => $pdfUrl,
            'final_status' => $permohonan->status,
            'serial_number' => $serialNumber,
            'redirect_url' => $result === 'lulus' ? route('tukar_zon.semakan.index') : null,
        ]);
    }

    public function generateLicensePdf(Permohonan $permohonan)
    {
        $user = Auth::user();

        if (! $user?->isTukarZonPegawai()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $permohonan->loadMissing([
            'pemohonProfile',
            'vessel',
        ]);

        $profile = $permohonan->pemohonProfile;
        $vessel = $permohonan->vessel;

        $applicant = (object) [
            'name' => Str::upper($profile->pemohon_nama ?? $profile->pengurus_nama ?? $permohonan->pemohon_nama ?? 'Tidak Dinyatakan'),
            'icno' => $profile->pemohon_nokp ?? 'Tidak Dinyatakan',
            'address' => Str::upper($profile->pemohon_alamat ?? $profile->pemohon_alamat_kediaman ?? 'Tidak Dinyatakan'),
        ];

        $vesselData = (object) [
            'no_pendaftaran' => Str::upper($vessel->registration_no ?? $permohonan->vessel_no ?? 'Tidak Dinyatakan'),
            'pangkalan' => Str::upper($vessel->base ?? 'Tidak Dinyatakan'),
            'negeri' => Str::upper($vessel->state ?? $permohonan->pemohon_negeri_kediaman ?? 'Tidak Dinyatakan'),
        ];

        $zoneChange = (object) [
            'from' => Str::upper($vessel->zone ?? 'Tidak Dinyatakan'),
            'to' => Str::upper($permohonan->zone_requested ?? 'Tidak Dinyatakan'),
            'approved_date' => optional($permohonan->updated_at)->format('d/m/Y') ?? now()->format('d/m/Y'),
        ];

        $licenseStart = now()->format('d/m/Y');
        $licenseEnd = now()->addYear()->format('d/m/Y');
        $issueDate = now()->format('d/m/Y');
        $licenseNumber = $permohonan->license_print_serial
            ?? ($permohonan->reference_no ? Str::upper($permohonan->reference_no) : 'LESEN-000000');

        $pdf = Pdf::loadView('tukar_zon.semakan.print.license', [
            'license_number' => $licenseNumber,
            'applicant' => $applicant,
            'vessel' => $vesselData,
            'zone_change' => $zoneChange,
            'license_start' => $licenseStart,
            'license_end' => $licenseEnd,
            'issue_date' => $issueDate,
        ])->setPaper('a5', 'portrait');

        return $pdf->stream('lesen-' . $licenseNumber . '.pdf');
    }

    private function handleKdpPaymentVerification(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $action = $request->input('action', 'save');

        $validated = $request->validate([
            'review_flag' => ['required', Rule::in(['1', '0'])],
            'payment_confirmation' => ['required_if:review_flag,1', Rule::in(['sah', 'tidak_sah'])],
            'remarks' => ['required', 'string', 'max:1000'],
            'action' => ['nullable', Rule::in(['save', 'submit'])],
        ], [
            'payment_confirmation.required_if' => 'Pengesahan bayaran diperlukan apabila semakan ditanda Lengkap.',
        ], [
            'review_flag' => 'Semakan',
            'payment_confirmation' => 'Pengesahan Bayaran',
            'remarks' => 'Ulasan',
        ]);

        $isComplete = $validated['review_flag'] === '1';
        $paymentConfirmation = $validated['payment_confirmation'] ?? null;
        $remarks = Str::upper(trim((string) $validated['remarks']));

        $historyStatus = $isComplete ? 'Lengkap' : 'Tidak Lengkap';
        $historyNote = $paymentConfirmation
            ? sprintf('PENGESAHAN BAYARAN: %s; ULASAN: %s', Str::upper($paymentConfirmation), $remarks)
            : sprintf('ULASAN: %s', $remarks);

        PermohonanStatusHistory::updateOrCreate(
            [
                'permohonan_id' => $permohonan->id,
                'title' => self::HISTORY_TITLE_KDP_RECEIPT,
                'peranan' => 'KDP',
            ],
            [
                'status' => $historyStatus,
                'ulasan' => $historyNote,
                'pelaku' => Auth::user()?->name,
                'peranan' => 'KDP',
                'negeri' => null,
                'pejabat' => $paymentConfirmation ? Str::upper($paymentConfirmation) : null,
                'happened_at' => now(),
            ]
        );

        if ($action === 'save') {
            return redirect()
                ->route('tukar_zon.semakan.show', $permohonan)
                ->with('tindakan_saved', true)
                ->with('semakan_active_tab', '#tab-tindakan');
        }

        if ($isComplete && $paymentConfirmation === 'sah') {
            $permohonan->status = self::STATUS_POST_APPROVAL_KDP;
            $message = 'Pengesahan resit bayaran oleh KDP berjaya dihantar.';
        } else {
            $permohonan->status = self::STATUS_POST_APPROVAL_FAD;
            $message = 'Semakan resit dikembalikan kepada FA(D) untuk tindakan lanjut.';
        }

        $permohonan->save();

        return redirect()
            ->route('tukar_zon.semakan.index')
            ->with('tindakan_success', $message);
    }

    private function generatePinNumber(): string
    {
        $length = 10;

        do {
            $candidate = strtoupper(Str::random($length));
        } while (! $this->pinMeetsCriteria($candidate) || Permohonan::where('pin_number', $candidate)->exists());

        return $candidate;
    }

    private function pinMeetsCriteria(string $candidate): bool
    {
        return (bool) preg_match('/[A-Z]/', $candidate) && (bool) preg_match('/\d/', $candidate);
    }

    private function indicatorColor(int $ageInDays): string
    {
        return match (true) {
            $ageInDays >= 10 => '#dc3545',
            $ageInDays >= 5 => '#f7c948',
            default => '#6c757d',
        };
    }
}

