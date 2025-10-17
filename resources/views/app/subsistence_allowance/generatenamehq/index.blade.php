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
                        <h3 class="mb-0">Permohonan Elaun Sara Hidup Nelayan Darat</h3>
                    </div>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card p-3">
                        <h6><i class="fas fa-list"></i> Janaan Senarai Nama Hq:</h6>
                        <form method="get" action="{{ route('subsistence-allowance.generate-name-hq.listName') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="selYear" class="form-label">Tahun <span style="color: red;">*</span></label>
                                        <select class="form-select" id="selYear" name="selYear" required>
                                            <option selected value="">- Sila Pilih-</option>
                                            @foreach ($years as $y)
                                                <option value="{{$y}}">{{$y}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="selPhase" class="form-label">Mesyuarat <span style="color: red;">*</span></label>
                                        <select class="form-select" id="selPhase" name="selPhase" required>
                                            <option selected value="">- Sila Pilih-</option>
                                            @foreach ($phases as $p)
                                                <option value="{{$p}}">{{$p}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary mt-2">Jana Senarai Nama</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Senarai Janaan Nama Elaun Sara Hidup Nelayan Darat</h4>
                        </div>
                        <div class="card-body">
                            <p class="fw-bold text-primary">Senarai Janaan Nama Mesyuarat Elaun Sara Hidup Nelayan Darat (HQ)</p>
                            <table id="dataTable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Tarikh Senarai Dijana</th>
                                        <th>Tahun</th>
                                        <th>Mesyuarat</th>
                                        <th>Status</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$lists->isEmpty())
                                        @foreach($lists as $data)
                                            <tr>
                                                <td>{{ $data->created_at }}</td>
                                                <td>{{ $data->year }}</td>
                                                <td>{{ $data->phase }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $data->status == 'Dicetak' ? 'warning' : ($data->status == 'Dihantar' ? 'success' : 'primary') }}">
                                                        {{ $data->status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a class="btn btn-sm btn-info" href="{{ route('subsistence-allowance.generate-name-hq.generateListNameHqPDF',  $data->id) }}"  target="_blank"><i class="fas fa-print"></i></a>
                                                    @if ($data->status == 'Selesai')
                                                        <a class="btn btn-sm btn-primary" href="{{ route('subsistence-allowance.generate-name-hq.edit', $data->id) }}">
                                                            <i class="fas fa-search"></i>
                                                        </a>
                                                    @elseif($data->status == 'Dijana')
                                                        <a class="btn btn-sm btn-warning" href="{{ route('subsistence-allowance.generate-name-hq.edit', $data->id) }}">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if($data->status=='Dijana' || $data->status=='Dicetak')
                                                        <form action="{{ route('subsistence-allowance.generate-name-hq.destroy', $data->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr class="text-center">
                                            <td colspan="7">{{ __('app.no_record_found') }}</td>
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
