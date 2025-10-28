<div class="tab-pane fade" id="alatkeselamatan" role="tabpanel" aria-labelledby="alatkeselamatan-tab">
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
                    <td>Jaket keselamatan<span class="text-danger">*</span></td>
                    <td>
                        <select name="status_jaket" id="status_jaket" class="form-select" onchange="toggleJaketFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->jacket_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->jacket_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_jaket" id="kuantiti_jaket" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->jacket_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_jaket" id="keadaan_jaket" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->jacket_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->jacket_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Boya keselamatan</td>
                    <td>
                        <select name="status_boya" id="status_boya" class="form-select" onchange="toggleBoyaFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->bouya_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->bouya_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_boya" id="kuantiti_boya" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->bouya_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_boya" id="keadaan_boya" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->bouya_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->bouya_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Alat pemadam api<span class="text-danger">*</span></td>
                    <td>
                        <select name="status_alat" id="status_alat" class="form-select" onchange="toggleAlatFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->fire_extinguisher_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->fire_extinguisher_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_alat" id="kuantiti_alat" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->fire_extinguisher_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_alat" id="keadaan_alat" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->fire_extinguisher_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->fire_extinguisher_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Rakit Keselamatan</td>
                    <td>
                        <select name="status_rakit" id="status_rakit" class="form-select" onchange="toggleRakitFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->life_raft_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->life_raft_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_rakit" id="kuantiti_rakit" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->life_raft_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_rakit" id="keadaan_rakit" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->life_raft_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->life_raft_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Radio Wireless</td>
                    <td>
                        <select name="status_radio" id="status_radio" class="form-select" onchange="toggleRadioFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->wireless_radio_status == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->wireless_radio_status == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                    <td><input type="number" name="kuantiti_radio" id="kuantiti_radio" class="form-control" placeholder="" value="{{ $lpiData ? $lpiData->wireless_radio_quantity : '' }}" disabled></td>
                    <td>
                        <select name="keadaan_radio" id="keadaan_radio" class="form-select" disabled>
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->wireless_radio_condition == 1 ? 'selected' : '' }}>Baik</option>
                            <option value="0" {{ $lpiData && $lpiData->wireless_radio_condition == 0 ? 'selected' : '' }}>Rosak</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td style="width: 23%;">Gambar Jaket Keselamatan</td>
                    <td>
                        <input type="file" name="gambar_jaket_keselamatan" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->jacket_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->jacket_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Alat Pemadam Api</td>
                    <td>
                        <input type="file" name="gambar_alat_pemadam_api" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->fire_extinguisher_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->fire_extinguisher_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Action Button-->
        <div class="d-flex justify-content-center gap-2 mt-8">
            <button type="button" class="btn btn-dark prevBtn" id="kembaliBtn3">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn" style="background-color: #007BFF; color: white;">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn nextBtn" id="seterusnyaBtn4" style="background-color: #3c2387; color: white; border-color: #3c2387;">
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
    const seterusnyaBtn4 = document.getElementById('seterusnyaBtn4');
    if (seterusnyaBtn4) {
        seterusnyaBtn4.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to kelengkapan tab');
            
            // Navigate to next tab
            const nextTabElement = document.getElementById('kelengkapan');
            if (nextTabElement) {
                const nextTab = new bootstrap.Tab(nextTabElement);
                nextTab.show();
            } else {
                console.error('Tab element with ID "kelengkapan" not found');
            }
        });
        console.log('Seterusnya button 4 initialized');
    } else {
        console.error('Button with ID "seterusnyaBtn4" not found');
    }

    // Setup kembali button for this tab
    const kembaliBtn3 = document.getElementById('kembaliBtn3');
    if (kembaliBtn3) {
        kembaliBtn3.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to alat pelayaran tab');
            const prevTabElement = document.getElementById('alatpelayaran');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "alatpelayaran" not found');
            }
        });
        console.log('Kembali button 3 initialized');
    } else {
        console.error('Button with ID "kembaliBtn3" not found');
    }
});
</script>
