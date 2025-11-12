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
                            <option value="" {{ (!$lpiData || $lpiData->has_echo_sounder === null || $lpiData->has_echo_sounder === '' || $lpiData->has_echo_sounder === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_echo_sounder === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_echo_sounder === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Sonar</td>
                    <td>
                        <select name="sonar" class="form-select">
                            <option value="" {{ (!$lpiData || $lpiData->has_sonar === null || $lpiData->has_sonar === '' || $lpiData->has_sonar === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_sonar === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_sonar === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Net Hauler</td>
                    <td>
                        <select name="net_hauler" class="form-select">
                            <option value="" {{ (!$lpiData || $lpiData->has_net_hauler === null || $lpiData->has_net_hauler === '' || $lpiData->has_net_hauler === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_net_hauler === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_net_hauler === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Power Block</td>
                    <td>
                        <select name="power_block" class="form-select">
                            <option value="" {{ (!$lpiData || $lpiData->has_power_block === null || $lpiData->has_power_block === '' || $lpiData->has_power_block === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_power_block === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_power_block === '0') ? 'selected' : '' }}>Tiada</option>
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
                            <option value="" {{ (!$lpiData || $lpiData->has_rsw === null || $lpiData->has_rsw === '' || $lpiData->has_rsw === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_rsw === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_rsw === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <!-- Action Buttons for Kelengkapan Menangkap Ikan Tab -->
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
    // Image modal functionality can be added here if needed
});
</script>
