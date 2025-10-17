@extends('layouts.app')

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Minit Mesyuarat Kick-off Pembinaan Vesel MPPI</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - KCL/KCLD</small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Maklumat Pendahuluan</h4>
                </div>
                <div class="card-body">
                    <!-- Tajuk Mesyuarat -->
                    <div class="form-group">
                        <label for="meeting_title">Tajuk Mesyuarat</label>
                        <input type="text" class="form-control" id="meeting_title" value="{{ $minuteMeeting->meeting_title ?? '-' }}" readonly>
                    </div>

                    <!-- Tarikh -->
                    <div class="form-group">
                        <label for="meeting_date">Tarikh</label>
                        <input type="text" class="form-control" id="meeting_date" value="{{ $minuteMeeting->meeting_date ? \Carbon\Carbon::parse($minuteMeeting->meeting_date)->format('d/m/Y') : '-' }}" readonly>
                    </div>

                    <!-- Masa -->
                    <div class="form-group">
                        <label for="meeting_time">Masa</label>
                        <input type="text" class="form-control" id="meeting_time" value="{{ $minuteMeeting->meeting_time ?? '-' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="meeting_location">Tempat</label>
                        <input type="text" class="form-control" id="meeting_location" value="{{ $minuteMeeting->meeting_location ?? '-' }}" readonly>
                    </div>

                    <!-- Nama Pengerusi -->
                    <div class="form-group">
                        <label for="chairperson_name">Pengerusi</label>
                        <input type="text" class="form-control" id="chairperson_name" value="{{ $minuteMeeting->chairperson_name ?? '-' }}" readonly>
                    </div>

                    <!-- Nama Setiausaha -->
                    <div class="form-group">
                        <label for="secretary_name">Pencatit Minit</label>
                        <input type="text" class="form-control" id="secretary_name" value="{{ $minuteMeeting->secretary_name ?? '-' }}" readonly>
                    </div>

                    <!-- No. Rujukan Minit -->
                    <div class="form-group">
                        <label for="reference_number">No. Rujukan Minit</label>
                        <input type="text" class="form-control" id="reference_number" value="{{ $minuteMeeting->reference_number ?? '-' }}" readonly>
                    </div>

                    <!-- Kehadiran -->
                    <div class="form-group">
                        <label for="attendance">Kehadiran</label>
                        <textarea class="form-control" id="attendance" rows="3" readonly>{{ $minuteMeeting->attendance ?? '-' }}</textarea>
                    </div>

                    <!-- Tidak Hadir dengan Maaf -->
                    <div class="form-group">
                        <label for="absentees">Tidak Hadir dengan Maaf</label>
                        <textarea class="form-control" id="absentees" rows="3" readonly>{{ $minuteMeeting->absentees ?? '-' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Maklumat Perutusan Pengerusi -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
                </div>
                <div class="card-body">
                    @if($minuteMeeting->messages && $minuteMeeting->messages->count() > 0)
                        @foreach($minuteMeeting->messages as $index => $message)
                            <div class="row align-items-center mb-2">
                                <div class="col-md-1 text-center">
                                    <span class="bil-number">1.{{ $index + 1 }}</span>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $message->issue ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $message->action ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <!-- Empty space for alignment -->
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row align-items-center mb-2">
                            <div class="col-md-1 text-center">
                                <span class="bil-number">1.1</span>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-3">
                                <!-- Empty space for alignment -->
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Maklumat Perbincangan -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">2.0 Perbincangan</h4>
                </div>
                <div class="card-body">
                    @if($minuteMeeting->discussions && $minuteMeeting->discussions->count() > 0)
                        @foreach($minuteMeeting->discussions as $index => $discussion)
                            <div class="row align-items-center mb-2">
                                <div class="col-md-1 text-center">
                                    <span class="bil-number">2.{{ $index + 1 }}</span>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $discussion->issue ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $discussion->action ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <!-- Empty space for alignment -->
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row align-items-center mb-2">
                            <div class="col-md-1 text-center">
                                <span class="bil-number">2.1</span>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-3">
                                <!-- Empty space for alignment -->
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Maklumat Hal-Hal Lain -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">3.0 Hal-Hal Lain</h4>
                </div>
                <div class="card-body">
                    @if($minuteMeeting->otherMatters && $minuteMeeting->otherMatters->count() > 0)
                        @foreach($minuteMeeting->otherMatters as $index => $otherMatter)
                            <div class="row align-items-center mb-2">
                                <div class="col-md-1 text-center">
                                    <span class="bil-number">3.{{ $index + 1 }}</span>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $otherMatter->issue ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="{{ $otherMatter->action ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <!-- Empty space for alignment -->
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row align-items-center mb-2">
                            <div class="col-md-1 text-center">
                                <span class="bil-number">3.1</span>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-3">
                                <!-- Empty space for alignment -->
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Maklumat Penutup -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">4.0 Penutup</h4>
                </div>
                <div class="card-body">
                    @if($minuteMeeting->postponements && $minuteMeeting->postponements->count() > 0)
                        @foreach($minuteMeeting->postponements as $index => $postponement)
                            <div class="row align-items-center mb-2">
                                <div class="col-md-1 text-center">
                                    <span class="bil-number">4.{{ $index + 1 }}</span>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" value="{{ $postponement->issue ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <!-- Empty space for alignment -->
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row align-items-center mb-2">
                            <div class="col-md-1 text-center">
                                <span class="bil-number">4.1</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" value="Tiada data" readonly>
                            </div>
                            <div class="col-md-3">
                                <!-- Empty space for alignment -->
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Semakan Table -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Semakan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('mppi-vessel-application-bdn.kickoff-minute-meeting.save', $application->id) }}" method="POST" id="semakan_form">
                        @csrf
                        <input type="hidden" name="minute_meeting_id" value="{{ $minuteMeeting->id ?? '' }}">
                        <input type="hidden" name="action_type" id="action_type" value="">
                        
                        <div class="form-group">
                            <label>Status Semakan</label>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="status_lengkap" value="1" {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_lengkap">
                                            Lengkap
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="status_tidak_lengkap" value="0" {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_tidak_lengkap">
                                            Tidak Lengkap
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" id="ulasan_group" style="display: none;">
                            <label for="semakan_remarks">Ulasan</label>
                            <textarea class="form-control" id="semakan_remarks" name="ulasan" rows="4" placeholder="Masukkan ulasan semakan...">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary" onclick="saveAsDraft()">Simpan</button>
                            <button type="button" class="btn btn-primary" onclick="submitSemakan()">Hantar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check initial status and show/hide ulasan field
    checkStatusAndShowUlasan();
    
    // Add event listeners for radio buttons
    document.getElementById('status_lengkap').addEventListener('change', checkStatusAndShowUlasan);
    document.getElementById('status_tidak_lengkap').addEventListener('change', checkStatusAndShowUlasan);
});

function checkStatusAndShowUlasan() {
    const statusLengkap = document.getElementById('status_lengkap');
    const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
    const ulasanGroup = document.getElementById('ulasan_group');
    const ulasanField = document.getElementById('semakan_remarks');
    
    if (statusTidakLengkap.checked) {
        ulasanGroup.style.display = 'block';
        ulasanField.required = true;
    } else {
        ulasanGroup.style.display = 'none';
        ulasanField.required = false;
    }
}

function saveAsDraft() {
    document.getElementById('action_type').value = 'draft';
    document.getElementById('semakan_form').action = "{{ route('mppi-vessel-application-bdn.kickoff-minute-review.save', $application->id) }}";
    document.getElementById('semakan_form').submit();
}

function submitSemakan() {
    const statusLengkap = document.getElementById('status_lengkap');
    const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
    const ulasanField = document.getElementById('semakan_remarks');

    if (!statusLengkap.checked && !statusTidakLengkap.checked) {
        alert('Sila pilih status semakan');
        return;
    }

    if (statusTidakLengkap.checked && !ulasanField.value.trim()) {
        alert('Sila masukkan ulasan semakan');
        ulasanField.focus();
        return;
    }

    document.getElementById('action_type').value = 'submit';
    document.getElementById('semakan_form').action = "{{ route('mppi-vessel-application-bdn.kickoff-minute-review.submit', $application->id) }}";
    document.getElementById('semakan_form').submit();
}
</script>
@endpush
