@extends('welcome')

@section('content')
<div class="container">
    <h1>Borang Pemeriksaan Page</h1>
    @include('borangPemeriksaan.maklumat_vesel')
    @include('borangPemeriksaan.maklumat_enjin')
    @include('borangPemeriksaan.maklumat_pemeriksa')
    @include('borangPemeriksaan.maklumat_perakuan')
</div>
@endsection