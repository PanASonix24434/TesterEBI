@extends('layouts.app')

@push('styles')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-5">
                            <h3 class="mb-0">Senarai Permohonan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)</h3>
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
                                                <th><b>No. Rujukan</b></th>
                                                <!-- <th><b>Pemohon</b></th> -->
                                                <th><b>No. Vesel</b></th>
                                                <th><b>Zon</b></th>
                                                <!-- <th>
                                                    <b>Pejabat Perikanan Daerah</b>
                                                </th> -->
                                                <th>
                                                    <div><b>Nama</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th>
                                                    <div><b>Tarikh</b></div>
                                                    <div><b>Permohonan</b></div>
                                                </th>
                                                <th><b>Status</b></th>
                                                <th><b>Tindakan</b></th>
                                            </tr>
                                        </thead>
                                        @if (!empty($applications) && !$applications->isEmpty())
                                            <tbody>
                                                @foreach ($applications as $a)
                                                    @php
                                                        $vessel = $a->vessel_id != null ? App\Models\Vessel::withTrashed()->find($a->vessel_id) : null;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $a->reference_number != null ? $a->reference_number : '-Tiada-' }}</td>
                                                        {{--<td>{{ $a->name }}</td>--}}
                                                        <td>{{ $vessel != null ? $vessel->no_pendaftaran : '' }}</td>
                                                        <td>{{ $vessel != null ? $vessel->zon : '' }}</td>
                                                        {{-- <td>{{ $a->entity_id != null ? strtoupper(Helper::getEntityNameById($a->entity_id)) : '' }}</td> --}}
                                                        <td>{{ $a->kru_application_type_id != null ? App\Models\Kru\KruApplicationType::find($a->kru_application_type_id)->name : '' }}</td>
                                                        <td>{{ $a->submitted_at->format('d/m/Y h:i:s A') }}</td>
                                                        <td>{{ Helper::getCodeMasterNameById($a->kru_application_status_id) }}</td>
                                                        <td style="text-align: center;">
                                                            <a class="btn btn-sm btn-primary" href="{{ route('kadpendaftarannelayan.semakandaerah.show', $a->id) }}">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        @else
                                            <tbody>
                                                <tr>
                                                    <td colspan="7">{{ __('app.no_record_found') }}</td>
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
