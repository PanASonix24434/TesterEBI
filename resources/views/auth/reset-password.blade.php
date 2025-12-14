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
								<a href="#">
                                    <img src="{{ asset('assets/images/brand/logo/logo1.png') }}" height="70" width="120" class="mb-2 text-inverse" alt="Image" />
                                </a>&nbsp;&nbsp;
                                <img src="{{ asset('images/dof_logo.jpg') }}" alt="DOF Logo" height="70" width="110">
							</div>

                            <!-- Form -->
							<form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                
                                <div class="mb-3">
                                    <label for="lblEmail" class="form-label">Emel : </label>
                                </div>
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                <div class="input-group">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $request->email) }}" required autocomplete="email" readonly>
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-envelope"></span>
                                        </div>
                                    </div>
                                </div>
                                @error('email')
                                <span id="email_error" class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror

                                <br/>
                                <div class="mb-3">
                                    <label for="lblICNo" class="form-label">No Kad Pengenalan : </label>
                                </div>
                                <div class="input-group mt-3">
                                    <input id="icno" type="text" class="form-control @error('icno') is-invalid @enderror" name="icno" value="{{ old('icno', $request->icno) }}" required autocomplete="icno" readonly>
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-user"></span>
                                        </div>
                                    </div>
                                </div>
                                @error('icno')
                                    <span id="icno_error" class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror


                                <!--<div class="input-group mt-3">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('auth.password') }}">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-lock"></span>
                                        </div>
                                    </div>
                                </div>-->
                                <br/>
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

                                <!--<div class="input-group mt-3">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('auth.confirm_password') }}">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-lock"></span>
                                        </div>
                                    </div>
                                </div><br/>-->
                                <!-- Password Confirmation -->
                                <br/>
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

                                <br/>
                                <div>
									<!-- Button -->
									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Reset Kata Laluan</button>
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
<script type="text/javascript">

    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        // toggle the eye slash icon
        this.classList.toggle('fa-eye-slash');
    });

<<<<<<< HEAD
    const togglePassword1 = document.querySelector('#togglePassword1');
    const password_confirmation = document.querySelector('#password_confirmation');

    togglePassword1.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password_confirmation.getAttribute('type') === 'password' ? 'text' : 'password';
        password_confirmation.setAttribute('type', type);
        // toggle the eye slash icon
        this.classList.toggle('fa-eye-slash');
    });

=======
>>>>>>> testerebi/pali_MS04&MS05_2
    //Display success message
    var msgSuccess = '{{Session::get('email_success')}}';
    var existSuccess = '{{Session::has('email_success')}}';
    if(existSuccess){
        alert(msgSuccess);
    }

</script>
@endpush