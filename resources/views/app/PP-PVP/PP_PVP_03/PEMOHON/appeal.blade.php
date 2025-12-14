@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>Rayuan</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <form method="POST" id="appealForm"
                            action="{{ route('PP-PVP-03.PEMOHON.STORE', ['application_id' => $application->id]) }}"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="current_form" value="RAYUAN">

                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        Tindakan: Rayuan Permohonan
                                    </div>

                                    <div class="card-body">
                                        <!-- Header -->
                                        <h5 class="fw-bold mb-1"> Ulasan Pegawai</h5>
                                        <small class="text-muted">Semak ulasan pegawai dan nyatakan sebab rayuan anda.</small>
                                        <hr class="mb-3 mt-2">

                                        <div class="alert alert-warning mb-3">
                                            <div class="small mb-1">
                                                <i class="fa fa-user-shield me-1"></i>
                                                {{ data_get($applicationLog, 'creator.name', '-') }}
                                                ({{ data_get($officerLog, 'name', '-') }}) •
                                                {{ optional($applicationLog?->created_at)->format('d-m-y , h:i') ?? '-' }}
                                            </div>

                                            {{-- Safely render remarks; preserves line breaks and escapes HTML --}}
                                            <div class="my-3">{!! nl2br(e($applicationLog?->remarks ?? '-')) !!}</div>
                                        </div>

                                        <br><br>

                                        <h5 class="fw-bold mb-1"> Ulasan Rayuan <span class="text-danger"> *</span></h5>
                                        <small class="text-muted">Nyatakan sebab rayuan anda.</small>
                                        <hr class="mb-3 mt-2">

                                        <div class="rounded border p-3">

                                            <div class="mb-3">
                                                <textarea id="appealReason" name="remarks" class="form-control" rows="5" placeholder="Ringkaskan sebab rayuan anda..." required></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Lampiran</label>

                                                <div class="table-responsive">
                                                    <table class="table-borderless table align-middle" id="fileTable">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <th style="width:50px;">Bil</th>
                                                                <th>Nama / Deskripsi Fail</th>
                                                                <th style="width:250px;">Muat Naik Fail</th>
                                                                <th style="width:80px;">Tindakan</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center">1</td>
                                                                <td>
                                                                    <input type="text" name="file_descriptions[]" class="form-control"
                                                                        placeholder="Contoh: Fail Sokongan 1">
                                                                </td>
                                                                <td>
                                                                    <input type="file" name="attachments[]" class="form-control"
                                                                        accept=".pdf,.jpg,.jpeg,.png">
                                                                </td>
                                                                <td class="text-center">
                                                                    <button type="button" class="btn btn-sm btn-danger remove-row">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <hr>
                                                </div>

                                                <button type="button" class="btn btn-sm btn-primary" id="addRowBtn">
                                                    <i class="fa fa-plus me-1"></i> Tambah Lampiran
                                                </button>

                                                <small class="text-muted d-block mt-2">
                                                    Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                                                </small>
                                            </div>

                                            <script>
                                                document.addEventListener('DOMContentLoaded', () => {
                                                    const tableBody = document.querySelector('#fileTable tbody');
                                                    const addRowBtn = document.getElementById('addRowBtn');

                                                    // Add row
                                                    addRowBtn.addEventListener('click', () => {
                                                        const rowCount = tableBody.rows.length + 1;
                                                        const newRow = document.createElement('tr');
                                                        newRow.innerHTML = `
                                                        <td class="text-center">${rowCount}</td>
                                                        <td><input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Fail Sokongan ${rowCount}"></td>
                                                        <td><input type="file" name="attachments[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button>
                                                        </td>
                                                        `;
                                                        tableBody.appendChild(newRow);
                                                    });

                                                    // Remove row (event delegation)
                                                    tableBody.addEventListener('click', (e) => {
                                                        if (e.target.closest('.remove-row')) {
                                                            const row = e.target.closest('tr');
                                                            row.remove();

                                                            // re-number rows
                                                            [...tableBody.rows].forEach((r, i) => {
                                                                r.cells[0].textContent = i + 1;
                                                            });
                                                        }
                                                    });
                                                });
                                            </script>

                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-dark">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>
                                            <button type="submit" form="appealForm" class="btn btn-success">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar Rayuan
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endsection

            @push('scripts')
                <script type="text/javascript">
                    $(document).ready(function() {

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
                </script>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        // Display success message from Laravel session
                        var msgSuccess = @json(Session::get('success'));
                        if (msgSuccess) {
                            alert(msgSuccess);
                        }

                        // Display error message from Laravel session
                        var msgError = @json(Session::get('error'));
                        if (msgError) {
                            alert(msgError);
                        }
                    });
                </script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // ====== Controller messages ======
                        const msgSuccess = @json(Session::get('success'));
                        const msgError = @json(Session::get('error'));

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
                            console.log('Hantar ditekan');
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

                        // ====== Finally, show messages (AFTER tab is restored) ======
                        if (msgSuccess) alert(msgSuccess);
                        if (msgError) alert(msgError); // On error, we did not reset the tab; it stays where it was.
                    });
                </script>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush
