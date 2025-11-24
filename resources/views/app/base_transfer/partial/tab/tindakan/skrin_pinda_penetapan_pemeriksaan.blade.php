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
                <td>15 Sept 2025, 10:30 AM</td>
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
                <td>Limbungan ABC Sdn. Bhd.</td>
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
        <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" required>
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
            <input type="date" class="form-control" id="inspection_date_new" name="inspection_date_new">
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
        <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_sah" value="sah" required>
        <label class="form-check-label" for="lokasi_sah">Sah</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_pinda" value="pinda">
        <label class="form-check-label" for="lokasi_pinda">Pinda</label>
    </div>
</div>

<!-- Pinda Lokasi Pemeriksaan (only if 'Pinda') -->
<div id="pindaLokasiSection mb-3" style="display: none;">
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
    // ===== Dummy data (swap to DB later) =====
    $pegawaiPemeriksa = [
        ['id' => 'PEG001', 'name' => 'Encik Ahmad'],
        ['id' => 'PEG002', 'name' => 'Puan Zainab'],
        ['id' => 'PEG007', 'name' => 'Tuan Shahrul'],
    ];

    $roles = [
        ['id' => 'ketua', 'name' => 'Ketua Pemeriksa'],
        ['id' => 'teknikal', 'name' => 'Pemeriksa (Teknikal)'],
        ['id' => 'keselamatan', 'name' => 'Pemeriksa (Keselamatan)'],
        ['id' => 'logistik', 'name' => 'Penyelaras Logistik'],
    ];

    $usersByRole = [
        'ketua' => [['id' => 'PEG101', 'name' => 'Encik Rahim'], ['id' => 'PEG102', 'name' => 'Pn. Farah']],
        'teknikal' => [['id' => 'PEG201', 'name' => 'Tn. Rahman'], ['id' => 'PEG202', 'name' => 'Encik Faizal']],
        'keselamatan' => [['id' => 'PEG301', 'name' => 'Cik Nurul'], ['id' => 'PEG302', 'name' => 'Encik Hafiz']],
        'logistik' => [['id' => 'PEG401', 'name' => 'Encik Zaki'], ['id' => 'PEG402', 'name' => 'Pn. Sofia']],
    ];
@endphp

<!-- Include Font Awesome once in your main layout head -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Penugasan Pegawai Pemeriksa -->
<div class="mb-3">
    <h5 class="fw-bold mb-0">Penugasan Pegawai Pemeriksa</h5>
    <small class="text-muted">Pilih pegawai berdasarkan peranan yang disenaraikan. Hanya pegawai tersenarai boleh dipilih.</small>
    <hr>

    <div class="rounded border p-2">
        <table class="table-borderless mb-0 table align-middle" id="tblPenugasan">
            <thead class="table-primary">
                <tr>
                    <th class="col-md-3">Peranan</th>
                    <th>Pegawai (mengikut peranan)</th>
                    <th class="text-end" style="width:64px;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <!-- Fixed Role -->
                <tr>
                    <td class="table-primary">
                        Pegawai Pemeriksa <span class="text-danger">*</span>
                        <input type="hidden" name="assigned_fixed[role_key]" value="pegawai_pemeriksa">
                    </td>
                    <td>
                        <select class="form-select" name="assigned_fixed[user_id]" required>
                            <option selected disabled>Sila pilih pegawai</option>
                            @foreach ($pegawaiPemeriksa as $p)
                                <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td></td>
                </tr>

                <!-- Dynamic rows will be appended here -->
            </tbody>
        </table>

        <div class="mt-3">
            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddRow">
                <i class="fa fa-plus"></i> Tambah Peranan
            </button>
        </div>
    </div>
</div>

<!-- Blade-powered template for dynamic row -->
<template id="row-template">
    <tr>
        <td class="table-primary">
            <label class="visually-hidden">Peranan</label>
            <select class="form-select role-select" name="assigned_extra[0][role_key]" required>
                <option selected disabled>Sila pilih peranan</option>
                @foreach ($roles as $r)
                    <option value="{{ $r['id'] }}">{{ $r['name'] }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <label class="visually-hidden">Pegawai</label>
            <select class="form-select user-select" name="assigned_extra[0][user_id]" required disabled>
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

@push('scripts')
    <script>
        // Data from Blade
        const USERS_BY_ROLE = @json($usersByRole);

        function populateUsers(selectEl, roleId) {
            selectEl.innerHTML = '';
            const ph = document.createElement('option');
            ph.textContent = 'Sila pilih pegawai';
            ph.disabled = true;
            ph.selected = true;
            selectEl.appendChild(ph);

            const users = USERS_BY_ROLE[roleId] || [];
            users.forEach(u => {
                const opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = u.name;
                selectEl.appendChild(opt);
            });

            selectEl.disabled = users.length === 0;
        }

        let idx = 0;

        function addRow() {
            idx++;
            const tpl = document.getElementById('row-template');
            const tbody = document.querySelector('#tblPenugasan tbody');
            const node = tpl.content.cloneNode(true);

            // Replace 0 in all name attributes
            node.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace('0', idx);
            });

            // Wire events
            const tr = node.querySelector('tr');
            const roleSelect = tr.querySelector('.role-select');
            const userSelect = tr.querySelector('.user-select');
            const delBtn = tr.querySelector('.btn-del');

            roleSelect.addEventListener('change', () => {
                populateUsers(userSelect, roleSelect.value);
            });

            delBtn.addEventListener('click', () => tr.remove());

            tbody.appendChild(node);
        }

        document.getElementById('btnAddRow').addEventListener('click', addRow);
        // optional: start with one dynamic row
        addRow();
    </script>
@endpush

<!-- Ulasan -->
<div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh/lokasi ini.</small>
</div>
<textarea name="inspection_change_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

@push('scripts')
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
@endpush
