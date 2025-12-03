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

                        <button class="btn btn-primary col-md-1" onclick="window.location.href='{{ route('PP-PVP-02.PEMOHON.SHOW') }}'">MOHON
                        </button>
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
                                        <table class="table-borderless table-hover table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>No. Pendaftaran</th>
                                                    <th>Zon</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Status</th>

                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($applications as $i => $app)
                                                    <tr>
                                                        <td>{{ method_exists($applications, 'firstItem') ? $applications->firstItem() + $i : $loop->iteration }}
                                                        </td>

                                                        <td>{{ $app->reference_no }}</td>

                                                        <td>{{ $app->vessel->registration_no ?? '-' }}</td>

                                                        <td>{{ $app->vessel->zone ?? '-' }}</td>

                                                        <td>{{ optional($app->created_at)->format('d/m/Y H:i') }}</td>

                                                        <td>
                                                            <span
                                                                class="btn col-md @if (($app->status_application->code ?? null) && in_array($app->status_application->code, $positiveFeedback, true)) bg-success
                                                               @elseif(
                                                                   ($app->status_application->code ?? null) &&
                                                                       (in_array($app->status_application->code, $negativeFeedback, true) || in_array($app->status_application->code, $appealFeedback, true))) btn-warning

                                                                @else bg-secondary @endif"
                                                                style="pointer-events:none;cursor:default;">
                                                                {{ $app->status_application->name ?? ($app->status_application->name_ms ?? 'TIDAK DIKETAHUI') }}
                                                            </span>
                                                        </td>

                                                        <td>

                                                            @if ($app->status_group === 'negative')
                                                                <button class="btn col-md {{ $app->status_btn_class }}"
                                                                    onclick="window.location.href='{{ route('PP-PVP-02.PEMOHON.SHOW', ['application_id' => $app->id]) }}'">
                                                                    @if ($app->status_icon)
                                                                        <i class="{{ $app->status_icon }}"></i>
                                                                    @endif
                                                                </button>
                                                            @elseif ($app->status_group === 'appeal')
                                                                <a href="{{ route('PP-PVP-02.PEMOHON.APPEAL', ['application_id' => $app->id]) }}"
                                                                    class="btn col-md {{ $app->status_btn_class }}">
                                                                    @isset($app->status_icon)
                                                                        <i class="{{ $app->status_icon }}"></i>
                                                                    @endisset
                                                                </a>
                                                            @elseif ($app->status_group === 'positive')
                                                                @if (optional($app->status_application)->code === '53')
                                                                    <a href="{{ route('PP-PVP-02.PEMOHON.SHIP_SURVEYOR_REPORT', ['application_id' => $app->id]) }}"
                                                                        class="btn col-md {{ $app->status_btn_class }}">
                                                                        @if ($app->status_icon)
                                                                            <i class="{{ $app->status_icon }}"></i>
                                                                        @endif
                                                                    </a>
                                                                @elseif (optional($app->status_application)->code === '88')
                                                                    <a href="{{ route('PP-PVP-02.PEMOHON.DECLARATION', ['application_id' => $app->id]) }}"
                                                                        class="btn col-md {{ $app->status_btn_class }}">
                                                                        @if ($app->status_icon)
                                                                            <i class="{{ $app->status_icon }}"></i>
                                                                        @endif
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (optional($app->pin)->pin_plain)
                                                                {{ $app->pin->pin_plain }}
                                                            @endif

                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-muted text-center">Tiada rekod.</td>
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
