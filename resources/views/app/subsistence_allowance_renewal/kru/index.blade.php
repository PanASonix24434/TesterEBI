@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Pembaharuan Elaun Sara Hidup Nelayan Darat</h3>
                        </div>
                    </div>
                    @if ($hasActiveEshnd)
                        @if($subApplication->isEmpty())
                            <div class="col-md-6">
                                <div class="mb-5 text-right">
                                    <a href="{{ route('subsistence-allowance-renewal.application-renewal.create') }}" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i><span class="hidden-xs"> Mohon</span></a>
                                </div>
                            </div>
                        @else
                            @if( $subApplicationLatest->sub_application_status == 'Permohonan Tidak Diluluskan Peringkat HQ')
                                <div class="col-md-6">
                                    <div class="mb-5 text-right">
                                        <a href="{{ route('subsistence-allowance-renewal.application-renewal.createAppeal') }}" class="btn btn-secondary btn-sm" title="Mohon">
                                            <i class="fas fa-plus"></i><span class="hidden-xs"> Mohon</span>
                                        </a>
                                    </div>
                                </div>
                            @elseif ( $subApplicationLatest->sub_application_status != 'Permohonan Diluluskan Peringkat HQ' )
                                <div class="col-md-6">
                                </div>
                            @else
                                <div class="col-md-6">
                                    <div class="mb-5 text-right">
                                        <a href="{{ route('subsistence-allowance-renewal.application-renewal.create') }}" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i><span class="hidden-xs"> Mohon</span></a>
                                    </div>
                                </div>
                            @endif
                        @endif
                    @else
                        <div class="col-md-6">
                        </div>
                    @endif
                <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Senarai Permohonan </h4>
                            </div>
                            <div class="card-body" style="padding: 0%;">
                                <div class="table-responsive">
                                    <table class="table table-centered table-hover">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div>Tarikh</div>
                                                    <div>Permohonan</div>
                                                </th>
                                                <th>No Rujukan</th>
                                                <th>Nama Pemohon</th>
                                                <th>
                                                    <div>Jenis</div>
                                                    <div>Permohonan</div>
                                                </th>
                                                <!-- <th>No. Kad Pengenalan</th> -->
                                                <th>Status</th>
                                                <th>Pejabat Perikanan Daerah</th>
                                                <th style="width:1%;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$subApplication->isEmpty())
                                                @foreach ($subApplication as $a)
                                                    <tr>
                                                        <td>{{ $a->submitted_at }}</td>
                                                        <td>{{ $a->registration_no }}</td>
                                                        <td>{{ strtoupper($a->fullname) }}</td>
                                                        <td>{{ $a->type_registration }}</td>
                                                        <!-- <td>{{ $a->icno }}</td> -->
                                                        <td>{{ strtoupper($a->sub_application_status) }}</td>
                                                        <td>{{ $a->entity_id != null ? strtoupper(Helper::getEntityNameById($a->entity_id)) : '' }}</td>
                                                        <td class="text-nowrap">
                                                            @if($a->sub_application_status == 'Permohonan Disimpan' || $a->sub_application_status == 'Permohonan Disemak (TIDAK LENGKAP)')
                                                                <a href= "{{ route('subsistence-allowance-renewal.application-renewal.editformdetails', $a->id) }}"class="btn btn-warning btn-sm" title="Kemaskini">
                                                                    <i class="nav-icon fas fa-edit"></i>
                                                                </a>
                                                            @else
                                                                <a href= "{{ route('subsistence-allowance-renewal.application-renewal.show', $a->id) }}"class="btn btn-primary btn-sm" title="Lihat">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                            @endif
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
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="table-responsive">
                            {!! $subApplication->appends(\Request::except('page'))->render() !!}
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
