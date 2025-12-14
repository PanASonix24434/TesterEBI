<input type="hidden" name="current_tab" value="SAH/PINDA">

{{-- ================= HEADER ================= --}}
<h5 class="fw-bold mb-0">Tindakan: Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai</h5>
<small class="text-muted">Semak atau pindaan tarikh dan lokasi pemeriksaan, serta tetapkan pegawai mengikut peranan.</small>
<hr>

{{-- ======= Paparan ringkas cadangan ======= --}}
<div class="mb-3 rounded border p-1">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Tarikh & Masa Cadangan</td>
                <td>{{ $appointment->appointment_date->format('d-m-Y') }} , {{ $appointment->appointment_time->format('h:i A') }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3 rounded border p-1">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Lokasi Cadangan</td>
                <td>{{ $appointment->location }}</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- ========== Pengesahan Tarikh ========== --}}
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

<div id="pindaTarikhSection" style="display:none;">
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

{{-- ========== Pengesahan Lokasi ========== --}}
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

<div id="pindaLokasiSection" class="mb-3" style="display:none;">
    <div class="mb-2 pl-0">
        <label class="fw-bold mb-0">Pinda Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Pilih lokasi baharu pemeriksaan.</small>
    </div>
    <select class="form-select mt-1" name="inspection_place_new">
        <option value="" selected disabled>Sila pilih tempat pemeriksaan</option>
        <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
        <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
        <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
        <option value="KUANTAN">Kuantan</option>
        <option value="JOHOR">Johor</option>
    </select>
</div>

{{-- ========== A. DALAM SISTEM ========== --}}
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
                {{-- Fixed Row 1 --}}
                <tr>
                    <td class="table-primary">
                        Pegawai Pemeriksa 1 <span class="text-danger">*</span>
                        <input type="hidden" name="assigned_internal_fixed[0][role_key]" value="pegawai_pemeriksa_1">
                    </td>
                    <td>
                        <select class="form-select" name="assigned_internal_fixed[0][user_id]" id="inspector_1" required
                            {{ $inspection_officer->isEmpty() ? 'disabled' : '' }}>
                            <option value="" selected disabled>Sila pilih pegawai</option>
                            @foreach ($inspection_officer as $u)
                                <option value="{{ $u->id }}" {{ old('assigned_internal_fixed.0.user_id') === $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} @if ($u->email)
                                        ({{ $u->email }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td></td>
                </tr>

                {{-- Fixed Row 2 --}}
                <tr>
                    <td class="table-primary">
                        Pegawai Pemeriksa 2 <span class="text-danger">*</span>
                        <input type="hidden" name="assigned_internal_fixed[1][role_key]" value="pegawai_pemeriksa_2">
                    </td>
                    <td>
                        <select class="form-select" name="assigned_internal_fixed[1][user_id]" id="inspector_2" required
                            {{ $inspection_officer->isEmpty() ? 'disabled' : '' }}>
                            <option value="" selected disabled>Sila pilih pegawai</option>
                            @foreach ($inspection_officer as $u)
                                <option value="{{ $u->id }}" {{ old('assigned_internal_fixed.1.user_id') === $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} @if ($u->email)
                                        ({{ $u->email }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td></td>
                </tr>

                {{-- Dynamic rows appended here --}}
            </tbody>
        </table>

        <div class="mt-3">
            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddDalam">
                <i class="fa fa-plus"></i> Tambah Peranan (Dalam Sistem)
            </button>
        </div>
    </div>
</div>

{{-- Make cascading data available to JS --}}
<script>
    const USERS_BY_ROLE = @json($usersByRole);
    const EXTERNAL_USERS_BY_ROLE = @json($externalUsersByRole ?? []);
</script>

{{-- Template: Dalam Sistem (dynamic) --}}
<template id="tplDalam">
    <tr>
        <td class="table-primary">
            <label class="visually-hidden">Peranan</label>
            <select class="form-select role-select" name="assigned_internal_extra[0][role_key]" required>
                <option value="" selected disabled>Sila pilih peranan</option>
                @foreach ($roles as $name => $id)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <label class="visually-hidden">Pegawai</label>
            <select class="form-select user-select" name="assigned_internal_extra[0][user_id]" required disabled>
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

{{-- ========== B. LUAR SISTEM (optional) ========== --}}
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
            <tbody></tbody>
        </table>

        <div class="mt-3">
            <button type="button" class="btn btn-sm btn-outline-warning" id="btnAddLuar">
                <i class="fa fa-plus"></i> Tambah Peranan (Luar Sistem)
            </button>
        </div>
    </div>
</div>

{{-- Template: Luar Sistem (dynamic) --}}
<template id="tplLuar">
    <tr>
        <td class="table-warning">
            <label class="visually-hidden">Peranan</label>
            <select class="form-select role-select" name="assigned_external_extra[0][role_key]" required>
                <option value="" selected disabled>Sila pilih peranan</option>
                @foreach ($roles as $name => $id)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <label class="visually-hidden">Nama Pegawai</label>
            <input type="text" class="form-control name-input" name="assigned_external_extra[0][user_name]"
                placeholder="Nama pegawai luar sistem" disabled> {{-- not required yet --}}
        </td>
        <td>
            <label class="visually-hidden">Emel</label>
            <input type="email" class="form-control email-input" name="assigned_external_extra[0][email]" placeholder="contoh@domain.com"
                disabled> {{-- not required yet --}}
        </td>
        <td class="text-end">
            <button type="button" class="btn btn-danger btn-del" title="Buang">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

{{-- ========== Ulasan ========== --}}
<div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh/lokasi ini.</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

{{-- ========== SCRIPTS ========== --}}
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            // Show/hide Pinda sections
            function syncPinda() {
                $('#pindaTarikhSection').toggle($('#tarikh_pinda').is(':checked'));
                $('#pindaLokasiSection').toggle($('#lokasi_pinda').is(':checked'));
            }
            $('input[name="inspection_confirm_flag"], input[name="lokasi_confirm_flag"]').on('change', syncPinda);
            syncPinda();

            // Prevent same inspector chosen twice
            function syncInspectorOptions() {
                const v1 = $('#inspector_1').val();
                const v2 = $('#inspector_2').val();
                $('#inspector_1 option, #inspector_2 option').prop('disabled', false);
                if (v1) $('#inspector_2 option[value="' + v1 + '"]').prop('disabled', true);
                if (v2) $('#inspector_1 option[value="' + v2 + '"]').prop('disabled', true);
            }
            $('#inspector_1, #inspector_2').on('change', syncInspectorOptions);
            syncInspectorOptions();

            // Helpers
            function resetSelect(selectEl, placeholder = 'Sila pilih') {
                selectEl.innerHTML = '';
                const ph = document.createElement('option');
                ph.value = '';
                ph.textContent = placeholder;
                ph.disabled = true;
                ph.selected = true;
                selectEl.appendChild(ph);
                selectEl.disabled = true;
            }

            function populateUsers(selectEl, roleId, sourceMap) {
                resetSelect(selectEl, 'Sila pilih pegawai');
                const users = sourceMap?.[roleId] || [];
                users.forEach(u => {
                    const opt = document.createElement('option');
                    opt.value = u.id;
                    opt.textContent = u.name + (u.email ? ` (${u.email})` : '');
                    selectEl.appendChild(opt);
                });
                selectEl.disabled = users.length === 0;
            }

            // Dalam Sistem dynamic rows
            let idxDalam = 0;

            function addRowDalam() {
                idxDalam++;
                const tpl = document.getElementById('tplDalam');
                const tbody = document.querySelector('#tblDalam tbody');
                const node = tpl.content.cloneNode(true);

                node.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace('[0]', `[${idxDalam}]`);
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

            // ===== Luar Sistem: enable/require name+email only after role is chosen =====
            function wireLuarRow(tr) {
                const $role = $(tr).find('.role-select');
                const $name = $(tr).find('.name-input');
                const $email = $(tr).find('.email-input');

                function toggleReq() {
                    const hasRole = !!$role.val();
                    $name.prop('disabled', !hasRole).prop('required', hasRole);
                    $email.prop('disabled', !hasRole).prop('required', hasRole);
                    if (!hasRole) {
                        $name.val('');
                        $email.val('');
                    }
                }

                $role.on('change', toggleReq);
                toggleReq(); // init on row add
            }

            // Luar Sistem dynamic rows
            let idxLuar = 0;

            function addRowLuar() {
                idxLuar++;
                const tpl = document.getElementById('tplLuar');
                const tbody = document.querySelector('#tblLuar tbody');
                const node = tpl.content.cloneNode(true);

                node.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace('[0]', `[${idxLuar}]`);
                });

                const tr = node.querySelector('tr');
                $(tr).find('.btn-del').on('click', () => tr.remove());

                // make name/email conditional on role select
                wireLuarRow(tr);

                tbody.appendChild(node);
            }

            // Bind buttons
            $('#btnAddDalam').on('click', addRowDalam);
            $('#btnAddLuar').on('click', addRowLuar);

            // Start with one dynamic row each (optional)
            addRowDalam();
            addRowLuar();
        });
    </script>
@endpush
