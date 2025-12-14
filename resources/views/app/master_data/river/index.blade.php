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
                        <h3 class="mb-0">Senarai Sungai</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-5 text-right">
                        <a href="{{ route('master-data.rivers.create') }}" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i> <span class="hidden-xs"> Tambah</span></a>
                    </div>
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header">

                                <!-- Form -->
                                <form method="GET" action="{{ route('master-data.rivers.index') }}">
                                <div class="row">
                                    <div class="col-lg-12 align-items-center">
                                        <div class="mb-6">
                                            <label for="txtName" class="form-label">Nama Sungai : </label>
                                            <input type="text" id="txtName" name="txtName" value="{{ $txtName }}" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
                                    </div>
                                </div>
                                </form><br/>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive table-card">
                                    <table class="table text-nowrap mb-0 table-centered table-hover">
                                    @if (!$rivers->isEmpty())
                                        <thead class="table-light">
                                            <tr>                             
                                                <th><b>Nama Sungai</b></th>
                                                <th><b>Kod Air</b></th>
                                                <th><b>Daerah</b></th>
                                                <th><b>Negeri</b></th>
                                                <th><b>Status</b></th>
                                                <th><b>Cetak</b></th>
                                                <th><b>Tindakan</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($rivers as $item)
                                                <tr>
                                                    <td><a href="{{ route('master-data.rivers.edit', $item->p_id) }}">
                                                        {{ $item->name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $item->water_code }}</td>
                                                    <td>{{ Helper::getCodeMasterNameById($item->district_id) }}</td>
                                                    <td>{{ Helper::getCodeMasterNameById($item->state_id) }}</td>
                                                    <td>
                                                        @if ($item->status == 1)
                                                            <span class="badge badge-pill badge-info">{{ __('app.active') }}</span>
                                                        @else
                                                            <span class="badge badge-pill badge-secondary">{{ __('app.inactive') }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a href="#" class="btn btn-info btn-sm"><i class="fa fa-print"></i></a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a href="#" class="btn btn-primary btn-sm"><i class="fa fa-search"></i></a>
                                                        <!-- Button trigger modal -->
                                                        <button type="button" class="btn btn-danger btn-sm" 
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete-modal"
                                                            data-href="{{ route('master-data.rivers.delete', $item->p_id) }}" >
                                                            <i class="fa fa-trash"></i>
                                                        </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @else
                                        <thead>
                                            <tr>
                                                <th><b>Nama Sungai</b></th>
                                                <th><b>Kod Air</b></th>
                                                <th><b>Daerah</b></th>
                                                <th><b>Negeri</b></th>
                                                <th><b>Status</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="text-center">
                                                <td colspan="5">{{ __('app.no_record_found') }}</td>
                                            </tr>
                                        </tbody>
                                    @endif
                                    </table>
                                </div>
                            </div>
                            <div
                                class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $rivers->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$rivers->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $rivers->firstItem(), 'last' => $rivers->lastItem(), 'total' => $rivers->total() ]) }}
                                        </span>
                                    </div>
                                @endif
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
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

</script>   
@endpush
