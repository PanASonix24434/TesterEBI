@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C</h3>
                            {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}}
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C(Terpakai Tempatan) -
                                Pemohon</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Permohonan
                                </div>

                                <div class="card-body">
                                    <form id="supporting-docs-form"
                                        action="{{ route('PP-PPV-04-B.Permohonan.storecreate') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf

                                        @if (!empty($negativeApplication))
                                            <input type="hidden" name="ppv04b_id" value="{{ $negativeApplication->id }}">
                                        @endif


                                        <!-- ========== Dokumen Yang Diperlukan ========== -->
                                        <h5 class="fw-bold mb-0">Dokumen Yang Diperlukan</h5>
                                        <small class="text-muted">Sila muat naik dokumen berkaitan vesel terpakai yang
                                            hendak didaftarkan.</small>
                                        <hr class="mb-3">

                                        @if (!empty($shouldShowSemakanRemarks))
                                            <div class="alert alert-warning d-flex align-items-start gap-3">
                                                <span class="me-2 text-warning">
                                                    <i class=""></i>
                                                </span>
                                                <div>
                                                    <div class="fw-bold text-uppercase small mb-1">Semakan Ulasan Pegawai</div>
                                                    <div class="text-dark" style="white-space: pre-wrap;">
                                                        {!! nl2br(e($semakanRemarks)) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($shouldShowSupportRemarks))
                                            <div class="alert alert-warning d-flex align-items-start gap-3">
                                                <span class="me-2 text-warning">
                                                    <i class=""></i>
                                                </span>
                                                <div>
                                                    <div class="fw-bold text-uppercase small mb-1">Semakan Ulasan Pegawai</div>
                                                    <div class="text-dark" style="white-space: pre-wrap;">
                                                        {!! nl2br(e($supportRemarks)) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- 1) Geran Vesel (Vesel Terpakai Pelesenan) -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold mb-0" for="geran_vesel">
                                                Geran Vesel / Pendaftaran Vesel <span class="text-danger"></span>
                                            </label>
                                            <div class="small text-muted mb-1">Muat naik salinan geran vesel / pendaftaran
                                                vesel.</div>
                                            <input id="geran_vesel" name="geran_vesel" type="file" class="form-control"
                                                accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum:
                                                10MB.</small>
                                        </div>

                                        <!-- 2) Lesen Vesel -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold mb-0" for="lesen_vesel">
                                                Lesen Vesel <span class="text-danger"></span>
                                            </label>
                                            <div class="small text-muted mb-1">Muat naik dokumen lesen vesel.</div>
                                            <input id="lesen_vesel" name="lesen_vesel" type="file" class="form-control"
                                                accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum:
                                                10MB.</small>
                                        </div>

                                        <!-- 3) Dokumen Pembatalan Lesen Vesel -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold mb-0" for="dokumen_pembatalan_lesen">
                                                Dokumen Pembatalan Lesen Vesel <span class="text-danger"></span>
                                            </label>
                                            <div class="small text-muted mb-1">Muat naik dokumen pembatalan lesen vesel.
                                            </div>
                                            <input id="dokumen_pembatalan_lesen" name="dokumen_pembatalan_lesen" type="file"
                                                class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum:
                                                10MB.</small>
                                        </div>

                                        <!-- 4) Surat Jual Beli Lesen Terpakai & Enjin / Akuan Sumpah -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold mb-0" for="surat_jual_beli_lesen_enjin">
                                                Surat Jual Beli Vesel Terpakai dan Enjin / Akuan Sumpah <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="small text-muted mb-1">
                                                Muat naik dokumen jual beli vesel terpakai dan enjin / akuan sumpah yang
                                                sah.
                                            </div>
                                            <input id="surat_jual_beli_lesen_enjin" name="surat_jual_beli_lesen_enjin"
                                                type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum:
                                                10MB.</small>
                                        </div>


                                        <div class="mb-3 border p-2 rounded">
                                            <label class="form-label fw-bold">Dokumen Tambahan</label>

                                            <div class="table-responsive">
                                                <table class="table-borderless table align-middle" id="fileTable">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th style="width:50px;">Bil</th>
                                                            <th>Nama / Deskripsi Fail</th>
                                                            <th style="width:250px;">Muat Naik Fail</th>
                                                            <th style="width:80px;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center">1</td>
                                                            <td>
                                                                <input type="text" name="file_descriptions[]"
                                                                    class="form-control"
                                                                    placeholder="Contoh: Dokumen Tambahan 1">
                                                            </td>
                                                            <td>
                                                                <input type="file" name="attachments[]" class="form-control"
                                                                    accept=".pdf,.jpg,.jpeg,.png">
                                                            </td>
                                                            <td class="text-center">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger remove-row">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <hr>
                                            </div>

                                            <button type="button" class="btn btn-sm btn-primary" id="addRowBtn">
                                                <i class="fa fa-plus me-1"></i> Tambah Lampiran
                                            </button>

                                            <small class="text-muted d-block mt-2">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                                            </small>
                                        </div>

                                        <script>
                                            document.addEventListener('DOMContentLoaded', () => {
                                                const tableBody = document.querySelector('#fileTable tbody');
                                                const addRowBtn = document.getElementById('addRowBtn');

                                                // Add row
                                                addRowBtn.addEventListener('click', () => {
                                                    const rowCount = tableBody.rows.length + 1;
                                                    const newRow = document.createElement('tr');
                                                    newRow.innerHTML = `
                                  <td class="text-center">${rowCount}</td>
                                  <td><input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Dokumen Tambahan ${rowCount}"></td>
                                  <td><input type="file" name="attachments[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></td>
                                  <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button>
                                  </td>
                                `;
                                                    tableBody.appendChild(newRow);
                                                });

                                                // Remove row (event delegation)
                                                tableBody.addEventListener('click', (e) => {
                                                    if (e.target.closest('.remove-row')) {
                                                        const row = e.target.closest('tr');
                                                        row.remove();

                                                        // re-number rows
                                                        [...tableBody.rows].forEach((r, i) => {
                                                            r.cells[0].textContent = i + 1;
                                                        });
                                                    }
                                                });
                                            });
                                        </script>

                                        <hr>

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox"
                                                name="declaration">
                                            <label class="form-check-label fw-semibold text-secondary"
                                                for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang
                                                diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak
                                                permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4"
                                                disabled>Hantar Permohonan</button>
                                        </div>

                                    </form>
                                    <script>
                                        // Optional UX: enable submit only when declaration is checked
                                        document.addEventListener('DOMContentLoaded', () => {
                                            const chk = document.getElementById('declarationCheckbox');
                                            const btn = document.getElementById('submitBtn');
                                            const sync = () => btn && (btn.disabled = !chk.checked);
                                            if (chk && btn) {
                                                chk.addEventListener('change', sync);
                                                sync();
                                            }
                                        });
                                    </script>
                                </div>

                                <script>
                                    const checkbox = document.getElementById('declarationCheckbox');
                                    const submitBtn = document.getElementById('submitBtn');

                                    checkbox.addEventListener('change', function () {
                                        submitBtn.disabled = !this.checked;
                                    });
                                </script>

                                <div class="card-footer"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
@endsection

        @push('scripts')
            <script type="text/javascript">
                $(document).ready(function () {

                    $("input[type=text], textarea").each(function () {
                        const currentVal = $(this).val();
                        if (currentVal && typeof currentVal === "string") {
                            $(this).val(currentVal.toUpperCase());
                        }
                    });

                    $(document).on('input', "input[type=text], textarea", function () {
                        $(this).val(function (_, val) {
                            return val.toUpperCase();
                        });
                    });
                });
            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function () {

                    var msgSuccess = @json(Session::get('success'));
                    if (msgSuccess) {
                        alert(msgSuccess);
                    }

                    var msgError = @json(Session::get('error'));
                    if (msgError) {
                        alert(msgError);
                    }
                });
            </script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <!---->
            <script>
                const checkbox = document.getElementById('declarationCheckbox');
                const submitBtn = document.getElementById('submitBtn');

                checkbox.addEventListener('change', function () {
                    submitBtn.disabled = !this.checked;
                });
            </script>
            <!---->
        @endpush