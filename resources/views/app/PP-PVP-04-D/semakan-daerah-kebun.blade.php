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
                            <h3 class="mb-0">Semakan Daerah (Kebun)</h3>
                        </div>
                    </div>
                </div>

                {{-- Success message alert --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-primary">
                                <div class="card-header text-white fw-bold" style="background-color: #432889; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                                    Senarai Permohonan Untuk Semakan
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="permohonan-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">Bil.</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Nama Pemohon</th>
                                                    <th>Jenis Permohonan</th>
                                                    <th>Status Semakan</th>
                                                    <th>Tarikh Disemak</th>
                                                    <th style="width: 100px;">Tindakan</th> {{-- moved to last --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($permohonan as $index => $item)
                                                    <tr>
                                                        <td>{{ $index + 1 }}.</td>
                                                        <td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}</td>
                                                        <td>{{ $item->name ?? '-' }}</td>
                                                        <td>Permohonan Membeli Benih Kerang</td>
                                                        <td>
                                                            @if($item->status_semakan === 'lengkap')
                                                                <span class="badge bg-success">Lengkap</span>
                                                            @elseif($item->status_semakan === 'tidak_lengkap')
                                                                <span class="badge bg-danger">Tidak Lengkap</span>
                                                            @else
                                                                <span class="badge bg-secondary">Belum Disemak</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->tarikh_disemak ? \Carbon\Carbon::parse($item->tarikh_disemak)->format('d/m/Y') : '-' }}</td>
                                                        <td class="text-center">
                                                            <a href="{{ route('application-kerang.semakan-daerah-kebun.edit', $item->id) }}" class="text-primary" title="Edit Semakan">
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
    </div>
@endsection

@push('scripts')
    @include('inc.datatables_js')
    <script src="https://cdn.jsdelivr.net/npm/mark.js/dist/mark.min.js"></script>

    <script>
        $(document).ready(function () {
            var table = $('#permohonan-table').DataTable({
                order: [[1, 'desc']],
                pageLength: 10,
            });

            var markInstance = new Mark($('#permohonan-table tbody')[0]);

            // Optional: Add a search input with id #search-nama if needed
            $('#search-nama').on('keyup change clear', function () {
                var searchVal = $(this).val();

                markInstance.unmark({
                    done: function() {
                        table.column(2).search(searchVal).draw();

                        if(searchVal) {
                            markInstance.mark(searchVal);
                        }
                    }
                });
            });
        });
    </script>
@endpush
