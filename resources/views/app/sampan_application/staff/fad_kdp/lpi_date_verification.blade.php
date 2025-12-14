@extends('layouts.app')

@push('styles')
    <style type="text/css">
  .bg-primary {
            background-color: #3C2387 !important;
  }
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
                            <h3 class="mb-0">Pengesahan Tarikh LPI</h3>
                            <small>Permohonan Sampan - FAD/KDP</small>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- row -->
      <div class="row">
        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0 text-white">Pengesahan Tarikh LPI</h5>
            </div>
                                @include('app.partial.basicInfo', ['application' => $application])

            <div class="card-body">
              <form method="POST" action="{{ route('sampan-application.fad_kdp.lpi_date_verification.store') }}">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application->id }}">

                                        <!-- Tindakan: Pengesahan/Pindaan Tarikh & Lokasi Pemeriksaan -->
                                        <h5 class="fw-bold mb-0">Tindakan: Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai</h5>
                                        <small class="text-muted">Semak atau pindaan tarikh dan lokasi pemeriksaan, serta tetapkan pegawai mengikut peranan.</small>
                                        <hr>

                                        <!-- Paparan: Tarikh Cadangan (readonly dummy) -->
                                        <div class="mb-3 rounded border p-1">
                                            <table class="table-borderless mb-0 table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-4 table-primary">Tarikh & Masa Cadangan</td>
                                                        <td>{{ $application->lpi_set_date ? \Carbon\Carbon::parse($application->lpi_set_date)->format('d M Y, h:i A') : '15 Sept 2025, 10:30 AM' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Paparan: Lokasi Cadangan (readonly dummy) -->
                                        <div class="mb-3 rounded border p-1">
                                            <table class="table-borderless mb-0 table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-4 table-primary">Lokasi Cadangan</td>
                                                        <td>{{ $application->inspection_location ?? 'Limbungan ABC Sdn. Bhd.' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pengesahan Tarikh -->
                                        <div class="mb-3 pl-0">
                                            <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
                                        </div>
                                        <div class="d-flex mb-4 gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" required checked>
                                                <label class="form-check-label" for="tarikh_sah">Sah</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda">
                                                <label class="form-check-label" for="tarikh_pinda">Pinda</label>
                                            </div>
                                        </div>

                                        <!-- Pinda Tarikh (only if 'Pinda') -->
                                        <div id="pindaTarikhSection" style="display: none;">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span class="text-danger">*</span></label><br>
                                                <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan.</small>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <input type="date" class="form-control" id="inspection_date_new" name="inspection_date_new" min="{{ \Carbon\Carbon::today()->toDateString() }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="time" class="form-control" id="inspection_time_new" name="inspection_time_new">
                  </div>
                  </div>
                </div>

                                        <!-- Pengesahan Lokasi -->
                                        <div class="mb-3 pl-0">
                                            <label class="fw-bold mb-0">Pengesahan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Sahkan lokasi cadangan atau pilih untuk meminda lokasi pemeriksaan vesel.</small>
                                        </div>
                                        <div class="d-flex mb-4 gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_sah" value="sah" required checked>
                                                <label class="form-check-label" for="lokasi_sah">Sah</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_pinda" value="pinda">
                                                <label class="form-check-label" for="lokasi_pinda">Pinda</label>
                                            </div>
                </div>

                                        <!-- Pinda Lokasi Pemeriksaan (only if 'Pinda') -->
                                        <div id="pindaLokasiSection" class="mb-3" style="display: none;">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Pinda Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
                                                <small class="text-muted">Pilih lokasi baharu pemeriksaan.</small>
                                            </div>
                                            <select class="form-select mt-1" name="inspection_place_new">
                                                <option selected disabled>Sila pilih tempat pemeriksaan</option>
                                                <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
                                                <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
                                                <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
                                                <option value="KUANTAN">Kuantan</option>
                                                <option value="JOHOR">Johor</option>
                  </select>
                </div>

                                        @php
                                            // ===== Dummy data (swap to DB/API later) =====
                                            $pegawaiPemeriksa = $fadUsers ?? [
                                                (object)['id' => 'PEG001', 'name' => 'Encik Ahmad'],
                                                (object)['id' => 'PEG002', 'name' => 'Puan Zainab'],
                                                (object)['id' => 'PEG007', 'name' => 'Tuan Shahrul'],
                                            ];

                                            $roles = [
                                                ['id' => 'ketua', 'name' => 'Ketua Pemeriksa'],
                                                ['id' => 'teknikal', 'name' => 'Pemeriksa (Teknikal)'],
                                                ['id' => 'keselamatan', 'name' => 'Pemeriksa (Keselamatan)'],
                                                ['id' => 'logistik', 'name' => 'Penyelaras Logistik'],
                                            ];

                                            // Dalam sistem
                                            $usersByRole = [
                                                'ketua' => [['id' => 'PEG101', 'name' => 'Encik Rahim'], ['id' => 'PEG102', 'name' => 'Pn. Farah']],
                                                'teknikal' => [['id' => 'PEG201', 'name' => 'Tn. Rahman'], ['id' => 'PEG202', 'name' => 'Encik Faizal']],
                                                'keselamatan' => [['id' => 'PEG301', 'name' => 'Cik Nurul'], ['id' => 'PEG302', 'name' => 'Encik Hafiz']],
                                                'logistik' => [['id' => 'PEG401', 'name' => 'Encik Zaki'], ['id' => 'PEG402', 'name' => 'Pn. Sofia']],
                                            ];

                                            // Luar sistem (boleh kosong/berbeza daripada usersByRole)
                                            $externalUsersByRole = [
                                                'ketua' => [['id' => 'EXT101', 'name' => 'Dato\' Amin'], ['id' => 'EXT102', 'name' => 'Ir. Liyana']],
                                                'teknikal' => [['id' => 'EXT201', 'name' => 'Mr. Tan'], ['id' => 'EXT202', 'name' => 'Mdm. Chia']],
                                                'keselamatan' => [['id' => 'EXT301', 'name' => 'En. Zulkifli']],
                                                'logistik' => [],
                                            ];
                                        @endphp

                                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

                                        <!-- ===================== A. DALAM SISTEM ===================== -->
                                        <div class="mb-4">
                                            <h5 class="fw-bold mb-0">A. Penugasan (Dalam Sistem)</h5>
                                            <small class="text-muted">Dua baris tetap untuk Pegawai Pemeriksa, diikuti baris dinamik untuk peranan lain.</small>
                                            <hr>

                                            <div class="rounded border p-2">
                                                <table class="table-borderless mb-0 table align-middle" id="tblDalam">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th class="col-md-4">Peranan</th>
                                                            <th>Pegawai</th>
                                                            <th class="text-end" style="width:64px;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Fixed Row 1: Pegawai Pemeriksa 1 -->
                                                        <tr>
                                                            <td class="table-primary">
                                                                Pegawai Pemeriksa 1 <span class="text-danger">*</span>
                                                                <input type="hidden" name="assigned_internal_fixed[0][role_key]" value="pegawai_pemeriksa_1">
                                                            </td>
                                                            <td>
                                                                <select class="form-select" name="assigned_internal_fixed[0][user_id]" required>
                                                                    <option selected disabled>Sila pilih pegawai</option>
                                                                    @foreach ($pegawaiPemeriksa as $p)
                                                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td></td>
                                                        </tr>

                                                        <!-- Fixed Row 2: Pegawai Pemeriksa 2 -->
                                                        <tr>
                                                            <td class="table-primary">
                                                                Pegawai Pemeriksa 2 <span class="text-danger">*</span>
                                                                <input type="hidden" name="assigned_internal_fixed[1][role_key]" value="pegawai_pemeriksa_2">
                                                            </td>
                                                            <td>
                                                                <select class="form-select" name="assigned_internal_fixed[1][user_id]" required>
                                                                    <option selected disabled>Sila pilih pegawai</option>
                                                                    @foreach ($pegawaiPemeriksa as $p)
                                                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td></td>
                                                        </tr>

                                                        <!-- Dinamik (akan ditambah melalui template) -->
                                                    </tbody>
                                                </table>

                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddDalam">
                                                        <i class="fa fa-plus"></i> Tambah Peranan (Dalam Sistem)
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Template: baris dinamik (Dalam Sistem) -->
                                        <template id="tplDalam">
                                            <tr>
                                                <td class="table-primary">
                                                    <label class="visually-hidden">Peranan</label>
                                                    <select class="form-select role-select" name="assigned_internal_extra[0][role_key]" required>
                                                        <option selected disabled>Sila pilih peranan</option>
                                                        @foreach ($roles as $r)
                                                            <option value="{{ $r['id'] }}">{{ $r['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <label class="visually-hidden">Pegawai</label>
                                                    <select class="form-select user-select" name="assigned_internal_extra[0][user_id]" required disabled>
                                                        <option selected disabled>Sila pilih pegawai</option>
                                                    </select>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-danger btn-del" title="Buang">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>

                                        <!-- ===================== B. LUAR SISTEM ===================== -->
                                        <div class="mb-4">
                                            <h5 class="fw-bold mb-0">B. Penugasan (Luar Sistem)</h5>
                                            <small class="text-muted">Pilih peranan → pilih nama pegawai → masukkan emel. Semua baris adalah dinamik.</small>
                                            <hr>

                                            <div class="rounded border p-2">
                                                <table class="table-borderless mb-0 table align-middle" id="tblLuar">
                                                    <thead class="table-warning">
                                                        <tr>
                                                            <th class="col-md-4">Peranan</th>
                                                            <th class="col-md-4">Nama Pegawai</th>
                                                            <th class="col-md-4">Emel Pegawai</th>
                                                            <th class="text-end" style="width:64px;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Dinamik (akan ditambah melalui template) -->
                                                    </tbody>
                                                </table>

                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-warning" id="btnAddLuar">
                                                        <i class="fa fa-plus"></i> Tambah Peranan (Luar Sistem)
                                                    </button>
                                                </div>
                                            </div>
                </div>

                                        <!-- Template: baris dinamik (Luar Sistem) -->
                                        <template id="tplLuar">
                                            <tr>
                                                <td class="table-warning">
                                                    <label class="visually-hidden">Peranan</label>
                                                    <select class="form-select role-select" name="assigned_external_extra[0][role_key]" required>
                                                        <option selected disabled>Sila pilih peranan</option>
                                                        @foreach ($roles as $r)
                                                            <option value="{{ $r['id'] }}">{{ $r['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <label class="visually-hidden">Pegawai</label>
                                                    <select class="form-select user-select" name="assigned_external_extra[0][user_id]" required disabled>
                                                        <option selected disabled>Sila pilih pegawai</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <label class="visually-hidden">Emel</label>
                                                    <input type="email" class="form-control email-input" name="assigned_external_extra[0][email]" placeholder="contoh@domain.com" required disabled>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-danger btn-del" title="Buang">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>

                                        <!-- Ulasan -->
                                        <div class="mb-2 pl-0">
                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh/lokasi ini.</small>
                                        </div>
                                        <textarea name="inspection_change_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                                        <div class="text-center">
                                            <button type="submit" class="btn btn-success px-4" style="background-color: #198754; border-color: #198754;">
                                                <i class="fa fa-paper-plane"></i> Hantar
                                            </button>
                                        </div>
              </form>
                                </div>

                                <div class="card-footer">
                                    <!-- Action buttons -->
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
  @include('inc.sweetalert')

    <!-- jQuery (Make sure you load jQuery first) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(function() {
            function sync() {
                // Tarikh
                if ($('#tarikh_pinda').is(':checked')) {
                    $('#pindaTarikhSection').show();
                } else {
                    $('#pindaTarikhSection').hide();
                }

                // Lokasi
                if ($('#lokasi_pinda').is(':checked')) {
                    $('#pindaLokasiSection').show();
                } else {
                    $('#pindaLokasiSection').hide();
                }
            }

            // Run on load
            sync();

            // Bind change events
            $('input[name="inspection_confirm_flag"], input[name="lokasi_confirm_flag"]').on('change', sync);
        });
    </script>

    <script>
        // ===== Data from Blade (swap to AJAX/DB as needed) =====
        const USERS_BY_ROLE = @json($usersByRole); // Dalam Sistem
        const EXTERNAL_USERS_BY_ROLE = @json($externalUsersByRole); // Luar Sistem

        // ---------- Helpers ----------
        function resetSelect(selectEl, placeholder = 'Sila pilih') {
            selectEl.innerHTML = '';
            const ph = document.createElement('option');
            ph.textContent = placeholder;
            ph.disabled = true;
            ph.selected = true;
            selectEl.appendChild(ph);
            selectEl.disabled = true;
        }

        function populateUsers(selectEl, roleId, sourceMap) {
            resetSelect(selectEl, 'Sila pilih pegawai');
            const users = sourceMap[roleId] || [];
            users.forEach(u => {
                const opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = u.name;
                selectEl.appendChild(opt);
            });
            selectEl.disabled = users.length === 0;
        }

        // ---------- Dalam Sistem (dynamic rows) ----------
        let idxDalam = 0;

        function addRowDalam() {
            idxDalam++;
            const tpl = document.getElementById('tplDalam');
            const tbody = document.querySelector('#tblDalam tbody');
            const node = tpl.content.cloneNode(true);

            // Update name indexes
            node.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace('0', idxDalam);
            });

            const tr = node.querySelector('tr');
            const roleSelect = tr.querySelector('.role-select');
            const userSelect = tr.querySelector('.user-select');
            const delBtn = tr.querySelector('.btn-del');

            roleSelect.addEventListener('change', () => {
                populateUsers(userSelect, roleSelect.value, USERS_BY_ROLE);
            });

            delBtn.addEventListener('click', () => tr.remove());

            tbody.appendChild(node);
        }

        // ---------- Luar Sistem (dynamic rows) ----------
        let idxLuar = 0;

        function addRowLuar() {
            idxLuar++;
            const tpl = document.getElementById('tplLuar');
            const tbody = document.querySelector('#tblLuar tbody');
            const node = tpl.content.cloneNode(true);

            // Update name indexes
            node.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace('0', idxLuar);
            });

            const tr = node.querySelector('tr');
            const roleSelect = tr.querySelector('.role-select');
            const userSelect = tr.querySelector('.user-select');
            const emailInput = tr.querySelector('.email-input');
            const delBtn = tr.querySelector('.btn-del');

            roleSelect.addEventListener('change', () => {
                populateUsers(userSelect, roleSelect.value, EXTERNAL_USERS_BY_ROLE);
                // Enable email when role chosen (we still keep it enabled even if no users — user may type later)
                emailInput.disabled = false;
            });

            // Enable email once a user is chosen (optional UX)
            userSelect.addEventListener('change', () => {
                emailInput.disabled = false;
                // Optional: prefill email via mapping if available from API later
            });

            delBtn.addEventListener('click', () => tr.remove());

            tbody.appendChild(node);
        }

        // Bind buttons
        document.getElementById('btnAddDalam').addEventListener('click', addRowDalam);
        document.getElementById('btnAddLuar').addEventListener('click', addRowLuar);

        // Optional: start with one dynamic row each
        addRowDalam();
        addRowLuar();
    </script>
@endpush
