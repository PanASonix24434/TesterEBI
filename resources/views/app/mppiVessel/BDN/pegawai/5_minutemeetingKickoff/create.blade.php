@extends('layouts.app')

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Minit Mesyuarat Kick-off Pembinaan Vesel MPPI</h3>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Maklumat Pendahuluan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('vessel-application-bic.letter-meeting-generation.submit', $id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Tajuk Mesyuarat -->
                        <div class="form-group">
                            <label for="meeting_title">Tajuk Mesyuarat</label>
                            <input type="text" class="form-control" id="meeting_title" name="meeting_title" required>
                        </div>

                        <!-- Tarikh (day/month/year) -->
                        <div class="form-group">
                            <label for="meeting_date">Tarikh</label>
                            <input type="date" class="form-control" id="meeting_date" name="meeting_date" required>
                        </div>

                        <!-- Masa -->
                        <div class="form-group">
                            <label for="meeting_time">Masa</label>
                            <input type="time" class="form-control" id="meeting_time" name="meeting_time" required>
                        </div>

                        <div class="form-group">
                            <label for="meeting_title">Tempat</label>
                            <input type="text" class="form-control" id="meeting_title" name="meeting_title" required>
                        </div>

                        <!-- Nama Pengerusi -->
                        <div class="form-group">
                            <label for="chairperson_name">Pengerusi</label>
                            <input type="text" class="form-control" id="chairperson_name" name="chairperson_name" required>
                        </div>

                        <!-- Nama Setiausaha -->
                        <div class="form-group">
                            <label for="secretary_name">Pencatit Minit</label>
                            <input type="text" class="form-control" id="secretary_name" name="secretary_name" required>
                        </div>

                        <!-- No. Rujukan Minit (Auto-generated) -->
                        <div class="form-group">
                            <label for="reference_number">No. Rujukan Minit</label>
                            <input type="text" class="form-control" id="reference_number" name="reference_number" readonly>
                        </div>

                        <!-- Kehadiran -->
                        <div class="form-group">
                            <label for="attendance">Kehadiran</label>
                            <textarea class="form-control" id="attendance" name="attendance" rows="3" required></textarea>
                        </div>

                        <!-- Tidak Hadir dengan Maaf -->
                        <div class="form-group">
                            <label for="absence_with_apology">Tidak Hadir dengan Maaf</label>
                            <textarea class="form-control" id="absence_with_apology" name="absence_with_apology" rows="3" required></textarea>
                        </div>
                </div>
            </div>

            <!-- Maklumat Perutusan Pengerusi -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
                </div>
                <div class="card-body">
                    <div id="perutusan_rows">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="no">Bil.</label>
                                <input type="text" class="form-control" name="perutusan[no][]" value="1.1" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="issue">Perkara</label>
                                <input type="text" class="form-control" name="perutusan[issue][]" required>
                            </div>
                            <div class="col-md-4">
                                <label for="action">Tindakan</label>
                                <input type="text" class="form-control" name="perutusan[action][]" required>
                            </div>
                        </div>

                    </div>
                    <br>
                    <button type="button" class="btn btn-secondary" id="add_perutusan">Tambah</button>
                </div>
            </div>

            <!-- Maklumat Perbincangan -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">2.0 Perbincangan</h4>
                </div>
                <div class="card-body">
                    <div id="discussion_rows">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="no">Bil.</label>
                                <input type="text" class="form-control" name="discussion[no][]" value="1.1" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="issue">Perkara</label>
                                <input type="text" class="form-control" name="discussion[issue][]" required>
                            </div>
                            <div class="col-md-4">
                                <label for="action">Tindakan</label>
                                <input type="text" class="form-control" name="discussion[action][]" required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-secondary" id="add_discussion">Tambah</button>
                </div>
            </div>

            <!-- Maklumat Hal-Hal Lain -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">3.0 Hal-Hal Lain</h4>
                </div>
                <div class="card-body">
                    <div id="other_matters_rows">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="no">Bil.</label>
                                <input type="text" class="form-control" name="other_matters[no][]" value="1.1" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="issue">Perkara</label>
                                <input type="text" class="form-control" name="other_matters[issue][]" required>
                            </div>
                            <div class="col-md-4">
                                <label for="action">Tindakan</label>
                                <input type="text" class="form-control" name="other_matters[action][]" required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-secondary" id="add_other_matters">Tambah</button>
                </div>
            </div>

            <!-- Maklumat Penangguhan Mesyuarat -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">4.0 Penutup</h4>
                </div>
                <div class="card-body">
                    <div id="postponement_rows">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="no">Bil.</label>
                                <input type="text" class="form-control" name="meeting_postponement[no][]" value="1.1" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="issue">Perkara</label>
                                <input type="text" class="form-control" name="meeting_postponement[issue][]" required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-secondary" id="add_postponement">Tambah</button>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0 text-white">Semakan</h4>
                </div>
                <div class="mb-3">
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="confirmation_status" id="statusLengkap" value="1" {{ old('confirmation_status', $application->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="statusLengkap">Lengkap</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="confirmation_status" id="statusTidakLengkap" value="0" {{ old('confirmation_status', $application->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                            <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Ulasan ...">{{ old('ulasan', $application->ulasan ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <br>
            
            <!-- Hantar Button -->
            <button type="submit" class="btn btn-primary">Previu</button>
            <button type="preview" class="btn btn-primary">Hantar</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // JavaScript to add dynamic rows for each section
    let perutusanCount = 1.1;
    let discussionCount = 1.1;
    let otherMattersCount = 1.1;
    let postponementCount = 1.1;

    // Add a new row for Perutusan Pengerusi
    document.getElementById('add_perutusan').addEventListener('click', function() {
        var row = document.querySelector('#perutusan_rows .row').cloneNode(true);
        row.querySelector('[name="perutusan[no][]"]').value = ++perutusanCount;
        document.getElementById('perutusan_rows').appendChild(row);
    });

    // Add a new row for Perbincangan
    document.getElementById('add_discussion').addEventListener('click', function() {
        var row = document.querySelector('#discussion_rows .row').cloneNode(true);
        row.querySelector('[name="discussion[no][]"]').value = ++discussionCount;
        document.getElementById('discussion_rows').appendChild(row);
    });

    // Add a new row for Hal-Hal Lain
    document.getElementById('add_other_matters').addEventListener('click', function() {
        var row = document.querySelector('#other_matters_rows .row').cloneNode(true);
        row.querySelector('[name="other_matters[no][]"]').value = ++otherMattersCount;
        document.getElementById('other_matters_rows').appendChild(row);
    });

    // Add a new row for Penangguhan Mesyuarat
    document.getElementById('add_postponement').addEventListener('click', function() {
        var row = document.querySelector('#postponement_rows .row').cloneNode(true);
        row.querySelector('[name="meeting_postponement[no][]"]').value = ++postponementCount;
        document.getElementById('postponement_rows').appendChild(row);
    });

</script>
@endpush