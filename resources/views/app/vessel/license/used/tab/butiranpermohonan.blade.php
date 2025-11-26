<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="user" role="tabpanel" aria-labelledby="user-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Butiran Am Permohon</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="mb-6">
                <div class="d-flex align-items-center mb-3">
                    <label for="vessel" class="form-label me-3 mb-0">Jenis Pemilikan:</label>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="radio" name="type" id="type_individu" value="individu" onchange="toggleForm(this.id)"
                            {{  ($form?->type ?? 'individu') == 'individu' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                        <label class="form-check-label" for="type_individu">Individu</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="type_syarikat" value="syarikat" onchange="toggleForm(this.id)"
                            {{ $form?->type == 'syarikat' ? 'checked' : '' }}  @if(!empty($readonly)) disabled @endif>
                        <label class="form-check-label" for="type_syarikat">Syarikat</label>
                    </div>
                </div>
            </div>    
        </div>
        
        <form id="syarikat_form" class="row" style="display: none;">
            <input type="hidden" name="form_type" value="syarikat">
            @include($prefix_view.'tab.form.syarikat')
        </form>
        <form id="individu_form" class="row" style="display:none">
            <input type="hidden" name="form_type" value="individu">
            @include($prefix_view.'tab.form.individu')
        </form>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="check()"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>
<script>
    function toggleForm(selectedId) {
        document.getElementById('individu_form').style.display = 'none';
        document.getElementById('syarikat_form').style.display = 'none';

        if (selectedId === 'type_individu') {
            document.getElementById('individu_form').style.display = 'flex';
        } else if (selectedId === 'type_syarikat') {
            document.getElementById('syarikat_form').style.display = 'flex';
        }
    }

    function check(){
        const selectedType = document.querySelector('input[name="type"]:checked');
        if (selectedType) {
            nextTab('maklumat-tab')
        } else {
            showAlert("error", "Sila Pilih Jenis Pemilikan.", "Ralat Pengesahan");
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        const selected = document.querySelector('input[name="type"]:checked');
        if (selected) {
            toggleForm(selected.id);
        }
        document.querySelectorAll('.terlibat-radio').forEach(function (radio) {
            radio.addEventListener('change', function () {
                const formId = this.dataset.form;
                console.log(formId);
                const additionalFields = document.querySelector('.additional-fields[data-form="' +formId+ '"]');
                

                if (this.value === '1') {
                    additionalFields.style.display = 'block';
                
                } else {
                    additionalFields.style.display = 'none';
                }
            });

            if (radio.checked) {
                radio.dispatchEvent(new Event('change'));
            }
        });
        window.months = @json($month);
        window.readonly = {{ !empty($readonly) ? 'true' : 'false' }};

        document.querySelectorAll('.tambah-bank-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                const formId = this.dataset.form;
                const container = document.querySelector('.finance-container[data-form="' + formId + '"]');

                if (!container) {
                    console.warn('No bank container found for form ID:', formId);
                    return;
                }

                const index = container.querySelectorAll('.finance-block').length;

                const bankBlock = document.createElement('div');
                bankBlock.className = 'finance-block mb-3';

                bankBlock.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Nama Bank ${index + 1} :</label>

                        ${!window.readonly ? `
                            <button type="button" class="btn btn-danger btn-sm delete-bank-btn">
                                Hapus
                            </button>
                        ` : ''}
                    </div>

                    <div class="bank-container">
                        <input type="hidden" name="finance[${index}][id]" value="">
                        <input 
                            type="text" 
                            class="form-control mb-2" 
                            name="finance[${index}][bank_name]" 
                            value=""
                            ${window.readonly ? 'disabled' : ''}>
                        <span id="finance_${index}_bank_name_error" class="text-danger" role="alert"></span>
                    </div>

                    <div class="col-12">
                        <label class="form-label d-block mb-2">Penyata Akaun Semasa - 3 Bulan (RM):</label>

                        <table class="table table-bordered w-100">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">Bil</th>
                                    <th style="width: 55%;">Bulan</th>
                                    <th style="width: 20%;">Credit (RM)</th>
                                    <th style="width: 20%;">Debit (RM)</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${Array.from({ length: 3 }).map((_, i) => `
                                    <tr>
                                        <td>${i + 1}</td>

                                        <td>
                                            <select class="form-select select2bs5" name="finance[${index}][bulan][${i}]"
                                                ${window.readonly ? 'disabled' : ''}>
                                                <option value="">Sila Pilih</option>
                                                ${window.months.map(m => `<option value="${m}">${m}</option>`).join('')}
                                            </select>
                                            <span id="finance_${index}_bulan_${i}_error" class="text-danger"></span>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" 
                                                name="finance[${index}][credit][${i}]"
                                                ${window.readonly ? 'disabled' : ''}>
                                            <span id="finance_${index}_credit_${i}_error" class="text-danger"></span>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" 
                                                name="finance[${index}][debit][${i}]"
                                                ${window.readonly ? 'disabled' : ''}>
                                            <span id="finance_${index}_debit_${i}_error" class="text-danger"></span>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <label class="form-label d-block mb-2">Rekod transaksi Bulanan :</label>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="finance[${index}][rekod]" id="rekod_aktif_${index}" value="1"
                                ${window.readonly ? 'disabled' : ''}>
                            <label class="form-check-label" for="rekod_aktif_${index}">Aktif</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="finance[${index}][rekod]" id="rekod_tidak_aktif_${index}" value="0"
                                ${window.readonly ? 'disabled' : ''}>
                            <label class="form-check-label" for="rekod_tidak_aktif_${index}">Tidak Aktif</label>
                        </div>
                        <span id="finance_${index}_rekod_error" class="text-danger"></span>
                    </div>
                `;

                // Add block
                container.appendChild(bankBlock);

                // Select2 activation
                $(bankBlock).find('.select2bs5').select2({ theme: 'bootstrap-5' });

                // DELETE button
                if (!window.readonly) {
                    const delBtn = bankBlock.querySelector('.delete-bank-btn');
                    if (delBtn) {
                        delBtn.addEventListener('click', function () {
                            bankBlock.remove();
                            reindexFinance(container);
                        });
                    }
                }

                // Reindex after add
                reindexFinance(container);
            });
        });

        document.querySelectorAll('.lain-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const formId = this.dataset.form;
                const lainInput = document.querySelector('.lain-input[data-form="' + formId + '"]');
                lainInput.style.display = this.checked ? 'block' : 'none';
            });
        });
    });
    
    function reindexFinance(container) {
        const blocks = container.querySelectorAll('.finance-block');

        blocks.forEach((block, newIndex) => {

            // Update title
            block.querySelector('.form-label.mb-0').textContent = `Nama Bank ${newIndex + 1} :`;

            // ID
            block.querySelector('input[name^="finance["]').name = `finance[${newIndex}][id]`;

            // Bank name
            block.querySelector('input[name$="[bank_name]"]').name = `finance[${newIndex}][bank_name]`;

            // Bulan
            block.querySelectorAll('select[name*="[bulan]"]').forEach((el, i) => {
                el.name = `finance[${newIndex}][bulan][${i}]`;
            });

            // Credit
            block.querySelectorAll('input[name*="[credit]"]').forEach((el, i) => {
                el.name = `finance[${newIndex}][credit][${i}]`;
            });

            // Debit
            block.querySelectorAll('input[name*="[debit]"]').forEach((el, i) => {
                el.name = `finance[${newIndex}][debit][${i}]`;
            });

            // Rekod radio
            block.querySelector('input[value="1"]').name = `finance[${newIndex}][rekod]`;
            block.querySelector('input[value="0"]').name = `finance[${newIndex}][rekod]`;

            block.querySelector('input[value="1"]').id = `rekod_aktif_${newIndex}`;
            block.querySelector('label[for^="rekod_aktif"]').setAttribute("for", `rekod_aktif_${newIndex}`);

            block.querySelector('input[value="0"]').id = `rekod_tidak_aktif_${newIndex}`;
            block.querySelector('label[for^="rekod_tidak_aktif"]').setAttribute("for", `rekod_tidak_aktif_${newIndex}`);
        });
    }
</script>

