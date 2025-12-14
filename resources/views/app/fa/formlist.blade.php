@extends('layouts.app')
@include('layouts.page_title')
@push('styles')
    @include('inc.datatables_css')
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
                        {{-- <div class="card-header">
                            <h3 class="card-title">@yield('page_title')</h3>
                            <div class="card-tools">  
                            </div>
                        </div> --}}
                        <div class="card-body">                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="card card-primary">
                                        <div class="card-header text-white fw-bold" style="background-color: #432889; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                                            Senarai Permohonan Kuota Kerang 
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped" id="permohonan-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 50px;">Bil.</th>
                                                            <th>Tarikh Permohonan</th>
                                                            <th>Nama Pemohon</th>
                                                            <th>Jenis Permohonan</th>
                                                            <th>Status Semakan</th>

                                                            <th style="width: 100px;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($form as $index => $item)
                                                            <tr>
                                                                <td>{{ $index + 1 }}.</td>
                                                                <td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}</td>
                                                                <td>{{ $item->user->name ?? '-' }}</td>
                                                                <td>Permohonan Kuota Kerang</td>
                                                                <td>
                                                                    <span class="badge bg-secondary">Belum Disemak</span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <a href="{{ $item->url }}" class="text-primary" title="Edit Semakan">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <div class="d-flex justify-content-end">
                                                    {!! $form->withQueryString()->links() !!}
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