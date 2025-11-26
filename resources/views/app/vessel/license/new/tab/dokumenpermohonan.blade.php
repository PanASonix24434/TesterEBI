
<style>
    /* Hide the native file input */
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

<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Senarai Dokumen Yang Perlu Pemohon Muatnaik</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <form id="dokumen_permohonan" accept="" action="POST">
        <input type="hidden" name="form_type" value="dokumen_permohonan">
        @csrf
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td>
                                Pelan Lakaran Vessel (SGA)    
                                <a href="javascript:void(0);" 
                                    onclick="openLicense('{{asset('contoh/DOF.JOH.SEG-2.pdf')}}')" 
                                    title="Lihat Pelan">
                                    <i class="fas fa-question" style="margin-left:5px; color:#0d6efd; cursor:pointer;"></i>
                                </a>
                            </td>
                            <td>
                                @if ($readonly)
                                    <a href="{{ route($prefix_route.'file', ['id' => $form?->id,'type'=>'fail_sga','download'=>'1'])  }}" 
                                    class="btn btn-secondary btn-sm" title="Muat Turun">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                        onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_sga']) }}',this)">
                                        <i class="fas fa-search"></i>
                                    </button>
                                @else
                                    <label for="dokumen_sga" class="file-label">Pilih Fail</label>
                                    <span id="dokumen_sga_text" class="file-text">Tiada Fail Dipilih</span>
                                    <small class="text-muted d-block">
                                        Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
                                    </small>
                                    <input type="file" id="dokumen_sga" name="dokumen_sga" onchange="showFileName(this)">
                                    <input type="hidden" name="hidden_dokumen_sga" value="{{ $form?->fail_sga }}">

                                    <span id="dokumen_sga_error" class="text-danger" role="alert">
                                        @error('dokumen_sga')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                @endif
                               
                            </td>
                        </tr>
                        <tr>
                            <td>Surat Pengesahan Tukang</td>
                            <td>
                                @if ($readonly)
                                    <a href="{{ route($prefix_route.'file', ['id' => $form?->id,'type'=>'fail_sga','download'=>'1'])  }}" 
                                    class="btn btn-secondary btn-sm" title="Muat Turun">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                        onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_surat_tukang']) }}',this)">
                                        <i class="fas fa-search"></i>
                                    </button>
                                @else
                                    <label for="dokumen_surat_tukang" class="file-label">Pilih Fail</label>
                                    <span id="dokumen_surat_tukang_text" class="file-text">Tiada Fail Dipilih</span>
                                    <small class="text-muted d-block">
                                        Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
                                    </small>
                                    <input type="file" id="dokumen_surat_tukang" name="dokumen_surat_tukang" onchange="showFileName(this)">

                                    <input type="hidden" name="hidden_dokumen_surat_tukang" value="{{ $form?->fail_surat_tukang }}">

                                    <span id="dokumen_surat_tukang_error" class="text-danger" role="alert">
                                        @error('dokumen_surat_tukang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                @endif
                               
                            </td>
                        </tr>
                        <tr>
                            <td>Sebut Harga/Resit Pembelian Enjin</td>
                            <td>
                                @if($readonly)
                                    <a href="{{ route($prefix_route.'file', ['id' => $form?->id,'type'=>'fail_sebut_harga' ,'download'=>'1']) }}" 
                                    class="btn btn-secondary btn-sm" title="Muat Turun">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                        onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_sebut_harga']) }}',this)">
                                        <i class="fas fa-search"></i>
                                    </button>
                                @else
                                    <label for="dokumen_sebut_harga" class="file-label">Pilih Fail</label>
                                    <span id="dokumen_sebut_harga_text" class="file-text">Tiada Fail Dipilih</span>
                                    <small class="text-muted d-block">
                                        Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
                                    </small>
                                    <input type="file" id="dokumen_sebut_harga" name="dokumen_sebut_harga" onchange="showFileName(this)">
                                    <input type="hidden" name="hidden_dokumen_sebut_harga" value="{{ $form?->fail_sebut_harga }}">

                                    <span id="dokumen_sebut_harga_error" class="text-danger" role="alert">
                                        @error('dokumen_sebut_harga')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Surat Jual Beli Enjin Dalam (Jika Ada)</td>
                            <td>
                                @if ($readonly)
                                    <a href="{{ route($prefix_route.'file', ['id' => $form?->id,'type'=>'fail_jual_beli','download'=>'1'])  }}" 
                                    class="btn btn-secondary btn-sm" title="Muat Turun">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                        onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'fail_jual_beli']) }}',this)">
                                        <i class="fas fa-search"></i>
                                    </button>
                                @else
                                    <label for="dokumen_jual_beli" class="file-label">Pilih Fail</label>
                                    <span id="dokumen_jual_beli_text" class="file-text">Tiada Fail Dipilih</span>
                                    <small class="text-muted d-block">
                                        Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
                                    </small>
                                    <input type="file" id="dokumen_jual_beli" name="dokumen_jual_beli" onchange="showFileName(this)">

                                    <input type="hidden" name="hidden_dokumen_jual_beli" value="{{ $form?->fail_jual_beli }}">

                                    <span id="dokumen_jual_beli_error" class="text-danger" role="alert">
                                        @error('dokumen_jual_beli')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                @endif
                               
                            </td>
                        </tr>
                        <tr>
                            <td>Dokumen Sokongan</td>
                            <td>
                                @if ($readonly)
                                    @foreach($form->fail_sokongan ?? [] as $index => $file)
                                        <div class="mb-2">
                                            <a href="{{ route($prefix_route.'file', ['id' => $form->id, 'type'=>'fail_sokongan', 'index'=>$index, 'download'=>'1']) }}" 
                                            class="btn btn-secondary btn-sm" title="Muat Turun">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                                onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form->id, 'type'=>'fail_sokongan' , 'index'=>$index]) }}',this)">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    @endforeach          
                                @else
                                    <div id="dokumen_sokongan_wrapper">
                                        <div class="file-upload mb-2">
                                            <label for="dokumen_sokongan_0" class="file-label">Pilih Fail</label>
                                            <span id="dokumen_sokongan_0_text" class="file-text">Tiada Fail Dipilih</span>
                                            
                                            <input type="file" id="dokumen_sokongan_0" name="dokumen_sokongan[]" onchange="showFileName(this)">
                                        </div>
                                        <small class="text-muted d-block">
                                            Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
                                        </small>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="addDokumenRow()">
                                        <i class="fas fa-plus"></i> Tambah Dokumen
                                    </button>

                                    <span id="dokumen_sokongan_error" class="text-danger" role="alert">
                                        @error('dokumen_sokongan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                @endif
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('maklumat-tab')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        @if(!$readonly)
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('perakuan-tab')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
        @elseif($form?->status->code == "PK_LULUS" || $form?->status->code == "PK_TIDAK_LULUS" || $form?->status->code == "FA_TIDAK_LENGKAP_RAYUAN")
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('keputusan-tab')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
        @endif
    </div>
</div>
<script>
    let dokumenIndex = 1;

    function toggleForm(selectedId) {
        document.getElementById('individu_form').style.display = 'none';
        document.getElementById('syarikat_form').style.display = 'none';

        if (selectedId === 'type_individu') {
            document.getElementById('individu_form').style.display = 'flex';
        } else if (selectedId === 'type_syarikat') {
            document.getElementById('syarikat_form').style.display = 'flex';
        }
    }

    function addDokumenRow() {
        let wrapper = document.getElementById("dokumen_sokongan_wrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("mt-2");

        newRow.innerHTML = `
            <label for="dokumen_sokongan_${dokumenIndex}" class="file-label">Pilih Fail</label>
            <span id="dokumen_sokongan_${dokumenIndex}_text" class="file-text">Tiada Fail Dipilih</span>
            <input type="file" id="dokumen_sokongan_${dokumenIndex}" name="dokumen_sokongan[]" onchange="showFileName(this)">
            <button type="button" class="btn btn-danger btn-sm ms-2" onclick="this.parentElement.remove()">
                <i class="fas fa-trash"></i>
            </button><br>
            <small class="text-muted d-block">
                Format dibenarkan: PDF, JPG, PNG. Maksimum 10MB.
            </small>
        `;

        wrapper.appendChild(newRow);
        dokumenIndex++;
    }

    function showFileName(input) {
        let text = document.getElementById(input.id + "_text");
        if (input.files.length > 0) {
            text.textContent = input.files[0].name;
        } else {
            text.textContent = "Tiada Fail Dipilih";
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
    function openLicense(url) {
        document.getElementById('licenseFrame').src = url;

        var modal = new bootstrap.Modal(document.getElementById('licenseModal'));
        modal.show();
    }
</script>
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

@if ($readonly)
    @push('scripts')
       <script>
            document.addEventListener("DOMContentLoaded", function () {
                let viewedFiles = new Set();
                let lihatButtons = document.querySelectorAll('#dokumen button[data-bs-target="#licenseModal"]');
                let totalFiles = lihatButtons.length;

                function viewLicense(url, el) {
                    document.getElementById('licenseFrame').src = url;
                }

                // expose to global so onclick can use it
                window.viewLicense = viewLicense;
            });
        </script>

    @endpush
@endif