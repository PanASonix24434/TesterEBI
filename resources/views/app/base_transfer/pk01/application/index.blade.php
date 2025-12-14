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
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <div>
                                <h3 class="mb-0">{{ $applicationType->name }}</h3>
                                <small>{{ $moduleName->name }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-5 text-right">
                            <a href="{{ route('basetransfer.application.create') }}" class="btn btn-secondary btn-sm" title="Mohon"><i class="fas fa-plus"></i> <span class="hidden-xs">Mohon</span></a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="card-title mb-0">Senarai Permohonan</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-centered table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th><b>Bil</b></th>
                                                <th><b>No. Rujukan</b></th>
                                                <th><b>No. Vesel</b></th>
                                                <th><b>Zon</b></th>
                                                <th>
                                                    <div><b>Nama</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th>
                                                    <div><b>Tarikh</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th style="text-align: center;"><b>Status</b></th>
                                                <th style="text-align: center;"><b>Tindakan</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($applications as $a)
                                                <tr>
                                                    <td>{{ $applications->firstItem() + $loop->index }}</td>
                                                    <td>{{ $a->reference_no }}</td>
                                                    <td>{{ $a->registration_no }}</td>
                                                    <td>{{ $a->zone }}</td>
                                                    <td>{{ $a->app_name }}</td>
                                                    <td>{{ $a->submitted_at }}</td>
                                                    <td style="text-align: center;">
                                                        @if ( $a->application_status_id == $statusTidakLengkapId)
                                                            <span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                                {{ $a->status }}
                                                            </span>
                                                        @else
                                                            <span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                                {{ $a->status }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td style="text-align: center;">
                                                        @if ( $a->application_status_id == $statusDisimpanId)
                                                            <a class="btn btn-sm btn-warning" title="Kemaskini" href="{{ route('basetransfer.application.edit',$a->id) }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @elseif ($a->application_status_id == $statusTidakLengkapId)
                                                            <a class="btn btn-sm btn-danger" title="Kemaskini" href="{{ route('basetransfer.application.show',$a->id) }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <a class="btn btn-sm btn-primary" title="Lihat" href="{{ route('basetransfer.application.show',$a->id) }}">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" style="text-align: center;">{{ __('app.no_record_found') }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $applications->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$applications->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $applications->firstItem(), 'last' => $applications->lastItem(), 'total' => $applications->total() ]) }}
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

@endsection

@push('scripts')

<script type="text/javascript">
    $(document).ready(function () {

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if (exist) {
            alert(msg);
        }
    });
</script>
@endpush
