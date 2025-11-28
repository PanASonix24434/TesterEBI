@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>

    <style>
        /* Colored age dot beside the Bil number */
        .age-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin-left: .4rem;
            border-radius: 50%;
            vertical-align: middle;
        }

        /* 10+ days */
        /* Optional: tighten the legend spacing */
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: .4rem;
            vertical-align: middle;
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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">

                                <div class="card-header bg-primary">
                                    Senarai Permohonan
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <div class="d-flex align-items-center small mb-2 gap-3">
                                            <span class="fw-semibold">Petunjuk:</span>
                                            <span><i class="fa fa-circle" style="color: grey;"></i></span>0–4 hari</span>
                                            <span><i class="fa fa-circle" style="color: yellow;"></i></span>≥ 5 hari</span>
                                            <span><i class="fa fa-circle" style="color: red;"></i></span>≥ 10 hari</span>
                                        </div>
                                        <table class="table-borderless table-hover table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>No. Vesel</th>
                                                    <th>Zon</th>
                                                    <th>Nama Permohonan</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Status</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1 <i class="fa fa-circle" style="color: yellow;"></i></td>
                                                    <td>ZXCV1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>GANTI ENJIN VESEL VESEL ZON B/C/C2/MPPI/SKL</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Semakan Dokumen
                                                        </span></td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-GE-01-C.SemakanPengesahan100.create') }}'"> <i
                                                                class="fa fa-search"> </button></td>
                                                </tr>

                                                <tr>
                                                    <td>2 <i class="fa fa-circle" style="color: red;"></i></td>
                                                    <td>ABCD1234</td>
                                                    <td>V002</td>
                                                    <td>C</td>
                                                    <td>GANTI ENJIN VESEL VESEL ZON B/C/C2/MPPI/SKL</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lengkap - Semakan Dokumen
                                                        </span></td>

                                                    <td><button class="btn btn-danger"
                                                            onclick="window.location.href='{{ route('PP-GE-01-C.SemakanPengesahan100.create') }}'"> <i
                                                                class="fa fa-edit"> </button></td>
                                                </tr>

                                                

                                            </tbody>

                                        </table>

                                    </div>

                                </div>
                                <div class="card-footer"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {

                $("input[type=text], textarea").each(function() {
                    const currentVal = $(this).val();
                    if (currentVal && typeof currentVal === "string") {
                        $(this).val(currentVal.toUpperCase());
                    }
                });

                $(document).on('input', "input[type=text], textarea", function() {
                    $(this).val(function(_, val) {
                        return val.toUpperCase();
                    });
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                var msgSuccess = @json(Session::get('success'));
                if (msgSuccess) {
                    alert(msgSuccess);
                }

                var msgError = @json(Session::get('error'));
                if (msgError) {
                    alert(msgError);
                }
            });
        </script>
    @endpush
