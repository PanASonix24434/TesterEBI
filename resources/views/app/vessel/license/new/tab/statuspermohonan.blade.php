<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="status" role="tabpanel" aria-labelledby="status-tab">

    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Status Terkini Permohonan</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <div class="container-timeline">
        <div class="timeline">
            @foreach ($form?->history as  $history)
                <div class="timeline-item">
                    <div class="timeline-date">{{$history->created_at->format('d-M-Y')}}</div>
                    <div class="timeline-point"></div>
                    <div class="card timeline-card">
                        <div class="card-body">
                            <p><strong>Status:</strong> <span class="badge bg-success">{{$history?->status?->name_ms}}</span></p>
                            <p><strong>Ulasan:</strong>{{$history->review}}</p>
                        </div>
                        <div id="extraDetails" class="timeline-extra-details" style="display: none;">
                            <div class="card-body">
                                <p><strong>Pelaku:</strong> {{$history->user->name}}</p>
                                <p><strong>Jawatan:</strong> {{$history->user->roles->first()?->name}}</p>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <small>{{$history->created_at->format('H:i:s')}}</small>
                            <button class="btn btn-link btn-sm p-0" onclick="toggleDetails(this)">
                                <i class="fas fa-chevron-down" id="toggleArrow"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <br/>
    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('dokumen-tab')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        @if($form->status->code == "PK_LULUS" || $form->status->code == "PK_TIDAK_LULUS" || $form->status->code == "FA_TIDAK_LENGKAP_RAYUAN")
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('keputusan-tab')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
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
