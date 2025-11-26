<div class="col-6">
    <div class="mb-3">
        <label for="name" class="form-label">Nama Pemilik Vesel : </label> <span class="text-danger">*</span>
        <input class="form-control" name="name" value="{{$form->user->name ?? auth()->user()->name}}" @if(!empty($readonly)) disabled @endif >
        <span id="name_error" class="text-danger" role="alert">
            @error('name')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3 h-100 d-flex flex-column">
        <label for="no_kp" class="form-label">No. Kad Pengenalan :</label>
        <input class="form-control" name="no_kp" value="{{$form->user->username ?? auth()->user()->username}}" @if(!empty($readonly)) disabled @endif >
        <span id="no_kp_error" class="text-danger" role="alert">
            @error('no_kp')
                <strong>{{ $message }}</strong>
            @enderror
        </span>
    </div>
</div>
<div class="col-6">
    <div>
        <label for="category" class="form-label">Alamat Semasa :</label><span class="text-danger"> *</span>
        <input type="text" name="address_1" class="form-control mb-2" value="{{ $form->address_1 ?? auth()->user()->address1 }}" @if(!empty($readonly)) disabled @endif>
        <span id="address_1_error" class="text-danger" role="alert">
            @error('address_1')
                <strong>{{ $message }}</strong>
            @enderror
        </span>
        <input type="text" name="address_2" class="form-control" value="{{ $form->address_2 ?? auth()->user()->address2 }}" @if(!empty($readonly)) disabled @endif>
        <span id="address_2_error" class="text-danger" role="alert">
            @error('address_1')
                <strong>{{ $message }}</strong>
            @enderror
        </span>
        
    </div>      
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="age" class="form-label">Umur : </label>
        <input type="text" id="age" name="age" class="form-control" style="text-transform: uppercase" value="{{auth()->user()->AgeFromUsername}}"  @if(!empty($readonly)) disabled @endif  />
        <span id="age_error" class="text-danger" role="alert">
            @error('age')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>
                                    
</div>
<div class="col-6">
    <!-- ICNo -->
    <div class="mb-3">
        <label for="poskod" class="form-label">Poskod: </label>
        <input type="text" id="poskod" name="poskod" class="form-control" style="text-transform: uppercase" value="{{$form->poskod ?? auth()->user()?->postcode}}" @if(!empty($readonly)) disabled @endif  />
        <span id="poskod_error" class="text-danger" role="alert">
            @error('poskod')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>
</div>
<div class="col-6">
    <!-- ICNo -->
    <div class="mb-3">
        <label for="phone_no" class="form-label">No. Telefon (Bimbit): </label>
        <input type="text" id="phone_no" name="phone_no" class="form-control" style="text-transform: uppercase" value="{{$form?->phone_no ?? auth()->user()->mobile_contact_number}}" @if(!empty($readonly)) disabled @endif  />
        <span id="phone_no_error" class="text-danger" role="alert">
            @error('phone_no')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="district" class="form-label">Daerah : </label>
        <select id="district" name="district_id" class="select2bs5 form-control" @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Daerah</option>
            @foreach($district as $item)
            <option value="{{ $item->id }}" {{ old('district', $form?->district_id ?? auth()->user()->district) == $item->id ? 'selected' : '' }}>
                {{ $item->name }}
            </option>
            @endforeach
        </select>
        <span id="district_error" class="text-danger" role="alert">
            @error('district')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>                                       
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="office_no" class="form-label">No. Telefon (Pejabat): </label>
        <input type="text" id="office_no" name="office_no" class="form-control" style="text-transform: uppercase" value="{{$form?->office_no}}" @if(!empty($readonly)) disabled @endif />
        <span id="office_no_error" class="text-danger" role="alert">
            @error('office_no')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="state" class="form-label">Negeri : </label>
        <select id="state" name="state_id" class="select2bs5 form-control" @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Negeri</option>
            @foreach($states as $item)
                <option value="{{ $item->id }}" {{ old('state_id', $form?->state_id ?? auth()->user()->state_id) == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <span id="state_id_error" class="text-danger" role="alert">
            @error('state_id')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>                                       
</div>
<div class="col-6">
    <div class="">
        <label class="form-label d-block mb-2">Status Bumiputera :</label>
    
        <div class="form-check form-check-inline mb-0">
            <input class="form-check-input" type="radio" name="bumiputera" id="bumiputera_ya" value="1"
                {{  ($form?->bumiputera ?? auth()->user()->bumiputera_type) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
            <label class="form-check-label" for="bumiputera_ya">Ya</label>
        </div>
        <div class="form-check form-check-inline mb-0">
            <input class="form-check-input" type="radio" name="bumiputera" id="bumiputera_tidak" value="0"
                {{ ($form?->bumiputera ?? auth()->user()->bumiputera_type) == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
            <label class="form-check-label" for="bumiputera_tidak">Tidak</label>
        </div>
    </div>
    <span id="bumiputera_error" class="text-danger" role="alert">
        @error('bumiputera')
            <strong>{{ $message }}</strong>
        @enderror
    </span>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="religion_id" class="form-label">Agama : </label>
        <select id="religion_id" name="religion_id" class="select2bs5 form-control " @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Agama</option>
            @foreach($religion as $item)
                <option value="{{ $item->id }}" {{ old('religion_id', $form?->religion_id) == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <span id="religion_id_error" class="text-danger" role="alert">
            @error('religion_id')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>                                       
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="race_id" class="form-label">Bangsa : </label>
        <select id="race_id" name="race_id" class="select2bs5 form-control " @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Bangsa</option>
            @foreach($race as $item)
                <option value="{{ $item->id }}" {{ old('race_id', $form?->race_id) == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <span id="race_id_error" class="text-danger" role="alert">
            @error('race_id')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>  
</div>
<div class="col-6">
        <div class="">
        <label class="form-label d-block mb-2">Status Oku :</label>
    
        <div class="form-check form-check-inline mb-0">
            <input class="form-check-input" type="radio" name="oku" id="oku_ya" value="1"
                {{ old('oku', $form?->oku) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
            <label class="form-check-label" for="oku_ya">Ya</label>
        </div>
        <div class="form-check form-check-inline mb-0">
            <input class="form-check-input" type="radio" name="oku" id="oku_tidak" value="0"
                {{ old('oku', $form?->oku) == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
            <label class="form-check-label" for="oku_tidak">Tidak</label>
        </div>
    </div>
    <span id="oku_error" class="text-danger" role="alert">
        @error('oku')
            <strong>{{ $message }}</strong>
        @enderror
    </span>
    <div class="mb-3">
        <label for="marital_id" class="form-label">Status Perkahwinan : </label>
        <select id="marital_id" name="marital_id" class="select2bs5 form-control " @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Status Perkahwinan</option>
            @foreach($maritial as $item)
                <option value="{{ $item->id }}" {{ old('marital_id', $form?->marital_id) == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <span id="marital_id_error" class="text-danger" role="alert">
            @error('marital_id')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="email" class="form-label">Alamat Email : </label>
        <input type="text" id="email" name="email" class="form-control" style="" value="{{$form?->email ?? auth()->user()->email}}" @if(!empty($readonly)) disabled @endif />
        <span id="email_error" class="text-danger" role="alert">
            @error('email')
                <strong>{{ $message }}</strong>
            @enderror  
            <strong>Emel ini digunakan untuk semua urusan pelesenan. Sila Pastikan emel ini sentiasa aktif.Sebarang perubahan emel perlu dikemaskini di bahagian profil syarikat.</strong>
        </span>
    </div>
</div>
<div class="col-6">
        
</div>
{{-- @include($prefix_view.'tab.form.penglibatan',['formId'=>'individu']) --}}
@include($prefix_view.'tab.form.kewangan',['formId'=>'individu'])

