<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="rayuan" role="tabpanel" aria-labelledby="rayuan-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Rayuan Permohonan</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="mb-6">
                <div class="mb-3">
                    <label for="vessel" class="form-label me-3 mb-0">Sebab/Justifikasi Rayuan :</label>
                    <textarea name="sebab_rayuan" class="form-control" readonly>{{$form?->sebab_rayuan}}</textarea>
                    <span id="sebab_rayuan_error" class="text-danger" role="alert">
                        @error('sebab_rayuan')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
                <div class="mb-3">
                    <label for="vessel" class="form-label me-3 mb-0">Dokumen Sokongan :</label>
                    <a href="{{ route($prefix_route.'file', ['id' => $form?->id,'type'=>'fail_sokongan_rayuan','download'=>'1'])  }}" 
                    class="btn btn-primary btn-sm">
                        <i class="fas fa-download"></i> Muat Turun
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                        onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_sokongan_rayuan']) }}')">
                        <i class="fas fa-search"></i> Lihat
                    </button>                                                        
                </div>
            </div>    
        </div>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('maklumat-tab')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>
<script>
    function toggleForm(selectedId) {
        document.getElementById('individu_form').style.display = 'none';
        document.getElementById('syarikat_form').style.display = 'none';

        if (selectedId === 'type_individu') {
            document.getElementById('individu_form').style.display = 'flex';
        } else if (selectedId === 'type_syarikat') {
            document.getElementById('syarikat_form').style.display = 'flex';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('limbungan_name');
        const lainInput = document.getElementById('lainLainInput');

        function toggleLainInput() {
            lainInput.style.display = select.value === 'lain-lain' ? 'block' : 'none';
        }

        select.addEventListener('change', toggleLainInput);

        toggleLainInput();
    });
</script>

@if ($readonly)
    <div class="modal fade" id="licenseModal" tabindex="-1" aria-labelledby="licenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="licenseModalLabel">Paparan Lesen SKL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="licenseFrame" src="" style="width: 100%; height: 500px; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>    
            function viewLicense(url) {
                document.getElementById('licenseFrame').src = url;
            }
        </script>
    @endpush
@endif