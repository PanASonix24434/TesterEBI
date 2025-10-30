<div class="tab-pane fade" id="maklumatenjin" role="tabpanel" aria-labelledby="maklumatenjin-tab">
    <div class="card-body">
        <table class="table table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <td style="width: 23%;">Spesifikasi</td>
                    <td>Semasa Diperiksa</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> Jenama<span class="text-danger">*</span> </td>
                    <td>
                        <select name="jenama" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="jenama_Cummins" {{ $lpiData && $lpiData->engine_brand == 'jenama_Cummins' ? 'selected' : '' }}>CUMMINS</option>
                            <option value="jenama_Nissan" {{ $lpiData && $lpiData->engine_brand == 'jenama_Nissan' ? 'selected' : '' }}>NISSAN</option>
                            <option value="jenama_Hino" {{ $lpiData && $lpiData->engine_brand == 'jenama_Hino' ? 'selected' : '' }}>HINO</option>
                            <option value="jenama_Mitsubishi" {{ $lpiData && $lpiData->engine_brand == 'jenama_Mitsubishi' ? 'selected' : '' }}>MITSUBISHI</option>
                            <option value="jenama_Weichai" {{ $lpiData && $lpiData->engine_brand == 'jenama_Weichai' ? 'selected' : '' }}>WEICHAI</option>
                            <option value="jenama_Yanmar" {{ $lpiData && $lpiData->engine_brand == 'jenama_Yanmar' ? 'selected' : '' }}>YANMAR</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td> Model<span class="text-danger">*</span> </td>
                    <td>
                        <input type="text" name="model" class="form-control" placeholder="Model" value="{{ $lpiData ? $lpiData->engine_model : '' }}">
                    </td>
                </tr>
                <tr>
                    <td> Turbo<span class="text-danger">*</span> </td>
                    <td>
                        <select name="turbo" id="turbo" class="form-select" onchange="toggleTurboFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->engine_has_turbo == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->engine_has_turbo == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td> Kuasa Kuda (k.k.)<span class="text-danger">*</span> </td>
                    <td>
                        <input type="text" name="kuasa_kuda" class="form-control" placeholder="k.k." value="{{ $lpiData ? $lpiData->turbo_hp : '' }}">
                    </td>
                </tr>
                <tr>
                    <td> No. Enjin<span class="text-danger">*</span> </td>
                    <td>
                        <input type="text" name="no_enjin" class="form-control" placeholder="No. Enjin" value="{{ $lpiData ? $lpiData->engine_no : '' }}">
                    </td>
                </tr>
                <tr>
                    <td> Penandaan Enjin Vesel (PEV) </td>
                    <td>
                        <select name="penandaan_pev" id="penandaan_pev" class="form-select" onchange="togglePEVFields()">
                            <option value="">Sila Pilih</option>
                            <option value="1" {{ $lpiData && $lpiData->has_pev == 1 ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ $lpiData && $lpiData->has_pev == 0 ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td> No. PEV </td>
                    <td>
                        <input type="text" name="no_pev" id="no_pev" class="form-control" placeholder="No. PEV" value="{{ $lpiData ? $lpiData->pev_no : '' }}" @if(!$lpiData || $lpiData->has_pev != 1) disabled @endif>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Gambar Enjin -->
        <div class="mt-8">
            <h5 class="mt-5">Gambar Enjin</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Gambar Enjin <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" name="gambar_enjin" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->engine_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->engine_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" name="gambar_no_enjin" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->engine_no_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->engine_no_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
                    <td>
                        <input type="file" name="gambar_penanda_pev" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->pev_no_picture_comment))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->pev_no_picture_comment) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Turbo</td>
                    <td>
                        <input type="file" name="gambar_turbo" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->turbo_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->turbo_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Generator</td>
                    <td>
                        <input type="file" name="gambar_generator" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->generator_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->generator_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Action Button-->
        <div class="d-flex justify-content-end gap-2 mt-8">
            <button type="button" class="btn btn-dark" id="kembaliBtn1">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-custom" id="simpanBtn2">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn btn-primary" id="seterusnyaBtn2">
                Seterusnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
function togglePEVFields() {
    const penandaanPEV = document.getElementById('penandaan_pev');
    const noPEVInput = document.getElementById('no_pev');

    if (!penandaanPEV || !noPEVInput) {
        return;
    }

    if (penandaanPEV.value === '1') {
        noPEVInput.removeAttribute('disabled');
    } else {
        noPEVInput.setAttribute('disabled', 'disabled');
    }
}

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
    const seterusnyaBtn2 = document.getElementById('seterusnyaBtn2');
    if (seterusnyaBtn2) {
        seterusnyaBtn2.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to maklumat peralatan tab');
            
            // Navigate to next tab
            activateTab('maklumatperalatan');
        });
        console.log('Seterusnya button 2 initialized');
    } else {
        console.error('Button with ID "seterusnyaBtn2" not found');
    }

    // Setup kembali button for this tab
    const kembaliBtn1 = document.getElementById('kembaliBtn1');
    if (kembaliBtn1) {
        kembaliBtn1.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to maklumat vesel tab');
            activateTab('maklumatveselLPI');
        });
        console.log('Kembali button 1 initialized');
    } else {
        console.error('Button with ID "kembaliBtn1" not found');
    }

    const simpanBtn2 = document.getElementById('simpanBtn2');
    if (simpanBtn2) {
        simpanBtn2.addEventListener('click', function () {
            submitLpiForm('save', { stayOnTab: 'maklumatenjin' });
        });
        console.log('Save button 2 initialized');
    }

    togglePEVFields();
});
</script>
