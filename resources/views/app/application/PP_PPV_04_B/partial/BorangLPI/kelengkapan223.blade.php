@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<section id="kelengkapan-menangkap-ikan" class="mb-4">
    <h5 class="fw-bold mb-0">Kelengkapan Menangkap Ikan</h5>
    <small class="text-muted">Gear/kelengkapan yang digunakan untuk menangkap ikan</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Alatan</td>
            <td>Status</td>
        </tr>
    </thead>
    <tbody>
        @php
            $equipments = [
                'has_echo_sounder' => 'Echo Sounder',
                'has_sonar' => 'Sonar',
                'has_net_hauler' => 'Net Hauler',
                'has_power_block' => 'Power Block',
                'has_rsw' => 'RSW/Freezer',
            ];
        @endphp
        @foreach ($equipments as $field => $label)
            <tr>
                <td class="table-primary">{{ $label }}</td>
                <td>
                    <select name="{{ $field }}" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($field) === '1')>Ada</option>
                        <option value="0" @selected((string) $getValue($field) === '0')>Tiada</option>
                    </select>
                </td>
            </tr>
        @endforeach
        <tr>
            <td class="table-primary">Bilangan Petak Ikan</td>
            <td>
                <input type="number" name="fish_compartment_quantity" class="form-control" placeholder="Bilangan Petak Ikan" value="{{ $getValue('fish_compartment_quantity') }}">
            </td>
        </tr>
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
            <td style="width: 23%;">Alatan</td>
            <td>Status</td>
        </tr>
    </thead>
    <tbody>
        @php
            $equipments = [
                'has_echo_sounder' => 'Echo Sounder',
                'has_sonar' => 'Sonar',
                'has_net_hauler' => 'Net Hauler',
                'has_power_block' => 'Power Block',
                'has_rsw' => 'RSW',
            ];
        @endphp
        @foreach ($equipments as $field => $label)
            <tr>
                <td>{{ $label }}</td>
                <td>
                    <select name="{{ $field }}" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($field) === '1')>Ada</option>
                        <option value="0" @selected((string) $getValue($field) === '0')>Tiada</option>
                    </select>
                </td>
            </tr>
        @endforeach
        <tr>
            <td>Bilangan Petak Ikan</td>
            <td>
                <input type="number" name="fish_compartment_quantity" class="form-control" placeholder="Bilangan Petak Ikan" value="{{ $getValue('fish_compartment_quantity') }}">
            </td>
        </tr>
    </tbody>
</table> --}}