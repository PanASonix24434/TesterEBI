<style>
    input[type="file"] {
        display: none;
    }

    .file-upload {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .file-label {
        background-color: #0d6efd;
        color: #fff;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
    }

    .file-text {
        font-size: 0.9rem;
        color: #6c757d;
    }
</style>

<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="dokumen_sokongan" role="tabpanel" aria-labelledby="dokumen_sokongan-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Dokumen Yang Perlu Di Muat Naik : </label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>

    <form id="form_dokumen_sokongan" action="POST">
        <input type="hidden" name="form_type" value="form_dokumen_sokongan">
        <div class="row">
            @foreach ($dokumen_sokongan as $key => $label)
                @php
                    $doc = $form?->document->firstWhere('type', $key);
                @endphp
                <div class="col-6">
                    <label class="form-label me-3 mb-0">{{ $label }}</label>

                    @if ($readonly)
                        <div class="file-upload">
                            <a href="{{ route($prefix_route.'file_sokongan', ['id' => $doc?->id, 'download' => '1']) }}" 
                            class="btn btn-primary btn-sm">
                                <i class="fas fa-download"></i> Muat Turun
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                onclick="viewLicense('{{ route($prefix_route.'file_sokongan', ['id' => $doc?->id]) }}', this)">
                                <i class="fas fa-search"></i> Lihat
                            </button>
                        </div>
                    @else
                        <div class="file-upload">
                            <label for="dokumen_sokongan_{{ $key }}" class="file-label">Pilih Fail</label>
                            <span id="dokumen_sokongan_{{ $key }}_text" class="file-text">Tiada Fail Dipilih</span>
                        </div>
                        <input type="file" id="dokumen_sokongan_{{ $key }}" 
                        name="dokumen_sokongan[{{ $key }}]"  
                        onchange="showFileName(this)">
                    @endif

                    <span id="dokumen_sokongan_{{ $key }}_error" class="text-danger" role="alert">
                        @error("dokumen_sokongan.$key")
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
            @endforeach

        </div>
        
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Dokumen Tambahan: </label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <div class="row">
            @foreach ($dokumen_tambahan as $key => $label)
                @php
                    $doc = $form?->document->firstWhere('type', $key);
                @endphp
                <div class="col-6">
                    <label class="form-label me-3 mb-0">{{ $label }}</label>

                    @if ($readonly)
                        <div class="file-upload">
                            <a href="{{ route($prefix_route.'file_sokongan', ['id' => $doc?->id, 'download' => '1']) }}" 
                            class="btn btn-primary btn-sm">
                                <i class="fas fa-download"></i> Muat Turun
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                onclick="viewLicense('{{ route($prefix_route.'file_sokongan', ['id' => $doc?->id]) }}', this)">
                                <i class="fas fa-search"></i> Lihat
                            </button>
                        </div>
                    @else
                        <div class="file-upload">
                            <label for="dokumen_sokongan_{{ $key }}" class="file-label">Pilih Fail</label>
                            <span id="dokumen_sokongan_{{ $key }}_text" class="file-text">Tiada Fail Dipilih</span>
                        </div>
                        <input type="file" id="dokumen_sokongan_{{ $key }}" 
                        name="dokumen_sokongan[{{ $key }}]"  
                        onchange="showFileName(this)">
                    @endif

                    <span id="dokumen_sokongan_{{ $key }}_error" class="text-danger" role="alert">
                        @error("dokumen_sokongan.$key")
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
            @endforeach

        </div>
        
        
    </form>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('{{$prevtab}}')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        @if(($submit ?? false) && $readonly == false)
            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)" value="3">
                <i class="fas fa-save"></i> Simpan
            </button>
            <button type="submit" class="btn btn-success btn-sm" onclick="submitForm(event,'submit')" value="3">
                <i class="fas fa-save"></i> Simpan & Hantar
            </button>
        @elseif(!empty($nexttab))
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
        @endif
        
    </div>
</div>

<script>
     function showFileName(input) {
        let text = document.getElementById(input.id + "_text");
        if (input.files.length > 0) {
            text.textContent = input.files[0].name;
        } else {
            text.textContent = "Tiada Fail Dipilih";
        }
    }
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
            function viewLicense(url, el) {
                document.getElementById('licenseFrame').src = url;
            }
        </script>

    @endpush
@endif
