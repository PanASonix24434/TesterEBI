@php
    use App\Http\Controllers\Boat\BoatApplicationController;
    $districts = BoatApplicationController::getCodeMasterData('district');
    $states = BoatApplicationController::getCodeMasterData('state');
    $isDisabled = !empty($viewOnly) && $viewOnly ? 'disabled' : '';
@endphp

<!-- Maklumat Peribadi -->
<h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
<small class="text-muted">Maklumat peribadi pemohon</small>
<hr>

<div class="p-1 border rounded">
    <table class="table table-borderless mb-0">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Nama Pemilik Vesel</td>
                <td>
                    <input type="text" name="owner_name" class="form-control" placeholder="Nama Pemilik Vesel"
                        value="{{ old('owner_name', $application->owner_name ?? '') }}" {{ $isDisabled }} required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No Kad Pengenalan</td>
                <td>
                    <input type="text" name="owner_ic" id="owner_ic" class="form-control"
                        value="{{ old('owner_ic', $application->owner_ic ?? '') }}" {{ $isDisabled }}
                        placeholder="e.g. 900101011234" required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Umur</td>
                <td>
                    <input type="text" name="owner_age" id="owner_age" class="form-control" placeholder="Umur"
                        value="{{ old('owner_age', $application->owner_age ?? '') }}" readonly {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Jantina</td>
                <td>
                    <select name="owner_gender" id="owner_gender" class="form-control" {{ $isDisabled }} required>
                        <option value=""
                            {{ old('owner_gender', $application->owner_gender ?? '') == '' ? 'selected' : '' }}>Pilih
                            Jantina</option>
                        <option value="Lelaki"
                            {{ old('owner_gender', $application->owner_gender ?? '') == 'Lelaki' ? 'selected' : '' }}>
                            Lelaki</option>
                        <option value="Perempuan"
                            {{ old('owner_gender', $application->owner_gender ?? '') == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Agama</td>
                <td>
                    <input type="text" name="religion" class="form-control" placeholder="Agama"
                        value="{{ old('religion', $application->religion ?? '') }}" {{ $isDisabled }} required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Bangsa</td>
                <td>
                    <input type="text" name="race" class="form-control" placeholder="Bangsa"
                        value="{{ old('race', $application->race ?? '') }}" {{ $isDisabled }} required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Status Perkahwinan</td>
                <td>
                    <input type="text" name="marital_status" class="form-control" placeholder="Status Perkahwinan"
                        value="{{ old('marital_status', $application->marital_status ?? '') }}" {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Status OKU</td>
                <td>
                    <select name="is_oku" id="is_oku" class="form-control" {{ $isDisabled }} required>
                        <option value=""
                            {{ old('is_oku', $application->is_oku ?? '') === '' ? 'selected' : '' }}>Pilih Status OKU
                        </option>
                        <option value="1" {{ old('is_oku', $application->is_oku ?? '') == 1 ? 'selected' : '' }}>
                            Ya</option>
                        <option value="0" {{ old('is_oku', $application->is_oku ?? '') == 0 ? 'selected' : '' }}>
                            Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Status Bumiputera</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="is_bumiputera" id="bumi_ya"
                                value="1"
                                {{ old('is_bumiputera', $application->is_bumiputera ?? null) == 1 ? 'checked' : '' }}
                                {{ $isDisabled }} required>
                            <label class="form-check-label" for="bumi_ya">Ya</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="is_bumiputera" id="bumi_tidak"
                                value="0"
                                {{ old('is_bumiputera', $application->is_bumiputera ?? null) == 0 ? 'checked' : '' }}
                                {{ $isDisabled }} required>
                            <label class="form-check-label" for="bumi_tidak">Tidak</label>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<br>

<!-- Maklumat Perhubungan -->
<h5 class="fw-bold mb-0">Maklumat Perhubungan</h5>
<small class="text-muted">Nombor telefon dan maklumat hubungan</small>
<hr>

<div class="p-1 border rounded">
    <table class="table table-borderless mb-0">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">No Telefon Bimbit</td>
                <td>
                    <input type="text" name="owner_phone" class="form-control" placeholder="012-3456789"
                        value="{{ old('owner_phone', $application->owner_phone ?? '') }}" {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No Telefon Pejabat</td>
                <td>
                    <input type="text" name="owner_office_phone" class="form-control" placeholder="03-4567890"
                        value="{{ old('owner_office_phone', $application->owner_office_phone ?? '') }}"
                        {{ $isDisabled }} required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Alamat Emel</td>
                <td>
                    <input type="text" id="owner_email" name="owner_email" class="form-control"
                        value="{{ old('owner_email', $application->owner_email ?? (Auth::user()->email ?? '')) }}"
                        readonly required>
                    <small class="text-danger">Emel ini akan digunakan untuk semua urusan perlesanan. Sila pastikan emel
                        ini sentiasa aktif.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<br>

<!-- Alamat Kediaman -->
<h5 class="fw-bold mb-0">Alamat Kediaman</h5>
<small class="text-muted">Alamat lengkap tempat tinggal</small>
<hr>

<div class="p-1 border rounded">
    <table class="table table-borderless mb-0">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Alamat</td>
                <td>
                    <input type="text" name="owner_addr_1" class="form-control mb-2" placeholder="Alamat Baris 1"
                        value="{{ old('owner_addr_1', $application->owner_addr_1 ?? '') }}" {{ $isDisabled }}
                        required>
                    <input type="text" name="owner_addr_2" class="form-control" placeholder="Alamat Baris 2"
                        value="{{ old('owner_addr_2', $application->owner_addr_2 ?? '') }}" {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Poskod</td>
                <td>
                    <input type="text" name="owner_postcode" class="form-control" placeholder="Poskod"
                        value="{{ old('owner_postcode', $application->owner_postcode ?? '') }}" {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Daerah</td>
                <td>
                    <select id="owner_district" name="owner_district" class="form-control" {{ $isDisabled }}
                        required>
                        <option value="" disabled
                            {{ empty(old('owner_district', $application->owner_district ?? '')) ? 'selected' : '' }}>
                            Sila Pilih Daerah</option>
                        @foreach ($districts as $id => $name)
                            <option value="{{ strtoupper($name) }}"
                                {{ old('owner_district', strtoupper($application->owner_district ?? '')) == strtoupper($name) ? 'selected' : '' }}>
                                {{ strtoupper($name) }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Negeri</td>
                <td>
                    <select id="owner_state" name="owner_state" class="form-control" {{ $isDisabled }} required>
                        <option value="" disabled
                            {{ empty(old('owner_state', $application->owner_state ?? '')) ? 'selected' : '' }}>Sila
                            Pilih Negeri</option>
                        @foreach ($states as $id => $name)
                            <option value="{{ strtoupper($name) }}"
                                {{ old('owner_state', strtoupper($application->owner_state ?? '')) == strtoupper($name) ? 'selected' : '' }}>
                                {{ strtoupper($name) }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<br>

<!-- Alamat Surat-Menyurat -->
<h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
<small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
<hr>

<div class="p-1 border rounded">
    <table class="table table-borderless mb-0">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Alamat Surat-Menyurat</td>
                <td>
                    <input type="text" name="mailing_addr_1" class="form-control mb-2"
                        placeholder="Alamat Baris 1"
                        value="{{ old('mailing_addr_1', $application->mailing_addr_1 ?? '') }}" {{ $isDisabled }}
                        required>
                    <input type="text" name="mailing_addr_2" class="form-control" placeholder="Alamat Baris 2"
                        value="{{ old('mailing_addr_2', $application->mailing_addr_2 ?? '') }}" {{ $isDisabled }}
                        required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Poskod</td>
                <td>
                    <input type="text" name="mailing_postcode" class="form-control" placeholder="Poskod"
                        value="{{ old('mailing_postcode', $application->mailing_postcode ?? '') }}"
                        {{ $isDisabled }} required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Daerah</td>
                <td>
                    <select id="mailing_district" name="mailing_district" class="form-control" {{ $isDisabled }}
                        required>
                        <option value="" disabled
                            {{ empty(old('mailing_district', $application->mailing_district ?? '')) ? 'selected' : '' }}>
                            Sila Pilih Daerah</option>
                        @foreach ($districts as $id => $name)
                            <option value="{{ strtoupper($name) }}"
                                {{ old('mailing_district', strtoupper($application->mailing_district ?? '')) == strtoupper($name) ? 'selected' : '' }}>
                                {{ strtoupper($name) }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Negeri</td>
                <td>
                    <select id="mailing_state" name="mailing_state" class="form-control" {{ $isDisabled }}
                        required>
                        <option value="" disabled
                            {{ empty(old('mailing_state', $application->mailing_state ?? '')) ? 'selected' : '' }}>Sila
                            Pilih Negeri</option>
                        @foreach ($states as $id => $name)
                            <option value="{{ strtoupper($name) }}"
                                {{ old('mailing_state', strtoupper($application->mailing_state ?? '')) == strtoupper($name) ? 'selected' : '' }}>
                                {{ strtoupper($name) }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@if (empty($viewOnly) || !$viewOnly)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const icInput = document.getElementById('owner_ic');
            const ageInput = document.getElementById('owner_age');
            icInput.addEventListener('input', function() {
                let ic = icInput.value.replace(/[^0-9]/g, '');
                if (ic.length >= 6) {
                    let year = parseInt(ic.substring(0, 2), 10);
                    let month = parseInt(ic.substring(2, 4), 10);
                    let day = parseInt(ic.substring(4, 6), 10);
                    let currentYear = new Date().getFullYear() % 100;
                    let fullYear = (year > currentYear ? 1900 + year : 2000 + year);
                    let dob = new Date(fullYear, month - 1, day);
                    if (!isNaN(dob)) {
                        let today = new Date();
                        let age = today.getFullYear() - dob.getFullYear();
                        let m = today.getMonth() - dob.getMonth();
                        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
                        ageInput.value = age;
                    }
                } else {
                    ageInput.value = '';
                }
            });
        });
    </script>
@endif
