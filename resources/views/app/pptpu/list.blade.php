@extends('layouts.app_new_ui')

@section('content')

<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <!-- Page header -->
                    <div>
                        <h3 class="mb-0"></h3>
                        <small></small>
                    </div>

                    <button class="btn btn-primary col-md-1" onclick="window.location.href='/pptpu/borang'">MOHON
                    </button>
                </div>

            </div>
            
            <!-- Table Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">

                        <div class="card-header bg-primary">
                            Senarai Permohonan
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table-borderless table-hover table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Bil</th>
                                            <th>No. Rujukan</th>
                                            <th>No. Vesel</th>
                                            <th>Zon</th>
                                            <th>Nama Permohon</th>
                                            <th>Tarikh Permohonan</th>
                                            <th>Status</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($applications as $index => $item)
                                        
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item['no_rujukan'] }}</td>
                                            <td>{{ $item['vessel_no'] }}</td>
                                            <td>{{ $item['zon'] }}</td>
                                            <td>{{ $item['user_name'] }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                                            @php
                                                $semakanList = [
                                                    1 => 'Semakan Fishery Assistant (Daerah)',
                                                    2 => 'Semakan Ketua Daerah Perikanan',
                                                    3 => 'Semakan Pejabat Perikanan Wilayah',
                                                    4 => 'Semakan Fishery Assistant Negeri',
                                                    5 => 'Semakan Ketua Cawangan Negeri',
                                                    6 => 'Semakan Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                    8 => 'Semakan PEG. PL / PPPLD / PT (HQ)',
                                                    9 => 'Semakan KC PL / PLD / PT (HQ)',
                                                    14 => 'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan ',
                                                ];
                                            @endphp
                                            <td>
                                                @if($item['status_permohonan'] == 0)
                                                    <span class="btn bg-info col-md">Sila Lengkapkan</span>
                                                @elseif($item['status_permohonan'] == 1)
                                                    <span class="btn bg-success col-md">Dihantar <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 2)
                                                    <span class="btn bg-warning col-md">Tidak Lengkap <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 3)
                                                    <span class="btn bg-success col-md">Disokong <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 4)
                                                    <span class="btn bg-danger col-md">Tidak Disokong <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 5)
                                                    <span class="btn bg-success col-md">Lulus <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 6)
                                                    <span class="btn bg-danger col-md">Tidak Lulus <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 13)
                                                    <span class="btn bg-warning col-md">Rayuan <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 14)
                                                    <span class="btn bg-success col-md">Lulus Rayuan <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @elseif($item['status_permohonan'] == 15)
                                                    <span class="btn bg-danger col-md">Tidak Lulus Rayuan <br> {{ $semakanList[$item['pegawai_semakan']] ?? '-' }}</span>
                                                @else 
                                                    <span class="btn bg-secondary col-md">-</span>
                                                @endif
                                            </td>
                                            <td width="150px">
                                                @if($item['status_permohonan'] == 0 || $item['status_permohonan'] == 3 || $item['status_permohonan'] == 2)
                                                    <button onclick="editApplication({{ $item['id'] }})" class="btn btn-warning" title="Kemaskini Permohonan">
                                                        <i class="fa fa-edit fa-xm"></i>
                                                    </button>
                                                    <button onclick="deleteApplication({{ $item['id'] }})" class="btn btn-danger" title="Batalkan Permohonan">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @elseif($item['status_permohonan'] == 5 || $item['status_permohonan'] == 6 || $item['status_permohonan'] == 14 || $item['status_permohonan'] == 15)
                                                    <button onclick="window.open('{{ route('pptpu.suratKeputusan', $item['id']) }}','_blank')" class="btn btn-primary" title="Lihat Surat Keputusan">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                @endif
                                                @if((!$item['tarikh_rayuan'] && $item['status_permohonan'] == 13) || $item['status_permohonan'] == 6)
                                                    <!-- <button onclick="rayuanApplication({{ $item['id'] }})" class="btn btn-danger" title="Rayuan Permohonan">
                                                        <i class="fa fa-redo"></i>
                                                    </button> -->

                                                    <button onclick="window.location.href='{{ route('pptpu.rayuanForm', $item['id']) }}'" class="btn btn-danger" title="Rayuan Permohonan">
                                                        <i class="fa fa-redo"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>    
                        </div>
                    </div>
                    <a href="{{ route('menu_PertukaranPeralatanUtama') }}">
                        <button type="button" class="btn btn-dark">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </button>
                    </a>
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

    function viewApprovalLetter(id) {
        window.location.href = "{{ route('pptpu.suratKeputusan', ':id') }}".replace(':id', id);
    }

    function editApplication(id) {
        window.location.href = "{{ route('pptpu.edit', ':id') }}".replace(':id', id);
    }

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