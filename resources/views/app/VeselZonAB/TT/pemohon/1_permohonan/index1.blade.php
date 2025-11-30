@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    /* Custom Pagination Style */
    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination .page-item {
        margin: 0 5px;
    }

    .pagination .page-link {
        background-color: #ffffff;
        color: black;
        border: none;
    }

    .pagination .page-link:hover {
        background-color: #f0f0f0;
    }

    .pagination .page-item.active .page-link {
        background-color: #f0f0f0;
        color: black;
        border: none;
    }

</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel </h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Terpakai Tempatan) - Pemohon</small>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Permohonan</h4>
                    <a href="{{ route('ppv-ab-tt.form.create') }}" class="btn btn-custom ms-auto">Mohon</a>
                </div>

                <div class="card-body">
                    <!-- Table -->
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-left">Bil.</th>
                                <th scope="col" class="text-left">No. Rujukan Permohonan</th>
                                <th scope="col" class="text-left">No. Vesel</th>
                                <th scope="col" class="text-left">Zon Vesel</th>
                                <th scope="col" class="text-left">Nama Permohonan</th>
                                <th scope="col" class="text-left">Tarikh Permohonan</th>
                                <th scope="col" class="text-left">Status</th>
                                <th scope="col" class="text-left">Tindakan</th> 
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $index => $app)
                            <tr>
                                <td>{{ $applications->firstItem() + $index }}</td>
                                <td>{{ $app->ref_no ?? 'N/A' }}</td>
                                <td>{{ $app->vessel->no_pendaftaran ?? 'N/A' }}</td>
                                <td>{{ $app->vessel->zon ?? 'N/A' }}</td>
                                <td>Permohonan Pendaftaran Vesel Zon A/B (Terpakai Tempatan)</td>
                                <td>{{ $app->created_at->format('d-m-Y') }}</td>
                                <td>
                                    @switch($app->sequence_no)
                                        @case(100)
                                        <span class="btn col-md bg-danger" style="pointer-events: none; cursor: default;">Permohonan Tidak Sah</span>@break
                                        @case(101)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan FA(D)</span>@break
                                        @case(102)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Pengesahan SGA</span>@break
                                        @case(103)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Cadangan Kickoff</span>@break
                                        @case(104)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Tarikh Kickoff Sedang Disahkan</span>@break
                                        @case(105)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Proses Di Peringkat Negeri</span>@break
                                        @case(106)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(107)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(108)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sila Isi Tarikh Cadangan 50%</span>@break
                                        @case(109)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Cadangan Tarikh dalam Semakan P(KEJ)</span>@break
                                        @case(110)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(111)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sila Isi Tarikh Mesyuarat 100%</span>@break
                                        @case(112)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Tarikh Mesyuarat 100% sedang Disahkan</span>@break
                                        @case(113)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(114)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(115)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(116)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(117)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Aktiviti SLP</span>@break
                                        @case(118)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Aktiviti SLP</span>@break
                                        @case(119)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Pendaftaran Vesel</span>@break
                                        @case(120)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Tarikh Pendaftaran Vesel Sedang Disemak</span>@break
                                        @case(121)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sila Hadir Pemeriksaan Pendaftaran Vesel</span>@break
                                        @case(122)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(123)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(124)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(125)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(126)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(127)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Permohonan Berjaya!</span>@break
                                        @case(128)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Permohonan Berjaya!</span>@break
                                        @default
                                        <span class="btn col-md bg-secondary" style="pointer-events: none; cursor: default;">Tidak Diketahui</span>
                                    @endswitch
                                </td>
                                

                                {{-- Ulasan --}}
                                {{-- <td>
                                    @if($app->status === 100)
                                    {{ optional($app->review2)->comments 
                                           ?? $app->review->officer_review 
                                           ?? 'Tiada Ulasan' }}
                                    @else
                                    &mdash;
                                    @endif
                                </td> --}}

                                {{-- Tindakan --}}
                                <td class="text-left"> 
                                    @if($app->sequence_no == 103)
                                    <a href="{{ route('ppv-ab-tt.kickoff-meeting.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 108)
                                    <a href="{{ route('ppv-ab-tt.50-vessel-construction-meeting.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 111)
                                    <a href="{{ route('ppv-ab-tt.100-vessel-construction-meeting.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 117)
                                    <a href="{{ route('ppv-ab-tt.slp-activity-declaration.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 119)
                                    <a href="{{ route('ppv-ab-tt.vessel-inspection-meeting.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    {{-- @elseif(in_array($app->sequence_no, [124, 125, 126]))
                                    <span class="badge bg-dark text-white px-3 py-2">
                                        {{ $app->pin_no ?? 'PIN belum dijana' }}
                                    </span> --}}
                                    @endif

                                    {{-- Show PIN ONLY when sequence_no between 118 and 126 --}} 
    @if(!empty($app->pin_no) && (int)$app->sequence_no >= 118 && (int)$app->sequence_no <= 126)
        <span class="badge bg-dark text-white px-3 py-2 ms-2">
            {{ $app->pin_no }}
        </span>
    @endif

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tiada data permohonan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination Section -->
                    <div class="mt-4">
                        {{ $applications->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Add custom JavaScript code here if needed
    
</script>
@endpush
