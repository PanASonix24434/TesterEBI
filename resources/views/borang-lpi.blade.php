@extends('welcome')

@section('content')
<div class="container">
    <h1>Borang LPI Page</h1>
    @include('borangLpi.maklumat_vesel')
    @include('borangLpi.maklumat_enjin')
    @include('borangLpi.peralatan')
    @include('borangLpi.peralatan_keselamatan')
    @include('borangLpi.peralatan_pelayaran')
    @include('borangLpi.kelengkapan')
    @include('borangLpi.butiran_pemeriksaan')
</div>
@endsection