@extends('layouts.app')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="">Cipta Penamatan Vessel</h3>
                    </div>
                </div>
                <form id="form-vlt-create"
                    method="post"
                    action="{{ isset($isEdit) && !empty($termination)
                                ? route('vessel-license-termination.update', $termination->id)
                                : route('vessel-license-termination.store') }}"
                    enctype="multipart/form-data"
                    autocomplete="off">
                    @csrf
                    @if(isset($isEdit) && !empty($termination))
                    @method('PUT')
                    @endif
                    @php
                        $appType  = old('application_type', $termination->application_type ?? 'baru');
                        $vesselId = old('vessel_id', $termination->vessel_id ?? '');
                        $region   = old('vessel_region', $termination->vessel_region ?? '');
                        $c3Val    = (string) old('is_c3', isset($termination) ? (int) $termination->is_c3 : '');
                    @endphp
                    <div class="col-lg-12">
                        <div class="card card-primary" style="outline: 2px solid lightgray;">
                            <div class="card-header" style="padding-bottom: 2px;">
                                <h6 style="color: white; font-size: 0.9rem;">Pilih Vessel</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group col col-md-6 col-xl-4">
                                    <label class="form-label">Pilih Vesel</label>
                                    <select name="vessel_id" class="form-select" required>
                                    <option value="">-- pilih --</option>
                                    @foreach($vessels as $v)
                                        <option value="{{ $v->id }}" {{ (string)$vesselId === (string)$v->id ? 'selected' : '' }}>
                                        {{ $v->vessel_no }}
                                        </option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 mt-2">
                        <div class="card card-primary" style="outline: 2px solid lightgray;">
                            <div class="card-header" style="padding-bottom: 2px;">
                                <h6 style="color: white; font-size: 0.9rem;">Permohonan</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Ulasan</label>
                                    <textarea name="applicant_comment" class="form-control" rows="3">{{ old('applicant_comment', $termination->applicant_comment ?? '') }}</textarea>
                                </div>

                                <div class="form-group">
                                    {{-- (Pilihan) Tukar label ikut polisi istilah: Penamatan bukan Pembatalan --}}
                                    <label class="form-label">Sila muat naik Sijil Pembatalan Pendaftaran Vessel (C3 sahaja)</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="custom-file w-100">
                                            <input type="file" class="custom-file-input"
                                                id="c3_cert"
                                                name="c3_certificate"
                                                {{-- accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" --}}
                                                >
                                            <label class="custom-file-label"
                                                for="c3_certificate">
                                                Pilih Fail
                                            </label>
                                        </div>
                                    </div>
                                    @push('scripts')
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function () {
                                                const input = document.getElementById('c3_cert');
                                                const label = input.nextElementSibling;

                                                input.addEventListener('change', function () {
                                                    label.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih Fail';
                                                });
                                            });
                                        </script>
                                    @endpush
                                </div>

                                <div class="d-flex gap-3 justify-content-center">
                                    <a href="{{ route('vessel-license-termination.index') }}" class="btn btn-secondary">
                                    Kembali
                                    </a>
                                    <button class="btn btn-light" form="form-vlt-create" name="action" value="save">
                                    Simpan
                                    </button>
                                    <button class="btn btn-primary text-white" form="form-vlt-create" name="action" value="submit">
                                    Hantar
                                    </button>
                                </div>


                                {{-- <div class="form-group row">
                                    <div class="col-md-6 mb-3">
                                    <label class="form-label">Wilayah Vesel</label>
                                    <select name="vessel_region" class="form-select">
                                        <option value="">-- pilih --</option>
                                        <option value="sarawak" {{ $region==='sarawak' ? 'selected' : '' }}>Sarawak</option>
                                        <option value="lain"    {{ $region==='lain'    ? 'selected' : '' }}>Selain Sarawak</option>
                                    </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori Vesel</label>
                                    <select name="is_c3" id="is_c3" class="form-select" required
                                        onchange="
                                        if (this.value === '1') {
                                            document.getElementById('c3_field').classList.remove('d-none');
                                        } else {
                                            document.getElementById('c3_field').classList.add('d-none');
                                        }
                                        ">
                                        <option value="" {{ $c3Val==='' ? 'selected' : '' }}>-- pilih --</option>
                                        <option value="0" {{ $c3Val==='0' ? 'selected' : '' }}>Biasa</option>
                                        <option value="1" {{ $c3Val==='1' ? 'selected' : '' }}>C3 (Wajib sijil C3)</option>
                                    </select>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

