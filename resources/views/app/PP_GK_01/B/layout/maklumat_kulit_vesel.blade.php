<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="maklumat_kulit_vesel" role="tabpanel" aria-labelledby="maklumat_kulit_vesel-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Maklumat Kulit Vesel </label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>

    <form id="form_maklumat_kulit_vesel" action="POST">
        <input type="hidden" name="form_type" value="form_maklumat_kulit_vesel">
        <div class="row">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td style="width: 70%;">Panjang (m)</td>
                        <td>
                            <input class="form-control" type="number" step="0.01" name="hull_length" id="hull_length" 
                                value="{{$form?->hull_length }}" 
                                onchange="calculateMuatan()"
                                @if(!empty($readonly)) disabled @endif >
                            <span id="hull_length_error" class="text-danger" role="alert">
                                @error('hull_length')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>     
                    <tr>
                        <td>Lebar (m)</td>
                        <td>
                            <input class="form-control" type="number" step="0.01" name="hull_width" id="hull_width" 
                                value="{{$form?->hull_width ?? 0.00 }}" 
                                onchange="calculateMuatan()"
                                @if(!empty($readonly)) disabled @endif >
                            <span id="hull_width_error" class="text-danger" role="alert">
                                @error('hull_width')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Dalam (m)</td>
                        <td>
                            <input class="form-control" type="number" step="0.01" name="hull_depth" id="hull_depth"
                                value="{{$form?->hull_depth ?? 0.00}}" 
                                onchange="calculateMuatan()"
                                @if(!empty($readonly)) disabled @endif >
                            <span id="hull_depth_error" class="text-danger" role="alert">
                                @error('hull_depth')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Muatan Baru (GRT)</td>
                        <td>
                            <input class="form-control" type="number" step="0.01" name="hull_grt" id="hull_grt" 
                            value="{{$form?->hull_grt ?? 0.00 }}" readonly >
                            <span id="hull_grt_error" class="text-danger" role="alert">
                                @error('hull_grt')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr> 
                </tbody>
            </table>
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

<script>
    function calculateMuatan() {
        const lengthInput = document.getElementById("hull_length");
        const widthInput  = document.getElementById("hull_width");
        const depthInput  = document.getElementById("hull_depth");

        let panjang = parseFloat(lengthInput.value) || 0;
        let lebar   = parseFloat(widthInput.value) || 0;
        let dalam   = parseFloat(depthInput.value) || 0;

        // format
        panjang = parseFloat(panjang.toFixed(2));
        lebar   = parseFloat(lebar.toFixed(2));
        dalam   = parseFloat(dalam.toFixed(2));

        // update back to the inputs
        lengthInput.value = panjang.toFixed(2);
        widthInput.value  = lebar.toFixed(2);
        depthInput.value  = dalam.toFixed(2);

        let muatan = (panjang * lebar * dalam * 0.8) / 2.83;

        document.getElementById("hull_grt").value = muatan.toFixed(2);
    }
</script>
