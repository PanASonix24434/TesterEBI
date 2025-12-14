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
                    <div class="col-md-8">
                        <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Input No. Pin SSD Lesen Lama</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('licenseReplacement.hantarNoSsd', $replacement->id) }}">
                        @csrf
                            <div class="form-row mb-4">
                                <!-- Pemilik Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="pemilikVesel" class="col-sm-3 col-form-label">Pemilik Vesel</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="pemilikVesel" value="{{ $replacement->vessel->owner->name }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- No. Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="noVesel" class="col-sm-2 col-form-label">No. Vesel:</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="noVesel" value="{{ $replacement->vessel->vessel_no }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="form-row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="no_pin" class="col-sm-3 col-form-label">No. Pin:</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="no_pin">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="no_ssd" class="col-sm-2 col-form-label">No. SSD:</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="no_ssd">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group text-center">
                                <button type="button" class="btn btn-dark">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

</script>   
@endpush
