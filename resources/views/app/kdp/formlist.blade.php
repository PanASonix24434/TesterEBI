@extends('layouts.app')
@include('layouts.page_title')

@section('content')
 <!-- Page Content -->
 <div id="app-content">

    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Senarai Permohonan</h3>
                            <div class="card-tools">  
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- <form method="GET" action="{{ url()->current() }}sql">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-form-label">
                                            Applicant Name :
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{request()->get('name')}}">                               																		
                                    </div>                           
                                </div>  
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-form-label">
                                            Applicant ICNo :
                                        </label>
                                        <input type="text" class="form-control" id="icno" name="icno" value="{{request()->get('icno')}}">																		
                                    </div>                           
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-12 text-left">                            
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> SEARCH</button>
                                </div>							
                            </div>
                            </form> --}}
                            <br /><br />
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped ">
                                            @if (!$form->isEmpty())
                                                <thead>
                                                    <tr> 
                                                        <th style="width:1%;">Bil</th>                                              
                                                        <th>@sortablelink('applicant_name', __('app.applicant_name'))</th>
                                                        <th>@sortablelink('icno', __('app.icno'))</th>
                                                        <th>Mobile Phone No</th>
                                                        <th>Jumlah Kuota Kerang</th>
                                                        <th>@sortablelink('status', __('app.status'))</th>
                                                        <th>Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($form as $a)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{ strtoupper($a->user->name) }}</td>
                                                            <td>{{ $a->user->username }}</td>
                                                            <td>{{ $a->user->mobile_contact_number }}</td>
                                                            <td>{{ number_format($a->calculateTotalShell()) }}</td>
                                                            <td>{{ $a->status->name_ms }}</td>
                                                            <td class="text-center">
                                                                <a href="{{ $a->url }}" class="text-primary" title="Edit Semakan">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <thead>
                                                    <tr>                                             
                                                        <th>@sortablelink('applicant_name', __('app.applicant_name'))</th>
                                                        <th>@sortablelink('icno', __('app.icno'))</th>
                                                        <th>Nombor Telefon</th>
                                                        <th>No Rujukan</th>
                                                        <th>Tindakan</th>
                                                        <th>@sortablelink('status', __('app.status'))</th>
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