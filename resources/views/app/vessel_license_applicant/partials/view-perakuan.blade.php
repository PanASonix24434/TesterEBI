<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Cawangan
</h6>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="form-check d-inline-block text-start">
            <select class="dropdown1" style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" id="selEntity" name="selEntity" autocomplete="off" required disabled>
				<option value="">{{ __('app.show_all')}}</option>
                @foreach($entities as $as)
                <option value="{{$as->id}}" {{ $as->id == $application->app_entities_id ? 'selected' : '' }}>{{ strtoupper($as->entity_name) }}</option>
                @endforeach
			</select>	
            <div class="invalid-feedback d-block"></div>
        </div>
    </div>
</div>

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Perakuan
</h6>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="form-check d-inline-block text-start">
            <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" checked disabled>
            <label class="form-check-label fw-bold" for="agree_terms" style="display: inline;">
                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                undang-undang boleh dikenakan ke atas saya.
            </label>
            <div class="invalid-feedback d-block"></div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">	
    $(document).ready(function() {
        // Initialize Select2
        $('.dropdown1').select2();
    });    
</script>
@endpush
