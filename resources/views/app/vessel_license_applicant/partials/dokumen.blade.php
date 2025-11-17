<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Dokumen Diperlukan
</h6>

<div class="container-fluid mt-4">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead style="background-color: #e6f0fb;">
                <tr>
                    <th style="width: 35%;">Dokumen</th>
                    <th style="width: 65%;">Muat Naik Fail</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold align-middle">Salinan Kad Pengenalan / Passport pemohon dan pemegang saham <span
                            class="text-danger">*</span></td>
                    <td>
                        <div id="icPassportWrapper">
                            @foreach ($document->icPassports ?? [] as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                            <label class="form-label">Pilih fail:</label>
                            <input type="file" name="ic_passport[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" onclick="addICPassport()" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Dokumen
                            </button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Aset Syarikat <span class="text-danger">*</span></td>
                    <td>
                        <div id="assetCompanyWrapper">
                            @foreach ($document->assetCompanies ?? [] as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                            <label class="form-label">Pilih fail:</label>
                            <input type="file" name="asset_company[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" onclick="addAssetCompany()" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Dokumen
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold align-middle">Kertas Kerja Projek<span class="text-danger">*</span>
                        <br>
                        <a href="#" class="text-primary" download>
                            <i class="fas fa-download"></i> Muat Turun Panduan Kertas Kerja
                        </a>
                    </td>
                    <td>
                        <label for="project_paper_work" class="form-label">Pilih fail:</label>
                        <input type="file" id="project_paper_work" name="project_paper_work" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png" required>
                        @if (!empty($document?->project_paper_work))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->project_paper_work) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                    {{ basename($document->project_paper_work) }}
                                </a>
                            </div>
                        @endif
                    </td>
                </tr>

                @php
                    $ownershipCategory = $application->ownership_category;
                @endphp

                @if (in_array($ownershipCategory, ['Pemilikan Tunggal (Enterprise)', 'Perkongsian']))
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Enterprise)</td>
                        <td>
                            <label for="e_form" class="form-label">Salinan E-Form:</label>
                            <input type="file" id="e_form" name="e_form" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->e_form))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->e_form) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun: {{ basename($document->e_form) }}
                                    </a>
                                </div>
                            @endif
                            <label for="business_profile" class="form-label">Salinan Profil Perniagaan:</label>
                            <input type="file" id="business_profile" name="business_profile" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->business_profile))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->business_profile) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->business_profile) }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Syarikat Sendirian Berhad (Sdn Bhd)')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Syarikat)</td>
                        <td>
                            <label for="form_9" class="form-label">Form 9:</label>
                            <input type="file" id="form_9" name="form_9" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->form_9))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->form_9) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->form_9) }}
                                    </a>
                                </div>
                            @endif
                            <label for="form_24" class="form-label">Form 24:</label>
                            <input type="file" id="form_24" name="form_24" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->form_24))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->form_24) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->form_24) }}
                                    </a>
                                </div>
                            @endif
                            <label for="form_49" class="form-label">Form 49:</label>
                            <input type="file" id="form_49" name="form_49" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->form_49))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->form_49) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->form_49) }}
                                    </a>
                                </div>
                            @endif
                            <label for="form_44" class="form-label">Form 44:</label>
                            <input type="file" id="form_44" name="form_44" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->form_44))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->form_44) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->form_44) }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Persatuan')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Persatuan)</td>
                        <td>
                            <label for="associated_docs" class="form-label">Dokumen Persatuan:</label>
                            <input type="file" id="associated_docs" name="associated_docs"
                                class="form-control mb-2" accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->associated_docs))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->associated_docs) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->associated_docs) }}
                                    </a>
                                </div>
                            @endif
                            <label for="associated_profit" class="form-label">Dokumen Keuntungan Persatuan:</label>
                            <input type="file" id="associated_profit" name="associated_profit"
                                class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->associated_profit))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->associated_profit) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->associated_profit) }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Koperasi')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Koperasi)</td>
                        <td>
                            <label for="registered_coop" class="form-label">Dokumen Koperasi:</label>
                            <input type="file" id="registered_coop" name="registered_coop"
                                class="form-control mb-2" accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->registered_coop))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->registered_coop) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->registered_coop) }}
                                    </a>
                                </div>
                            @endif
                            <label for="coop_profit" class="form-label">Dokumen Keuntungan Koperasi:</label>
                            <input type="file" id="coop_profit" name="coop_profit" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty($document?->coop_profit))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->coop_profit) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->coop_profit) }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endif

                <tr>
                    <td class="fw-bold align-middle">Memorandum And Articles Of Association (MMA)</td>
                    <td>
                        <label for="maa" class="form-label">MMA:</label>
                        <input type="file" id="maa" name="maa" class="form-control mb-2"
                            accept=".pdf,.jpg,.jpeg,.png">
                        @if (!empty($document?->maa))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->maa) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun: {{ basename($document->maa) }}
                                </a>
                            </div>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Pemunya Benefisial</td>
                    <td>
                        <label for="beneficial_doc" class="form-label">Dokumen Pemunya Benefisial:</label>
                        <input type="file" id="beneficial_doc" name="beneficial_doc" class="form-control mb-2"
                            accept=".pdf,.jpg,.jpeg,.png">
                        @if (!empty($document?->beneficial_doc))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->beneficial_doc) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                    {{ basename($document->beneficial_doc) }}
                                </a>
                            </div>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Salinan Terkini Penyata Kewangan (3 bulan terakhir)<span
                            class="text-danger">*</span></td>
                    <td>
                        <div id="latestBankStatementsWrapper">
                            @foreach ($document->latestBankStatements ?? [] as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                            <label class="form-label">Pilih fail:</label>

                            <input type="file" name="latest_bank_statements[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                            <input type="file" name="latest_bank_statements[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                            <input type="file" name="latest_bank_statements[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" onclick="addLatestBankStatement()" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Dokumen
                            </button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Penyata Akaun/Laporan Kewangan yang Telah Diaudit (Terkini) <span
                            class="text-danger">*</span></td>
                    <td>
                        <div id="auditedStatementsWrapper">
                            @foreach ($document->auditedStatements ?? [] as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                            <label class="form-label">Pilih fail:</label>
                            <input type="file" name="audited_statements[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" onclick="addAuditedStatement()" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Dokumen
                            </button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Sokongan (Lain-lain dokument yang menyokong permohonan
                        seperti keterangan harta, pengalaman, jaminan kredit daripada bank dan lain-lain)</td>
                    <td>
                        <div id="supportingDocsWrapper">
                            @foreach ($document->supportingDocs ?? [] as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                            <label class="form-label">Pilih fail:</label>
                            <input type="file" name="supporting_docs[]" class="form-control mb-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" onclick="addSupportingDoc()" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Dokumen
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    function addICPassport() {
        const wrapper = document.getElementById('icPassportWrapper');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'ic_passport[]';
        input.className = 'form-control mb-2';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        wrapper.appendChild(input);
    }

    function addAssetCompany() {
        const wrapper = document.getElementById('assetCompanyWrapper');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'asset_company[]';
        input.className = 'form-control mb-2';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        wrapper.appendChild(input);
    }

    function addLatestBankStatement() {
        const wrapper = document.getElementById('latestBankStatementsWrapper');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'latest_bank_statements[]';
        input.className = 'form-control mb-2';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        wrapper.appendChild(input);
    }

    function addAuditedStatement() {
        const wrapper = document.getElementById('auditedStatementsWrapper');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'audited_statements[]';
        input.className = 'form-control mb-2';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        wrapper.appendChild(input);
    }

    function addSupportingDoc() {
        const wrapper = document.getElementById('supportingDocsWrapper');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'supporting_docs[]';
        input.className = 'form-control mb-2';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        wrapper.appendChild(input);
    }
</script>
