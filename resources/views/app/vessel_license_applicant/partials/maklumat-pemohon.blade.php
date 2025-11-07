<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Butiran Am Pemohon
    </h6>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Nama Pemohon</label><span class="text-danger">*</span>
            <input type="text" name="applicant_name" class="form-control" required
                value="{{ $application->vessel_owner_name ?? '' }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">No Kad Pengenalan</label><span class="text-danger">*</span>
            <input type="text" name="applicant_name" class="form-control"
                value="{{ Auth::user()->profile->icno ?? '' }}" readonly>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Nama Syarikat</label><span class="text-danger">*</span>
    <input type="text" name="company_name" class="form-control" required
        value="{{ $application->vessel_company_name ?? '' }}">
</div>

<div class="mb-3">
    <label for="registered_address" class="form-label">Alamat Berdaftar</label><span class="text-danger">*</span>
    <textarea id="registered_address" name="registered_address" class="form-control" rows="5" required>{{ $application->current_address ?? '' }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="postcode" class="form-label">Poskod</label><span class="text-danger">*</span>
            <input type="text" id="postcode" name="postcode" class="form-control"
                value="{{ $application->postcode ?? '' }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="district" class="form-label">Daerah</label><span class="text-danger">*</span>
            <select id="district" name="district" class="form-control" required>
                <option value="">Sila Pilih Daerah</option>
                @foreach ($districts as $id => $name)
                    <option value="{{ strtoupper($name) }}"
                        {{ isset($application->district) && strtoupper($application->district) == strtoupper($name) ? 'selected' : '' }}>
                        {{ strtoupper($name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="city" class="form-label">Negeri</label><span class="text-danger">*</span>
            <select id="city" name="city" class="form-control" required>
                <option value="">Sila Pilih Negeri</option>
                @foreach ($states as $id => $name)
                    <option value="{{ strtoupper($name) }}"
                        {{ isset($application->city) && strtoupper($application->city) == strtoupper($name) ? 'selected' : '' }}>
                        {{ strtoupper($name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="mb-3">
    <label class="form-label ">Adakah alamat perniagaan sama dengan alamat berdaftar?</label><span
        class="text-danger">*</span>
    <div style="display: flex; gap: 1rem; margin-top: 0.5rem;">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_business_address_same"
                id="is_business_address_same_true" value="1" required
                {{ isset($application->is_address_same) && $application->is_address_same == 1 ? 'checked' : '' }}>
            <label class="form-check-label" for="is_business_address_same_true">Ya</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_business_address_same"
                id="is_business_address_same_false" value="0"
                {{ isset($application->is_address_same) && $application->is_address_same == 0 ? 'checked' : '' }}>
            <label class="form-check-label" for="is_business_address_same_false">Tidak</label>
        </div>
    </div>
</div> 
<div class="mb-3">
    <label for="business_address" class="form-label">Alamat Perniagaan</label><span class="text-danger">*</span>
    <textarea id="business_address" name="business_address" class="form-control" rows="5" required>{{ $application->company_address ?? '' }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="business_postcode" class="form-label">Poskod</label><span class="text-danger">*</span>
            <input type="text" id="business_postcode" name="business_postcode" class="form-control"
                value="{{ $application->company_postcode ?? '' }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="business_district" class="form-label">Daerah</label><span class="text-danger">*</span>
            <select id="business_district" name="business_district" class="form-control" required>
                <option value="">Sila Pilih Daerah</option>
                @foreach ($districts as $id => $name)
                    <option value="{{ strtoupper($name) }}"
                        {{ isset($application->company_district) && strtoupper($application->company_district) == strtoupper($name) ? 'selected' : '' }}>
                        {{ strtoupper($name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="business_city" class="form-label">Negeri</label><span class="text-danger">*</span>
            <select id="business_city" name="business_city" class="form-control" required>
                <option value="">Sila Pilih Negeri</option>
                @foreach ($states as $id => $name)
                    <option value="{{ strtoupper($name) }}"
                        {{ isset($application->company_city) && strtoupper($application->company_city) == strtoupper($name) ? 'selected' : '' }}>
                        {{ strtoupper($name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-2">
            <label for="mobile_no" class="form-label">Nombor Telefon(Bimbit)</label><span
                class="text-danger">*</span>
            <input type="text" id="mobile_no" name="mobile_no" class="form-control"
                value="{{ $application->mobile_no ?? '' }}" required>
        </div>

        <div class="mb-2">
            <label for="office_no" class="form-label">Nombor Telefon(Pejabat)</label><span
                class="text-danger">*</span>
            <input type="text" id="office_no" name="office_no" class="form-control"
                value="{{ $application->office_no ?? '' }}" required>
        </div>

        <div class="mb-2">
            <label for="fax_no" class="form-label">Nombor Faks</label>
            <input type="text" id="fax_no" name="fax_no" class="form-control"
                value="{{ $application->fax_no ?? '' }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-2">
            <label for="applicant_email" class="form-label">Alamat Emel (Pemohon)</label><span
                class="text-danger">*</span>
            <input type="text" id="applicant_email" name="applicant_email" class="form-control"
                value="{{ $application->office_email ?? Auth::user()->email }}" required>
        </div>

        <div class="mb-2">
            <label for="business_email" class="form-label">Alamat Emel (Pejabat)</label>
            <input type="text" id="business_email" name="business_email" class="form-control"
                value="{{ $application->office_email ?? '' }}">
        </div>

        <div class="mb-3">
            <label for="ownership_category" class="form-label">Kategori Perniagaan</label><span
                class="text-danger">*</span>
            <select id="ownership_category" name="ownership_category" class="form-control" required>
                <option value="" disabled selected>Sila Pilih Kategori Perniagaan</option>
                <option value="Pemilikan Tunggal (Enterprise)"
                    {{ isset($application->ownership_category) && $application->ownership_category == 'Pemilikan Tunggal (Enterprise)' ? 'selected' : '' }}>
                    Pemilikan Tunggal (Enterprise)</option>
                <option value="Perkongsian"
                    {{ isset($application->ownership_category) && $application->ownership_category == 'Perkongsian' ? 'selected' : '' }}>
                    Perkongsian</option>
                <option value="Syarikat Sendirian Berhad (Sdn Bhd)"
                    {{ isset($application->ownership_category) && $application->ownership_category == 'Syarikat Sendirian Berhad (Sdn Bhd)' ? 'selected' : '' }}>
                    Syarikat Sendirian Berhad (Sdn Bhd)</option>
                <option value="Koperasi"
                    {{ isset($application->ownership_category) && $application->ownership_category == 'Koperasi' ? 'selected' : '' }}>
                    Koperasi</option>
                <option value="Persatuan"
                    {{ isset($application->ownership_category) && $application->ownership_category == 'Persatuan' ? 'selected' : '' }}>
                    Persatuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Status Bumiputera <span class="text-danger">*</span></label>
            <div style="display: flex; gap: 1rem;">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_bumiputera" id="is_bumiputera_true"
                        value="1"
                        {{ isset($application->is_bumiputera) && $application->is_bumiputera ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_bumiputera_true">Ya</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_bumiputera" id="is_bumiputera_false"
                        value="0"
                        {{ isset($application->is_bumiputera) && !$application->is_bumiputera ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_bumiputera_false">Tidak</label>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const registeredAddress = document.getElementById("registered_address");
        const registeredPostcode = document.getElementById("postcode");
        const registeredDistrict = document.getElementById("district");
        const registeredState = document.getElementById("city");

        const businessAddress = document.getElementById("business_address");
        const businessPostcode = document.getElementById("business_postcode");
        const businessDistrict = document.getElementById("business_district");
        const businessState = document.getElementById("business_city");

        const radioYes = document.getElementById("is_business_address_same_true");
        const radioNo = document.getElementById("is_business_address_same_false");

        function syncBusiness() {
            businessAddress.value = registeredAddress.value;
            businessPostcode.value = registeredPostcode.value;
            
            // For dropdowns, we need to set the selected value
            if (registeredDistrict.value) {
                businessDistrict.value = registeredDistrict.value;
            }
            if (registeredState.value) {
                businessState.value = registeredState.value;
            }
        }

        function toggleBusinessFields(enable) {
            if (enable) {
                // Sync the values first
                syncBusiness();
                // Then make fields readonly/disabled but keep the synced values
                businessAddress.readOnly = true;
                businessPostcode.readOnly = true;

                
                // Add visual indication that fields are synced
                businessAddress.style.backgroundColor = '#f8f9fa';
                businessPostcode.style.backgroundColor = '#f8f9fa';
                businessDistrict.style.backgroundColor = '#f8f9fa';
                businessState.style.backgroundColor = '#f8f9fa';
            } else {
                // Clear the fields
                businessAddress.value = "";
                businessPostcode.value = "";
                businessDistrict.value = "";
                businessState.value = "";
                
                // Enable fields
                businessAddress.readOnly = false;
                businessPostcode.readOnly = false;
                businessDistrict.disabled = false;
                businessState.disabled = false;
                
                // Remove visual indication
                businessAddress.style.backgroundColor = '';
                businessPostcode.style.backgroundColor = '';
                businessDistrict.style.backgroundColor = '';
                businessState.style.backgroundColor = '';
            }
        }

        radioYes.addEventListener("change", function() {
            if (this.checked) {
                toggleBusinessFields(true);
            }
        });

        radioNo.addEventListener("change", function() {
            if (this.checked) {
                toggleBusinessFields(false);
            }
        });

        // Listen for changes in registered address fields to sync business address
        [registeredAddress, registeredPostcode, registeredDistrict, registeredState].forEach(el => {
            el.addEventListener("input", () => {
                if (radioYes.checked) syncBusiness();
            });
            el.addEventListener("change", () => {
                if (radioYes.checked) syncBusiness();
            });
        });

        // Initialize the state based on current radio selection
        if (radioYes.checked) {
            toggleBusinessFields(true);
        } else if (radioNo.checked) {
            toggleBusinessFields(false);
        }
    });
</script>
{{-- Sijil Pendaftaran Syarikat --}}
<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Sijil Pendaftaran Perniagaan/Syarikat</h6>
</div>

<div class="mb-3">
    <label class="form-label">No. Pendaftaran Perniagaan/Syarikat</label><span class="text-danger">*</span>
    <input type="text" name="company_reg_no" class="form-control" required
        value="{{ $application->company_reg_no ?? '' }}">
    <div class="invalid-feedback"></div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="company_reg_date" class="form-label">Tarikh Pendaftaran Syarikat</label><span
                class="text-danger">*</span>
            <input type="date" id="company_reg_date" name="company_reg_date" class="form-control" required
                value="{{ isset($application->company_reg_date) ? \Carbon\Carbon::parse($application->company_reg_date)->format('Y-m-d') : '' }}">
            <div class="invalid-feedback"></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="company_expiry_date" class="form-label">Tarikh Luput Pendaftaran</label><span
                class="text-danger">*</span>
            <input type="date" id="company_expiry_date" name="company_expiry_date" class="form-control" required
                value="{{ isset($application->company_expiry_date) ? \Carbon\Carbon::parse($application->company_expiry_date)->format('Y-m-d') : '' }}">
            <div class="invalid-feedback"></div>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Jenis Perniagaan Yang Dijalankan</label><span class="text-danger">*</span>
    <input type="text" name="jenis_perniagaan" class="form-control" required
        value="{{ $application->business_type ?? '' }}">
    <div class="invalid-feedback"></div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="paid_modal" class="form-label">Modal Berbayar (RM)</label><span class="text-danger">*</span>
            <input type="number" name="paid_modal" class="form-control" required
                value="{{ $application->paid_modal ?? '' }}">
            <div class="invalid-feedback"></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="accepted_modal" class="form-label">Modal Yang Dibenarkan (RM)</label><span
                class="text-danger">*</span>
            <input type="number" name="accepted_modal" class="form-control" required
                value="{{ $application->accepted_modal ?? '' }}">
            <div class="invalid-feedback"></div>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status Perniagaan <span class="text-danger">*</span></label>
    <div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="company_status" id="company_status_true"
                value="1"
                {{ isset($application->company_status) && $application->company_status ? 'checked' : '' }} required>
            <label class="form-check-label" for="company_status_true">Aktif</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="company_status" id="company_status_false"
                value="0"
                {{ isset($application->company_status) && !$application->company_status ? 'checked' : '' }}>
            <label class="form-check-label" for="company_status_false">Tidak Aktif</label>
        </div>
    </div>
    <div class="invalid-feedback"></div>
</div>

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Aset Syarikat
</h6>

<table class="table table-bordered" id="asetSyarikatTable">
    <thead>
        <tr>
            <th>Bil</th>
            <th>Tahun <span class="text-danger">*</span></th>
            <th>Jenis Aset</th>
            <th>Jumlah Aset Syarikat (RM) <span class="text-danger">*</span></th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>
        @php
            $assets = isset($application->assets) && $application->assets->count() > 0 ? $application->assets : [null];
        @endphp
        @foreach ($assets as $index => $asset)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><input type="number" name="aset_tahun[]" class="form-control" value="{{ $asset->year ?? '' }}"
                        required></td>
                <td><input type="text" name="aset_jenis[]" class="form-control"
                        value="{{ $asset->asset_type ?? '' }}"></td>
                <td><input type="number" name="aset_jumlah[]" class="form-control"
                        value="{{ $asset->asset_amount ?? '' }}" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"
                        onclick="hapusRow(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="text-end mb-3">
    <button type="button" class="btn btn-primary" onclick="tambahAsetRow()"><i class="bi bi-plus"></i>
        Tambah</button>
</div>

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butiran Penyata/Laporan Kewangan Yang Diaudit
</h6>

<table class="table table-bordered" id="penyataKewanganTable">
    <thead>
        <tr>
            <th>Bil</th>
            <th>Tahun <span class="text-danger">*</span></th>
            <th>Penyata Untung/Rugi Kewangan Yang Diaudit (RM) <span class="text-danger">*</span></th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>
        @php
            $statements =
                isset($application->financialStatements) && count($application->financialStatements) > 0
                    ? $application->financialStatements
                    : [null];
        @endphp
        @foreach ($statements as $index => $statement)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><input type="number" name="penyata_tahun[]" class="form-control"
                        value="{{ $statement['year'] ?? '' }}" required></td>
                <td><input type="number" name="penyata_untung_rugi[]" class="form-control"
                        value="{{ $statement['profit_loss_amount'] ?? '' }}" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"
                        onclick="hapusRow(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="text-end mb-3">
    <button type="button" class="btn btn-primary" onclick="tambahPenyataRow()"><i class="bi bi-plus"></i>
        Tambah</button>
</div>

<script>
    function tambahAsetRow() {
        const table = document.getElementById("asetSyarikatTable").getElementsByTagName('tbody')[0];
        const rowCount = table.rows.length + 1;
        const row = table.insertRow();
        row.innerHTML = `
            <td>${rowCount}</td>
            <td><input type="number" name="aset_tahun[]" class="form-control" required></td>
            <td><input type="text" name="aset_jenis[]" class="form-control"></td>
            <td><input type="number" name="aset_jumlah[]" class="form-control" required></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">
                <i class="bi bi-trash"></i>
            </button></td>
        `;
    }

    function tambahPenyataRow() {
        const table = document.getElementById("penyataKewanganTable").getElementsByTagName('tbody')[0];
        const rowCount = table.rows.length + 1;
        const row = table.insertRow();
        row.innerHTML = `
            <td>${rowCount}</td>
            <td><input type="number" name="penyata_tahun[]" class="form-control" required></td>
            <td><input type="number" name="penyata_untung_rugi[]" class="form-control" required></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">
                <i class="bi bi-trash"></i>
            </button></td>
        `;
    }

    function hapusRow(button) {
        const table = button.closest('table').getElementsByTagName('tbody')[0];
        if (table.rows.length <= 1) {
            alert("Sekurang-kurangnya mesti ada 1 baris.");
            return;
        }
        const row = button.closest('tr');
        row.remove();
        Array.from(table.rows).forEach((r, index) => {
            r.cells[0].innerText = index + 1;
        });
    }
</script>

{{-- Senarai Pemegang Saham --}}
<div class="mb-4">
    <label class="form-label">Senarai Pemegang Saham<span class="text-danger">*</span></label>
    <div class="table-responsive">
        <table class="table table-bordered" id="shareholderTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 20%;">Nama Pemegang Saham <span class="text-danger">*</span></th>
                    <th style="width: 15%;">No. Kad Pengenalan/No. Passport <span class="text-danger">*</span></th>
                    <th style="width: 15%;">Status Warganegara <span class="text-danger">*</span></th>
                    <th style="width: 15%;">Nilai Pegangan Saham (RM) <span class="text-danger">*</span></th>
                    <th style="width: 15%;">Peratus Pegangan Saham <span class="text-danger">*</span></th>
                    <th style="width: 10%;">Tindakan</th>
                </tr>
            </thead>
            <tbody id="shareholderTableBody">
                @if (isset($application) && optional($application)->shareholders->count())
                    @foreach ($application->shareholders as $index => $shareholder)
                        <tr id="shareholder_row_{{ $index + 1 }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><input type="text" name="shareholder_name[]" class="form-control form-control-sm"
                                    value="{{ $shareholder->name }}" required></td>
                            <td><input type="text" name="shareholder_ic_no[]" class="form-control form-control-sm"
                                    value="{{ $shareholder->ic_no }}" required></td>
                            <td>
                                <select name="shareholder_citizenship_status[]" class="form-control form-control-sm"
                                    required>
                                    <option value="warganegara" {{ $shareholder->is_citizen ? 'selected' : '' }}>
                                        Warganegara</option>
                                    <option value="bukan_warganegara"
                                        {{ !$shareholder->is_citizen ? 'selected' : '' }}>Bukan Warganegara</option>
                                </select>
                            </td>
                            <td><input type="number" name="shareholder_share_value_rm[]"
                                    class="form-control form-control-sm" value="{{ $shareholder->share_value_rm }}"
                                    min="0" step="0.01" required></td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="shareholder_share_percentage_new[]"
                                        class="form-control" value="{{ $shareholder->share_percentage }}"
                                        min="0" max="100" step="0.01" required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm shareholder-remove-row"
                                    onclick="removeRowShareholder({{ $index + 1 }})"
                                    {{ $application->shareholders->count() <= 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr id="shareholder_row_1">
                        <td class="text-center">1</td>
                        <td><input type="text" name="shareholder_name[]" class="form-control form-control-sm"
                                required></td>
                        <td><input type="text" name="shareholder_ic_no[]" class="form-control form-control-sm"
                                required></td>
                        <td>
                            <select name="shareholder_citizenship_status[]" class="form-control form-control-sm"
                                required>
                                <option value="" disabled selected>Sila Pilih</option>
                                <option value="warganegara">Warganegara</option>
                                <option value="bukan_warganegara">Bukan Warganegara</option>
                            </select>
                        </td>
                        <td><input type="number" name="shareholder_share_value_rm[]"
                                class="form-control form-control-sm" min="0" step="0.01" required></td>
                        <td>
                            <div class="input-group input-group-sm">
                                <input type="number" name="shareholder_share_percentage_new[]" class="form-control"
                                    min="0" max="100" step="0.01" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm shareholder-remove-row"
                                onclick="removeRowShareholder(1)" disabled>
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="text-end mb-3 mt-3">
        <button type="button" class="btn btn-primary btn-sm" id="addRowBtnShareholder"
            onclick="addRowShareholder()">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Senarai Pengarah Syarikat <span class="text-danger">*</span></label>
    <div class="table-responsive">
        <table class="table table-bordered" id="directorTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 25%;">Nama Pengarah <span class="text-danger">*</span></th>
                    <th style="width: 20%;">No. Kad Pengenalan/Passport <span class="text-danger">*</span></th>
                    <th style="width: 10%;">Tindakan</th>
                </tr>
            </thead>
            <tbody id="directorTableBody">
                @if (isset($application) && $application->directors && $application->directors->count() > 0)
                    @foreach ($application->directors as $index => $director)
                        <tr id="director_row_{{ $index + 1 }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><input type="text" name="director_name[]" class="form-control form-control-sm"
                                    value="{{ $director->name }}" required></td>
                            <td><input type="text" name="director_ic_no[]" class="form-control form-control-sm"
                                    value="{{ $director->ic_no }}" required></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="removeRowDirector({{ $index + 1 }})"
                                    {{ $application->directors->count() <= 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr id="director_row_1">
                        <td class="text-center">1</td>
                        <td><input type="text" name="director_name[]" class="form-control form-control-sm"
                                required></td>
                        <td><input type="text" name="director_ic_no[]" class="form-control form-control-sm"
                                required></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRowDirector(1)"
                                disabled>
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="text-end mb-3 mt-3">
        <button type="button" class="btn btn-primary btn-sm" onclick="addRowDirector()">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Senarai Pemunya Benefisial</label>
    <div class="table-responsive">
        <table class="table table-bordered" id="beneficialTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 25%;">Nama Pemunya Benefisial</th>
                    <th style="width: 20%;">No. Kad Pengenalan/Passport</th>
                    <th style="width: 10%;">Tindakan</th>
                </tr>
            </thead>
            <tbody id="beneficialTableBody">
                @if (isset($application) && $application->beneficialOwners && $application->beneficialOwners->count() > 0)
                    @foreach ($application->beneficialOwners as $index => $owner)
                        <tr id="beneficial_row_{{ $index + 1 }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><input type="text" name="beneficial_name[]" class="form-control form-control-sm"
                                    value="{{ $owner->name }}"></td>
                            <td><input type="text" name="beneficial_ic_no[]" class="form-control form-control-sm"
                                    value="{{ $owner->ic_no }}"></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="removeRowBeneficial({{ $index + 1 }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr id="beneficial_row_1">
                        <td class="text-center">1</td>
                        <td><input type="text" name="beneficial_name[]" class="form-control form-control-sm"></td>
                        <td><input type="text" name="beneficial_ic_no[]" class="form-control form-control-sm">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRowBeneficial(1)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="text-end mb-3 mt-3">
        <button type="button" class="btn btn-primary btn-sm" onclick="addRowBeneficial()">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>
</div>

<script>
    let shareholderRowCount = {{ isset($application) ? $application->shareholders->count() : 1 }};
    let directorRowCount = {{ isset($application) ? $application->directors->count() : 1 }};
    let beneficialRowCount = {{ isset($application) ? $application->beneficialOwners->count() : 1 }};

    function addRowShareholder() {
        shareholderRowCount++;
        const tableBody = document.getElementById('shareholderTableBody');
        const newRow = document.createElement('tr');
        newRow.id = `shareholder_row_${shareholderRowCount}`;
        newRow.innerHTML =
            `<td class="text-center">${shareholderRowCount}</td>
<td><input type="text" name="shareholder_name[]" class="form-control form-control-sm" required></td>
<td><input type="text" name="shareholder_ic_no[]" class="form-control form-control-sm" required></td>
<td><select name="shareholder_citizenship_status[]" class="form-control form-control-sm" required><option value="" disabled selected>Sila Pilih</option><option value="warganegara">Warganegara</option><option value="bukan_warganegara">Bukan Warganegara</option></select></td>
<td><input type="number" name="shareholder_share_value_rm[]" class="form-control form-control-sm" min="0" step="0.01" required></td>
<td><div class="input-group input-group-sm"><input type="number" name="shareholder_share_percentage_new[]" class="form-control" min="0" max="100" step="0.01" required><span class="input-group-text">%</span></div></td>
<td class="text-center"><button type="button" class="btn btn-danger btn-sm shareholder-remove-row" onclick="removeRowShareholder(${shareholderRowCount})"><i class="fas fa-trash"></i></button></td>`;
        tableBody.appendChild(newRow);
        updateRemoveButtonsShareholder();
    }

    function removeRowShareholder(rowId) {
        const row = document.getElementById(`shareholder_row_${rowId}`);
        if (row) {
            row.remove();
            updateRowNumbersShareholder();
            updateRemoveButtonsShareholder();
        }
    }

    function updateRowNumbersShareholder() {
        const rows = document.querySelectorAll('#shareholderTableBody tr');
        rows.forEach((row, index) => row.querySelector('td:first-child').textContent = index + 1);
    }

    function updateRemoveButtonsShareholder() {
        const buttons = document.querySelectorAll('.shareholder-remove-row');
        const total = document.querySelectorAll('#shareholderTableBody tr').length;
        buttons.forEach(btn => btn.disabled = total <= 1);
    }

    function addRowDirector() {
        directorRowCount++;
        const tableBody = document.getElementById('directorTableBody');
        const newRow = document.createElement('tr');
        newRow.id = `director_row_${directorRowCount}`;
        newRow.innerHTML =
            `<td class="text-center">${directorRowCount}</td>
<td><input type="text" name="director_name[]" class="form-control form-control-sm" required></td>
<td><input type="text" name="director_ic_no[]" class="form-control form-control-sm" required></td>
<td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeRowDirector(${directorRowCount})"><i class="fas fa-trash"></i></button></td>`;
        tableBody.appendChild(newRow);
        updateDirectorRemoveButtons();
    }

    function removeRowDirector(rowId) {
        const row = document.getElementById(`director_row_${rowId}`);
        if (row) {
            row.remove();
            updateDirectorRowNumbers();
            updateDirectorRemoveButtons();
        }
    }

    function updateDirectorRowNumbers() {
        const rows = document.querySelectorAll('#directorTableBody tr');
        rows.forEach((row, index) => row.querySelector('td:first-child').textContent = index + 1);
    }

    function updateDirectorRemoveButtons() {
        const buttons = document.querySelectorAll('#directorTableBody .btn-danger');
        const total = document.querySelectorAll('#directorTableBody tr').length;
        buttons.forEach(btn => btn.disabled = total <= 1);
    }

    function addRowBeneficial() {
        beneficialRowCount++;
        const tableBody = document.getElementById('beneficialTableBody');
        const newRow = document.createElement('tr');
        newRow.id = `beneficial_row_${beneficialRowCount}`;
        newRow.innerHTML =
            `<td class="text-center">${beneficialRowCount}</td>
<td><input type="text" name="beneficial_name[]" class="form-control form-control-sm"></td>
<td><input type="text" name="beneficial_ic_no[]" class="form-control form-control-sm"></td>
<td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeRowBeneficial(${beneficialRowCount})"><i class="fas fa-trash"></i></button></td>`;
        tableBody.appendChild(newRow);
        updateBeneficialRemoveButtons();
    }

    function removeRowBeneficial(rowId) {
        const row = document.getElementById(`beneficial_row_${rowId}`);
        if (row) {
            row.remove();
            updateBeneficialRowNumbers();
            updateBeneficialRemoveButtons();
        }
    }

    function updateBeneficialRowNumbers() {
        const rows = document.querySelectorAll('#beneficialTableBody tr');
        rows.forEach((row, index) => row.querySelector('td:first-child').textContent = index + 1);
    }

    function updateBeneficialRemoveButtons() {
        const buttons = document.querySelectorAll('#beneficialTableBody .btn-danger');
        const total = document.querySelectorAll('#beneficialTableBody tr').length;
        buttons.forEach(btn => btn.disabled = total <= 0);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const percentages = document.querySelectorAll(
                    'input[name="shareholder_share_percentage_new[]"]');
                let total = 0;
                percentages.forEach(input => total += parseFloat(input.value || 0));
                if (Math.abs(total - 100) > 0.01) {
                    e.preventDefault();
                    alert('Jumlah peratus saham mestilah 100%. Jumlah semasa: ' + total.toFixed(2) +
                        '%');
                    return false;
                }
            });
        }
    });
</script>


<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Penglibatan Dalam Industri Perikanan Sedia Ada </h6>
</div>
<div class="mb-3">
    <label class="form-label">Pernah Terlibat dalam Industri Perikanan? <span class="text-danger">*</span></label>
    <div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_involve_in_industries"
                id="is_involve_in_industries_true" value="1" required
                {{ isset($application) && $application->is_involve_in_industries ? 'checked' : '' }}>
            <label class="form-check-label" for="is_involve_in_industries_true">Ya</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_involve_in_industries"
                id="is_involve_in_industries_false" value="0"
                {{ isset($application) && !$application->is_involve_in_industries ? 'checked' : '' }}>
            <label class="form-check-label" for="is_involve_in_industries_false">Tidak</label>
        </div>
    </div>
    <div class="invalid-feedback"></div>
</div>
@php
    $application = $application ?? null;
    $industries = optional($application)->involved_industries ?? [];
@endphp

<div id="additional-info"
    style="{{ optional($application)->is_involve_in_industries ? 'display:block;' : 'display:none;' }}">
    <div class="mb-3">
        <label class="form-label">Bilangan Vesel Berdaftar</label>
        <table class="table table-bordered" id="vessel-table">
            <thead>
                <tr>
                    <th>Bil</th>
                    <th>No. Pendaftaran Vesel</th>
                    <th>Zon</th>
                    <th class="text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach (optional($application)->registeredVessels ?? [] as $index => $vessel)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><input type="text" name="vessel_no[]" class="form-control"
                                value="{{ $vessel->vessel_reg_no }}"></td>
                        <td><input type="text" name="vessel_zone[]" class="form-control"
                                value="{{ $vessel->zone }}"></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm remove-row"><i
                                    class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-end mb-3 mt-3">
            <button type="button" class="btn btn-primary btn-sm" id="add-row"><i class="fas fa-plus"></i>
                Tambah</button>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Industri Huluan/Hiliran Perikanan <span class="text-danger">*</span></label>
        <div class="row">
            <div class="col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_pemprosesan" value="Pemprosesan"
                        {{ in_array('Pemprosesan', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_pemprosesan">Pemprosesan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_limbungan" value="Limbungan"
                        {{ in_array('Limbungan', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_limbungan">Limbungan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_kilang_ais" value="Kilang Ais"
                        {{ in_array('Kilang Ais', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_kilang_ais">Kilang Ais</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_bilik_sejuk" value="Bilik Sejuk"
                        {{ in_array('Bilik Sejuk', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_bilik_sejuk">Bilik Sejuk</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_pemborong" value="Pemborong Perikanan"
                        {{ in_array('Pemborong Perikanan', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_pemborong">Pemborong Perikanan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]"
                        id="industry_peruncitan" value="Peruncitan Perikanan"
                        {{ in_array('Peruncitan Perikanan', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_peruncitan">Peruncitan Perikanan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="involved_industries[]" id="industry_lain"
                        value="Lain-lain" {{ in_array('Lain-lain', $industries) ? 'checked' : '' }}>
                    <label class="form-check-label" for="industry_lain">Lain-lain</label>
                </div>
                <div class="mb-2" id="lain-lain-textbox"
                    style="{{ in_array('Lain-lain', $industries) ? 'display:block;' : 'display:none;' }}">
                    <label class="form-label">Nyatakan</label>
                    <input type="text" name="industry_other" class="form-control">
                </div>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>
</div>

<script>
    const yesRadio = document.getElementById('is_involve_in_industries_true');
    const noRadio = document.getElementById('is_involve_in_industries_false');
    const additionalInfo = document.getElementById('additional-info');
    const checkboxes = additionalInfo.querySelectorAll('input[type="checkbox"]');
    const lainCheckbox = document.getElementById('industry_lain');
    const lainTextbox = document.getElementById('lain-lain-textbox');

    function toggleAdditionalInfo() {
        if (yesRadio.checked) {
            additionalInfo.style.display = 'block';
            additionalInfo.querySelectorAll('input').forEach(input => {
                if (input.type !== 'radio' && input.type !== 'checkbox') input.required = true;
            });
        } else {
            additionalInfo.style.display = 'none';
            additionalInfo.querySelectorAll('input').forEach(input => {
                if (input.type !== 'radio' && input.type !== 'checkbox') input.required = false;
            });
        }
        validateCheckboxes();
    }

    function validateCheckboxes() {
        const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
        checkboxes.forEach(cb => cb.required = yesRadio.checked && !anyChecked);
    }
    yesRadio.addEventListener('change', toggleAdditionalInfo);
    noRadio.addEventListener('change', toggleAdditionalInfo);
    checkboxes.forEach(cb => cb.addEventListener('change', validateCheckboxes));
    toggleAdditionalInfo();
    validateCheckboxes();
    const addRowBtn = document.getElementById('add-row');
    const vesselTableBody = document.querySelector('#vessel-table tbody');
    addRowBtn.addEventListener('click', () => {
        const rowCount = vesselTableBody.rows.length + 1;
        const newRow = document.createElement('tr');
        newRow.innerHTML =
            `<td>${rowCount}</td> <td><input type="text" name="vessel_no[]" class="form-control"></td> <td><input type="text" name="vessel_zone[]" class="form-control"></td> <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>`;
        vesselTableBody.appendChild(newRow);
        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        vesselTableBody.querySelectorAll('.remove-row').forEach(btn => {
            btn.onclick = function() {
                this.closest('tr').remove();
                Array.from(vesselTableBody.rows).forEach((row, index) => {
                    row.cells[0].textContent = index + 1;
                });
            }
        });
    }
    updateRemoveButtons();
    lainCheckbox.addEventListener('change', () => {
        lainTextbox.style.display = lainCheckbox.checked ? 'block' : 'none';
        if (!lainCheckbox.checked) lainTextbox.querySelector('input').value = '';
    });
</script>

{{-- Butiran Kewangan --}}
<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Butiran Kewangan
    </h6>
</div>

<div class="row">
    <div class="col-md-12">
        <div id="bank-tables-container">
            @if (isset($application) && $application->banks)
                @foreach ($application->banks as $bankIndex => $bank)
                    <div class="bank-table mb-4">
                        <div class="mb-3 bank-field">
                            <label class="form-label">Nama Bank <span class="text-danger">*</span></label>
                            <input type="text" name="bank_name[]" class="form-control" required
                                value="{{ $bank->bank_name }}">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label class="form-label">Penyata Akaun Semasa - 3 Bulan (RM) <span
                                class="text-danger">*</span></label>
                        <table class="table table-bordered account-table">
                            <thead>
                                <tr>
                                    <th>Bil</th>
                                    <th>Bulan <span class="text-danger">*</span></th>
                                    <th>Debit (RM) <span class="text-danger">*</span></th>
                                    <th>Credit (RM) <span class="text-danger">*</span></th>
                                    <th>Penutup Baki (RM) <span class="text-danger">*</span></th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($bank->statements)
                                    @foreach ($bank->statements as $statementIndex => $statement)
                                        <tr>
                                            <td>{{ $statementIndex + 1 }}</td>
                                            <td>
                                                <select name="month[{{ $bankIndex }}][]"
                                                    class="form-control month-select" required>
                                                    <option value="" disabled
                                                        {{ $statement->month == '' ? 'selected' : '' }}>Pilih Bulan
                                                    </option>
                                                    @foreach (['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'] as $month)
                                                        <option value="{{ $month }}"
                                                            {{ $statement->month == $month ? 'selected' : '' }}>
                                                            {{ $month }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="number" name="debit[{{ $bankIndex }}][]"
                                                    class="form-control" value="{{ $statement->debit }}"></td>
                                            <td><input type="number" name="credit[{{ $bankIndex }}][]"
                                                    class="form-control" value="{{ $statement->credit }}"></td>
                                            <td><input type="number" name="closing_balance[{{ $bankIndex }}][]"
                                                    class="form-control" required
                                                    value="{{ $statement->closing_balance }}"></td>
                                            <td></td>
                                        </tr>
                                    @endforeach
                                @endif
                                @for ($i = isset($bank) && $bank->statements ? count($bank->statements) : 0; $i < 3; $i++)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <select name="month[{{ $bankIndex }}][]"
                                                class="form-control month-select" required>
                                                <option value="" disabled selected>Pilih Bulan</option>
                                                @foreach (['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'] as $month)
                                                    <option>{{ $month }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="debit[{{ $bankIndex }}][]"
                                                class="form-control" required></td>
                                        <td><input type="number" name="credit[{{ $bankIndex }}][]"
                                                class="form-control" required></td>
                                        <td><input type="number" name="closing_balance[{{ $bankIndex }}][]"
                                                class="form-control" required></td>
                                        <td></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-secondary btn-sm add-row-btn">Tambah Baris</button>
                        @if ($bankIndex > 0)
                            <button type="button" class="btn btn-danger btn-sm remove-bank-btn">Hapus Bank</button>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>

        <button type="button" id="add-bank-btn" class="btn btn-primary btn-sm mt-2">
            <i class="fas fa-plus"></i> Tambah Bank
        </button>

        <div class="mb-3 mt-3">
            <label class="form-label">Rekod Transaksi Bulanan <span class="text-danger">*</span></label>
            <div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="transaction_status"
                        id="transaction_status_true" value="1"
                        {{ isset($application) && $application->txn_status ? 'checked' : '' }} required>
                    <label class="form-check-label" for="transaction_status_true">Aktif</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="transaction_status"
                        id="transaction_status_false" value="0"
                        {{ isset($application) && !$application->txn_status ? 'checked' : '' }}>
                    <label class="form-check-label" for="transaction_status_false">Tidak Aktif</label>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bankTablesContainer = document.getElementById('bank-tables-container');
        const addBankBtn = document.getElementById('add-bank-btn');

        addBankBtn.addEventListener('click', function() {
            const bankCount = bankTablesContainer.getElementsByClassName('bank-table').length;
            const newBankDiv = document.createElement('div');
            newBankDiv.classList.add('bank-table', 'mb-4');
            newBankDiv.innerHTML = `
<div class="mb-3 bank-field">
<label class="form-label">Nama Bank <span class="text-danger">*</span></label>
<input type="text" name="bank_name[]" class="form-control" required>
<div class="invalid-feedback"></div>
</div>
<label class="form-label">Penyata Akaun Semasa - 3 Bulan (RM) <span class="text-danger">*</span></label>
<table class="table table-bordered account-table">
<thead>
<tr>
<th>Bil</th>
<th>Bulan <span class="text-danger">*</span></th>
<th>Debit (RM) <span class="text-danger">*</span></th>
<th>Credit (RM) <span class="text-danger">*</span></th>
<th>Penutup Baki (RM) <span class="text-danger">*</span></th>
<th>Tindakan</th>
</tr>
</thead>
<tbody>
${[1,2,3].map(i => `
<tr>
<td>${i}</td>
<td>
<select name="month[${bankCount}][]" class="form-control month-select" required>
<option value="" disabled selected>Pilih Bulan</option>
<option>Januari</option>
<option>Februari</option>
<option>Mac</option>
<option>April</option>
<option>Mei</option>
<option>Jun</option>
<option>Julai</option>
<option>Ogos</option>
<option>September</option>
<option>Oktober</option>
<option>November</option>
<option>Disember</option>
</select>
</td>
<td><input type="number" name="debit[${bankCount}][]" class="form-control" required></td>
<td><input type="number" name="credit[${bankCount}][]" class="form-control" required></td>
<td><input type="number" name="closing_balance[${bankCount}][]" class="form-control" required></td>
<td></td>
</tr>`).join('')}
</tbody>
</table>
<button type="button" class="btn btn-secondary btn-sm add-row-btn">Tambah Baris</button>
<button type="button" class="btn btn-danger btn-sm remove-bank-btn">Hapus Bank</button>
`;
            bankTablesContainer.appendChild(newBankDiv);
            attachAddRow(newBankDiv);
            attachRemoveBank(newBankDiv);
        });

        function attachAddRow(container) {
            const addRowBtn = container.querySelector('.add-row-btn');
            const tableBody = container.querySelector('tbody');
            addRowBtn.addEventListener('click', function() {
                const bankIndex = Array.from(bankTablesContainer.getElementsByClassName('bank-table'))
                    .indexOf(container);
                const rowCount = tableBody.rows.length + 1;
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
<td>${rowCount}</td>
<td>
<select name="month[${bankIndex}][]" class="form-control month-select" required>
<option value="" disabled selected>Pilih Bulan</option>
<option>Januari</option>
<option>Februari</option>
<option>Mac</option>
<option>April</option>
<option>Mei</option>
<option>Jun</option>
<option>Julai</option>
<option>Ogos</option>
<option>September</option>
<option>Oktober</option>
<option>November</option>
<option>Disember</option>
</select>
</td>
<td><input type="number" name="debit[${bankIndex}][]" class="form-control" required></td>
<td><input type="number" name="credit[${bankIndex}][]" class="form-control" required></td>
<td><input type="number" name="closing_balance[${bankIndex}][]" class="form-control" required></td>
<td><button type="button" class="btn btn-danger btn-sm remove-row-btn">Hapus</button></td>
`;
                tableBody.appendChild(newRow);
                attachRemoveRow(newRow, container);
            });
        }

        function attachRemoveBank(container) {
            const removeBtn = container.querySelector('.remove-bank-btn');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    const bankIndex = Array.from(bankTablesContainer.getElementsByClassName(
                        'bank-table')).indexOf(container);
                    if (bankIndex > 0) container.remove();
                    else alert("Bank pertama tidak boleh dihapus!");
                });
            }
        }

        function attachRemoveRow(row, container) {
            const removeBtn = row.querySelector('.remove-row-btn');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    const rowIndex = Array.from(container.querySelector('tbody').rows).indexOf(row) + 1;
                    if (rowIndex > 3) row.remove();
                    else alert("Hanya baris ke-4 ke atas boleh dihapus!");
                });
            }
        }

        document.querySelectorAll('.bank-table').forEach(attachAddRow);
        document.querySelectorAll('.bank-table').forEach(container => {
            container.querySelectorAll('tr').forEach(row => attachRemoveRow(row, container));
            attachRemoveBank(container);
        });
    });
</script>
