<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
    <form id="form3">
        @csrf
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Pengesahan Tarikh Pemeriksaan Vesel & Penetapan Pegawai</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <label for="vessel" class="form-label">Tarikh Pemeriksaan Vesel  :</label> 
                    <input class="form-control" type="datetime-local" name="inspection_date" value="{{$form->inspection_date?->format('Y-m-d\TH:i')}}">
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-primary mb-0">Penetapan Pegawai Hadir Pemeriksaan Vesel</label>
                            <button type="button" class="btn btn-success btn-sm" title="Tambah Pegawai" style="margin-left: auto;" onclick="addRowVerify('pegawai')">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                        <table id="table-pegawai" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Bil</th>
                                    <th>Peranan</th>
                                    <th>Nama Pegawai</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <select name="peranan[]" class="form-select select2bs5">
                                            <option value="">Sila Pilih</option>
                                            @foreach($peranan as $key => $role)
                                                <option value="{{ $key }}">
                                                    {{ $role }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span id="peranan_0_error" class="text-danger" role="alert">
                                            @error('peranan_0')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    </td>
                                    <td>
                                        <select name="inspection_by[]" class="form-select select2bs5">
                                            <option value="">-- Sila Pilih Pegawai --</option>
                                            @foreach($pegawai as $key => $p)
                                                <option value="{{ $p->id }}">
                                                    {{ $p->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span id="inspection_by_0_error" class="text-danger" role="alert">
                                            @error('inspection_by_0')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    </td>
                                    <td>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <br/>
        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
            <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('status-tab')"> 
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event,'{{$form?->id}}')" value="3">
                <i class="fas fa-save"></i> Simpan
            </button>
            <br/>
        </div>
        <br/>
    </form> 
</div>

@push('scripts')

<script>
    function addRowVerify(target) {
        const table = document.querySelector(`#table-${target} tbody`);
        const rowCount = table.rows.length;

        $(table).find('.select2bs5').select2('destroy');

        let newRow = table.rows[0].cloneNode(true);

        newRow.cells[0].innerText = rowCount + 1;

        let selects = newRow.querySelectorAll('select');
        selects.forEach(sel => sel.value = '');

        let spans = newRow.querySelectorAll('span[id$="_error"]');
        spans.forEach(span => {
            let oldId = span.id;
            let newId = oldId.replace(/\d+/, rowCount);
            span.id = newId;
            span.innerHTML = '';
        });

        newRow.cells[newRow.cells.length - 1].innerHTML = `
            <button type="button" class="btn btn-danger btn-sm" title="Padam" onclick="removeRowVerify(this)">
                <i class="fas fa-trash"></i>
            </button>
        `;
        table.appendChild(newRow);

        $(table).find('.select2bs5').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    }

    function removeRowVerify(button) {
        const row = button.closest("tr");
        const tbody = row.closest("tbody");
        row.remove();

        Array.from(tbody.rows).forEach((tr, index) => {
            tr.cells[0].textContent = index + 1;
        });
    }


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
                    url: "{{ route($prefix_route.'saveverify', ['id' => '__ID__']) }}".replace('__ID__', id), 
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
                            window.location.href = '{{route($prefix_route.'verify')}}';
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $(".text-danger").text("");

                            $.each(errors, function(key, value) {
                                let errorId = key.replace(/\./g, "_") + "_error";
                                $("#" + errorId).html("<strong>" + value[0] + "</strong>");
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