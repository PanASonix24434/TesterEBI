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

                <div class="card">

                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="hilang-tab" data-toggle="tab" href="#hilang" role="tab" aria-controls="hilang" aria-selected="true">Hilang</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="rosak-tab" data-toggle="tab" href="#rosak" role="tab" aria-controls="rosak" aria-selected="false">Rosak</a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body pb-0">
                        <div class="tab-content" id="custom-content-tabContent">
                            <div class="tab-pane fade show active" id="hilang" role="tabpanel" aria-labelledby="hilang-tab">
                                <form method="POST" enctype="multipart/form-data" action="{{ $replacement ? route('licenseReplacement.update', $replacement->id) : route('licenseReplacement.mohon') }}">
                                    @csrf
                                    @if($replacement)
                                        @method('PUT')
                                    @endif
                                    <input type="hidden" name="tab" value="hilang">
                                    <div class="form-group">
                                        <label>Dokumen asas yg perlu dimuat naik adalah seperti berikut:</label>
                                        <li>Laporan Polis</li>
                                        @if(isset($replacement) && $replacement->file_path && $replacement->replacement_type == 'hilang')
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $replacement->file_path) }}" target="_blank">
                                                {{ basename($replacement->file_path) }}
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                    @if(!isset($replacement))
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc" required>
                                        <label class="custom-file-label" for="fileDoc">Pilih Fail</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    @else
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc">
                                        <label class="custom-file-label" for="fileDoc">Pilih Fail (untuk gantian)</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    @endif
                                    <div class="form-group d-flex justify-content-end">
                                        <button type="submit" name="action" value="simpan" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" name="action" value="hantar" class="btn btn-success"
                                            onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                                            <i class="fa fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="rosak" role="tabpanel" aria-labelledby="rosak-tab">
                                <form method="POST" enctype="multipart/form-data" action="{{ $replacement ? route('licenseReplacement.update', $replacement->id) : route('licenseReplacement.mohon') }}">
                                    @csrf
                                    @if($replacement)
                                        @method('PUT')
                                    @endif
                                <div class="form-group">
                                    <label>No. SSD:</label>
                                    <input type="text" class="form-control" name="ssd_no" value="{{ old('ssd_no', $replacement->old_ssd_no ?? '') }}">
                                </div>
                                <input type="hidden" name="tab" value="rosak">
                                <div class="form-group">
                                    <label>Dokumen asas yg perlu dimuat naik adalah seperti berikut:</label>
                                    <li>Gambar Lesen</li>
                                    @if(isset($replacement) && $replacement->file_path && $replacement->replacement_type == 'rosak')
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $replacement->file_path) }}" target="_blank">
                                                {{ basename($replacement->file_path) }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                    @if(!isset($replacement))
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc" required>
                                        <label class="custom-file-label" for="fileDoc">Pilih Fail</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    @else
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc">
                                        <label class="custom-file-label" for="fileDoc">Pilih Fail (untuk gantian)</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    @endif
                                    <div class="form-group d-flex justify-content-end">
                                        <button type="submit" name="action" value="simpan" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" name="action" value="hantar" class="btn btn-success"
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
