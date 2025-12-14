<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="notis" role="tabpanel" aria-labelledby="notis-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Laporan Pensampelan Benih Kerang / Kerang Dewasa Semulajadi</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <form id="notisform">
            <div class="row">
                <div class="col-4">
                    <div class="mb-6">
                        <label for="negeri" class="form-label">1. Negeri<span class="text-danger">*</span></label>
                        <select class="form-select select2bs5" name="negeri" id="negeri" autocomplete="off" required height="100%" disabled> 
                            <option value="">{{ $form->state->name }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-4">
                    <div class="mb-3">
                        <label for="daerah" class="form-label">2. Daerah<span class="text-danger">*</span></label>
                        <select class="form-select select2bs5" name="daerah" id="daerah" autocomplete="off" required height="100%" disabled>
                            <option value="">{{ $form->district->name}}</option>
                        </select>      
                    </div>
                </div>
                <div class="col-4">
                    <div class="mb-3">
                        <label for="pengkalan" class="form-label">3. Pengkalan<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="pengkalan" id="pengkalan" autocomplete="off" required value="{{ $form?->hub?->name }}" disabled>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="tempohbenih)display" class="form-label">4. Tempoh Pengutipan Benih<span class="text-danger">*</span></label>
                        <input type="text" id="tempohbenih_display" class="form-control" autocomplete="off"
                            @if ($form?->start_date && $form?->end_date)
                                value="{{ $form->start_date->format('d/m/Y') }} - {{ $form->end_date->format('d/m/Y') }}"
                            @endif
                        disabled/>
                        <input type="hidden" id="startdate" name="startdate" value="{{$form?->start_date->format('Y-m-d')}}"/>
                        <input type="hidden" id="enddate" name="enddate" value="{{$form?->end_date->format('Y-m-d')}}"/>

                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <label for="tarikhlesen" class="form-label">5. Tarikh Pengeluaran Lesen<span class="text-danger">*</span></label>
                        <input type="date" name="tarikhlesen" class="form-control " id="tarikhlesen" value="{{$form?->issued_date->format('Y-m-d')}}" disabled>        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="peralatan" class="form-label mb-0">
                                6. Lokasi Pengambilan Benih Kerang Semulajadi
                                <span class="text-danger">*</span>
                            </label>
                        </div>   
                        <table id="lokasitable" class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @foreach ($form->area_location ?? [] as  $area_location)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td><input type="text" class="form-control" name="lokasi[]" value="{{$area_location->name}}" disabled></td>                                     
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="peralatan" class="form-label mb-0">
                                7. Peralatan Dibenarkan Untuk Pengambilan Benih
                                <span class="text-danger">*</span>
                            </label>
                        </div>                        
                        <table id="peralatantable" class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>No </th>
                                    <th>Nama Peralatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($form->items ?? [] as  $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td><input type="text" class="form-control" name="peralatan[]" value="{{$item->name}}" disabled></td>
                                       
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>

        <hr>                  
    </div>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-secondary btn-sm" onclick="nextTab('laporan-tab')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>

        {!! $save ?? '' !!}
        {!! $savesubmit ?? '' !!}


    </div>
</div>




