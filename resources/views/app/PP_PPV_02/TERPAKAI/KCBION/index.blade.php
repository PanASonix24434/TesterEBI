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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $generalApplicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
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
                                            <span><i class="fa fa-circle" style="color: grey;"></i> 0–7 hari</span>
                                            <span><i class="fa fa-circle" style="color: yellow;"></i> 8–14 hari</span>
                                            <span><i class="fa fa-circle" style="color: red;"></i> &gt;14 hari</span>
                                        </div>
                                        <table class="table-borderless table-hover table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>No. Perolehan</th>
                                                    <th>No. Kad Pengenalan </th>
                                                    <th>Zon</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Status</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($applications as $i => $app)
                                                    @php
                                                        $days = optional($app->updated_at)->diffInDays() ?? 0;
                                                        $dot = $days > 14 ? 'red' : ($days >= 8 ? 'yellow' : 'grey');

                                                        $bil = method_exists($applications, 'firstItem')
                                                            ? $applications->firstItem() + $i
                                                            : $loop->iteration;
                                                    @endphp

                                                    <tr>
                                                        <td>{{ $bil }} <i class="fa fa-circle" style="color: {{ $dot }};"></i></td>
                                                        <td>{{ $app->reference_no ?? '-' }}</td>

                                                        <td>{{ $app->procurement->procurement_reference_no ?? '-' }}</td>

                                                        <td>{{ $app->user->username ?? '-' }}</td>
                                                        <td>{{ $app->procurement->zone ?? '-' }}</td>

                                                        <td>{{ optional($app->created_at)->format('d/m/Y') }}</td>

                                                        <td>
                                                            <span
                                                                class="btn col-md @if (($app->status_application->code ?? null) && in_array($app->status_application->code, $positiveFeedback, true)) bg-success
                                                                @elseif(($app->status_application->code ?? null) && in_array($app->status_application->code, $negativeFeedback, true)) btn-warning
                                                                @else bg-secondary @endif"
                                                                style="pointer-events:none;cursor:default;">
                                                                {{ $app->status_application->name_ms ?? 'TIDAK DIKETAHUI' }}
                                                            </span>
                                                        </td>

                                                        <td>

                                                            @if ($app->status_group === 'negative')
                                                                <button class="btn col-md {{ $app->status_btn_class }}"
                                                                    onclick="window.location.href='{{ route('PP-PPV-02.KCBION.SHOW', ['application_id' => $app->id]) }}'">
                                                                    @if ($app->status_icon)
                                                                        <i class="{{ $app->status_icon }}"></i>
                                                                    @endif
                                                                </button>
                                                            {{-- @elseif ($app->status_group === 'positive') --}}
                                                                {{-- @php
                                                                    $targetUrl = $url = in_array(
                                                                        (string) optional($app->status_application)->code,
                                                                        ['5', '90'],
                                                                        true,
                                                                    )
                                                                        ? route('PP-PPV-02.KCBION.inspection', ['application_id' => $app->id])
                                                                        : route('PP-PPV-02.KCBION.SHOW', ['application_id' => $app->id]);

                                                                @endphp

                                                                <a href="{{ $targetUrl }}" class="btn col-md {{ $app->status_btn_class }}">
                                                                    @if ($app->status_icon)
                                                                        <i class="{{ $app->status_icon }}"></i>
                                                                    @endif
                                                                </a> --}}
                                                            @elseif ($app->status_group === 'positive')
                                                                @php

                                                                    $code = $app->status_application->code;

                                                                    if ($code === '5' || $code === '90') {
                                                                        $targetUrl = route('PP-PPV-02.KCBION.INSPECTION_100', [
                                                                            'application_id' => $app->id,
                                                                        ]);
                                                                    } elseif ($code === '1' || $code === '113' || $code === '56') {
                                                                        $targetUrl = route('PP-PPV-02.KCBION.SHOW', [
                                                                            'application_id' => $app->id,
                                                                        ]);
                                                                    } elseif ($code === '130' ) {
                                                                        $targetUrl = route('PP-PPV-02.KCBION.INSPECTION_HOB', [
                                                                            'application_id' => $app->id,
                                                                        ]);
                                                                    } else {
                                                                        $targetUrl = null;
                                                                    }
 
 
                                                                @endphp
                                                                
                                                                @if ($targetUrl)
                                                                    <a href="{{ $targetUrl }}" class="btn col-md {{ $app->status_btn_class }}">
                                                                        @if ($app->status_icon)
                                                                            <i class="{{ $app->status_icon }}"></i>
                                                                        @endif
                                                                    </a>
                                                                @endif
                                                            @endif
                                                        </td>

                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-muted text-center">Tiada rekod.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>

                                        </table>

                                    </div>

                                </div>
                                <div class="card-footer"></div>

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
            });
        </script>
    @endpush
