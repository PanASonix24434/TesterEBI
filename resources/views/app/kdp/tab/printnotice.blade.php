<div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
    <form id="form3">
        @csrf
        <div class="row">
            <div class="col-9 mb-2">
                <label class="form-label text-primary">Cetakan Notis</label>
            </div>
            {{-- <div class="col-3">
                <div class="mb-3 text-center">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="showTextareaModal('penerima')">+ Tambah Penerima</button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="showTextareaModal('sk')">+ Tambah SK</button>
                </div>
            </div> --}}
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">

        </div>
        {{-- <div class="row">
            <div class="d-flex justify-content-center w-100">
                
                <div id="penerima-container" class="col-6 mb-3">
                    <label class="fw-bold">Senarai Penerima:</label>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th style="width: 5%">Bil</th>
                                <th style="width: 85%">Penerima</th>
                                <th style="width: 10%">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($form->penerima))
                                @foreach ($form->penerima as $index => $item)
                                    <tr id="{{ $item->id }}">
                                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                                        <td>
                                            <textarea name="penerima[]" class="form-control autosize" readonly style="height:auto;overflow:hidden">{{ $item->content }}</textarea>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button class="btn btn-danger btn-sm" type="button" onclick="deleteNotice('{{ $item->id }}','penerima')">×</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                <div id="sk-container" class="col-6 mb-3">
                    <label class="fw-bold">Senarai SK:</label>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th style="width: 5%">Bil</th>
                                <th style="width: 85%">SK</th>
                                <th style="width: 10%">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($form->sk))
                                @foreach ($form->sk as $index => $item)
                                    <tr id="{{ $item->id }}">
                                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                                        <td>
                                            <textarea name="sk[]" class="form-control autosize" readonly style="height:auto;">{{ $item->content }}</textarea>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button class="btn btn-danger btn-sm" type="button" onclick="deleteNotice('{{ $item->id }}','sk')">×</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>


            </div>
        </div> --}}
        <br/>
        <div class="d-flex justify-content-center w-100">
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')"> 
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-info" title="Cetak Notis" onclick="showCetakNotisModal('{{request('id')}}')">
                    <i class="fa fa-print"></i>Cetak Notis
            </button>
            <br/>
        </div>
        <br/>
    </form> 
</div>

<div class="modal fade" id="textareaModal" tabindex="-1" aria-labelledby="textareaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="textareaModalLabel">Tambah Teks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <textarea id="modalTextarea" class="form-control" rows="4" placeholder="Masukkan teks di sini..."></textarea>
        <input type="hidden" id="modalContext">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary" onclick="saveModalContent()">Simpan</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="cetakNotisModal" tabindex="-1" aria-labelledby="cetakNotisModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="cetakNotisForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="cetakNotisModalLabel">Maklumat Cetak Notis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="textarea" class="form-control" name="name" id="name" value="{{$form->signature_name}}" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Jawatan</label>
                <textarea class="form-control" name="title" id="title" required>{{$form->signature_title}} </textarea>
            </div>
            {{-- <div class="mb-3">
                <label for="reference" class="form-label">No. Rujukan</label>
                <input type="textarea" class="form-control" name="reference" id="reference" value="{{$form->signature_reference}}" required>
            </div> --}}
            {{-- <div class="mb-3">
                <label for="signature" class="form-label">Tandatangan (fail gambar)</label>
                <input type="file" class="form-control" name="signature" id="signature" accept="image/*" required>
            </div> --}}
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan & Cetak</button>
        </div>
      </form>
    </div>
  </div>
</div>



@push('scripts')

<script>
    function showCetakNotisModal() {
        const modal = new bootstrap.Modal(document.getElementById('cetakNotisModal'));
        modal.show();
    }

    function resizeTextareas() {
        document.querySelectorAll('textarea.autosize').forEach(textarea => {
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight + 3) + 'px';
        });
    }

    document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', function (e) {
            resizeTextareas();
        });
    });

    document.getElementById('cetakNotisForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        formData.append('sample_area_id', "{{ request('id') }}");

        fetch("{{ route('kdp.samplearea.savenoticeinfo') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal simpan data!');
            return res.json();
        })
        .then(data => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('cetakNotisModal'));
            modal.hide();

            // Open the print URL
            const url = "{{ route('kdp.samplearea.print.notice.file', ['id' => '__ID__']) }}".replace('__ID__', "{{ request('id') }}");
            window.open(url, '_blank');
        })
        .catch(err => {
            alert(err.message);
        });
    });
</script>

<script>
let penerimaCount = 0;
let skCount = 0;

function showTextareaModal(type) {
    document.getElementById('modalTextarea').value = '';
    document.getElementById('modalContext').value = type;

    const myModal = new bootstrap.Modal(document.getElementById('textareaModal'));
    myModal.show();
}

function saveModalContent() {
    const content = document.getElementById('modalTextarea').value.trim();
    const type = document.getElementById('modalContext').value;
    const sampleAreaId = "{{ request('id') }}";

    if (!content) return;

    fetch("{{ route('kdp.samplearea.savenotice',['sample_area_id'=> request('id')]) }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            content: content,
            type: type,
            sample_area_id: sampleAreaId
        })
    })
    .then(response => {
        if (response.status === 200) {
            return response.json(); 
        } else {
            throw new Error('Gagal simpan! (Status: ' + response.status + ')');
        }
    })
    .then(data => {
        const id = `${data.data.id}`;
        const container = document.querySelector(`#${type}-container tbody`);
        const rowCount = container.querySelectorAll('tr').length + 1;

        const html = `
            <tr id="${id}">
                <td class="text-center align-middle">${rowCount}</td>
                <td>
                    <textarea name="${type}[]" class="form-control autosize" readonly style="height:auto;">${content}</textarea>
                </td>
                <td class="text-center align-middle">
                    <button class="btn btn-danger btn-sm" type="button" onclick="deleteNotice('${id}','${type}')">×</button>
                </td>
            </tr>
        `;

        container.insertAdjacentHTML('beforeend', html);

        // Hide modal
        const modalElement = bootstrap.Modal.getInstance(document.getElementById('textareaModal'));
        modalElement.hide();
        
    })
    .catch(error => {
        console.error(error);
    });
}


function deleteNotice(id,type) {
    if (!confirm("Are you sure you want to delete this item?")) return;

    fetch("{{ route('kdp.samplearea.deletenotice',['sample_area_id'=> request('id')]) }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ id })
    })
    .then(res => {
        if (res.status === 200) {
            document.getElementById(`${id}`).remove();
        } else {
            
        }
    })
    .catch(() => alert("Error occurred while deleting."));
}

</script>


@endpush