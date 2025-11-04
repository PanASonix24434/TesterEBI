<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Status Terkini Permohonan
</h6>

@php
    use App\Models\VesselLicenseApplication;
    use App\Models\VesselLicenseApplicationTrail;

    $statusList = VesselLicenseApplication::statusDescriptionsInternal();
    $classList = VesselLicenseApplication::statusBadgeClassInternal();
    $currentLabel = $statusList[$application->status] ?? 'Tidak diketahui';
    $currentClass = $classList[$application->status] ?? 'badge bg-dark';

    $trailLabels = VesselLicenseApplicationTrail::ACTION_LABELS;
    $trailClasses = VesselLicenseApplicationTrail::ACTION_CLASSES;
@endphp

@foreach ($trails as $trail)
    @php
        $date = \Carbon\Carbon::parse($trail->created_at)->format('d M Y');
        $time = \Carbon\Carbon::parse($trail->created_at)->format('H:i');
        $userName = $trail->user->name ?? 'Nama tidak diketahui';
        $userRole = $trail->user->roles->first()->name ?? 'Peranan tidak diketahui';

        $actionLabel = $trailLabels[$trail->action] ?? ucfirst($trail->action);
        $actionClass = $trailClasses[$trail->action] ?? 'badge bg-secondary';
        $elementId = 'review-' . $loop->index;
    @endphp

    <div class="mb-2">
        <p class="small fw-semibold mb-2">{{ $date }}</p>
        <div class="border rounded">
            <div class="p-3" id="{{ $elementId }}">
                <div class="mb-2 row small align-items-center">
                    <label class="col-sm-2 fw-semibold mb-0">Status</label>
                    <div class="col-sm-10 d-flex justify-content-between align-items-center">
                        <span class="{{ $actionClass }} text-uppercase small fw-semibold">{{ $actionLabel }}</span>
                        <div>
                            <i class="far fa-clock text-muted small"></i>
                            <span class="text-muted small ms-2">{{ $time }}</span>
                        </div>
                    </div>
                </div>
                @if ($trail->review != null)
                    <div class="row small">
                        <label class="col-sm-2 fw-semibold">Ulasan</label>
                        <div class="col-sm-10">{{ $trail->review }}</div>
                    </div>
                @endif

                <div class="row small d-none more-info" id="more-{{ $loop->index }}">
                    <div class="mb-2 row">
                        <label class="col-sm-2 fw-semibold">Nama</label>
                        <div class="col-sm-10">{{ $userName }}</div>
                    </div>
                    <div class="row">
                        <label class="col-sm-2 fw-semibold">Peranan</label>
                        <div class="col-sm-10">{{ $userRole }}</div>
                    </div>
                </div>

                <div class="row small">
                    <div class="col-sm-12 text-end">
                        <div class="text-primary small mt-1 toggle-link" style="cursor: pointer;" data-index="{{ $loop->index }}">
                            View More
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    document.querySelectorAll('.toggle-link').forEach(link => {
        link.addEventListener('click', function () {
            const index = this.dataset.index;
            const target = document.getElementById('more-' + index);
            const isHidden = target.classList.contains('d-none');

            if (isHidden) {
                target.classList.remove('d-none');
                this.textContent = 'View Less';
            } else {
                target.classList.add('d-none');
                this.textContent = 'View More';
            }
        });
    });
</script>
