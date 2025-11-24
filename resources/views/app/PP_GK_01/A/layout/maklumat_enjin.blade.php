<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="maklumat_enjin" role="tabpanel" aria-labelledby="maklumat_enjin-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Maklumat Enjin</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>

    <form id="form_maklumat_enjin" action="POST">
        <input type="hidden" name="form_type" value="form_maklumat_enjin">
        <div class="row">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td style="width: 30%">Jenis Enjin</td>
                        <td>
                            <select class="form-select select2bs5" name="engine_type" id="engine_type" onchange="onEngineTypeChange(this.value)" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="enjin_dalam" {{ ($form?->engine_type ?? '') == 'enjin_dalam' ? 'selected' : '' }}>Enjin Dalam</option>
                                <option value="enjin_sangkut" {{ ($form?->engine_type ?? '') == 'enjin_sangkut' ? 'selected' : '' }}>Enjin Sangkut</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Container for all engines -->
            <div id="engine_container"></div>

            <script>
                const isReadonly = @json($readonly ?? false);

                let engineType = '';
                let engineCount = 0;

                function onEngineTypeChange(type) {
                    const container = document.getElementById('engine_container');
                    container.innerHTML = '';
                    engineType = type;
                    engineCount = 0;

                    if (!type) return;

                    if (type === 'enjin_dalam') {
                        addEngine(false); // only one, no number
                    } else if (type === 'enjin_sangkut') {
                        addEngine(true);
                    }
                }

                function addEngine(showNumber = true) {
                    const container = document.getElementById('engine_container');
                    engineCount++;

                    const wrapper = document.createElement('div');
                    wrapper.classList.add('row', 'mb-3');
                    wrapper.dataset.index = engineCount;

                    const title = showNumber ? `Enjin ${engineCount}` : `Enjin`;

                    let buttonHTML = '';
                    if (!isReadonly) {
                        if (engineType === 'enjin_sangkut' && engineCount > 1) {
                            buttonHTML += `<button type="button" class="btn btn-danger btn-sm me-1" onclick="deleteEngine(this)">Padam</button>`;
                        }
                        if (engineType === 'enjin_sangkut' && engineCount < 2) {
                            buttonHTML += `<button type="button" class="btn btn-primary btn-sm" onclick="addMoreEngine()">Tambah</button>`;
                        }
                    }

                    wrapper.innerHTML = `
                        <div class="col-12">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr style="background-color:#f9f9f9;">
                                        <th colspan="2" class="fw-bold">
                                            <div class="d-flex justify-content-between align-items-center w-100">
                                                <span class="title">${title}</span>
                                                <div class="button-group">
                                                    ${buttonHTML}
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="width: 30%">Jenama Enjin</td>
                                        <td><input type="text" name="engine_brand[]" class="form-control" ${isReadonly ? 'readonly' : ''}></td>
                                    </tr>
                                    <tr>
                                        <td>Model Enjin</td>
                                        <td><input type="text" name="engine_model[]" class="form-control" ${isReadonly ? 'readonly' : ''}></td>
                                    </tr>
                                    <tr>
                                        <td>Kuasa Kuda (hp)</td>
                                        <td><input type="text" name="engine_horse_power[]" class="form-control" ${isReadonly ? 'readonly' : ''}></td>
                                    </tr>
                                    <tr>
                                        <td>No. Siri Enjin</td>
                                        <td><input type="text" name="engine_serial_number[]" class="form-control" ${isReadonly ? 'readonly' : ''}></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    `;

                    container.appendChild(wrapper);
                }

                function addMoreEngine() {
                    if (engineCount >= 2) {
                        alert('Maksimum 2 enjin sahaja dibenarkan.');
                        return;
                    }
                    addEngine(true);
                    updateButtons();
                }

                function deleteEngine(btn) {
                    btn.closest('.row').remove();
                    engineCount--;
                    renumberEngines();
                    updateButtons();
                }

                function renumberEngines() {
                    document.querySelectorAll('#engine_container .row').forEach((row, i) => {
                        const title = row.querySelector('thead span');
                        if (title) title.textContent = `Enjin ${i + 1}`;
                    });
                }

                function updateButtons() {
                    if (isReadonly) return; // 👈 Skip if readonly

                    document.querySelectorAll('#engine_container .button-group').forEach(btnGroup => {
                        const row = btnGroup.closest('.row');
                        let buttonsHTML = '';

                        // Only show "Padam" if more than 1 engine
                        if (engineType === 'enjin_sangkut' && engineCount > 1) {
                            buttonsHTML += `<button type="button" class="btn btn-danger btn-sm me-1" onclick="deleteEngine(this)">Padam</button>`;
                        }

                        // Only show "Tambah" on last engine if less than 2
                        if (engineType === 'enjin_sangkut' && row === row.parentNode.lastElementChild && engineCount < 2) {
                            buttonsHTML += `<button type="button" class="btn btn-primary btn-sm" onclick="addMoreEngine()">Tambah</button>`;
                        }

                        btnGroup.innerHTML = buttonsHTML;
                    });
                }

                document.addEventListener('DOMContentLoaded', function() {
                    // Load PHP values into JS
                    const form = @json($form ?? []);
                    const engineType = form.engine_type ?? '';
                    const engineBrands = form.engine_brand ?? [];
                    const engineModels = form.engine_model ?? [];
                    const horsePowers = form.engine_horse_power ?? [];
                    const serialNumbers = form.engine_serial_number ?? [];

                    // Initialize type
                    onEngineTypeChange(engineType);

                    // Fill in existing values
                    if (engineType === 'enjin_dalam' && engineBrands.length) {
                        fillEngineFields(0, engineBrands[0], engineModels[0], horsePowers[0], serialNumbers[0]);
                    } else if (engineType === 'enjin_sangkut' && engineBrands.length) {
                        engineBrands.forEach((brand, i) => {
                            if (i > 0) addMoreEngine();
                            fillEngineFields(i, brand, engineModels[i], horsePowers[i], serialNumbers[i]);
                        });
                    }
                });

                function fillEngineFields(index, brand, model, hp, serial) {
                    const rows = document.querySelectorAll('#engine_container .row');
                    if (rows[index]) {
                        const inputs = rows[index].querySelectorAll('input');
                        inputs[0].value = brand || '';
                        inputs[1].value = model || '';
                        inputs[2].value = hp || '';
                        inputs[3].value = serial || '';
                    }
                }
            </script>


        </div>
    </form>
  
    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('{{$prevtab}}')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>

