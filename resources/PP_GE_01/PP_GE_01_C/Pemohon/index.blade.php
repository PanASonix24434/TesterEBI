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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>

                        <button class="btn btn-primary col-md-1" onclick="window.location.href='{{ route('PP-GE-01-C.Permohonan.create') }}'">MOHON
                        </button>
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
                                                    <td>1</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                            TIDAK LULUS
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-danger"   onclick="window.location.href='{{ route('PP-GE-01-C.Permohonan.appeal') }}'"  > <i class="fa fa-redo"></i> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>2</td>
                                                    <td>ZXC1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                            TIDAK LENGKAP
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-danger" {{-- onclick="window.location.href='{{ route('PP-GE-01-C.Permohonan.appeal') }}'" --}}> <i class="fa fa-edit"></i> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>3</td>
                                                    <td>ZXC1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Cadang Tarikh Pemeriksaan 100%
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success" onclick="window.location.href='{{ route('PP-GE-01-C.Permohonan.suggestInspecttionDate100') }}'" > <i class="fa fa-search"></i> </button></td>

                                                </tr>

                                                 <tr>
                                                    <td>4</td>
                                                    <td>ASD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            DIPROSES DAERAH
                                                        </span>
                                                    </td>

                                                    <td></td>

                                                </tr>

                                                 <tr>
                                                    <td>5</td>
                                                    <td>SDF1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            DIPROSES NEGERI
                                                        </span>
                                                    </td>

                                                    <td></td>

                                                </tr>

                                                <tr>
                                                    <td>6</td>
                                                    <td>SDF1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>
                                                        PERMOHONAN GANTI ENJIN VESEL ZON A</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            DIPROSES DAERAH
                                                        </span>
                                                    </td>

                                                    <td> (PIN)</td>

                                                </tr>

                                                {{-- <tr>
                                                    <td>1</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-warning col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lengkap
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-warning"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.permohonan.reject') }}'"> <i
                                                                class="fa fa-edit"> </button></td>

                                                </tr> --}}

                                                {{-- <tr>
                                                    <td>2</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lulus
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-danger"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.permohonan.appeal') }}'"> <i
                                                                class="fa fa-redo"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>2</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Mohon Tarikh Pemeriksaan
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.applyDate') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                 <tr>
                                                    <td>3</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Penerimaan Nombor Vesel
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.agreeVesselNumber') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>4</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Penerimaan Nombor Vesel
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.registerInspection') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>5</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Muat Naik GA Baharu
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.uploadNewGA') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>6</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Diproses Daerah
                                                        </span>
                                                    </td>

                                                    <td> (PIN)</td>

                                                </tr> --}}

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
