@extends('layouts.app')

<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

@push('styles')
    <style type="text/css">
        .div-1 {
            background-color: #40E0D0;
        }

        .div-red {
            background-color: red;
        }
    </style>
@endpush

@section('content')

<!-- Page content -->
<div id="app-content">
  <!-- Container fluid -->
  <div class="app-content-area">

    <div class="row align-items-center">
      <div class="col-xl-12 col-lg-12 col-md-12 col-12">
        <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5" style="background-color: #cce6ff;">

          <!-- nav -->
          <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('dashboard') }}">Utama</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pelesenan') }}">Pelesenan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="#">Manual Pengguna</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Pekeliling</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

      <div class="container-fluid bg-primary">
      	<br/>
    
        <div class="row ">
                <div class="col-xl-12 col-12 mb-5">
                    <!-- card  -->
                    <div class="card">
                        <!-- card header  -->
                        <div class="card-header bg-success">
                            <h4 class="mb-0" style="color:white;">Senarai Manual Pengguna</h4>
                        </div>
                        <!-- table  -->
                        <div class="card-body">
                        <div class="table-responsive table-card">
                            <table class="table text-nowrap mb-0 table-centered table-hover" >
                                <thead class="table-light">
                                    <tr >
                                        <th>Bil.</th>
                                        <th>Nama Modul</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr >
                                        <td>
                                            1.
                                        </td>
                                        <td>Perolehan Vesel C2</td>
                                        <td>
											<button type="button" class="btn btn-primary btn-sm">
												<i class="fas fa-file-pdf"></i>
											</button>
											<button type="button" class="btn btn-success btn-sm">
												<i class="fas fa-video"></i>
											</button>&nbsp;
										</td>
                                        
                                    </tr>
									<tr >
                                        <td>
                                            2.
                                        </td>
                                        <td>Perolehan Vesel C3</td>
                                        <td>
											<button type="button" class="btn btn-primary btn-sm">
												<i class="fas fa-file-pdf"></i>
											</button>
											<button type="button" class="btn btn-success btn-sm">
												<i class="fas fa-video"></i>
											</button>&nbsp;
										</td>
                                        
                                    </tr>
									<tr >
                                        <td>
                                            3.
                                        </td>
                                        <td>Pendaftaran Vesel C2</td>
                                        <td>
											<button type="button" class="btn btn-primary btn-sm">
												<i class="fas fa-file-pdf"></i>
											</button>
											<button type="button" class="btn btn-success btn-sm">
												<i class="fas fa-video"></i>
											</button>&nbsp;
										</td>
                                        
                                    </tr>
									<tr >
                                        <td>
                                            4.
                                        </td>
                                        <td>Pendaftaran Vesel C3</td>
                                        <td>
											<button type="button" class="btn btn-primary btn-sm">
												<i class="fas fa-file-pdf"></i>
											</button>
											<button type="button" class="btn btn-success btn-sm">
												<i class="fas fa-video"></i>
											</button>&nbsp;
										</td>
                                        
                                    </tr>
                                    

                                </tbody>
                            </table>
                        </div><br/><br/><br/>
                    </div>

                    </div>

                </div>
                
            </div><br/><br/><br/><br/><br/><br/><br/>
            <!-- row  -->
      
      </div>
    
  </div>

  </div>
</div>

@endsection
