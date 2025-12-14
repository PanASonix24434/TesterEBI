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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan SLP Domestik</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-5 text-right">
                        <a href="{{ route('slp-domestik.permohonan.create') }}" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i> <span class="hidden-xs"> Tambah</span></a>
                    </div>
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                            <div class="card-body" style="padding: 0%;">
                                <div class="table-responsive">
                                    <table class="table mb-0 table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th><b>Tarikh Permohonan</b></th>
                                                <th><b>No. Rujukan</b></th>
                                                <th><b>Vesel</b></th>
                                                <th><b>Jenis Permohonan</b></th>
                                                <th><b>Status</b></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                        @if (!empty($applications) && !$applications->isEmpty())
                                            <tbody>
                                                @foreach ($applications as $a)
                                                <tr>
                                                    <td>
                                                        @if($a->submitted_at)
                                                            {{ $a->submitted_at->format('d/m/Y h:i:s A') }}
                                                        @else
                                                            <span class="text-muted">Belum dihantar</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $a->reference_number ?? 'Tiada Maklumat' }}</td>
                                                    <td>{{ $a->vessel->nama_vesel ?? 'Tiada Maklumat' }} ({{ $a->vessel->no_pendaftaran ?? 'Tiada Maklumat' }})</td>
                                                    <td>{{ $a->application_type ?? 'Tiada Maklumat' }}</td>
                                                    <td>
                                                        @php
                                                            // Get the latest workflow status from step_history
                                                            $latestStatus = null;
                                                            if (\Illuminate\Support\Facades\Schema::hasTable('slp_domestik_step_history')) {
                                                                $latestStatus = \Illuminate\Support\Facades\DB::table('slp_domestik_step_history')
                                                                    ->where('application_id', $a->id)
                                                                    ->orderBy('created_at', 'desc')
                                                                    ->first();
                                                            }
                                                            
                                                            // Determine badge color and display status
                                                            $badgeColor = 'secondary';
                                                            $displayStatus = 'DISIMPAN';
                                                            
                                                            if ($latestStatus) {
                                                                $rawStatus = $latestStatus->status;
                                                                
                                                                // Show actual status with pegawai role, but keep "PERMOHONAN LENGKAP" for SOKONG KDP
                                                                if (stripos($rawStatus, 'SOKONG KDP') !== false) {
                                                                    $displayStatus = 'PERMOHONAN LENGKAP';
                                                                    $badgeColor = 'success';
                                                                } else {
                                                                    // Show the actual status with pegawai role
                                                                    $displayStatus = $rawStatus;
                                                                    
                                                                    // Set badge color based on status type
                                                                    if (stripos($rawStatus, 'DILULUSKAN') !== false || stripos($rawStatus, 'LENGKAP') !== false || stripos($rawStatus, 'SOKONG') !== false) {
                                                                        $badgeColor = 'success';
                                                                    } elseif (stripos($rawStatus, 'TIDAK') !== false || stripos($rawStatus, 'DIKEMBALIKAN') !== false) {
                                                                        $badgeColor = 'danger';
                                                                    } elseif (stripos($rawStatus, 'DIHANTAR') !== false) {
                                                                        $badgeColor = 'info';
                                                                    } elseif (stripos($rawStatus, 'SEMAKAN') !== false) {
                                                                        $badgeColor = 'info';
                                                                    } else {
                                                                        $badgeColor = 'primary';
                                                                    }
                                                                }
                                                            } elseif (!$a->submitted_at) {
                                                                $badgeColor = 'secondary';
                                                            }
                                                        @endphp
                                                        <span class="badge badge-{{ $badgeColor }}">
                                                            {{ $displayStatus }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($a->current_stage === 'PEMOHON' || $a->current_stage === null)
                                                            <a class="btn btn-sm btn-warning" href="{{ route('slp-domestik.permohonan.edit', $a->id) }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endif
                                                        <a class="btn btn-sm btn-primary" href="{{ route('slp-domestik.permohonan.show', $a->id) }}">
                                                            <i class="fas fa-search"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        @else
                                            <tbody>
                                                <tr>
                                                    <td colspan="8">{{ __('app.no_record_found') }}</td>
                                                </tr>
                                            </tbody>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            @if (!empty($applications) && !$applications->isEmpty())
                            <div
                                class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $applications->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$applications->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $applications->firstItem(), 'last' => $applications->lastItem(), 'total' => $applications->total() ]) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Add any JavaScript functionality here
        });
    </script>
@endpush

