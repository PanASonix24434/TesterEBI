<div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
    <form id="perakuan_form" action="POST">
        <input type="hidden" name="form_type" value="perakuan">

        @csrf
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Perakuan</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12 mb-2 d-flex align-items-start">
                <div class="form-check me-2">
                    <input class="form-check-input" type="checkbox" id="perakuan" name="perakuan" value="1"
                        {{ $form?->perakuan == '1' ? 'checked' : '' }} required>
                </div>
                <label class="form-label" for="perakuan">
                    Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                    Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                    undang-undang boleh dikenakan ke atas saya.
                </label>
            </div>
            <span id="perakuan_error" class="text-danger" role="alert">
                @error('perakuan')
                    <strong>{{ $message }}</strong>
                @enderror
            </span>
        </div>

        <br/>
        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
            <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('dokumen-tab')"> 
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
           
            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)" value="3">
                <i class="fas fa-save"></i> Simpan
            </button>
            <button type="submit" class="btn btn-success btn-sm" onclick="submitForm(event,'submit')" value="3">
                <i class="fas fa-save"></i> Simpan & Hantar
            </button>
            <br/>
        </div>
        <br/>
    </form> 
</div>