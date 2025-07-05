<!DOCTYPE html>
<html lang="en"  data-layout=horizontal>

<head>
  <!-- Required meta tags -->
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="author" content="Codescandy" />

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());

	gtag('config', 'G-M8S4MT3EYG');
</script>

<!-- Favicon icon-->
<link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon/favicon.ico" />

<!-- Color modes -->
<script src="{{ asset('assets/js/vendors/color-modes.js') }}"></script>

<!-- Libs CSS -->
<link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

<!-- Theme CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

  <title>Sistem e-Lesen 2.0</title>
</head>

<body>
  <main id="main-wrapper" class="main-wrapper">


      <div class="header">
	<!-- navbar -->
	<div class="navbar-custom navbar navbar-expand-lg">
		<div class="container-fluid px-0">
			<a class="navbar-brand d-block d-md-none" href="#">
				<img src="{{ asset('images/dof_logo.jpg') }}" height="70" width="140" alt="Image" />
			</a>

			<!--<a class="navbar-brand d-block d-md-none" href="#">
				<img src="{{ asset('assets/images/brand/logo/logo1.png') }}" height="70" width="140" alt="Image" />
			</a>-->

			<!--Navbar nav -->
			<ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
				<li>
					<div class="dropdown">
						<button class="btn btn-ghost btn-icon rounded-circle" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
							<i class="bi theme-icon-active"></i>
							<span class="visually-hidden bs-theme-text">Toggle theme</span>
						</button>
						<ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bs-theme-text">
							<li>
								<button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
									<i class="bi theme-icon bi-sun-fill"></i>
									<span class="ms-2">Light</span>
								</button>
							</li>
							<li>
								<button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
									<i class="bi theme-icon bi-moon-stars-fill"></i>
									<span class="ms-2">Dark</span>
								</button>
							</li>
							<li>
								<button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
									<i class="bi theme-icon bi-circle-half"></i>
									<span class="ms-2">Auto</span>
								</button>
							</li>
						</ul>
					</div>
				</li>

			</ul>
		</div>
	</div>
</div>

 <!-- navbar horizontal -->
 <!-- navbar -->
<div class="navbar-horizontal nav-dashboard">
	<div class="container-fluid">
		<nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0 py-lg-2">

			<!-- Collapse -->
			<div class="collapse navbar-collapse px-6 px-lg-0" id="navbar-default">
				<ul class="navbar-nav">
                    <li class="nav-item dropdown">
						<a class="nav-link" href="{{ route('register') }}" id="navbarDashboard" aria-haspopup="true" aria-expanded="false" data-bs-display="static"><b>Daftar Pengguna</b></a>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link" href="{{ route('login') }}" id="navbarDashboard" aria-haspopup="true" aria-expanded="false" data-bs-display="static"><b>Log Masuk</b></a>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link" href="{{ route('complaint.create') }}" id="navbarDashboard" aria-haspopup="true" aria-expanded="false" data-bs-display="static"><b>Aduan</b></a>
					</li>

				</ul>
			</div>
		</nav>
	</div>
</div>


    <div id="app-content">
      <div class="app-content-area pt-0 ">
        <div class="bg-primary pt-12 pb-21 "></div>
        <div class="container-fluid mt-n22 ">

            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card h-100 card-lift">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- heading -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h4 class="mb-0">Jumlah Nelayan Berdaftar</h4>
                                </div>
                                <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
                                    <i  data-feather="list" height="20" width="20"></i>
                                </div>
                            </div>
                            <!-- project number -->
                            <div class="lh-1">
                                <h1 class=" mb-1 fw-bold">108,491</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card h-100 card-lift">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- heading -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h4 class="mb-0">Jumlah Vesel Aktif</h4>
                                </div>
                                <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
              						<i  data-feather="list" height="20" width="20"></i>
                                </div>
                            </div>
                            <!-- project number -->
                            <div class="lh-1">
                                <h1 class="  mb-1 fw-bold">49,368</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card h-100 card-lift">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- heading -->
                            <div class="d-flex justify-content-between align-items-center
            mb-3">
                                <div>
                                    <h4 class="mb-0">Jumlah Pengguna Hari Ini</h4>
                                </div>
                                <div class="icon-shape icon-md bg-primary-soft text-primary
              rounded-2">
              <i  data-feather="users" height="20" width="20"></i>
                                </div>
                            </div>
                            <!-- project number -->
                            <div class="lh-1">
                                <h1 class="  mb-1 fw-bold">12</h1>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card h-100 card-lift">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- heading -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h4 class="mb-0">Senarai Pejabat Perikanan</h4>
                                </div>
                                <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
              					<i  data-feather="users" height="20" width="20"></i>
                                </div>
                            </div>
                            <!-- project number -->
                            <div class="lh-1">
                                <h1 class="  mb-1 fw-bold">76</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- row  -->
            
            <div class="row ">

<!-- card  -->
<div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-5 mb-xl-0">
<div class="card h-100">
<!-- card header  -->
<div class="card-header d-flex justify-content-between align-items-center bg-primary">
    <h4 class="mb-0" style="color:white;">Pengumuman </h4>
</div>
<!-- table  -->
<div class="card-body">
    <div class="table-responsive table-card">

        @php
            $modaltext1 = "";
            $modaltextTitle1 = "";
            $modaltext2 = "";
            $modaltextTitle2 = "";
            $modaltext3 = "";
            $modaltextTitle3 = "";
            $modaltext4 = "";
            $modaltextTitle4 = "";
            $modaltext5 = "";
            $modaltextTitle5 = "";
            $modaltext6 = "";
            $modaltextTitle6 = "";
            $modaltext7 = "";
            $modaltextTitle7 = "";
        @endphp

        <table class="table text-nowrap mb-0 table-centered table-hover">
            <thead class="table-light">
                <tr >
                    <th><b>Tajuk</b></th>
                    <th><b>Lampiran</b></th>
                    <th><b>Tarikh Dipaparkan</b></th>
                    <th></th>

                </tr>
            </thead>
            <!--<tbody>
                <tr>
                    <td>
						Test...
                    </td>
                    <td>10/11/2024</td>
                    <td>
                        <span class="badge badge-danger-soft">Baru</span>
                    </td>
                </tr>    
            </tbody>-->
            <tbody>
                @if ($annTextsCount > 0)
                  
                  @php
                  $num = 0;
                  @endphp

                  @foreach ($annTexts as $a)

                    @php
                    $num = $num + 1;
                    @endphp

                  <tr>

                    <!-- Pengumuman 1 -->
                    @if ($num == 1)
                        @php
                          $modaltext1 = $a->description;
                          $modaltextTitle1 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-1">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 2 -->
                    @if ($num == 2)
                        @php
                          $modaltext2 = $a->description;
                          $modaltextTitle2 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-2">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 3 -->
                    @if ($num == 3)
                        @php
                          $modaltext3 = $a->description;
                          $modaltextTitle3 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-3">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 4 -->
                    @if ($num == 4)
                        @php
                          $modaltext4 = $a->description;
                          $modaltextTitle4 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-1">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 5 -->
                    @if ($num == 5)
                        @php
                          $modaltext5 = $a->description;
                          $modaltextTitle5 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-5">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 6 -->
                    @if ($num == 6)
                        @php
                          $modaltext6 = $a->description;
                          $modaltextTitle6 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-6">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                    <!-- Pengumuman 7 -->
                    @if ($num == 7)
                        @php
                          $modaltext7 = $a->description;
                          $modaltextTitle7 = $a->title;
                        @endphp

                        <td style="width: 100%;">
                            <a  data-bs-toggle="modal" data-bs-target="#announcement-modal-7">
                                <u style="color:blue;">{{ $a->title }}</u>
                            </a>
                        </td>
                        @if ($a->file_name)
                        <td>
                            <a href="{{ route('pengumuman.downloadDoc', $a->id) }}">{{ $a->file_name }}</a>
                        </td>
                        @else
                        <td>
                        </td>
                        @endif
                        <td style="width: 100%;">
                            {{ Carbon\Carbon::createFromFormat('Y-m-d', $a->start_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-danger-soft">Baru</span>
                        </td>  
                    @endif

                  </tr>
                  @endforeach
                @else
                  <tr>
                    <td style="width: 100%;">Tiada Pengumuman.</td>
                  </tr>
                @endif
            </tbody>

        </table>
    </div>
</div>
</div>
</div>
                <!-- card  -->
                <div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-5 mb-xl-0">
                    <div class="card h-100">
                        <!-- card header  -->
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Informasi </h4>
                        </div>
                        <!-- table  -->
                        <div class="card-body" >
                            <div class="table-responsive table-card" data-simplebar="" style="max-height: 380px; margin-left:10px; margin-right:10px; margin-top:10px;">
                                <p class="card-text" style="text-align: justify;">Sistem e-Lesen 2.0 adalah versi terkini yang memudahkan pengurusan lesen vesel dan peralatan menangkap ikan. Sistem ini menawarkan maklumat lengkap pelesenan dan membolehkan pemohon menguruskan keseluruhan proses pelesenan secara atas talian.</p>
              					<p style="text-align: justify;">Dengan kecekapan yang lebih baik dan kemudahan penggunaan yang dipertingkatkan, e-Lesen 2.0 membantu memperkukuh pengurusan sumber perikanan negara serta menyokong usaha pemeliharaan laut yang mampan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal 1 -->
    <div id="announcement-modal-1" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <!--<p style="font-size:18px;">Tajuk</p>-->
                    <h3 class="modal-title">{{ $modaltextTitle1 }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center" style="font-size:18px;">
                    <br/>
                    <p>{{ $modaltext1 }}</p>
                    <hr>
                </div>
                <br/>
            </div>
        </div>
    </div>

    <!-- Modal 2 -->
    <div id="announcement-modal-2" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <!--<p style="font-size:18px;">Tajuk</p>-->
                    <h3 class="modal-title">{{ $modaltextTitle2 }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center" style="font-size:18px;">
                    <br/>
                    <p>{{ $modaltext2 }}</p>
                    <hr>
                </div>
                <br/>
            </div>
        </div>
    </div>

    <!-- Modal 3 -->
    <div id="announcement-modal-3" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <!--<p style="font-size:18px;">Tajuk</p>-->
                    <h3 class="modal-title">{{ $modaltextTitle3 }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center" style="font-size:18px;">
                    <br/>
                    <p>{{ $modaltext3 }}</p>
                    <hr>
                </div>
                <br/>
            </div>
        </div>
    </div>

    <!-- Modal 4 -->
    <div id="announcement-modal-4" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <!--<p style="font-size:18px;">Tajuk</p>-->
                    <h3 class="modal-title">{{ $modaltextTitle4 }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center" style="font-size:18px;">
                    <br/>
                    <p>{{ $modaltext4 }}</p>
                    <hr>
                </div>
                <br/>
            </div>
        </div>
    </div>
    
    <!-- Modal 5 -->
    <div id="announcement-modal-5" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <!--<p style="font-size:18px;">Tajuk</p>-->
                    <h3 class="modal-title">{{ $modaltextTitle5 }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center" style="font-size:18px;">
                    <br/>
                    <p>{{ $modaltext5 }}</p>
                    <hr>
                </div>
                <br/>
            </div>
        </div>
    </div>

  </main>
  <!-- Scripts -->


  <!-- Libs JS -->

  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/libs/feather-icons/dist/feather.min.js') }}"></script>
  <script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
  
  <!-- Theme JS -->
  <script src="{{ asset('assets/js/theme.min.js') }}"></script>

  <script src="{{ asset('assets/libs/jsvectormap/dist/js/jsvectormap.min.js') }}"></script>
  <script src="{{ asset('assets/libs/jsvectormap/dist/maps/world.js') }}"></script>
  <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>



</body>

</html>