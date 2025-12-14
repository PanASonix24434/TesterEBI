{{-- Tab Status Permohonan --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Status Permohonan</h6>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <strong>Status Semasa:</strong><br>
            @include('partials.sampan_application_status', ['application' => $application])
        </div>

        @if($application->logs && $application->logs->count() > 0)
            <h6 class="mt-4">Sejarah Status</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th width="20%">Tarikh</th>
                            <th>Status</th>
                            <th>Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($application->logs->sortByDesc('created_at') as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ \App\Enums\SampanApplication\ApplicationStatus::toString($log->status) }}</td>
                                <td>{{ $log->creator->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Tiada sejarah status.</p>
        @endif
    </div>
</div>

