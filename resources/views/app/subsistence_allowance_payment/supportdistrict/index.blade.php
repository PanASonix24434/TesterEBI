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
                    <div class="col-md-8">
                        <div class="mb-8">
                            <h3 class="mb-0">Pembayaran Elaun Sara Hidup Nelayan Darat</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Sokongan Daerah</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div>
                                    </div>
                                </div>
                                <p class="fw-bold text-primary">Senarai Janaan Nama Elaun Sara Hidup Nelayan Darat</p>
                                <table id="dataTable" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tarikh Senarai Dijana</th>
                                            <th>Tahun</th>
                                            <th>Bulan</th>
                                            <th>Jumlah Dalam Senarai</th>
                                            <!-- <th>Kuota</th> -->
                                            <th>Status</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$lists->isEmpty())
                                            @foreach($lists as $data)
                                                @php
                                                    $count = App\Models\SubsistencePayment\SubPaymentPayee::where('subsistence_payment_id',$data->id)->count();
                                                @endphp
                                                <tr>
                                                    <td>{{ $data->created_at }}</td>
                                                    <td>{{ $data->year }}</td>
                                                    <td>{{ $data->month }}</td>
                                                    <td>{{ $count }}</td>
                                                    <!-- <td>{{ $data->quota }}</td> -->
                                                    <td>
                                                        <span class="badge bg-{{ $data->status == 'Dicetak' ? 'warning' : ($data->status == 'Dihantar' ? 'success' : 'primary') }}">
                                                            {{ $data->status }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($data->status == 'Dihantar')
                                                            <a class="btn btn-sm btn-warning" href="{{ route('subsistenceallowancepayment.supportdistrict.edit', $data->id) }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <a class="btn btn-sm btn-primary" href="{{ route('subsistenceallowancepayment.supportdistrict.edit', $data->id) }}">
                                                                <i class="fas fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                    {{-- <td>
                                                        <button class="btn btn-sm btn-info"><i class="fas fa-print"></i></button>
                                                        <a class="btn btn-sm btn-warning" href="{{ route('subsistence-allowance.edit', $data->id) }}">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                    </td> --}}
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="text-center">
                                                <td colspan="4">{{ __('app.no_record_found') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="table-responsive">
                            {!! $lists->appends(\Request::except('page'))->render() !!}
                        </div>
                    </div>
                    @if (!$lists->isEmpty())
                        <div class="col-md-4">
                            <span class="float-md-right">
                                {{ __('app.table_info', [ 'first' => $lists->firstItem(), 'last' => $lists->lastItem(), 'total' => $lists->total() ]) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script type="text/javascript">
</script>   
@endpush
