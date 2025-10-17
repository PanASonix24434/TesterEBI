@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-5 text-right">
                            <a href="{{ route('kadpendaftarannelayan.permohonan.create') }}" title="mohon" class="btn btn-secondary btn-sm"><i class="fas fa-plus"></i> <span class="hidden-xs"> Mohon</span></a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                            <div class="card-body" style="padding: 0%;">
                                <div class="table-responsive">
                                    <table class="table mb-0 table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>
                                                    <div><b>Tarikh</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th><b>No. Rujukan</b></th>
                                                <th><b>Vesel</b></th>
                                                <th><b>Nama Kru</b></th>
                                                <th>
                                                    <div><b>Pejabat</b></div>
                                                    <div><b>Perikanan Daerah</b></div>
                                                </th>
                                                <th><b>Status</b></th>
                                                <th style="width: 0%;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($applications) && !$applications->isEmpty())
                                                @foreach ($applications as $a)
                                                <tr>
                                                    <td>{{ $a->created_at->format('d/m/Y') }}</td>{{-- h:i:s A --}}
                                                    <td>{{ $a->reference_number != null ? $a->reference_number : '-Tiada-' }}</td>
                                                    <td>{{ $a->no_pendaftaran }}</td>
                                                    <td>
                                                        {{ App\Models\Kru\KruApplicationKru::where('kru_application_id',$a->id)->pluck('name')->implode(', ') }}
                                                    </td>
                                                    <td>{{ $a->entity_id != null ? strtoupper(Helper::getEntityNameById($a->entity_id)) : '' }}</td>
                                                    <td>{{ Helper::getCodeMasterNameById($a->kru_application_status_id) }}</td>
                                                    <td>
                                                        @if ( $a->kru_application_status_id == $statusDisimpanId)
                                                            <a class="btn btn-sm btn-warning" title="kemaskini" href="{{ route('kadpendaftarannelayan.permohonan.edit', $a->id) }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <a class="btn btn-sm btn-primary" title="lihat" href="{{ route('kadpendaftarannelayan.permohonan.show', $a->id) }}">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="7">{{ __('app.no_record_found') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if (!empty($applications) && !$applications->isEmpty())
                                <div class="card-footer d-md-flex justify-content-between align-items-center">
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            {!! $applications->appends(Request::except('page'))->render() !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $applications->firstItem(), 'last' => $applications->lastItem(), 'total' => $applications->total() ]) }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Back Button -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('menu_PermohonanPendaftaranNelayan') }}" class="btn btn-dark btn-sm d-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script type="text/javascript">
    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>
@endpush
