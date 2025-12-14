<div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
    <div class="card-body">
        <table class="table table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <td style="width: 23%;">Alatan</td>
                    <td>Status</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Echo Sounder</td>
                    <td>
                        <select name="echo_sounder" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_echo_sounder == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_echo_sounder == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Sonar</td>
                    <td>
                        <select name="sonar" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_sonar == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_sonar == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Net Hauler</td>
                    <td>
                        <select name="net_hauler" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_net_hauler == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_net_hauler == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Power Block</td>
                    <td>
                        <select name="power_block" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_power_block == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_power_block == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Bilangan Petak Ikan</td>
                    <td>
                        <input type="text" name="petak_ikan" class="form-control" placeholder="Bilangan Petak Ikan" value="{{ $lpiData ? $lpiData->fish_compartment_quantity : '' }}">
                    </td>
                </tr>
                <tr>
                    <td>RSW</td>
                    <td>
                        <select name="rsw" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_rsw == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_rsw == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Action Button-->
        <div class="d-flex justify-content-center gap-2 mt-8">
            <button type="button" class="btn btn-dark prevBtn" id="kembaliBtn4">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="submit" class="btn" style="background-color: #007BFF; color: white;">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn nextBtn" id="seterusnyaBtn5" style="background-color: #3c2387; color: white; border-color: #3c2387;">
                Seterusnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Setup seterusnya button for this tab
    const seterusnyaBtn5 = document.getElementById('seterusnyaBtn5');
    if (seterusnyaBtn5) {
        seterusnyaBtn5.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to butiran pemeriksaan tab');
            
            // Navigate to next tab
            const nextTabElement = document.getElementById('butiranpemeriksaan');
            if (nextTabElement) {
                const nextTab = new bootstrap.Tab(nextTabElement);
                nextTab.show();
            } else {
                console.error('Tab element with ID "butiranpemeriksaan" not found');
            }
        });
        console.log('Seterusnya button 5 initialized');
    } else {
        console.error('Button with ID "seterusnyaBtn5" not found');
    }

    // Setup kembali button for this tab
    const kembaliBtn4 = document.getElementById('kembaliBtn4');
    if (kembaliBtn4) {
        kembaliBtn4.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to alat keselamatan tab');
            const prevTabElement = document.getElementById('alatkeselamatan');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "alatkeselamatan" not found');
            }
        });
        console.log('Kembali button 4 initialized');
    } else {
        console.error('Button with ID "kembaliBtn4" not found');
    }
});
</script>
