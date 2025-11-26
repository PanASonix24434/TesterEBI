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
                                            Senarai Permohonan Untuk Semakan
                                            <div class="col-12">
                                                <div class="w-100 d-flex align-items-center flex-wrap gap-3 justify-content-start text-start" style="justify-content: flex-start !important; text-align: left !important; width: fit-content;">
                                                    <strong>Petunjuk:</strong>

                                                    <div class="d-flex align-items-center">
                                                        <span class="rounded-circle bg-secondary d-inline-block me-2" style="width:14px; height:14px;"></span>
                                                        <span>0-4 hari</span>
                                                    </div>

                                                    <div class="d-flex align-items-center">
                                                        <span class="rounded-circle bg-warning d-inline-block me-2" style="width:14px; height:14px;"></span>
                                                        <span>≥ 5 hari</span>
                                                    </div>

                                                    <div class="d-flex align-items-center">
                                                        <span class="rounded-circle bg-danger d-inline-block me-2" style="width:14px; height:14px;"></span>
                                                        <span>≥ 10 hari</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped" id="permohonan-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 50px;">Bil.</th>
                                                            <th>No Rujukan</th>
                                                            <th>Nama Pemohonan</th>
                                                            <th>No. Pendaftaran Vesel</th>
                                                            <th>Negeri</th>
                                                            <th>Daerah</th>
                                                            <th>Tarikh & Masa Kemaskini</th>
                                                            <th>Status</th>
                                                            <th style="width: 100px;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($form as $index => $item)
                                                            @php
                                                                $days = now()->diffInDays($item->updated_at);
                                                                if ($days >= 10) {
                                                                    $color = 'bg-danger';
                                                                } elseif ($days >= 5) {
                                                                    $color = 'bg-warning';
                                                                } else {
                                                                    $color = 'bg-secondary';
                                                                }
                                                            @endphp
                                                            <tr>
                                                                <td class="text-nowrap">
                                                                    {{ $index + 1 }}.
                                                                    <span class="rounded-circle {{ $color }}" 
                                                                        style="display:inline-block; width:14px; height:14px; vertical-align:middle;"></span>
                                                                </td>
                                                                <td>{{ $item->ref_no}}</td>
                                                                <td>{{ 'Permohonan Perolehan Vesel MPPI (Bina Baru)' }}</td>
                                                                <td>{{$item->vessel->vessel_no}}</td>
                                                                <td>{{$item->state->name}}</td>
                                                                <td>{{$item->district->name}}</td>
                                                                <td>{{$item->updated_at->format('d/m/Y H:i')}}</td>
                                                                <td>
                                                                    <span class="badge {{$color}}">Menunggu Semakan</span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <a href="{{ $item->url }}" class="text-primary" title="Edit Semakan" target="_blank">
                                                                        <i class="fas fa-file-pdf"></i>
                                                                    </a>
                                                                </td>
                                                                
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="9" class="text-center">Tiada Permohonan Baru</td>
                                                            </tr>
                                                        @endforelse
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