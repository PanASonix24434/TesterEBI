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
                        <h5 class="card-title mb-0">Cetakan</h5>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="nomborPin" class="col-form-label">Nombor PIN</label>
                            <input type="text" id="nomborPin" class="form-control w-50" value="{{ $replacement->pin_no }}" readonly>
                        </div>

                        <div class="form-group mb-4">
                            <button class="btn btn-primary" onclick="alert('Semakan berjaya. Lesen boleh dicetak.')">
                                Semak
                            </button>
                        </div>

                        <hr class="my-4">

                        <div class="form-group mb-4">
                            <a href="{{ route('licenseReplacement.janaLesen', $replacement->id) }}" target="_blank" class="btn btn-info btn-block">
                                <i class="fa fa-print"></i> Cetak
                            </a>
                        </div>

                        <div class="alert alert-warning alert-dismissible fade show" role="alert" style="background-color: #ffc107; color: #212529;">
                            <strong style="font-size: 1.1rem;">
                                <i class="fa fa-exclamation-triangle"></i><span class="pl-2">Perhatian!</span>
                            </strong><br>
                            <span>*Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD</span>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="form-group mb-3">
                            <form method="POST" action="{{ route('licenseReplacement.hantarCetakLesen', $replacement->id) }}">
                                @csrf
                                <label for="ssdBaru" class="col-sm-2 col-form-label">No. SSD Baru</label>
                                <input type="text" name="ssdBaru" class="form-control w-50" value="{{ $replacement->new_ssd_no }}" required>

                                <div class="mt-4">
                                    <button type="submit" name="action" value="simpan" class="btn btn-primary me-2" onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                </div>
                        </div>
                    </div>
                </div>

                <div class="form-group text-center mt-4">
                    <a href="{{ url()->previous() }}" class="btn btn-dark">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="action" value="selesai" class="btn btn-primary">
                        Selesai Permohonan
                    </button>
                </div>
                </form>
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
