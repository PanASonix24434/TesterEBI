<div class="tab-pane fade {{ isset($active) && $active ? 'show active' : '' }}" id="project" role="tabpanel" aria-labelledby="project-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Kawasan Pensampelan</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <form id="kawasanprojekform">
		@php
    $locations = is_array($form?->location)
        ? $form->location
        : (is_string($form?->location) ? json_decode($form->location, true) : null);
@endphp
            @foreach($locations ?? range(0, 3) as $i => $location)
                <div class="row">
                    <div class="col-12">
                        <label class="form-label fw-bold">Point {{ $loop->iteration }}</label>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="longitud_{{ $i }}" class="form-label">Longitud: <span class="text-danger">*</span></label>
                            <input type="text" id="longitud_{{ $i }}" name="longitude[]" class="form-control"
                                   value="{{ is_array($location) ? ($location['longitude'] ?? '') : '' }}"
                                   {{ isset($readonly) && $readonly ? 'readonly' : '' }}>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="latitud_{{ $i }}" class="form-label">Latitud: <span class="text-danger">*</span></label>
                            <input type="text" id="latitud_{{ $i }}" name="latitude[]" class="form-control"
                                   value="{{ is_array($location) ? ($location['latitude'] ?? '') : '' }}"
                                   {{ isset($readonly) && $readonly ? 'readonly' : '' }}>
                        </div>
                    </div>
                </div>
            @endforeach

            <hr>
            <div class="row">
                <div class="col-12 mb-2">
                    <label for="keluasan" class="form-label">Keluasan Kawasan (hektar)<span class="text-danger">*</span></label>
                    <input type="text" id="keluasan" name="keluasan" class="form-control"
                           value="{{ $form?->land_area }}" readonly>
                </div>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-secondary btn-sm"
                onclick="{{ isset($active) && $active ? 'history.back()' : "nextTab('user-tab','kawasanprojekform')" }}">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        {!! $save ?? '' !!}
        <button type="button" class="btn btn-primary btn-sm" onclick="validateProjectForm()">
            Teruskan <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const longitudeInputs = document.querySelectorAll("input[name='longitude[]']");
    const latitudeInputs = document.querySelectorAll("input[name='latitude[]']");

    longitudeInputs.forEach(input => input.addEventListener('input', calculateArea));
    latitudeInputs.forEach(input => input.addEventListener('input', calculateArea));

    calculateArea(); // initial
});

function validateProjectForm() {
    let isValid = true;
    const longitudeInputs = document.querySelectorAll("input[name='longitude[]']");
    const latitudeInputs = document.querySelectorAll("input[name='latitude[]']");
    const keluasanInput = document.getElementById("keluasan");

    longitudeInputs.forEach(input => input.classList.remove('is-invalid'));
    latitudeInputs.forEach(input => input.classList.remove('is-invalid'));
    keluasanInput.classList.remove('is-invalid');

    longitudeInputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });

    latitudeInputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });

    if (!keluasanInput.value.trim()) {
        keluasanInput.classList.add('is-invalid');
        isValid = false;
    }

    if (!isValid) {
        alert("Sila isi semua maklumat dengan betul. Semua medan bertanda * adalah wajib diisi.");
        return false;
    }

    @if(isset($nexttab))
        {!! $nexttab !!}
    @endif

    return true;
}

// Accurate Shoelace-based geodesic area approximation in meters
function calculateArea() {
    const latInputs = Array.from(document.querySelectorAll("input[name='latitude[]']"));
    const lonInputs = Array.from(document.querySelectorAll("input[name='longitude[]']"));

    const points = [];

    for (let i = 0; i < latInputs.length; i++) {
        const lat = parseFloat(latInputs[i].value);
        const lon = parseFloat(lonInputs[i].value);

        if (!isNaN(lat) && !isNaN(lon)) {
            points.push([lat, lon]);
        }
    }

    if (points.length < 3) {
        document.getElementById("keluasan").value = '';
        return;
    }

    // Project to flat plane using local mean latitude
    const meanLat = points.reduce((sum, p) => sum + p[0], 0) / points.length;
    const earthRadius = 6378137; // meters

    const projected = points.map(([lat, lon]) => {
        const x = toRadians(lon) * earthRadius * Math.cos(toRadians(meanLat));
        const y = toRadians(lat) * earthRadius;
        return [x, y];
    });

    // Shoelace formula
    let area = 0;
    for (let i = 0; i < projected.length; i++) {
        const [x1, y1] = projected[i];
        const [x2, y2] = projected[(i + 1) % projected.length];
        area += (x1 * y2) - (x2 * y1);
    }

    area = Math.abs(area / 2); // in m²
    const hectares = area / 10000;
    document.getElementById("keluasan").value = hectares.toFixed(4);
}

function toRadians(degrees) {
    return degrees * Math.PI / 180;
}
</script>
