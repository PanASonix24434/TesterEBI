<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="project" role="tabpanel" aria-labelledby="project-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Kawasan Projek</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        @php
    $locations = is_string($form?->location) ? json_decode($form->location, true) : $form?->location;
@endphp

@foreach($locations as $i => $location)
    <div class="row">
        <div class="col-12">
            <label class="form-label fw-bold">Point {{ $loop->iteration }}</label>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="longitud_{{ $i }}" class="form-label">Longitud: <span class="text-danger">*</span></label>
                <input type="text" id="longitud_{{ $i }}" name="longitude[]" class="form-control" value="{{ $location['longitude'] }}" readonly />
            </div>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="latitud_{{ $i }}" class="form-label">Latitud: <span class="text-danger">*</span></label>
                <input type="text" id="latitud_{{ $i }}" name="latitude[]" class="form-control" value="{{ $location['latitude'] }}" readonly />
            </div>
        </div>
    </div>
@endforeach
        <hr>    
        <div class="row">
            <div class="col-12 mb-2">
                <label for="keluasan" class="form-label">Keluasan Kawasan (hektar)</label>
                <input type="text" id="keluasan" name="keluasan" class="form-control" value="{{$form?->land_area}}" readonly>
            </div>
        </div>                  
    </div>
    <div class="d-flex justify-content-center gap-3 mt-4">
       <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='{{ route('kdp.samplearea.list') }}'"> 
    <i class="fas fa-arrow-left"></i> Kembali
</button>


        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{isset($nexttab) ? $nexttab : 'dokumen-tab'}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
    </div>
</div>