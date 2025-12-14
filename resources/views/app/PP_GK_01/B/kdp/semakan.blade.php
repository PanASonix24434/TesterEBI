<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="semakan" role="tabpanel" aria-labelledby="semakan-tab">
    <form id="form3">
        @csrf
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Semakan Permohonan</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <label class="form-label">Semakan  :</label> <br>
                    <small class="text-muted">Sila nyatakan sahkan semakan ini.</small>

                    @foreach ($semakan_status as $index  => $semakan)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_{{$index}}" value="{{$index}}" {{$index == $status?->status->code ? 'checked' : ''}}>
                            <label class="form-check-label" for="status_{{$index}}">
                                {{$semakan}}
                            </label>
                        </div>
                    @endforeach
                    <span id="status_error" class="text-danger" role="alert">
                        @error('status')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
                <div class="mb-3">
                    <label class="fw-bold mb-0">Adakah perlu pemeriksaan?</label><br>
                    <label><input type="radio" name="need_inspection" value="1"  {{ $form->need_inspection == 1 ? "checked" : ""}} onclick="toggleInspection(true)"> Ya</label>
                    <label class="ms-3"><input type="radio" name="need_inspection" value="0" {{ $form->need_inspection == 0 ? "checked" : ""}} onclick="toggleInspection(false)"> Tidak</label>
                </div>
                <div class="mb-6" id="inspection_data" style="display: none;">
                    <div class="mb-3 pl-0">
                        <label class="fw-bold mb-0">
                            Cadangan Tarikh Pemeriksaan <span class="text-danger">*</span>
                        </label><br>
                        <small class="text-muted">Masukkan tarikh cadangan untuk pemeriksaan vesel</small>
                    </div>
                    <input type="datetime-local" name="inspection_date" id="inspection_date" class="form-control" value="{{$form->inspection_date}}">
                    <span id="inspection_date_error" class="text-danger" role="alert">
                        @error('inspection_date')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span> 
                    <div class="mb-3 pl-0">
                        <label class="fw-bold mb-0 mt-2">
                            Cadangan Lokasi Pemeriksaan <span class="text-danger">*</span>
                        </label><br>
                        <small class="text-muted">Pilih lokasi cadangan pemeriksaan</small>
                    </div>
                    <input name="inspection_place" type="text" id="inspection_place" class="form-control" value="{{$form->inspection_place}}">
                    <span id="inspection_place_error" class="text-danger" role="alert">
                        @error('inspection_place')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span> 
                </div>
                <div class="col-12">
                    <div class="mb-6">
                        <label for="review" class="form-label">Ulasan :<span class="text-danger">*</span></label><br>
                        <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>

                        <textarea name="review" class="form-control" rows="3">{{$status?->review}}</textarea>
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
            <br/>
        </div>
        <br/>
    </form> 
</div>

@push('scripts')
<script>
    function toggleInspection(show) {
        document.getElementById('inspection_data').style.display = show ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if(!is_null($form->need_inspection))
            let needInspection = {{ $form->need_inspection }};
            toggleInspection(needInspection == 1);
        @endif
    });
</script>
<script>
    function submitForm(event,actionType='save') {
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
                    formData.append('actionType',actionType)
                });

                $.ajax({
                    url: "{{ route($prefix_route.$user_type.'saveverify', ['id' => '__ID__']) }}".replace('__ID__', '{{$form->id}}'), 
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
                            if(actionType ==='submit'){
                                window.location.href = '{{route($prefix_route.$user_type.'verify')}}';
                            }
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