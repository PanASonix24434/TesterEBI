@extends('layouts.app_new')

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Maklumat Pengurus Vesel</h3>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <ul class="nav nav-line-bottom" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="pills-card-info-tab" data-bs-toggle="pill" href="#pills-card-info" role="tab" aria-controls="pills-card-info" aria-selected="true">
                                            Maklumat Pengurus Vesel{!! $application->isVerified() ? ' &nbsp;<i class="fas fa-check-circle"></i>' : '' !!}
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content p-4" id="pills-tabContent">
                                    <div class="tab-pane active show" id="pills-card-info" role="tabpanel" aria-labelledby="pills-card-info-tab">
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <label class="form-label text-info">Butiran Am</label>
                                                <hr class="mt-0 text-info" style="border-top: 2px solid;">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="name" class="form-label">Nama Pengurus Vesel</label>
                                                    <div class="text-muted">{{ $profile->name }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="icno" class="form-label">No. Kad Pengenalan</label>
                                                    <div class="text-muted">{{ $profile->ref }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="phone" class="form-label">No. Telefon Bimbit</label>
                                                    <div class="text-muted">{{ $profile->phone_code.$profile->phone }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="vessel" class="form-label">No. Pendaftaran Vesel Yang Diuruskan</label>
                                                    {{-- <div class="text-muted">{{ $application->vessels()->pluck('vessel_no')->implode(', ') }}</div> --}}
                                                    <div class="text-muted">
                                                        {{ $application->vessels()->get()->map(function ($vessel) {
                                                            return $vessel->vessel_no.' (Zon '.$vessel->zon.')';
                                                        })->implode(', ') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="email" class="form-label">Alamat Emel</label>
                                                    <div class="text-muted">{{ $profile->email }}</div>
                                                </div>
                                                <div class="mb-5 mt-5">
                                                    <label class="form-label text-danger">
                                                        Emel ini akan digunakan untuk semua urusan pelesenan. Sila pastikan emel ini sentiasa aktif. Sebarang perubahan emel perlu dikemaskini di bahagian profil.
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-5">
                                                    <label for="bumiputera_status" class="form-label">Status Bumiputera</label>
                                                    <div class="text-muted">{{ $profile->is_bumiputera ? 'Ya' : 'Tidak' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <h6 class="section-title" style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">Dokumen Pengguna</h6>
                                        <table class="table table-bordered" style="border: 1px solid #D3D3D3; border-collapse: collapse; width: 100%;">
                                            <thead class="table-light" style="border: 1px solid #ddd;">
                                                <tr>
                                                    <th style="width: 5%; text-align: center;">Bil</th>
                                                    <th style="width: 35%; font-weight: bold;">Nama Dokumen</th>
                                                    <th style="width: 55%;">Dokumen Dimuatnaik</th>
                                                    <th style="width: 5%; text-align: center;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- 1. Salinan Kad Pengenalan --}}
                                                <tr>
                                                    <td class="text-center">1</td>
                                                    <td><strong>Salinan Kad Pengenalan</strong></td>
                                                    <td style="border: 1px solid #D3D3D3;">
                                                        @if ($application->ic_copy_url)
                                                            <div class="input-group">
                                                                <input type="text" class="form-control"
                                                                    value="{{ basename($application->ic_copy_url) }}"
                                                                    style="border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-left: 1px solid #ced4da; border-right: none;"
                                                                    readonly>
                    
                                                                <div class="input-group-append">
                                                                    <button type="button" class="btn btn-light" style="background-color: #e9ecef; border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-right: 1px solid #ced4da; border-left: none; color: rgb(4, 148, 4);">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">- Tiada -</span>
                                                        @endif
                                                    </td>

                                                    <td class="text-center">
                                                        @if ($application->ic_copy_url)
                                                            <a href="#"
                                                            class="btn btn-light open-doc-modal"
                                                            data-url="{{ $application->ic_copy_url }}"
                                                            data-title="Salinan Kad Pengenalan">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>

                                                {{-- 2. Surat Wakil Kuasa --}}
                                               <tr>
                                                    <td class="text-center">2</td>
                                                    <td>
                                                        <strong>Surat Wakil Kuasa daripada Pemilik kepada Pengurus Vesel<br /></strong>
                                                    </td>
                                                    <td style="border: 1px solid #D3D3D3;">
                                                        @if ($application->surat_wakil_kuasa_daripada_pemilik_kepada_pengurus_vesel_url)
                                                            <div class="input-group">
                                                                <input type="text" class="form-control"
                                                                    value="{{ basename($application->surat_wakil_kuasa_daripada_pemilik_kepada_pengurus_vesel_url) }}"
                                                                    style="border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-left: 1px solid #ced4da; border-right: none;"
                                                                    readonly>

                                                                <div class="input-group-append">
                                                                    <button type="button" class="btn btn-light"
                                                                        style="background-color: #e9ecef; border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-right: 1px solid #ced4da; border-left: none; color: rgb(4, 148, 4);">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">- Tiada -</span>
                                                        @endif
                                                    </td>

                                                    <td class="text-center">
                                                        @if ($application->surat_wakil_kuasa_daripada_pemilik_kepada_pengurus_vesel_url)
                                                            <a href="#"
                                                                class="btn btn-light open-doc-modal"
                                                                data-url="{{ $application->surat_wakil_kuasa_daripada_pemilik_kepada_pengurus_vesel_url }}"
                                                                data-title="Surat Wakil Kuasa">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                        
                                        <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="documentModalLabel">Paparan Dokumen</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <iframe id="documentViewer" src="" style="width: 100%; height: 500px;" frameborder="0"></iframe>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <a id="enlargeBtn" target="_blank" class="btn btn-info">Paparan Skrin Penuh</a>
                                                        <a id="downloadBtn" class="btn btn-primary" download>Muat Turun</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                        <a href="{{ route('profile.vesselmanager.index') }}" class="btn btn-light">Kembali</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $("#documentModal").draggable({
        handle: ".modal-header"
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const viewer = document.getElementById('documentViewer');
    const titleEl = document.getElementById('documentModalLabel');
    const enlargeBtn = document.getElementById('enlargeBtn');
    const downloadBtn = document.getElementById('downloadBtn');

    document.querySelectorAll('.open-doc-modal').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            const url = this.dataset.url;
            const title = this.dataset.title || 'Paparan Dokumen';

            viewer.src = url;
            enlargeBtn.href = url;
            downloadBtn.href = url;
            downloadBtn.download = url.split('/').pop();
            titleEl.innerText = title;

            $('#documentModal').modal('show');
        });
    });
});
</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

@endpush