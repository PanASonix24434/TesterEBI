@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        /* Timeline Vertical Line */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .container-timeline{
             max-height: 400px;
             overflow-y:auto;
        }

        /* Circle Indicator */
        .timeline-point {
            position: absolute;
            left: 0;
            width: 18px;
            height: 18px;
            border-radius: 50%;
        }

        /* Date Styling */
        .timeline-date {
            position: absolute;
            left: 30px;
            top: 0px;
            font-weight: bold;
            color: #333;
            z-index: 1;
        }

        /* Adjust card position */
        .timeline-card {
            margin-left: 20px;
            margin-top: 20px;
        }
    </style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">  
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Cetakan SSD</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">KDP</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cetakan SSD</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>       
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <!-- Card -->
                            <div class="card mb-10">                                  
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Cetakan SSD</h4>
                                </div>
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <!-- User Details -->
                                    <br>
                                    <!-- Tabs Details -->
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="print-tab" data-bs-toggle="tab" href="#print" role="tab"
                                                aria-controls="print" aria-selected="true">Tindakan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="print" role="tabpanel" aria-labelledby="print-tab">
                                                <div class="col-12">
                                                    <div class="mb-6">
                                                        <label for="pin" class="form-label">Pin:</label>         
                                                        <input type="text" class="form-control" value="{{''}}" name="pin" id="pin" >
                                                        <button type="button" class="btn btn-primary mt-2" id="semakBtn">Semak</button>
                                                    </div>    
                                                </div>
                                                <hr>
                                                <div class="hidden" id="hiddenContent">
                                                    <div class="col-12">
                                                        <div class="mb-6">
                                                            <button type="button" class="btn btn-secondary mt-2 w-100 text-white" onclick="cetak('lesen')">
                                                                <i class="fas fa-print"></i> Cetak Lesen
                                                            </button>
                                                            {{-- <button type="button" class="btn btn-info mt-2 w-100 text-white" onclick="cetak('geran')">
                                                                <i class="fas fa-print"></i> Cetak Geran
                                                            </button> --}}
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                            <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian!</strong> <br>
                                                            *Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD
                                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-6">
                                                                <label for="ssdkpn" class="form-label">No SSD KPN Baru:</label>         
                                                                <input type="text" class="form-control" value="{{''}}" name="ssdkpn" id="ssdkpn" >
                                                                {{-- <button type="button" class="btn btn-primary mt-2" onclick="submitForm(event)">Simpan</button> --}}
                                                            </div>
                                                        </div>
                                                        {{-- <div class="col-6">
                                                            <div class="mb-6">
                                                                <label for="ssdgeran" class="form-label">No SSD Geran Baru:</label>         
                                                                <input type="text" class="form-control" value="{{''}}" name="ssdgeran" id="ssdgeran" >
                                                                <button type="button" class="btn btn-primary mt-2" onclick="submitForm(event)">Simpan</button>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                        <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()"> 
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)">
                                                            <i class="fas fa-save"></i> Simpan
                                                        </button>                                                       
                                                        <br/>
                                                    </div>
                                                    <br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>   
                            </div>
                        </div>
                    </div>   
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <script type="text/javascript">
        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }

        //Peranan tidak dipilih
        var msg2 = '{{Session::get('alert2')}}';
        var exist2 = '{{Session::has('alert2')}}';
        if(exist2){
            alert(msg2);
        }

        function nextTab(tabId) {
            document.getElementById(tabId).click();
        }

        function cetak(type){
            if (id) {
                window.open("{{ route('kdp.shellquota.print.card',['id'=>'__ID__']) }}".replace('__ID__', id), '_blank');
            } 
        }

        let id = null;

        $(document).ready(function() {
            $('#semakBtn').click(function() {
                let pin = $('#pin').val();

                $.ajax({
                    url: "{{ route('kdp.shellquota.checkpin') }}",
                    method: "POST",
                    data: { pin: pin, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.message === 'Pin sah') {
                            showAlert('success', 'PIN sah', 'Berjaya',function(){
                                $('#hiddenContent').removeClass('hidden'); 
                                $('#ssdkpn').val(response.data.ssd_kpn);
                                $('#ssdgeran').val(response.data.ssd_grant);
                                id = response.data.id;
                            });
                        } 
                    },
                    error: function (xhr) {
                        $('#hiddenContent').addClass('hidden'); 
                        id = null;
                        if (xhr.status === 400 || xhr.status === 404) {
                            showAlert('error', 'PIN tidak sah', 'Error');
                        }
                        else  if (xhr.status === 422) {
                            let response = xhr.responseJSON;
                            if (response.errors) {
                                let errorMessage = Object.values(response.errors).join('\n');
                                showAlert('warning', errorMessage, 'Amaran'); 
                            }
                        } else {
                            showAlert('error', 'Ralat, sila cuba sebentar lagi', 'Error');
                        }
                    }
                });
            });
        });

        function submitForm(event) {
            event.preventDefault(); 

            let ssdkpn = $("#ssdkpn").val() || null;
            let ssdgeran = $("#ssdgeran").val() || null;

            $.ajax({
                url: "{{ route('kdp.shellquota.ssd.save') }}", 
                type: "POST",
                data: {
                    ssdkpn: ssdkpn,
                    ssdgeran: ssdgeran,
                    id: id,
                    _token: $('meta[name="csrf-token"]').attr("content") 
                },
                success: function(response) {
                    showAlert('success', 'SSD Berjaya disimpan!', 'Berjaya',function(){
                        if(response.status == '14'){
                            window.location.reload();
                        }
                    });
                },
                error: function(xhr, status, error) {
                    showAlert('error', error, 'Error');
                }
            });
        }
    </script>

    <script>
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });

        function showAlert(type, message, title = "", callback = null) {
            let options = {
                icon: type, // "success", "error", "warning", "info", "question"
                title: title || (type === "warning" ? "Are you sure?" : ""),
                text: message,
            };

            Swal.fire(options).then((result) => {
                if (callback && result.isConfirmed) {
                    callback(); 
                }
            });
        }

    </script>    
@endpush
