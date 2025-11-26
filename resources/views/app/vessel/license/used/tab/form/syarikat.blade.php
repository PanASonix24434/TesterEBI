<div class="col-12">
    <div class="mb-3">
        <label for="name" class="form-label">Nama Pemilik Vesel (Syarikat/Koperasi/Persatuan) : </label> <span class="text-danger">*</span>
        <input class="form-control" name="name" value="{{$form?->name}}" @if(!empty($readonly)) disabled @endif>
        <span id="name_error" class="text-danger" role="alert">
            @error('name')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3 h-100 d-flex flex-column">
        <label for="alamat_semasa" class="form-label">2. Alamat Semasa :</label>
        <input type="text" name="address_1" class="form-control mb-2" value="{{ $form->address_1 ??  auth()->user()->address1 }}" @if(!empty($readonly)) disabled @endif>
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
        <span id="alamat_semasa_error" class="text-danger" role="alert">
            @error('alamat_semasa')
                <strong>{{ $message }}</strong>
            @enderror
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3 d-flex flex-column">
        <div>
            <label for="category_ownership_id" class="form-label">Kategori Pemilikan :</label><span class="text-danger"> *</span>
            <select class="form-select select2bs5" name="category_ownership_id" id="category_ownership_id" @if(!empty($readonly)) disabled @endif>
                <option value="">Pilih Kategori Pemilikan</option>
                @foreach ($category_ownership as $category)
                    <option value="{{$category->id}}" {{ old('category_ownership_id', $form?->category_ownership_id ) == $category->id ? 'selected' : '' }}>
                        {{$category->name}}
                    </option>                
                @endforeach
            </select>
            <span id="category_ownership_id_error" class="text-danger" role="alert">
                @error('category_ownership_id')
                    <strong>{{ $message }}</strong>
                @enderror
            </span>
        </div>
        <div class="mt-3">
            <div class="d-flex align-items-center gap-3 flex-row">
                <label class="form-label d-block mb-2">Status Bumiputera :</label>
            
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="bumiputera" id="bumiputera_ya" value="1"
                        {{ old('bumiputera', $form?->bumiputera) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="bumiputera_ya">Ya</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="bumiputera" id="bumiputera_tidak" value="0"
                        {{ old('bumiputera', $form?->bumiputera) == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="bumiputera_tidak">Tidak</label>
                </div>
            </div>
            <span id="bumiputera_error" class="text-danger" role="alert">
                @error('bumiputera')
                    <strong>{{ $message }}</strong>
                @enderror
            </span>
        </div>
    </div>
</div>
<div class="col-6">
    <br>
    <div class="mb-3">
        <label for="poskod" class="form-label">Poskod : </label>
        <input type="text" id="poskod" name="poskod" class="form-control" style="text-transform: uppercase" value="{{$form?->poskod}}" @if(!empty($readonly)) disabled @endif />
        <span id="poskod_error" class="text-danger" role="alert">
            @error('poskod')
                <strong>{{ $message }}</strong>
            @enderror   
        </span>
    </div>
                                    
</div>
<div class="col-6">
    <br>
    <!-- ICNo -->
    <div class="mb-3">
        <label for="phone_no" class="form-label">No. Telefon (Bimbit): </label>
        <input type="text" id="phone_no" name="phone_no" class="form-control" style="text-transform: uppercase" value="{{$form?->phone_no}}" @if(!empty($readonly)) disabled @endif />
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
        <select  name="district_id" class="select2bs5 form-control" @if(!empty($readonly)) disabled @endif>
            <option value="">Pilih Daerah</option>
            @foreach($district as $item)
                <option value="{{ $item->id }}" {{ old('district_id', $form?->district_id ?? auth()->user()->district) == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <span id="district_id_error" class="text-danger" role="alert">
            @error('district_id')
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
        <label  class="form-label">Negeri : </label>
        <select  name="state_id" class="form-select select2bs5" @if(!empty($readonly)) disabled @endif>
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
    <div class="mb-3">
        <label for="fax_no" class="form-label">No. Faks: </label>
        <input type="text" id="fax_no" name="fax_no" class="form-control" style="text-transform: uppercase" value="{{$form?->fax_no}}" @if(!empty($readonly)) disabled @endif />
        <span id="fax_no_error" class="text-danger" role="alert">
            @error('fax_no')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6"></div>
<div class="col-6">
    <div class="mb-3">
        <label for="email" class="form-label">Alamat Email (Pejabat): </label>
        <input type="text" id="email" name="email" class="form-control" style="" value="{{$form?->email}}" @if(!empty($readonly)) disabled @endif />
        <span id="email_error" class="text-danger" role="alert">
            @error('email')
                <strong>{{ $message }}</strong>
            @enderror  
            <strong>Emel ini digunakan untuk semua urusan pelesenan. Sila Pastikan emel ini sentiasa aktif.Sebarang perubahan emel perlu dikemaskini di bahagian profil syarikat.</strong>
        </span>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-2">
        <label class="form-label text-primary">Sijil Pendaftaran Perniagaan/Syarikat</label>
        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
    </div>
</div>

<div class="col-12">
    <div class="mb-3">
        <label for="company_reg_no" class="form-label">No. Pendaftaran Perniagaan/Syarikat: </label>
        <input type="text" id="company_reg_no" name="company_reg_no" class="form-control" style="text-transform: uppercase" value="{{$form?->company_reg_no}}" @if(!empty($readonly)) disabled @endif />
        <span id="company_reg_no_error" class="text-danger" role="alert">
            @error('company_reg_no')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="company_reg_start" class="form-label">Tarikh Pendaftaran Syarikat : </label>
        <input type="date" id="company_reg_start" name="company_reg_start" class="form-control"  value="{{$form?->company_reg_start}}" @if(!empty($readonly)) disabled @endif />
        <span id="company_reg_start_error" class="text-danger" role="alert">
            @error('company_reg_start')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="col-6">
    <div class="mb-3">
        <label for="company_reg_end" class="form-label">Tarikh Luput Pendaftaran: </label>
        <input type="date" id="company_reg_end" name="company_reg_end" class="form-control"  value="{{$form?->company_reg_end}}" @if(!empty($readonly)) disabled @endif />
        <span id="company_reg_end_error" class="text-danger" role="alert">
            @error('company_reg_end')
                    <strong>{{ $message }}</strong>
            @enderror  
        </span>
    </div>
</div>
<div class="mt-3">
    <label class="form-label d-block mb-2">Status Perniagaan Semasa :</label>

    <div class="form-check form-check-inline mb-0">
        <input class="form-check-input" type="radio" name="company_status" id="company_status_active" value="1"
            {{ old('company_status', $form?->company_status) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
        <label class="form-check-label" for="company_status_active">Aktif</label>
    </div>
    <div class="form-check form-check-inline mb-0">
        <input class="form-check-input" type="radio" name="company_status" id="company_status_inactive" value="0"
            {{ old('company_status', $form?->company_status) == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
        <label class="form-check-label" for="company_status_inactive">Tidak Aktif</label>
    </div>
    <span id="company_status_error" class="text-danger" role="alert">
        @error('company_status')
            <strong>{{ $message }}</strong>
        @enderror
    </span>
</div>
<div class="row mt-3">
    <div class="col-12 mb-2">
        <label class="form-label text-primary">Pemegang Saham/Pengarah Syarikat/Pemunya Benefisial</label>
        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
    </div>
</div>

<div class="row align-items-center mb-2">
    <div class="col">
        <label class="form-label d-block mb-2">Senarai Pemegang Saham:</label>
    </div>
    
    @if (empty($readonly))
        <div class="col-auto text-end">
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow('pemegang')">Tambah</button>
        </div>
    @endif
</div>
@php
    $pemegang = $form?->shareholders ?? [];
@endphp
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped" id="table-pemegang">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Pemegang Saham</th>
                <th>No. Kad Pengenalan</th>
                <th>Peratus Saham</th>
                @if(empty($readonly))
                    <th style="width: 10%;">Tindakan</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($pemegang as $index => $a)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><input type="text" name="pemegang_name[]" class="form-control" value="{{$a->name}}" @if(!empty($readonly)) disabled @endif></td>
                    <td><input type="text" name="pemegang_ic_no[]" class="form-control" value="{{$a->ic_no}}" @if(!empty($readonly)) disabled @endif></td>
                    <td><input type="number" name="pemegang_share_percent[]" class="form-control" min="0" max="100" value="{{$a->share_percent}}" @if(!empty($readonly)) disabled @endif></td>
                    @if(empty($readonly))
                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                    @endif
                </tr>
            @empty
                <td>1</td>
                <td><input type="text" name="pemegang_name[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                <td><input type="text" name="pemegang_ic_no[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                <td><input type="number" name="pemegang_share_percent[]" class="form-control" min="0" max="100" @if(!empty($readonly)) disabled @endif></td>
                @if(empty($readonly))
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                @endif
            @endforelse
        </tbody>
    </table>
</div>
@php
    $pengarah = $form?->directors ?? [];
@endphp
<div class="row align-items-center mb-2">
    <div class="col">
        <label class="form-label d-block mb-2">Senarai Pengarah Syarikat:</label>
    </div>
    @if (empty($readonly))
        <div class="col-auto text-end">
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow('pengarah')">Tambah</button>
        </div>
    @endif
</div>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped" id="table-pengarah">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Pengarah Syarikat</th>
                <th>No. Kad Pengenalan</th>
                @if(empty($readonly))
                    <th style="width: 10%;">Tindakan</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($pengarah as $index => $a)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><input type="text" name="pengarah_name[]" class="form-control" value="{{$a->name}}" @if(!empty($readonly)) disabled @endif></td>
                    <td><input type="text" name="pengarah_ic_no[]" class="form-control" value="{{$a->ic_no}}" @if(!empty($readonly)) disabled @endif></td>
                    @if(empty($readonly))
                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                    @endif
                </tr>
            @empty
                <td>1</td>
                <td><input type="text" name="pengarah_name[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                <td><input type="text" name="pengarah_ic_no[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                @if(empty($readonly))
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                @endif
            @endforelse
        </tbody>
    </table>
</div>
@php
    $benefisial = $form?->beneficialOwners ?? [];
@endphp
<div class="row align-items-center mb-2">
    <div class="col">
        <label class="form-label d-block mb-2">Senarai Pemunya Benefisial:</label>
    </div>
    @if (empty($readonly))
        <div class="col-auto text-end">
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow('benefisial')">Tambah</button>
        </div>
    @endif
</div>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped" id="table-benefisial">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Pemunya Benefisial</th>
                <th>No. Kad Pengenalan</th>
                @if(empty($readonly))
                    <th style="width: 10%;">Tindakan</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($benefisial as $index => $a)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><input type="text" name="benefisial_name[]" class="form-control" value="{{$a->name}}" @if(!empty($readonly)) disabled @endif></td>
                    <td><input type="text" name="benefisial_ic_no[]" class="form-control" value="{{$a->ic_no}}" @if(!empty($readonly)) disabled @endif></td>
                    @if(empty($readonly))
                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                    @endif
                </tr>
            @empty
                <td>1</td>
                <td><input type="text" name="benefisial_name[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                <td><input type="text" name="benefisial_ic_no[]" class="form-control" @if(!empty($readonly)) disabled @endif></td>
                @if(empty($readonly))
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
                @endif
            @endforelse
        </tbody>
    </table>
</div>

{{-- @include($prefix_view.'tab.form.penglibatan',['formId'=>'syarikat']) --}}
@include($prefix_view.'tab.form.kewangan',['formId'=>'syarikat'])

<script>
    function addRow(target) {
        const table = document.querySelector(`#table-${target} tbody`);
        const rowCount = table.rows.length + 1;

        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${rowCount}</td>
            <td><input type="text" name="${target}_name[]" class="form-control" required></td>
            <td><input type="text" name="${target}_ic_no[]" class="form-control" required></td>
            ${target === 'pemegang' 
                ? `<td><input type="number" name="${target}_share_percent[]" class="form-control" min="0" max="100" required></td>`
                : ''
            }
            <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Buang</button></td>
        `;
        table.appendChild(row);
    }

    function removeRow(button) {
        const row = button.closest("tr");
        const tbody = row.closest("tbody");
        row.remove();

        Array.from(tbody.rows).forEach((tr, index) => {
            tr.cells[0].textContent = index + 1;
        });
    }
</script>
