@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Standardized tabs styling (align with other PP_PPV_04_A pages) */
        .nav-tabs .nav-link:not(.active) {
            color: white !important;
            pointer-events: none;
        }

        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-tabs-2 .nav-link.active {
            background-color: #f0f0f0 !important;
            color: #333 !important;
        }

        /* Buttons */
        .btn-custom {
            background-color: #0dac50;
            color: white;
        }

        .btn-custom:hover {
            background-color: #1dbc60;
        }

        /* Forms */
        .form-group {
            flex: 1;
        }

        .form-label {
            font-weight: bold;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <!-- Header Section -->
                <div class="row">
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">Persetujuan Nombor Vesel</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color:white;">Persetujuan Nombor Vesel</h5>
                    </div>


                    @include('app.application.PP_PPV_08_A.partials.basicInfo', [])


                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary">
                            <h5 class="mb-0" style="color:white;">Pengesahan Tarikh</h5>
                        </div>
                        <div class="card-body">
                            <form id="meetingForm" method="POST">
                                @csrf
                                <input type="hidden" name="uuid" value="{{ $mesyuarat50->uuid ?? '' }}">
                                <!-- Meeting Details Section -->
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
                                <!-- Persetujuan Section -->
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Persetujuan</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persetujuan" id="ya" value="ya"
                                            {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'ya' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="ya">Ya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persetujuan" id="tidak"
                                            value="tidak" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'tidak' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tidak">Tidak</label>
                                    </div>
                                </div>
                                <!-- New Date/Time/Shipyard Fields (hidden by default, shown if 'tidak' is selected) -->
                                <div id="newDateFields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                        <input type="date" class="form-control" id="newdate" name="newdate"
                                            value="{{ old('newdate', $kickoff->new_date ?? '') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                        <input type="time" class="form-control" id="new_meeting_time"
                                            name="new_meeting_time"
                                            value="{{ old('new_meeting_time', $kickoff->new_meeting_time ?? '') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_shipyard_suggestion" class="form-label fw-bold">Tempat Mesyuarat
                                            Baru</label>
                                        <input type="text" class="form-control" id="new_shipyard_suggestion"
                                            name="new_shipyard_suggestion"
                                            value="{{ old('new_shipyard_suggestion', $kickoff->new_shipyard_suggestion ?? '') }}">
                                    </div>
                                </div>
                                <!-- End Meeting Details Section -->
                                <table class="table" style="table-layout: fixed; width: 100%;">
                                    <label for="new_shipyard_suggestion" class="form-label fw-bold">Senarai Jemputan</label>
                                    <tr>
                                        <th colspan="2" class="table-primary">Pengerusi:</th>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%;"><label for="pk_spt_id">PK(KEJ)</label></td>
                                        <td style="width: 70%;">
                                            <select name="pk_spt_id" id="pk_spt_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
                                    </tr>
                                    <tr>
                                        <td><label for="kcld_kcl_id">KCL/KCLD/PPL/PPLD</label></td>
                                        <td>
                                            <select name="kcld_kcl_id" id="kcld_kcl_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="ppn_id">KC(KEJ)/P(KEJ)</label></td>
                                        <td>
                                            <select name="ppn_id" id="ppn_select" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kdp_fa_daerah_id">PPN (Pangkalan)</label></td>
                                        <td>
                                            <select name="kdp_fa_daerah_id" id="kdp_fa_daerah_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kdp_fa_limbungan_id">PPN (Limbungan)</label></td>
                                        <td>
                                            <select name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kc_kej_daerah_id">KDP/ FA (Pangkalan)</label></td>
                                        <td>
                                            <select name="kc_kej_daerah_id" id="kc_kej_daerah_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kc_kej_limbungan_id">KDP/ FA (Limbungan)</label></td>
                                        <td>
                                            <select name="kc_kej_limbungan_id" id="kc_kej_limbungan_id" class="form-select">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                <div class="d-flex justify-content-center gap-3 mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="submitSave()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="submitHantar()">
                                        Hantar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vessel Picture Modal -->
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



        {{-- <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Ralat pengesahan input:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <form action="{{ route('tarikh-50.persetujuan.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="uuid" value="{{ $mesyuarat50->uuid }}">

                <!-- Nombor Vesel -->
                <div class="form-group">
                    <label for="nombor_vesel" class="form-label">Nombor Vesel yang dijana</label>
                    <input type="text" class="form-control" id="nombor_vesel" name="nombor_vesel"
                        value="Nombor vesel yang dijana" readonly>
                </div>

                <!-- Perakuan Pemilik -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Persetujuan Pemilik:</label><br>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="setuju_pemilik" id="setuju" value="Setuju"
                            required>
                        <label class="form-check-label" for="setuju">Setuju</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="setuju_pemilik" id="tidak_setuju"
                            value="Tidak_Setuju">
                        <label class="form-check-label" for="tidak_setuju">Tidak Setuju</label>
                    </div>
                </div>

                <!-- Confirmation Checkbox -->
                <div class="mt-10">
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmation" name="akuan_permohon"
                                value="1" required>
                            <label class="form-check-label" for="confirmation">Saya mengaku dan mengesahkan maklumat yang
                                diberikan adalah benar.</label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="submit" class="btn btn-custom">Simpan dan Hantar</button>
                </div>
            </form>
        </div>
    </div>
    </div>
    </div>
    </div> --}}
@endsection

@push('scripts')
    <script>
        // Wire buttons to your own routes (persetujuan group)
        function submitSave() {
            const form = document.getElementById('meetingForm');
            form.action = "{{ route('tarikh-50.persetujuan.submit') }}";
            form.submit();
        }
        function submitHantar() {
            const form = document.getElementById('meetingForm');
            form.action = "{{ route('tarikh-50.persetujuan.submit') }}";
            form.submit();
        }
    </script>
@endpush