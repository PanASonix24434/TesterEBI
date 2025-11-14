@extends('layouts.app')

@push('styles')
    <style type="text/css">
        #search-form {
            width: 100%;
            margin-bottom: 40px;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Pelesenan</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                <div>
                    <!-- row -->
                    <div class="row ustify-content-center">
                        <div class="col-12">
                            <!-- card -->
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Kemaskini Rekod Kesalahan</h4>
                                </div>
                                <div class="card-body" style="display:flex;  flex-direction: column; align-items:center;">
                                    <form method="GET" id="search-form" action="">
                                        <div class="row">

                                            <div class="col-md-6">
                                                <label for="txtName" class="form-label" for="selectOne">Nama Pemilik Vessel : </label>
                                                <input type="text" id="txtName" name="txtName" value="{{ $vessel->pemilikan->nama_pemilik }}" readonly class="form-control" />
                                            </div>
                                            <div class="col-md-6">
                                                <label for="txtNoKP" class="form-label" for="selectOne">No. Kad Pengenalan: </label>
                                                <input type="text" id="txtNoKP" name="txtNoKP" value="{{ $vessel->pemilikan->no_ic_atau_syarikat }}" readonly class="form-control" />
                                            </div>
                                            <div class="col-md-6">
                                                <label for="txtNoLesen" class="form-label" for="selectOne">No. Lesen Menangkap Ikan Nelayan Darat : </label>
                                                <input type="text" id="txtNoLesen" name="txtNoLesen" value="{{ $vessel->no_pendaftaran }}" readonly class="form-control" />
                                            </div>

                                        </div>
                                    </form>

                                    <div class="row w-100">
                                        <div class="col">
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="profile-vessel" data-bs-toggle="tab" data-bs-target="#profile-vessel-pane" type="button" role="tab" aria-controls="profile-vessel-pane" aria-selected="true">Profail Vesel</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="peralatan-tab" data-bs-toggle="tab" data-bs-target="#peralatan-tab-pane" type="button" role="tab" aria-controls="peralatan-tab-pane" aria-selected="false">Maklumat Peralatan</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" data-bs-target="#kesalahan-tab-pane" type="button" role="tab" aria-controls="kesalahan-tab-pane" aria-selected="false">Rekod Kesalahan</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content" id="myTabContent">
                                                <div class="tab-pane fade {{ session('activeTab', 'profile-vessel') == 'profile-vessel' ? 'show active' : '' }}" id="profile-vessel-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                                    <div class="row">
                                                        <h4 class="mt-4">Butiran Profil Vessel</h4>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div class="col d-flex align-items-center">
                                                                    Memiliki Vessel
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="{{ $vessel->pemilikan->status_pemilikan }}" name="" id="" readonly>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <h5>Maklumat Vessel</h5>
                                                            <div class="row mt-4">
                                                                <div class="col d-flex align-items-center">
                                                                    No Pendaftaran Vessel
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="{{ $vessel->no_pendaftaran }}" readonly name="" id="">
                                                                </div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col d-flex align-items-center">
                                                                    Jenis Vessel
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="TBC" readonly name="" id="">
                                                                </div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col d-flex align-items-center">
                                                                    Panjang
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="TBC" readonly name="" id="">
                                                                </div>
                                                            </div>

                                                            <hr>
                                                            <h5>Maklumat Enjin</h5>
                                                            <h6 class="mt-3">Semasa</h6>

                                                            @foreach ($vessel->enjin as $enjin)
                                                                <div class="row mt-4">
                                                                    <div class="col d-flex align-items-center">
                                                                        Jenama Enjin
                                                                    </div>
                                                                    <div class="col">
                                                                        <input class="form-control" type="text" value="{{ $enjin->jenama }}" readonly name="" id="">
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-4">
                                                                    <div class="col d-flex align-items-center">
                                                                        Kuasa Kuda (hp)
                                                                    </div>
                                                                    <div class="col">
                                                                        <input class="form-control" type="text" value="{{ $enjin->kuasa_kuda }}" readonly name="" id="">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                            <hr>
                                                            <h5>Jeti Penyimpanan</h5>
                                                            <div class="row mt-4">
                                                                <div class="col d-flex align-items-center">
                                                                    Jeti Penyimpanan
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="{{ $vessel->pangkalan }}" readonly name="" id="">
                                                                </div>
                                                            </div>
                                                            <div class="row mt-7">
                                                                <div class="col d-flex align-items-center">
                                                                    Pengangkutan
                                                                </div>
                                                                <div class="col">
                                                                    <input class="form-control" type="text" value="TBC" readonly name="" id="">
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="peralatan-tab-pane" role="tabpanel" aria-labelledby="peralatan-tab" tabindex="0">
                                                    <div class="row">
                                                        <h4 class="mt-4">Butiran Peralatan</h4>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col">
                                                            <h5>Alatan Semasa</h5>

                                                            @foreach ($vessel->equipments as $equipment)
                                                                @if ($equipment->equipment_type == '1')
                                                                    <div class="row mt-4">
                                                                        <div class="col d-flex align-items-center">
                                                                            Utama
                                                                        </div>
                                                                        <div class="col">
                                                                            <input class="form-control" type="text" value="{{ $equipment->equipment_name }}" readonly name="" id="">
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="row mt-4">
                                                                        <div class="col d-flex align-items-center">
                                                                            Tambahan
                                                                        </div>
                                                                        <div class="col">
                                                                            <input class="form-control" type="text" value="{{ $equipment->equipment_name }}" readonly name="" id="">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endforeach



                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade {{ session()->has('activeTab') ? (session('activeTab') == 'kesalahan' ? 'show active' : '') : '' }}" id="kesalahan-tab-pane" role="tabpanel" aria-labelledby="kesalahan-tab" tabindex="0">
                                                    <div class="row">
                                                        <h4 class="mt-4">Senarai Rekod Kesalahan</h4>
                                                        <div class="card mb-4">
                                                            <div class="card-header">
                                                                <h3 class="card-title">Rekod Kesalahan</h3>
                                                                <div class="card-tools">
                                                                    <!-- Button trigger modal -->
                                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                                                        <i class="fas fa-plus"></i> Tambah Item
                                                                    </button>

                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Item</h1>
                                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                </div>
                                                                                <form action="{{ route('fishermanMerits.store', $vessel->id) }}" method="post">
                                                                                    @csrf
                                                                                    <div class="modal-body">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <label for="tarikh" class="form-label" for="selectOne">Tarikh</label>
                                                                                                <input type="date" id="tarikh" name="tarikh" class="form-control" required />
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <label for="kaedah" class="form-label" for="selectOne">Kaedah</label>
                                                                                                <textarea name="kaedah" id="kaedah" rows="1" class="form-control"></textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mt-3">
                                                                                            <div class="col-md-6">
                                                                                                <label for="seksyen" class="form-label" for="selectOne">Seksyen Dalam Kaedah</label>
                                                                                                <textarea name="seksyen" id="seksyen" rows="3" class="form-control"></textarea>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <label for="kesalahan" class="form-label" for="selectOne">Kesalahan</label>
                                                                                                <textarea name="kesalahan" id="kesalahan" rows="3" class="form-control"></textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mt-3">
                                                                                            <div class="col-md-6">
                                                                                                <label for="keputusan" class="form-label" for="selectOne">Keputusan</label>
                                                                                                <textarea name="keputusan" id="keputusan" rows="3" class="form-control"></textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                                                                        <button type="submit" class="btn btn-primary">Tambah</button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.card-header -->
                                                            <div class="card-body p-0">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width: 10px">Bil</th>
                                                                            <th>Tarikh</th>
                                                                            <th>Kaedah</th>
                                                                            <th style="width: 40px">Seksyen Dalam Kaedah</th>
                                                                            <th>Kesalahan</th>
                                                                            <th>Tindakan</th>
                                                                            <th>Keputusan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($vessel->merits as $merit)
                                                                            <tr>
                                                                                <td>{{ $loop->index + 1 }}</td>
                                                                                <td>{{ $merit->issue_date }}</td>
                                                                                <td>{{ $merit->desc_method }}</td>
                                                                                <td>{{ $merit->section_method }}</td>
                                                                                <td>{{ $merit->merits }}</td>
                                                                                <td>
                                                                                    <a href="{{ route('fishermanMerits.delete', $merit->id) }}" class="btn btn-sm btn-primary">
                                                                                        <i class="fas fa-trash"></i>
                                                                                    </a>
                                                                                </td>
                                                                                <td>{{ $merit->result }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <!-- /.card-body -->
                                                        </div>
                                                    </div>
                                                    <hr>
                                                </div>
                                            </div>
                                        </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            const activeTab = "{{ session('activeTab') }}";
            if (activeTab) {
                const triggerEl = document.querySelector(`#${activeTab}-tab`);
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
@endpush
