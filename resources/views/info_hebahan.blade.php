@extends('layouts.app')

<!-- Head (Swiper CSS) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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
              <a class="nav-link active" href="{{ route('dashboard') }}">Utama</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pelesenan') }}">Pelesenan</a>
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

    <div class="row align-items-center">
      <div class="col-xl-12 col-lg-12 col-md-12 col-12">
        <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5" style="background-color: #e6ffe6;">

          <!-- nav -->
          <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('dashboard') }}">Tindakan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Infografik</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="#">Info Semasa / Hebahan</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="container-fluid p-0">
      <div class="swiper mySwiper">
          <div class="swiper-wrapper">
              <!-- Slide 1 -->
              <div class="swiper-slide">
                  <img src="{{ asset('images/hebahan1.png') }}" class="img-fluid" alt="Slide 1">
              </div>
              <!-- Slide 2 -->
              <div class="swiper-slide">
                  <img src="{{ asset('images/hebahan2.png') }}" class="img-fluid" alt="Slide 2">
              </div>
              <!-- Slide 3 -->
              <div class="swiper-slide">
                  <img src="{{ asset('images/hebahan3.png') }}" class="img-fluid" alt="Slide 3">
              </div>
          </div>

          <!-- Optional: Pagination and Navigation -->
          {{--<div class="swiper-pagination" style="margin-top:-300px;">
          </div>--}}

          <div class="swiper-pagination mt-2 text-center"></div>

      </div>
    </div>
    
  </div>

  </div>
</div>

<!-- End of Body (Swiper JS) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    const swiper = new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>

@endsection
