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
                                <div class="card-tools">  
                                </div>
                            </div>
                            <div class="card-body">
                            

                                <div class="d-flex justify-content-end mb-3">
                                    <a href="{{ route('vessel.license.used.list')}}">
                                        <button type="button" class="btn btn-primary" >
                                            Permohonan Baharu
                                        </button>
                                    </a>
                                </div>

                                <br />
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Bil</th>
                                                        <th>No Vesel</th>
                                                        <th>No Rujukan</th>
                                                        <th>Zon</th>
                                                        <th>Tarikh Mula</th>
                                                        <th>Tarikh Tamat</th>
                                                        <th>Tarikh Mohon</th>
                                                        <th>Tarikh & Masa Kemaskini </th>
                                                        <th>Status </th>
                                                        <th style="width:1%;">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($used as $a)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$a->vessel->vessel_no}}</td>
                                                            <td>{{$a->ref_no}}</td>
                                                            <td>{{$a->vessel->zon}}</td>
                                                            <td>{{ $a->vessel->start_date->format('d/m/Y')}}</td>
                                                            <td>{{ $a->vessel->end_date->format('d/m/Y')}}</td>
                                                            <td>{{ $a->created_at->format('d/m/Y') }}</td>
                                                            <td>{{ $a->updated_at->format('d/m/Y H:i') }}</td>
                                                            <td>
                                                                {{ $a->status?->name_ms ?? '-' }}
                                                            </td>
                                                            <td class="text-nowrap">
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
                                            {!! $used->appends(\Request::except('page'))->render() !!}
                                        </div>
                                    </div>
                                    @if (!$used->isEmpty())
                                        <div class="col-md-4">
                                            <span class="float-md-right">
                                                {{ __('app.table_info', [ 'first' => $used->firstItem(), 'last' => $used->lastItem(), 'total' => $used->total() ]) }}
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