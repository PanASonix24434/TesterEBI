<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="sokongan" role="tabpanel" aria-labelledby="sokongan-tab">
    <form id="form3">
        @csrf
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Sokongan Permohonan</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <label for="vessel" class="form-label">Kuota Benih Kerang Dikira (KG) :</label>         
                    <input type="text" class="form-control" value="{{$form?->calculateTotalShell()}}" name="vessel" id="vessel" readonly>
                </div>    
            </div>
            <div class="col-12">
                <div class="mb-6">
                    <label for="vessel" class="form-label">Maklumat dan Dokumen Permohonan  :</label> 
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status1" value="3">
                        <label class="form-check-label" for="status1">
                            Disokong
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status2" value="4">
                        <label class="form-check-label" for="status2">
                            Tidak Disokong
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status3" value="5">
                        <label class="form-check-label" for="status3">
                            Tidak Lengkap
                        </label>
                    </div>
                    <span id="status_error" class="text-danger" role="alert">
                        @error('status')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
                <div class="col-12">
                    <div class="mb-6">
                        <label for="review" class="form-label">Ulasan :</label>
                        <textarea name="review" class="form-control" rows="3"></textarea>
                        <span id="review_error" class="text-danger" role="alert">
                            @error('review')
                                    <strong>{{ $message }}</strong>
                            @enderror  
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <br/>
        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')"> 
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event,'{{$form?->id}}')" value="3">
                <i class="fas fa-save"></i> Hantar
            </button>
            <br/>
        </div>
        <br/>
    </form> 
</div>

@push('scripts')

<script>
    function submitForm(event,id) {
        event.preventDefault();
        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: "Adakah Anda ingin menghantar Permohonan ini?",
            showCancelButton: true,
            confirmButtonText: "Hantar!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData();

                $("#form3").each(function() {
                    var form = $(this)[0];
                    var formDataTemp = new FormData(form);

                    formDataTemp.forEach((value, key) => {
                        formData.append(key, value);
                    });
                });

                $.ajax({
                    url: "{{ route('fa.shellquota.formview.savesokongan', ['id' => '__ID__']) }}".replace('__ID__', id), 
                    type: "POST",
                    data: formData,
                    processData: false,  
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                        "Accept": "application/json"
                    },
                    success: function(response) {
                        showAlert("success", "Permohonan Berjaya Dikemaskini!", "Berjaya" , function(){
                            window.location.href = '{{route('fa.shellquota.form')}}';
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $(".text-danger").text("");

                            $.each(errors, function(key, value) {
                                $("#" + key + "_error").html("<strong>" + value[0] + "</strong>");
                            });

                            showAlert("error", "Sila semak borang untuk ralat.", "Ralat Pengesahan");
                        } else {
                            let errorMessage = xhr.responseJSON.error || "An unexpected error occurred.";
                            showAlert("error", errorMessage, "Error");
                        }
                    }
                });
            }
        });
    }
</script>

@endpush