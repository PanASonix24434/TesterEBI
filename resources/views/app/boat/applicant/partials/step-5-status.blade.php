<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-0">Status Permohonan</h5>
        <small class="text-muted">
            Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
        </small>
    </div>

    <div class="no-print">
        <button type="button" class="btn btn-primary">
            <i class="fa fa-print me-1"></i> Cetak
        </button>
    </div>
</div>
<hr class="mt-2">

@php
    use App\Models\BoatLicenseApplication;
    use App\Models\BoatLicenseApplicationTrails;

    $statusList = BoatLicenseApplication::statusDescriptionsInternal();
    $classList = BoatLicenseApplication::statusBadgeClassInternal();
    $currentLabel = $statusList[$application->status] ?? 'Tidak diketahui';
    $currentClass = $classList[$application->status] ?? 'badge bg-dark';

    $trailLabels = BoatLicenseApplicationTrails::ACTION_LABELS;
    $trailClasses = BoatLicenseApplicationTrails::ACTION_CLASSES;
@endphp

@if ($application->trails->isEmpty())
    <div class="alert alert-light border">Tiada rekod status buat masa ini.</div>
@else
    @foreach ($application->trails as $trail)
        @php
            $dateTime = \Carbon\Carbon::parse($trail->created_at);
            $dtLabel = $dateTime->format('d M Y, h:i A');
            $actionLabel = strtoupper($trailLabels[$trail->action] ?? ucfirst($trail->action));
            $actionClass = $trailClasses[$trail->action] ?? 'badge bg-secondary';
            $userName = $trail->user->name ?? 'Nama tidak diketahui';
            $userRole = $trail->user->roles->first()->name ?? 'Peranan tidak diketahui';
            $elementId = 'statusDetails' . $loop->index;
        @endphp

        <div class="status-box status-box--caps rounded-3 mb-3 border">
            <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                <h6 class="mb-0">
                    {{ $actionLabel }}
                    <small class="text-muted">
                        oleh {{ $userRole }}
                    </small>
                </h6>

                <div class="d-flex align-items-center gap-3">
                    <small class="text-muted">{{ $dtLabel }}</small>
                    <button class="btn btn-sm btn-outline-secondary status-toggle collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#{{ $elementId }}" aria-expanded="false"
                        aria-controls="{{ $elementId }}">
                        <i class="fa fa-chevron-right chev"></i>
                    </button>
                </div>
            </div>

            <div class="status-box__body p-3">
                <div class="kv-row">
                    <div class="kv-label">Status</div>
                    <div class="kv-colon">:</div>
                    <div class="kv-value">
                        <span class="{{ $actionClass }}">{{ $actionLabel }}</span>
                    </div>
                </div>

                @if (!empty($trail->review))
                    <div class="kv-row">
                        <div class="kv-label">Ulasan</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ strtoupper($trail->review) }}</div>
                    </div>
                @endif

                <div id="{{ $elementId }}" class="collapse mt-1">
                    <div class="kv-row">
                        <div class="kv-label">Nama</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ strtoupper($userName) }}</div>
                    </div>
                    <div class="kv-row">
                        <div class="kv-label">Peranan</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ strtoupper($userRole) }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif

<style>
    .status-box__header h6 {
        font-weight: 600;
    }

    .status-box__body .kv-row {
        display: grid;
        grid-template-columns: 180px 16px 1fr;
        gap: .5rem;
        padding: .35rem 0;
        align-items: start;
        border-bottom: 1px solid var(--bs-border-color);
    }

    .status-box__body .kv-row:last-child {
        border-bottom: 0;
    }

    .status-toggle .chev {
        transition: transform .2s ease;
    }

    .status-toggle:not(.collapsed) .chev {
        transform: rotate(90deg);
    }

    .status-box--caps .status-box__header h6,
    .status-box--caps .status-box__header small,
    .status-box--caps .kv-value {
        text-transform: uppercase;
    }

    @media (max-width: 576px) {
        .status-box__body .kv-row {
            grid-template-columns: 130px 16px 1fr;
        }
    }
</style>
