<div class="tab-pane fade {{ isset($active) && $active ? 'show active' : '' }}" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
    <form id="form3" method="post" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Terima Bayaran</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="mb-3">
                    <label for="receiptno" class="form-label">
                        Nombor Receipt Bayaran : <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="receiptno" name="receiptno" class="form-control"
                        style="text-transform: uppercase"
                        value="{{ optional(optional($form)->payment->first())->receipt_no }}" />
                </div>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label for="receiptfile" class="form-label">File Resit Bayaran: <span class="text-danger">*</span></label>
                    <input type="file" name="receiptfile" class="form-control" id="receiptfile">
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="mb-6">
                <div class="mb-6 d-flex justify-content-between align-items-center">
                    <label for="vessel" class="form-label mb-0">Senarai Item: <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="fas fa-plus"></i> Tambah Item
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Bil</th>
                                <th>Item Bayaran</th>
                                <th style="width: 20%">RM</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="itemTableBody">
                            @if(optional($form->payment->first())->details)
                                @foreach ($form->payment->first()->details as $i)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <input type="text" name="item_name[]" class="form-control" value="{{ $i->item->name }}" disabled>
                                            <input type="hidden" name="item_id[]" value="{{ $i->item->id }}">
                                        </td>
                                        <td>
                                            <input type="number" name="item_prices[]" class="form-control" value="{{ $i->payment_amount }}" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <br />

        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="submitForm(event, '{{ $form?->id }}')" value="3">
                <i class="fas fa-save"></i> Hantar
            </button>
            <br />
        </div>
        <br />
    </form>
</div>

{{-- Modal --}}
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Tambah Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formItem">
                    <div class="mb-3">
                        <label for="itemBayaran" class="form-label"><b>Item Bayaran</b> <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="itemBayaran">
                            <option></option>
                            @foreach ($item as $i)
                                <option value="{{ $i->id }}">{{ $i->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="bayaran" class="form-label"><b>Bayaran (RM)</b> <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="bayaran" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary" id="addItemButton">Tambah</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        document.getElementById('formItem').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });

        $('#addItemModal').on('shown.bs.modal', function () {
            $('.select2').select2({
                placeholder: "Sila Pilih",
                dropdownParent: $('#addItemModal')
            });
        });

        $("#addItemButton").click(function() {
            let itemID = $("#itemBayaran").val();
            let itemName = $("#itemBayaran option:selected").text();
            let payment = $("#bayaran").val();

            if (!itemID || !payment) {
                alert("Sila isi semua medan!");
                return;
            }

            let rowCount = $("#itemTableBody tr").length + 1;

            let newRow = `
                <tr>
                    <td>${rowCount}</td>
                    <td>
                        <input type="text" name="item_name[]" class="form-control" value="${itemName}" disabled>
                        <input type="hidden" name="item_id[]" value="${itemID}">
                    </td>
                    <td>
                        <input type="number" name="item_prices[]" class="form-control" value="${payment}" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $("#itemTableBody").append(newRow);
            $("#itemTableBody tr:odd").addClass("table-striped");
            $("#addItemModal").modal('hide');
            $("#formItem")[0].reset();
            $(".select2").val(null).trigger("change");
        });
    });

    function removeRow(button) {
        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: "Adakah anda ingin padam item ini?",
            showCancelButton: true,
            confirmButtonText: "Ya, Padam!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                $(button).closest("tr").remove();
            }
        });
    }

    function submitForm(event, id) {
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
                    url: "{{ route('fa.shellquota.paymentsave', ['id' => '__ID__']) }}".replace('__ID__', id),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                        "Accept": "application/json"
                    },
                    success: function(response) {
                        showAlert("success", "Berjaya Dihantar!", "Berjaya", function() {
                            window.location.href = '{{ route('fa.shellquota.payment') }}';
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $(".text-danger").text("");
                            $.each(errors, function(key, value) {
                                $("#" + key + "_error").html("<strong>" + value[0] + "</strong>");
                            });
                            showAlert("error", "Sila semak borang untuk kesalahan.", "Ralat Pengesahan");
                        } else {
                            let errorMessage = xhr.responseJSON.error || "Ralat tidak dijangka berlaku.";
                            showAlert("error", errorMessage, "Ralat");
                        }
                    }
                });
            }
        });
    }

    function showAlert(type, message, title = "", callback = null) {
        let options = {
            icon: type,
            title: title,
            text: message,
        };

        if (callback) {
            options.showCancelButton = false;
            options.confirmButtonText = "OK";
        }

        Swal.fire(options).then((result) => {
            if (callback && result.isConfirmed) {
                callback();
            }
        });
    }
</script>
@endpush
