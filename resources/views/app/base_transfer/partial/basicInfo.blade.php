@php
  // Fallback helpers
  $na   = 'TIDAK DIKETAHUI';
  $none = 'TIADA NO. PENDAFTARAN';
@endphp
<div class="row">
	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">No. Pendaftaran Vesel</label>
			<input type="text" class="form-control fs-2 fw-bold " value="{{ $vessel->registration_no ?? $none }}" readonly>
		</div>
	</div>
	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">Di Mohon Oleh</label>
			<input type="text" class="form-control fs-5" value="Pemilik : {{ $owner->name ?? $na }} " {{--value=" Pengurus Vesel : ALI BIN ABU"--}} readonly>
		</div>
	</div>
	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">Nama Pemilik</label>
			<input type="text" class="form-control fs-5" value="{{ $owner->name ?? $na }}" readonly>
		</div>
	</div>
	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
			<input type="text" class="form-control fs-5" value="{{ $owner->ic_no ?? $na }}" readonly>
		</div>
	</div>
	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">No. Rujukan</label>
			<input type="text" class="form-control fs-5" value="{{ $app->reference_no ?? $na }}" readonly>
		</div>
	</div>

	<div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">Tarikh Permohonan</label>
			<input type="text" class="form-control fs-5" value="{{ optional($app->submitted_at)->format('d-m-Y ') ?? $na }}" readonly>{{-- optional($app->submitted_at)->format('d-m-Y') --}}
		</div>
	</div>
	<!-- <div class="col-md-6">
		<div class="mb-3">
			<label class="form-label fw-bold">No. Kelulusan /Perolehan</label>
			<input type="text" class="form-control fs-5" value="RUJ-2025-001" readonly>
		</div>
	</div> -->
</div>
