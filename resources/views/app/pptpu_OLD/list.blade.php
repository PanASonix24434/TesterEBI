@extends('layouts.app')

@push('styles')
<link href="{{ asset('node_modules/dropzone/dist/dropzone.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
@endpush

@section('content')

<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="mb-5">
                        <h3 class="mb-0">Senarai Permohonan PPTPU</h3>
                    </div>
                </div>
            </div>

            <!-- Search/Filter Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <form id="search_application_form" method="POST" action="{{ route('pptpu.list') }}">
                        @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <label>No. Pendaftaran Vesel:</label>
                                    <input type="text" name="no_pendaftaran_vesel" id="no_pendaftaran_vesel" class="form-control" value="{{ request('no_pendaftaran_vesel') }}" placeholder="Masukkan No. Pendaftaran Vesel">
                                </div>
                                <div class="col-md-3">
                                    <label>Status Permohonan:</label>
                                    <select name="status_permohonan" class="form-control" id="status_permohonan">
                                        <option value="" selected>Pilih Status</option>
                                        <option value="0" {{ request('status_permohonan') === '0' ? 'selected' : '' }}>Belum Dihantar</option>
                                        <option value="1" {{ request('status_permohonan') === '1' ? 'selected' : '' }}>Dihantar</option>
                                        <option value="2" {{ request('status_permohonan') === '2' ? 'selected' : '' }}>Dalam Proses</option>
                                        <option value="3" {{ request('status_permohonan') === '3' ? 'selected' : '' }}>Diluluskan</option>
                                        <option value="4" {{ request('status_permohonan') === '4' ? 'selected' : '' }}>Tidak Diluluskan</option>
                                        <option value="5" {{ request('status_permohonan') === '5' ? 'selected' : '' }}>Rayuan</option>
                                        <option value="6" {{ request('status_permohonan') === '6' ? 'selected' : '' }}>Semua</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="button" id="search-button" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                    <button type="button" id="reset-button" class="btn btn-secondary">
                                        <i class="fas fa-sync-alt"></i> Reset
                                    </button>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
            
            <!-- Table Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 text-nowrap table-centered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Bil</th>
                                        <th>No. Rujukan</th>
                                        <th>No. Pendaftaran Vesel</th>
                                        <th>Pemilik Vesel</th>
                                        <th>Peralatan Asal</th>
                                        <th>Peralatan Ditukar</th>
                                        <th>Jenis Peralatan Penangkapan</th>
                                        <th>Tarikh Permohonan</th>
                                        <th>Status Permohonan</th>
                                        <th>Tarikh Kelulusan</th>
                                        <th>Tarikh Rayuan</th>
                                        <th>Pegawai Penyemak</th>
                                        <!-- <th>Status Semakan Pegawai</th> -->
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $index => $item)
                                    
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item['no_rujukan'] }}</td>
                                        <td>{{ $item['vessel_no'] }}</td>
                                        <td>{{ $item['user_name'] }}</td>
                                        <td>{{ $item['peralatan_utama_name'] }}</td>
                                        <td>{{ $item['peralatan_name'] }}</td>
                                        <td>
                                            @if($item['jenis_peralatan'] == 1)
                                                Tradisi
                                            @elseif($item['jenis_peralatan'] == 2)
                                                Moden
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $statusList = [
                                                    0 => 'Belum Dihantar',
                                                    1 => 'Dihantar',
                                                    2 => 'Tidak Lengkap',
                                                    5 => 'Lulus',
                                                    6 => 'Tidak Lulus',
                                                    13 => 'Rayuan',
                                                    14 => 'Lulus Rayuan',
                                                    15 => 'Tidak Lulus Rayuan',
                                                ];
                                            @endphp
                                            {{ $statusList[$item['status_permohonan']] ?? '-' }}
                                        </td>
                                        <td>
                                            @if($item['tarikh_kelulusan'])
                                                {{ \Carbon\Carbon::parse($item['tarikh_kelulusan'])->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if($item['tarikh_rayuan'])
                                                {{ \Carbon\Carbon::parse($item['tarikh_rayuan'])->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $semakanList = [
                                                    1 => 'Semakan Fishery Assistant (Daerah)',
                                                    2 => 'Semakan Ketua Daerah Perikanan',
                                                    3 => 'Semakan Pejabat Perikanan Wilayah',
                                                    4 => 'Semakan Fishery Assistant Negeri',
                                                    5 => 'Semakan Ketua Cawangan Negeri',
                                                    6 => 'Semakan Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                    8 => 'Semakan Semakan PEG. PL / PPPLD / PT (HQ)',
                                                    9 => 'Semakan KC PL / PLD / PT (HQ)',
                                                    14 => 'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan ',
                                                ];
                                            @endphp
                                            {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}
                                        </td>
                                        <!-- <td>
                                            @if($item['status_semakan_pegawai'] == 1)
                                                Lengkap
                                            @elseif($item['status_semakan_pegawai'] == 2)
                                                Tidak Lengkap
                                            @elseif($item['status_semakan_pegawai'] == 3)
                                                Disokong
                                            @elseif($item['status_semakan_pegawai'] == 4)
                                                Tidak Disokong
                                            @endif
                                        </td>             -->
                                        <td>
                                            @if($item['status_permohonan'] == 0 || $item['status_permohonan'] == 3 || $item['status_permohonan'] == 2)
                                                <button onclick="window.location.href='{{ route('pptpu.edit', $item['id']) }}'" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Kemaskini
                                                </button>
                                                <button onclick="deleteApplication({{ $item['id'] }})" class="btn btn-sm btn-danger delete-btn">
                                                    <i class="fas fa-trash"></i> Batalkan
                                                </button>
                                            @elseif($item['status_permohonan'] == 5 || $item['status_permohonan'] == 6 || $item['status_permohonan'] == 14 || $item['status_permohonan'] == 15)
                                                <button onclick="window.open('{{ route('pptpu.suratKeputusan', $item['id']) }}', '_blank')" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i> Surat Keputusan
                                                </button>
                                            @endif
                                            @if((!$item['tarikh_rayuan'] && $item['status_permohonan'] == 13) || $item['status_permohonan'] == 6)
                                                <button onclick="rayuanApplication({{ $item['id'] }})" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-paper-plane"></i> Hantar Rayuan
                                                </button>
                                            @endif
                                            @if($item['tarikh_rayuan'] && $item['status_permohonan'] == 13) 
                                                Rayuan telah dihantar
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('node_modules/dropzone/dist/min/dropzone.min.js') }}"></script>
<script src="{{ asset('node_modules/flatpickr/dist/flatpickr.min.js') }}"></script>
<script src="{{ asset('node_modules/quill/dist/quill.min.js') }}"></script>
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>   
<script>

    $("#search-button").on("click", function() {
        let status_permohonan = $("#status_permohonan").val();
        let no_pendaftaran_vesel = $("#no_pendaftaran_vesel").val();

        if (status_permohonan == "" || no_pendaftaran_vesel == "") {
            showAlert("error", "Sila masukkan kriteria carian.", "Ralat");
            return;
        }


        $("#search_application_form").submit();
    });

    $("#reset-button").on("click", function() {
        window.location.href = "{{ route('pptpu.list') }}";
    });

    function deleteApplication(id) {
        
        showAlert("warning", "Adakah anda pasti ingin membatalkan permohonan ini?", "Pengesahan", function() {
            $.ajax({
                url: "{{ route('pptpu.deleteform') }}",
                type: "POST",
                data: $.param({ id: id }),
                headers: {                     
                    "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                    "Accept": "application/json"                 
                },                 
                success: function(response) {                     
                    showAlert("success", "Permohonan Berjaya Dibatalkan!", "Berjaya");
                    console.log(response);
                },                 
                error: function(response) {  
                    showAlert("error", response.responseJSON.message, "Ralat");        
                    console.log(response);  
                }             
            });
        });
    }

    function rayuanApplication(id)
    {
        // Logic for rayuan submission
        showAlert("warning", "Adakah anda pasti ingin membuat rayuan bagi permohonan ini?", "Pengesahan", function() {
            $.ajax({
                url: "{{ route('pptpu.rayuan') }}",
                type: "POST",
                data: $.param({ id: id }),
                headers: {
                    "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                    "Accept": "application/json"
                },
                success: function(response) {
                    showAlert("success", "Rayuan telah dihantar.", "Berjaya");
                    console.log(response);
                },
                error: function(response) {
                    showAlert("error", response.responseJSON.message, "Ralat");
                    console.log(response);
                }
            });
        });    
    }

    function showAlert(type, message, title = "", callback = null) {
        let options = {
            icon: type, // "success", "error", "warning", "info", "question"
            title: title || (type === "warning" ? "Adakah Anda Pasti?" : ""),
            text: message,
        };
        if (callback) {
            options.showCancelButton = true;
            options.confirmButtonText = "Ya";
            options.cancelButtonText = "Tidak";
            options.confirmButtonColor = "#28a745";
            options.cancelButtonColor = "#dc3545";
        }
        Swal.fire(options).then((result) => {
            if (callback && result.isConfirmed) {
                callback();
            } else if (!callback && result.isConfirmed) {
                window.location.reload();
            }
        });
    }     


</script>

@endpush