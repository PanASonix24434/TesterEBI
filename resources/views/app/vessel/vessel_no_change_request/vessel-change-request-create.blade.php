@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Permohonan</h4>
                            </div>
                            <form method="POST" action="{{ route('vessel.vessel-change-request.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label"><b>Vesel Sedia Ada (Pemohon)</b></label>
                                            @if(isset($myVessels) && count($myVessels))
                                                <select class="form-control" name="current_vessel_id" required>
                                                    <option value="">Please Choose</option>
                                                    @foreach($myVessels as $mv)
                                                        <option value="{{ $mv->id }}" {{ old('current_vessel_id') == $mv->id ? 'selected' : '' }}>
                                                            {{ $mv->vessel_no }}{{ $mv->zone ? ' — ' . $mv->zone : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <select class="form-control" disabled>
                                                    <option value="">Tiada vesel milik anda</option>
                                                </select>
                                            @endif
                                            <small class="text-muted">Pilih vesel anda yang sedia ada.</small>
                                        </div>
                                        <div class="col-md-6">
                                            <div id="predefined-select-container" style="display:none;">
                                                <label class="form-label"><b>No. Pendaftaran Vesel Baharu (Nombor Khas)</b></label>
                                                @if(isset($predefinedVessels) && count($predefinedVessels))
                                                    <select class="form-control select2" name="new_vessel_id" id="predefinedSelect" data-placeholder="Please Choose" style="width: 100%;">
                                                        <option value="">Please Choose</option>
                                                        @foreach($predefinedVessels as $pv)
                                                            <option value="{{ $pv->id }}" {{ old('new_vessel_id') == $pv->id ? 'selected' : '' }}>
                                                                {{ $pv->vessel_no }}{{ $pv->negeri ? ' — ' . $pv->negeri : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <select class="form-control" disabled>
                                                        <option value="">No predefined vessels available</option>
                                                    </select>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        (function (w) {
                                            var container = document.getElementById('predefined-select-container');
                                            var predefinedSelect = document.getElementById('predefinedSelect');
                                            function applyState(show) {
                                                if (container) container.style.display = show ? '' : 'none';
                                                if (predefinedSelect) {
                                                    predefinedSelect.disabled = !show;
                                                    if (show) predefinedSelect.setAttribute('required', 'required');
                                                    else predefinedSelect.removeAttribute('required');
                                                }
                                            }
                                            function getVal() {
                                                var sel = document.getElementById('justifikasiSelect');
                                                if (!sel) return '';
                                                if (w.jQuery && w.jQuery.fn && w.jQuery.fn.select2) {
                                                    var $sel = w.jQuery(sel);
                                                    return $sel.val();
                                                }
                                                return sel.value;
                                            }
                                            function update() { applyState(getVal() === 'beli'); }

                                            function init() {
                                                var sel = document.getElementById('justifikasiSelect');
                                                if (!sel) return;
                                                sel.addEventListener('change', update);
                                                if (w.jQuery && w.jQuery.fn && w.jQuery.fn.select2) {
                                                    w.jQuery(sel).on('select2:select select2:clear', update);
                                                }
                                                setTimeout(update, 0);
                                            }

        
                                            if (document.readyState === 'loading') {
                                                document.addEventListener('DOMContentLoaded', init);
                                            } else {
                                                init();
                                            }
                                        })(window);
                                    </script>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label"><b>Justifikasi</b></label>
                                            <select class="form-control select2" name="justifikasi" id="justifikasiSelect">
                                                <option value="">Please Choose</option>
                                                <option value="keselamatan">Keselamatan</option>
                                                <option value="beli">Beli Nombor Baharu</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="5" placeholder="Enter ..."></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('vessel.vessel-change-request') }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 