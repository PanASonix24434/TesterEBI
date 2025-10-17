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
                        <h5 class="card-title mb-0">Butiran Pembayaran</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" action="{{ route('licenseReplacement.hantarButiranBayaran', $replacement->id) }}">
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
                                            <input type="text" class="form-control" name="noVesel" value="{{ $replacement->vessel->vessel_no }}"  readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="form-row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="no_resit" class="col-sm-3 col-form-label">No. Resit:</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="no_resit" {{ ($disabled ?? false) ? 'disabled' : '' }} value="{{ old('resit_no', $replacement->latestPayment->resit_no ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="jumlah" class="col-sm-2 col-form-label">Jumlah</label>
                                        <div class="col-sm-5">
                                            <input type="number" class="form-control" name="jumlah" step="any" {{ ($disabled ?? false) ? 'disabled' : '' }} value="{{ old('total_amount', $replacement->latestPayment->total_amount ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="nama" class="col-sm-3 col-form-label">Nama: </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="nama" {{ ($disabled ?? false) ? 'disabled' : '' }} value="{{ old('name', $replacement->latestPayment->name ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                              <label for="resit" class="col-form-label">Resit Pembayaran:</label>                              
                              <div class="mt-2">
                                @if(!isset($replacement->latestPayment->receipt_file_path))
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="resit" name="resit" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                        <label class="custom-file-label" for="resit">Pilih Fail</label>
                                        <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                @else
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="resit" name="resit" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                        <label class="custom-file-label" for="resit">Pilih Fail (untuk gantian)</label>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $replacement->latestPayment->receipt_file_path) }}" target="_blank">
                                            {{ basename($replacement->latestPayment->receipt_file_path) }}
                                        </a>
                                    </div>
                                @endif

                              </div>
                            </div>

                            <div class="form-group text-center">
                                <a href="#" onclick="window.history.back();" class="btn btn-dark">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                                @if(!($disabled ?? false))
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                                @endif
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

        $(document).ready(function () {
            $('.custom-file-input').on('change', function (e) {
                var fileName = e.target.files[0]?.name;
                $(this).next('.custom-file-label').text(fileName);
            });
        });

</script>   
@endpush