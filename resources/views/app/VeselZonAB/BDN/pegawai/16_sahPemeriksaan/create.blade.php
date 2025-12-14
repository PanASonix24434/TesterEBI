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
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0"><P>PERMOHONAN PENDAFTARAN Zon A/B</P></h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp

                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0" style="color:white;">Pengesahan Tarikh Mesyuarat Pemeriksaan Vesel</h4>
                    </div>
                    <div class="card-body" style="margin-left:10px; margin-right:10px;">
                        <form action="{{ route('vessel-application-veselzonab-bic.vessel-inspection-meeting-decision.submit', $id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Tarikh Mesyuarat (readonly) -->
                            <div class="form-group">
                                <label for="current_meeting_date">Tarikh Mesyuarat Pemeriksaan Vesel</label>
                                <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date"
                                    value="{{ $meeting_date ?? '-' }}"
                                    readonly>
                            </div>

                            <!-- 2. Persetujuan: Ya / Tidak (radio) -->
                            <div class="form-group">
                                <label for="persetujuan">Persetujuan</label><br>
                                <input type="radio" id="persetujuan_ya" name="persetujuan" value="ya" checked>
                                <label for="persetujuan_ya">Ya</label>
                                <input type="radio" id="persetujuan_tidak" name="persetujuan" value="tidak" style="margin-left:20px;">
                                <label for="persetujuan_tidak">Tidak</label>
                            </div>

                            <!-- 3. Tarikh Baru (only enabled if Tidak is chosen) -->
                            <div class="form-group">
                                <label for="tarikh_baru">Tarikh Baru</label>
                                <input type="date" class="form-control" id="tarikh_baru" name="tarikh_baru"
                                min="{{ $today }}" disabled>
                            </div>

                            <div class="form-group">
                                <label for="nama_pengerusi">Pemeriksa 1</label>
                                <select name="nama_pengerusi" class="form-control">
                                    <option selected>Pilihan 1</option>
                                    @foreach($nama as $nama)
                                    <option>{{ $nama->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <script>
                                // Enable/disable Tarikh Baru based on Persetujuan
                                document.addEventListener('DOMContentLoaded', function() {
                                let ya = document.getElementById('persetujuan_ya');
                                let tidak = document.getElementById('persetujuan_tidak');
                                let tarikhBaru = document.getElementById('tarikh_baru');
                                function toggleTarikh() {
                                    tarikhBaru.disabled = !tidak.checked;
                                    if(!tidak.checked) tarikhBaru.value = '';
                                }
                                ya.addEventListener('change', toggleTarikh);
                                tidak.addEventListener('change', toggleTarikh);
                                toggleTarikh();
                                });
                            </script>

                            <!-- 5. Submit button -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Hantar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
                                
