@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<section id="maklumat-peralatan-keselamatan" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan Keselamatan</h5>
    <small class="text-muted">Peralatan keselamatan dan kecemasan</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 8.95%;">Alatan</td>
            <td style="width: 10%;">Status</td>
            <td style="width: 10%;">Kuantiti</td>
            <td style="width: 10%;">Keadaan</td>
        </tr>
    </thead>
    <tbody>
        @php
            $safetyEquipments = [
                'jacket' => 'Jaket keselamatan',
                'bouya' => 'Boya keselamatan',
                'fire_extinguisher' => 'Alat pemadam api',
                'wireless_radio' => 'Radio Wireless',
                'safety_raft' => 'Rakit Keselamatan <br> <small class="text-muted">(Untuk vesel Zon C3 sahaja)</small>',
            ];
        @endphp
        @foreach ($safetyEquipments as $prefix => $label)
            <tr>
                <td class="table-primary">{!! $label !!}</td>
                <td>
                    <select name="{{ $prefix }}_status" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($prefix . '_status') === '1')>Ada</option>
                        <option value="0" @selected((string) $getValue($prefix . '_status') === '0')>Tiada</option>
                    </select>
                </td>
                <td>
                    <input
                        type="number"
                        name="{{ $prefix }}_quantity"
                        class="form-control"
                        placeholder=""
                        value="{{ $getValue($prefix . '_quantity') }}"
                    >
                </td>
                <td>
                    <select name="{{ $prefix }}_condition" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($prefix . '_condition') === '1')>Baik</option>
                        <option value="0" @selected((string) $getValue($prefix . '_condition') === '0')>Rosak</option>
                    </select>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@php
    $safetyFiles = [
        'jacket_picture_path' => 'Gambar Jaket Keselamatan',
        'raft_picture_path' => 'Gambar Raket Keselamatan <br> <small class="text-muted">(Untuk vesel Zon C3 sahaja)</small>',
        'fire_extinguisher_picture_path' => 'Gambar Alat Pemadam Api',
    ];
@endphp
<table class="table-borderless border table">
    <tbody>
        @foreach ($safetyFiles as $field => $label)
            @php
                $path = optional($inspectionLpi)->{$field};
            @endphp
            <tr>
                <td style="width: 23%;" class="table-primary">{!! $label !!}</td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    @if ($path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank">Lihat fail yang dimuat naik</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>





{{-- @php
    /** @var \App\Models\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <td style="width: 8.95%;">Alatan</td>
            <td style="width: 10%;">Status</td>
            <td style="width: 10%;">Kuantiti</td>
            <td style="width: 10%;">Keadaan</td>
        </tr>
    </thead>
    <tbody>
        @php
            $safetyEquipments = [
                'jacket' => 'Jaket keselamatan',
                'bouya' => 'Boya keselamatan',
                'fire_extinguisher' => 'Alat pemadam api',
                'wireless_radio' => 'Radio Wireless',
            ];
        @endphp
        @foreach ($safetyEquipments as $prefix => $label)
            <tr>
                <td>{{ $label }}</td>
                <td>
                    <select name="{{ $prefix }}_status" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($prefix . '_status') === '1')>Ada</option>
                        <option value="0" @selected((string) $getValue($prefix . '_status') === '0')>Tiada</option>
                    </select>
                </td>
                <td><input type="number" name="{{ $prefix }}_quantity" class="form-control" placeholder="" value="{{ $getValue($prefix . '_quantity') }}"></td>
                <td>
                    <select name="{{ $prefix }}_condition" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($prefix . '_condition') === '1')>Baik</option>
                        <option value="0" @selected((string) $getValue($prefix . '_condition') === '0')>Rosak</option>
                    </select>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@php
    $safetyFiles = [
        'jacket_picture_path' => 'Gambar Jaket Keselamatan',
        'fire_extinguisher_picture_path' => 'Gambar Alat Pemadam Api',
    ];
@endphp
<table class="table table-bordered">
    <tbody>
        @foreach ($safetyFiles as $field => $label)
            @php
                $path = optional($inspectionLpi)->{$field};
            @endphp
            <tr>
                <td style="width: 23%;">{{ $label }}</td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control">
                    @if ($path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank">Lihat fail yang dimuat naik</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table> --}}