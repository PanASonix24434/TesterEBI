@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Edit Permohonan</h1>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <form method="post" action="{{ route('pp-pt-01.update', $app->id) }}" class="mb-3">
    @csrf
    <div class="mb-3">
      <label class="form-label">Vessel ID (sementara)</label>
      <input name="vessel_id" class="form-control" value="{{ old('vessel_id', $app->vessel_id) }}">
      @error('vessel_id')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary">Simpan Draf</button>
    <a href="{{ route('pp-pt-01.index') }}" class="btn btn-secondary">Kembali</a>
  </form>

  <form method="post" action="{{ route('pp-pt-01.submit', $app->id) }}">
    @csrf
    <button class="btn btn-success" onclick="return confirm('Hantar permohonan?');">Hantar Permohonan</button>
  </form>
</div>
@endsection
