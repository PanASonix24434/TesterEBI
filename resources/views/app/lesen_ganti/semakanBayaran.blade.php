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
                        <h5 class="card-title mb-0">Semakan & Pengesahan</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('licenseReplacement.hantarSemakanBayaran', $replacement->id) }}">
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
                                        <label for="dokumen_bayaran" class="col-sm-3 col-form-label">Dokumen Pembayaran:</label>
                                        <div class="col-sm-7">
                                            <select class="form-control" name="dokumen_bayaran" id="dokumen_bayaran" style="width: 100%;">
                                                <option value="">Please Choose</option>
                                                <option value="resit">Resit Pembayaran</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="semakan" class="col-sm-2 col-form-label">Semakan</label>
                                        <div class="col-sm-5">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanLengkap" value="lengkap" required>
                                                <label class="form-check-label" for="semakanLengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanTidakLengkap" value="tidak_lengkap">
                                                <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="no_ssd" class="col-sm-3 col-form-label">No. Siri SSD Lesen: </label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="no_ssd" placeholder="Enter...">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Display Area -->
                            <div id="documentDisplayArea" style="display: none;" class="mb-4">
                                <hr class="my-4">
                                <h5>Dokumen</h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div id="documentViewer" class="border" style="min-height: 400px; padding: 10px;">
                                                <!-- Document will be displayed here -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group text-center">
                                <button type="button" class="btn btn-dark">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-success" id="hantarButton" style="display: none;"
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

        // Handle dropdown change for document fetching
        $('#dokumen_bayaran').change(function() {
            var selectedValue = $(this).val();

            if (selectedValue === 'resit') {
                fetchPaymentDocument();
                $('#hantarButton').show();
            } else {
                $('#documentDisplayArea').hide();
                $('#hantarButton').hide();
            }
        });

        function fetchPaymentDocument() {
            var replacementId = '{{ $replacement->id }}';

            $.ajax({
                url: '{{ route("licenseReplacement.ambilDokumenBayaran", $replacement->id) }}',
                type: 'GET',
                beforeSend: function() {
                    $('#documentViewer').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat dokumen...</div>');
                    $('#documentDisplayArea').show();
                },
                success: function(response) {
                    if (response.success) {
                        // Display document based on file type
                        var documentHtml = '';
                        if (response.file_extension === 'pdf') {
                            documentHtml = '<embed src="' + response.file_url + '" type="application/pdf" width="100%" height="400px" />';
                        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(response.file_extension)) {
                            documentHtml = '<img src="' + response.file_url + '" class="img-fluid" style="max-width: 100%; height: auto;" />';
                        } else {
                            documentHtml = '<div class="text-center"><i class="fa fa-file"></i><br><a href="' + response.file_url + '" target="_blank">Klik untuk muat turun dokumen</a></div>';
                        }

                        $('#documentViewer').html(documentHtml);
                        $('#documentDisplayArea').show();
                    } else {
                        $('#documentViewer').html('<div class="text-center text-danger"><i class="fa fa-exclamation-triangle"></i> ' + response.message + '</div>');
                        $('#documentDisplayArea').show();
                    }
                },
                error: function() {
                    $('#documentViewer').html('<div class="text-center text-danger"><i class="fa fa-exclamation-triangle"></i> Ralat semasa memuat dokumen.</div>');
                    $('#documentDisplayArea').show();
                }
            });
        }

</script>   
@endpush
