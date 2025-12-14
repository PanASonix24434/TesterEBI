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
                                <h3 class="card-title">Borang Permohonan Lesen Semulajadi</h3>
                                <div class="card-tools">  
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped ">
                                                @if (!$form->isEmpty())
                                                    <thead>
                                                        <tr> 
                                                            <th>Bil</th>
                                                            <th>No Rujukan</th>
                                                            <th>@sortablelink('status', __('app.status'))</th>
                                                            <th>Tarikh Mohon</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                
                                                        @foreach ($form as $a)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{ strtoupper($a->reference) }}</td>
                                                                <td>{{ strtoupper($a->applications->first()?->status->name_ms ?? "Belum Mohon") }}</td>
                                                                <td>{{ strtoupper($a->applications->first()?->created_at->format('d-m-Y') ?? "Belum Mohon")}}</td>
                                                                <td>
                                                                    <a href="{{$a->url}}" title="{{$a->btn['title']}}" class="btn btn-primary btn-xs">
                                                                        <i class="{{$a->btn['class']}}"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                @else
                                                    <thead>
                                                        <tr>                                             
                                                            <th>No Rujukan</th>
                                                            <th>@sortablelink('status', __('app.status'))</th>
                                                            <th>Tarikh Mohon</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="text-center">
                                                            <td colspan="6">{{ __('app.no_record_found') }}</td>
                                                        </tr>
                                                    </tbody>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            {!! $form->appends(\Request::except('page'))->render() !!}
                                        </div>
                                    </div>
                                    @if (!$form->isEmpty())
                                        <div class="col-md-4">
                                            <span class="float-md-right">
                                                {{ __('app.table_info', [ 'first' => $form->firstItem(), 'last' => $form->lastItem(), 'total' => $form->total() ]) }}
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