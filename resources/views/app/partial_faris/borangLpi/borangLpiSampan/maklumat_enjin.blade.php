<section id="maklumat-enjin" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Enjin</h5>
    <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
    <hr class="mb-0 mt-2">
</section>

<h5 class="fw-bold mb-0">Enjin Utama</h5>
<small class="text-muted">Spesifikasi enjin</small>

<div class="responsive m-0 mb-3 mt-3 rounded border p-0">
    <table class="m-0 table p-0">
        <thead class="table-primary">
            <tr>
                <th style="width:23%;">Spesifikasi</th>
                <th>Semasa Diperiksa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Jenama <span class="text-danger">*</span></td>
                <td>
                    <select name="engine_brand" id="engine_brand" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="Cummins">CUMMINS</option>
                        <option value="Nissan">NISSAN</option>
                        <option value="Hino">HINO</option>
                        <option value="Mitsubishi">MITSUBISHI</option>
                        <option value="Weichai">WEICHAI</option>
                        <option value="Yanmar">YANMAR</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Model <span class="text-danger">*</span></td>
                <td>
                    <input type="text" name="engine_model" id="engine_model" class="form-control" placeholder="Model" required>
                </td>
            </tr>
            <tr>
                <td>Turbo <span class="text-danger">*</span></td>
                <td>
                    <select name="engine_has_turbo" id="engine_has_turbo" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Kuasa Kuda (hp) <span class="text-danger">*</span></td>
                <td>
                    <!-- retain name turbo_hp if backend expects it -->
                    <input type="number" name="turbo_hp" id="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)" min="0"
                        step="1" required>
                </td>
            </tr>
            <tr>
                <td>No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="text" name="engine_no" id="engine_no" class="form-control" placeholder="No. Enjin" required>
                </td>
            </tr>
            <tr>
                <td>Penandaan Enjin Vesel (PEV)</td>
                <td>
                    <select name="has_pev" id="has_pev" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
            <tr class="pev-row d-none" data-pev="main">
                <td>No. PEV <span class="text-danger">*</span></td>
                <td>
                    <input type="text" name="pev_no" id="pev_no" class="form-control" placeholder="No. PEV">
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Gambar Enjin -->
<small class="text-muted">Gambar Enjin</small>
<div class="responsive m-0 mb-3 mt-3 rounded border p-0">
    <table class="m-0 table p-0">
        <tbody>
            <tr>
                <td style="width:23%;">Gambar Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_picture_path" id="engine_picture_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                </td>
            </tr>
            <tr>
                <td>Gambar No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_no_picture_path" id="engine_no_picture_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                </td>
            </tr>
            <tr class="pev-row d-none" data-pev="main">
                <td>Gambar Penanda Enjin Vesel (PEV) <span class="text-danger">*</span></td>
                <td>
                    <!-- NOTE: original name was *_comment which looks wrong; changed to *_path -->
                    <input type="file" name="pev_no_picture_path" id="pev_no_picture_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                </td>
            </tr>
            <tr>
                <td>Gambar Turbo</td>
                <td>
                    <input type="file" name="turbo_picture_path" id="turbo_picture_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            </tr>
            <tr>
                <td>Gambar Generator</td>
                <td>
                    <input type="file" name="generator_picture_path" id="generator_picture_path" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Toggle -->
<button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#additionalEngineWrap" aria-expanded="false"
    aria-controls="additionalEngineWrap">
    <i class="fa fa-plus"></i> Enjin Tambahan
</button>

<!-- Collapsible: Additional Engine Attachments -->
<div class="collapse mt-3" id="additionalEngineWrap">
    <hr>
    <h5 class="fw-bold mb-0">Enjin Tambahan</h5>
    <small class="text-muted">Butiran enjin tambahan</small>

    <div class="responsive m-0 mb-3 mt-3 rounded border p-0">
        <table class="m-0 table p-0">
            <thead class="table-primary">
                <tr>
                    <th style="width:23%;">Spesifikasi</th>
                    <th>Semasa Diperiksa</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Jenama <span class="text-danger">*</span></td>
                    <td>
                        <select name="engine_brand_additional" id="engine_brand_additional" class="form-select" data-required-when-open="1">
                            <option value="">Sila Pilih</option>
                            <option value="Cummins">CUMMINS</option>
                            <option value="Nissan">NISSAN</option>
                            <option value="Hino">HINO</option>
                            <option value="Mitsubishi">MITSUBISHI</option>
                            <option value="Weichai">WEICHAI</option>
                            <option value="Yanmar">YANMAR</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Model <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="engine_model_additional" id="engine_model_additional" class="form-control"
                            placeholder="Model" data-required-when-open="1">
                    </td>
                </tr>
                <tr>
                    <td>Turbo <span class="text-danger">*</span></td>
                    <td>
                        <select name="engine_has_turbo_additional" id="engine_has_turbo_additional" class="form-select"
                            data-required-when-open="1">
                            <option value="">Sila Pilih</option>
                            <option value="1">Ada</option>
                            <option value="0">Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Kuasa Kuda (hp) <span class="text-danger">*</span></td>
                    <td>
                        <input type="number" name="turbo_hp_additional" id="turbo_hp_additional" class="form-control"
                            placeholder="Kuasa Kuda (hp)" min="0" step="1" data-required-when-open="1">
                    </td>
                </tr>
                <tr>
                    <td>No. Enjin <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="engine_no_additional" id="engine_no_additional" class="form-control" placeholder="No. Enjin"
                            data-required-when-open="1">
                    </td>
                </tr>
                <tr>
                    <td>Penandaan Enjin Vesel (PEV)</td>
                    <td>
                        <select name="has_pev_additional" id="has_pev_additional" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="1">Ada</option>
                            <option value="0">Tiada</option>
                        </select>
                    </td>
                </tr>
                <tr class="pev-row d-none" data-pev="additional">
                    <td>No. PEV (Tambahan) <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="pev_no_additional" id="pev_no_additional" class="form-control" placeholder="No. PEV">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <small class="text-muted">Gambar Enjin Tambahan</small>
    <div class="responsive m-0 mb-3 mt-3 rounded border p-0">
        <table class="m-0 table p-0">
            <tbody>
                <tr>
                    <td style="width:23%;">Gambar Enjin (Tambahan) <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" name="engine_picture_path_additional" id="engine_picture_path_additional" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png" data-required-when-open="1">
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                    </td>
                </tr>
                <tr>
                    <td>Gambar No. Enjin (Tambahan) <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" name="engine_no_picture_path_additional" id="engine_no_picture_path_additional" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png" data-required-when-open="1">
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                    </td>
                </tr>
                <tr class="pev-row d-none" data-pev="additional">
                    <td>Gambar Penanda Enjin Vesel (PEV) (Tambahan) <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" name="pev_no_picture_path_additional" id="pev_no_picture_path_additional" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                    </td>
                </tr>
                <tr>
                    <td>Gambar Turbo (Tambahan)</td>
                    <td>
                        <input type="file" name="turbo_picture_path_additional" id="turbo_picture_path_additional" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    </td>
                </tr>
                <tr>
                    <td>Gambar Generator (Tambahan)</td>
                    <td>
                        <input type="file" name="generator_picture_path_additional" id="generator_picture_path_additional" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <input type="hidden" name="is_additional_engine" value="1">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Helpers
        function toggleRequired(el, on) {
            el.toggleAttribute('required', !!on);
        }

        function show(el) {
            el.classList.remove('d-none');
        }

        function hide(el) {
            el.classList.add('d-none');
        }

        // --- PEV logic (Main + Additional) ---
        function wirePev(selectId, scope) {
            const sel = document.getElementById(selectId);
            const rows = document.querySelectorAll('.pev-row[data-pev="' + scope + '"]');
            const pevNo = document.getElementById(scope === 'main' ? 'pev_no' : 'pev_no_additional');
            const pevPic = document.getElementById(scope === 'main' ? 'pev_no_picture_path' : 'pev_no_picture_path_additional');

            function update() {
                const val = sel.value;
                const hasPEV = (val === '1'); // <-- flip to (val === '0') if you want "show when Tiada"
                if (hasPEV) {
                    rows.forEach(show);
                    if (pevNo) toggleRequired(pevNo, true);
                    if (pevPic) toggleRequired(pevPic, true);
                } else {
                    rows.forEach(hide);
                    if (pevNo) toggleRequired(pevNo, false);
                    if (pevPic) toggleRequired(pevPic, false);
                }
            }
            sel.addEventListener('change', update);
            update();
        }
        wirePev('has_pev', 'main');
        wirePev('has_pev_additional', 'additional');

        // --- Turbo logic (require turbo picture only if turbo=Ada) ---
        function wireTurbo(selectId, picId) {
            const sel = document.getElementById(selectId);
            const pic = document.getElementById(picId);

            function update() {
                const on = (sel.value === '1');
                if (pic) toggleRequired(pic, on);
            }
            sel.addEventListener('change', update);
            update();
        }
        wireTurbo('engine_has_turbo', 'turbo_picture_path');
        wireTurbo('engine_has_turbo_additional', 'turbo_picture_path_additional');

        // --- Collapsible Additional section: require starred only when open ---
        const wrap = document.getElementById('additionalEngineWrap');
        const starred = wrap.querySelectorAll('[data-required-when-open="1"]');

        function setRequired(on) {
            starred.forEach(el => toggleRequired(el, on));
        }
        setRequired(wrap.classList.contains('show'));

        wrap.addEventListener('show.bs.collapse', function() {
            setRequired(true);
        });
        wrap.addEventListener('hide.bs.collapse', function() {
            setRequired(false);
        });
    });
</script>
