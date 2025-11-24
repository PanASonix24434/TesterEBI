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
                        <select name="jenama" class="form-select" required>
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
                        <input type="text" name="model" class="form-control" placeholder="Model" value="{{ $lpiData ? $lpiData->engine_model : '' }}" required>
                    </td>
                </tr>
                <tr>
                    <td> Turbo<span class="text-danger">*</span> </td>
                    <td>
                        <select name="turbo" id="turbo" class="form-select" onchange="toggleTurboFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->engine_has_turbo === null || $lpiData->engine_has_turbo === '' || $lpiData->engine_has_turbo === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->engine_has_turbo === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->engine_has_turbo === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td> Kuasa Kuda (k.k.) </td>
                    <td>
                        <input type="text" name="kuasa_kuda" class="form-control" placeholder="k.k." value="{{ $lpiData ? $lpiData->turbo_hp : '' }}">
                    </td>
                </tr>
                <tr>
                    <td> No. Enjin<span class="text-danger">*</span> </td>
                    <td>
                        <input type="text" name="no_enjin" class="form-control" placeholder="No. Enjin" value="{{ $lpiData ? $lpiData->engine_no : '' }}" required>
                    </td>
                </tr>
                <tr>
                    <td> Penandaan Enjin Vesel (PEV)<span class="text-danger">*</span> </td>
                    <td>
                        <select name="penandaan_pev" id="penandaan_pev" class="form-select" onchange="togglePEVFields()" required>
                            <option value="" {{ (!$lpiData || $lpiData->has_pev === null || $lpiData->has_pev === '' || $lpiData->has_pev === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_pev === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_pev === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td> No. PEV </td>
                    <td>
                        <input type="text" name="no_pev" id="no_pev" class="form-control" placeholder="No. PEV" value="{{ $lpiData ? $lpiData->pev_no : '' }}" disabled>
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
                        <input type="hidden" name="existing_files[gambar_enjin]" value="{{ $lpiData->engine_picture_path ?? '' }}">
                        @php
                            $hasEngineImage = !empty(optional($lpiData)->engine_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_enjin"
                               class="form-control"
                               accept="image/*"
                               {{ $hasEngineImage ? '' : 'required' }}
                               data-existing="{{ $hasEngineImage ? 'true' : 'false' }}">
                        @if($hasEngineImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->engine_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span></td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_no_enjin]" value="{{ $lpiData->engine_no_picture_path ?? '' }}">
                        @php
                            $hasEngineNoImage = !empty(optional($lpiData)->engine_no_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_no_enjin"
                               class="form-control"
                               accept="image/*"
                               {{ $hasEngineNoImage ? '' : 'required' }}
                               data-existing="{{ $hasEngineNoImage ? 'true' : 'false' }}">
                        @if($hasEngineNoImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->engine_no_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_penanda_pev]" value="{{ $lpiData->pev_no_picture_comment ?? '' }}">
                        @php
                            $hasPevImage = !empty(optional($lpiData)->pev_no_picture_comment);
                        @endphp
                        <input type="file"
                               name="gambar_penanda_pev"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasPevImage ? 'true' : 'false' }}"
                               {{ $hasPevImage ? '' : 'required' }}>
                        @if($hasPevImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->pev_no_picture_comment) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Turbo</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_turbo]" value="{{ $lpiData->turbo_picture_path ?? '' }}">
                        @php
                            $hasTurboImage = !empty(optional($lpiData)->turbo_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_turbo"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasTurboImage ? 'true' : 'false' }}"
                               {{ $hasTurboImage ? '' : 'required' }}>
                        @if($hasTurboImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->turbo_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Generator</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_generator]" value="{{ $lpiData->generator_picture_path ?? '' }}">
                        @php
                            $hasGeneratorImage = !empty(optional($lpiData)->generator_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_generator"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasGeneratorImage ? 'true' : 'false' }}"
                               {{ $hasGeneratorImage ? '' : 'required' }}>
                        @if($hasGeneratorImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->generator_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <!-- Action Buttons for Maklumat Enjin Tab -->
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

    // Setup seterusnya button for this tab
    const seterusnyaBtn2 = document.getElementById('seterusnyaBtn2');
    if (seterusnyaBtn2) {
        seterusnyaBtn2.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to maklumat peralatan tab');
            
            // Navigate to next tab
            const nextTabElement = document.getElementById('maklumatperalatan');
            if (nextTabElement) {
                const nextTab = new bootstrap.Tab(nextTabElement);
                nextTab.show();
            } else {
                console.error('Tab element with ID "maklumatperalatan" not found');
            }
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
            const prevTabElement = document.getElementById('maklumatveselLPI');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "maklumatveselLPI" not found');
            }
        });
        console.log('Kembali button 1 initialized');
    } else {
        console.error('Button with ID "kembaliBtn1" not found');
    }
});
</script>
