<div class="tab-pane fade" id="alatpelayaran" role="tabpanel" aria-labelledby="alatpelayaran-tab">
    <div class="card-body">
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
                <tr>
                    <td>Lampu Pelayaran (hijau/merah)</td>
                    <td>
                        <select name="status_lampu" id="status_lampu" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('status_lampu', optional($lpiData)->shipping_lights_status) == '1' ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ old('status_lampu', optional($lpiData)->shipping_lights_status) == '0' ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_lampu" id="kuantiti_lampu" class="form-control" placeholder="" value="{{ old('kuantiti_lampu', optional($lpiData)->shipping_lights_quantity) }}"></td>
                    <td>
                        <select name="keadaan_lampu" id="keadaan_lampu" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('keadaan_lampu', optional($lpiData)->shipping_lights_condition) == '1' ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ old('keadaan_lampu', optional($lpiData)->shipping_lights_condition) == '0' ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>MTU</td>
                    <td>
                        <select name="status_mtu" id="status_mtu" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('status_mtu', optional($lpiData)->mtu_status) == '1' ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ old('status_mtu', optional($lpiData)->mtu_status) == '0' ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_mtu" id="kuantiti_mtu" class="form-control" placeholder="" value="{{ old('kuantiti_mtu', optional($lpiData)->mtu_quantity) }}"></td>
                    <td>
                        <select name="keadaan_mtu" id="keadaan_mtu" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('keadaan_mtu', optional($lpiData)->mtu_condition) == '1' ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ old('keadaan_mtu', optional($lpiData)->mtu_condition) == '0' ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>AIS</td>
                    <td>
                        <select name="status_ais" id="status_ais" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('status_ais', optional($lpiData)->ais_status) == '1' ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ old('status_ais', optional($lpiData)->ais_status) == '0' ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_ais" id="kuantiti_ais" class="form-control" placeholder="" value="{{ old('kuantiti_ais', optional($lpiData)->ais_quantity) }}"></td>
                    <td>
                        <select name="keadaan_ais" id="keadaan_ais" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('keadaan_ais', optional($lpiData)->ais_condition) == '1' ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ old('keadaan_ais', optional($lpiData)->ais_condition) == '0' ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>GPS</td>
                    <td>
                        <select name="status_gps" id="status_gps" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('status_gps', optional($lpiData)->gps_status) == '1' ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ old('status_gps', optional($lpiData)->gps_status) == '0' ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_gps" id="kuantiti_gps" class="form-control" placeholder="" value="{{ old('kuantiti_gps', optional($lpiData)->gps_quantity) }}"></td>
                    <td>
                        <select name="keadaan_gps" id="keadaan_gps" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('keadaan_gps', optional($lpiData)->gps_condition) == '1' ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ old('keadaan_gps', optional($lpiData)->gps_condition) == '0' ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>CCTV/EMS</td>
                    <td>
                        <select name="status_cctv" id="status_cctv" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('status_cctv', optional($lpiData)->cctv_status) == '1' ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ old('status_cctv', optional($lpiData)->cctv_status) == '0' ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_cctv" id="kuantiti_cctv" class="form-control" placeholder="" value="{{ old('kuantiti_cctv', optional($lpiData)->cctv_quantity) }}"></td>
                    <td>
                        <select name="keadaan_cctv" id="keadaan_cctv" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ old('keadaan_cctv', optional($lpiData)->cctv_condition) == '1' ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ old('keadaan_cctv', optional($lpiData)->cctv_condition) == '0' ? 'selected' : '' }}>Rosak</option>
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
                        <input type="file" name="gambar_mtu_ais" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->mtu_ais_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->mtu_ais_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                    <td>
                        <input type="file" name="gambar_lampu" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->shipping_lights_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->shipping_lights_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar CCTV/EMS</td>
                    <td>
                        <input type="file" name="gambar_cctv" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->cctv_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->cctv_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Action Button-->
        <div class="d-flex justify-content-end gap-2 mt-8">
            <button type="button" class="btn btn-dark" id="kembaliBtn2">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-custom" id="simpanBtnPelayaran">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn btn-primary" id="seterusnyaBtn3">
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

    const toggleEquipmentFields = (statusId, quantityId, conditionId) => {
        const statusElement = document.getElementById(statusId);
        const quantityElement = document.getElementById(quantityId);
        const conditionElement = document.getElementById(conditionId);

        if (!statusElement || !quantityElement || !conditionElement) {
            return;
        }

        const shouldEnable = statusElement.value === '1';

        if (!shouldEnable) {
            quantityElement.value = '';
            conditionElement.value = '';
        }
    };

    const equipmentConfig = [
        { statusId: 'status_lampu', quantityId: 'kuantiti_lampu', conditionId: 'keadaan_lampu' },
        { statusId: 'status_mtu', quantityId: 'kuantiti_mtu', conditionId: 'keadaan_mtu' },
        { statusId: 'status_ais', quantityId: 'kuantiti_ais', conditionId: 'keadaan_ais' },
        { statusId: 'status_gps', quantityId: 'kuantiti_gps', conditionId: 'keadaan_gps' },
        { statusId: 'status_cctv', quantityId: 'kuantiti_cctv', conditionId: 'keadaan_cctv' },
    ];

    equipmentConfig.forEach(({ statusId, quantityId, conditionId }) => {
        const statusElement = document.getElementById(statusId);
        if (!statusElement) {
            return;
        }

        statusElement.addEventListener('change', () => toggleEquipmentFields(statusId, quantityId, conditionId));
        toggleEquipmentFields(statusId, quantityId, conditionId);
    });

    // Setup seterusnya button for this tab
    const seterusnyaBtn3 = document.getElementById('seterusnyaBtn3');
    if (seterusnyaBtn3) {
        seterusnyaBtn3.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to alat keselamatan tab');
            
            // Navigate to next tab
            activateTab('alatkeselamatan');
        });
        console.log('Seterusnya button 3 initialized');
    } else {
        console.error('Button with ID "seterusnyaBtn3" not found');
    }

    // Setup kembali button for this tab
    const kembaliBtn2 = document.getElementById('kembaliBtn2');
    if (kembaliBtn2) {
        kembaliBtn2.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to maklumat peralatan tab');
            activateTab('maklumatperalatan');
        });
        console.log('Kembali button 2 initialized');
    } else {
        console.error('Button with ID "kembaliBtn2" not found');
    }

    const simpanBtnPelayaran = document.getElementById('simpanBtnPelayaran');
    if (simpanBtnPelayaran) {
        simpanBtnPelayaran.addEventListener('click', function () {
            submitLpiForm('save', { stayOnTab: 'alatpelayaran' });
        });
        console.log('Save button pelayaran initialized');
    }
});
</script>
