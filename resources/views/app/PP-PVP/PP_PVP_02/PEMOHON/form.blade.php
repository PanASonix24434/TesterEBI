@extends('layouts.app')

@push('styles')
   
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    Permohonan
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PVP-02.PEMOHON.STORE', ['vessel_id' => $vessel->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
PP-PVP-02.PEMOHON.STORE
                                        @includeWhen($formScreen === 'FORM_A', 'app.PP-PVP.PP_PVP_02.PEMOHON.formPartial.formA')

                                        @includeWhen($formScreen === 'FORM_B', 'app.PP-PVP.PP_PVP_02.PEMOHON.formPartial.formB')

                                        @includeWhen($formScreen === 'FORM_C', 'app.PP-PVP.PP_PVP_02.PEMOHON.formPartial.formC')

                                        @includeWhen($formScreen === 'FORM_D', 'app.PP-PVP.PP_PVP_02.PEMOHON.formPartial.formD')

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
        <script type="text/javascript">
            $(document).ready(function() {
                // Uppercase all text inputs/textarea
                $("input[type=text], textarea").each(function() {
                    const currentVal = $(this).val();
                    if (currentVal && typeof currentVal === "string") {
                        $(this).val(currentVal.toUpperCase());
                    }
                });
                $(document).on('input', "input[type=text], textarea", function() {
                    $(this).val(function(_, val) {
                        return val.toUpperCase();
                    });
                });
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Display success message from Laravel session
                var msgSuccess = @json(Session::get('success'));
                if (msgSuccess) {
                    alert(msgSuccess);
                }

                // Display error message from Laravel session
                var msgError = @json(Session::get('error'));
                if (msgError) {
                    alert(msgError);
                }
            });
        </script>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            const checkbox = document.getElementById('declarationCheckbox');
            const submitBtn = document.getElementById('submitBtn');

            checkbox.addEventListener('change', function() {
                submitBtn.disabled = !this.checked;
            });
        </script>
    @endpush
