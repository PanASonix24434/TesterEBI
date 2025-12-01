@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                                <h4 class="mb-0 " style="color:white;">Vesel Pendaftaran Untuk Dijual</h4>
                            </div>
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>No. Pendaftaran Vesel</th>
                                                <th>Negeri</th>
                                                <th>Status</th>
                                                <th class="text-center">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($vessels as $idx => $v)
                                                <tr>
                                                    <td>{{ $idx + 1 }}</td>
                                                    <td>{{ $v->vessel_no }}</td>
                                                    <td>{{ $v->negeri }}</td>
                                                    <td>{{ $v->is_active ? 'Active' : 'Inactive' }}</td>
                                                    <td class="text-center">
                                                        @if($v->is_active)  
                                                            <form method="POST" action="{{ route('vessel.predefined-vessels.deactivate', $v->id) }}" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" class="btn btn-warning btn-sm">Deaktivasi</button>
                                                            </form>
                                                        @endif
                                                        <form method="POST" action="{{ route('vessel.predefined-vessels.destroy', $v->id) }}" class="d-inline" onsubmit="return confirm('Delete this vessel?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center">No predefined vessels.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('vessel.predefined-vessels.create') }}" class="btn btn-primary btn-sm">Tambah</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 


