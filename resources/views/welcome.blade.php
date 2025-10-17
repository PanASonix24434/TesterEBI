<!DOCTYPE html>
<html lang="en"  data-layout=horizontal>

<head>
  <!-- Required meta tags -->
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="author" content="Codescandy" />

    <!-- Favicon icon-->
    {{--<link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon/favicon.ico" />--}}

    <!-- Color modes -->
    <script src="{{ asset('assets/js/vendors/color-modes.js') }}"></script>

    <!-- Libs CSS -->
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

    <title>Sistem eLesen 2.0</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper {
            position: absolute;
            width: 100%;
            /* height: 120%; */
            height: 125%;
            top: 0;
            left: 0;
            z-index: -2;
        }

        .swiper-slide {
            background-size: cover;
            background-position: center;
        }

        .swiper .overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0,0,0,0.4);
            z-index: -1;
        }

    </style>

</head>

<body>
  <main id="main-wrapper" class="main-wrapper">


    <div class="header">
        <!-- navbar -->
        <div class="navbar-custom navbar navbar-expand-lg">
            <div class="container-fluid px-0">
                <a class="navbar-brand d-block d-md-none" href="{{ route('welcome') }}">
                    <img src="{{ asset('images/jata_login.jpg') }}" alt="Image" width="40%" />
                </a>

                <!--Navbar nav -->
                <ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
                    <li>
                        <a class="navbar-brand d-block d-md-none" href="https://www.dof.gov.my/soalan-lazim/faq-am/" target="_blank">
                            <img src="{{ asset('images/icon_soalanlazim2.png') }}" alt="Image" width="60px" height="50px" />
                        </a>
                    </li>
                    <li>
                        <a class="navbar-brand d-block d-md-none" href="{{ route('landing.ticket.create') }}">
                            <img src="{{ asset('images/icon_aduan2.png') }}" alt="Image" width="60px" height="50px" />
                        </a>
                    </li>
                    <li>
                        <a class="navbar-brand d-block d-md-none" href="https://www.dof.gov.my/hubungi-kami/lokasi/" target="_blank">
                            <img src="{{ asset('images/icon_hubungikami2.png') }}" alt="Image" width="60px" height="50px" />
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- navbar horizontal -->
    <!-- navbar -->
    {{--<div class="navbar-horizontal nav-dashboard">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0 py-lg-2">

            </nav>
        </div>
    </div>--}}

    <!-- Swiper Slider Background -->
    <div class="swiper">
        <div class="swiper-wrapper">
            @php
                $images = [
                    asset('images/bg_login.jpg'),
                    asset('images/bg_dof_2.jpeg'),
                    asset('images/bg_elesen3.jpg'),
                    //asset('images/fisherman copy blur.jpg'),
                ];
            @endphp

            @foreach ($images as $img)
                <div class="swiper-slide" style="background-image: url('{{ $img }}'); size: cover;">
                    <div class="overlay"></div>
                </div>
            @endforeach
        </div>
    </div>


    <div id="app-content">
      <div class="app-content-area pt-0 ">
        <div class="pt-12 pb-21 "></div>
        <div class="container-fluid mt-n22 ">

            <div class="row">

            </div>
            <!-- row  -->
            <div class="row ">
                <div class="col-xl-5 col-12 mb-5">
                    <!-- card  -->
                    <div class="card" style="background-color: rgba(77, 255, 255, 0.5);">
                        <!-- card header  -->
                        {{--<div class="card-header" style="background-color: rgba(77, 255, 255, 0.5);">
                            <h4 class="mb-0">Active Projects</h4>
                        </div>--}}
                        <!-- table  -->
                        <div class="card-body">

                            <div class="mb-6 text-center" style="margin-top:-10px; opacity: 1;">
                                {{--<img src="{{ asset('images/dof_logo_t.png') }}" alt="Jata" height="60" width="110">&nbsp;&nbsp;--}}
                                <img src="{{ asset('images/elesen_logo.png') }}" alt="eLesen Logo" height="70" width="180">
							</div>

                            <div class="mb-6 text-center" style="margin-top:-13px;">
                                <label class="form-label" style="font-size:20px; color:white; font-weight: normal;">Selamat Datang<br> <b>Sistem eLesen Perikanan</b></label>
							</div>

                            <div class="mb-6 text-center" style="margin-top:-20px;">
                                <label class="form-label" style="font-size:12px; color:white;">SILA LOG MASUK MENGGUNAKAN ID SISTEM ELESEN <br/>ATAU MYDIGITAL ID</label>
							</div>

                            {{-- <div style="display: flex; align-items: center; text-align: center; margin-top: -8%; margin-bottom: 2%;">
                                <hr style="flex: 1; border: none; border-top: 1px solid #ddd;">
                                <span style="padding: 0 10px; color:white;">atau</span>
                                <hr style="flex: 1; border: none; border-top: 1px solid #ddd;">
                            </div> --}}

                            @if (session('status'))
                                <div class="alert alert-danger d-flex align-items-center alert-dismissible" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                    </svg>
                                    <div>
                                        {{ session('status') }}
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @error('username')
                                <div class="alert alert-danger d-flex align-items-center alert-dismissible" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                    </svg>
                                    <div>
                                        {{ $message }}
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @enderror
                            @error('password')
                                <div class="alert alert-danger d-flex align-items-center alert-dismissible" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                    </svg>
                                    <div>
                                        {{ $message }}
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @enderror

                            @if (session('success'))
                                <!-- Success alert -->
                                <div class="alert alert-success d-flex align-items-center alert-dismissible" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                    </svg>
                                    <div>
                                        {{ session('success') }}
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

							<!-- Form -->
							<form method="POST" action="{{ route('login') }}">
                                @csrf

								<!-- Username -->
								<div class="mb-3" style="margin-top:-7px;">
									<label for="username" class="form-label" style="color:white;">No. Kad Pengenalan ( Tanpa '-' ) : </label>
									<input type="text" id="username" class="form-control" name="username" required="" maxlength="12" />
                                    <label id="errUsername" class="form-label" style="color:red; display:none;">Sila masukkan 12 digit No. Kad Pengenalan.</label>
								</div>

                                <!-- Password -->
                                <div class="mb-3" style="margin-top:-7px;">
                                    <label for="password" class="form-label" style="color:white;">Kata Laluan :
                                        <i class="fa fa-info-circle" style="font-size:18px;color:green" data-bs-toggle="tooltip" data-placement="top"
                                        title="Panjang minimum 12 Aksara, Minimum 1 Huruf Kecil, 1 Huruf Besar, 1 Nombor, 1 Simbol">
                                        </i>
                                    </label>
                                </div>
                                <div class="input-group mt-3" >
                                    <input style="margin-top:-10px;" id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="">
                                    <div class="input-group-append" style="margin-top:-10px;">
                                        <div class="input-group-text">
                                            <i  class="far bi-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
                                        </div>
                                    </div>
                                </div>
                                

                                <!-- Checkbox -->
								<div class="d-lg-flex justify-content-between align-items-center mb-4">
								</div>

                                <div>
									<!-- Button -->
									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Log Masuk</button>
									</div>
                                    <br/>
                                    <div class="d-grid">
										<a href="{{ route('register') }}" class="btn btn-danger">Daftar Pengguna Baru</a>
									</div>
                                    <br/>
                                    <div class="d-grid">
										<a href="{{ route('password.request') }}" class="btn btn-danger">Lupa Kata Laluan ?</a>
									</div>

								</div>

                                <!-- MyDID Login Section -->
                                <div class="mt-4 mb-4">
                                    <div style="display: flex; align-items: center; text-align: center; margin: 20px 0;">
                                        <hr style="flex: 1; border: none; border-top: 1px solid rgba(255,255,255,0.3);">
                                        <span style="padding: 0 15px; color:white; font-size: 14px; font-weight: 500;">atau</span>
                                        <hr style="flex: 1; border: none; border-top: 1px solid rgba(255,255,255,0.3);">
                                    </div>

                                    <div class="mb-6 text-center">
                               
                                <a  href="{{ route('sso') }}"><img src="{{ asset('images/mydid_btn.jpeg') }}" alt="MyDID" height="15%" width="70%"></a>
                     
                                {{--<a href="{{ route('sso') }}"><img src="{{ asset('images/icon_mydid.png') }}" alt="MyDID" height="10%" width="40%"></a>--}}
                                    </div>
                                </div>

                                <div class="mb-6 text-center">
                                    <label class="form-label" style="font-size:12px; color:white;">Hak Cipta Terpelihara 2025 &copy; <br/> Jabatan Perikanan Malaysia</label>
                                </div>

							</form>

                        </div>

                    </div>

                </div>
                <div class="col-xl-7 col-lg-12 col-md-12 col-12 mb-5 ">
                    <!-- card  -->
                    <div class="card" style="background-color: rgba(0, 0, 0, 0.2);">
                        <!-- card body  -->
                        <div class="card-body">
                            <div class="mb-6">
                                <p style="color:yellow; font-size:18px;"><b>INFO SEMASA / HEBAHAN :</b></p>
							</div>

                            <div id="textCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach (['1. Jabatan Perikanan Malaysia akan mengadakan jualan Madani di Pejabat Perikanan Kuala Selangor pada 30 Julai 2025.',
                                    '2. Pemeriksaan LPI Pejabat Perikanan Kuala Kedah akan diadakan pada 18 Ogos 2025 bermula pkul 9.00 pagi.',
                                    '3. Talian Hotline : 03-9084 1167'] as $text)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <div class="d-flex">
                                            <p style="color:white; font-size:20px;"><b>{{ $text }}</b></p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>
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

    <script src="{{ asset('assets/libs/jsvectormap/dist/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jsvectormap/dist/maps/world.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            loop: true,
            //effect: 'fade',
            effect: 'slide',
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            speed: 1000,
        });


        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener("click", function () {
            // toggle the type attribute
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
                
            // toggle the icon
            this.classList.toggle("bi-eye");
        });


    </script>

</body>

</html>
