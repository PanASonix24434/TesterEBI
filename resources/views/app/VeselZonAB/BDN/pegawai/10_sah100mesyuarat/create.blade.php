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
                            <h3 class="mb-0">Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <b>Nama Pemohon:</b><br>
                                    <input class="form-control" id="nama" type="text" value="{{ $applications->user->name ?? 'Autofilled' }}" disabled>
                                </div>
                                <div class="col-md-3">
                                    <b>No KP/ No Syarikat:</b><br>
                                    <input class="form-control" id="no_ic" type="text" value="{{ $applications->user->username ?? 'Autofilled' }}" disabled>
                                    </div>
                                <div class="col-md-3">
                                    <b>No Vesel:</b><br>
                                    <input class="form-control" id="no_telefon" type="text" value="{{ $applications->user->mobile_contact_number ?? 'Autofilled' }}" disabled>
                                </div>
                                <div class="col-md-3">
                                    <b>Zon Tangkapan:</b><br>
                                    <textarea class="form-control" id="address1" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                                </div>
                                <div class="col-md-3">
                                    <b>No Kelulusan Perolehan:</b><br>
                                    <textarea class="form-control" id="no_perolehan" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <h4 class="mb-0" style="color:white;">Pengesahan Tarikh Mesyuarat 100% Pembinaan Vesel</h4>
                    </div>
                    <div class="card-body" style="margin-left:10px; margin-right:10px;">
                        <form action="{{ route('vessel-application-veselzonab-bic.100-vessel-construction-confirmation.submit', $id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Tarikh Mesyuarat (readonly) -->
                            <div class="form-group">
                                <label for="current_meeting_date">Tarikh Cadangan</label>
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

                            <!-- 4. Perakuan -->
                             <div class="mb-4">
                        <div>
    <h4>Jemputan</h4>
</div>

<table class="table table-bordered mt-3"> {{-- Added table-bordered and mt-3 for basic styling --}}
    <tbody>
        {{-- Pengerusi Section --}}
        <tr>
            <th colspan="2" class="table-primary">Pengerusi:</th> {{-- Spans two columns, styled as primary --}}
        </tr>
        <tr>
            <td style="width: 30%;"><label for="pengerusi_id">PK(KEJ)</label></td>
            <td>
                <select name="pengerusi_id" id="pengerusi_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>

        {{-- Ahli Mesyuarat Section --}}
        <tr>
            <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
        </tr>
        <tr>
            <td><label for="kc_pk_kej_id">KC(KEJ)/ P(KEJ)</label></td>
            <td>
                <select name="kc_pk_kej_id" id="kc_pk_kej_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                     <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="kcld_kcl_id">KCLD/KCL</label></td>
            <td>
                <select name="kcld_kcl_id" id="kcld_kcl_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="ppn_daerah_id">PPN (Daerah)</label></td>
            <td>
                {{-- RENAMED: name="ppn_daerah_id" id="ppn_daerah_select" --}}
                <select name="ppn_daerah_id" id="ppn_daerah_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="ppn_limbungan_id">PPN (Limbungan)</label></td>
            <td>
                {{-- RENAMED: name="ppn_limbungan_id" id="ppn_limbungan_select" --}}
                <select name="ppn_limbungan_id" id="ppn_limbungan_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="kdp_fa_daerah_id">KDP/ FA (Daerah)</label></td>
            <td>
                {{-- RENAMED: name="kdp_fa_daerah_id" id="kdp_fa_daerah_select" --}}
                <select name="kdp_fa_daerah_id" id="kdp_fa_daerah_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="kdp_fa_limbungan_id">KDP/ FA (Limbungan)</label></td>
            <td>
                {{-- RENAMED: name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_select" --}}
                <select name="kdp_fa_limbungan_id" id="kdp_fa_limbungan_select" class="form-control user-select-dropdown">
                    <option value="">Pilihan Nama</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
    </tbody>
</table>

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
                                
