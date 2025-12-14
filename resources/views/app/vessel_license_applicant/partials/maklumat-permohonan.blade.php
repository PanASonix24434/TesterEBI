@php
    $pangkalan = \App\Http\Controllers\Vessel\VesselLicenseController::getPangkalan();
    $negeri = \App\Http\Controllers\Vessel\VesselLicenseController::getState();
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
@endphp
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butiran Projek & Vesel</h6>
<div class="row">
    <div class="mb-3">
        <label for="estimated_project_cost" class="form-label">Anggaran Jumlah Kos Projek Yang Di Cadangkan
            (RM)</label><span class="text-danger">*</span>
        <input type="number" id="estimated_project_cost" name="estimated_project_cost" class="form-control" required
            value="{{ old('estimated_project_cost', $application->estimated_project_cost ?? '') }}">
        <div class="invalid-feedback"></div>
    </div>
    <div class="mb-3">
        <label class="form-label d-block">Punca Kewangan Untuk Membiayai Projek <span
                class="text-danger">*</span></label>
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund" id="source_of_fund_pinjaman"
                    value="pinjaman" required
                    {{ old('source_of_fund', $application->source_of_fund ?? '') === 'pinjaman' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_pinjaman">Pinjaman</label>
            </div>
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund" id="source_of_fund_sendiri"
                    value="sendiri"
                    {{ old('source_of_fund', $application->source_of_fund ?? '') === 'sendiri' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_sendiri">Sendiri</label>
            </div>
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund"
                    id="source_of_fund_pinjaman_dan_sendiri" value="pinjaman_dan_sendiri"
                    {{ old('source_of_fund', $application->source_of_fund ?? '') === 'pinjaman_dan_sendiri' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_pinjaman_dan_sendiri">Pinjaman &
                    Sendiri</label>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>
    <div class="mb-3">
        <label class="form-label d-block">Adakah Kesemua Vesel Berpangkalan di Pangkalan Yang Sama?<span
                class="text-danger">*</span></label>
        <div style="display: flex; gap: 1.5rem; align-items: center;">
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="is_vessel_same_location"
                    id="is_vessel_same_location_ya" value="1"
                    {{ old('is_vessel_same_location', $application->is_vessel_same_location ?? '') == '1' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="is_vessel_same_location_ya">Ya</label>
            </div>
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="is_vessel_same_location"
                    id="is_vessel_same_location_tidak" value="0"
                    {{ old('is_vessel_same_location', $application->is_vessel_same_location ?? '') == '0' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="is_vessel_same_location_tidak">Tidak</label>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>
</div>
<div class="mb-3">
            <label for="type_zone" class="form-label">Jenis Zon</label><span
                class="text-danger">*</span>
            <select id="type_zone" name="type_zone" class="form-control" required>
                <option value="" disabled selected>Sila Pilih Jenis Zon</option>
                <option value="C2"
                    {{ isset($application->type_zone) && $application->type_zone == 'C2' ? 'selected' : '' }}>
                    C2</option>
                <option value="C3/Angkut"
                    {{ isset($application->type_zone) && $application->type_zone == 'C3/Angkut' ? 'selected' : '' }}>
                    C3/Angkut</option>
            </select>
        </div>
<div class="mb-3">
    <label class="form-label d-block">Bilangan dan Pangkalan Vesel yang Hendak Diusahakan <span
            class="text-danger">*</span></label>
    <input type="number" id="total_registered_vessels" name="total_registered_vessels" class="form-control"
        placeholder="Bilangan Vesel yang Hendak Diusahakan" required min="1"
        value="{{ old('total_registered_vessels', $application->total_registered_vessels ?? '') }}">
    <div class="invalid-feedback"></div>
</div>
<div id="vesselContainer">
    <div id="emptyState" class="empty-state text-center"
        style="margin-top: 20px; padding: 20px; border: 1px dashed #ccc; border-radius: 5px;">
        Tiada vesel ditambah. Masukkan bilangan vesel untuk menambah vesel secara automatik.
    </div>
</div>
<div class="text-end mt-3">
    <button type="button" class="btn btn-secondary btn-sm" id="addVesselBtn"><i class="fas fa-plus me-2"></i>Tambah
        Vesel</button>
</div>
<div class="invalid-feedback d-block" id="vesselTableError"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pangkalanData = @json($pangkalan);
        const negeriOptions = @json($negeri);
        const existingVessels = @json($application->vessels ?? []);
        let vesselCount = 0;
        let firstVesselLocation = null;

        const jenisPerolehanOptions = [{
                value: '',
                text: 'Pilih Jenis Perolehan'
            },
            {
                value: 'Bina baru dalam negara',
                text: 'Bina baru dalam negara'
            },
            {
                value: 'Bina baru luar negara',
                text: 'Bina baru luar negara'
            },
            {
                value: 'Terpakai tempatan',
                text: 'Terpakai tempatan'
            },
            {
                value: 'Terpakai luar negara',
                text: 'Terpakai luar negara'
            }
        ];

        const pangkalanOptions = [{
                value: '',
                text: 'Pilih Pangkalan'
            },
            ...pangkalanData.map(item => ({
                value: item.nama_pangkalan,
                text: item.nama_pangkalan
            }))
        ];

        function isSameLocationSelected() {
            const sameLocationRadio = document.getElementById('is_vessel_same_location_ya');
            return sameLocationRadio && sameLocationRadio.checked;
        }

        function getFirstVesselLocation() {
            const firstVesselSelect = document.querySelector('select[name="vessels[1][location]"]');
            return firstVesselSelect ? firstVesselSelect.value : null;
        }

        function updateAllVesselLocations(location) {
            if (!isSameLocationSelected()) return;
            const allLocationSelects = document.querySelectorAll('select[name^="vessels"][name$="[location]"]');
            allLocationSelects.forEach((select, index) => {
                if (index > 0) {
                    select.value = location;
                }
            });
        }

        function toggleLocationSelects() {
            const allLocationSelects = document.querySelectorAll('select[name^="vessels"][name$="[location]"]');
            const isSameLocation = isSameLocationSelected();
            allLocationSelects.forEach((select, index) => {
                if (index === 0) select.disabled = false;
                else {
                    select.disabled = isSameLocation;
                    if (isSameLocation && firstVesselLocation) select.value = firstVesselLocation;
                }
            });
        }

        function toggleEmptyState() {
            const emptyState = document.getElementById('emptyState');
            emptyState.style.display = vesselCount === 0 ? 'block' : 'none';
        }

        function createSelectOptions(options) {
            return options.map(option => `<option value="${option.value}">${option.text}</option>`).join('');
        }

        function addVesselRow(vesselData = null) {
            vesselCount++;
            const currentIndex = vesselCount;
            const container = document.getElementById('vesselContainer');
            const vesselUnit = document.createElement('div');
            vesselUnit.className = 'vessel-unit mb-4';
            vesselUnit.id = `vesselUnit${currentIndex}`;
            vesselUnit.style.border = '1px solid #dee2e6';
            vesselUnit.style.borderRadius = '5px';
            vesselUnit.style.padding = '15px';
            vesselUnit.style.marginTop = '20px';

            let locationValue = '';
            if (vesselData && vesselData.location) locationValue = vesselData.location;
            else if (isSameLocationSelected() && vesselCount > 1 && firstVesselLocation) locationValue =
                firstVesselLocation;

            vesselUnit.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Vesel ${currentIndex}</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th width="8%">Bil</th>
                            <th width="30%">Jenis Perolehan</th>
                            <th width="30%">Pangkalan Yang Akan Dilesenkan</th>
                            <th style="text-align: center;" width="10%">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">${currentIndex}</td>
                            <td>
                                <select class="form-select jenis_perolehan_select" name="vessels[${currentIndex}][acquisition_type]" required>
                                    ${createSelectOptions(jenisPerolehanOptions)}
                                </select>
                                <div class="invalid-feedback"></div>
                            </td>
                            <td>
                                <select class="form-select location-select" name="vessels[${currentIndex}][location]" required ${(isSameLocationSelected() && vesselCount > 1) ? '' : ''}>
                                    ${createSelectOptions(pangkalanOptions)}
                                </select>
                                <div class="invalid-feedback"></div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeVesselUnit(${currentIndex})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr id="vesselExtraRow${currentIndex}" class="vessel-extra-row" style="display: none;">
                            <td colspan="4" style="padding: 15px;">
                                <div id="vesselExtraForm${currentIndex}"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
            container.appendChild(vesselUnit);
            toggleEmptyState();

            const jenisSelect = vesselUnit.querySelector('.jenis_perolehan_select');
            const locationSelect = vesselUnit.querySelector('.location-select');

            if (vesselData) {
                jenisSelect.value = vesselData.acquisition_type || '';
                locationSelect.value = vesselData.location || '';
            } else if (locationValue) locationSelect.value = locationValue;

            jenisSelect.addEventListener('change', function() {
                renderExtraForm(currentIndex, this.value, vesselData);
            });

            if (vesselCount === 1) {
                locationSelect.addEventListener('change', function() {
                    firstVesselLocation = this.value;
                    if (isSameLocationSelected()) updateAllVesselLocations(this.value);
                });
            }

            if (vesselCount === 1) firstVesselLocation = locationSelect.value || null;
            if (vesselData && vesselData.acquisition_type) renderExtraForm(currentIndex, vesselData
                .acquisition_type, vesselData);
        }

        window.removeVesselUnit = function(vesselId) {
            const vesselUnit = document.getElementById(`vesselUnit${vesselId}`);
            if (vesselUnit) {
                vesselUnit.remove();
                vesselCount--;
                updateVesselNumbers();
                toggleEmptyState();
                document.getElementById('total_registered_vessels').value = vesselCount;
                if (vesselId === 1) {
                    firstVesselLocation = getFirstVesselLocation();
                    if (isSameLocationSelected() && firstVesselLocation) updateAllVesselLocations(
                        firstVesselLocation);
                }
            }
        };

        function updateVesselNumbers() {
            const vesselUnits = document.querySelectorAll('.vessel-unit');
            vesselCount = vesselUnits.length;
            vesselUnits.forEach((unit, index) => {
                const newIndex = index + 1;
                unit.id = `vesselUnit${newIndex}`;
                const title = unit.querySelector('h6');
                if (title) title.textContent = `Vesel ${newIndex}`;
                const tableNumber = unit.querySelector('tbody tr:first-child td:first-child');
                if (tableNumber) tableNumber.textContent = newIndex;
                const selects = unit.querySelectorAll('select');
                selects.forEach(select => {
                    const name = select.getAttribute('name');
                    if (name) select.setAttribute('name', name.replace(/\[\d+\]/,
                        `[${newIndex}]`));
                });
                const extraRow = unit.querySelector('.vessel-extra-row');
                if (extraRow) {
                    extraRow.id = `vesselExtraRow${newIndex}`;
                    const extraForm = extraRow.querySelector('[id^="vesselExtraForm"]');
                    if (extraForm) {
                        extraForm.id = `vesselExtraForm${newIndex}`;
                        const inputs = extraForm.querySelectorAll('input, textarea, select');
                        inputs.forEach(input => {
                            const name = input.getAttribute('name');
                            const id = input.getAttribute('id');
                            if (name) input.setAttribute('name', name.replace(/\[\d+\]/,
                                `[${newIndex}]`));
                            if (id) {
                                const newId = id.replace(/_\d+$/, `_${newIndex}`);
                                input.setAttribute('id', newId);
                                const label = extraForm.querySelector(`label[for="${id}"]`);
                                if (label) label.setAttribute('for', newId);
                            }
                        });
                    }
                }
                const removeBtn = unit.querySelector('button.btn-danger');
                if (removeBtn) removeBtn.setAttribute('onclick', `removeVesselUnit(${newIndex})`);
            });
            firstVesselLocation = getFirstVesselLocation();
        }

        function renderExtraForm(vesselIndex, jenisPerolehan, vesselData = null) {
            const extraRow = document.getElementById(`vesselExtraRow${vesselIndex}`);
            const formDiv = document.getElementById(`vesselExtraForm${vesselIndex}`);
            formDiv.innerHTML = '';
            extraRow.style.display = 'none';
            let url = null;
            
            // Use Laravel route helper instead of hardcoded URLs
            if (jenisPerolehan.startsWith('Bina baru')) {
                url = '{{ route("kpv0102.permohonanLesenVesel.vessel-form.binabaru") }}';
            } else if (jenisPerolehan.startsWith('Terpakai')) {
                url = '{{ route("kpv0102.permohonanLesenVesel.vessel-form.terpakai") }}';
            }
            
            if (url) {
                url += `?jenis_perolehan=${encodeURIComponent(jenisPerolehan)}`;
                fetch(url)
                    .then(res => res.text())
                    .then(html => {
                        formDiv.innerHTML = html.replace(/__INDEX__/g, vesselIndex);
                        extraRow.style.display = 'table-row';
                        if (vesselData) {
                            const inputs = formDiv.querySelectorAll('input, select, textarea');
                            inputs.forEach(input => {
                                const nameMatch = input.name.match(/\[([a-zA-Z0-9_]+)\]$/);
                                if (nameMatch) {
                                    const field = nameMatch[1];
                                    const fieldValue = vesselData[field];
                                    if (fieldValue !== undefined && fieldValue !== null) {
                                        if (input.type === 'radio') input.checked = input.value ===
                                            String(fieldValue);
                                        else if (input.type === 'checkbox') input.checked =
                                            fieldValue ? true : false;
                                        else input.value = fieldValue;
                                    }
                                }
                            });
                        }
                    }).catch(err => console.error(err));
            }
        }

        function adjustVesselCount(targetCount) {
            const currentCount = vesselCount;
            if (targetCount > currentCount)
                for (let i = currentCount; i < targetCount; i++) addVesselRow();
            else if (targetCount < currentCount)
                for (let i = currentCount; i > targetCount; i--) removeVesselUnit(i);
        }

        document.getElementById('total_registered_vessels').addEventListener('input', function() {
            const targetCount = parseInt(this.value) || 0;
            if (targetCount >= 0) adjustVesselCount(targetCount);
        });

        document.getElementById('is_vessel_same_location_ya').addEventListener('change', function() {
            if (this.checked) {
                firstVesselLocation = getFirstVesselLocation();
                if (firstVesselLocation) updateAllVesselLocations(firstVesselLocation);
                toggleLocationSelects();
            }
        });

        document.getElementById('is_vessel_same_location_tidak').addEventListener('change', function() {
            if (this.checked) toggleLocationSelects();
        });

        if (existingVessels.length > 0) {
            existingVessels.forEach(v => addVesselRow(v));
            firstVesselLocation = getFirstVesselLocation();
            document.getElementById('total_registered_vessels').value = existingVessels.length;
        } else {
            toggleEmptyState();
            const initialCount = parseInt(document.getElementById('total_registered_vessels').value) || 0;
            if (initialCount > 0) adjustVesselCount(initialCount);
        }

        document.getElementById('addVesselBtn').addEventListener('click', function() {
            addVesselRow();
            document.getElementById('total_registered_vessels').value = vesselCount;
        });
    });
</script>
