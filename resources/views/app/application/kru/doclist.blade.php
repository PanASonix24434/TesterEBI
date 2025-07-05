@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <!-- Page header -->
                    <div class="mb-8">
                        <h3 class="mb-0">Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )</h3>
                    </div>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link" id="custom-content-form-tab" href="#custom-content-form" role="tab" aria-controls="custom-content-form" aria-selected="false">Maklumat Permohonan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-content-document-tab" data-toggle="pill" href="#" role="tab" aria-controls="custom-content-document" aria-selected="true">Maklumat Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-declaration-tab" href="#" role="tab" aria-controls="custom-content-declaration" aria-selected="false">Perakuan</a>
                </li>
            </ul>
            <br />
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Senarai Dokumen </h4>
                        </div>
                        <div class="card-body" >
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Page header -->
                                    <div class="mb-5">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-5 text-right">
                                        <a href="{{ route('application.krudocadd', $id) }}" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i> <span class="hidden-xs"> Tambah</span></a>
                                    </div>
                                </div>
                            </div><br/>
                            <div class="row">
                                <div class="col-md-12">
                                <div class="table-responsive table-card">
                                    <table class="table text-nowrap mb-0 table-centered table-hover">
                                    @if (!$docLists->isEmpty())
                                        <thead class="table-light">
                                            <tr>
                                                <th><b>Jenis Dokumen</b></th>
                                                <th><b>Penerangan Fail</b></th>
                                                <th><b>Nama Fail</b></th>
                                                <th><b>Tindakan</b></th>                                  
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($docLists as $a)
                                            <tr>
                                                <td>
                                                    {{ strtoupper($a->file_type) }}
                                                </td>
                                                <td>
                                                    {{ strtoupper($a->file_desc) }}
                                                </td>
                                                <td>
                                                    {{ $a->file_name }}
                                                </td>
                                                <td>
                                                    <a href="#">
														<i class="fa fa-download" title="Lihat"></i>
													</a>&nbsp;&nbsp;&nbsp;
                                                    <a href="#">
														<i class="fa fa-trash" title="Padam"></i>
													</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    @else
                                        <thead>
                                            <tr>
                                                <th><b>Penerangan Fail</b></th>
                                                <th><b>Nama Fail</b></th>
                                                <th><b>Tindakan</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="3" class="text-sm-center">{{ __('app.no_record_found') }}</td>
                                            </tr>
                                        </tbody>
                                    @endif
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-md-flex justify-content-between align-items-center">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    {!! $docLists->appends(Request::except('page'))->render() !!}
                                </div>
                            </div>
                            @if (!$docLists->isEmpty())
                                <div class="col-md-4">
                                    <span class="float-md-right">
                                        {{ __('app.table_info', [ 'first' => $docLists->firstItem(), 'last' => $docLists->lastItem(), 'total' => $docLists->total() ]) }}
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

@endsection

@push('scripts')
<script type="text/javascript">

        //Display message
        var msg = '{{ Session::get('alert') }}';
        var exist = '{{ Session::has('alert') }}';
        if(exist){
            alert(msg);
        }

</script>   
@endpush
