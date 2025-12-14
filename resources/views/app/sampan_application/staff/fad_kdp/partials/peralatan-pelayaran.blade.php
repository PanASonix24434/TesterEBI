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
                        <select name="status_lampu" id="status_lampu" class="form-select" onchange="toggleLampuFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->shipping_lights_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->shipping_lights_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_lampu" id="kuantiti_lampu" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->shipping_lights_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_lampu" id="keadaan_lampu" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->shipping_lights_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->shipping_lights_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>MTU</td>
                    <td>
                        <select name="status_mtu" id="status_mtu" class="form-select" onchange="toggleMTUFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->mtu_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->mtu_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_mtu" id="kuantiti_mtu" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->mtu_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_mtu" id="keadaan_mtu" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->mtu_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->mtu_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>AIS</td>
                    <td>
                        <select name="status_ais" id="status_ais" class="form-select" onchange="toggleAISFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->ais_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->ais_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_ais" id="kuantiti_ais" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->ais_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_ais" id="keadaan_ais" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->ais_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->ais_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>GPS</td>
                    <td>
                        <select name="status_gps" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->gps_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->gps_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>CCTV/EMS</td>
                    <td>
                        <select name="status_cctv" id="status_cctv" class="form-select" onchange="toggleCCTVFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->cctv_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->cctv_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td></td>
                    <td></td>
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
        <div class="d-flex justify-content-center gap-2 mt-8">
            <button type="button" class="btn btn-dark prevBtn" id="kembaliBtn2">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn" style="background-color: #007BFF; color: white;">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn nextBtn" id="seterusnyaBtn3" style="background-color: #3c2387; color: white; border-color: #3c2387;">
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

    // Setup seterusnya button for this tab
    const seterusnyaBtn3 = document.getElementById('seterusnyaBtn3');
    if (seterusnyaBtn3) {
        seterusnyaBtn3.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to alat keselamatan tab');
            
            // Navigate to next tab
            const nextTabElement = document.getElementById('alatkeselamatan');
            if (nextTabElement) {
                const nextTab = new bootstrap.Tab(nextTabElement);
                nextTab.show();
            } else {
                console.error('Tab element with ID "alatkeselamatan" not found');
            }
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
            const prevTabElement = document.getElementById('maklumatperalatan');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "maklumatperalatan" not found');
            }
        });
        console.log('Kembali button 2 initialized');
    } else {
        console.error('Button with ID "kembaliBtn2" not found');
    }
});
</script>
