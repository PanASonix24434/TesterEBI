<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="rekod_kesalahan" role="tabpanel" aria-labelledby="rekod_kesalahan-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Maklumat Kulit Vesel </label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>

    <table class="table table-bordered table-hover table-striped table-sm">
        <thead>
            <tr> 
                <th style="width:1%;">Bil</th>
                <th>Tarikh</th>
                <th>Kategori</th>
                <th>Seksyen</th>
                <th>Butiran Kesalahan</th>                                          
            </tr>
        </thead>
        <tbody>
            @forelse ([] as $a)
                <tr>
                    <td class="text-nowrap align-middle">{{ $loop->iteration }}</td>
                    <td class="align-middle"></td>
                    <td class="align-middle"></td>
                    <td class="align-middle"></td>
                    <td class="align-middle"></td>
                </tr>
            @empty
                <tr class="text-center">
                    <td colspan="5">{{ __('app.no_record_found') }}</td>
                </tr>
            @endforelse
        </tbody>

    </table>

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
        let panjang = parseFloat(document.getElementById("hull_length").value) || 0;
        let lebar   = parseFloat(document.getElementById("hull_width").value) || 0;
        let dalam   = parseFloat(document.getElementById("hull_depth").value) || 0;

        let muatan = (panjang * lebar * dalam * 0.8) / 2.83;

        document.getElementById("hull_grt").value = muatan.toFixed(2);
    }
</script>
