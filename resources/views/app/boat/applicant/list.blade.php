@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>

    <style>
        .age-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin-left: .4rem;
            border-radius: 50%;
            vertical-align: middle;
        }

        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: .4rem;
            vertical-align: middle;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">Senarai Permohonan Sampan</h3>
                        </div>
                        <div>
                            <a href="{{ route('permohonanLesenSampan.step-1-create') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-plus"></i> Permohonan Baru
                            </a>
                        </div>
                    </div>

                </div>
                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">

                                <div class="card-header bg-primary">
                                    Senarai Permohonan
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <div class="d-flex align-items-center small mb-2 gap-3">
                                            <span class="fw-semibold">Petunjuk:</span>
                                            <span><i class="fa fa-circle" style="color: grey;"></i> 0–4 hari</span>
                                            <span><i class="fa fa-circle" style="color: yellow;"></i> ≥ 5 hari</span>
                                            <span><i class="fa fa-circle" style="color: red;"></i> ≥ 10 hari</span>
                                        </div>
                                        <table class="table-borderless table-hover table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>Nama Pemohon</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Status</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            @if ($applications->isNotEmpty())
                                                <tbody>
                                                    @foreach ($applications as $index => $a)
                                                        @php
                                                            $createdDate = $a->created_at;
                                                            $now = \Carbon\Carbon::now();
                                                            $ageInDays = $createdDate
                                                                ? $createdDate->diffInDays($now)
                                                                : 0;

                                                            if ($ageInDays >= 10) {
                                                                $dotColor = 'red';
                                                            } elseif ($ageInDays >= 5) {
                                                                $dotColor = 'yellow';
                                                            } else {
                                                                $dotColor = 'grey';
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $applications->firstItem() + $index }} <i
                                                                    class="fa fa-circle"
                                                                    style="color: {{ $dotColor }};"></i></td>
                                                            <td>{{ $a->ref_no ?? '-' }}</td>
                                                            <td>{{ $a->owner_name ?? '-' }}</td>
                                                            <td>{{ optional($a->created_at)->format('d/m/Y') ?? '-' }}</td>
                                                            <td>
                                                                <span class="{{ $a->statusBadge['class'] }}"
                                                                    style="pointer-events: none; cursor: default;">
                                                                    {{ $a->statusBadge['label'] }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if ($a->status === 0 || $a->status === 99)
                                                                    <button class="btn btn-warning"
                                                                        onclick="window.location.href='{{ $a->route }}'">
                                                                        <i class="fa fa-edit"></i>
                                                                    </button>
                                                                @else
                                                                    <button class="btn btn-success"
                                                                        onclick="window.location.href='{{ $a->route }}'">
                                                                        <i class="fa fa-search"></i>
                                                                    </button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6" class="text-center">Tiada rekod ditemui.</td>
                                                    </tr>
                                                </tbody>
                                            @endif
                                        </table>

                                    </div>

                                </div>
                                @if ($applications->hasPages())
                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                                        <div class="col-md-8">
                                            {!! $applications->appends(request()->except('page'))->links() !!}
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            Menunjukkan {{ $applications->firstItem() }} hingga
                                            {{ $applications->lastItem() }}
                                            daripada
                                            {{ $applications->total() }} rekod
                                        </div>
                                    </div>
                                @else
                                    <div class="card-footer"></div>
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

            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }

            var msgError = @json(Session::get('error'));
            if (msgError) {
                alert(msgError);
            }

            var alertMsg = @json(session('alert'));
            if (alertMsg) {
                alert(alertMsg);
            }
        });
    </script>
@endpush
