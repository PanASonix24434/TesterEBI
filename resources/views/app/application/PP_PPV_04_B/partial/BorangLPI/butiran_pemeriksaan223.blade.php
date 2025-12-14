@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
    $tarikhPemeriksaan = old('tarikh_pemeriksaan');
    if ($tarikhPemeriksaan === null) {
        $date = optional($inspectionLpi)->tarikh_pemeriksaan;
        if ($date instanceof \DateTimeInterface) {
            $tarikhPemeriksaan = $date->format('Y-m-d');
        } elseif (is_string($date)) {
            $tarikhPemeriksaan = $date;
        }
    }
@endphp

<section id="butiran-pemeriksaan" class="mb-4">
    <h5 class="fw-bold mb-0">Butiran Pemeriksaan</h5>
    <small class="text-muted">Ringkasan dan keputusan pemeriksaan</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 25%;" class="table-primary">Keadaan vesel <span class="text-danger">*</span></td>
            <td>
                <select name="keadaan_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach (['baik' => 'Baik', 'sederhana' => 'Sederhana', 'buruk' => 'Buruk'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('keadaan_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Ketulenan Vesel <span class="text-danger">*</span></td>
            <td>
                <select name="ketulinan_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach (['asal' => 'Asal', 'bukanasal' => 'Bukan Asal'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('ketulinan_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Jenis kulit <span class="text-danger">*</span></td>
            <td>
                <select name="jenis_kulit" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach (['kayu' => 'Kayu', 'keluli' => 'Keluli', 'gentiankaca' => 'Gentian Kaca'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('jenis_kulit') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Status Kulit <span class="text-danger">*</span></td>
            <td>
                <select name="jenis_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach ([
                        'binabarutempatan' => 'Bina Baru Tempatan',
                        'binabaruluar' => 'Bina Baru Luar Negara',
                        'terpakaitempatan' => 'Terpakai Temapatan',
                        'terpakailuar' => 'Terpakai Luar Negara',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('jenis_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Tarikh pemeriksaan <span class="text-danger">*</span></td>
            <td>
                <input type="date" name="tarikh_pemeriksaan" class="form-control" value="{{ $tarikhPemeriksaan }}" required>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Lokasi Pemeriksaan Vesel <span class="text-danger">*</span></td>
            <td>
                <input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pemeriksaan" value="{{ $getValue('lokasi') }}" required>
            </td>
        </tr>
        @php
            $borangKehadiran = optional($inspectionLpi)->borang_kehadiran;
            $gambarVeselSemak = optional($inspectionLpi)->gambar_vesel_semak;
            $gambarPemeriksaPemilik = optional($inspectionLpi)->gambar_pemeriksa_pemilik;
        @endphp
        <tr>
            <td style="width: 25%;" class="table-primary">Borang kehadiran <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="borang_kehadiran" class="form-control">
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                @if ($borangKehadiran)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $borangKehadiran) }}" target="_blank">Lihat fail yang dimuat naik</a>
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Gambar Vesel Semasa Pemeriksaan <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="gambar_vesel_semak" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                @if ($gambarVeselSemak)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $gambarVeselSemak) }}" target="_blank">Lihat fail yang dimuat naik</a>
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td style="width: 25%;" class="table-primary">Gambar Pemeriksa dan Pemilik <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="gambar_pemeriksa_pemilik" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                @if ($gambarPemeriksaPemilik)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $gambarPemeriksaPemilik) }}" target="_blank">Lihat fail yang dimuat naik</a>
                    </div>
                @endif
            </td>
        </tr>
    </tbody>
</table>




{{-- @php
    /** @var \App\Models\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
    $tarikhPemeriksaan = old('tarikh_pemeriksaan');
    if ($tarikhPemeriksaan === null) {
        $date = optional($inspectionLpi)->tarikh_pemeriksaan;
        if ($date instanceof \DateTimeInterface) {
            $tarikhPemeriksaan = $date->format('Y-m-d');
        } elseif (is_string($date)) {
            $tarikhPemeriksaan = $date;
        }
    }
@endphp

<h5>Butiran Pemeriksaan</h5>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 25%;">Keadaan vesel</td>
            <td>
                <select name="keadaan_vesel" class="form-select">
                    <option value="">Sila Pilih</option>
                    @foreach (['baik' => 'Baik', 'sederhana' => 'Sederhana', 'buruk' => 'Buruk'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('keadaan_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Ketulenan Vesel</td>
            <td>
                <select name="ketulinan_vesel" class="form-select">
                    <option value="">Sila Pilih</option>
                    @foreach (['asal' => 'Asal', 'bukanasal' => 'Bukan Asal'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('ketulinan_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Jenis kulit</td>
            <td>
                <select name="jenis_kulit" class="form-select">
                    <option value="">Sila Pilih</option>
                    @foreach (['kayu' => 'Kayu', 'keluli' => 'Keluli', 'gentiankaca' => 'Gentian Kaca'] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('jenis_kulit') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Status Kulit</td>
            <td>
                <select name="jenis_vesel" class="form-select">
                    <option value="">Sila Pilih</option>
                    @foreach ([
                        'binabarutempatan' => 'Bina Baru Tempatan',
                        'binabaruluar' => 'Bina Baru Luar Negara',
                        'terpakaitempatan' => 'Terpakai Temapatan',
                        'terpakailuar' => 'Terpakai Luar Negara',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected($getValue('jenis_vesel') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Tarikh pemeriksaan</td>
            <td>
                <input type="date" name="tarikh_pemeriksaan" class="form-control" value="{{ $tarikhPemeriksaan }}">
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Lokasi Pemeriksaan Vesel</td>
            <td>
                <input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pemeriksaan" value="{{ $getValue('lokasi') }}">
            </td>
        </tr>
        @php
            $inspectionFiles = [
                'borang_kehadiran' => 'Borang kehadiran',
                'gambar_vesel_semak' => 'Gambar Vesel Semasa Pemeriksaan',
                'gambar_pemeriksa_pemilik' => 'Gambar Pemeriksa dan Pemilik',
            ];
        @endphp
        @foreach ($inspectionFiles as $field => $label)
            @php
                $path = optional($inspectionLpi)->{$field};
            @endphp
            <tr>
                <td style="width: 25%;">{{ $label }}</td>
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