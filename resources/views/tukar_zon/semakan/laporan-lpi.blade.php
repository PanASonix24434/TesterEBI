@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Laporan Pemeriksaan LPI</h3>
                    <small>Permohonan Tukar Zon</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Laporan Pemeriksaan LPI
                </div>
                <div class="card-body">
                    @include('tukar_zon.semakan.partials.basic-info', ['permohonan' => $permohonan])

                    <div class="mb-3">
                        <ul class="nav nav-tabs nav-tabs-disabled" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                    aria-controls="vesel" aria-selected="true">Maklumat Vesel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="enjin-tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                    aria-controls="enjin" aria-selected="false">Maklumat Enjin</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="peralatan-tab" data-bs-toggle="tab" href="#peralatan" role="tab"
                                    aria-controls="peralatan" aria-selected="false">Peralatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pelayaran-tab" data-bs-toggle="tab" href="#pelayaran" role="tab"
                                    aria-controls="pelayaran" aria-selected="false">Peralatan Pelayaran</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="keselamatan-tab" data-bs-toggle="tab" href="#keselamatan" role="tab"
                                    aria-controls="keselamatan" aria-selected="false">Peralatan Keselamatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" href="#kelengkapan" role="tab"
                                    aria-controls="kelengkapan" aria-selected="false">Kelengkapan Menangkap Ikan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pemeriksaan-tab" data-bs-toggle="tab" href="#pemeriksaan" role="tab"
                                    aria-controls="pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                            </li>
                        </ul>

                        <div class="tab-content p-4" id="myTabContent">
                            <div class="tab-pane fade show active" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                @include('borangLpi.maklumat_vesel', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                @include('borangLpi.maklumat_enjin', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                                @include('borangLpi.peralatan', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="pelayaran" role="tabpanel" aria-labelledby="pelayaran-tab">
                                @include('borangLpi.peralatan_pelayaran', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="keselamatan" role="tabpanel" aria-labelledby="keselamatan-tab">
                                @include('borangLpi.peralatan_keselamatan', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
                                @include('borangLpi.kelengkapan', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                            <div class="tab-pane fade" id="pemeriksaan" role="tabpanel" aria-labelledby="pemeriksaan-tab">
                                @include('borangLpi.butiran_pemeriksaan', ['permohonan' => $permohonan, 'inspection' => $inspection, 'draftData' => $draftData, 'isReadOnly' => $isReadOnly])
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="button" id="btnNextTab" class="btn btn-light">
                            Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                        </button>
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
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.bootstrapTabNavigation) {
            window.bootstrapTabNavigation = {
                init({ tabContainerSelector, prevButtonSelector, nextButtonSelector, disableTabs = false }) {
                    const container = document.querySelector(tabContainerSelector);
                    const prevButton = document.querySelector(prevButtonSelector);
                    const nextButton = document.querySelector(nextButtonSelector);

                    if (!container || !prevButton || !nextButton) {
                        return;
                    }

                    const tabs = Array.from(container.querySelectorAll('.nav-link'));
                    let currentIndex = tabs.findIndex(tab => tab.classList.contains('active'));
                    if (currentIndex < 0) {
                        currentIndex = 0;
                    }

                    const showTab = (index) => {
                        if (index < 0 || index >= tabs.length) {
                            return;
                        }

                        const tabToShow = tabs[index];
                        const tabPane = document.querySelector(tabToShow.getAttribute('href'));

                        if (!tabPane) {
                            return;
                        }

                        new bootstrap.Tab(tabToShow).show();
                        currentIndex = index;
                        updateButtons();
                    };

                    const updateButtons = () => {
                        prevButton.classList.toggle('d-none', currentIndex === 0);
                        nextButton.classList.toggle('d-none', currentIndex === tabs.length - 1);
                    };

                    if (disableTabs) {
                        tabs.forEach(tab => {
                            tab.addEventListener('click', event => event.preventDefault());
                            tab.setAttribute('tabindex', '-1');
                            tab.classList.add('disabled', 'pe-none');
                        });
                    }

                    prevButton.addEventListener('click', () => showTab(currentIndex - 1));
                    nextButton.addEventListener('click', () => showTab(currentIndex + 1));

                    updateButtons();
                }
            };
        }

        window.bootstrapTabNavigation?.init({
            tabContainerSelector: '#myTab',
            prevButtonSelector: '#btnPrevTab',
            nextButtonSelector: '#btnNextTab',
            disableTabs: true
        });
    });
</script>
@endpush
