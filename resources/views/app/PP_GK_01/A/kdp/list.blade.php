@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline">
                            <div class="card-header bg-primary">
                                <h3 class="card-title">Borang Permohonan </h3>
                                <br><br>
                                <div class="col-12">
                                    <div class="w-100 d-flex align-items-center flex-wrap gap-3 justify-content-start text-start" style="justify-content: flex-start !important; text-align: left !important; width: fit-content;">
                                        <strong>Petunjuk:</strong>

                                        <div class="d-flex align-items-center">
                                            <span class="rounded-circle bg-secondary d-inline-block me-2" style="width:14px; height:14px;"></span>
                                            <span>0-7 hari</span>
                                        </div>

                                        <div class="d-flex align-items-center">
                                            <span class="rounded-circle bg-warning d-inline-block me-2" style="width:14px; height:14px;"></span>
                                            <span>≥ 7 hari</span>
                                        </div>

                                        <div class="d-flex align-items-center">
                                            <span class="rounded-circle bg-danger d-inline-block me-2" style="width:14px; height:14px;"></span>
                                            <span>≥ 14 hari</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <br />
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Bil</th>
                                                        <th>No Rujukan</th>
                                                        <th>Tarikh Mohon</th>
                                                        <th>Tarikh & Masa Kemaskini </th>
                                                        <th>Status </th>
                                                        <th style="width:1%;">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($application as $a)
                                                        @php
                                                            $days = now()->diffInDays($a->updated_at);
                                                            if ($days >= 14) {
                                                                $color = 'bg-danger';
                                                            } elseif ($days >= 7) {
                                                                $color = 'bg-warning';
                                                            } else {
                                                                $color = 'bg-secondary';
                                                            }
                                                        @endphp

                                                        <tr class="align-middle">
                                                            <td class="text-nowrap align-middle">
                                                                <span class="me-1 align-middle">{{ $loop->iteration }}</span>
                                                                <span class="rounded-circle {{ $color }}" 
                                                                    style="display:inline-block; width:14px; height:14px; vertical-align:middle;"></span>
                                                            </td>

                                                            <td class="align-middle"> {{$a->ref_no}}</td>
                                                            <td class="align-middle">{{ $a->created_at->format('d/m/Y') }}</td>
                                                            <td class="align-middle">{{ $a->updated_at->format('d/m/Y H:i') }}</td>
                                                            <td class="align-middle">
                                                                <span class=" btn btn-sm {{ $color }} px-3 py-1">
                                                                    {{ $a->status?->name ?? '-' }}
                                                                </span>
                                                            </td>
                                                            <td class="align-middle text-nowrap">
                                                                <a href="{{$a->url}}" title="Kemaskini" class="btn btn-warning btn-s">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr class="text-center">
                                                            <td colspan="10">{{ __('app.no_record_found') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            {!! $application->appends(\Request::except('page'))->render() !!}
                                        </div>
                                    </div>
                                    @if (!$application->isEmpty())
                                        <div class="col-md-4">
                                            <span class="float-md-right">
                                                {{ __('app.table_info', [ 'first' => $application->firstItem(), 'last' => $application->lastItem(), 'total' => $application->total() ]) }}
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
	<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
	<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script type="text/javascript">	    

		$(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

    </script>
@endpush