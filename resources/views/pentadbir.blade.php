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
            <div class="col-lg-6 col-sm-8 offset-lg-3 offset-sm-2 mb-5">
              <div class="card">
                <div class="card-body">
                  <div class="text-left">
                    <label class="col-form-label" style="font-size:14px"><b>PENTADBIR</b></label>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <ul>
                      <li><a href="/administration/announcement">Pengumuman</a></li>
                        <li><a href="/administration/pekeliling">Pekeliling</a></li>
                      <li><a href="/administration/roles">Peranan</a></li>
                      <li><a href="/administration/users">Pengguna</a></li>
                      </ul>
                    </div>
                  <div class="col-md-6">
                  <ul>
                  <li><a href="/administration/audit-logs">Log Audit</a></li>
                    <li><a href="/administration/caches">Cache</a></li>
                  </ul>
                  </div>
                  </div>
                  </div>
                </div>
              </div>
            </div>
                        <!-- Tabs -->
      
      </div>
    
  </div>

  </div>
</div>

@endsection
