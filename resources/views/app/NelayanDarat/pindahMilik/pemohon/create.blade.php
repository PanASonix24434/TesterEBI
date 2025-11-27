@extends('layouts.app')

@push('styles')
    <style>
        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: white !important;
        }

        .custom-nav-link:hover {
            background-color: white !important;
        }

        .custom-nav-link {
            pointer-events: none;
        }

        .btn-primary {
            background-color: #007bff !important;
            border-color: #007bff !important;
            color: white !important;
        }

        .btn-primary:hover {
            background-color: #0056b3 !important;
            border-color: #0056b3 !important;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                        </div>
                    </div>
                    <div class="col-md-3 align-content-center">
                        <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                            <ol class="breadcrumb text-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('pindahMilik.permohonan-01.index') }}">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="card card-primary card-tabs">
                    <div class="card-header pb-0">
                        <ul class="nav nav-tabs" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab1-link">Maklumat Permohonan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab2-link">Maklumat Pemilik Asal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab3-link">Maklumat Vesel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab4-link">Maklumat Pemilik Baru</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab5-link">Maklumat Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link custom-nav-link" id="tab6-link">Perakuan</a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content" id="pills-tabContent">

                            <!-- TAB 1: Maklumat Permohonan -->
                            <div class="tab-pane fade" id="content-tab1">
                                <form id="store_tab1">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="fw-bold mb-0">Maklumat Permohonan Pindah Milik</h5>
                                        <small class="text-muted">Sila isi maklumat permohonan pindah milik lesen</small>
                                        <hr>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6 mb-3">
                                            <label for="vessel_id" class="form-label">Vesel <span class="text-danger">*</span></label>
                                            <select class="form-control" id="vessel_id" name="vessel_id" required>
                                                <option value="">- Sila Pilih -</option>
                                                @foreach($vessels as $vessel)
                                                    <option value="{{ $vessel->id }}"
                                                        data-zone="{{ $vessel->zone ?? $vessel->zon ?? '' }}"
                                                        {{ old('vessel_id', $userDetail->vessel_id ?? '') == $vessel->id ? 'selected' : '' }}>
                                                        {{ $vessel->no_pendaftaran }}{{ $vessel->vessel_no ? ' - ' . $vessel->vessel_no : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="zone" class="form-label">Zon</label>
                                            <input type="text" class="form-control" id="zone" name="zone" readonly>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6 mb-3">
                                            <label for="new_owner_ic" class="form-label">Nombor Kad Pengenalan Pemilik Baru <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="new_owner_ic" name="new_owner_ic"
                                                value="{{ old('new_owner_ic', $userDetail->new_owner_ic ?? '') }}"
                                                placeholder="Masukkan No. Kad Pengenalan" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="transfer_reason" class="form-label">Sebab Pindah Milik <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="transfer_reason" name="transfer_reason" rows="3"
                                                placeholder="Nyatakan sebab pindah milik" required>{{ old('transfer_reason', $userDetail->transfer_reason ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="{{ route('pindahMilik.permohonan-01.index') }}" class="btn btn-secondary me-2">Kembali</a>
                                        <button type="button" class="btn btn-primary" onclick="saveAndNext('tab1', 'tab2')">Simpan</button>
                                    </div>
                                </form>
                            </div>

                            <!-- TAB 2: Maklumat Pemilik Asal (READ ONLY) -->
                            <div class="tab-pane fade" id="content-tab2">
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-0">Maklumat Pemilik Asal</h5>
                                    <small class="text-muted">Maklumat pemilik asal vesel (tidak boleh diubah)</small>
                                    <hr>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text" class="form-control" value="{{ strtoupper($user->name ?? '') }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nombor Kad Pengenalan</label>
                                        <input type="text" class="form-control" value="{{ $userDetail->icno ?? '' }}" readonly>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tarikh Lahir</label>
                                        <input type="text" class="form-control" value="{{ $userDetail && $userDetail->icno ? \Carbon\Carbon::createFromFormat('ymd', substr($userDetail->icno, 0, 6))->format('d/m/Y') : '' }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" rows="3" readonly>{{ $userDetail ? trim(implode(', ', array_filter([$userDetail->address1 ?? '', $userDetail->address2 ?? '', $userDetail->address3 ?? '']))) : '' }}</textarea>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Poskod</label>
                                        <input type="text" class="form-control" value="{{ $userDetail->poskod ?? '' }}" readonly>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Bandar</label>
                                        <input type="text" class="form-control" value="{{ $userDetail->address3 ?? '' }}" readonly>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Negara</label>
                                        <input type="text" class="form-control" value="MALAYSIA" readonly>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Negeri</label>
                                        <input type="text" class="form-control" value="{{ $stateName ?? '' }}" readonly>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Daerah</label>
                                        <input type="text" class="form-control" value="{{ $districtName ?? '' }}" readonly>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="navigateTab('tab1')">Kembali</button>
                                    <button type="button" class="btn btn-primary" onclick="navigateTab('tab3')">Seterusnya</button>
                                </div>
                            </div>

                            <!-- TAB 3: Maklumat Vesel (READ ONLY) -->
                            <div class="tab-pane fade" id="content-tab3">
                                <form id="store_tab3" method="POST" action="{{ route('pindahMilik.permohonan-01.store-tab-3') }}">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
                                        <small class="text-muted">Maklumat vesel yang akan dipindah milik (tidak boleh diubah)</small>
                                        <hr>
                                    </div>

                                    <div id="vessel-info-display">
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i> Sila pilih vesel di Tab 1 untuk memaparkan maklumat vesel.
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="navigateTab('tab2')">Kembali</button>
                                        <button type="button" class="btn btn-primary" onclick="navigateTab('tab4')">Seterusnya</button>
                                    </div>
                                </form>
                            </div>

                            <!-- TAB 4: Maklumat Pemilik Baru (READ ONLY) -->
                            <div class="tab-pane fade" id="content-tab4">
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-0">Maklumat Pemilik Baru</h5>
                                    <small class="text-muted">Maklumat pemilik baru akan dipaparkan setelah No. IC dimasukkan</small>
                                    <hr>
                                </div>

                                <div id="new-owner-info-display">
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> Sila masukkan No. IC Pemilik Baru di Tab 1 untuk memaparkan maklumat.
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="navigateTab('tab3')">Kembali</button>
                                    <button type="button" class="btn btn-primary" onclick="navigateTab('tab5')">Seterusnya</button>
                                </div>
                            </div>

                            <!-- TAB 5: Maklumat Dokumen -->
                            <div class="tab-pane fade" id="content-tab5">
                                <form id="store_tab5" method="POST" action="{{ route('pindahMilik.permohonan-01.store-tab-5') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="fw-bold mb-0">Maklumat Dokumen Sokongan</h5>
                                        <small class="text-muted">Sila muat naik dokumen yang diperlukan</small>
                                        <hr>
                                    </div>

                                    @php
                                        $documentsData = $documentsTemp ?? [];
                                        $doc1 = collect($documentsData)->firstWhere('title', 'Salinan Kad Pendaftaran Nelayan') ?? [];
                                        $doc2 = collect($documentsData)->firstWhere('title', 'Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat)') ?? [];
                                        $doc3 = collect($documentsData)->firstWhere('title', 'Dokumen Pelepasan daripada Agensi Kewangan') ?? [];
                                        $doc4 = collect($documentsData)->firstWhere('title', 'Dokumen Akuan Doktor Hospital / Klinik Kerajaan bagi Mengesahkan Nelayan tidak Berupaya lagi untuk Mengoperasikan Vesel (bagi pemilik yang jatuh sakit)') ?? [];
                                        $doc5 = collect($documentsData)->firstWhere('title', 'Dokumen Pengesahan Bekerja Sendiri / Keluar Industri (bagi pemilik yang tidak lagi berminat mengoperasikan vesel)') ?? [];
                                        $doc6 = collect($documentsData)->firstWhere('title', 'Dokumen Tambahan') ?? [];
                                    @endphp

                                    <!-- Document 1: Salinan Kad Pendaftaran Nelayan -->
                                    <div class="mb-4">
                                        <label for="kad_pendaftaran_nelayan" class="form-label">
                                            Salinan Kad Pendaftaran Nelayan <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="kad_pendaftaran_nelayan"
                                                        name="kad_pendaftaran_nelayan" accept=".jpg,.jpeg,.png,.pdf" required>
                                                    <label class="custom-file-label" for="kad_pendaftaran_nelayan">
                                                        {{ !empty($doc1['file_path']) ? basename($doc1['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc1['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc1['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB.</small>
                                    </div>

                                    <!-- Document 2: Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat) -->
                                    <div class="mb-4">
                                        <label for="dokumen_pendaftaran_syarikat" class="form-label">
                                            Dokumen Pendaftaran Syarikat yang Masih Sah (jika pemohon adalah syarikat) <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="dokumen_pendaftaran_syarikat"
                                                        name="dokumen_pendaftaran_syarikat" accept=".jpg,.jpeg,.png,.pdf" required>
                                                    <label class="custom-file-label" for="dokumen_pendaftaran_syarikat">
                                                        {{ !empty($doc2['file_path']) ? basename($doc2['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc2['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc2['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB.</small>
                                    </div>

                                    <!-- Document 3: Dokumen Pelepasan daripada Agensi Kewangan -->
                                    <div class="mb-4">
                                        <label for="dokumen_pelepasan_agensi" class="form-label">
                                            Dokumen Pelepasan daripada Agensi Kewangan <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="dokumen_pelepasan_agensi"
                                                        name="dokumen_pelepasan_agensi" accept=".jpg,.jpeg,.png,.pdf" required>
                                                    <label class="custom-file-label" for="dokumen_pelepasan_agensi">
                                                        {{ !empty($doc3['file_path']) ? basename($doc3['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc3['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc3['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB.</small>
                                    </div>

                                    <!-- Document 4: Dokumen Akuan Doktor Hospital / Klinik Kerajaan bagi Mengesahkan Nelayan tidak Berupaya lagi untuk Mengoperasikan Vesel (bagi pemilik yang jatuh sakit) -->
                                    <div class="mb-4">
                                        <label for="dokumen_akuan_doktor" class="form-label">
                                            Dokumen Akuan Doktor Hospital / Klinik Kerajaan bagi Mengesahkan Nelayan tidak Berupaya lagi untuk Mengoperasikan Vesel (bagi pemilik yang jatuh sakit)
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="dokumen_akuan_doktor"
                                                        name="dokumen_akuan_doktor" accept=".jpg,.jpeg,.png,.pdf">
                                                    <label class="custom-file-label" for="dokumen_akuan_doktor">
                                                        {{ !empty($doc4['file_path']) ? basename($doc4['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc4['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc4['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB. (Jika Berkaitan)</small>
                                    </div>

                                    <!-- Document 5: Dokumen Pengesahan Bekerja Sendiri / Keluar Industri (bagi pemilik yang tidak lagi berminat mengoperasikan vesel) -->
                                    <div class="mb-4">
                                        <label for="dokumen_pengesahan_bekerja" class="form-label">
                                            Dokumen Pengesahan Bekerja Sendiri / Keluar Industri (bagi pemilik yang tidak lagi berminat mengoperasikan vesel)
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="dokumen_pengesahan_bekerja"
                                                        name="dokumen_pengesahan_bekerja" accept=".jpg,.jpeg,.png,.pdf">
                                                    <label class="custom-file-label" for="dokumen_pengesahan_bekerja">
                                                        {{ !empty($doc5['file_path']) ? basename($doc5['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc5['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc5['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB. (Jika Berkaitan)</small>
                                    </div>

                                    <!-- Document 6: Dokumen Tambahan (Optional) -->
                                    <div class="mb-4">
                                        <label for="dokumen_tambahan" class="form-label">
                                            Dokumen Tambahan (Jika Ada)
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex-grow: 1;">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="dokumen_tambahan"
                                                        name="dokumen_tambahan" accept=".jpg,.jpeg,.png,.pdf">
                                                    <label class="custom-file-label" for="dokumen_tambahan">
                                                        {{ !empty($doc6['file_path']) ? basename($doc6['file_path']) : 'Pilih Fail' }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if (!empty($doc6['file_path']))
                                                <a class="btn btn-primary" href="#"
                                                    onclick="window.open('{{ route('pindahMilik.permohonan-01.viewTempDocument', ['path' => $doc6['file_path']]) }}', 'popupWindow', 'width=800,height=800'); return false;">
                                                    <i class="fa fa-search p-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimum 5MB.</small>
                                    </div>

                                    <!-- Keterangan bagi Dokumen Tambahan -->
                                    <div class="mb-4">
                                        <label for="keterangan_dokumen" class="form-label">
                                            Keterangan bagi Dokumen Tambahan
                                        </label>
                                        <textarea class="form-control" id="keterangan_dokumen" name="keterangan_dokumen" rows="3"
                                            placeholder="Sila nyatakan keterangan untuk dokumen tambahan">{{ $documentsData['keterangan_dokumen'] ?? '' }}</textarea>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-secondary me-2" onclick="navigateTab('tab4')">Kembali</button>
                                        <button type="button" class="btn btn-primary" onclick="saveAndNext('tab5', 'tab6')">Simpan</button>
                                    </div>
                                </form>
                            </div>

                            <!-- TAB 6: Perakuan -->
                            <div class="tab-pane fade" id="content-tab6">
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-0">Perakuan</h5>
                                    <small class="text-muted">Sila baca dan setuju dengan perakuan di bawah</small>
                                    <hr>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="declaration" name="declaration" required>
                                            <label class="form-check-label" for="declaration">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-secondary me-2" onclick="navigateTab('tab5')">Kembali</button>
                                    <button type="button" class="btn btn-success" onclick="submitApplication()">Hantar</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize first tab
        $('#tab1-link').addClass('active');
        $('#content-tab1').addClass('show active');

        // Handle vessel selection to auto-populate zone
        $('#vessel_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const zone = selectedOption.data('zone');
            $('#zone').val(zone || '');

            // Load vessel information
            const vesselId = $(this).val();
            if (vesselId) {
                loadVesselInfo(vesselId);
            }
        });

        // Handle new owner IC input
        $('#new_owner_ic').on('blur', function() {
            const ic = $(this).val();
            console.log('IC field blur triggered. IC value:', ic, 'Length:', ic.length);
            if (ic && ic.length >= 12) {
                loadNewOwnerInfo(ic);
            } else {
                console.log('IC too short or empty, not loading data');
            }
        });
    });

    function navigateTab(tabId) {
        $('.nav-link').removeClass('active');
        $('.tab-pane').removeClass('show active');

        $('#' + tabId + '-link').addClass('active');
        $('#content-' + tabId).addClass('show active');
    }

    function saveAndNext(currentTab, nextTab) {
        const formId = '#store_' + currentTab;
        const form = $(formId);

        if (form[0].checkValidity() === false) {
            form[0].reportValidity();
            return;
        }

        const formData = new FormData(form[0]);

        // Dynamically construct the route based on current tab
        let url;
        if (currentTab === 'tab1') {
            url = "{{ route('pindahMilik.permohonan-01.store') }}";
        } else if (currentTab === 'tab2') {
            url = "{{ route('pindahMilik.permohonan-01.store-tab-2') }}";
        } else if (currentTab === 'tab3') {
            url = "{{ route('pindahMilik.permohonan-01.store-tab-3') }}";
        } else if (currentTab === 'tab4') {
            url = "{{ route('pindahMilik.permohonan-01.store-tab-4') }}";
        } else if (currentTab === 'tab5') {
            url = "{{ route('pindahMilik.permohonan-01.store-tab-5') }}";
        }

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert('Maklumat berjaya disimpan');
                    navigateTab(nextTab);
                }
            },
            error: function(xhr) {
                alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
            }
        });
    }

    function loadVesselInfo(vesselId) {
        $.ajax({
            url: "{{ route('pindahMilik.permohonan-01.getVesselInfo', '') }}/" + vesselId,
            type: 'GET',
            success: function(response) {
                if (response.success && response.vessel) {
                    const vessel = response.vessel;

                    // Fetch equipment list
                    let equipmentHtml = '<p class="text-muted">Tiada peralatan</p>';
                    if (response.equipment && response.equipment.length > 0) {
                        equipmentHtml = `
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th width="10%">Bil</th>
                                        <th width="60%">Peralatan</th>
                                        <th width="30%">Bilangan Peralatan</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                        response.equipment.forEach((eq, index) => {
                            equipmentHtml += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${eq.name || '-'}</td>
                                    <td>${eq.quantity || '-'}</td>
                                </tr>`;
                        });
                        equipmentHtml += `</tbody></table>`;
                    }

                    let html = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vesel</label>
                                <input type="text" class="form-control" value="${vessel.no_pendaftaran || '-'}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tarikh Tamat Tempoh Lesen</label>
                                <input type="text" class="form-control" value="${vessel.license_expiry || '-'}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pangkalan Asal Vesel</label>
                                <input type="text" class="form-control" value="${vessel.original_base || '-'}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Umur Vesel</label>
                                <input type="text" class="form-control" value="${vessel.vessel_age || '-'}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kulit Vesel</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenama</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Panjang (m)</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lebar (m)</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kuasa Kuda Enjin (kk)</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dalam (m)</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombor Enjin</label>
                                <input type="text" class="form-control" value="-" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Muatan (grt)</label>
                                <input type="text" class="form-control" value="${vessel.grt || '-'}" readonly>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="fw-bold">Senarai Peralatan:</h6>
                            ${equipmentHtml}
                        </div>
                    `;
                    $('#vessel-info-display').html(html);
                }
            },
            error: function() {
                $('#vessel-info-display').html('<div class="alert alert-danger">Ralat memuatkan maklumat vesel</div>');
            }
        });
    }

    function loadNewOwnerInfo(ic) {
        console.log('Loading new owner info for IC:', ic);

        $.ajax({
            url: "{{ route('pindahMilik.permohonan-01.getNewOwnerInfo') }}",
            type: 'POST',
            data: {
                ic: ic,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log('Response received:', response);
                if (response.success && response.owner) {
                    const owner = response.owner;
                    let html = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" value="${owner.name || ''}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombor Kad Pengenalan</label>
                                <input type="text" class="form-control" value="${owner.icno || ''}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tarikh Lahir</label>
                                <input type="text" class="form-control" value="${owner.birthdate || ''}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Warganegara</label>
                                <input type="text" class="form-control" value="${owner.warganegara || 'MALAYSIA'}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" rows="3" readonly>${owner.address || ''}</textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Poskod</label>
                                <input type="text" class="form-control" value="${owner.postcode || ''}" readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bandar</label>
                                <input type="text" class="form-control" value="${owner.city || ''}" readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Negara</label>
                                <input type="text" class="form-control" value="${owner.country || 'MALAYSIA'}" readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Negeri</label>
                                <input type="text" class="form-control" value="${owner.state || ''}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Daerah</label>
                                <input type="text" class="form-control" value="${owner.district || ''}" readonly>
                            </div>
                        </div>
                    `;
                    $('#new-owner-info-display').html(html);
                } else {
                    $('#new-owner-info-display').html('<div class="alert alert-warning">Maklumat pemilik baru tidak dijumpai. Sila semak No. IC.</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response:', xhr.responseText);
                $('#new-owner-info-display').html('<div class="alert alert-danger">Ralat memuatkan maklumat pemilik baru: ' + error + '</div>');
            }
        });
    }

    function submitApplication() {
        if (!$('#declaration').is(':checked')) {
            alert('Sila tandakan kotak perakuan terlebih dahulu');
            return;
        }

        if (confirm('Adakah anda pasti untuk menghantar permohonan ini?')) {
            $.ajax({
                url: "{{ route('pindahMilik.permohonan-01.store-tab-6') }}",
                type: 'POST',
                data: {
                    declaration: 1,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        alert('Permohonan berjaya dihantar!');
                        window.location.href = "{{ route('pindahMilik.permohonan-01.index') }}";
                    }
                },
                error: function(xhr) {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi'));
                }
            });
        }
    }

    // Handle custom file input labels
    $(document).on('change', '.custom-file-input', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
    });

    // Display success/error messages
    var msgSuccess = @json(Session::get('success'));
    if (msgSuccess) { alert(msgSuccess); }
    var msgError = @json(Session::get('error'));
    if (msgError) { alert(msgError); }
</script>
@endpush
