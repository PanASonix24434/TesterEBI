@extends('layouts.app')
@include('layouts.page_title')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">

@endpush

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
                            <h3 class="card-title">KAWASAN PENSAMPELAN</h3>
                        </div>
                        <div class="card-body">
                            

                            <div class="d-flex justify-content-end mb-3">
                                <button type="button" class="btn btn-primary" id="btnTambahKawasan">
                                    Tambah Kawasan Sampel
                                </button>
                            </div>

                            <br />
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            @if (!$form->isEmpty())
                                                <thead>
                                                    <tr>
                                                        <th>Bil</th>
                                                        <th>Reference No</th>
                                                        <th>@sortablelink('applicant_name', __('app.applicant_name'))</th>
                                                        <th>@sortablelink('icno', __('app.icno'))</th>
                                                        <th>Tarikh Mohon</th>
                                                        <th>@sortablelink('status', __('app.status'))</th>
                                                        <th style="width:1%;">Tindakan</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($form as $a)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$a->reference}}</td>
                                                            <td>{{ strtoupper($a->user?->name ?? '-') }}</td>
                                                            <td>{{ $a->user?->username ?? '-' }}</td>
                                                            <td>{{ $a->created_at->format('d/m/Y') ?? '-' }}</td>
                                                            <td>{{ $a->status?->name_ms ?? '-' }}</td>
                                                            <td class="text-nowrap">
                                                                <a href="{{$a->url}}" title="{{$a->title}}" class="btn btn-primary btn-xs">
                                                                    <i class="{{$a->class}}"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>

                                            @else
                                                <thead>
                                                     <tr>
                                                        <th style="width:1%;"></th>
                                                        <th>@sortablelink('applicant_name', __('app.applicant_name'))</th>
                                                        <th>@sortablelink('icno', __('app.icno'))</th>
                                                        <th>Mobile Phone No</th>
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
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>

    <script type="text/javascript">

		$(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('btnTambahKawasan').addEventListener('click', function () {
                window.location.href = "{{ route('fa.samplearea.open') }}";
            });
        });


        function showAlert(type, message, title = "", callback = null) {
            let options = {
                icon: type, // "success", "error", "warning", "info", "question"
                title: title || (type === "warning" ? "Are you sure?" : ""),
                text: message,
            };

            Swal.fire(options).then((result) => {
                if (callback && result.isConfirmed) {
                    callback();
                }
            });
        }
    </script>
@endpush
