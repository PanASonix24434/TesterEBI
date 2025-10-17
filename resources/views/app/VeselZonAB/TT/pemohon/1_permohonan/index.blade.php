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
                        <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel Zon A/B</h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Terpakai Tempatan) - Pemohon</small>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Permohonan</h4>
                    <a href="{{ route('mppi-vessel-application-veselzonab-tt.form.create') }}" class="btn btn-custom ms-auto">Mohon</a>
                </div>

                <div class="card-body">
                    <!-- Table -->
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-left">No.</th>
                                <th scope="col" class="text-left">No. Kelulusan Perolehan</th>
                                <th scope="col" class="text-left">No. Rujukan Permohonan</th> <!-- New column -->
                                <th scope="col" class="text-left">Tarikh Permohonan</th>
                                <th scope="col" class="text-left">Status</th>
                                {{-- <th scope="col" class="text-left">Ulasan</th> --}}
                                <th scope="col" class="text-left">Tindakan</th> 
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $index => $app)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $app->vessel->approval_no }}</td>
                                <td>{{ $app->ref_no ?? 'N/A' }}</td> <!-- Displaying the reference number -->
                                <td>{{ $app->created_at->format('d-m-Y') }}</td>
                                <td>
                                    @switch($app->sequence_no)
                                    @case(100)
                                    <span class="btn col-md bg-danger" style="pointer-events: none; cursor: default; ">Permohonan Tidak Sah</span>@break
                                    @case(101)
                                    <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default; ">Dalam Proses Semakan FA(D)</span>@break
                                    @case(102)
                                    <span class="btn col-md bg-success" style="pointer-events: none; cursor: default; ">Pengesahan Tarikh Pemeriksaan</span>@break
                                    @case(103)
                                    <span class="btn col-md bg-success" style="pointer-events: none; cursor: default; ">Permohonan Disahkan</span>@break
                                    @case(104)
                                    <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default; ">Tarikh Mesyuarat Dalam Proses Semakan</span>@break
                                    @case(105)
                                    <span class="btn col-md bg-success" style="pointer-events: none; cursor: default; ">Tarikh Mesyuarat Disahkan</span>@break
                                    @case(106)
                                    <span class="btn col-md bg-success" style="pointer-events: none; cursor: default; ">Mula Mesyuarat Kickoff</span>@break
                                    @default
                                    <span class="btn col-md bg-secondary" style="pointer-events: none; cursor: default; ">Tidak Diketahui</span>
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
                                    @if($app->sequence_no == 102)
                                    <a href="{{ route('mppi-vessel-application-veselzonab-tt.vessel-inspection-meeting.create', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tiada data permohonan.</td>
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
