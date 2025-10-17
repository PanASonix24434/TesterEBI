@extends('layouts.app')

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
              <a class="nav-link active" href="#">Pelesenan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('manual_pengguna') }}">Manual Pengguna</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pekeliling') }}">Pekeliling</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

      <div class="container-fluid bg-primary">
      <br/>
    
        <div class="row">
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('profile_list') }}">
										<img src="{{ asset('images/profil_pengguna.PNG') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">PROFIL</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('perikanan_marin') }}">
										<img src="{{ asset('images/profil_vesel.PNG') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">PERIKANAN MARIN</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('skl_list') }}">
										<img src="{{ asset('images/skl.png') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">SISTEM KULTUR LAUT</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('kerang_list') }}">
										<img src="{{ asset('images/kerang.PNG') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">KERANG-KERANGAN</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('perikanan_darat') }}">
										<img src="{{ asset('images/nelayandarat.png') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">PERIKANAN DARAT</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('laporan') }}">
										<img src="{{ asset('images/laporan.PNG') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">LAPORAN</h4>
							</div>
						</div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
              <!-- card -->
              <div class="card card-lift">
							<!-- card body -->
							<div class="card-body">
								<!-- heading -->
								<div class="text-center">
									<a href="{{ route('pentadbir') }}">
										<img src="{{ asset('images/pentadbir.PNG') }}" alt="Image" height="80px" width="80px">
									</a>									
								</div>
								<h4 style="vertical-align: middle;" class="text-center">PENTADBIR</h4>
							</div>
						</div>
          </div>
            
        </div>
        <br/><br/><br/><br/><br/><br/><br/><br/>
      
      </div>
    
  </div>

  </div>
</div>

@endsection
