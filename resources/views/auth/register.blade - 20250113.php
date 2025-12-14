@extends('auth.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
        
        <main class="container d-flex flex-column">
			<div class="row align-items-center justify-content-center g-0 min-vh-100">
                <div class="col-12 col-md-8 col-lg-6 col-xxl-4 py-8 py-xl-0">
					
                    <div class="position-absolute end-0 top-0 p-8">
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
                    </div>

                    <!-- Card -->
					<div class="card smooth-shadow-md">
						<!-- Card body -->
						<div class="card-body p-6">

                            <div class="mb-6 text-center">
                                <img src="{{ asset('images/jata.png') }}" alt="Jata" height="70" width="110">&nbsp;&nbsp;
                                <img src="{{ asset('images/dof_logo.jpg') }}" alt="DOF Logo" height="70" width="110">
                                
							</div>

                            <!-- Form -->
							<form id="form-register" method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- User Type -->
								<div class="mb-3">
                                    <label class="form-label" for="selectOne">Sila Pilih Jenis Pengguna : <span style="color:red;">*</span></label>
									<select class="form-select select2" id="selUserType" name="selUserType" required autocomplete="off" height="100%">
                                        <option value="">{{ __('app.please_select_user_type')}}</option>
                                        @foreach($userTypes as $ut)
                                            <option value="{{$ut->code}}">{{ (App::getLocale() == 'en') ? $ut->name : $ut->name_ms }}</option>                                           
                                        @endforeach	
                                    </select>
								</div>

                                <!-- Username -->
								<div class="mb-3">
									<label for="username" class="form-label">No. Kad Pengenalan ( Tanpa '-' ) : <span style="color:red;">*</span></label>
									<input type="username" id="username" class="form-control" name="username" required="" maxlength="12" />
                                    <label id="errUsername" class="form-label" style="color:red; display:none;">Sila masukkan 12 digit No. Kad Pengenalan.</label>
								</div>
                                @error('username')
                                    <span id="username_error" class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                <!-- Username -->
								<div class="mb-3">
									<label for="name" class="form-label">Nama Penuh ( Mengikut Kad Pengenalan ) : <span style="color:red;">*</span></label>
									<input type="text" id="name" class="form-control" name="name" required="" />
                                    <label id="errName" class="form-label" style="color:red; display:none;">Sila masukkan Nama Penuh.</label>
								</div>

                                <!-- Email -->
								<div class="mb-3">
									<label for="email" class="form-label">Emel : <span style="color:red;">*</span></label>
									<input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" required="" />
                                    <label id="errEmail" class="form-label" style="color:red; display:none;">Emel yang dimasukkan tidak mengikut format yang sah.</label>
                                    @error('email')
                                    <span id="email_error" class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
								</div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Kata Laluan : 
                                        <i class="fa fa-info-circle" style="font-size:18px;color:green" data-bs-toggle="tooltip" data-placement="top" 
                                        title="Panjang minimum 12 Aksara, Minimum 1 Huruf Kecil, 1 Huruf Besar, 1 Nombor, 1 Simbol">
                                        </i> <span style="color:red;">*</span>
                                    </label>
                                </div>
                                <div class="input-group mt-3" >
                                    <input style="margin-top:-10px;" type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="">
                                    <div class="input-group-append" style="margin-top:-10px;">                           
                                        <div class="input-group-text">
                                            <i  class="far fa-eye" id="togglePassword" style="cursor: pointer;"></i>
                                        </div>
                                    </div>
                                </div>
                                @error('password')
                                <span id="password_error" class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror

                                <!-- Password Confirmation -->
                                <div class="mb-3" style="margin-top:10px;">
                                    <label for="password_confirmation" class="form-label">Pengesahan Kata Laluan : 
                                        <i class="fa fa-info-circle" style="font-size:18px;color:green" data-bs-toggle="tooltip" data-placement="top" 
                                        title="Panjang minimum 12 Aksara, Minimum 1 Huruf Kecil, 1 Huruf Besar, 1 Nombor, 1 Simbol">
                                        </i> <span style="color:red;">*</span>
                                    </label>
                                </div>
                                <div class="input-group mt-3" >
                                    <input style="margin-top:-10px;" id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required placeholder="">
                                    <div class="input-group-append" style="margin-top:-10px;">                           
                                        <div class="input-group-text">
                                            <i  class="far fa-eye" id="togglePassword1" style="cursor: pointer;"></i>
                                        </div>
                                    </div>
                                </div>
                                @error('password_confirmation')
                                <span id="password_confirmation_error" class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror

                                <!-- Checkbox -->
								<div class="d-lg-flex justify-content-between align-items-center mb-4">
									<!--<div class="form-check custom-checkbox">
										<input type="checkbox" class="form-check-input" id="rememberme" />
										<label class="form-check-label" for="rememberme">Remember me</label>
									</div>-->
								</div>

                                <div>
									<!-- Button -->
									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Daftar Pengguna</button>
									</div>

									<div class="d-md-flex justify-content-between mt-4">
										<div class="mb-2 mb-md-0">
											<a href="{{ route('login') }}" class="fs-5">Log Masuk</a>
										</div>
										<div>

										</div>
									</div>
								</div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </main>

@endsection
@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script type="text/javascript">

		$(document).ready(function () {  

            //No Kad Pengenalan
            $('#username').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 12)    
                    return false;                        
            }); 
            
            //Nama Penuh
            $('#name').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if ( String.fromCharCode(charCode).match(/[a-zA-Z@' ]/g) ){

                }
                else{
                    return false; 
                }    
                                           
            }); 
        });

        const inputName = document.getElementById("name");

        inputName.addEventListener("keyup", function(event) {
            event.preventDefault();
            inputName.value = inputName.value.toUpperCase();
        });

        /*$(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });*/

        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
        });

        const togglePassword1 = document.querySelector('#togglePassword1');
        const password_confirmation = document.querySelector('#password_confirmation');

        togglePassword1.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password_confirmation.getAttribute('type') === 'password' ? 'text' : 'password';
        password_confirmation.setAttribute('type', type);
        // toggle the eye slash icon
        this.classList.toggle('fa-eye-slash');
        });

    </script>
@endpush