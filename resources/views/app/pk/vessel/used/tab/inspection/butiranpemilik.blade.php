<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-user" role="tabpanel" aria-labelledby="inspection-user-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Maklumat Pemilik</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    
    <form id="butiran_pemilik" action="POST">
        <input type="hidden" name="form_type" value="butiran_pemilik">

        <div class="row">
            <div class="col-6">
                <div class="mb-6">
                    <label for="vessel" class="form-label me-3 mb-0">No. Pendaftaran vesel:</label>
                    <input class="form-control" type="text" value="{{$form->vessel->vessel_no}}" disabled>
                </div>    
            </div>
            <div class="col-6">
                <div class="mb-6">
                    <label for="vessel" class="form-label me-3 mb-0">Pengkalan :</label>
                    <input class="form-control" type="text" value="{{$form->information->shipyard_other_name}}" disabled>
                </div>    
            </div>
            <div class="col-6">
                <div class="mb-6">
                    <label for="vessel" class="form-label me-3 mb-0">Nama Pemilik Vesel:</label>
                    <input class="form-control" type="text" value="{{$form->name}}" disabled>
                </div>    
            </div>
            <div class="col-6">
                <div class="mb-6">
                    <label for="vessel" class="form-label me-3 mb-0">No K/P / No. Pendaftaran Syarikat:</label>
                    <input class="form-control" type="text" value="{{$form->company_reg_no ?? $form->user->username}}" disabled>
                </div>    
            </div>
        </div>
    </form>
    @if(!$readonly)
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-dark btn-sm" onclick="window.history.back()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('inspection-maklumat-tab')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
            
        </div>
    @endif
</div>

