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
              <a class="nav-link active" href="{{ route('dashboard') }}">Utama</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pelesenan') }}">Pelesenan</a>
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

    <div class="row align-items-center">
      <div class="col-xl-12 col-lg-12 col-md-12 col-12">
        <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5" style="background-color: #e6ffe6;">

          <!-- nav -->
          <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('dashboard') }}">Tindakan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="#">Infografik</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('info_hebahan') }}">Info Semasa / Hebahan</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="container-fluid">
      	<br/>
      
		<div class="row row-cols-xxl-2 row-cols-xl-2 row-cols-md-1">
            <div class="col mb-6">
              <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-success">
                  <h4 class="mb-0" style="color:white;">Pendaratan vs Elaun Sara Hidup</h4>
                </div>
                <div class="card-body">
                  <div id="chartGraphics"></div>
                </div>
              </div>
            </div>
			
            <div class="col mb-6">
              <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-success">
                  <h4 class="mb-0" style="color:white;">Laporan Bilangan Vesel</h4>
                </div>
                <div class="card-body">

                  <div class="row align-items-center g-0">
                    <div class="col-md-5">
                      <div id="socialTraffic" class="d-flex justify-content-center"></div>
                    </div>
                    <div class="col-md-7">
                      <ul class="list-group list-group-flush px-6 py-4">
                        <li class="list-group-item  d-flex justify-content-between">
                          <span class="text-muted">Zon A</span>
                          <span>460</span>
                        </li>
                        <li class="list-group-item  d-flex justify-content-between">
                          <span class="text-muted">Zon B</span>
                          <span>320</span>
                        </li>
                        <li class="list-group-item  d-flex justify-content-between">
                          <span class="text-muted">Zon C</span>
                          <span>123</span>
                        </li>
                        <li class="list-group-item  d-flex justify-content-between">
                          <span class="text-muted">Zon C2</span>
                          <span>109</span>
                        </li>
                        <li class="list-group-item  d-flex justify-content-between">
                          <span class="text-muted">Zon C3</span>
                          <span>88</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>

              </div>
            </div>
			
          </div>
      
    </div>


    <div class="container-fluid">
      	<br/>
      
		<div class="row ">
            <div class="col-xl-8 col-12 mb-5">
              <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-success">
                  <h4 class="mb-0" style="color:white;">Bayaran Elaun Sara Hidup</h4>

                </div>
                <div class="card-body">
                  <div id="revenueChart"></div>

                </div>
              </div>
            </div>
            <div class="col-xl-4 col-12 mb-5">
              <div class="card h-100">
                <div class="card-header bg-success">
                  <h4 class="mb-0" style="color:white;">Jenis Permohonan</h4>
                </div>
                <div class="card-body">

                  <div id="totalSale" class="d-flex justify-content-center"></div>
                  <table class="table table-sm table-borderless  mb-0 mt-5">
                    <tbody>
                      <tr>
                        <td><i class="mdi mdi-square-rounded text-primary fs-5 me-2"></i>Direct
                        </td>
                        <td class="text-end"></td>

                      </tr>
                      <tr>
                        <td><i class="mdi mdi-square-rounded text-warning fs-5 me-2"></i>Affiliate
                        </td>
                        <td class="text-end"></td>

                      </tr>
                      <tr>
                        <td><i class="mdi mdi-square-rounded text-danger fs-5 me-2"></i>Sponsored
                        </td>
                        <td class="text-end"></td>

                      </tr>
                      <tr>
                        <td><i class="mdi mdi-square-rounded text-info fs-5 me-2"></i>E-mail
                        </td>
                        <td class="text-end"></td>

                      </tr>
                    </tbody>
                  </table>

                </div>
              </div>
            </div>
        </div>

    </div>

    
  </div>

  </div>
</div>

@endsection
