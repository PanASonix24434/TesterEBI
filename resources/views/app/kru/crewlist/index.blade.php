@extends('layouts.app')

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
                        <h3 class="mb-0">Senarai Kru</h3>
                    </div>
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                                <div class="card-body">
                                    <form method="GET" action="{{ route('profile.crew.index') }}">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label>Sila masukkan No. KP untuk mula.</label><br>
                                                <label>No. Kad Pengenalan :</label>
                                                <input type="text" name="txtIC" class="form-control" value="{{ request('txtIC') }}">
                                            </div>
                                            <div class="col-md-12 mt-10">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-search"></i> Cari
                                                </button>
                                                <a href="{{ route('profile.crew.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-sync-alt"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header">                                
                                <div class="card-body">
                                   <form method="GET" action="{{ route('profile.crew.index') }}"> 
                                        <div class="table-responsive table-card">
                                            <table class="table text-nowrap mb-0 table-centered table-hover">
                                            @if (!$crewlist->isEmpty())
                                                <thead class="table-light">
                                                    <tr>
                                                        <th><b>Bil</b></th>
                                                        <th><b>Nama Nelayan</b></th>
                                                        <th><b>No. Kad Pengenalan/No. Pasport</b></th>
                                                        <th><b>Kad Nelayan</b></th>
                                                        <th><b>Tarikh Tamat Kad Nelayan</b></th>
                                                        <th><b>Jawatan</b></th>
                                                        <th><b>Jenis Kru</b></th>
                                                        <th><b>No. Vesel</b></th>
                                                        <th><b>Negeri/Negara</b></th>
                                                        <th><b>Status</b></th>
                                                        <th><b>Aktiviti</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($crewlist as $crewlist)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>                                                    
                                                        <td>{{ $crewlist->name }}</td>
                                                        <td>{{ $crewlist->card_number }}</td>
                                                        <td>{{ $crewlist->card_expiry_date }}</td>
                                                        <td>{{ $crewlist->pengenalan }}</td>
                                                        <td>{{ $crewlist->jawatan }}</td>
                                                        <td>
                                                            @if ($crewlist->jenis === 'WARGANEGARA')
                                                                Kru Tempatan
                                                            @else
                                                                Kru Bukan Tempatan
                                                            @endif
                                                        </td>
                                                        <td>{{ $crewlist->no_pendaftaran }}</td>
                                                        <td>{{ $crewlist->state }}</td>
                                                        <td>
                                                            @if ($crewlist->is_active)
                                                                <span class="badge bg-success">Aktif</span>
                                                            @else
                                                                <span class="badge bg-danger">Tidak Aktif</span>
                                                            @endif
                                                        </td>
                                                         <td><a href="#" class="text-primary">
                                                                <i class="fa fa-search"></i>
                                                            </a>
                                                        </td>

                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <thead class="table-light">
                                                    <tr>
                                                        <th><b>Bil</b></th>
                                                        <th><b>Nama Nelayan</b></th>
                                                        <th><b>No. Kad Pengenalan/No. Pasport</b></th>
                                                        <th><b>Kad Nelayan</b></th>
                                                        <th><b>Tarikh Tamat Kad Nelayan</b></th>
                                                        <th><b>Jawatan</b></th>
                                                        <th><b>Jenis Kru</b></th>
                                                        <th><b>No. Vesel</b></th>
                                                        <th><b>Negeri/Negara</b></th>
                                                        <th><b>Status</b></th>
                                                        <th><b>Aktiviti</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody><tr><td>{{ __('app.no_record_found') }}</td></tr></tbody>
                                            @endif
                                            </table>
                                        </div>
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
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
        alert(msg);
        }

</script>   
@endpush
