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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Borang-Borang Permohonan</h3>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
								<h4 class="mb-0" style="color:white;">Permohonan Kad Pendaftaran Nelayan </h4>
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
													Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )
												</td>
												<td class="text-sm-center">
													<a href="{{ route('application.formkru') }}">
														<i class="fa fa-edit" title="Mohon Kad Pendaftaran Nelayan"></i>
													</a>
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

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

</script>   
@endpush
