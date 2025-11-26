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
                            {{ old('type', $form?->type) == 'individu' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                        <label class="form-check-label" for="type_individu">Individu</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="type_syarikat" value="syarikat" onchange="toggleForm(this.id)"
                            {{ old('type', $form?->type) == 'syarikat' ? 'checked' : '' }}  @if(!empty($readonly)) disabled @endif>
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
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('pemohon-tab')">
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

        document.querySelectorAll('.tambah-bank-btn').forEach(function(button) {
            button.addEventListener('click', function () {
                const formId = this.dataset.form;
                const container = document.querySelector('.bank-container[data-form="' + formId + '"]');
                
                if (!container) {
                    console.warn('No bank container found for form ID:', formId);
                    return;
                }

                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'bank_name[]';
                input.className = 'form-control mb-2';

                container.appendChild(input);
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
    
</script>

