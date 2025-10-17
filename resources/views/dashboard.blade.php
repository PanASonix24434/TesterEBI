@extends('layouts.app')

@push('styles')
    <style type="text/css">
      
	 .card-color1 {
            background-color: #7094db;
        }

        .card-color2 {
            background-color: #00b300;
        }

        .card-color1:hover {
            background-color: #ff9900;
            transition: background-color 0.2s ease;
        }

        .card-color2:hover {
            background-color: #ff9900;
            transition: background-color 0.2s ease;
        }

    </style>
@endpush

@section('content')

<!-- Page content -->
<div id="app-content">
  <!-- Container fluid -->

  @php
    use App\Models\ProfileUsers;
    use App\Models\ProfilePentadbirHarta;

    $profile = ProfileUsers::where('user_id', auth()->id())->first();
    $pentadbir_harta = ProfilePentadbirHarta::where('user_id', auth()->id())->first();
 @endphp

@if (
    ($profile && $profile->verify_status != 1) ||
    ($pentadbir_harta && $pentadbir_harta->status === 'submitted')
)
<!-- Modal -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="alertModalLabel">Makluman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p><strong>Profil berjaya dikemaskini!</strong></p>
        <ul class="mb-0 ps-3">
          <li>Pengesahan profil anda sedang diproses pada peringkat atasan.</li>
          <li>Anda akan menerima emel makluman selepas proses pengesahan selesai.</li>
          <li>Hanya profil yang telah disahkan sahaja boleh menggunakan keseluruhan fungsi sistem.</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
    window.onload = function () {
        var alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
        alertModal.show();
    };
</script>
@endif




<!-- PENGGUNA KALI PERTAMA -->
@php

$user = auth()->user();

$profile = ProfileUsers::where('user_id', $user->id)->first();
$isAdmin = $user->is_admin ?? 0;
$hasEntity = !is_null($user->entity_id);

// Get ProfilePentadbirHarta for the user
$pentadbir_harta = ProfilePentadbirHarta::where('user_id', $user->id)->first();

// Allowed roles
$allowedRoles = [
    'PEMOHON LESEN VESEL (NELAYAN LAUT)',
    'PEMOHON LESEN VESEL (NELAYAN DARAT)',
    'PENGURUS VESEL',
    'PENGUSAHA SKL',
    'PEWARIS',
    'PENTADBIR HARTA'
];

// Get user role names
$userRoles = $user->roles->pluck('name')->toArray();
$hasAllowedRole = collect($userRoles)->intersect($allowedRoles)->isNotEmpty();
@endphp


@if (!$isAdmin && !$hasEntity && $hasAllowedRole)
    {{-- First time login (no profile) --}}
    @if (!$profile && !$pentadbir_harta)
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                new bootstrap.Modal(document.getElementById("firstTimeModal")).show();
            });
        </script>

        <div class="modal fade" id="firstTimeModal" tabindex="-1" aria-labelledby="firstTimeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="firstTimeModalLabel">Makluman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Bagi pengguna kali pertama, anda dikehendaki mengemaskini profil dahulu sebelum menggunakan sistem E-Lesen Perikanan.</p>
                    </div>

                      @php
                        // Default profile URL
                        $profileUrl = url('profile/handleProfile');

                        // Override for specific roles
                        if (in_array('PENTADBIR HARTA', $userRoles)) {
                            $profileUrl = url('profile/inheritance-administrator/create');
                        } elseif (in_array('PEWARIS', $userRoles)) {
                            $profileUrl = url('profile/inheritance-administrator/create');
                        }
                      @endphp

                       <div class="modal-footer">
                          <a href="{{ $profileUrl }}" class="btn btn-primary">OK</a>
                      </div>
                </div>
            </div>
        </div>

    {{-- Show Success Modal --}}
    @elseif (
        ($profile && $profile->verify_status === 1 && session('show_success_modal')) || ($pentadbir_harta && $pentadbir_harta->status === 'verified'))

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const modal = new bootstrap.Modal(document.getElementById("successModal"));
                modal.show();

                fetch("{{ route('profile.modal-seen') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ seen: true })
                }).then(response => {
                    if (!response.ok) {
                        console.error("Gagal kemas kini verification_modal_shown.");
                    }
                });
            });
        </script>

        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="successModalLabel">Makluman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Profil anda telah <strong>BERJAYA</strong> disahkan! Anda boleh mula menggunakan sistem E-Lesen Perikanan.</p>
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="btn btn-primary" data-bs-dismiss="modal">Tutup</a>
                    </div>
                </div>
            </div>
        </div>

    {{-- Show Failed Modal --}}
    @elseif (
        ($profile && $profile->verify_status === 0 && session('show_failed_modal')) || ($pentadbir_harta && $pentadbir_harta->status === 'unverified'))

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const modal = new bootstrap.Modal(document.getElementById("failedModal"));
                modal.show();

                fetch("{{ route('profile.modal-seen') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ seen: true })
                }).then(response => {
                    if (!response.ok) {
                        console.error("Gagal kemas kini verification_modal_shown.");
                    }
                });
            });
        </script>

        <div class="modal fade" id="failedModal" tabindex="-1" aria-labelledby="failedModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="failedModalLabel">Makluman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    @php
                        // Default profile URL
                        $profileUrl = url('profile/handleProfile');

                        // Get latest approval remark
                        $ulasanPegawai = 'Tiada ulasan diberikan.';

                        if ((in_array('PENTADBIR HARTA', $userRoles) || in_array('PEWARIS', $userRoles)) && $pentadbir_harta) {
                            $profileUrl = route('profile.inheritance.admin.edit', $pentadbir_harta->id);

                            // Get latest approval for that profile
                            $latestApproval = $pentadbir_harta->approvals()->latest()->first();
                            if ($latestApproval && $latestApproval->remarks) {
                                $ulasanPegawai = $latestApproval->remarks;
                            }
                        } else {
                            $ulasanPegawai = $profile->ulasan ?? 'Tiada ulasan diberikan.';
                        }
                    @endphp

                    <div class="modal-body">
                        <p>Profil anda <strong>GAGAL</strong> disahkan. Sila kemaskini semula profil anda.</p>
                        <p><strong>ULASAN PEGAWAI</strong>:<br>{{ $ulasanPegawai }}</p>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ $profileUrl }}" class="btn btn-primary">OK</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif

@php
    $user = auth()->user();
    $isPengurusVesel = $user->user_type == 5;
    $isFirstLogin = $user->is_first_login ?? false;
@endphp

{{--<pre>
isPengurusVesel: {{ $isPengurusVesel ? 'yes' : 'no' }}
isFirstLogin: {{ $isFirstLogin ? 'yes' : 'no' }}
</pre>--}}

@if ($isPengurusVesel && $isFirstLogin)
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modal = new bootstrap.Modal(document.getElementById("firstLoginModal"));
            modal.show();

            // Bila klik OK dalam modal, redirect ke tukar password
            document.getElementById("goToPasswordPage").addEventListener("click", function () {
                window.location.href = "{{ route('profile.password.change') }}";
            });
        });
    </script>

    <div class="modal fade" id="firstLoginModal" tabindex="-1" aria-labelledby="firstLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="firstLoginModalLabel">Tukar Kata Laluan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Anda perlu menukar kata laluan kerana ini adalah kali pertama anda log masuk ke dalam sistem.</p>
                </div>
                <div class="modal-footer">
                    <button id="goToPasswordPage" type="button" class="btn btn-primary">OK</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if(session('password_changed'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var modal = new bootstrap.Modal(document.getElementById('passwordChangedModal'));
            modal.show();
        });
    </script>

    <!-- Modal -->
    <div class="modal fade" id="passwordChangedModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header text-white">
                    <h5 class="modal-title" id="modalTitle">Berjaya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Kata laluan anda telah berjaya dikemaskini.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
@endif

  <div class="app-content-area">

    <div class="row align-items-center">
      <div class="col-xl-12 col-lg-12 col-md-12 col-12" style="margin-top:-25px;">
        <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5" style="background-color: #0066cc;">

          <!-- nav -->
          <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" href="#" style="color:white; font-size:18px;">Utama</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pelesenan') }}" style="color:white; font-size:18px;">Pelesenan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('manual_pengguna') }}" style="color:white; font-size:18px;">Manual Pengguna</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pekeliling') }}" style="color:white; font-size:18px;">Pekeliling</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row align-items-center">
      <div class="col-xl-12 col-lg-12 col-md-12 col-12">
        <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5" style="background-color: #ff1a1a;">

          <!-- nav -->
          <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" href="#" style="color:white;">Tindakan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('infographic') }}" style="color:white;">Infografik</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('info_hebahan') }}" style="color:white;">Info Semasa / Hebahan</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="container-fluid">
      <br/>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-12">
          <!-- Page header -->
          <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="mb-2 mb-lg-0">
              <h3 class="mb-0">SENARAI TINDAKAN - PERIKANAN MARIN</h3>
            </div>
            <div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
	
	<div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" style="margin-bottom:-20px;">
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px; margin-bottom:-10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Semakan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="calendar" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <!-- Title wording -->
                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Kemasukan Tarikh Temuduga</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="check-circle" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <!-- Title wording -->
                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Pengesahan Senarai Temuduga</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="calendar" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <!-- Title wording -->
                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Kemasukan Tarikh LPI</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="calendar" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <!-- Title wording -->
                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Penentuan Tarikh LPI (FA)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="calendar" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Pengesahan Tarikh LPI (KDP)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="file-text" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Pemeriksaan LPI</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="file-text" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Mesyuarat Kick-Off 0%</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="file-text" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Mesyuarat 50%</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="file-text" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Mesyuarat 100%</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="file-text" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Laporan HOB</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="check-circle" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Sokongan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="check-square" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Kelulusan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color1" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">

                  <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                    <i data-feather="printer" style="color:white; width:20px; height:20px;"></i>
                  </div>

                  <h1 class="mb-1 fw-bold" style="margin-top:5px;">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Cetak Kad / Lesen / Geran</h4>
                </div>

              </div>
						</div>
				</div>	
          
      </div>
    </div>


    <div class="container-fluid">
      <br/>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-12">
          <!-- Page header -->
          <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="mb-2 mb-lg-0">
              <h3 class="mb-0">SENARAI TINDAKAN - PERIKANAN DARAT</h3>
            </div>
            <div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
      <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">1</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Semakan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="check-circle" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Sokongan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="refresh-cw" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Jana Permohonan (Negeri)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Keputusan Mesyuarat (Negeri)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="refresh-cw" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Jana Permohonan (HQ)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Keputusan Mesyuarat (HQ)</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="check-square" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">3</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Kelulusan Permohonan</h4>
                </div>

              </div>
						</div>
				</div>
        <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
						<!-- card -->
						<div class="card h-100 card-lift card-color2" >
							<!-- card body -->
							<div class="card-body">

                <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">

                  <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                      <i data-feather="printer" style="color:white; width:20px; height:20px;"></i>
                    </div>
                  </div>

                  <h1 class="mb-1 fw-bold">
                    <a href="" style="color:white; text-decoration:none;">0</a>
                  </h1>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                  <h4 class="mb-0" style="color:white; font-size:18px;">Cetak Kad / Lesen / Geran</h4>
                </div>

              </div>
						</div>
				</div>          
      </div>
    </div>

    
  </div>

  </div>
</div>

@endsection
