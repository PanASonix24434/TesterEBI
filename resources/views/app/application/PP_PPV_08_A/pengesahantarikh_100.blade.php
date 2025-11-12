@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .btn-custom {
            background-color: #0077ff;
            color: white;
        }

        .btn-custom:hover {
            background-color: #0077ff;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .form-group {
            flex: 1;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 5px;
        }

        .nav-tabs .nav-link:not(.active) {
            color: white !important;
        }

        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: white !important;
        }

        .nav-tabs-2 .nav-link.active {
            background-color: #f0f0f0 !important;
            color: #333 !important;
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
                            <h3 class="mb-0">Pengesahan Tarikh Mesyuarat 100% Pembinaan Vesel</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - P(KEJ)</small>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <div class="card card-primary">
                    <div class="card-header bg-primary pb-0">
                        <ul class="nav nav-tabs" id="pengesahan100Tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                    aria-controls="pemohon" aria-selected="false">Pemohon</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                    aria-controls="vesel" aria-selected="false">Vesel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                    aria-controls="permohonan" aria-selected="false">Permohonan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                    aria-controls="dokumen" aria-selected="false">Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                    aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab"
                                    aria-controls="lpi" aria-selected="false">Laporan LPI</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab"
                                    href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan"
                                    aria-selected="false">Laporan Kejuruteraan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                    aria-controls="status" aria-selected="false">Status Permohonan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan"
                                    role="tab" aria-controls="tindakan" aria-selected="true">Tindakan</a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content mt-3" id="pengesahan100TabContent">
                        <div class="tab-pane fade" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                            aria-labelledby="laporanKejuruteraan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <div class="card-body">
                                <h4 class="mb-3">Pengesahan Tarikh</h4>

                                @php
                                    $newMeetingTimeValue = old('new_meeting_time');
                                    if ($newMeetingTimeValue === null) {
                                        $timeValue = $kickoff->new_meeting_time ?? null;
                                        if ($timeValue instanceof \Carbon\Carbon) {
                                            $newMeetingTimeValue = $timeValue->format('H:i');
                                        } elseif (!empty($timeValue)) {
                                            try {
                                                $newMeetingTimeValue = \Carbon\Carbon::parse($timeValue)->format('H:i');
                                            } catch (\Throwable $e) {
                                                $newMeetingTimeValue = $timeValue;
                                            }
                                        }
                                    }
                                @endphp

                                <form id="meetingForm" method="POST"
                                    action="{{ route('special-vessel-application-new.surat-jemputan-100.submit', ['uuid' => $mesyuarat100->uuid]) }}">
                                    @csrf
                                    <input type="hidden" name="active_tab" id="active_tab"
                                        value="{{ old('active_tab', 'tindakan') }}">

                                    <div class="mb-3">
                                        <label for="current_meeting_date" class="form-label fw-bold">Cadangan Tarikh</label>
                                        <input type="text" class="form-control" id="current_meeting_date"
                                            name="current_meeting_date"
                                            value="{{ isset($kickoff->suggested_date) ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('d/m/Y') : '-' }}"
                                            readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="meeting_time" class="form-label fw-bold">Cadangan Masa</label>
                                        <input type="text" class="form-control" id="meeting_time" name="meeting_time"
                                            value="{{ isset($kickoff->meeting_time) ? \Carbon\Carbon::parse($kickoff->meeting_time)->format('h:i A') : '-' }}"
                                            readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="shipyard" class="form-label fw-bold">Tempat Mesyuarat</label>
                                        <input type="text" class="form-control" id="shipyard" name="shipyard"
                                            value="{{ $kickoff->shipyard_suggestion ?? '-' }}" readonly>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Persetujuan</label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="Setuju_pkej" id="ya"
                                                value="Ya" {{ old('Setuju_pkej', $mesyuarat100->Setuju_pkej ?? '') == 'Ya' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ya">Ya</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="Setuju_pkej" id="tidak"
                                                value="Tidak" {{ old('Setuju_pkej', $mesyuarat100->Setuju_pkej ?? '') == 'Tidak' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tidak">Tidak</label>
                                        </div>
                                    </div>

                                    <div id="newDateFields" style="display: none;">
                                        <div class="mb-3">
                                            <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                            <input type="date" class="form-control" id="newdate"
                                                name="cadangan_tarikh_mesyuarat_baru"
                                                value="{{ old('cadangan_tarikh_mesyuarat_baru', $mesyuarat100->cadangan_tarikh_mesyuarat_baru ?? '') }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                            <input type="time" class="form-control" id="new_meeting_time"
                                                name="new_meeting_time" value="{{ $newMeetingTimeValue ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_shipyard_suggestion" class="form-label fw-bold">Tempat Mesyuarat
                                                Baru</label>
                                            <input type="text" class="form-control" id="new_shipyard_suggestion"
                                                name="new_shipyard_suggestion"
                                                value="{{ old('new_shipyard_suggestion', $kickoff->new_shipyard_suggestion ?? '') }}">
                                        </div>
                                    </div>

                                    <label for="new_shipyard_suggestion" class="form-label fw-bold">Senarai Jemputan</label>
                                    <div class="table-responsive">
                                        <table class="table" style="table-layout: fixed; width: 100%;">
                                            <tr>
                                                <th colspan="2" class="table-primary">Pengerusi:</th>
                                            </tr>
                                            <tr>
                                                <td style="width: 30%;"><label for="pk_spt_id">PK(KEJ)</label></td>
                                                <td style="width: 70%;">
                                                    <select name="pk_spt_id" id="pk_spt_id" class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('pk_spt_id', $mesyuarat100->
                                                            pk_spt_id ?? '') == $user->id ? 'selected' : '' }}>{{
                                                            $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse($pkkej as $user)
                                                            <option value="{{ $user->id }}" @selected (old('pkej_id', $mesyuarat100->pkej_id ?? '') == $user->id)>{{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
                                            </tr>
                                            <tr>
                                                <td><label for="kcld_kcl_id">KCL/KCLD/PPL/PPLD</label></td>
                                                <td>
                                                    <select name="kcld_kcl_id" id="kcld_kcl_id" class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('kcld_kcl_id',
                                                            $mesyuarat100->kcld_kcl_id ?? '') == $user->id ? 'selected' : ''
                                                            }}>{{ $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse($kcpkej as $user)
                                                            <option value="{{ $user->id }}" @selected (old('kcld_kcl_id', $mesyuarat100->kcld_kcl_id ?? '') == $user->id)>{{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="ppn_id">KC(KEJ)/P(KEJ)</label></td>
                                                <td>
                                                    <select name="ppn_id" id="ppn_select" class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('ppn_id', $mesyuarat100->
                                                            ppn_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name
                                                            }}</option>
                                                        @endforeach --}}
                                                        @forelse($kdpfa as $user)
                                                            <option value="{{ $user->id }}" @selected (old('ppn_id', $mesyuarat100->ppn_id ?? '') == $user->id)>{{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="kdp_fa_daerah_id">PPN (Pangkalan)</label></td>
                                                <td>
                                                    <select name="kdp_fa_daerah_id" id="kdp_fa_daerah_id"
                                                        class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('kdp_fa_daerah_id',
                                                            $mesyuarat100->kdp_fa_daerah_id ?? '') == $user->id ? 'selected'
                                                            : '' }}>{{ $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse($pkkej as $user)
                                                            <option value="{{ $user->id }}" @selected (old('kdp_fa_daerah_id', $mesyuarat100->kdp_fa_daerah_id ?? '') == $user->id)>
                                                                {{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="kdp_fa_limbungan_id">PPN (Limbungan)</label></td>
                                                <td>
                                                    <select name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_id"
                                                        class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('kdp_fa_limbungan_id',
                                                            $mesyuarat100->kdp_fa_limbungan_id ?? '') == $user->id ?
                                                            'selected' : '' }}>{{ $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse($kcpkej as $user)
                                                            <option value="{{ $user->id }}" @selected (old('kdp_fa_limbungan_id', $mesyuarat100->kdp_fa_limbungan_id ?? '') == $user->id)>{{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="kc_kej_daerah_id">KDP/ FA (Pangkalan)</label></td>
                                                <td>
                                                    <select name="kc_kej_daerah_id" id="kc_kej_daerah_id"
                                                        class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('kc_kej_daerah_id',
                                                            $mesyuarat100->kc_kej_daerah_id ?? '') == $user->id ? 'selected'
                                                            : '' }}>{{ $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse($kdpfa as $user)
                                                            <option value="{{ $user->id }}" @selected (old('kc_kej_daerah_id', $mesyuarat100->kc_kej_daerah_id ?? '') == $user->id)>
                                                                {{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="kc_kej_limbungan_id">Pemohon</label></td>
                                                <td>
                                                    <select name="kc_kej_limbungan_id" id="kc_kej_limbungan_id"
                                                        class="form-control">
                                                        <option value="">Pilihan Nama</option>
                                                        {{-- @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('kc_kej_limbungan_id',
                                                            $mesyuarat100->kc_kej_limbungan_id ?? '') == $user->id ?
                                                            'selected' : '' }}>{{ $user->name }}</option>
                                                        @endforeach --}}
                                                        @forelse ($pemohon as $user)
                                                            <option value="{{ $user->id }}" @selected (old('kc_kej_limbungan_id', $mesyuarat100->kc_kej_limbungan_id ?? '') == $user->id)>{{ $user->name }}
                                                            </option>
                                                        @empty
                                                            <option disabled>Tiada pemohon ditemui</option>
                                                        @endforelse
                                                    </select>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                <i class="fa fa-arrow-left me-1"></i> Kembali
                            </button>
                            <button type="button" id="btnNextTab" class="btn btn-light">
                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                            </button>
                            <button type="submit" id="btnSubmit" class="btn btn-success d-none" form="meetingForm">
                                <i class="fa fa-paper-plane me-1"></i> Hantar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="vesselPicModal" tabindex="-1" aria-labelledby="vesselPicModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vesselPicModalLabel">Gambar Vesel Semasa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <img src="{{ $kickoff->vessel_pic_1_path ? asset('storage/' . $kickoff->vessel_pic_1_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}"
                                class="img-fluid rounded border" alt="Vesel 1">
                            <div class="text-center mt-2">Gambar 1</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <img src="{{ $kickoff->vessel_pic_2_path ? asset('storage/' . $kickoff->vessel_pic_2_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}"
                                class="img-fluid rounded border" alt="Vesel 2">
                            <div class="text-center mt-2">Gambar 2</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <img src="{{ $kickoff->vessel_pic_3_path ? asset('storage/' . $kickoff->vessel_pic_3_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}"
                                class="img-fluid rounded border" alt="Vesel 3">
                            <div class="text-center mt-2">Gambar 3</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ya = document.getElementById('ya');
            const tidak = document.getElementById('tidak');
            const newDateFields = document.getElementById('newDateFields');
            const newdate = document.getElementById('newdate');
            const new_meeting_time = document.getElementById('new_meeting_time');
            const new_shipyard_suggestion = document.getElementById('new_shipyard_suggestion');

            function toggleNewFields() {
                if (!newDateFields) {
                    return;
                }

                if (tidak && tidak.checked) {
                    newDateFields.style.display = 'block';
                    if (newdate) newdate.required = true;
                    if (new_meeting_time) new_meeting_time.required = true;
                    if (new_shipyard_suggestion) new_shipyard_suggestion.required = true;
                } else {
                    newDateFields.style.display = 'none';
                    if (newdate) newdate.required = false;
                    if (new_meeting_time) new_meeting_time.required = false;
                    if (new_shipyard_suggestion) new_shipyard_suggestion.required = false;
                }
            }

            if (ya) {
                ya.addEventListener('change', toggleNewFields);
            }
            if (tidak) {
                tidak.addEventListener('change', toggleNewFields);
            }

            toggleNewFields();

            const tabLinks = Array.from(document.querySelectorAll('#pengesahan100Tab .nav-link'));
            const prevTabButton = document.getElementById('btnPrevTab');
            const nextTabButton = document.getElementById('btnNextTab');
            const submitButton = document.getElementById('btnSubmit');
            const activeTabInput = document.getElementById('active_tab');

            const getActiveTabIndex = () => tabLinks.findIndex(link => link.classList.contains('active'));

            const updateTabNavigationButtons = (index = getActiveTabIndex()) => {
                const effectiveIndex = typeof index === 'number' && index >= 0 ? index : Math.max(getActiveTabIndex(), 0);
                const lastTabIndex = Math.max(tabLinks.length - 1, 0);

                if (prevTabButton) {
                    prevTabButton.classList.toggle('d-none', effectiveIndex <= 0);
                }

                if (nextTabButton) {
                    nextTabButton.classList.toggle('d-none', effectiveIndex >= lastTabIndex);
                }

                if (submitButton) {
                    submitButton.classList.toggle('d-none', effectiveIndex < lastTabIndex);
                }
            };

            const showTabByIndex = (index) => {
                const tabLink = tabLinks[index];
                if (tabLink) {
                    new bootstrap.Tab(tabLink).show();
                }
            };

            if (prevTabButton) {
                prevTabButton.addEventListener('click', () => {
                    const currentIndex = getActiveTabIndex();
                    if (currentIndex > 0) {
                        showTabByIndex(currentIndex - 1);
                    }
                });
            }

            if (nextTabButton) {
                nextTabButton.addEventListener('click', () => {
                    const currentIndex = getActiveTabIndex();
                    if (currentIndex < tabLinks.length - 1) {
                        showTabByIndex(currentIndex + 1);
                    }
                });
            }

            tabLinks.forEach(link => {
                link.addEventListener('shown.bs.tab', (event) => {
                    if (activeTabInput) {
                        const href = event.target.getAttribute('href');
                        if (href) {
                            activeTabInput.value = href.replace('#', '');
                        }
                    }
                    updateTabNavigationButtons();
                });
            });

            if (activeTabInput && activeTabInput.value) {
                const selector = `#pengesahan100Tab .nav-link[href="#${activeTabInput.value}"]`;
                const activeTrigger = document.querySelector(selector);
                if (activeTrigger) {
                    new bootstrap.Tab(activeTrigger).show();
                }
            }

            updateTabNavigationButtons();
        });
    </script>
@endpush