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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            {{-- {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}}
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai
                                </div>

                                @php($ppv04bId = (string) old('ppv04b_id', optional($application)->id))
                                @php(
                                    $receiptItemsOld = tap(old('receipt_items'), function (&$value) {
                                        if (is_array($value)) {
                                            $value = json_encode($value);
                                        } elseif (! is_string($value) || json_decode($value, true) === null) {
                                            $value = '[]';
                                        }
                                    })
                                )
                                
                                <div class="card-body">
                                    @include('app.application.PP_PPV_04_B.partial.basicInfo')

                                        <!---->
                                        <div class="mb-3">
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                    aria-controls="pemohon" aria-selected="true">Pemohon</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="true">Vesel</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                    aria-controls="permohonan" aria-selected="true">Permohonan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                                    aria-controls="dokumen" aria-selected="false">Dokumen</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                                    aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                                    aria-selected="false">Laporan LPI</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="laporanPemeriksaan-tab" data-bs-toggle="tab" href="#laporanPemeriksaan"
                                                    role="tab" aria-controls="laporanPemeriksaan" aria-selected="false">Laporan Pemeriksaan Vesel</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                                    aria-controls="status" aria-selected="false">Status Permohonan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                    aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabPemohon')
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabVesel')
                                            </div>

                                            <div class="tab-pane fade show" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabPermohonan')
                                            </div>

                                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabDokumen')
                                            </div>

                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabRekodKesalahan')
                                            </div>

                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabRekodLpi')
                                            </div>

                                            <div class="tab-pane fade" id="laporanPemeriksaan" role="tabpanel"
                                                aria-labelledby="laporanPemeriksaan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabLaporanPemeriksaan')
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabStatusPermohonan')
                                            </div>

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Semakan_Dokumen', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-PindaTarikhPemeriksaan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Semakan_Ulasan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Sokongan_Ulasan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Keputusan', [])
                                            </div> --}}

                                            {{-- @php(dd($application, $ppv04bId)) --}}
                                    <form id="resitBayaranForm" method="POST" action="{{ route('PP-PPV-04-B.ResitBayaran.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="ppv04b_id" value="{{ $ppv04bId }}">

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Bayaran226', [
                                                    'receiptItemsOld' => $receiptItemsOld,
                                                ])
                                            </div>
                                        </div>

                                        @if ($shouldShowSupportRemarks)
                                            <div class="alert alert-warning mt-4" role="alert">
                                                <div class="fw-bold text-uppercase small mb-1">
                                                    Ulasan Pegawai
                                                </div>
                                                <p class="mb-0">{!! nl2br(e($supportRemarks)) !!}</p>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                                            @if (session('success') || session('error') || $errors->any())
                                                <div class="flex-grow-1">
                                                    @if (session('success'))
                                                        <div class="alert alert-success mb-0">
                                                            {{ session('success') }}
                                                        </div>
                                                    @endif
                                                    @if (session('error'))
                                                        <div class="alert alert-danger mb-0 @if(session('success')) mt-2 @endif">
                                                            {{ session('error') }}
                                                        </div>
                                                    @endif
                                                    @if ($errors->any())
                                                        <div class="alert alert-danger mb-0 @if(session('success') || session('error')) mt-2 @endif">
                                                            <ul class="mb-0">
                                                                @foreach ($errors->all() as $error)
                                                                    <li>{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                                </button>
                                                <button type="button" id="btnNextTab" class="btn btn-light">
                                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                </button>
                                                <button type="submit" id="btnSubmit" class="btn btn-success d-none">
                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endsection

            @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input[type="text"], textarea');
            inputs.forEach((input) => {
                if (typeof input.value === 'string') {
                    input.value = input.value.toUpperCase();
                }
                input.addEventListener('input', () => {
                    input.value = input.value.toUpperCase();
                });
            });

            const tabContainer = document.getElementById('myTab');
            if (!tabContainer) {
                return;
            }

            const tabs = Array.from(tabContainer.querySelectorAll('.nav-link'));
            const btnPrev = document.getElementById('btnPrevTab');
            const btnNext = document.getElementById('btnNextTab');
            const btnSubmit = document.getElementById('btnSubmit');
            const form = document.getElementById('resitBayaranForm');
            const storageKey = `tabs:myTab:active`;

            const getIndex = () => tabs.findIndex((tab) => tab.classList.contains('active'));
            const showIndex = (index) => {
                if (index < 0 || index >= tabs.length) return;
                new bootstrap.Tab(tabs[index]).show();
            };
            const updateButtons = () => {
                const index = getIndex();
                const first = index <= 0;
                const last = index >= tabs.length - 1;
                if (btnPrev) btnPrev.classList.toggle('d-none', first);
                if (btnNext) btnNext.classList.toggle('d-none', last);
                if (btnSubmit) btnSubmit.classList.toggle('d-none', !last || tabs.length === 0);
            };

            tabContainer.addEventListener('shown.bs.tab', (event) => {
                const target = event.target.getAttribute('data-bs-target') || event.target.getAttribute('href');
                if (target) {
                    try {
                        sessionStorage.setItem(storageKey, target);
                    } catch (error) {
                        // ignore storage error
                    }
                }
                updateButtons();
            });

            btnPrev?.addEventListener('click', () => showIndex(getIndex() - 1));
            btnNext?.addEventListener('click', () => showIndex(getIndex() + 1));

            form?.addEventListener('submit', () => {
                const active = tabs[getIndex()];
                const target = active?.getAttribute('data-bs-target') || active?.getAttribute('href');
                if (target) {
                    try {
                        sessionStorage.setItem(storageKey, target);
                    } catch (error) {
                        // ignore storage error
                    }
                }
            }, { capture: true });

            const saved = (() => {
                try {
                    return sessionStorage.getItem(storageKey);
                } catch (error) {
                    return null;
                }
            })();

            const initial = saved ? tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`) : null;
            if (initial) {
                new bootstrap.Tab(initial).show();
            } else if (tabs.length) {
                new bootstrap.Tab(tabs[0]).show();
            }

            updateButtons();
        });
    </script>
@endpush
