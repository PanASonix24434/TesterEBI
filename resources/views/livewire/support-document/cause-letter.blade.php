<!-- Container fluid -->
<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <!-- Page header -->
                <div class="mb-5">
                    <h3 class="mb-0">Maklumat Sokongan</h3>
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
                            <h4 class="mb-0" style="color:white;">Surat Tunjuk Sebab</h4>
                        </div>


                        <div class="card-body" style="display:flex;  flex-direction: column; align-items:center;">
                            <form method="GET" id="search-form" action="">
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="color: red;">Sila Masukkan No Lesen, Nama atau Nombor Kad Pengenalan untuk Carian</span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtNoLesen" class="form-label" for="selectOne">No Lesen Menangkap Ikan Nelayan Tempatan : </label>
                                        <input type="text" id="txtNoLesen" name="txtNoLesen" value="" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">Nama : </label>
                                        <input type="text" id="txtName" name="txtName" value="" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtNoKP" class="form-label" for="selectOne">No KP: </label>
                                        <input type="text" id="txtNoKP" name="txtNoKP" value="" class="form-control" />
                                    </div>

                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                        <br />
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="resetForm()"> Reset</button>
                                        <!--<a href="#!" class="btn btn-success btn-sm"><i class="fas fa-file-export"></i> Eksport</a>-->
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive table-card">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th><b>Tindakan</b></th>
                                            <th><b>No Pendaftaran</b></th>
                                            <th><b>Nama Pemilik</b></th>
                                            <th><b>IC / Syarikat Pemilik</b></th>
                                            <th><b>Status</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vessels as $vessel)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('fishermanMerits.show', $vessel->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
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
                {{-- <div class="col-md-8">
                    <div class="table-responsive">
                        {!! $confiscation->appends(Request::except('page'))->render() !!}
                    </div>
                </div>
                @if (!$confiscation->isEmpty())
                    <div class="col-md-4">
                        <span class="float-md-right">
                            {{ __('app.table_info', [ 'first' => $confiscation->firstItem(), 'last' => $confiscation->lastItem(), 'total' => $confiscation->total() ]) }}
                        </span>
                    </div>
                @endif --}}

            </div>
        </div>
    </div>
</div>
