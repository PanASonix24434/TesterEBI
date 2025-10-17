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
                            <h3 class="mb-0">Temp Landing</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-5 text-right">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table text-nowrap mb-0 table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th><b>Year</b></th>
                                                <th><b>Month</b></th>
                                                <th style="width:1%;">Populate</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($data) && !$data->isEmpty())
                                                @foreach ($data as $a)
                                                    <tr>
                                                        <td>{{ $a->year }}</td>
                                                        <td>{{ $a->month }}</td>
                                                        <td class="text-nowrap">
                                                            <form action="{{ route('testlanding.data.update',$a->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $a->id }}">
                                                                <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Populate Data?')" title="Generate New Data for the Month">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="3">{{ __('app.no_record_found') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if (!empty($data) && !$data->isEmpty())
                            <div
                                class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $data->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$data->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $data->firstItem(), 'last' => $data->lastItem(), 'total' => $data->total() ]) }}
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
