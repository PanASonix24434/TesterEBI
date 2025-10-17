@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }
    .btn-custom:hover {
        background-color: #1dbc60;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
                        <small>Permohonan BDN - Pemohon</small>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Permohonan Pendaftaran Vesel</h4>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                            <div class="alert alert-success mt-3" role="alert">
                                {{ session('success') }}
                            </div>
                            @elseif(session('error'))
                            <div class="alert alert-danger mt-3" role="alert">
                                {{ session('error') }}
                            </div>
                            @endif
                            <form action="{{ route('mppi-vessel-application-veselzonab.form.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-normal" for="vessel_id">Vesel</label>
                                    <select name="vessel_id" id="vessel_id" class="form-select" required>
                                        <option value="">-- Pilih Vesel --</option>
                                            @foreach($vessels as $vessel)
                                            <option value="{{ $vessel->id }}">
                                            {{ $vessel->no_pendaftaran }}
                                        </option>
                                            @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-normal" for="kelulusan_no">Nombor Kelulusan Perolehan</label>
                                    <input name="kelulusan_no" class="form-control" id="kelulusan_no" readonly value="{{ old('kelulusan', '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="geran_vesel_file" class="form-label">Dokumen General Arrangement(GA)</label>
                                    <input type="file" class="form-control @error('geran_vesel_file') is-invalid @enderror" id="geran_vesel_file" name="geran_vesel_file">
                                    @error('geran_vesel_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="surat_jual_beli_file" class="form-label">Surat jual beli vessel terpakai dan enjin/ akuan sumpah</label>
                                    <input type="file" class="form-control @error('surat_jual_beli_file') is-invalid @enderror" id="surat_jual_beli_file" name="surat_jual_beli_file">
                                    @error('surat_jual_beli_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="surat_kelulusan_file" class="form-label">Surat Kelulusan Pembatalan Lesen Vesel</label>
                                    <input type="file" class="form-control @error('surat_kelulusan_file') is-invalid @enderror" id="surat_kelulusan_file" name="surat_kelulusan_file">
                                    @error('surat_kelulusan_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">Hantar</button>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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
    var msgSuccess = '{{ Session::get('success') }}';
    var existSuccess = '{{ Session::has('success') }}';
    if (existSuccess) { alert(msgSuccess); }
    var msgError = '{{ Session::get('error') }}';
    var existError = '{{ Session::has('error') }}';
    if (existError) { alert(msgError); }
    document.addEventListener('DOMContentLoaded', function() {
        const vesselSelect = document.getElementById('vessel_id');
        const approvalNoInput = document.getElementById('kelulusan_no');
        const vesselApprovalData = {};
        @foreach($vessels as $vessel)
            vesselApprovalData['{{ $vessel->id }}'] = '{{ $vessel->approval_no ?? '' }}';
        @endforeach
        function updateApprovalNumber() {
            const selectedVesselId = vesselSelect.value;
            if (selectedVesselId && vesselApprovalData.hasOwnProperty(selectedVesselId)) {
                approvalNoInput.value = vesselApprovalData[selectedVesselId];
            } else {
                approvalNoInput.value = '';
            }
        }
        if (vesselSelect) {
            vesselSelect.addEventListener('change', updateApprovalNumber);
        }
        updateApprovalNumber();
    });
</script>
@endpush
