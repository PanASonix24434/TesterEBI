@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                {{ $moduleName->name }}
                            </div>
                            <div class="card-body">
                                @include('app.base_transfer.partial.basicInfo', ['app' => $app, 'owner' => $owner, 'vessel' => $vessel,'applicationType'=>$applicationType])
                                <div class="mb-3">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                aria-controls="pemohon" aria-selected="true">Pemohon</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                aria-controls="vesel" aria-selected="true">Vesel</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                aria-controls="permohonan" aria-selected="true">Permohonan</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                                aria-controls="dokumen" aria-selected="false">Dokumen</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                                aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                                aria-selected="false">Laporan LPI</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                                aria-controls="status" aria-selected="false">Status Permohonan</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                        </li>
                                    </ul>

                                    <div class="tab-content p-4" id="myTabContent">
                                        <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                            @include('app.base_transfer.partial.tab.pemilik.skrin_1', ['owner' => $owner,'ownerProfile' => $ownerProfile])
                                        </div>

                                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                            @include('app.base_transfer.partial.tab.vesel.skrin_1', ['allVessel' => $allVessel])
                                        </div>

                                        <div class="tab-pane fade show" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                            @include('app.base_transfer.partial.tab.permohonan.PK01_1', ['app' => $app,'baseTransferApp' => $baseTransferApp])
                                        </div>

                                        <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                            @include('app.base_transfer.partial.tab.dokumen.skrin_1', ['docs' => $docs])
                                        </div>

                                        <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                            @include('app.base_transfer.partial.tab.rekodKesalahan.skrin_1', [])
                                        </div>

                                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                            @include('app.base_transfer.partial.tab.rekodLPI.skrin_1', [])
                                        </div>

                                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                            @include('app.base_transfer.partial.tab.statusPermohonan.skrin_1', ['logs'=>$logs])
                                        </div>

                                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                            {{-- @include('app.base_transfer.partial.tab.tindakan.skrin_pinda_LPI', []) --}}
                                            <form id="form" method="POST" action="{{ route('basetransfer.setlpidate.update',$id) }}">
                                                @csrf
                                                <div class="row">
                                                    <h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh Pemeriksaan Vesel</h5>
                                                    <small class="text-muted">Semak tarikh, masa dan lokasi cadangan dan, jika perlu, lakukan pindaan tarikh, masa dan lokasi pemeriksaan vesel.</small>
                                                    <hr>
                                                    
                                                    <div class="p-1 mb-3 rounded border">
                                                        <table class="table table-borderless mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="col-md-4 table-primary ">Tarikh Cadangan</td>
                                                                    <td>{{ optional($baseTransferApp->check_date_suggestion)->format('d/m/Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4 table-primary ">Masa Cadangan</td>
                                                                    <td>{{ $baseTransferApp->check_time_suggestion }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4 table-primary ">Tempat Cadangan</td>
                                                                    <td>{{ $baseTransferApp->check_location_suggestion }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="mb-3 pl-0">
                                                        <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
                                                        <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
                                                    </div>

                                                    <div class="d-flex mb-3 gap-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" onchange="handleActionChange()" value="sah" required>
                                                            <label class="form-check-label" for="tarikh_sah">Sah</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" onchange="handleActionChange()" value="pinda">
                                                            <label class="form-check-label" for="tarikh_pinda">Pinda</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Pinda Tarikh Pemeriksaan Vesel Baharu (muncul jika 'Pinda') -->
                                                <div class="row" id="pindaTarikhSection" style="display: none;">
                                                    <div class="mb-2 pl-0">
                                                        <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span class="text-danger">*</span></label><br>
                                                        <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
                                                    </div>

                                                    <div class="col-md-6 pl-0">
                                                        <div class="mb-3">
                                                            <input type="date"
                                                                class="form-control"
                                                                id="inspection_date_new"
                                                                name="inspection_date_new"
                                                                min="{{ Carbon\Carbon::now()->toDateString() }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pl-0">
                                                        <div class="mb-3">
                                                            <input type="time" name="inspection_time_new" id="inspection_time_new" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pl-0">
                                                        <div class="mb-3">
                                                            <select name="inspection_location_new" id="inspection_location_new" class="form-select mb-4">
                                                                <option selected disabled>Sila pilih tempat pemeriksaan</option>
                                                                <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
                                                                <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
                                                                <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
                                                                <option value="KUANTAN">Kuantan</option>
                                                                <option value="JOHOR">Johor</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                    
                                                <div class="row">
                                                    <div class="mb-3 pl-0">
                                                        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                        <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh ini.</small>
                                                        <textarea name="remark" id="remark" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                        <i class="fa fa-arrow-left me-1"></i> Kembali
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
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script type="text/javascript">
        $.extend($.validator.messages, {
            required: "Medan ini diperlukan", // New default required message
            // minlength: $.validator.format("No. Kad Pengenalan mestilah {0} digit.")
            // email: "Sila masukkan alamat emel yang betul",
        });

        $(document).ready(function() {
        
            $('#form').validate({
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('text-danger');
                    element.closest('.mb-3').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });
            
            $('#btnSubmit').on('click', function() {
                // e.preventDefault();
                if (confirm('Hantar Permohonan?')) {
                    if ($('#form').valid()) {
                        $('#form').submit();
                    }
                }
            });
            
            $('input[type=radio][name=inspection_confirm_flag]').change(function() {
                // $('#btnSubmit').prop("disabled",false);
                if ($(this).val()=='sah') {
                    $('#inspection_date_new').prop("required",false);
                    // $('#remark').prop("required",false);
                    $('#pindaTarikhSection').css('display', 'none');
                }else if ($(this).val()=='pinda'){
                    $('#pindaTarikhSection').css('display', 'block');
                    $('#inspection_date_new').prop("required",true);
                    // $('#remark').prop("required",true);
                }
            });
        });

        // function handleActionChange() {
        //     const selected = document.querySelector('input[name="inspection_confirm_flag"]:checked');
        //     var show = selected && selected.value === 'pinda'; // '1' = Lengkap
        //     const section = document.getElementById('pindaTarikhSection');
        //     const dateInput = document.getElementById('inspection_date_new');

        //     section.style.display = show ? 'block' : 'none';
        //     if (!show) {
        //         if (dateInput) dateInput.value = '';
        //     }
        // }

        // If page loads with a preselected value (e.g., when editing), reflect it:
        // handleActionChange();

        document.addEventListener('DOMContentLoaded', function() {
            // ====== TAB NAV CORE ======
            const TAB_ID = 'myTab';
            const tabContainer = document.getElementById(TAB_ID);
            if (!tabContainer) return;

            const btnPrev = document.getElementById('btnPrevTab'); // Kembali
            const btnNext = document.getElementById('btnNextTab'); // Seterusnya
            const btnSend = document.getElementById('btnSubmit'); // Hantar

            // sessionStorage keys (namespaced)
            const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
            const VISITED_KEY = `tabs:${TAB_ID}:visited`;
            const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

            const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
            const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

            let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
            let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

            function activeIndex() {
                return getTabs().findIndex(t => t.classList.contains('active'));
            }

            function showIndex(i) {
                const tabs = getTabs();
                if (i < 0 || i >= tabs.length) return;
                new bootstrap.Tab(tabs[i]).show();
            }

            function toggleHeaderClicks(lock) {
                // Kunci semua header kecuali tab aktif
                getTabs().forEach((t) => {
                    const isActive = t.classList.contains('active');
                    if (lock && !isActive) {
                        t.classList.add('disabled');
                        t.setAttribute('aria-disabled', 'true');
                    } else {
                        t.classList.remove('disabled');
                        t.setAttribute('aria-disabled', 'false');
                    }
                });
            }

            function updateButtons() {
                const tabs = getTabs();
                const i = activeIndex();
                const isFirst = i <= 0;
                const isLast = i >= tabs.length - 1;

                if (btnPrev) {
                    btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
                    btnPrev.disabled = isFirst;
                }
                if (btnNext) {
                    btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
                    btnNext.disabled = isLast;
                }
                if (btnSend) {
                    btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
                }

                if (tabs.length === 1) {
                    btnPrev && btnPrev.classList.add('d-none');
                    btnNext && btnNext.classList.add('d-none');
                    btnSend && btnSend.classList.remove('d-none');
                }
            }

            // Halang klik pada header tab jika disabled
            tabContainer.addEventListener('click', (e) => {
                const link = e.target.closest('.nav-link');
                if (link && link.classList.contains('disabled')) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });

            // ====== Keep current tab across submissions (CRITICAL) ======
            // Save active tab right before any form submit (extra safety on validation error)
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', () => {
                    const tabs = getTabs();
                    const idx = activeIndex();
                    const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
                    if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
                }, {
                    capture: true
                });
            });

            // ====== Restore active tab (from storage or URL hash), else default to first ======
            (function restoreOrDefault() {
                let restored = false;

                // 1) sessionStorage (preferred)
                const saved = sessionStorage.getItem(ACTIVE_KEY);
                if (saved) {
                    const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
                    if (savedTab) {
                        new bootstrap.Tab(savedTab).show();
                        restored = true;
                    }
                }

                // 2) URL hash fallback (e.g., /page#permohonan)
                if (!restored && location.hash) {
                    const hashTab = tabContainer.querySelector(
                        `.nav-link[href="${location.hash}"], .nav-link[data-bs-target="${location.hash}"]`);
                    if (hashTab) {
                        new bootstrap.Tab(hashTab).show();
                        sessionStorage.setItem(ACTIVE_KEY, location.hash);
                        restored = true;
                    }
                }

                // 3) Otherwise default to first tab
                if (!restored) {
                    const tabs = getTabs();
                    if (tabs.length > 0) {
                        new bootstrap.Tab(tabs[0]).show();
                        const target0 = getTarget(tabs[0]);
                        if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                    }
                }
            })();

            // Lock/Unlock header ikut state sedia ada
            toggleHeaderClicks(!unlocked);
            updateButtons();

            // ====== On tab change ======
            tabContainer.addEventListener('shown.bs.tab', (e) => {
                const target = getTarget(e.target);
                if (target) {
                    sessionStorage.setItem(ACTIVE_KEY, target);
                    visited.add(target);
                    sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                }

                const totalTabs = getTabs().length;
                if (!unlocked && visited.size >= totalTabs) {
                    unlocked = true;
                    sessionStorage.setItem(UNLOCK_KEY, '1');
                    toggleHeaderClicks(false);
                } else if (!unlocked) {
                    toggleHeaderClicks(true);
                }

                updateButtons();
            });

            // ====== Prev/Next/Hantar ======
            btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
            btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
            btnSend && btnSend.addEventListener('click', () => {
                // TIP: jika butang ini submit form, pastikan type="submit" pada butang di dalam <form>
                // Atau: document.getElementById('yourFormId')?.submit();
                // document.getElementById('form')?.submit();
                // console.log('Hantar ditekan');
            });

            // ====== Observe tab DOM changes (add/remove) ======
            const mo = new MutationObserver(() => {
                const saved = sessionStorage.getItem(ACTIVE_KEY);
                const stillExists = saved && tabContainer.querySelector(
                    `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
                if (!stillExists) {
                    const tabs = getTabs();
                    if (tabs.length > 0) {
                        new bootstrap.Tab(tabs[0]).show();
                        const target0 = getTarget(tabs[0]);
                        if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                    }
                }

                const total = getTabs().length;
                if (visited.size < total) {
                    unlocked = false;
                    sessionStorage.removeItem(UNLOCK_KEY);
                    toggleHeaderClicks(true);
                }

                updateButtons();
            });
            mo.observe(tabContainer, {
                childList: true,
                subtree: true
            });
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }
    </script>

@endpush
