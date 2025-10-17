@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                    </div>
                </div>

                <div class="card mt-3">
                  <div class="card-header bg-primary">
                    <h5 class="card-title mb-0">Tarikh Pemeriksaan LPI</h5>
                  </div>

                  <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" action="{{ route('licenseReplacement.hantarTarikhLPI', $replacement->id) }}">
                        @csrf
                      <div class="form-row mb-3">
                        <div class="col-md-6">
                          <label for="pemilikVesel">Pemilik Vesel :</label>
                          <input type="text" class="form-control" name="pemilikVesel" value="{{ $replacement->vessel->owner->name ?? '-' }}" disabled>
                        </div>
                        <div class="col-md-6">
                          <label for="noVesel">No. Vesel :</label>
                          <input type="text" class="form-control" name="noVesel" value="{{ $replacement->vessel->vessel_no }}" disabled>
                        </div>
                      </div>

                      <hr class="my-4">

                      <div class="form-row mb-4">
                        <div class="col-md-6">
                          <label for="tarikhPemeriksaan">Tarikh Pemeriksaan :</label>
                          <input type="date" class="form-control" name="tarikhPemeriksaan" placeholder="dd/mm/yyyy" min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                          <label for="masaPemeriksaan">Masa Pemeriksaan :</label>
                          <input type="time" class="form-control" name="masaPemeriksaan">
                        </div>
                      </div>

                      <div class="form-group mb-4">
                        <label for="ulasan">Ulasan:</label>
                        <textarea class="form-control" id="ulasan" name="ulasan" rows="3" placeholder="Masukkan ulasan"></textarea>
                      </div>

                      <div class="form-group text-center">
                          <button type="button" class="btn btn-dark">
                              <i class="fa fa-arrow-left"></i> Kembali
                          </button>
                          <button type="submit" class="btn btn-success"
                              onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                              <i class="fa fa-paper-plane"></i> Hantar
                          </button>
                      </div>
                    </form>
                  </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Aliran Kerja</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th><b>@sortablelink('name', 'Nama')</b></th>
                                        <th><b>@sortablelink('created_at', 'Tarikh')</b></th>
                                        <th><b>@sortablelink('review_status', 'Status')</b></th>
                                        <th><b>@sortablelink('comment', 'Ulasan')</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($replacement->reviews as $review)
                                    <tr>
                                        <td>{{ $review->reviewer->name }}</td>
                                        <td>{{ $review->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $review->review_status === 'lengkap'
                                                    ? 'Lengkap'
                                                    : 'Tidak Lengkap' }}
                                        </td>
                                        <td>{{ $review->comments }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                      <td colspan="8" class="text-center py-4">
                                          <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                          <p class="text-muted">Tiada aliran kerja dijumpai.</p>
                                      </td>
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

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

</script>   
@endpush
