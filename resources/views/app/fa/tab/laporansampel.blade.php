<div class="tab-pane fade {{ isset($active) && $active ? 'show active' : '' }}" id="laporansampel" role="tabpanel" aria-labelledby="laporan-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Laporan Pensampelan Benih Kerang / Kerang Dewasa Semulajadi</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <form id="laporansampelform" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Supporting Document Upload -->
            <div class="mb-3 row align-items-center">
                <label for="supporting_doc" class="form-label mb-0">Dokumen Sokongan</label>
                <div class="col-sm-9">
                    @if(!$readonly)
                        <input type="file" class="form-control" id="supporting_doc" name="supporting_doc" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                        <small class="form-text text-muted">Sila muat naik dokumen PDF, DOC, JPG, PNG (maksimum 5MB)</small>
                    @else
                        @if(!empty($form->supporting_doc))
                           <a href="{{ asset($form->supporting_doc) }}" target="_blank">Lihat Dokumen Sokongan</a>
                        @else
                            <span class="text-muted">Tiada dokumen sokongan dimuat naik.</span>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Table and Add Row Button -->
            <div class="row align-items-center">
                <div class="col">
                    <label class="form-label mb-0">Jadual Pensampelan</label>
                </div>
                <div class="col text-end">
                    @if(!$readonly)
                        <button type="button" class="btn btn-primary btn-sm" onclick="addRowLaporan()">Tambah </button>
                    @endif
                </div>
            </div>
            <br>

            <div class="table-responsive">
                <table id="samplingTable" class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Saiz (mm) (X)</th>
                            <th>Bilangan (F)</th>
                            <th>FX = F x X</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Purata FX:</td>
                            <td><input type="text" id="averageFX" class="form-control" readonly></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </form>

        <hr>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-secondary btn-sm" onclick="nextTab('project-tab','laporansampelform')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>

        {!! $save ?? '' !!}

        <button type="button" class="btn btn-primary btn-sm" onclick="validateAndProceed()">Teruskan <i class="fas fa-arrow-right"></i></button>
    </div>
</div>

<script>
let rowIndex = 0;
const isReadonly = {{ $readonly ? 'true' : 'false' }};

// Populate existing reports or add an empty row if none
@if (!empty($form->reports) && count($form->reports) > 0)
    @foreach ($form->reports as $item)
        addRowLaporan({ saiz: {{ $item->size }}, bilangan: {{ $item->frequency }} });
    @endforeach
@else
    addRowLaporan();
@endif

function addRowLaporan(data = {}) {
    const tbody = document.querySelector('#samplingTable tbody');
    const row = tbody.insertRow();

    // No.
    const idxCell = row.insertCell(0);
    idxCell.textContent = rowIndex + 1;

    // Saiz (X)
    const saizCell = row.insertCell(1);
    const saizInput = document.createElement("input");
    saizInput.type = "number";
    saizInput.name = `saiz[${rowIndex}]`;
    saizInput.className = "form-control saiz-input";
    saizInput.value = data.saiz ?? '';
    saizInput.step = "0.1";
    saizInput.min = "4.0";
    saizInput.max = "10.0";
    saizInput.oninput = () => calculateTotal(row);
    if (isReadonly) saizInput.disabled = true;
    saizCell.appendChild(saizInput);

    // Bilangan (F)
    const bilCell = row.insertCell(2);
    const bilInput = document.createElement("input");
    bilInput.type = "number";
    bilInput.name = `bilangan[${rowIndex}]`;
    bilInput.className = "form-control bilangan-input";
    bilInput.value = data.bilangan ?? '';
    bilInput.min = 1;
    bilInput.step = 1;
    bilInput.oninput = () => calculateTotal(row);
    if (isReadonly) bilInput.disabled = true;
    bilCell.appendChild(bilInput);

    // FX (F x X)
    const fxCell = row.insertCell(3);
    const fxInput = document.createElement("input");
    fxInput.type = "number";
    fxInput.name = `jumlah[${rowIndex}]`;
    fxInput.className = "form-control jumlah-input";
    fxInput.readOnly = true;
    fxInput.value = (data.saiz && data.bilangan) ? (data.saiz * data.bilangan).toFixed(2) : '';
    fxCell.appendChild(fxInput);

    // Tindakan (Delete)
    const delCell = row.insertCell(4);
    if (!isReadonly) {
        const delBtn = document.createElement("button");
        delBtn.type = "button";
        delBtn.className = "btn btn-danger btn-sm";
        delBtn.textContent = "Padam";
        delBtn.onclick = () => {
            row.remove();
            updateIndexes();
        };
        delCell.appendChild(delBtn);
    }

    rowIndex++;
    calculateGrandTotal();
}

function calculateTotal(row) {
    const saiz = parseFloat(row.querySelector('.saiz-input').value) || 0;
    const bilangan = parseFloat(row.querySelector('.bilangan-input').value) || 0;
    const jumlah = saiz * bilangan;
    row.querySelector('.jumlah-input').value = jumlah.toFixed(2);
    calculateGrandTotal();
}

function updateIndexes() {
    const rows = document.querySelectorAll('#samplingTable tbody tr');
    rowIndex = 0;
    rows.forEach((row, i) => {
        row.cells[0].textContent = i + 1;
        row.querySelector('.saiz-input').name = `saiz[${i}]`;
        row.querySelector('.bilangan-input').name = `bilangan[${i}]`;
        row.querySelector('.jumlah-input').name = `jumlah[${i}]`;
        rowIndex++;
    });
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let total = 0;
    let count = 0;
    document.querySelectorAll('.jumlah-input').forEach(input => {
        const value = parseFloat(input.value);
        if (!isNaN(value)) {
            total += value;
            count++;
        }
    });

    const average = count > 0 ? (total / count).toFixed(2) : '0.00';
    document.getElementById('averageFX').value = average;
}

function validateAndProceed() {
    let valid = true;
    const rows = document.querySelectorAll('#samplingTable tbody tr');

    if (rows.length === 0) {
        Swal.fire('Ralat', 'Sila tambah sekurang-kurangnya satu laporan.', 'error');
        return;
    }

    rows.forEach(row => {
        const saiz = parseFloat(row.querySelector('.saiz-input').value);
        const bil = parseFloat(row.querySelector('.bilangan-input').value);
        if (isNaN(saiz) || saiz < 4.0 || saiz > 10.0 || isNaN(bil) || bil < 1) {
            row.querySelector('.saiz-input').classList.add('is-invalid');
            row.querySelector('.bilangan-input').classList.add('is-invalid');
            valid = false;
        } else {
            row.querySelector('.saiz-input').classList.remove('is-invalid');
            row.querySelector('.bilangan-input').classList.remove('is-invalid');
        }
    });

    if (!valid) {
        Swal.fire('Ralat', 'Sila isi semua saiz (4.0-10.0) dan bilangan (>0) dengan betul.', 'error');
        return;
    }

    // Call your next tab function here. You may adjust this as needed.
    nextTab({!! $nexttab !!});
}

document.addEventListener("DOMContentLoaded", function () {
    calculateGrandTotal();
});
</script>
