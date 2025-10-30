@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Consistent labels */
    .form-label { font-weight: 600; }
    /* Applicant info */
    .applicant-info-item { margin-bottom: 15px; }
    .info-label { font-weight: 600; color: #495057; margin-bottom: 5px; }
    .info-value { color: #212529; margin-bottom: 0; }
    /* Number label */
    .bil-number { font-weight: 600; }
    /* Optional page-specific button */
    .btn-custom { background-color: #0dac50; color: #fff; }
    .btn-custom:hover { background-color: #1dbc60; }

    .nav-tabs .nav-link:not(.active) { color: white !important; }
    .nav-link { border-bottom: none !important; }
    .nav.nav-tabs { border-bottom: none !important; }
    .nav-link.active { background-color: white !important; }
    .nav-tabs-2 .nav-link.active { background-color: #f0f0f0 !important; color: #333 !important; }    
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
                        <h3 class="mb-0">Keputusan Minit Mesyuarat Kick-off Projek</h3>
                        <small>Keputusan Minit Mesyuarat - FA(N)</small>
                    </div>
                </div>

            </div>

            @include('app.application.PP_PPV_04_A.partials.basicInfo', [])

            <div class="card card-primary">
                <div class="card-header bg-primary pb-0">
                    <ul class="nav nav-tabs" id="kickoffTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon" aria-selected="false">Pemohon</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel" aria-selected="false">Vesel</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan" aria-selected="false">Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="false">Dokumen</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="true">Tindakan</a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content mt-3" id="kickoffTabContent">
                    <div class="tab-pane fade" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.pemilik.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.vesel.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.permohonan.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.dokumen.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.rekodkesalahan.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.rekodLPI.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.rekodGA.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                        <div class="card-body">
                            @include('app.application.PP_PPV_04_A.partials.tab.statusPermohonan.skrin_1')
                        </div>
                    </div>

                    <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">

                            <div class="card-body">
                                <h4 class="mb-0">Maklumat Pendahuluan</h4>
                                <form id="reviewForm" action="{{ route('permohonan-vesel.keputusan-minit-mesyuarat.submit', $application->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        {{-- <input type="hidden" name="application_id" value="{{ $application->id }}"> --}}
                                        
                                        @include('app.application.PP_PPV_04_A.partials.minit_mesyuarat')

                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white p-0 border-0">
                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                </button>
                                <button type="button" id="btnNextTab" class="btn btn-light">
                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                </div>
            </div>

@endsection

@push('scripts')
<script>
// Helper to update numbering with prefix
function updateBilNumbers(sectionId, prefix) {
    const rows = document.querySelectorAll(`#${sectionId} .row`);
    rows.forEach((row, idx) => {
        const bil = row.querySelector('.bil-number');
        if (bil) bil.textContent = prefix + '.' + (idx + 1);
        const btn = row.querySelector('.remove-row');
        if (btn) btn.style.display = (rows.length > 1) ? '' : 'none';
    });
}

function updateInputNames(containerId, namePrefix) {
    const container = document.getElementById(containerId);
    const rows = container.children;
    rows.forEach((row, index) => {
        row.querySelectorAll('input').forEach((input, inputIndex) => {
            if (namePrefix === 'meeting_postponement') {
                input.name = `${namePrefix}[${index}][issue]`;
            } else {
                if (inputIndex === 0) {
                    input.name = `${namePrefix}[${index}][issue]`;
                } else {
                    input.name = `${namePrefix}[${index}][action]`;
                }
            }
        });
    });
}

// Perutusan
const addPerutusan = document.getElementById('add_perutusan');
addPerutusan.addEventListener('click', function() {
    const rows = document.querySelectorAll('#perutusan_rows .row');
    const lastRow = rows[rows.length - 1];
    const newIndex = rows.length;
    const newRow = lastRow.cloneNode(true);
    newRow.querySelector('.bil-number').textContent = `1.${newIndex + 1}`;
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('.remove-row').style.display = 'block';
    document.getElementById('perutusan_rows').appendChild(newRow);
    updateInputNames('perutusan_rows', 'perutusan');
    updateBilNumbers('perutusan_rows', '1');
});

// Discussion
const addDiscussion = document.getElementById('add_discussion');
addDiscussion.addEventListener('click', function() {
    const rows = document.querySelectorAll('#discussion_rows .row');
    const lastRow = rows[rows.length - 1];
    const newIndex = rows.length;
    const newRow = lastRow.cloneNode(true);
    newRow.querySelector('.bil-number').textContent = `2.${newIndex + 1}`;
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('.remove-row').style.display = 'block';
    document.getElementById('discussion_rows').appendChild(newRow);
    updateInputNames('discussion_rows', 'discussion');
    updateBilNumbers('discussion_rows', '2');
});

// Other Matters
const addOtherMatters = document.getElementById('add_other_matters');
addOtherMatters.addEventListener('click', function() {
    const rows = document.querySelectorAll('#other_matters_rows .row');
    const lastRow = rows[rows.length - 1];
    const newIndex = rows.length;
    const newRow = lastRow.cloneNode(true);
    newRow.querySelector('.bil-number').textContent = `3.${newIndex + 1}`;
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('.remove-row').style.display = 'block';
    document.getElementById('other_matters_rows').appendChild(newRow);
    updateInputNames('other_matters_rows', 'other_matters');
    updateBilNumbers('other_matters_rows', '3');
});

// Postponement
const addPostponement = document.getElementById('add_postponement');
addPostponement.addEventListener('click', function() {
    const rows = document.querySelectorAll('#postponement_rows .row');
    const lastRow = rows[rows.length - 1];
    const newIndex = rows.length;
    const newRow = lastRow.cloneNode(true);
    newRow.querySelector('.bil-number').textContent = `4.${newIndex + 1}`;
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('.remove-row').style.display = 'block';
    document.getElementById('postponement_rows').appendChild(newRow);
    updateInputNames('postponement_rows', 'meeting_postponement');
    updateBilNumbers('postponement_rows', '4');
});

// Remove row functionality for all sections
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('remove-row')) {
        const row = event.target.closest('.row');
        const container = row.parentElement;
        const sectionId = container.id;
        let sectionName = '';
        let prefix = '';
        if (sectionId === 'perutusan_rows') { sectionName = 'perutusan'; prefix = '1'; }
        else if (sectionId === 'discussion_rows') { sectionName = 'discussion'; prefix = '2'; }
        else if (sectionId === 'other_matters_rows') { sectionName = 'other_matters'; prefix = '3'; }
        else if (sectionId === 'postponement_rows') { sectionName = 'meeting_postponement'; prefix = '4'; }
        row.remove();
        updateInputNames(sectionId, sectionName);
        updateBilNumbers(sectionId, prefix);
    }
});

// Attendance functionality
let attendanceIndex = {{ isset($attendanceRecords) && $attendanceRecords ? $attendanceRecords->count() : 0 }};

const addAttendance = document.getElementById('add_attendance');
addAttendance.addEventListener('click', function() {
    // Remove the "no attendance" row if it exists
    const noAttendanceRow = document.getElementById('no_attendance_row');
    if (noAttendanceRow) {
        noAttendanceRow.remove();
    }
    
    const tbody = document.getElementById('attendance_tbody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>${attendanceIndex + 1}</td>
        <td>
            <input type="text" class="form-control" name="new_attendees[${attendanceIndex}][name]" placeholder="Nama" required>
        </td>
        <td>
            <input type="text" class="form-control" name="new_attendees[${attendanceIndex}][position]" placeholder="Jawatan" required>
        </td>
        <td>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" 
                       name="new_attendees[${attendanceIndex}][status]" 
                       id="new_hadir_${attendanceIndex}" 
                       value="hadir" 
                       checked>
                <label class="form-check-label" for="new_hadir_${attendanceIndex}">Hadir</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" 
                       name="new_attendees[${attendanceIndex}][status]" 
                       id="new_tidak_hadir_${attendanceIndex}" 
                       value="tidak_hadir">
                <label class="form-check-label" for="new_tidak_hadir_${attendanceIndex}">Tidak Hadir</label>
            </div>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm remove-attendance" aria-label="Buang kehadiran">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(newRow);
    attendanceIndex++;
    updateAttendanceNumbers();
});

// Remove attendance functionality
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('remove-attendance') || event.target.closest('.remove-attendance')) {
        const row = event.target.closest('tr');
        const tbody = document.getElementById('attendance_tbody');
        
        // If this is the last row, show the "no attendance" message
        if (tbody.children.length === 1) {
            tbody.innerHTML = `
                <tr id="no_attendance_row">
                    <td colspan="5" class="text-center">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle"></i>
                            Tiada rekod kehadiran dijumpai untuk mesyuarat ini.
                        </div>
                    </td>
                </tr>
            `;
        } else {
            row.remove();
            updateAttendanceNumbers();
        }
    }
});

function updateAttendanceNumbers() {
    const rows = document.querySelectorAll('#attendance_tbody tr:not(#no_attendance_row)');
    rows.forEach((row, index) => {
        const firstCell = row.querySelector('td:first-child');
        if (firstCell) {
            firstCell.textContent = index + 1;
        }
    });
}

// Preview functionality
const previewBtn = document.getElementById('preview_btn');
previewBtn.addEventListener('click', function() {
    // Create a new form for preview submission
    const previewForm = document.createElement('form');
    previewForm.method = 'GET';
    previewForm.action = '{{ route("permohonan-vesel.keputusan-minit-mesyuarat.preview") }}';
    previewForm.target = '_blank';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    previewForm.appendChild(csrfInput);
    
    // Collect all form data manually
    const form = document.querySelector('#tindakan form');
    console.log('All forms on page:', document.querySelectorAll('form'));
    console.log('Selected form:', form);
    
    // Basic form fields
    const basicFields = [
        'meeting_title', 'meeting_date', 'meeting_time', 'meeting_location',
        'chairperson_name', 'secretary_name', 'reference_number'
    ];
    
    basicFields.forEach(fieldName => {
        // Try multiple selectors
        let field = form.querySelector(`[name="${fieldName}"]`);
        if (!field) {
            field = document.querySelector(`[name="${fieldName}"]`);
        }
        if (!field) {
            field = document.querySelector(`#${fieldName}`);
        }
        
        console.log(`Looking for field: ${fieldName}`, field);
        if (field) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = fieldName;
            input.value = field.value || '';
            previewForm.appendChild(input);
            console.log(`Added ${fieldName}: ${field.value}`);
        } else {
            console.log(`Field ${fieldName} not found`);
        }
    });
    
    // Ensure uuid is posted
    const uuidInput = document.createElement('input');
    uuidInput.type = 'hidden';
    uuidInput.name = 'uuid';
    uuidInput.value = '{{ $application->uuid ?? ($kickoff->uuid ?? '') }}';
    previewForm.appendChild(uuidInput);

    // Collect attendance data
    const attendanceRows = document.querySelectorAll('#attendance_tbody tr:not(#no_attendance_row)');
    attendanceRows.forEach((row, index) => {
        const nameField = row.querySelector('input[name*="[name]"]');
        const positionField = row.querySelector('input[name*="[position]"]');
        const statusField = row.querySelector('input[name*="[status]"]:checked');
        
        if (nameField && positionField && statusField) {
            // This is a new attendee
            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = `new_attendees[${index}][name]`;
            nameInput.value = nameField.value;
            previewForm.appendChild(nameInput);
            
            const positionInput = document.createElement('input');
            positionInput.type = 'hidden';
            positionInput.name = `new_attendees[${index}][position]`;
            positionInput.value = positionField.value;
            previewForm.appendChild(positionInput);
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = `new_attendees[${index}][status]`;
            statusInput.value = statusField.value;
            previewForm.appendChild(statusInput);
        } else {
            // This is an existing attendee
            const statusField = row.querySelector('input[name*="[status]"]:checked');
            if (statusField) {
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = `attendees[${index}][status]`;
                statusInput.value = statusField.value;
                previewForm.appendChild(statusInput);
            }
        }
    });
    
    // Collect perutusan data
    const perutusanRows = document.querySelectorAll('#perutusan_rows .row');
    perutusanRows.forEach((row, index) => {
        const issueField = row.querySelector('input[name*="[issue]"]');
        const actionField = row.querySelector('input[name*="[action]"]');
        
        if (issueField && issueField.value) {
            const issueInput = document.createElement('input');
            issueInput.type = 'hidden';
            issueInput.name = `perutusan[${index}][issue]`;
            issueInput.value = issueField.value;
            previewForm.appendChild(issueInput);
        }
        
        if (actionField && actionField.value) {
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = `perutusan[${index}][action]`;
            actionInput.value = actionField.value;
            previewForm.appendChild(actionInput);
        }
    });
    
    // Collect discussion data
    const discussionRows = document.querySelectorAll('#discussion_rows .row');
    discussionRows.forEach((row, index) => {
        const issueField = row.querySelector('input[name*="[issue]"]');
        const actionField = row.querySelector('input[name*="[action]"]');
        
        if (issueField && issueField.value) {
            const issueInput = document.createElement('input');
            issueInput.type = 'hidden';
            issueInput.name = `discussion[${index}][issue]`;
            issueInput.value = issueField.value;
            previewForm.appendChild(issueInput);
        }
        
        if (actionField && actionField.value) {
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = `discussion[${index}][action]`;
            actionInput.value = actionField.value;
            previewForm.appendChild(actionInput);
        }
    });
    
    // Collect other matters data
    const otherMattersRows = document.querySelectorAll('#other_matters_rows .row');
    otherMattersRows.forEach((row, index) => {
        const issueField = row.querySelector('input[name*="[issue]"]');
        const actionField = row.querySelector('input[name*="[action]"]');
        
        if (issueField && issueField.value) {
            const issueInput = document.createElement('input');
            issueInput.type = 'hidden';
            issueInput.name = `other_matters[${index}][issue]`;
            issueInput.value = issueField.value;
            previewForm.appendChild(issueInput);
        }
        
        if (actionField && actionField.value) {
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = `other_matters[${index}][action]`;
            actionInput.value = actionField.value;
            previewForm.appendChild(actionInput);
        }
    });
    
    // Collect meeting postponement data
    const postponementRows = document.querySelectorAll('#postponement_rows .row');
    postponementRows.forEach((row, index) => {
        const issueField = row.querySelector('input[name*="[issue]"]');
        
        if (issueField && issueField.value) {
            const issueInput = document.createElement('input');
            issueInput.type = 'hidden';
            issueInput.name = `meeting_postponement[${index}][issue]`;
            issueInput.value = issueField.value;
            previewForm.appendChild(issueInput);
        }
    });
    
    // Append form to body and submit
    document.body.appendChild(previewForm);
    previewForm.submit();
    document.body.removeChild(previewForm);
});

document.addEventListener('DOMContentLoaded', function() {
    updateBilNumbers('perutusan_rows', '1');
    updateBilNumbers('discussion_rows', '2');
    updateBilNumbers('other_matters_rows', '3');
    updateBilNumbers('postponement_rows', '4');
    updateAttendanceNumbers();

    const TAB_ID = 'kickoffTab';
    const tabContainer = document.getElementById(TAB_ID);
    if (!tabContainer) {
        return;
    }

    const btnPrev = document.getElementById('btnPrevTab');
    const btnNext = document.getElementById('btnNextTab');
    const btnPreview = document.getElementById('preview_btn');
    const btnSend = document.getElementById('btnSubmit');
    const form = document.getElementById('reviewForm');

    const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
    const VISITED_KEY = `tabs:${TAB_ID}:visited`;
    const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

    const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
    const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

    let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
    let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

    function activeIndex() {
        return getTabs().findIndex((t) => t.classList.contains('active'));
    }

    function showIndex(i) {
        const tabs = getTabs();
        if (i < 0 || i >= tabs.length) return;
        new bootstrap.Tab(tabs[i]).show();
    }

    function toggleHeaderClicks(lock) {
        getTabs().forEach((t) => {
            const isActive = t.classList.contains('active');
            if (lock && !isActive) {
                t.classList.add('disabled');
                t.setAttribute('aria-disabled', 'true');
            } else {
                t.classList.remove('disabled');
                t.setAttribute('aria-disabled', 'false');
            }
        });
    }

    function updateButtons() {
        const tabs = getTabs();
        const i = activeIndex();
        const isFirst = i <= 0;
        const isLast = i >= tabs.length - 1;

        if (btnPrev) {
            btnPrev.classList.toggle('d-none', isFirst);
            btnPrev.disabled = isFirst;
        }
        if (btnNext) {
            btnNext.classList.toggle('d-none', isLast);
            btnNext.disabled = isLast;
        }
        if (btnPreview) {
            btnPreview.classList.toggle('d-none', !isLast);
        }
        if (btnSend) {
            btnSend.classList.toggle('d-none', !isLast);
        }

        if (tabs.length === 1) {
            btnPrev && btnPrev.classList.add('d-none');
            btnNext && btnNext.classList.add('d-none');
            btnPreview && btnPreview.classList.remove('d-none');
            btnSend && btnSend.classList.remove('d-none');
        }
    }

    tabContainer.addEventListener('click', (e) => {
        const link = e.target.closest('.nav-link');
        if (link && link.classList.contains('disabled')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

    document.querySelectorAll('form').forEach((f) => {
        f.addEventListener('submit', () => {
            const tabs = getTabs();
            const idx = activeIndex();
            const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
            if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
        }, { capture: true });
    });

    (function restoreOrDefault() {
        let restored = false;
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        if (saved) {
            const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
            if (savedTab) {
                new bootstrap.Tab(savedTab).show();
                restored = true;
            }
        }

        if (!restored && location.hash) {
            const hashTab = tabContainer.querySelector(`.nav-link[href="${location.hash}"], .nav-link[data-bs-target="${location.hash}"]`);
            if (hashTab) {
                new bootstrap.Tab(hashTab).show();
                sessionStorage.setItem(ACTIVE_KEY, location.hash);
                restored = true;
            }
        }

        if (!restored) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }
    })();

    toggleHeaderClicks(!unlocked);
    updateButtons();

    tabContainer.addEventListener('shown.bs.tab', (e) => {
        const target = getTarget(e.target);
        if (target) {
            sessionStorage.setItem(ACTIVE_KEY, target);
            visited.add(target);
            sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
        }

        const totalTabs = getTabs().length;
        if (!unlocked && visited.size >= totalTabs) {
            unlocked = true;
            sessionStorage.setItem(UNLOCK_KEY, '1');
            toggleHeaderClicks(false);
        } else if (!unlocked) {
            toggleHeaderClicks(true);
        }

        updateButtons();
    });

    btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
    btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
    btnSend && btnSend.addEventListener('click', () => {
        if (btnSend.type !== 'submit' && form) {
            form.requestSubmit();
        }
    });

    const mo = new MutationObserver(() => {
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        const stillExists = saved && tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
        if (!stillExists) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }

        const total = getTabs().length;
        if (visited.size < total) {
            unlocked = false;
            sessionStorage.removeItem(UNLOCK_KEY);
            toggleHeaderClicks(true);
        }

        updateButtons();
    });

    mo.observe(tabContainer, {
        childList: true,
        subtree: true,
    });
});
</script>
@endpush



















{{-- 
backup minit mesyuarat 
<input type="hidden" name="uuid" value="{{ $application->uuid ?? ($kickoff->uuid ?? '') }}">

                                        <!-- Tajuk Mesyuarat -->
                                        <div class="form-group">
                                            <label for="meeting_title">Tajuk Mesyuarat</label>
                                            <input type="text" class="form-control" id="meeting_title" name="meeting_title" value="{{ old('meeting_title') }}" required>
                                        </div>

                                        <!-- Tarikh (day/month/year) -->
                                        <div class="form-group">
                                            <label for="meeting_date">Tarikh</label>
                                            <input type="date" class="form-control" id="meeting_date" name="meeting_date" value="{{ old('meeting_date') }}" required>
                                        </div>

                                        <!-- Masa -->
                                        <div class="form-group">
                                            <label for="meeting_time">Masa</label>
                                            <input type="time" class="form-control" id="meeting_time" name="meeting_time" value="{{ old('meeting_time') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_location">Tempat</label>
                                            <input type="text" class="form-control" id="meeting_location" name="meeting_location" value="{{ old('meeting_location') }}" required>
                                        </div>

                                        <!-- Nama Pengerusi -->
                                        <div class="form-group">
                                            <label for="chairperson_name">Pengerusi</label>
                                            <input type="text" class="form-control" id="chairperson_name" name="chairperson_name" value="{{ old('chairperson_name') }}" required>
                                        </div>

                                        <!-- Nama Setiausaha -->
                                        <div class="form-group">
                                            <label for="secretary_name">Pencatit Minit</label>
                                            <input type="text" class="form-control" id="secretary_name" name="secretary_name" value="{{ old('secretary_name') }}" required>
                                        </div>

                                        <!-- No. Rujukan Minit (Auto-generated) -->
                                        <div class="form-group">
                                            <label for="reference_number">No. Rujukan Minit</label>
                                            <input type="text" class="form-control" id="reference_number" name="reference_number" value="{{ old('reference_number', \App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting::generateReferenceNumber()) }}" readonly>
                                        </div>

                                        <!-- Senarai Kehadiran -->
                                        <div class="form-group">
                                            <label>Senarai Kehadiran</label>
                                            <table class="table table-bordered" id="attendance_table">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%;">Bil.</th>
                                                        <th>Nama</th>
                                                        <th>Jawatan</th>
                                                        <th style="width: 20%;">Kehadiran</th>
                                                        <th style="width: 10%;">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="attendance_tbody">
                                                    @if(isset($attendanceRecords) && $attendanceRecords && $attendanceRecords->count() > 0)
                                                        @foreach($attendanceRecords as $index => $attendance)
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                                                                <td>{{ $attendance->position ?? 'N/A' }}</td>
                                                                <input type="hidden" name="attendees[{{ $index }}][user_id]" value="{{ $attendance->user_id }}">
                                                                <input type="hidden" name="attendees[{{ $index }}][position]" value="{{ $attendance->position }}">
                                                                <td>
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="attendees[{{ $index }}][status]"
                                                                               id="hadir_{{ $index }}"
                                                                               value="hadir"
                                                                               {{ $attendance->is_present ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="hadir_{{ $index }}">Hadir</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="attendees[{{ $index }}][status]"
                                                                               id="tidak_hadir_{{ $index }}"
                                                                               value="tidak_hadir"
                                                                               {{ !$attendance->is_present ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="tidak_hadir_{{ $index }}">Tidak Hadir</label>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-danger btn-sm remove-attendance" aria-label="Buang kehadiran">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr id="no_attendance_row">
                                                            <td colspan="5" class="text-center">
                                                                <div class="alert alert-info mb-0">
                                                                    <i class="fas fa-info-circle"></i>
                                                                    Tiada rekod kehadiran dijumpai untuk mesyuarat ini.
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                            <button type="button" class="btn btn-secondary mt-2" id="add_attendance">
                                                <i class="fas fa-plus"></i> Tambah Kehadiran
                                            </button>
                                        </div>

                                        <!-- Maklumat Perutusan Pengerusi -->
                                        <div class="card">
                                            <div class="card-header bg-primary">
                                                <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
                                            </div>
                                            <div class="card-body">
                                                <div id="perutusan_rows">
                                                    @foreach(old('perutusan', [[]]) as $index => $perutusan)
                                                        <div class="row align-items-center mb-2">
                                                            <div class="col-md-1 text-center">
                                                                <span class="bil-number">1.{{ $loop->index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="perutusan[{{ $index }}][issue]" placeholder="Perkara" value="{{ $perutusan['issue'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="perutusan[{{ $index }}][action]" placeholder="Tindakan" value="{{ $perutusan['action'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-3 text-end">
                                                                <button type="button" class="btn btn-danger remove-row" style="display:{{ $loop->index === 0 ? 'none' : '' }};" aria-label="Buang baris">Buang</button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-secondary mt-2" id="add_perutusan">Tambah</button>
                                            </div>
                                        </div>

                                        <!-- Maklumat Perbincangan -->
                                        <div class="card">
                                            <div class="card-header bg-primary text-white">
                                                <h4 class="mb-0">2.0 Perbincangan</h4>
                                            </div>
                                            <div class="card-body">
                                                <div id="discussion_rows">
                                                    @foreach(old('discussion', [[]]) as $index => $discussion)
                                                        <div class="row align-items-center mb-2">
                                                            <div class="col-md-1 text-center">
                                                                <span class="bil-number">2.{{ $loop->index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="discussion[{{ $index }}][issue]" placeholder="Perkara" value="{{ $discussion['issue'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="discussion[{{ $index }}][action]" placeholder="Tindakan" value="{{ $discussion['action'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-3 text-end">
                                                                <button type="button" class="btn btn-danger remove-row" style="display:{{ $loop->index === 0 ? 'none' : '' }};" aria-label="Buang baris">Buang</button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-secondary mt-2" id="add_discussion">Tambah</button>
                                            </div>
                                        </div>

                                        <!-- Maklumat Hal-Hal Lain -->
                                        <div class="card">
                                            <div class="card-header bg-primary text-white">
                                                <h4 class="mb-0">3.0 Hal-Hal Lain</h4>
                                            </div>
                                            <div class="card-body">
                                                <div id="other_matters_rows">
                                                    @foreach(old('other_matters', [[]]) as $index => $other_matter)
                                                        <div class="row align-items-center mb-2">
                                                            <div class="col-md-1 text-center">
                                                                <span class="bil-number">3.{{ $loop->index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="other_matters[{{ $index }}][issue]" placeholder="Perkara" value="{{ $other_matter['issue'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control" name="other_matters[{{ $index }}][action]" placeholder="Tindakan" value="{{ $other_matter['action'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-3 text-end">
                                                                <button type="button" class="btn btn-danger remove-row" style="display:{{ $loop->index === 0 ? 'none' : '' }};" aria-label="Buang baris">Buang</button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-secondary mt-2" id="add_other_matters">Tambah</button>
                                            </div>
                                        </div>

                                        <!-- Maklumat Penangguhan Mesyuarat -->
                                        <div class="card">
                                            <div class="card-header bg-primary text-white">
                                                <h4 class="mb-0">4.0 Penutup</h4>
                                            </div>
                                            <div class="card-body">
                                                <div id="postponement_rows">
                                                    @foreach(old('meeting_postponement', [[]]) as $index => $postponement)
                                                        <div class="row align-items-center mb-2">
                                                            <div class="col-md-1 text-center">
                                                                <span class="bil-number">4.{{ $loop->index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="form-control" name="meeting_postponement[{{ $index }}][issue]" placeholder="Perkara" value="{{ $postponement['issue'] ?? '' }}" required>
                                                            </div>
                                                            <div class="col-md-3 text-end">
                                                                <button type="button" class="btn btn-danger remove-row" style="display:{{ $loop->index === 0 ? 'none' : '' }};" aria-label="Buang baris">Buang</button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-secondary mt-2" id="add_postponement">Tambah</button>
                                            </div>
                                        </div>

                                        @php
                                            $currentSequence = (string) ($application->sequence_no ?? '');
                                        @endphp
                                        @if (in_array($currentSequence, ['134', '135'], true) && !empty(optional($semakanLog)->remarks))
                                            <div class="card mt-4">
                                                <div class="card-header bg-danger text-white">
                                                    <h4 class="mb-0">Ulasan Semakan</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label for="semakan_remarks" class="form-label">Ulasan</label>
                                                        <textarea id="semakan_remarks" class="form-control" rows="4" readonly>{{ $semakanLog->remarks }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        
                                        @if (session('error'))
                                            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger mt-3">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $m)
                                                        <li>{{ $m }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="card-footer bg-white mt-4 p-0 border-0">
                                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                <button type="button" class="btn btn-secondary d-none" id="preview_btn">Previu</button>
                                                <button type="submit" id="btnSubmit" class="btn btn-primary d-none">
                                                    Hantar
                                                </button>
                                            </div>
                                        </div> --}}