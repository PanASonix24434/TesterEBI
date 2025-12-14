@extends('layouts.app_new')

@push('styles')
    @include('inc.datatables_css')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12">
                        <div class="mb-5">
                            <h3 class="mb-0">Keputusan Daerah (Kebun)</h3>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-header text-white fw-bold" style="background-color: #432889; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                                Senarai Permohonan Untuk Keputusan
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="keputusan-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Bil.</th>
                                                <th>Tarikh Permohonan</th>
                                                <th>Nama Pemohon</th>
                                                <th>Jenis Permohonan</th>
                                                <th>Status Keputusan</th>
                                                <th>Tarikh Diputuskan</th>
                                                <th style="width: 100px;">Tindakan</th> {{-- moved here --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($permohonan as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}.</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                                                    <td>{{ $item->name ?? '-' }}</td>
                                                    <td>Permohonan Membeli Benih Kerang</td>
                                                    <td>
                                                        @if($item->keputusan === 'lulus')
                                                            <span class="badge bg-success">Lulus</span>
                                                        @elseif($item->keputusan === 'tidak lulus')
                                                            <span class="badge bg-danger">Tidak Lulus</span>
                                                        @else
                                                            <span class="badge bg-secondary">Belum Diputuskan</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->tarikh_diputuskan ? \Carbon\Carbon::parse($item->tarikh_diputuskan)->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        <a href="{{ route('application-kerang.keputusan-daerah-kebun.edit-keputusan-form', $item->id) }}" class="text-primary" title="Edit Keputusan">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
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

@push('scripts')
    @include('inc.datatables_js')
    <script src="https://cdn.jsdelivr.net/npm/mark.js/dist/mark.min.js"></script>

    <script>
        $(document).ready(function () {
            var table = $('#keputusan-table').DataTable({
                order: [[1, 'desc']],
                pageLength: 10
            });

            var markInstance = new Mark($('#keputusan-table tbody')[0]);

            $('#search-nama').on('keyup change clear', function () {
                var searchVal = $(this).val();

                markInstance.unmark({
                    done: function () {
                        table.column(2).search(searchVal).draw();

                        if (searchVal) {
                            markInstance.mark(searchVal);
                        }
                    }
                });
            });
        });
    </script>
@endpush
