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

                                    <form id="engineForm" action="{{ route('PP-GE-01-A.Permohonan.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Pilih Vesel -->
                                        <div class="mb-2">
                                            <label for="vesselSelect" class="form-label required">Nombor Pendaftaran Vesel <span
                                                    class="text-danger">*</span></label>
                                            <select id="vesselSelect" name="vesselSelect" class="form-select" required>
                                                <option value="" selected disabled>— Pilih Kapal —</option>
                                                <option value="1">VESSEL-001</option>
                                                <option value="2">VESSEL-002</option>
                                            </select>
                                            <div class="invalid-feedback">Sila pilih nombor pendaftaran.</div>
                                        </div>

                                        <!-- Enjin Utama -->
                                        <div class="mb-3 rounded border p-3">
                                            <h5 class="mb-0">Enjin Utama</h5>
                                            <small class="text-muted">Masukkan maklumat enjin utama.</small>
                                            <hr class="mb-3">

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainBrand">Jenama <span 
                                                        class="text-danger">*</span></label>
                                                    <select id="mainBrand" name="mainBrand" class="form-select" required>
                                                        <option value="" selected disabled>— Pilih Jenama —</option>
                                                        <option value="YAMAHA">YAMAHA</option>
                                                        <option value="HONDA">HONDA</option>
                                                        <option value="SUZUKI">SUZUKI</option>
                                                    </select>
                                                    <div class="invalid-feedback">Sila pilih jenama.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainModel">Model <span class="text-danger">*</span></label>
                                                    <input type="text" id="mainModel" name="mainModel" class="form-control" required placeholder="Contoh: 6LY2A">
                                                    <div class="invalid-feedback">Sila isi model.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainHP">Kuasa Kuda (K.K) <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="mainHP" name="mainHP" class="form-control" min="1" step="1" required
                                                        placeholder="Contoh: 440">
                                                    <div class="invalid-feedback">Sila isi kuasa kuda (nombor ≥ 1).</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="mainNo">Nombor Enjin <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="mainNo" name="mainNo" class="form-control" required placeholder="Contoh: ME-001">
                                                    <div class="invalid-feedback">Sila isi nombor enjin.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Toggle Enjin Tambahan -->
                                        <div class="mb-3">
                                            <button type="button" id="toggleExtraEngine" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus"></i> Tambah Enjin Tambahan
                                            </button>
                                        </div>

                                        <!-- Enjin Tambahan -->
                                        <div id="extraEngineSection" class="d-none mb-3 rounded border p-3">

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraBrand">Jenama <span class="text-danger">*</span></label>
                                                    <select id="extraBrand" name="extraBrand" class="form-select"></select>
                                                    <div class="invalid-feedback">Sila pilih jenama.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraModel">Model <span class="text-danger">*</span></label>
                                                    <input type="text" id="extraModel" name="extraModel" class="form-control" placeholder="Contoh: BF50">
                                                    <div class="invalid-feedback">Sila isi model.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraHP">Kuasa Kuda (K.K) <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="extraHP" name="extraHP" class="form-control" min="1" step="1"
                                                        placeholder="Contoh: 50">
                                                    <div class="invalid-feedback">Sila isi kuasa kuda.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required" for="extraNo">Nombor Enjin <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="extraNo" name="extraNo" class="form-control" placeholder="Contoh: XE-009">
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
                                            <input class="form-control" type="file" id="proofPayment" name="proofPayment" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <div class="form-text">Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.</div>
                                            <div class="invalid-feedback">Sila muat naik bukti bayaran.</div>
                                        </div>

                                        <hr>

                                        <!-- Pengesahan -->
                                        <div class="form-check mb-3 text-center">
                                            <input class="form-check-input" type="checkbox" id="confirmCheck" name="confirmCheck" required>
                                            <label class="form-check-label required mb-3" for="confirmCheck">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                            <div class="invalid-feedback">Sila tandakan pengesahan.</div>
                                            <button id="submitBtn" type="submit" class="btn btn-primary" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar Permohonan
                                            </button>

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
    {{-- 1) Load jQuery BEFORE custom code --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- 2) Custom JS --}}
    <script type="text/javascript">
        $(function() {
            // ====== CONSTANTS ======
            const KK_LIMIT = 200;

            // ====== Uppercase all text inputs/textarea ======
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

            // ====== Helpers ======
            const n = v => {
                const x = parseInt(v, 10);
                return isNaN(x) ? 0 : x;
            };

            function computeKK() {
                const main = n($('#mainHP').val());
                const extraVisible = !$('#extraEngineSection').hasClass('d-none');
                const extra = extraVisible ? n($('#extraHP').val()) : 0;
                const total = main + extra;

                $('#kkTotal').text(total > 0 ? total : '—');
                $('#kkLimitNote').text('Had: ' + KK_LIMIT + ' K.K');

                if (total > KK_LIMIT) {
                    $('#kkWarn')
                        .addClass('text-danger')
                        .removeClass('text-muted')
                        .text('Jumlah K.K melebihi had (' + KK_LIMIT + '). Sila semak semula.');
                } else {
                    $('#kkWarn').removeClass('text-danger').addClass('text-muted').text('');
                }
                return total;
            }

            function setExtraRequired(enable) {
                $('#extraBrand, #extraModel, #extraHP, #extraNo').prop('required', enable);
            }

            // ====== Events ======
            // Toggle extra engine via button (NO changes to button styling/text)
            $('#toggleExtraEngine').on('click', function() {
                const $section = $('#extraEngineSection');
                const isHidden = $section.hasClass('d-none');

                if (isHidden) {
                    $section.removeClass('d-none');
                    setExtraRequired(true);
                } else {
                    $section.addClass('d-none');
                    setExtraRequired(false);
                    // Clear extra values when hiding (optional)
                    $('#extraBrand').val('');
                    $('#extraModel').val('');
                    $('#extraHP').val('');
                    $('#extraNo').val('');
                }
                computeKK();
            });

            // Recompute total on HP changes
            $('#mainHP, #extraHP').on('input', computeKK);

            // Disable submit until confirm checked
            $('#confirmCheck').on('change', function() {
                $('#submitBtn').prop('disabled', !this.checked);
            });
            $('#submitBtn').prop('disabled', true);

            // ====== Session alerts (kept) ======
            (function sessionAlerts() {
                var msgSuccess = @json(Session::get('success'));
                if (msgSuccess) alert(msgSuccess);

                var msgError = @json(Session::get('error'));
                if (msgError) alert(msgError);
            })();

            // Initial render
            computeKK();
            setExtraRequired(false);
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush
