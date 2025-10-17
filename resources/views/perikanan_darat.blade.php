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
                
				<div class="col-md-6">
					
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
							<label class="col-form-label" style="font-size:14px"><b>PERMOHONAN PELESENAN</b></label>
									
							<ul>
								<li><a href="#">Permohonan Pelesenan Baharu</a></li>
								<li><a href="#">Permohonan Pembaharuan Lesen Tahunan</a></li>
								<li><a href="#">Permohonan Pindah Pangkalan</a></li>
								<li><a href="#">Permohonan Tukar Peralatan</a></li>
								<li><a href="#">Permohonan Tukar Enjin</a></li>
								<li><a href="#">Permohonan Ganti Kulit</a></li>
								<li><a href="#">Permohonan Pembaharuan Lesen Lebih 1 Tahun</a></li>
								<li><a href="#">Permohonan Kad Pendaftaran</a></li>
								<li><a href="#">Permohonan Pembaharuan Kad Pendaftaran</a></li>
							</ul>								

						</div>	
					</div>
					
				</div>
				<div class="col-md-6">
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
									
							<label class="col-form-label" style="font-size:14px"><b>ELAUN SARA HIDUP</b></label>
									
							<ul>
								<li><a href="#">Permohonan Elaun Sara Hidup</a></li>
								<li><a href="#">Permohonan Pembaharuan Elaun Sara Hidup</a></li>
								<li><a href="#">Permohonan Pembayaran Elaun Sara Hidup</a></li>
								<li><a href="#">Permohonan Lucut Hak</a></li>
							</ul>
							
							<label class="col-form-label" style="font-size:14px; margin-top:5px;"><b>PENGISYTIHARAN PENDARATAN</b></label>
									
							<ul>
								<li><a href="#">Pengisytiharan Pendaratan</a></li>
							</ul>

						</div><br/>
					</div>
				</div>				
	
            </div>
            <!-- Tabs -->
			<br/><br/><br/><br/><br/><br/><br/><br/>
			
      
      </div>
    
  </div>

  </div>
</div>

@endsection
