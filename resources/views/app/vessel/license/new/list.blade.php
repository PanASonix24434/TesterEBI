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
                                <h3 class="card-title">Pilih Vesel Induk Untuk Permohonan Ini</h3>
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
                                                        <th class="text-sm-center text-wrap"><b>Bil.</b></th>
                                                        <th class="text-sm-center text-wrap"><b>No Pendaftaran Vesel</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Negeri</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Daerah</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Pengkalan</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Zon</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Bil. Vesel MPPI</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Tarikh Mula Lesen</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Tarikh Tamat Lesen</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Status Vesel</b></th>
                                                        <th class="text-sm-center text-wrap"><b>Tindakan</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if($form?->count() == 0)
                                                        <tr>
                                                            <td colspan="11" class="text-center">Tiada data wujud.</td>
                                                        </tr>
                                                    @else
                                                        @foreach($form as $f)
                                                            <tr>
                                                                <td class="text-sm-center">{{ ($form->currentPage() - 1) * $form->perPage() + $loop->iteration }}</td>
                                                                <td class="">{{ strtoupper($f->vessel_no) }}</td>
                                                                <td class="text-sm-center">{{ strtoupper($f?->entity?->state?->name) ?? "-" }}</td>
                                                                <td class="text-sm-center">{{strtoupper($f?->district?->name) ?? "-"}}</td>
                                                                <td class="text-sm-center">{{strtoupper($f?->pengkalan?->name) ?? "-"}}</td>
                                                                <td class="text-sm-center">{{ strtoupper($f->zone) ?? "-" }}</td>
                                                                <td class="text-sm-center">{{ $f->total_app . '/' . $f->max}}</td>
                                                                <td class="text-sm-center text-nowrap">{{ strtoupper($f->start_date->format('d-m-Y')) }}</td>
                                                                <td class="text-sm-center text-nowrap">{{ strtoupper($f->end_date->format('d-m-Y')) }}</td>
                                                                <td class="text-sm-center">
                                                                    <span class="badge bg-{{ $f->is_active == '1' ? 'success' : 'danger' }}">
                                                                        {{ $f->is_active == '1' ? 'AKTIF' : 'TIDAK AKTIF' }}
                                                                    </span>
                                                                </td>
                                                                <td class="text-sm-center">
                                                                    @if($f->total_app < $f->max)
                                                                        <a href="{{ $f->url}}">
                                                                            <i class="fa fa-edit" title="Kemas Kini"></i>
                                                                        </a>
                                                                    @else
                                                                        <span class="badge bg-danger">
                                                                            Kuota Penuh
                                                                        </span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                
                                                </tbody>
                                            </table>
                                            <div class="d-flex justify-content-end">
                                                {!! $form?->withQueryString()->links() !!}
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