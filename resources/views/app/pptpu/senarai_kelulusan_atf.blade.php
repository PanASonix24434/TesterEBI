@extends('layouts.app_new_ui')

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
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <!-- Page header -->
                    <div>
                        <h3 class="mb-0">Senarai Permohonan ATF</h3>
                        <small></small>
                    </div>
                </div>

            </div>
            
            <!-- Table Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">

                        <div class="card-header bg-primary">
                            Senarai Kelulusan Permohonan (ATF)
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0 text-nowrap table-centered">
                                    <thead class="table-light">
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
                                            <td>{{ $item->no_rujukan }}</td>
                                            <td>{{ $item->vessel_no }}</td>
                                            <td>{{ $item->vessel_zone }}</td>
                                            <td>{{ $item->user_name }}</td>
                                            <td>{{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') : '-' }}</td>
                                            <td>
                                                @php
                                                    switch ($item->status) {
                                                        case 1:
                                                            $statusText = 'Dihantar';
                                                            break;
                                                        case 2:
                                                            $statusText = 'Tidak Lengkap';
                                                            break;
                                                        case 3:
                                                            $statusText = 'Disokong';
                                                            break;
                                                        case 4:
                                                            $statusText = 'Tidak Disokong';
                                                            break;
                                                        case 5:
                                                            $statusText = 'Diluluskan';
                                                            break;
                                                        default:
                                                            $statusText = 'Tidak Diluluskan';
                                                    }
                                                @endphp
                                                {{ $statusText }}
                                            </td>
                                            <td>
                                                <button onclick="window.location.href='{{ route('pptpu.perakuanAtf', ['id' => $item->vessel_id, 'uuid' => $item->uuid ?? $item->user_id]) }}'" class="btn btn-success">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>    
                    </div>
                </div>
            </div>
            <a href="{{ route('menu_PertukaranPeralatanUtama') }}">
                <button type="button" class="btn btn-dark">
                    <i class="fa fa-arrow-left"></i> Kembali
                </button>
            </a>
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