<div class="row mt-3">
    <div class="col-12 mb-2">
        <label class="form-label text-primary">Butiran Kewangan</label>
        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
    </div>
</div>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label mb-0">Nama Bank :</label>
        @if(empty($readonly)) 
            <button 
                    type="button" 
                    class="btn btn-sm btn-primary tambah-bank-btn" 
                    data-form="{{ $formId }}">
                    Tambah Bank
            </button>    
        @endif
    </div>
</div>
<div class="row finance-container" data-form="{{ $formId }}">

    @forelse(($form?->finance ?? []) as $index => $data)
        @if($index != 0)
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Nama Bank {{$index + 1}}:</label>
                </div>
            </div>
        @endif
        <div class="finance-block mb-3">
            <div class="bank-container">
                <input type="hidden" name="finance[{{$index}}][id]" value="{{$data->id}}">
                <input 
                    type="text" 
                    class="form-control mb-2" 
                    name="finance[{{$index}}][bank_name]" 
                    value="{{ $data->bank_name }}"
                    @if(!empty($readonly)) disabled @endif>
                
                <span id="finance_{{ $index }}_bank_name_error" class="text-danger" role="alert">
                    @error("bank_name_{$index}")
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>

            <div class="col-12">
                <label class="form-label d-block mb-2">Penyata Akaun Semasa - 3 Bulan (RM):</label>

                @php
                    $bulanData = $data?->bulan ?? [];
                    $creditData = $data?->credit ?? [];
                    $debitData = $data?->debit ?? [];
                @endphp

                <table class="table table-bordered w-100">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Bil</th>
                            <th style="width: 40%;">Bulan</th>
                            <th style="width: 30%;">Credit (RM)</th>
                            <th style="width: 30%;">Debit (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 3; $i++)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <select class="form-select select2bs5" name="finance[{{$index}}][bulan][{{$i}}]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        @foreach($month as $months)
                                            <option value="{{ $months }}" {{ (isset($bulanData[$i]) && $bulanData[$i] == $months) ? 'selected' : '' }}>
                                                {{ $months }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="finance_{{$index.'_bulan_'.$i}}_error" class="text-danger" role="alert">
                                        @error("finance_$index".'_bulan_'.$i.'_error')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="finance[{{$index}}][credit][{{$i}}]" 
                                        value="{{ $creditData[$i] ?? '' }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="finance_{{$index.'_credit_'.$i}}_error" class="text-danger" role="alert">
                                        @error("finance_$index".'_credit_'.$i)
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="finance[{{$index}}][debit][{{$i}}]" 
                                        value="{{ $debitData[$i] ?? '' }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="finance_{{$index.'_debit_'.$i}}_error" class="text-danger" role="alert">
                                        @error("finance_$index".'_debit_'.$i)
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <label class="form-label d-block mb-2">Rekod transaksi Bulanan :</label>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="finance[{{$index}}][rekod]" id="rekod_aktif_{{$index}}" value="1"
                        {{ $data?->rekod == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="rekod_aktif_{{$index}}">Aktif</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="finance[{{$index}}][rekod]" id="rekod_tidak_aktif_{{$index}}" value="0"
                        {{ $data?->rekod == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="rekod_tidak_aktif_{{$index}}">Tidak Aktif</label>
                </div>
                <span id="finance_{{$index}}_rekod_error" class="text-danger" role="alert">
                    @error("finance_{$index}_rekod")
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
        </div>
    @empty
        <div class="finance-block mb-3">
            <div class="bank-container">
                <input type="hidden" name="finance[0][id]" value="">
                <input type="text" class="form-control mb-2" name="finance[0][bank_name]" value="" @if(!empty($readonly)) disabled @endif>
                <span id="finance_0_bank_name_error" class="text-danger" role="alert"></span>
            </div>

            <div class="col-12">
                <label class="form-label d-block mb-2">Penyata Akaun Semasa - 3 Bulan (RM):</label>
                <table class="table table-bordered w-100">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Bil</th>
                            <th style="width: 25%;">Bulan</th>
                            <th style="width: 20%;">Credit (RM)</th>
                            <th style="width: 20%;">Debit (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 3; $i++)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <select class="form-select select2bs5" name="finance[0][bulan][{{$i}}]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        @foreach($month as $months)
                                            <option value="{{ $months }}">{{ $months }}</option>
                                        @endforeach
                                    </select>
                                    <span id="finance_0_bulan_{{$i}}_error" class="text-danger" role="alert">
                                        @error("finance_0_bulan_$i"."_error")
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="finance[0][credit][{{$i}}]" value="" @if(!empty($readonly)) disabled @endif>
                                    <span id="finance_0_credit_{{$i}}_error" class="text-danger" role="alert">
                                        @error("finance_0_credit_$i"."_error")
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="finance[0][debit][{{$i}}]" value="" @if(!empty($readonly)) disabled @endif>
                                    <span id="finance_0_debit_{{$i}}_error" class="text-danger" role="alert">
                                        @error("finance_0_debit_$i"."_error")
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <label class="form-label d-block mb-2">Rekod transaksi Bulanan :</label>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="finance[0][rekod]" id="rekod_aktif_0" value="1" @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="rekod_aktif_0">Aktif</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="finance[0][rekod]" id="rekod_tidak_aktif_0" value="0" @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="rekod_tidak_aktif_0">Tidak Aktif</label>
                </div>
                <span id="finance_0_rekod_error" class="text-danger" role="alert">
                    @error('finance_0_rekod')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
        </div>
    @endforelse

</div>
