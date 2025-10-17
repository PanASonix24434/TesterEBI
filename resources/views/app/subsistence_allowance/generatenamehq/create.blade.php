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
                            <h3 class="mb-0">Senarai Nama Permohonan Baru Hq</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table text-wrap mb-0 table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>
                                                    <div><b>Tarikh</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th><b>No Rujukan</b></th>
                                                <th><b>Nama</b></th>
                                                <th><b>No KP</b></th>
                                                <th>
                                                    <div><b>Jenis</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <!-- <th><b>Status</b></th> -->
                                                <th><b>Pejabat Perikanan Daerah</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$lists->isEmpty())
                                                @foreach ($lists as $a)
                                                    <tr>
                                                        <td>{{ $a->submitted_at }}</td>
                                                        <td>{{ $a->registration_no }}</td>
                                                        <td>{{ strtoupper($a->fullname) }}</td>
                                                        <td>{{ $a->icno }}</td>
                                                        <td>{{ $a->type_registration }}</td>
                                                        <!-- <td>{{ strtoupper($a->sub_application_status) }}</td> -->
                                                        <td>{{ $a->entity_id != null ? strtoupper(Helper::getEntityNameById($a->entity_id)) : '' }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr class="text-center">
                                                    <td colspan="8">{{ __('app.no_record_found') }}</td>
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
                                        {!! $lists->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$lists->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $lists->firstItem(), 'last' => $lists->lastItem(), 'total' => $lists->total() ]) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <form action="{{ route('subsistence-allowance.generate-name-hq.storeJana') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="selYear" value="{{$year}}">
                                    <input type="hidden" name="selPhase" value="{{$phase}}">
                                    <div class="row">
                                        <br />
                                        <div class="col-12 text-center">
                                            <a href="{{ route('subsistence-allowance.generate-name-hq.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Janaan Senarai Nama Hq</button>
                                        </div>
                                    </div>
                                </form>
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
