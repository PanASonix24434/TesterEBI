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
                    <!-- Page header -->
                    <div class="mb-8">
                        <h3 class="mb-0">Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )</h3>
                    </div>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link" id="custom-content-form-tab" href="#custom-content-form" role="tab" aria-controls="custom-content-form" aria-selected="false">Maklumat Permohonan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-content-document-tab" data-toggle="pill" href="#" role="tab" aria-controls="custom-content-document" aria-selected="true">Maklumat Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-declaration-tab" href="#" role="tab" aria-controls="custom-content-declaration" aria-selected="false">Perakuan</a>
                </li>
            </ul>
            <br />
            <div>
                <form method="POST" enctype="multipart/form-data" action="{{ route('application.storekrudoc', $id) }}">
                    @csrf
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
								<h4 class="mb-0" style="color:white;">Tambah Dokumen </h4>
                            </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <!-- Jenis Dokumen -->
                                            <div class="mb-3">
                                                <label for="selDocType">Jenis Dokumen : <span style="color:red;">*</span></label>
                                                <select class="form-control select2" id="selDocType" name="selDocType" required autocomplete="off">
                                                    <option value="">-- Sila Pilih --</option>
                                                    <option value="SALINAN KAD PENGENALAN">SALINAN KAD PENGENALAN</option>
                                                    <option value="GAMBAR UKURAN PASSPORT">GAMBAR UKURAN PASSPORT</option>
                                                    <option value="PEMERIKSAAN KESIHATAN NELAYAN">PEMERIKSAAN KESIHATAN NELAYAN</option>
                                                    <option value="DOKUMEN TAMBAHAN">DOKUMEN TAMBAHAN</option>
                                                </select>
                                            </div>
                                            @error('selDocType')
                                                <span id="selDocType_error" class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <div class="mb-3">
                                                <label class="form-label">Penerangan : <span style="color:red;">*</span></label>
                                                <input type="text" id="txtDesc" name="txtDesc" class="form-control" required />
                                            </div>
                                            @error('txtDesc')
                                                <span id="txtDesc_error" class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="">Lampiran : <small>Maksimum Saiz : 5MB </small><span style="color:red;">*</span></label>
                                                <div class="input-group">
                                                  <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc" required>
                                                    <label class="custom-file-label" for="fileDoc">Pilih Fail</label>
                                                  </div>
                                                </div>
                                            </div>
                                            @error('fileDoc')
                                                <span id="fileDoc_error" class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <br />
                                    <div class="row">
                                        <br />
                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                            <a href="{{ route('application.krudoclist', $id) }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                                <i class="fas fa-save"></i> {{ __('app.save') }}
                                            </button>
                                        </div>
                                    </div>

                                </div>
                        </div>
                    </div>
                </div>
                </form>
            
            </div>

        </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script type="text/javascript">

    bsCustomFileInput.init();

    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });

    //Display message
    var msg = '{{ Session::get('alert') }}';
    var exist = '{{ Session::has('alert') }}';
    if(exist){
        alert(msg);
    }

</script>   
@endpush
