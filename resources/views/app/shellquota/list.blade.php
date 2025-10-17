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
                        
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <!-- card -->
                                        <div class="card mb-4">
                                            <div class="card-header bg-primary">
                                                <h4 class="mb-0" style="color:white;">Permohonan Kuota Kerang </h4>
                                            </div>
                                            <div class="card-body" style="margin-left:30px;">
                                                <br/>
                                                <div class="table-responsive table-card">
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
                                                                    Permohonan Kuota Kerang
                                                                </td>
                                                                <td class="text-sm-center">
                                                                    @if(!is_null($form->first()))
                                                                        <a href="{{ $form->first()->url}}">
                                                                            <i class="fa fa-edit" title="Kemas Kini"></i>
                                                                        </a>
                                                                    @else
                                                                        <a href="{{ route('shellquota.form')}}">
                                                                            <i class="fa fa-plus-square" title="Mohon Kad Kuota Kerang"></i>
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <br/>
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
