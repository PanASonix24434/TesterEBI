@extends('layouts.app')

@push('styles')
<style type="text/css">
    input[readonly], .form-control[disabled], .custom-file-label {
        background-color: #f8f9fa;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
@php
    $isHilang = $replacement->replacement_type === 'hilang';
@endphp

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
                                <a class="nav-link {{ $isHilang ? 'active' : 'disabled' }}" 
                                  id="hilang-tab" 
                                  href="#hilang"
                                  onclick="return false;">
                                  Hilang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ !$isHilang ? 'active' : 'disabled' }}" 
                                  id="rosak-tab" 
                                  href="#rosak"
                                  onclick="return false;">
                                  Rosak
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body pb-0">
                        <div class="tab-content" id="custom-content-tabContent">
                            <div class="tab-pane fade show {{ $isHilang ? 'active' : '' }}" id="hilang" role="tabpanel" aria-labelledby="hilang-tab">
                                <form>
                                    <input type="hidden" name="tab" value="hilang">
                                    <div class="form-group">
                                        <label>Dokumen asas yg perlu dimuat naik adalah seperti berikut:</label>
                                        <li>Laporan Polis</li>
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $replacement->file_path) }}" target="_blank">
                                                {{ basename($replacement->file_path) }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc" disabled>
                                        <label class="custom-file-label" for="fileDoc">{{ basename($replacement->file_path) }}</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    <div class="form-group d-flex justify-content-end">
                                        <button type="submit" name="action" value="simpan" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" disabled>
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" name="action" value="hantar" class="btn btn-success"
                                            onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())" disabled>
                                            <i class="fa fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade show {{ !$isHilang ? 'active' : '' }}" id="rosak" role="tabpanel" aria-labelledby="rosak-tab">
                                <form>
                                <div class="form-group">
                                    <label>No. SSD:</label>
                                    <input type="text" class="form-control" name="ssd_no" value="{{ $replacement->old_ssd_no }}" readonly>
                                </div>
                                <input type="hidden" name="tab" value="rosak">
                                <div class="form-group">
                                    <label>Dokumen asas yg perlu dimuat naik adalah seperti berikut:</label>
                                    <li>Gambar Lesen</li>
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $replacement->file_path) }}" target="_blank">
                                            {{ basename($replacement->file_path) }}
                                        </a>
                                    </div>
                                </div>
                                    <div class="custom-file w-100 mb-3">
                                        <input type="file" class="custom-file-input" id="fileDoc" name="fileDoc" disabled>
                                        <label class="custom-file-label" for="fileDoc">{{ basename($replacement->file_path) }}</label>
                                        <small class="form-text text-muted">
                                            Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                        </small>
                                    </div>
                                    <div class="form-group d-flex justify-content-end">
                                        <button type="submit" name="action" value="simpan" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" disabled>
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" name="action" value="hantar" class="btn btn-success"
                                            onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())" disabled>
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
