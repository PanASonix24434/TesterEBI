<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="keputusan" role="tabpanel" aria-labelledby="keputusan-tab">

    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Keputusan Permohonan</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <div class="container-timeline">
        <div class="timeline">
            @php
                $latest_status = $form->history()->reorder()->orderByDesc('created_at')->first();        
            @endphp
           
            <div class="timeline-item">
                <div class="timeline-date">{{$latest_status->created_at->format('d-M-Y')}}</div>
                <div class="timeline-point"></div>
                <div class="card timeline-card">
                    <div class="card-body">
                        <p><strong>Status:</strong> <span class="badge {{$form->status->code == 'PK_LULUS' ? 'bg-success' : 'bg-danger'}}">{{$latest_status?->status?->name_ms}}</span></p>
                        <p><strong>Ulasan:</strong>{{$latest_status->review}}</p>
                        <p><strong>Pelaku:</strong> {{$latest_status->user->name}}</p>
                        <p><strong>Jawatan:</strong> {{$latest_status->user->roles->first()?->name}}</p>
                        
                        <label class="form-label mt-2">Surat Kelulusan KPP:</label>
                        <div class="input-group">
                            <input type="text" disabled value="{{ basename($form->fail_lulus ?? '') }}" class="form-control">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_lulus']) }}')">
                                <i class="fas fa-search"></i> 
                            </button>
                        </div>
                        <label class="form-label mt-2">No. Rujukan Surat Kelulusan KPP:</label>
                        <div class="input-group">
                            <input type="text" disabled value="{{ $form->no_rujukan }}" class="form-control">
                        </div>
                       
                    </div>  
                    
                    <div class="card-footer text-end">
                        <small>{{$latest_status->created_at->format('H:i:s')}}</small>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
    <div class="mt-2">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{$form->ref_no}}</td>
                    <td>-</td>
                    <td>{{$form->vessel->vessel_no}}</td>
                    <td>Permohonan Kelulusan Perolehan Vessel MPPI (Bina Baru)</td>
                    <td><span class="badge {{$form->status->code == 'PK_LULUS' ? 'bg-success' : 'bg-danger'}}">{{$latest_status?->status?->name_ms}}</span></td>
                    <td>{{$latest_status?->created_at->format("d-m-Y H:i:s")}}</td>
                    <td>
                        <div class="btn-group" role="group" aria-label="Surat Kelulusan Actions">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_lulus']) }}')">
                                <i class="fas fa-search"></i> 
                            </button>
                            <a type="button" class="btn btn-secondary btn-sm" href="{{route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_lulus'])}}" target="_blank">
                                <i class="fas fa-print"></i> 
                            </a>
                            <a type="button" class="btn btn-warning btn-sm" href="{{route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_lulus','download'=>'1'])}}" target="_blank">
                                <i class="fas fa-download"></i> 
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <br/>
    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('status-tab')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        @if($form->status->code == "PK_TIDAK_LULUS" || $form->status->code == "FA_TIDAK_LENGKAP_RAYUAN")
            <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='{{route($prefix_route.'rayuan',['id'=>request('id'),'vessel'=>request('vessel')])}}'"> 
                Rayuan <i class="fas fa-redo"></i>                    
            </button>
        @endif

        <br/>
    </div>
</div>

<script>
    function toggleDetails(button) {

        const card = button.closest('.card');
        const extraDetails = card.querySelector('.timeline-extra-details');
        const icon = button.querySelector('i');

        if (extraDetails.style.display === 'none' || extraDetails.style.display === '') {
            extraDetails.style.display = 'block';
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
            button.innerHTML = '<i class="fas fa-chevron-up"></i>';
        } else {
            extraDetails.style.display = 'none';
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
            button.innerHTML = '<i class="fas fa-chevron-down"></i>';
        }
    }
</script>
<br/>
