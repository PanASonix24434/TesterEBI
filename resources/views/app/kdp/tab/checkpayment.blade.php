<div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
    <form id="form3" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Semakan  Bayaran : </label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <div class="mb-6 d-flex justify-content-between align-items-center">
                        <label for="vessel" class="form-label mb-0">Senarai Bayaran Diterima: <span class="text-danger">*</span></label> 
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm" >
                            <thead>
                                <tr>
                                    <th>Bil</th>
                                    <th>No Resit</th>
                                    <th >Item Bayaran</th>
                                    <th style="width: 20%">RM</th>
                                </tr>
                            </thead>
                            <tbody class="table-striped">
                                @php $total = 0; @endphp
                                @foreach ($form->payment as $payment)
                                    
                                    @foreach ($payment->details as $detail)
                                        <tr class="align-middle bg-white">
                                            @once
                                                <td rowspan="{{ $payment->details->count() }}" class="align-middle">{{ $loop->parent->iteration }}</td>
                                                <td rowspan="{{ $payment->details->count() }}" class="align-middle">{{ $payment->receipt_no }}</td>
                                            @endonce
                                            <td class="align-middle">{{ $detail->item->name }}</td>
                                            <td class="align-middle ">{{ $detail->payment_amount }}</td>
                                            @php $total += $detail->payment_amount; @endphp
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Pembayar : <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" style="text-transform: uppercase" value="{{$form->user->name}}" readonly />
                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Bayaran (RM) : <span class="text-danger">*</span></label>
                        <input type="text" name="jumlah" class="form-control " id="jumlah"  value="{{$total}}" readonly>        
                    </div>
                </div>
            </div>
            <hr>
            <div class="col-12">
                <div class="mb-6">
                    <label for="vessel" class="form-label">Keputusan bagi Permohonan Ini  : <span class="text-danger">*</span></label> 
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status1" value="10">
                        <label class="form-check-label" for="status1">
                            Lengkap
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status2" value="11">
                        <label class="form-check-label" for="status2">
                            Tidak Lengkap
                        </label>
                    </div>
                    <span id="status_error" class="text-danger" role="alert">
                        @error('status')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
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
        <br/>
        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')"> 
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="submitForm(event,'{{$form?->id}}')" value="3">
                <i class="fas fa-save"></i> Simpan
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
            text: "Adakah anda ingin menghantar borang?",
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
                    url: "{{ route('kdp.shellquota.checkpayment', ['id' => '__ID__']) }}".replace('__ID__', id), 
                    type: "POST",
                    data: formData,
                    processData: false,  
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                        "Accept": "application/json"
                    },
                    success: function(response) {
                        showAlert("success", "Data berjaya disimpan!", "Berjaya", function(){
                            window.location.href = "{{ route('kdp.shellquota.payment')}}";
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