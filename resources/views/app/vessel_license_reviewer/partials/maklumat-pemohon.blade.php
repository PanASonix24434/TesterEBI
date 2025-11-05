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
            <input type="text" name="applicant_name" class="form-control" readonly
                value="{{ $application->vessel_owner_name ?? '' }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">No Kad Pengenalan</label><span class="text-danger">*</span>
            <input type="text" name="applicant_ic" class="form-control" readonly
                value="{{ Helper::getUsersIcById($application->user_id) ?? '' }}">
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Nama Syarikat</label><span class="text-danger">*</span>
    <input type="text" name="company_name" class="form-control" readonly
        value="{{ $application->vessel_company_name ?? '' }}">
</div>

<div class="mb-3">
    <label for="registered_address" class="form-label">Alamat Berdaftar</label><span class="text-danger">*</span>
    <textarea id="registered_address" name="registered_address" class="form-control" rows="5" readonly>{{ $application->current_address ?? '' }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="postcode" class="form-label">Poskod</label><span class="text-danger">*</span>
            <input type="text" id="postcode" name="postcode" class="form-control" readonly
                value="{{ $application->postcode ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="district" class="form-label">Daerah</label><span class="text-danger">*</span>
            <select id="district" name="district" class="form-control" disabled>
                <option value="" disabled selected>Sila Pilih Daerah</option>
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
            <select id="city" name="city" class="form-control" disabled>
                <option value="" disabled selected>Sila Pilih Negeri</option>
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
    <label class="form-label d-block">Adakah alamat perniagaan sama dengan alamat berdaftar?</label><span
        class="text-danger">*</span>
    <div style="display: flex; gap: 1rem; margin-top: 0.5rem;">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_business_address_same"
                id="is_business_address_same_true" value="1" readonly
                {{ isset($application->is_address_same) && $application->is_address_same == 1 ? 'checked' : '' }}>
            <label class="form-check-label" for="is_business_address_same_true">Ya</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_business_address_same"
                id="is_business_address_same_false" value="0" readonly
                {{ isset($application->is_address_same) && $application->is_address_same == 0 ? 'checked' : '' }}>
            <label class="form-check-label" for="is_business_address_same_false">Tidak</label>
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="business_address" class="form-label">Alamat Perniagaan</label><span class="text-danger">*</span>
    <textarea id="business_address" name="business_address" class="form-control" rows="5" readonly>{{ $application->company_address ?? '' }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="business_postcode" class="form-label">Poskod</label><span class="text-danger">*</span>
            <input type="text" id="business_postcode" name="business_postcode" class="form-control" readonly
                value="{{ $application->company_postcode ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="business_district" class="form-label">Daerah</label><span class="text-danger">*</span>
            <select id="business_district" name="business_district" class="form-control" disabled>
                <option value="" disabled selected>Sila Pilih Daerah</option>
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
            <select id="business_city" name="business_city" class="form-control" disabled>
                <option value="" disabled selected>Sila Pilih Negeri</option>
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
            <input type="text" id="mobile_no" name="mobile_no" class="form-control" readonly
                value="{{ $application->mobile_no ?? '' }}">
        </div>

        <div class="mb-2">
            <label for="office_no" class="form-label">Nombor Telefon(Pejabat)</label><span
                class="text-danger">*</span>
            <input type="text" id="office_no" name="office_no" class="form-control" readonly
                value="{{ $application->office_no ?? '' }}">
        </div>

        <div class="mb-2">
            <label for="fax_no" class="form-label">Nombor Faks</label>
            <input type="text" id="fax_no" name="fax_no" class="form-control" readonly
                value="{{ $application->fax_no ?? '' }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-2">
            <label for="applicant_email" class="form-label">Alamat Emel (Pemohon)</label><span
                class="text-danger">*</span>
            <input type="text" id="applicant_email" name="applicant_email" class="form-control" readonly
                value="{{ $application->office_email ?? Auth::user()->email }}">
        </div>

        <div class="mb-2">
            <label for="business_email" class="form-label">Alamat Emel (Pejabat)</label>
            <input type="text" id="business_email" name="business_email" class="form-control" readonly
                value="{{ $application->office_email ?? '' }}">
        </div>

        <div class="mb-3">
            <label for="ownership_category" class="form-label">Kategori Perniagaan</label><span
                class="text-danger">*</span>
            <select id="ownership_category" name="ownership_category" class="form-control" disabled>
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
                        value="1" readonly
                        {{ isset($application->is_bumiputera) && $application->is_bumiputera ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_bumiputera_true">Ya</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_bumiputera" id="is_bumiputera_false"
                        value="0" readonly
                        {{ isset($application->is_bumiputera) && !$application->is_bumiputera ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_bumiputera_false">Tidak</label>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Sijil Pendaftaran Syarikat --}}
<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Sijil Pendaftaran Perniagaan/Syarikat
    </h6>
</div>

<div class="mb-3">
    <label class="form-label">No. Pendaftaran Perniagaan/Syarikat</label><span class="text-danger">*</span>
    <input type="text" name="company_reg_no" class="form-control"
        value="{{ $application->company_reg_no ?? '' }}" readonly>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="company_reg_date" class="form-label">Tarikh Pendaftaran Syarikat</label><span
                class="text-danger">*</span>
            <input type="date" id="company_reg_date" name="company_reg_date" class="form-control"
                value="{{ isset($application->company_reg_date) ? \Carbon\Carbon::parse($application->company_reg_date)->format('Y-m-d') : '' }}"
                readonly>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="company_expiry_date" class="form-label">Tarikh Luput Pendaftaran</label><span
                class="text-danger">*</span>
            <input type="date" id="company_expiry_date" name="company_expiry_date" class="form-control"
                value="{{ isset($application->company_expiry_date) ? \Carbon\Carbon::parse($application->company_expiry_date)->format('Y-m-d') : '' }}"
                readonly>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Jenis Perniagaan Yang Dijalankan</label><span class="text-danger">*</span>
    <input type="text" name="jenis_perniagaan" class="form-control"
        value="{{ $application->business_type ?? '' }}" readonly>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="paid_modal" class="form-label">Modal Berbayar (RM)</label><span class="text-danger">*</span>
            <input type="number" name="paid_modal" class="form-control"
                value="{{ $application->paid_modal ?? '' }}" readonly>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="accepted_modal" class="form-label">Modal Yang Dibenarkan (RM)</label><span
                class="text-danger">*</span>
            <input type="number" name="accepted_modal" class="form-control"
                value="{{ $application->accepted_modal ?? '' }}" readonly>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status Perniagaan <span class="text-danger">*</span></label>
    <div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="company_status" id="company_status_true"
                value="1"
                {{ isset($application->company_status) && $application->company_status ? 'checked' : '' }} disabled>
            <label class="form-check-label" for="company_status_true">Aktif</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="company_status" id="company_status_false"
                value="0"
                {{ isset($application->company_status) && !$application->company_status ? 'checked' : '' }} disabled>
            <label class="form-check-label" for="company_status_false">Tidak Aktif</label>
        </div>
    </div>
</div>

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Aset Syarikat
</h6>

<table class="table table-bordered" id="asetSyarikatTable">
    <thead>
        <tr>
            <th>Bil</th>
            <th>Tahun</th>
            <th>Jenis Aset</th>
            <th>Jumlah Aset Syarikat (RM)</th>
        </tr>
    </thead>
    <tbody>
        @if (isset($application->assets) && $application->assets->count() > 0)
            @foreach ($application->assets as $index => $asset)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $asset->year ?? '' }}</td>
                    <td>{{ $asset->asset_type ?? '' }}</td>
                    <td>{{ $asset->asset_amount ?? '' }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butiran Penyata/Laporan Kewangan Yang Diaudit
</h6>

<table class="table table-bordered" id="penyataKewanganTable">
    <thead>
        <tr>
            <th>Bil</th>
            <th>Tahun</th>
            <th>Penyata Untung/Rugi Kewangan Yang Diaudit (RM)</th>
        </tr>
    </thead>
    <tbody>
        @if (isset($application->financialStatements) && count($application->financialStatements) > 0)
            @foreach ($application->financialStatements as $index => $statement)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $statement['year'] ?? '' }}</td>
                    <td>{{ $statement['profit_loss_amount'] ?? '' }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>


{{-- Senarai Pemegang Saham --}}
<div class="mb-4">
    <label class="form-label">Senarai Pemegang Saham<span class="text-danger">*</span></label>
    <div class="table-responsive">
        <table class="table table-bordered" id="shareholderTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 20%;">Nama Pemegang Saham</th>
                    <th style="width: 15%;">No. Kad Pengenalan/No. Passport</th>
                    <th style="width: 15%;">Status Warganegara</th>
                    <th style="width: 15%;">Nilai Pegangan Saham (RM)</th>
                    <th style="width: 15%;">Peratus Pegangan Saham</th>
                </tr>
            </thead>
            <tbody>
                @if ($application->shareholders && $application->shareholders->count() > 0)
                    @foreach ($application->shareholders as $index => $shareholder)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $shareholder->name }}</td>
                            <td>{{ $shareholder->ic_no }}</td>
                            <td>{{ $shareholder->is_citizen ? 'Warganegara' : 'Bukan Warganegara' }}</td>
                            <td>{{ number_format($shareholder->share_value_rm, 2) }}</td>
                            <td>{{ number_format($shareholder->share_percentage, 2) }}%</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Senarai Pengarah Syarikat <span class="text-danger">*</span></label>
    <div class="table-responsive">
        <table class="table table-bordered" id="directorTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 25%;">Nama Pengarah</th>
                    <th style="width: 20%;">No. Kad Pengenalan/Passport</th>
                </tr>
            </thead>
            <tbody>
                @if ($application->directors && $application->directors->count() > 0)
                    @foreach ($application->directors as $index => $director)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $director->name }}</td>
                            <td>{{ $director->ic_no }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Senarai Pemunya Benefisial <span class="text-danger">*</span></label>
    <div class="table-responsive">
        <table class="table table-bordered" id="beneficialTable">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 5%;">No.</th>
                    <th style="width: 25%;">Nama Pemunya Benefisial</th>
                    <th style="width: 20%;">No. Kad Pengenalan/Passport</th>
                </tr>
            </thead>
            <tbody>
                @if ($application->beneficialOwners && $application->beneficialOwners->count() > 0)
                    @foreach ($application->beneficialOwners as $index => $owner)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $owner->name }}</td>
                            <td>{{ $owner->ic_no }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>


{{-- Bilangan Vesel Berdaftar --}}
<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Penglibatan Dalam Industri Perikanan Sedia Ada
    </h6>
</div>

<div class="mb-3">
    <label class="form-label">Pernah Terlibat dalam Industri Perikanan?</label>
    <p>{{ $application->is_involve_in_industries ? 'Ya' : 'Tidak' }}</p>
</div>

@if ($application->is_involve_in_industries)
    <div class="mb-3">
        <label class="form-label">Bilangan Vesel Berdaftar</label>
        <table class="table table-bordered" id="vessel-table">
            <thead>
                <tr>
                    <th>Bil</th>
                    <th>No. Pendaftaran Vesel</th>
                    <th>Zon</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($application->registeredVessels as $index => $vessel)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $vessel->vessel_reg_no }}</td>
                        <td>{{ $vessel->zone }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Industri Huluan/Hiliran Perikanan</label>
        <div class="row">
            @php
                $industries = $application->involved_industries ?? [];
            @endphp
            <div class="col-md-6">
                <ul>
                    @if (in_array('Pemprosesan', $industries))
                        <li>Pemprosesan</li>
                    @endif
                    @if (in_array('Limbungan', $industries))
                        <li>Limbungan</li>
                    @endif
                    @if (in_array('Kilang Ais', $industries))
                        <li>Kilang Ais</li>
                    @endif
                    @if (in_array('Bilik Sejuk', $industries))
                        <li>Bilik Sejuk</li>
                    @endif
                </ul>
            </div>
            <div class="col-md-6">
                <ul>
                    @if (in_array('Pemborong Perikanan', $industries))
                        <li>Pemborong Perikanan</li>
                    @endif
                    @if (in_array('Peruncitan Perikanan', $industries))
                        <li>Peruncitan Perikanan</li>
                    @endif
                    @if (in_array('Lain-lain', $industries))
                        <li>
                            Lain-lain:
                            <input type="text" class="form-control form-control-sm"
                                value="{{ $application->industry_other }}" readonly>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label d-block">Industri Huluan/Hiliran Perikanan</label>
        <div class="row">
            @php
                $industries = $application->involved_industries ?? [];
            @endphp
            <div class="col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Pemprosesan"
                        {{ in_array('Pemprosesan', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Pemprosesan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Limbungan"
                        {{ in_array('Limbungan', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Limbungan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Kilang Ais"
                        {{ in_array('Kilang Ais', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Kilang Ais</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Bilik Sejuk"
                        {{ in_array('Bilik Sejuk', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Bilik Sejuk</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Pemborong Perikanan"
                        {{ in_array('Pemborong Perikanan', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Pemborong Perikanan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Peruncitan Perikanan"
                        {{ in_array('Peruncitan Perikanan', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Peruncitan Perikanan</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" value="Lain-lain"
                        {{ in_array('Lain-lain', $industries) ? 'checked' : '' }} disabled>
                    <label class="form-check-label">Lain-lain</label>
                </div>
                @if (in_array('Lain-lain', $industries))
                    <div class="mb-2">
                        <label class="form-label">Nyatakan</label>
                        <input type="text" class="form-control form-control-sm"
                            value="{{ $application->industry_other }}" readonly>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endif

{{-- Butiran Kewangan --}}
<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Butiran Kewangan
    </h6>
</div>

<div class="row">
    <div class="col-md-12">
        @foreach ($application->banks as $bankIndex => $bank)
            <div class="bank-table mb-4">
                <div class="mb-3 bank-field">
                    <label class="form-label">Nama Bank</label>
                    <p>{{ $bank->bank_name }}</p>
                </div>

                <label class="form-label">Penyata Akaun Semasa - 3 Bulan (RM)</label>
                <table class="table table-bordered account-table">
                    <thead>
                        <tr>
                            <th>Bil</th>
                            <th>Bulan</th>
                            <th>Debit</th>
                            <th>Kredit</th>
                            <th>Penutup Baki (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bank->statements as $statementIndex => $statement)
                            <tr>
                                <td>{{ $statementIndex + 1 }}</td>
                                <td>{{ $statement->month }}</td>
                                <td>{{ $statement->debit }}</td>
                                <td>{{ $statement->credit }}</td>
                                <td>{{ number_format($statement->closing_balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        <div class="mb-3 mt-3">
            <label class="form-label">Rekod Transaksi Bulanan</label>
            <p>{{ $application->txn_status ? 'Aktif' : 'Tidak Aktif' }}</p>
        </div>
    </div>
</div>
