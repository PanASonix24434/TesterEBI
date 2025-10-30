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
                        <h3 class="mb-0">Pengesahan Tarikh Mesyuarat Kick-off Pembinaan</h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru Dalam Negara) - FA(N)</small>
                    </div>

                </div>

            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Semakan Pegawai
                            </div>

                            <div class="card-body">

                                @include('app.VeselZonAB.BDN.pegawai.basicInfo', [])
                            </div>

                            {{-- <div class="card mb-4"> --}}
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                            </div>
                            <div class="card-body" style="margin-left:10px; margin-right:10px;">
                                <form id="meetingForm" method="POST">
                                    @csrf
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_token">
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
                                        <label for="meeting_place" class="form-label fw-bold">Tempat Mesyuarat <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="meeting_place" name="meeting_place" value="{{ old('meeting_place', $kickoff->meeting_place ?? '') }}" placeholder="Masukkan tempat mesyuarat" required>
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
                                    <!-- New Date/Time Fields (hidden by default, shown if 'tidak' is selected) -->
                                    <div id="newDateFields" style="display: none;">
                                        <div class="mb-3">
                                            <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                            <input type="date" class="form-control" id="newdate" name="newdate" value="{{ old('newdate', $kickoff->new_date ?? '') }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                            <input type="time" class="form-control" id="new_meeting_time" name="new_meeting_time" value="{{ old('new_meeting_time', $kickoff->new_meeting_time ?? '') }}">
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <!-- End Meeting Details Section -->
                                    <table class="table" style="table-layout: fixed; width: 100%;">
                                        <label for="shipyard" class="form-label fw-bold">Senarai Jemputan <span class="text-danger">*</span></label>
                                        <tr>
                                            <th colspan="2" class="table-primary">Pengerusi:</th>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%;"><label for="ppn_id">PPN(Limbungan)</label></td>
                                            <td style="width: 70%;">
                                                <select name="ppn_id" id="ppn_select" class="form-control">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($allUsers as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
                                        </tr>
                                        <tr>
                                            <td><label for="kcspt_id">KCSPT(N)</label></td>
                                            <td>
                                                <select name="kcspt_id" id="kcspt_select" class="form-control">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="kdp_limbungan_id">KDP(Limbungan)</label></td>
                                            <td>
                                                <select name="kdp_limbungan_id" id="kdp_limbungan_select" class="form-control">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($kdp as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="kdp_fa_id">KDP/FA(Pangkalan)</label></td>
                                            <td>
                                                <select name="kdp_fa_id" id="kdp_fa_select" class="form-control">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($kdpfa as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="pkkej_id">PK(KEJ)</label></td>
                                            <td>
                                                <select name="pkkej_id" id="pkkej_select" class="form-control">
                                                    <option value="">Pilihan Nama</option>
                                                    @foreach($pkkej as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="kckej_pkej_id">KC(KEJ)/P(KEJ)</label></td>
                                            <td>
                                                <select name="kckej_pkej_id" id="kckej_pkej_select" class="form-control">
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
                                                <select name="pemohon_id" id="pemohon_select" class="form-control">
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
                                        <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                            <i class="fa fa-save me-1"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="submitHantar()">
                                            <i class="fa fa-paper-plane me-1"></i> Hantar
                                        </button>
                                    </div>
                                </form>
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

                                function toggleNewFields() {
                                    if (tidak.checked) {
                                        newDateFields.style.display = 'block';
                                        newdate.required = true;
                                        new_meeting_time.required = true;
                                    } else {
                                        newDateFields.style.display = 'none';
                                        newdate.required = false;
                                        new_meeting_time.required = false;
                                    }
                                }

                                ya.addEventListener('change', toggleNewFields);
                                tidak.addEventListener('change', toggleNewFields);
                                // Initialize on page load
                                toggleNewFields();
                            });

                            // Function to refresh CSRF token
                            function refreshCSRFToken() {
                                return fetch('/refresh-csrf', {
                                        method: 'GET'
                                        , headers: {
                                            'X-Requested-With': 'XMLHttpRequest'
                                            , 'Accept': 'application/json'
                                        , }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.csrf_token) {
                                            document.getElementById('csrf_token').value = data.csrf_token;
                                            // Update the meta tag if it exists
                                            const metaTag = document.querySelector('meta[name="csrf-token"]');
                                            if (metaTag) {
                                                metaTag.setAttribute('content', data.csrf_token);
                                            }
                                        }
                                        return data.csrf_token;
                                    })
                                    .catch(error => {
                                        console.error('Error refreshing CSRF token:', error);
                                        return null;
                                    });
                            }

                            // Function to validate form before submission
                            function validateForm() {
                                const meetingPlace = document.getElementById('meeting_place').value.trim();
                                const persetujuan = document.querySelector('input[name="persetujuan"]:checked');

                                if (!meetingPlace) {
                                    alert('Sila masukkan tempat mesyuarat.');
                                    return false;
                                }

                                if (!persetujuan) {
                                    alert('Sila pilih persetujuan.');
                                    return false;
                                }

                                // Check if "Tidak" is selected and new date/time fields are required
                                if (persetujuan.value === 'tidak') {
                                    const newDate = document.getElementById('newdate').value;
                                    const newTime = document.getElementById('new_meeting_time').value;

                                    if (!newDate || !newTime) {
                                        alert('Sila masukkan tarikh dan masa baru jika tidak bersetuju dengan tarikh yang dicadangkan.');
                                        return false;
                                    }
                                }

                                return true;
                            }

                            function submitDraft() {
                                if (!validateForm()) {
                                    return;
                                }

                                var form = document.getElementById('meetingForm');
                                form.action = "{{ route('mppi-vessel-application-veselzonab.confirm-meeting.save', $application->id) }}";

                                // Refresh CSRF token before submission
                                refreshCSRFToken().then(() => {
                                    form.submit();
                                });
                            }

                            function submitHantar() {
                                if (!validateForm()) {
                                    return;
                                }

                                // Check if all required participant fields are filled
                                const requiredFields = ['ppn_id', 'kcspt_id', 'kdp_limbungan_id', 'kdp_fa_id', 'pkkej_id', 'kckej_pkej_id', 'pemohon_id'];
                                const missingFields = [];

                                requiredFields.forEach(field => {
                                    const select = document.querySelector(`select[name="${field}"]`);
                                    if (!select.value) {
                                        missingFields.push(select.previousElementSibling.textContent);
                                    }
                                });

                                if (missingFields.length > 0) {
                                    alert('Sila pilih semua peserta yang diperlukan:\n' + missingFields.join('\n'));
                                    return;
                                }

                                var form = document.getElementById('meetingForm');
                                form.action = "{{ route('mppi-vessel-application-veselzonab.confirm-meeting.submit', $application->id) }}";

                                // Refresh CSRF token before submission
                                refreshCSRFToken().then(() => {
                                    form.submit();
                                });
                            }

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
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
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
                <div class="text-center">
                    <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                </div>
            `;
                                    }
                                });
                            });

                            // Reset modal content when closed
                            approvalModal.addEventListener('hidden.bs.modal', function() {
                                approvalModalBody.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuatkan dokumen...</p>
        </div>
    `;
                            });

                        </script>
                        @endpush
