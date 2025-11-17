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
                        @if (!empty($document->icPassports))
                            @foreach ($document->icPassports as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Aset Syarikat <span class="text-danger">*</span></td>
                    <td>
                        @if (!empty($document->assetCompanies))
                            @foreach ($document->assetCompanies as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">
                        Kertas Kerja Projek<span class="text-danger">*</span><br>
                        <a href="#" class="text-primary" download>
                            <i class="fas fa-download"></i> Muat Turun Panduan Kertas Kerja
                        </a>
                    </td>
                    <td>
                        @if (!empty($document?->project_paper_work))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->project_paper_work) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                    {{ basename($document->project_paper_work) }}
                                </a>
                            </div>
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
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
                            @if (!empty($document?->e_form))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->e_form) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun: {{ basename($document->e_form) }}
                                    </a>
                                </div>
                            @endif
                            @if (!empty($document?->business_profile))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->business_profile) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->business_profile) }}
                                    </a>
                                </div>
                            @endif
                            @if (empty($document?->e_form) && empty($document?->business_profile))
                                <span class="text-muted">Tiada dokumen dimuat naik.</span>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Syarikat Sendirian Berhad (Sdn Bhd)')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Syarikat)</td>
                        <td>
                            @foreach (['form_9' => 'Form 9', 'form_24' => 'Form 24', 'form_49' => 'Form 49', 'form_44' => 'Form 44'] as $field => $label)
                                @if (!empty($document?->$field))
                                    <div class="mt-2">
                                        <a href="{{ asset('/storage/'.$document->$field) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                            {{ basename($document->$field) }}
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                            @if (empty($document?->form_9) && empty($document?->form_24) && empty($document?->form_49) && empty($document?->form_44))
                                <span class="text-muted">Tiada dokumen dimuat naik.</span>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Persatuan')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Persatuan)</td>
                        <td>
                            @if (!empty($document?->associated_docs))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->associated_docs) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->associated_docs) }}
                                    </a>
                                </div>
                            @endif
                            @if (!empty($document?->associated_profit))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->associated_profit) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->associated_profit) }}
                                    </a>
                                </div>
                            @endif
                            @if (empty($document?->associated_docs) && empty($document?->associated_profit))
                                <span class="text-muted">Tiada dokumen dimuat naik.</span>
                            @endif
                        </td>
                    </tr>
                @elseif($ownershipCategory == 'Koperasi')
                    <tr>
                        <td class="fw-bold align-middle">Salinan Profil Perniagaan (Koperasi)</td>
                        <td>
                            @if (!empty($document?->registered_coop))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->registered_coop) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->registered_coop) }}
                                    </a>
                                </div>
                            @endif
                            @if (!empty($document?->coop_profit))
                                <div class="mt-2">
                                    <a href="{{ asset('/storage/'.$document->coop_profit) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($document->coop_profit) }}
                                    </a>
                                </div>
                            @endif
                            @if (empty($document?->registered_coop) && empty($document?->coop_profit))
                                <span class="text-muted">Tiada dokumen dimuat naik.</span>
                            @endif
                        </td>
                    </tr>
                @endif

                <tr>
                    <td class="fw-bold align-middle">Memorandum And Articles Of Association (MMA)</td>
                    <td>
                        @if (!empty($document?->maa))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->maa) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun: {{ basename($document->maa) }}
                                </a>
                            </div>
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Pemunya Benefisial</td>
                    <td>
                        @if (!empty($document?->beneficial_doc))
                            <div class="mt-2">
                                <a href="{{ asset('/storage/'.$document->beneficial_doc) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                    {{ basename($document->beneficial_doc) }}
                                </a>
                            </div>
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Salinan Terkini Penyata Kewangan (3 bulan terakhir)<span
                            class="text-danger">*</span></td>
                    <td>
                        @if (!empty($document->latestBankStatements))
                            @foreach ($document->latestBankStatements as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Penyata Akaun/Laporan Kewangan yang Telah Diaudit (Terkini) <span
                            class="text-danger">*</span></td>
                    <td>
                        @if (!empty($document->auditedStatements))
                            @foreach ($document->auditedStatements as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="fw-bold align-middle">Dokumen Sokongan (Lain-lain dokument yang menyokong permohonan seperti keterangan harta, pengalaman, jaminan kredit daripada bank dan lain-lain)</td>
                    <td>
                        @if (!empty($document->supportingDocs))
                            @foreach ($document->supportingDocs as $file)
                                <div class="mb-2">
                                    <a href="{{ asset('/storage/'.$file->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat / Muat Turun:
                                        {{ basename($file->file_path) }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">Tiada dokumen dimuat naik.</span>
                        @endif
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>
