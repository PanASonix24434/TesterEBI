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
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th class="text-sm-center"><b>Bil.</b></th>
                                                        <th class="text-sm-center"><b>Nama Permohonan</b></th>
                                                        <th class="text-sm-center"><b>Tindakan</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-sm-center">
                                                            1.
                                                        </td>
                                                        <td>
                                                            Permohonan Lesen Kerang Kultur
                                                        </td>
                                                        <td class="text-sm-center">
                                                           @if ($form->isNotEmpty())
        {{-- Show update link if form exists --}}
        <a href="{{ $form->first()->url }}">
            <i class="fa fa-edit" title="Kemas Kini"></i>
        </a>

        {{-- If license expired and no new application yet, show Mohon --}}
        @if($form->first()->is_expired && !$alreadyApplied)
            <a href="{{ route('culture.form') }}">
                <i class="fa fa-plus-square text-success" title="Mohon Semula"></i>
            </a>
        @endif
    @else
        {{-- No form yet, show Mohon --}}
        <a href="{{ route('culture.form') }}">
            <i class="fa fa-plus-square" title="Mohon Kad Kuota Kerang"></i>
        </a>
    @endif                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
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