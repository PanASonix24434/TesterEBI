@extends('layouts.app')

@push('styles')
    <style type="text/css">
        #search-form {
            width: 100%;
            margin-bottom: 40px;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        @livewire('support-document.fast-certificate.course-list')
    </div>
@endsection

{{-- @push('scripts')
    <script type="text/javascript">
        $(document).on('input', "input[type=text]", function() {
            $(this).val(function(_, val) {
                return val.toUpperCase();
            });
        });

        function resetForm() {
            // Reset all input fields
            document.querySelector('input[name="txtName"]').value = '';
            document.querySelector('input[name="txtNoKP"]').value = '';



            // Submit the form to retrieve all list data
            document.getElementById('search-form').submit();
        }
    </script>
@endpush --}}
