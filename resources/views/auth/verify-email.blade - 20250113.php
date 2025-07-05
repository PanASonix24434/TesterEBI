<!DOCTYPE html>
<html lang="en">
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

	</head>

	<body>
        {{-- <form id="logout-form" method="POST" action="{{ route('logout2') }}" style="display: none;">
            @csrf
        </form> --}}
		<!-- container -->
		<main class="container d-flex flex-column">
			<div class="row align-items-center justify-content-center g-0 min-vh-100">
				<div class="col-12 col-md-8 col-lg-6 col-xxl-4 py-8 py-xl-0">
					<div class="position-absolute end-0 top-0 p-8">
					</div>
					<!-- Card -->
					<div class="card smooth-shadow-md">
						<!-- Card body -->
						<div class="card-body p-6">
							
                            <div class="mb-6 text-center">
                                <img src="{{ asset('images/jata.png') }}" alt="Jata" height="70" width="110">&nbsp;&nbsp;
                                <img src="{{ asset('images/dof_logo.jpg') }}" alt="DOF Logo" height="70" width="110">
							</div>

                            <!-- Success alert -->
							<div class="alert alert-success d-flex align-items-center alert-dismissible" role="alert">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16">
								<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
								</svg>
								<div>
									Pendaftaran Pengguna Berjaya !! Sila semak emel untuk membuat verifikasi pengguna.<br/>
									Sekiranya tidak menerima emel verifikasi pengguna, sila klik butang Hantar Semula Verifikasi Emel.
								</div>
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>

							<div>
								<form class="d-inline" method="POST" action="{{ route('verification.send') }}">
									@csrf
									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Hantar Semula Verifikasi Emel</button>
									</div>
								</form>
							</div><br/>

							<div>
								<!-- Form -->
								<form method="POST" action="{{ route('logout') }}">
									@csrf

									<!-- Button -->
									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Kembali</button>
									</div>

								</form>
                                
									{{-- <div class="d-md-flex justify-content-between mt-4">
										<div class="mb-2 mb-md-0">
											<a href="{{ route('register') }}" class="fs-5">Daftar Pengguna Baru</a><br/>
                                            <a href="{{ route('welcome') }}" class="fs-5">Laman Utama</a>
										</div>
										<div>
											<a href="{{ route('password.request') }}" class="text-inherit fs-5">Lupa Kata Laluan ?</a><br/>
                                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="me-2 icon-xxs dropdown-item-icon" data-feather="power"></i>
                                                Log Keluar
                                            </a>
										</div>
									</div>--}}
							</div>

						</div>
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

	</body>
</html>
