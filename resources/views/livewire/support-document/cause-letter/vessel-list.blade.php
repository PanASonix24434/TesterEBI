<!-- Container fluid -->
<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <!-- Page header -->
                <div class="mb-5">
                    <h3 class="mb-0">Surat Tunjuk Sebab</h3>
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
                            <h4 class="mb-0" style="color:white;">Senarai Vessel</h4>
                        </div>


                        <div class="card-body" style="display:flex;  flex-direction: column; align-items:center;">
                            <form id="search-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="color: red;">Sila Masukkan No Lesen, Nama atau Nombor Kad Pengenalan untuk Carian</span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="noLesen" class="form-label" for="selectOne">No Lesen Menangkap Ikan Nelayan Tempatan : </label>
                                        <input type="text" id="noLesen" name="noLesen" wire:model.live.debounce.500ms="noLesen" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="nama" class="form-label" for="selectOne">Nama : </label>
                                        <input type="text" id="nama" name="nama" wire:model.live.debounce.500ms="nama" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="noKp" class="form-label" for="selectOne">No KP: </label>
                                        <input type="text" id="noKp" name="noKp" wire:model.live.debounce.500ms="noKp" class="form-control" />
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive table-card">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th><b>Jawapan</b></th>
                                            <th><b>No Pendaftaran</b></th>
                                            <th><b>Nama Pemilik</b></th>
                                            <th><b>IC / Syarikat Pemilik</b></th>
                                            <th><b>Status</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vessels as $vessel)
                                            <tr wire:key="'{{ $vessel->id }}'">
                                                <td>
                                                    <button type="button" wire:click="jawapan('{{ $vessel->id }}', 'dalam')" class="btn btn-primary btn-sm">Dalam Sistem</button>
                                                    <button type="button" wire:click="jawapan('{{ $vessel->id }}', 'luar')" class="btn btn-primary btn-sm">Luar Sistem</button>
                                                </td>
                                                <td>{{ $vessel->no_pendaftaran }}</td>
                                                <td>{{ $vessel?->pemilikan?->nama_pemilik }}</td>
                                                <td>{{ $vessel?->pemilikan?->no_ic_atau_syarikat }}</td>
                                                <td>{{ $vessel->is_active == 1 ? 'Aktif' : 'Tidak Aktif' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                {{ $vessels->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
