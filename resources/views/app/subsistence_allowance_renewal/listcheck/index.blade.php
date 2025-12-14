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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Senarai Pembaharuan Elaun Sara Hidup Nelayan Darat</h3>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                            <div class="card-body" style="padding: 0%;">
                                <div class="table-responsive">
                                    <table class="table text-centered mb-0 table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>
                                                    <div><b>Tarikh</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th><b>No Rujukan</b></th>
                                                <th><b>Nama</b></th>
                                                <th>
                                                    <div><b>Jenis</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <!-- <th><b>No KP</b></th> -->
                                                <th><b>Pejabat Perikanan Daerah</b></th>
                                                <th><b>Status</b></th>
                                                <th style="width: 0%;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$subApplication->isEmpty())
                                                @foreach ($subApplication as $a)
                                                    <tr>
                                                        <td>{{ $a->created_at }}</td>
                                                        <td>{{ $a->registration_no }}</td>
                                                        {{--
                                                        @if($a->type_registration == 'Renew')
                                                            <td><span class="badge bg-success">Pembaharuan</span></td>
                                                        @elseif($a->type_registration == 'Rayuan Pembaharuan')
                                                            <td><span class="badge bg-warning text-dark">Rayuan</span></td>
                                                        @else
                                                            <td>{{ $a->type_registration }}</td>
                                                        @endif
                                                        --}}
                                                        <td>{{ strtoupper($a->fullname) }}</td>
                                                        <td>{{ $a->type_registration }}</td>
                                                        <!-- <td>{{ $a->icno }}</td> -->
                                                        <td>{{ $a->entity_id != null ? strtoupper(Helper::getEntityNameById($a->entity_id)) : '' }}</td>
                                                        <td>{{ strtoupper($a->sub_application_status) }}</td>
                                                        <td>
                                                            <a href="{{ route('subsistence-allowance-renewal.supported-renewal.show' , $a->id ) }}" class="btn btn-primary btn-sm audit-view" ><i class="fa fa-search"></i></a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr class="text-center">
                                                    <td colspan="7">{{ __('app.no_record_found') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div
                                class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $subApplication->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$subApplication->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $subApplication->firstItem(), 'last' => $subApplication->lastItem(), 'total' => $subApplication->total() ]) }}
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
    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>
@endpush
