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
    
        <div class="row">
                
				<div class="col-md-6">
					
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
							<label class="col-form-label" style="font-size:14px"><b>KELULUSAN PEROLEHAN VESEL</b></label>
									
							<ul>
								<li><a href="#">Permohonan Perolehan Vesel C2</a></li>
								<li><a href="#">Permohonan Perolehan Vesel C3</a></li>
								<li><a href="#">Permohonan Perolehan Vesel MPPI</a></li>
								<li><a href="#">Permohonan Perolehan Vesel Angkut</a></li>
								<li><a href="#">Permohonan Lesen Sampan</a></li>
								<li><a href="#">Lain-Lain Permohonan Perolehan Vesel</a></li>
								<li><a href="#">Permohonan Lanjutan Tempoh Sah Kelulusan Perolehan</a></li>
							</ul>								
              <br/><br/>
						</div>	
					</div>
					
				</div>
				<div class="col-md-6">
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
									
							<label class="col-form-label" style="font-size:14px"><b>PENDAFTARAN PELESENAN VESEL</b></label>
									
							<ul>
                <li><a href="#">Permohonan Pendaftaran Vesel Zon A</a></li>
                <li><a href="#">Permohonan Pendaftaran Vesel Zon B</a></li>
                <li><a href="#">Permohonan Pendaftaran Vesel Zon C</a></li>
								<li><a href="#">Permohonan Pendaftaran Vesel Zon C2</a></li>
								<li><a href="#">Permohonan Pendaftaran Vesel Zon C3</a></li>
								<li><a href="#">Permohonan Pendaftaran Vesel MPPI</a></li>
								<li><a href="#">Permohonan Pendaftaran Vesel Angkut</a></li>
								<li><a href="#">Permohonan Pendaftaran Sampan</a></li>
                <li><a href="#">Permohonan Pendaftaran Vesel Khas</a></li>
							</ul>

						</div>	
					</div>
				</div>
				
				<div class="col-md-12">
					<br/>
				</div>
				
				<div class="col-md-6">
					
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
							<label class="col-form-label" style="font-size:14px"><b>AKTIVITI PELESENAN</b></label>
									
							<ul>
								<li><a href="#">Permohonan Pembaharuan Lesen Vesel</a></li>
								<li><a href="#">Permohonan Pembaharuan Lesen Sampan</a></li>
								<li><a href="#">Permohonan Pembaharuan Lesen Tamat Tempoh Lebih Daripada 1 Tahun</a></li>
								<li><a href="#">Permohonan Ganti Kulit</a></li>
								<li><a href="#">Permohonan Pembatalan Lesen Vesel</a></li>
								<li><a href="#">Permohonan Penggantian Lesen / Geran</a></li>
								<li><a href="#">Permohonan Tukar No. Pendaftaran Vesel</a></li>
								<li><a href="#">Permohonan Pembantu Taikong</a></li>
								<li><a href="#">Permohonan Tukar Tinplate</a></li>
								<li><a href="#">Laporan Vesel Tidak Beroperasi</a></li>
								<li><a href="#">Permohonan Lesen Pukat Tunda Musim Tengkujuh</a></li>
								<li><a href="#">Permohonan Pelupusan Vesel</a></li>
								<li><a href="#">Permohonan Geran Vesel</a></li>
								<li><a href="#">Permohonan Pindah Pangkalan Tetap</a></li>
								<li><a href="#">Permohonan Pindah Pangkalan Sementara</a></li>
								<li><a href="#">Permohonan Pangkalan Tambahan C3</a></li>
								<li><a href="{{ route('peralatan-tambahan.index') }}">Permohonan Lesen Peralatan Tambahan</a></li>
								<li><a href="#">Permohonan Ubahsuai Muatan Vesel</a></li>
								<li><a href="#">Permohonan Tukar Peralatan Utama</a></li>
								<li><a href="#">Permohonan Ganti Enjin Vesel</a></li>
							</ul>								

						</div>	
					</div>
					
				</div>
				<div class="col-md-6">
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
									
							<label class="col-form-label" style="font-size:14px"><b>KRU</b></label>
									
							<ul>
								<li><a href="#">Permohonan Pendaftaran Nelayan</a></li>
								<li><a href="#">Permohonan Pembaharuan Kad Pendaftaran Nelayan</a></li>
								<li><a href="#">Permohonan Gantian Kad Pendaftaran Nelayan</a></li>
								<li><a href="#">Permohonan Pembatalan Pendaftaran Nelayan</a></li>
								<li><a href="#">Permohonan Kebenaran Penggunaan Kru Bukan Warganegara</a></li>
								<li><a href="#">Permohonan Kelulusan Penggunaan Kru Bukan Warganegara</a></li>
								<li><a href="#">Permohonan Pembaharuan Penggunaan Kru Bukan Warganegara</a></li>
								<li><a href="#">Permohonan Pembatalan Penggunaan Kru Bukan Warganegara</a></li>
							</ul>

						</div><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
					</div>
				</div>
				
				<div class="col-md-12">
					<br/>
				</div>
				
				<div class="col-md-6">
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
									
							<label class="col-form-label" style="font-size:14px"><b>SIJIL LALUAN PELAYARAN</b></label>
									
							<ul>
								<li><a href="#">Permohonan Sijil Laluan Pelayaran Domestik</a></li>
								<li><a href="#">Permohonan Sijil Laluan Pelayaran Luar Negara</a></li>
							</ul>

						</div><br/><br/><br/>
					</div>
				</div>
				<div class="col-md-6">
					<!-- card  -->
					<div class="card">						
						<div class="card-body">
									
							<label class="col-form-label" style="font-size:14px"><b>MAKLUMAT SOKONGAN</b></label>
									
							<ul>
								<li><a href="#">Pengiraan Mata Kesalahan</a></li>
								<li><a href="#">Surat Tunjuk Sebab</a></li>
								<li><a href="#">Sijil PANTAS</a></li>
								<li><a href="#">Pengurusan Stok SSD</a></li>
								<li><a href="#">Status Stok Semasa</a></li>
							</ul>

						</div>
					</div>
				</div>				

            </div>
			
      
      </div>
    
  </div>

  </div>
</div>

@endsection
