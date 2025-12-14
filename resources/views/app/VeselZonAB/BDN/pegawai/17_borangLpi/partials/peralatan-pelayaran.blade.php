<div class="tab-pane fade" id="alatpelayaran" role="tabpanel" aria-labelledby="alatpelayaran-tab">
    <div class="card-body">
        <table class="table table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <td style="width: 8.95%;">Alatan</td>
                    <td style="width: 10%;">Status<span class="text-danger">*</span></td>
                    <td style="width: 10%;">Kuantiti</td>
                    <td style="width: 10%;">Keadaan</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Lampu Pelayaran (hijau/merah)</td>
                    <td>
                        <select name="status_lampu" id="status_lampu" class="form-select" onchange="toggleLampuFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->shipping_lights_status === null || $lpiData->shipping_lights_status === '' || $lpiData->shipping_lights_status === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->shipping_lights_status === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->shipping_lights_status === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_lampu" id="kuantiti_lampu" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->shipping_lights_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_lampu" id="keadaan_lampu" class="form-select" disabled>
                            <option value="" {{ (!$lpiData || $lpiData->shipping_lights_condition === null || $lpiData->shipping_lights_condition === '' || $lpiData->shipping_lights_condition === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->shipping_lights_condition === '1') ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ ($lpiData && $lpiData->shipping_lights_condition === '0') ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>MTU</td>
                    <td>
                        <select name="status_mtu" id="status_mtu" class="form-select" onchange="toggleMTUFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->mtu_status === null || $lpiData->mtu_status === '' || $lpiData->mtu_status === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->mtu_status === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->mtu_status === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_mtu" id="kuantiti_mtu" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->mtu_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_mtu" id="keadaan_mtu" class="form-select" disabled>
                            <option value="" {{ (!$lpiData || $lpiData->mtu_condition === null || $lpiData->mtu_condition === '' || $lpiData->mtu_condition === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->mtu_condition === '1') ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ ($lpiData && $lpiData->mtu_condition === '0') ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>AIS</td>
                    <td>
                        <select name="status_ais" id="status_ais" class="form-select" onchange="toggleAISFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->ais_status === null || $lpiData->ais_status === '' || $lpiData->ais_status === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->ais_status === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->ais_status === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_ais" id="kuantiti_ais" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->ais_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_ais" id="keadaan_ais" class="form-select" disabled>
                            <option value="" {{ (!$lpiData || $lpiData->ais_condition === null || $lpiData->ais_condition === '' || $lpiData->ais_condition === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->ais_condition === '1') ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ ($lpiData && $lpiData->ais_condition === '0') ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>GPS</td>
                    <td>
                        <select name="status_gps" id="status_gps" class="form-select" onchange="toggleGPSFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->gps_status === null || $lpiData->gps_status === '' || $lpiData->gps_status === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->gps_status === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->gps_status === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_gps" id="kuantiti_gps" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->gps_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_gps" id="keadaan_gps" class="form-select" disabled>
                            <option value="" {{ (!$lpiData || $lpiData->gps_condition === null || $lpiData->gps_condition === '' || $lpiData->gps_condition === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->gps_condition === '1') ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ ($lpiData && $lpiData->gps_condition === '0') ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>CCTV/EMS</td>
                    <td>
                        <select name="status_cctv" id="status_cctv" class="form-select" onchange="toggleCCTVFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->cctv_status === null || $lpiData->cctv_status === '' || $lpiData->cctv_status === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->cctv_status === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->cctv_status === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_cctv" id="kuantiti_cctv" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->cctv_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_cctv" id="keadaan_cctv" class="form-select" disabled>
                            <option value="" {{ (!$lpiData || $lpiData->cctv_condition === null || $lpiData->cctv_condition === '' || $lpiData->cctv_condition === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->cctv_condition === '1') ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ ($lpiData && $lpiData->cctv_condition === '0') ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td style="width: 23%;">Gambar MTU/AIS</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_mtu_ais]" value="{{ $lpiData->mtu_ais_picture_path ?? '' }}">
                        @php
                            $hasMtuAisImage = !empty(optional($lpiData)->mtu_ais_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_mtu_ais"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasMtuAisImage ? 'true' : 'false' }}"
                               {{ $hasMtuAisImage ? '' : 'required' }}>
                        @if($hasMtuAisImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->mtu_ais_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_lampu]" value="{{ $lpiData->shipping_lights_picture_path ?? '' }}">
                        @php
                            $hasLampImage = !empty(optional($lpiData)->shipping_lights_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_lampu"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasLampImage ? 'true' : 'false' }}"
                               {{ $hasLampImage ? '' : 'required' }}>
                        @if($hasLampImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->shipping_lights_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar CCTV/EMS</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_cctv]" value="{{ $lpiData->cctv_picture_path ?? '' }}">
                        @php
                            $hasCctvImage = !empty(optional($lpiData)->cctv_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_cctv"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasCctvImage ? 'true' : 'false' }}"
                               {{ $hasCctvImage ? '' : 'required' }}>
                        @if($hasCctvImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->cctv_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <!-- Action Buttons for Peralatan Pelayaran Tab -->
        <div class="d-flex justify-content-end gap-2 mt-8">
                <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                    <i class="fa fa-arrow-left"></i> Kembali
                </button>
            <button type="button" class="btn btn-primary" onclick="submitForm('save')">
                <i class="fa fa-save"></i> Simpan
            </button>
            <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                Seterusnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Setup image modal links
    document.querySelectorAll('.image-modal-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const imageUrl = this.getAttribute('data-image-url');
            showImageModal(imageUrl);
        });
    });


});
</script>
