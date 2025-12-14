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
              <a class="nav-link active" href="{{ route('pelesenan') }}">Pelesenan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Manual Pengguna</a>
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
    
			  <!-- Tabs -->
        <div class="row">
                
				<div class="col-md-12">
					
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
							<div class="text-center">
								<label class="col-form-label" style="font-size:14px"><b>SISTEM KULTUR LAUT</b></label>
							</div>
							
							<div class="row">
								<div class="col-md-6">
									<ul>
										<li><a href="#">Permohonan Perolehan Vesel SKL</a></li>
										<li><a href="#">Permohonan Pendaftaran Vesel SKL</a></li>
										<li><a href="#">Permohonan Pembaharuan Lesen Vesel SKL</a></li>
										<li><a href="#">Permohonan Pembaharuan Lesen Tamat Tempoh Lebih Daripada 1 Tahun</a></li>
										<li><a href="#">Permohonan Ganti Kulit</a></li>
									</ul>
								</div>
								<div class="col-md-6">
									<ul>
										<li><a href="#">Permohonan Pembatalan Lesen Vesel SKL</a></li>
										<li><a href="#">Permohonan Penggantian Lesen / Geran</a></li>
										<li><a href="#">Permohonan Pelupusan Vesel</a></li>
										<li><a href="#">Permohonan Ubahsuai Muatan Vesel</a></li>
										<li><a href="#">Permohonan Ganti Enjin Vesel</a></li>
									</ul>
								</div>	
							</div>							

						</div>
					</div>
					<br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
					
				</div>				
	
            </div>
      
      </div>
    
  </div>

  </div>
</div>

@endsection
