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
                            <h3 class="mb-0">Pengesahan Daerah (Benih)</h3>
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
                                    Senarai Permohonan Untuk Pengesahan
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
                                                    <th>Status Pengesahan</th>
                                                    <th>Tarikh Disemak</th>
                                                    <th>Surat Butiran Pembelian</th>
                                                    <th style="width: 100px;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($permohonan as $index => $item)
                                                    @php
                                                        $status = $item->pengesahan->status_pengesahan_benih ?? null;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $index + 1 }}.</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                                                        <td>{{ $item->name ?? '-' }}</td>
                                                        <td>Permohonan Membeli Benih Kerang</td>
                                                        <td>
                                                            @if($status === 'lulus')
                                                                <span class="badge bg-success">Lulus</span>
                                                            @elseif($status === 'tidak lulus')
                                                                <span class="badge bg-danger">Tidak Lulus</span>
                                                            @else
                                                                <span class="badge bg-secondary">Belum Disahkan</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->pengesahan->tarikh_disemak ? \Carbon\Carbon::parse($item->pengesahan->tarikh_disemak)->format('d/m/Y') : '-' }}</td>
                                                        <td class="text-center">
                                                            @if($status === 'lulus')
                                                                <a href="{{ route('application-kerang.pengesahan-daerah-benih.download-pdf', $item->id) }}"
                                                                   class="btn btn-sm btn-outline-primary"
                                                                   title="Muat Turun Surat Butiran Pembelian">
                                                                    <i class="fas fa-file-pdf"></i> PDF
                                                                </a>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ route('application-kerang.pengesahan-daerah-benih.edit', $item->id) }}" class="text-primary" title="Edit Pengesahan">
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
    <script>
        $(document).ready(function () {
            $('#permohonan-table').DataTable({
                order: [[1, 'desc']],
                pageLength: 10,
            });
        });
    </script>
@endpush
