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

        @livewire('support-document.cause-letter-application')
    </div>
@endsection
