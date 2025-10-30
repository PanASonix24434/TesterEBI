@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* You can add custom styles here if needed */
    /* Example: .some-custom-class { color: red; } */

</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">

    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Pengesahan Tarikh Mesyuarat 50% Pembinaan Vesel</h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru Dalam Negara) - P(KEJ)</small>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            @php
            $today = \Carbon\Carbon::now()->toDateString();
            @endphp


            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            Maklumat Pemohon
                        </div>

                        <div class="card-body">

                            @include('app.VeselZonAB.BDN.pegawai.basicInfo', [])

                            


                            <!-- View Vessel Pictures Button -->
                            <div class="col-12 text-right  mt-3">
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#vesselPicModal">
                                    Lihat Gambar Vesel
                                </button>
                            </div>
                        </div>
                    

                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                        </div>
                        <div class="card-body" style="margin-left:10px; margin-right:10px;">
                            <form id="meetingForm" method="POST">
                                @csrf
                                <!-- Meeting Details Section -->
                                <div class="mb-3">
                                    <label for="current_meeting_date" class="form-label fw-bold">Cadangan Tarikh</label>
                                    <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date" value="{{ isset($kickoff->suggested_date) ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('d/m/Y') : '-' }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="meeting_time" class="form-label fw-bold">Cadangan Masa</label>
                                    <input type="text" class="form-control" id="meeting_time" name="meeting_time" value="{{ isset($kickoff->meeting_time) ? \Carbon\Carbon::parse($kickoff->meeting_time)->format('h:i A') : '-' }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="shipyard" class="form-label fw-bold">Tempat Mesyuarat</label>
                                    <input type="text" class="form-control" id="shipyard" name="shipyard" value="{{ $kickoff->shipyard_suggestion ?? '-' }}" readonly>
                                </div>
                                <!-- Persetujuan Section -->
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Persetujuan <span class="text-danger">*</span></label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persetujuan" id="ya" value="ya" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'ya' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="ya">Ya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persetujuan" id="tidak" value="tidak" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'tidak' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="tidak">Tidak</label>
                                    </div>
                                </div>
                                <!-- New Date/Time/Shipyard Fields (hidden by default, shown if 'tidak' is selected) -->
                                <div id="newDateFields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                        <input type="date" class="form-control" id="newdate" name="newdate" value="{{ old('newdate', $kickoff->new_date ?? '') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                        <input type="time" class="form-control" id="new_meeting_time" name="new_meeting_time" value="{{ old('new_meeting_time', $kickoff->new_meeting_time ?? '') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_shipyard_suggestion" class="form-label fw-bold">Tempat Mesyuarat Baru</label>
                                        <input type="text" class="form-control" id="new_shipyard_suggestion" name="new_shipyard_suggestion" value="{{ old('new_shipyard_suggestion', $kickoff->new_shipyard_suggestion ?? '') }}">
                                    </div>
                                </div>
                                <hr>
                                <!-- End Meeting Details Section -->
                                <table class="table" style="table-layout: fixed; width: 100%;">
                                    <label for="new_shipyard_suggestion" class="form-label fw-bold">Senarai Jemputan <span class="text-danger">*</span></label>
                                    <tr>
                                        <th colspan="2" class="table-primary">Pengerusi:</th>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%;"><label for="pkkej_id">PK(KEJ) </label></td>
                                        <td style="width: 70%;">
                                            <select name="pkkej_id" id="pkkej_id" class="form-control" required>
                                                <option value="">Pilihan Nama</option>
                                                @foreach($pkkej as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
                                    </tr>
                                    <tr>
                                        <td><label for="kcl_id">KCL</label></td>
                                        <td>
                                            <select name="kcl_id" id="kcl_id" class="form-control">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($kcl as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="ppn_id">PPN</label></td>
                                        <td>
                                            <select name="ppn_id" id="ppn_id" class="form-control">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($ppn as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kdp_fa_daerah_id">KDP/ FA (Daerah)</label></td>
                                        <td>
                                            <select name="kdp_fa_daerah_id" id="kdp_fa_daerah_id" class="form-control">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($kdpfa as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="kcpkej_id">KC(KEJ)/P(KEJ)</label></td>
                                        <td>
                                            <select name="kcpkej_id" id="kcpkej_id" class="form-control">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($kcpkej as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label for="pemohon_id">Pemohon</label></td>
                                        <td>
                                            <select name="pemohon_id" id="pemohon_id" class="form-control">
                                                <option value="">Pilihan Nama</option>
                                                @foreach($pemohon as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                <br>
                                <hr>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-primary" onclick="submitSave()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-success" onclick="submitHantar()">
                                        <i class="fa fa-paper-plane"></i> Hantar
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
                                <img src="{{ $kickoff->vessel_pic_1_path ? asset('storage/' . $kickoff->vessel_pic_1_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}" class="img-fluid rounded border" alt="Vesel 1">
                                <div class="text-center mt-2">Gambar 1</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <img src="{{ $kickoff->vessel_pic_2_path ? asset('storage/' . $kickoff->vessel_pic_2_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}" class="img-fluid rounded border" alt="Vesel 2">
                                <div class="text-center mt-2">Gambar 2</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <img src="{{ $kickoff->vessel_pic_3_path ? asset('storage/' . $kickoff->vessel_pic_3_path) : 'https://via.placeholder.com/300x200?text=Tiada+Gambar' }}" class="img-fluid rounded border" alt="Vesel 3">
                                <div class="text-center mt-2">Gambar 3</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Document Modal -->
        <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
                <div class="modal-content" style="border: none; box-shadow: none;">
                    <div class="modal-header" style="border: none; background: #f8f9fa;">
                        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Ganti Kulit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
                        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection

        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ya = document.getElementById('ya');
                const tidak = document.getElementById('tidak');
                const newDateFields = document.getElementById('newDateFields');
                const newdate = document.getElementById('newdate');
                const new_meeting_time = document.getElementById('new_meeting_time');
                const new_shipyard_suggestion = document.getElementById('new_shipyard_suggestion');

                function toggleNewFields() {
                    if (tidak.checked) {
                        newDateFields.style.display = 'block';
                        newdate.required = true;
                        new_meeting_time.required = true;
                        new_shipyard_suggestion.required = true;
                    } else {
                        newDateFields.style.display = 'none';
                        newdate.required = false;
                        new_meeting_time.required = false;
                        new_shipyard_suggestion.required = false;
                    }
                }

                ya.addEventListener('change', toggleNewFields);
                tidak.addEventListener('change', toggleNewFields);
                // Initialize on page load
                toggleNewFields();

                // Approval Modal functionality
                const approvalModal = document.getElementById('approvalModal');
                const approvalModalBody = document.getElementById('approvalModalBody');
                const approvalNoLinks = document.querySelectorAll('.approval-no-link');

                approvalNoLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        const documentUrl = this.getAttribute('data-document-url');
                        
                        if (documentUrl && documentUrl !== '') {
                            // Show loading spinner
                            approvalModalBody.innerHTML = `
                                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                                    <div>
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Memuatkan dokumen...</p>
                                    </div>
                                </div>
                            `;
                            
                            // Load PDF document
                            setTimeout(() => {
                                approvalModalBody.innerHTML = `
                                    <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Ganti Kulit"></iframe>
                                `;
                            }, 500);
                        } else {
                            // Show no document message
                            approvalModalBody.innerHTML = `
                                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                                    <div>
                                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                                    </div>
                                </div>
                            `;
                        }
                    });
                });

                // Reset modal content when closed
                approvalModal.addEventListener('hidden.bs.modal', function () {
                    approvalModalBody.innerHTML = `
                        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                            <div>
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Memuatkan dokumen...</p>
                            </div>
                        </div>
                    `;
                });
            });

            function submitSave() {
                var form = document.getElementById('meetingForm');
                form.action = "{{ route('mppi-vessel-application-veselzonab.50-vessel-construction-meeting-confirm.save', $application->id) }}";
                form.submit();
            }

            function submitHantar() {
                var form = document.getElementById('meetingForm');
                form.action = "{{ route('mppi-vessel-application-veselzonab.50-vessel-construction-meeting-confirm.submit', $application->id) }}";
                form.submit();
            }

        </script>
        @endpush
