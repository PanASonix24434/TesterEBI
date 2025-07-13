@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container my-5 pt-10 text-center">
      <div class="row justify-content-center">
        <div class="col-12 col-md-12">
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-center">
              <h3 class="mb-0 text-white">Senarai Permohonan Sampan</h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                  <thead class="table-primary">
                    <tr>
                      <th>Bil</th>
                      <th>Nama Limbungan</th>
                      <th>Status</th>
                      <th>Tarikh Permohonan</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($applications as $index => $application)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $application->nama_limbungan }}</td>
                        <td>{{ $application->status ?? '-' }}</td>
                        <td>{{ $application->created_at->format('d/m/Y') }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="4">Tiada rekod permohonan.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
