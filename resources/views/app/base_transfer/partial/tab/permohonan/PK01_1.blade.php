<!-- Permohonan -->

<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label class="form-label" for="address1">Alamat Pemilik Vesel <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="address1" name="address1" style="text-transform: uppercase" value="{{$baseTransferApp->address1}}" disabled/>
            <input type="text" class="form-control" id="address2" name="address2" style="text-transform: uppercase" value="{{$baseTransferApp->address2}}" disabled/>
            <input type="text" class="form-control" id="address3" name="address3" style="text-transform: uppercase" value="{{$baseTransferApp->address3}}" disabled/>
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label for="postcode" class="form-label">Poskod <span style="color:red;">*</span></label>
            <input type="number" class="form-control" id="postcode" name="postcode" maxlength="5" minlength="5" min="0" value="{{$baseTransferApp->postcode}}" disabled/>
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label for="city" class="form-label">Bandar : </label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->city}}" disabled/>
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label class="form-label" for="selOwnerState">Negeri <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->owner_state_id != null ? Helper::getCodeMasterNameById($baseTransferApp->owner_state_id) : '-'}}"  disabled/>
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label class="form-label" for="selOwnerDistrict">Daerah <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->owner_district_id != null ? Helper::getCodeMasterNameById($baseTransferApp->owner_district_id) : '-'}}"  disabled/>
        </div>
    </div>
</div>
<hr/>
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label class="form-label" for="selVessel">Senarai Vesel <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$vessel->registration_no}}"  disabled/>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label" for="oriState">Negeri Asal</label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->ori_state_id != null ? Helper::getCodeMasterNameById($baseTransferApp->ori_state_id) : '-'}}"  disabled/>
        </div>
        <div class="mb-3">
            <label class="form-label" for="oriDistrict">Daerah Asal</label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->ori_district_id != null ? Helper::getCodeMasterNameById($baseTransferApp->ori_district_id) : '-'}}"  disabled/>
        </div>
        <div class="mb-3">
            <label class="form-label" for="oriBase">Pangkalan Asal</label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->ori_base_id != null ? optional(App\Models\LandingBase::withTrashed()->find($baseTransferApp->ori_base_id))->name : '-'}}"  disabled/>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label" for="selState">Negeri Baru <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->transfer_state_id != null ? Helper::getCodeMasterNameById($baseTransferApp->transfer_state_id) : '-'}}" disabled />
        </div>
        <div class="mb-3">
            <label class="form-label" for="selDistrict">Daerah Baru <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->transfer_district_id != null ? Helper::getCodeMasterNameById($baseTransferApp->transfer_district_id) : '-'}}"  disabled/>
        </div>
        <div class="mb-3">
            <label class="form-label" for="selBase">Pangkalan Baru <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$baseTransferApp->transfer_base_id != null ? App\Models\LandingBase::withTrashed()->find($baseTransferApp->transfer_base_id)->name : '-'}}"  disabled/>
        </div>
    </div>
</div>
<hr/>
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label class="form-label" for="reason">Sebab Memohon Pangkalan Baru <span style="color: red;">*</span></label>
            <textarea  class="form-control"id="reason" name="reason" rows="4" style="text-transform: uppercase" disabled>{{$baseTransferApp->reason}}</textarea>
        </div>
    </div>
</div>