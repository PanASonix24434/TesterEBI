<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" 
     id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Perakuan</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <div class="row">
        <div class="table-responsive">
        <table class="table table-bordered w-100">
            <thead class="table-light">
                <tr>
                    <th>Bil</th>
                    <th>Nama Dokumen</th>
                    <th>Dokumen Dimuatnaik</th>
                    @if (Route::is('fa.culture.formview'))
                        <th>Pengesahan</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        Salinan Lesen SKL <span class="text-danger">*</span><br>
                        @php
                            $licenseUrl = route('fa.culture.formview.licensefile', ['id' => $form?->id]);
                            $licenseUrl = str_replace(' ', '%20', $licenseUrl);
                        @endphp
                        <a href="{{ $licenseUrl . '?download=1' }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Muat Turun
                        </a>
                        <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                            onclick="viewLicense('{{ $licenseUrl }}')">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                    </td>
                    <td class="position-relative">
                        <input type="text" class="form-control" value="{{$form?->license_file}}" readonly>
                        <i id="statuslogo" class="fas {{$form?->license_confirmation == 1 ? 'fa-check text-success' : 'fa-times text-danger'}} fa-lg position-absolute top-50 translate-middle-y pe-2" style="right: 1.5rem;"></i>
                    </td>
                    @if (Route::is('fa.culture.formview'))
                        <td class="text-center d-flex justify-content-center align-items-center gap-2">
                            <button class="border p-2 rounded bg-light btn" onclick="updateStatus('1', '{{$form->id}}')">
                                <i class="fas fa-check text-success fa-lg"></i>
                            </button>
                            <button class="border p-2 rounded bg-light btn" onclick="updateStatus('0', '{{$form->id}}')">
                                <i class="fas fa-times text-danger fa-lg"></i>
                            </button>
                        </td>
                    @endif
                </tr>
            </tbody>
        </table>
        </div>
    </div>
    <br/>
    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
        <button type="button" class="btn btn-info btn-sm" onclick="nextTab('project-tab')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')"> 
            Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        <br/>
    </div>
    <br/>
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
</div>

@push('scripts')
<script>
    function updateStatus(status, id) {
        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: status === '1' ? "Adakah Anda ingin Mengesahkan?" : "Adakah anda ingin membatalkan Pengesahan?",
            showCancelButton: true,
            confirmButtonText: status === '1' ? "Sahkan!" : "Batalkan!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('fa.culture.formview.status', ['id' => '__ID__']) }}".replace('__ID__', id), 
                    type: "POST",
                    data: {
                        id: id,
                        status: status,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        history.replaceState(null, null, '#dokumen-tab');
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        showAlert("Error updating status!");
                    }
                });
            }
        });
    }

    function viewLicense(url) {
        // add timestamp to avoid cache
        document.getElementById('licenseFrame').src = url + '?_=' + new Date().getTime();
    }
</script>
@endpush
