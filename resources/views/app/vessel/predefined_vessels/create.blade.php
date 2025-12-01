@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Tambah Vesel Pendaftaran Untuk Dijual</h4>
                            </div>
                            <form method="POST" action="{{ route('vessel.predefined-vessels.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label"><b>Negeri</b></label>
                                            <select class="form-control" name="negeri" required>
                                                <option value="">Please Choose</option>
                                                @php
                                                    $states = ['Johor','Kedah','Kelantan','Melaka','Negeri Sembilan','Pahang','Perak','Perlis','Pulau Pinang','Sabah','Sarawak','Selangor','Terengganu','W.P. Kuala Lumpur','W.P. Labuan','W.P. Putrajaya'];
                                                @endphp
                                                @foreach($states as $s)
                                                    <option value="{{ $s }}" {{ old('negeri') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                                @endforeach
                                            </select>
                                            @error('negeri')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label"><b>Bilangan Nombor Untuk Dijana</b></label>
                                            <input type="number" class="form-control" name="quantity" min="1" max="1000" value="{{ old('quantity', 1) }}" required>
                                            @error('quantity')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('vessel.predefined-vessels.index') }}" class="btn btn-light me-2">Kembali</a>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 


