@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<section id="maklumat-peralatan-pelayaran" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan Pelayaran</h5>
    <small class="text-muted">Peralatan navigasi/pelayaran di atas vesel</small>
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
        <tr>
            <td class="table-primary">Lampu Pelayaran (hijau/merah)</td>
            <td>
                <select name="shipping_lights_status" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('shipping_lights_status') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('shipping_lights_status') === '0')>Tiada</option>
                </select>
            </td>
            <td>
                <input type="number" name="shipping_lights_quantity" class="form-control" placeholder="" value="{{ $getValue('shipping_lights_quantity') }}">
            </td>
            <td>
                <select name="shipping_lights_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('shipping_lights_condition') === '1')>Baik</option>
                    <option value="0" @selected((string) $getValue('shipping_lights_condition') === '0')>Rosak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="table-primary">MTU</td>
            <td>
                <select name="mtu_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('mtu_status') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('mtu_status') === '0')>Tiada</option>
                </select>
            </td>
            <td>
                <input type="number" name="mtu_quantity" class="form-control" placeholder="" value="{{ $getValue('mtu_quantity') }}">
            </td>
            <td>
                <select name="mtu_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('mtu_condition') === '1')>Baik</option>
                    <option value="0" @selected((string) $getValue('mtu_condition') === '0')>Rosak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <div class="input-group input-group-sm">
                    <input type="text" id="mtuInput" class="form-control form-control-sm" placeholder="Masukkan no. MMSI MTU">
                    <button type="button" id="addMtuBtn" class="btn btn-primary btn-sm">+ Tambah</button>
                </div>
                <input type="text" id="mtu_no" name="mtu_no" class="form-control form-control-sm mt-2" placeholder="Senarai MTU akan muncul di sini" value="{{ $getValue('mtu_no') }}" readonly>
            </td>
        </tr>
        <tr>
            <td class="table-primary">AIS</td>
            <td>
                <select name="ais_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('ais_status') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('ais_status') === '0')>Tiada</option>
                </select>
            </td>
            <td>
                <input type="number" name="ais_quantity" class="form-control" placeholder="" value="{{ $getValue('ais_quantity') }}">
            </td>
            <td>
                <select name="ais_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('ais_condition') === '1')>Baik</option>
                    <option value="0" @selected((string) $getValue('ais_condition') === '0')>Rosak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <div class="input-group input-group-sm">
                    <input type="text" id="aisInput" class="form-control form-control-sm" placeholder="Masukkan no. MMSI AIS">
                    <button type="button" id="addAisBtn" class="btn btn-primary btn-sm">+ Tambah</button>
                </div>
                <input type="text" id="ais_no" name="ais_no" class="form-control form-control-sm mt-2" placeholder="Senarai AIS akan muncul di sini" value="{{ $getValue('ais_no') }}" readonly>
            </td>
        </tr>
        <tr>
            <td class="table-primary">GPS</td>
            <td>
                <select name="gps_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('gps_status') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('gps_status') === '0')>Tiada</option>
                </select>
            </td>
            <td>
                <input type="number" name="gps_quantity" class="form-control" placeholder="" value="{{ $getValue('gps_quantity') }}">
            </td>
            <td>
                <select name="gps_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('gps_condition') === '1')>Baik</option>
                    <option value="0" @selected((string) $getValue('gps_condition') === '0')>Rosak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="table-primary">EMS/CCTV <br><small class="text-muted">Vesel C3 sahaja</small></td>
            <td>
                <select name="ems_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('ems_status') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('ems_status') === '0')>Tiada</option>
                </select>
            </td>
            <td>
                <input type="number" name="ems_quantity" class="form-control" placeholder="" value="{{ $getValue('ems_quantity') }}">
            </td>
            <td>
                <select name="ems_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('ems_condition') === '1')>Baik</option>
                    <option value="0" @selected((string) $getValue('ems_condition') === '0')>Rosak</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>

@push('scripts')
    <script>
        $(document).ready(function () {
            const appendValue = (inputSelector, outputSelector) => {
                const newValue = $(inputSelector).val().trim();
                const currentValue = $(outputSelector).val().trim();

                if (newValue !== '') {
                    $(outputSelector).val(currentValue === '' ? newValue : currentValue + ',' + newValue);
                    $(inputSelector).val('');
                }
            };

            $('#addMtuBtn').on('click', function () {
                appendValue('#mtuInput', '#mtu_no');
            });

            $('#mtuInput').on('keypress', function (event) {
                if (event.which === 13) {
                    event.preventDefault();
                    appendValue('#mtuInput', '#mtu_no');
                }
            });

            $('#addAisBtn').on('click', function () {
                appendValue('#aisInput', '#ais_no');
            });

            $('#aisInput').on('keypress', function (event) {
                if (event.which === 13) {
                    event.preventDefault();
                    appendValue('#aisInput', '#ais_no');
                }
            });
        });
    </script>
@endpush

@php
    $navigationFiles = [
        'mtu_ais_picture_path' => [
            'label' => 'Gambar MTU/AIS',
            'description' => 'Hanya vesel zon B dan ke atas sahaja',
            'required' => empty(optional($inspectionLpi)->mtu_ais_picture_path),
        ],
        'shipping_lights_picture_path' => [
            'label' => 'Gambar Lampu Pelayaran',
            'description' => null,
            'required' => false,
        ],
        'ems_picture_path' => [
            'label' => 'Gambar EMS/CCTV',
            'description' => null,
            'required' => false,
        ],
    ];
@endphp
<table class="table-borderless border table">
    <tbody>
        @foreach ($navigationFiles as $field => $config)
            @php
                $path = optional($inspectionLpi)->{$field};
            @endphp
            <tr>
                <td style="width: 23%;" class="table-primary">
                    {{ $config['label'] }}
                    @if ($config['label'] === 'Gambar MTU/AIS')
                        <small class="text-danger">*</small>
                    @endif
                    @if ($config['description'])
                        <br>
                        <small class="text-muted">({{ $config['description'] }})</small>
                    @endif
                </td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control" @if ($config['required']) required @endif>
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
            $navigationEquipments = [
                'shipping_lights' => 'Lampu Pelayaran (hijau/merah)',
                'mtu' => 'MTU',
                'ais' => 'AIS',
                'gps' => 'GPS',
            ];
        @endphp
        @foreach ($navigationEquipments as $prefix => $label)
            <tr>
                <td>{{ $label }}</td>
                <td>
                    <select name="{{ $prefix }}_status" class="form-select" @if($prefix === 'shipping_lights') required @endif>
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected((string) $getValue($prefix . '_status') === '1')>Ada</option>
                        <option value="0" @selected((string) $getValue($prefix . '_status') === '0')>Tiada</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="{{ $prefix }}_quantity" class="form-control" placeholder="" value="{{ $getValue($prefix . '_quantity') }}">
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
    $navigationFiles = [
        'mtu_ais_picture_path' => 'Gambar MTU/AIS',
        'shipping_lights_picture_path' => 'Gambar Lampu Pelayaran',
    ];
@endphp
<table class="table table-bordered">
    <tbody>
        @foreach ($navigationFiles as $field => $label)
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