@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>

    <style>
        /* Colored age dot beside the Bil number */
        .age-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin-left: .4rem;
            border-radius: 50%;
            vertical-align: middle;
        }

        /* 10+ days */
        /* Optional: tighten the legend spacing */
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: .4rem;
            vertical-align: middle;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary">
                                <h4 class="card-title mb-0">Senarai Permohonan</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <div class="d-flex align-items-center small mb-2 gap-3">
                                        <span class="fw-semibold">Petunjuk:</span>
                                        <span><i class="fa fa-circle" style="color: grey;"></i></span>0-7 hari</span>
                                        <span><i class="fa fa-circle" style="color: yellow;"></i></span>8-14 hari</span>
                                        <span><i class="fa fa-circle" style="color: red;"></i></span>> 14 hari</span>
                                    </div>
                                    <table class="table table-borderless table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Bil</th>
                                                <th>No. Rujukan</th>
                                                <th>No. Vesel</th>
                                                <th>Zon</th>
                                                <th>Nama Permohonan</th>
                                                <th>Tarikh Permohonan</th>
                                                <th>Status</th>
                                                <th>Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($applications as $a)
                                                @php
                                                    $days = Carbon\Carbon::now()->diff(Carbon\Carbon::parse($a->submitted_at))->days;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        {{ $applications->firstItem() + $loop->index }}
                                                        @if ( $days >= 15 )
                                                            <i class="fa fa-circle" style="color: red;"></i>
                                                        @elseif ( $days >= 8 )
                                                            <i class="fa fa-circle" style="color: yellow;"></i>
                                                        @else
                                                            <i class="fa fa-circle" style="color: grey;"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $a->reference_no }}</td>
                                                    <td>{{ $a->registration_no }}</td>
                                                    <td>{{ $a->zone }}</td>
                                                    <td>{{ $a->app_name }}</td>
                                                    <td>{{ optional($a->submitted_at)->format('d/m/Y') }}</td>
                                                    <td>
                                                        @if ($positiveStatusIds->contains('id',$a->application_status_id))
                                                            <span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                                {{ $a->status }}
                                                            </span>
                                                        @elseif ($negativeStatusIds->contains('id',$a->application_status_id))
                                                            <span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                                {{ $a->status }}
                                                            </span>
                                                        @else
                                                            <span class="btn btn-light col-md" style="pointer-events: none; cursor: default;">
                                                                {{ $a->status }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($positiveStatusIds->contains('id',$a->application_status_id))
                                                            <a class="btn btn-success" href="{{ route('basetransfer.vesselinspection.show',$a->id) }}">
                                                                <i class="fa fa-search"></i>
                                                            </a>
                                                        @elseif ($negativeStatusIds->contains('id',$a->application_status_id))
                                                            <a class="btn btn-danger" href="{{ route('basetransfer.vesselinspection.show',$a->id) }}">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <a class="btn btn-light" href="{{ route('basetransfer.vesselinspection.show',$a->id) }}">
                                                                <i class="fa fa-search"></i>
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
                            <div class="card-footer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {

            });
            
            var msg = '{{Session::get('alert')}}';
            var exist = '{{Session::has('alert')}}';
            if (exist) {
                alert(msg);
            }
        </script>
    @endpush
