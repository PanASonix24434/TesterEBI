@extends('layouts.app_new')

@push('styles')
    @include('inc.datatables_css')
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page header -->
                    <div class="mb-4">
                        <h3 class="mb-0">Tukar Kata Laluan</h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-10">
                    @include('layouts.alert')
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('profile.password.change.post') }}">
                                @csrf
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <!-- Current Password -->
                                           <tr>
                                                <th style="width: 250px;">Kata Laluan Semasa</th>
                                                <td style="width: 20px;">:</td>
                                                <td>
                                                    <div class="input-group">
                                                        <input id="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" required>
                                                        <div class="input-group-append">
                                                            <div class="input-group-text">
                                                                <i class="far fa-eye-slash" id="toggleCurrentPassword" style="cursor: pointer;"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('current_password')
                                                        <span class="text-danger" id="current_password_error"><strong>{{ $message }}</strong></span>
                                                    @enderror
                                                </td>
                                            </tr>

                                            <!-- New Password -->
                                            <tr>
                                                <th>
                                                    Kata Laluan Baharu
                                                    <i class="fa fa-info-circle text-success" style="font-size:18px;" data-bs-toggle="tooltip" data-placement="top" 
                                                        title="Panjang minimum 12 Aksara, Minimum 1 Huruf Kecil, 1 Huruf Besar, 1 Nombor, 1 Simbol">
                                                    </i> <span style="color:red;">*</span>
                                                </th>
                                                <td>:</td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="new_password" required placeholder="">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text">
                                                                <i class="far fa-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small id="passwordError" class="text-danger" style="display:none;"></small>
                                                    @error('password')
                                                        <span id="password_error" class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </td>
                                            </tr>

                                            <!-- Password Confirmation -->
                                            <tr>
                                                <th>
                                                    Pengesahan Kata Laluan
                                                    <i class="fa fa-info-circle text-success" style="font-size:18px;" data-bs-toggle="tooltip" data-placement="top" 
                                                        title="Panjang minimum 12 Aksara, Minimum 1 Huruf Kecil, 1 Huruf Besar, 1 Nombor, 1 Simbol">
                                                    </i> <span style="color:red;">*</span>
                                                </th>
                                                <td>:</td>
                                                <td>
                                                    <div class="input-group">
                                                        <input id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="new_password_confirmation" required placeholder="">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text">
                                                                <i class="far fa-eye-slash" id="togglePassword1" style="cursor: pointer;"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small id="passwordConfirmationError" class="text-danger" style="display:none;"></small>
                                                    @error('password_confirmation')
                                                        <span id="password_confirmation_error" class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </td>
                                            </tr>

                                            <!-- Submit Button -->
                                            <tr>
                                                <th></th>
                                                <td></td>
                                                <td>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-lock"></i> {{ __('auth.change_password') }}
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#current_password').focus(function () {
        $('#current_password_error').addClass('hidden');
    });
    $('#password').focus(function () {
        $('#password_error').addClass('hidden');
    });
    $('#password_confirmation').focus(function () {
        $('#password_confirmation_error').addClass('hidden');
    });

    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword?.addEventListener("click", function () {
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });

    const togglePassword1 = document.querySelector('#togglePassword1');
    const password_confirmation = document.querySelector('#password_confirmation');
    togglePassword1?.addEventListener("click", function () {
        const type = password_confirmation.getAttribute("type") === "password" ? "text" : "password";
        password_confirmation.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });

    const toggleCurrentPassword = document.querySelector('#toggleCurrentPassword');
    const currentPassword = document.querySelector('#current_password');

    toggleCurrentPassword?.addEventListener("click", function () {
        const type = currentPassword.getAttribute("type") === "password" ? "text" : "password";
        currentPassword.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });

    // Live password validation
    $('#password').on('input', function () {
        const passwordVal = $(this).val();
        let errors = [];

        if (passwordVal.length < 12) {
            errors.push("• Kata laluan mesti ada sekurang-kurangnya 12 aksara.");
        }
        if (!/[A-Z]/.test(passwordVal)) {
            errors.push("• Mesti mengandungi sekurang-kurangnya satu huruf besar.");
        }
        if (!/[a-z]/.test(passwordVal)) {
            errors.push("• Mesti mengandungi sekurang-kurangnya satu huruf kecil.");
        }
        if (!/\d/.test(passwordVal)) {
            errors.push("• Mesti mengandungi sekurang-kurangnya satu nombor.");
        }
        if (!/[\W_]/.test(passwordVal)) {
            errors.push("• Mesti mengandungi sekurang-kurangnya satu simbol.");
        }

        if (errors.length > 0) {
            $('#passwordError').html(errors.join('<br>')).show();
            $('#password').addClass('is-invalid').removeClass('is-valid');
        } else {
            $('#passwordError').hide();
            $('#password').removeClass('is-invalid').addClass('is-valid');
        }

        $('#password_confirmation').trigger('input');
    });

    $('#password_confirmation').on('input', function () {
        const password = $('#password').val();
        const confirm = $(this).val();

        if (confirm === '') {
            $('#passwordConfirmationError').html("• Sila isi pengesahan kata laluan.").show();
            $(this).addClass('is-invalid').removeClass('is-valid');
        } else if (confirm !== password) {
            $('#passwordConfirmationError').html("• Kata laluan pengesahan mesti sama.").show();
            $(this).addClass('is-invalid').removeClass('is-valid');
        } else {
            $('#passwordConfirmationError').hide();
            $(this).removeClass('is-invalid').addClass('is-valid');
        }
    });

    // Tooltip init (if using Bootstrap 5)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

@endpush
