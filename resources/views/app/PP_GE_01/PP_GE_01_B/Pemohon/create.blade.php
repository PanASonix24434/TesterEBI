@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .kk-summary {
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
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

                                    <!-- Tajuk borang -->
                                    <h5 class="mb-0">Kemaskini Maklumat Enjin</h5>
                                    <small class="text-muted">Sila isi semua ruangan bertanda <span class="text-danger">*</span>.</small>
                                    <hr class="mb-4">

                                    <form id="engineForm" action="{{ route('PP-GE-01-B.Permohonan.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                        <!-- Pilih Vesel -->
                                        <div class="mb-2">
                                            <label for="vesselSelect" class="form-label required">Nombor Pendaftaran Vesel <span
                                                    class="text-danger">*</span></label>
                                            <select id="vesselSelect" class="form-select" required>
                                                <option value="" selected disabled>— Pilih Kapal —</option>
                                            </select>
                                            <div class="invalid-feedback">Sila pilih nombor pendaftaran.</div>
                                        </div>
                                        <div id="vesselInfo" class="small text-muted mb-3">GRT Asal: — | Jenis Asal: —</div>

                                        <!-- Enjin Utama -->
                                        <div class="mb-3 rounded border p-3">
                                            <h5 class="mb-0">Enjin Utama</h5>
                                            <small class="text-muted">Masukkan maklumat enjin utama.</small>
                                            <hr class="mb-3">

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainBrand">Jenama <span class="text-danger">*</span></label>
                                                    <select id="mainBrand" class="form-select" required></select>
                                                    <div class="invalid-feedback">Sila pilih jenama.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainModel">Model <span class="text-danger">*</span></label>
                                                    <input type="text" id="mainModel" class="form-control" required placeholder="Contoh: 6LY2A">
                                                    <div class="invalid-feedback">Sila isi model.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainHP">Kuasa Kuda (K.K) <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="mainHP" class="form-control" min="1" step="1" required
                                                        placeholder="Contoh: 440">
                                                    <div class="invalid-feedback">Sila isi kuasa kuda (nombor ≥ 1).</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainNo">Nombor Enjin <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="mainNo" class="form-control" required placeholder="Contoh: ME-001">
                                                    <div class="invalid-feedback">Sila isi nombor enjin.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Toggle Enjin Tambahan -->
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="hasExtraEngine">
                                            <label class="form-check-label" for="hasExtraEngine">Ada Enjin Tambahan?</label>
                                        </div>

                                        <!-- Enjin Tambahan -->
                                        <div id="extraEngineSection" class="d-none mb-3 rounded border p-3">
                                            <h5 class="mb-0">Enjin Tambahan</h5>
                                            <small class="text-muted">Isi maklumat enjin tambahan jika ada.</small>
                                            <hr class="mb-3">

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraBrand">Jenama <span class="text-danger">*</span></label>
                                                    <select id="extraBrand" class="form-select"></select>
                                                    <div class="invalid-feedback">Sila pilih jenama.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraModel">Model <span class="text-danger">*</span></label>
                                                    <input type="text" id="extraModel" class="form-control" placeholder="Contoh: BF50">
                                                    <div class="invalid-feedback">Sila isi model.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraHP">Kuasa Kuda (K.K) <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="extraHP" class="form-control" min="1" step="1"
                                                        placeholder="Contoh: 50">
                                                    <div class="invalid-feedback">Sila isi kuasa kuda.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraNo">Nombor Enjin <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="extraNo" class="form-control" placeholder="Contoh: XE-009">
                                                    <div class="invalid-feedback">Sila isi nombor enjin.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Ringkasan Jumlah K.K -->
                                        <div class="mb-3">
                                            <div class="alert alert-light border">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <strong>Jumlah K.K</strong><br>
                                                        <small class="text-muted">Jumlah K.K = Enjin Utama + Enjin Tambahan</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <div id="kkTotal" class="fw-bold">—</div>
                                                        <small id="kkLimitNote" class="text-muted">Had: —</small>
                                                    </div>
                                                </div>
                                                <div id="kkWarn" class="small mt-2"></div>
                                            </div>
                                        </div>

                                        <!-- Bukti Bayaran -->
                                        <div class="mb-3">
                                            <label for="proofPayment" class="form-label required">Muat Naik Bukti Bayaran Enjin</label>
                                            <input class="form-control" type="file" id="proofPayment" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <div class="form-text">Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.</div>
                                            <div class="invalid-feedback">Sila muat naik bukti bayaran.</div>
                                        </div>

                                        <hr>

                                        <!-- Pengesahan -->
                                        <div class="form-check mb-3 text-center">
                                            <input class="form-check-input" type="checkbox" id="confirmCheck" required>
                                            <label class="form-check-label required mb-3" for="confirmCheck">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                            <div class="invalid-feedback">Sila tandakan pengesahan.</div>
                                            <button id="submitBtn" type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> Hantar
                                                Permohonan</button>
                                        </div>

                                    </form>

                                    <div class="card-footer"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Uppercase all text inputs/textarea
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

        // Session alerts
        document.addEventListener("DOMContentLoaded", function() {
            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) alert(msgSuccess);

            var msgError = @json(Session::get('error'));
            if (msgError) alert(msgError);
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        /** Vessels now ONLY have regNo, grt, jenis */
        const vessels = [{
                regNo: 'SAB1234',
                grt: 32,
                jenis: 'tradisional'
            },
            {
                regNo: 'TRG9876',
                grt: 8,
                jenis: 'tangguk_siput'
            },
            {
                regNo: 'PHG5521',
                grt: 24,
                jenis: 'tradisional'
            }
        ];

        const BRANDS = ['Yanmar', 'Cummins', 'Perkins', 'Honda', 'Yamaha', 'Suzuki', 'Volvo Penta', 'Caterpillar', 'Mitsubishi', 'Tohatsu'];

        function computeKKLimit(jenis, grt) {
            if (jenis === 'tradisional') {
                if (grt < 25) return 200;
                if (grt < 40) return 300;
                return null;
            }
            if (jenis === 'tangguk_siput') {
                return grt < 10 ? 120 : 200;
            }
            return null;
        }

        const el = {
            vesselSelect: document.getElementById('vesselSelect'),
            vesselInfo: document.getElementById('vesselInfo'),
            hasExtra: document.getElementById('hasExtraEngine'),
            extraSection: document.getElementById('extraEngineSection'),
            kkTotal: document.getElementById('kkTotal'),
            kkLimitNote: document.getElementById('kkLimitNote'),
            kkWarn: document.getElementById('kkWarn'),
            confirmCheck: document.getElementById('confirmCheck'),
            submitBtn: document.getElementById('submitBtn'),
            main: {
                brand: document.getElementById('mainBrand'),
                model: document.getElementById('mainModel'),
                hp: document.getElementById('mainHP'),
                no: document.getElementById('mainNo')
            },
            extra: {
                brand: document.getElementById('extraBrand'),
                model: document.getElementById('extraModel'),
                hp: document.getElementById('extraHP'),
                no: document.getElementById('extraNo')
            }
        };

        let currentLimit = null;

        function fillBrandSelect(selectEl) {
            selectEl.innerHTML = '<option value="" disabled selected>— Pilih Jenama —</option>';
            BRANDS.forEach(b => {
                const opt = document.createElement('option');
                opt.value = b;
                opt.textContent = b;
                selectEl.appendChild(opt);
            });
        }

        function initVesselOptions() {
            vessels.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.regNo;
                opt.textContent = v.regNo;
                el.vesselSelect.appendChild(opt);
            });
        }

        function recomputeKK() {
            const main = Number(el.main.hp.value || 0);
            const extra = el.hasExtra.checked ? Number(el.extra.hp.value || 0) : 0;
            const total = main + extra;

            el.kkTotal.textContent = isNaN(total) || total === 0 ? '—' : total;
            el.kkWarn.className = 'mt-2 small';
            el.kkWarn.textContent = '';

            let withinLimit = true;
            if (currentLimit != null && total > 0) {
                if (total <= currentLimit) {
                    el.kkWarn.classList.add('text-success');
                    el.kkWarn.textContent = 'Jumlah K.K dalam had yang dibenarkan.';
                    withinLimit = true;
                } else {
                    el.kkWarn.classList.add('text-danger');
                    el.kkWarn.textContent = 'Jumlah K.K melebihi had dibenarkan!';
                    withinLimit = false;
                }
            }

            // Block checkbox if over limit
            if (!withinLimit) {
                el.confirmCheck.checked = false;
                el.confirmCheck.disabled = true;
            } else {
                el.confirmCheck.disabled = false;
            }

            // Submit only if checkbox ticked & within limit
            el.submitBtn.disabled = !(withinLimit && el.confirmCheck.checked);
        }

        function onVesselChange() {
            const reg = el.vesselSelect.value;
            const v = vessels.find(x => x.regNo === reg);
            if (!v) return;

            // Show only original info
            el.vesselInfo.textContent =
                `GRT Asal: ${v.grt} | Jenis Asal: ${v.jenis === 'tradisional' ? 'Peralatan Tradisional' : 'Tangguk Tunda Siput retak seribu'}`;

            // Compute & display KK limit
            currentLimit = computeKKLimit(v.jenis, v.grt);
            el.kkLimitNote.textContent = 'Had: ' + (currentLimit != null ? currentLimit : '—');

            // Do NOT prefill any engine inputs — leave them as user input
            // Reset Extra Engine to OFF to avoid stale values
            el.hasExtra.checked = false;
            toggleExtraSection(false);

            // Recompute total (since extra turned off)
            recomputeKK();
        }

        function toggleExtraSection(show) {
            el.extraSection.classList.toggle('d-none', !show);
            ['brand', 'model', 'hp', 'no'].forEach(k => {
                el.extra[k].required = !!show; // keep for native/Laravel validation
            });
            recomputeKK();
        }

        document.addEventListener('DOMContentLoaded', () => {
            // keep brand dropdowns (no preselected values)
            fillBrandSelect(el.main.brand);
            fillBrandSelect(el.extra.brand);

            initVesselOptions();
            el.vesselSelect.addEventListener('change', onVesselChange);
            el.hasExtra.addEventListener('change', (e) => toggleExtraSection(e.target.checked));
            ['mainHP', 'extraHP'].forEach(id => document.getElementById(id).addEventListener('input', recomputeKK));
            el.confirmCheck.addEventListener('change', recomputeKK);

            el.submitBtn.disabled = true; // start disabled
        });
    </script>
@endpush
