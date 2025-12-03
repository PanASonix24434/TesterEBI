<input type="hidden" name="current_form" value="formD">

<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-0">Rekod Kesihatan Nelayan</h5>
        <small class="text-muted">
            Senarai maklumat pemeriksaan dan perakuan kesihatan nelayan yang telah direkodkan berdasarkan
            rekod terdahulu.
        </small>
    </div>

    <div>
        <!-- Download form link (styled as button) -->
        <a href="{{ route('public.download.pkn') }}" class="btn btn-primary">
            <i class="fa fa-download"></i> Borang Pemeriksaan Kesihatan Nelayan (PKN.01.2024)
        </a>

    </div>
</div>

<hr>

<!-- Inputs side by side -->
<div class="row g-3">
    <!-- Perakuan Kesihatan dropdown -->
    <div class="col-md-6">
        <label for="perakuan" class="form-label">Perakuan Kesihatan <span class="text-danger">*</span></label>
        <select id="perakuan" name="perakuan" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="1">Sihat</option>
            <option value="0">Tidak Sihat</option>
        </select>
    </div>
    <!-- Upload Pemeriksaan Kesihatan -->
    <div class="col-md-6">
        <label for="pemeriksaan" class="form-label">Muatnaik Pemeriksaan Kesihatan Nelayan <span class="text-danger">*</span></label>
        <input type="file" id="pemeriksaan" name="pemeriksaan" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="text-muted">Format yang dibenarkan: PDF, JPG, PNG, Maksimum : 10MB</small>
    </div>
</div>

<br class="">

<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-0">Rekod Kursus Pantas Nelayan</h5>
        <small class="text-muted">
            Maklumat nombor siri kursus dan sijil yang berkaitan dengan penyertaan nelayan dalam kursus
            singkat.
        </small>
    </div>
</div>
<hr>

<div class="row g-3">
    <!-- Nombor Siri Kursus -->
    <div class="col-md-6">
        <label for="no_siri_kursus" class="form-label">Nombor Siri Kursus</label>
        <input type="text" id="no_siri_kursus" name="no_siri_kursus" class="form-control" value="{{ $certificate->batch->batch_code ?? '-' }}"
            readonly>
    </div>

    <!-- Nombor Siri Sijil -->
    <div class="col-md-6">
        <label for="no_siri_sijil" class="form-label">Nombor Siri Sijil</label>
        <input type="text" id="no_siri_sijil" name="no_siri_sijil" class="form-control" value="{{ $certificate->certificate_number ?? '-' }}"
            readonly>
    </div>
</div>

<br class="">

<!-- Edited ATF form: shows two readonly fields, dropdown inputs, and file upload -->
<div class="row g-3">
    <div class="w-100 d-flex justify-content-between align-items-start">
        <div>
            <h5 class="fw-bold mb-0">Maklumat ATF</h5>
            <small class="text-muted">Maklumat Kawasan tangkapan dan spesies ikan (asal & input pilihan).</small>
        </div>
    </div>
    <hr>

    <!-- Readonly fields (Kawasan Tangkapan Asal, Spesies Ikan Asal) -->
    <div class="row g-3 mb-2">
        <div class="col-md-6">
            <label for="kawasan_tangkapan_asal" class="form-label">Kawasan Tangkapan Asal</label>
            <input type="text" id="kawasan_tangkapan_asal" name="kawasan_tangkapan_asal" class="form-control" value="Laut Barat" readonly>
        </div>

        <div class="col-md-6">
            <label for="spesies_ikan_asal" class="form-label">Spesies Ikan Asal</label>
            <input type="text" id="spesies_ikan_asal" name="spesies_ikan_asal" class="form-control" value="Ikan Tenggiri" readonly>
        </div>
    </div>

    <!-- Dropdown inputs (editable) -->
    <div class="row g-3 mb-2">
        <div class="col-md-6">
            <label for="kawasan_tangkapan" class="form-label">Kawasan Tangkapan <span class="text-danger">*</span></label>
            <select id="kawasan_tangkapan" name="kawasan_tangkapan" class="form-select" required>
                <option value="">-- Sila pilih kawasan --</option>
                <option value="laut_barat">Laut Barat</option>
                <option value="laut_timur">Laut Timur</option>
                <option value="perairan_dalam">Perairan Dalam</option>
                <option value="perairan_semula_jadi">Perairan Semula Jadi</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="spesies_ikan" class="form-label">Spesies Ikan <span class="text-danger">*</span></label>
            <select id="spesies_ikan" name="spesies_ikan" class="form-select" required>
                <option value="">-- Sila pilih spesies --</option>
                <option value="tenggiri">Ikan Tenggiri</option>
                <option value="kembung">Ikan Kembung</option>
                <option value="tuna">Ikan Tuna</option>
                <option value="pari">Ikan Pari</option>
            </select>
        </div>
    </div>

    <hr class="my-5">

    <div class="mb-3">
        <div class="w-100 d-flex justify-content-between align-items-start">
            <div>
                <h5 class="fw-bold mb-0">Muat Naik Dokumen Sokongan</h5>
                <small class="text-muted">
                    Sila muat naik dokumen sokongan berkaitan dengan permohonan.
                </small>
            </div>
        </div>
        <hr>

        <div class="table-responsive rounded border">
            <table class="mb-0 table align-middle" id="fileUploadTable">
                <thead class="table-primary">
                    <tr>
                        <th style="width:5%">Bil</th>
                        <th style="width:35%">Keterangan Dokumen</th>
                        <th style="width:45%">Fail Dokumen</th>
                        <th style="width:15%">Tindakan</th>
                    </tr>
                </thead>
                <tbody id="fileUploadBody">
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            <input type="text" name="file_description[]" class="form-control" placeholder="Keterangan Dokumen" required>
                        </td>
                        <td>
                            <input type="file" name="dokumen_sokongan[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                required>
                            <small class="text-muted">Format Dibenarkan PDF, JPG, PNG, DOC. Maksimum 10MB</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm remove-row d-none">−</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Add Row Button (Bottom Left) -->
        <div class="mt-2">
            <button type="button" class="btn btn-outline-primary btn-sm add-row">
                <i class="fa fa-plus"></i> Tambah Dokumen
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tbody = document.getElementById('fileUploadBody');
            const addBtn = document.querySelector('.add-row');

            addBtn.addEventListener('click', function() {
                const rowCount = tbody.querySelectorAll('tr').length + 1;

                const newRow = document.createElement('tr');
                newRow.innerHTML = `
      <td class="text-center">${rowCount}</td>
      <td>
        <input type="text" name="file_description[]" class="form-control" placeholder="Keterangan Dokumen" required>
      </td>
      <td>
        <input type="file" name="dokumen_sokongan[]" class="form-control"
               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
        <small class="text-muted">PDF, JPG, PNG, DOC (maks. 5MB)</small>
      </td>
      <td>
        <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i </button>
      </td>
    `;
                tbody.appendChild(newRow);
                updateRowNumbers();
            });

            tbody.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    e.target.closest('tr').remove();
                    updateRowNumbers();
                }
            });

            function updateRowNumbers() {
                [...tbody.querySelectorAll('tr')].forEach((tr, index) => {
                    tr.querySelector('td:first-child').textContent = index + 1;
                });
            }
        });
    </script>

</div>

<br>

<hr class="my-1">

<div class="form-check mb-4 mt-4 text-center">
    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
    <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
        undang-undang boleh dikenakan ke atas saya.
    </label>
</div>

<div class="text-center">
    <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button>
</div>

</div>

<div class="card-footer bg-white">

</div>
