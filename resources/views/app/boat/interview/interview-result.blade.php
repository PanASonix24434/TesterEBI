<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Keputusan Temuduga
</h6>

@php
    $interview = $application->interview;
    $hasResultFA = !empty($interview?->interview_result);
    $hasResultPPN = !empty($interview?->interview_result_ppn);
    $isReadonlyFA = $viewOnly || $hasResultFA;
    $isReadonlyPPN = $viewOnly || $hasResultPPN;
    $isReadonlyFinal = $viewOnly;
    $hasResultPPL = !empty($interview?->interview_result_ppl);
    $isReadonlyPPL = $viewOnly || $hasResultPPL;
    $hasResultKCL = !empty($interview?->interview_result_kcl);
    $isReadonlyKCL = $viewOnly || $hasResultKCL;
@endphp

<div class="mb-3">
    <label class="form-label">Keputusan Temuduga:</label>
    <div>
        @if (!empty($interview?->interview_docs))
            <div class="d-flex align-items-center mb-2" style="max-width: 40%;">
                <input type="text" class="form-control me-2" value="{{ basename($interview?->interview_docs) }}"
                    readonly style="background-color: #e9ecef;">
                <a href="{{ Storage::url($interview?->interview_docs) }}" target="_blank"
                    class="btn btn-outline-primary btn-sm" title="Lihat / Muat Turun">
                    <i class="fas fa-search"></i>
                </a>
            </div>
        @endif

        @if (!$isReadonlyFA && empty($interview?->interview_docs))
            <input type="file" id="interview_docs" name="interview_docs" class="form-control mb-2"
                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="max-width: 40%;">
        @endif
    </div>
</div>

<table class="table table-bordered mb-4">
    <thead>
        <tr>
            <th>Bil</th>
            <th>No Rujukan Permohonan</th>
            <th>Nama Pemohon</th>
            <th>No Kad Pengenalan</th>
            <th>Tarikh Temuduga</th>
            <th>Keputusan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>{{ $application->ref_no }}</td>
            <td>{{ $application->owner_name }}</td>
            <td>{{ $application->owner_ic }}</td>
            <td>{{ $interview?->interview_date?->format('d/m/Y H:i') ?? '-' }}</td>
            <td>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="interview_result" id="approved"
                        value="approved"
                        {{ old('interview_result', $interview?->interview_result ?? 'approved') == 'approved' ? 'checked' : '' }}
                        {{ $isReadonlyFA ? 'disabled' : '' }}>
                    <label class="form-check-label" for="approved">Sokong</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="interview_result" id="rejected"
                        value="rejected"
                        {{ old('interview_result', $interview?->interview_result ?? 'approved') == 'rejected' ? 'checked' : '' }}
                        {{ $isReadonlyFA ? 'disabled' : '' }}>
                    <label class="form-check-label" for="rejected">Tidak Disokong</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="interview_result" id="reserved"
                        value="reserved"
                        {{ old('interview_result', $interview?->interview_result ?? 'approved') == 'reserved' ? 'checked' : '' }}
                        {{ $isReadonlyFA ? 'disabled' : '' }}>
                    <label class="form-check-label" for="reserved">Sokong. Simpanan</label>
                </div>
            </td>
        </tr>
    </tbody>
</table>

@if ($application->status == 5)
    <div class="mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
        <small class="text-muted">
            Bahagian ini membolehkan anda memilih dan mengemaskini status semakan dokument permohonan yang diterima.
        </small>
    </div>
    <hr class="mb-3">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
    </div>
    <textarea name="interview_remarks_fa" class="form-control" rows="5"
        placeholder="Sila tulis ulasan anda di sini..." {{ $isReadonlyFA ? 'readonly' : '' }} required>{{ old('interview_remarks_fa', $interview?->interview_remarks_fa) }}</textarea>
@endif

@if (in_array($application->status, [6, 7, 8]))
    <div class="mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Sokongan Dan Ulasan</h5>
        <small class="text-muted">
            Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
        </small>
    </div>
    <hr class="mb-3">
    <div id="semakanSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_ppn_result_completed" id="completed_ppn"
                    value="1"
                    {{ old('is_ppn_result_completed', $interview?->is_ppn_result_completed ?? 1) == 1 ? 'checked' : '' }}
                    {{ $isReadonlyPPN ? 'disabled' : '' }}>
                <label class="form-check-label" for="completed_ppn">Lengkap</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_ppn_result_completed" id="not_completed_ppn"
                    value="0"
                    {{ old('is_ppn_result_completed', $interview?->is_ppn_result_completed) == 0 ? 'checked' : '' }}
                    {{ $isReadonlyPPN ? 'disabled' : '' }}>
                <label class="form-check-label" for="not_completed_ppn">Tidak Lengkap</label>
            </div>
        </div>
    </div>

    <div id="sokonganSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_ppn" id="approved_ppn"
                    value="approved"
                    {{ old('interview_result_ppn', $interview?->interview_result_ppn ?? 'approved') == 'approved' ? 'checked' : '' }}
                    {{ $isReadonlyPPN ? 'disabled' : '' }}>
                <label class="form-check-label" for="approved_ppn">Sokong</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_ppn" id="rejected_ppn"
                    value="rejected"
                    {{ old('interview_result_ppn', $interview?->interview_result_ppn) == 'rejected' ? 'checked' : '' }}
                    {{ $isReadonlyPPN ? 'disabled' : '' }}>
                <label class="form-check-label" for="rejected_ppn">Tidak Sokong</label>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ulasan</label>
        <textarea name="interview_remarks_ppn" class="form-control" rows="5"
            placeholder="Sila tulis ulasan anda di sini..." {{ $isReadonlyPPN ? 'readonly' : '' }} required>{{ old('interview_remarks_ppn', $interview?->interview_remarks_ppn) }}</textarea>
    </div>
@endif
@if (in_array($application->status, [9, 10, 11]))
    <div class="mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Sokongan Dan Ulasan</h5>
        <small class="text-muted">
            Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
        </small>
    </div>
    <hr class="mb-3">

    <div id="semakanSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_ppl_result_completed" id="completed_ppl"
                    value="1"
                    {{ old('is_ppl_result_completed', $interview?->is_ppl_result_completed ?? 1) == 1 ? 'checked' : '' }}
                    {{ $isReadonlyPPL ? 'disabled' : '' }}>
                <label class="form-check-label" for="completed_ppl">Lengkap</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_ppl_result_completed" id="not_completed_ppl"
                    value="0"
                    {{ old('is_ppl_result_completed', $interview?->is_ppl_result_completed) == 0 ? 'checked' : '' }}
                    {{ $isReadonlyPPL ? 'disabled' : '' }}>
                <label class="form-check-label" for="not_completed_ppl">Tidak Lengkap</label>
            </div>
        </div>
    </div>

    <div id="sokonganSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_ppl" id="approved_ppl"
                    value="approved"
                    {{ old('interview_result_ppl', $interview?->interview_result_ppl ?? 'approved') == 'approved' ? 'checked' : '' }}
                    {{ $isReadonlyPPL ? 'disabled' : '' }}>
                <label class="form-check-label" for="approved_ppl">Sokong</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_ppl" id="rejected_ppl"
                    value="rejected"
                    {{ old('interview_result_ppl', $interview?->interview_result_ppl) == 'rejected' ? 'checked' : '' }}
                    {{ $isReadonlyPPL ? 'disabled' : '' }}>
                <label class="form-check-label" for="rejected_ppl">Tidak Sokong</label>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ulasan</label>
        <textarea name="interview_remarks_ppl" class="form-control" rows="5"
            placeholder="Sila tulis ulasan anda di sini..." {{ $isReadonlyPPL ? 'readonly' : '' }} required>{{ old('interview_remarks_ppl', $interview?->interview_remarks_ppl) }}</textarea>
    </div>
@endif
@if (in_array($application->status, [15, 16]))
    <div class="mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Sokongan Dan Ulasan</h5>
        <small class="text-muted">
            Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
        </small>
    </div>
    <hr class="mb-3">

    <div id="semakanSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_kcl_result_completed" id="completed_kcl"
                    value="1"
                    {{ old('is_kcl_result_completed', $interview?->is_kcl_result_completed ?? 1) == 1 ? 'checked' : '' }}
                    {{ $isReadonlyKCL ? 'disabled' : '' }}>
                <label class="form-check-label" for="completed_kcl">Lengkap</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_kcl_result_completed" id="not_completed_kcl"
                    value="0"
                    {{ old('is_kcl_result_completed', $interview?->is_kcl_result_completed) == 0 ? 'checked' : '' }}
                    {{ $isReadonlyKCL ? 'disabled' : '' }}>
                <label class="form-check-label" for="not_completed_kcl">Tidak Lengkap</label>
            </div>
        </div>
    </div>

    <div id="sokonganSection">
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_kcl" id="approved_kcl"
                    value="approved"
                    {{ old('interview_result_kcl', $interview?->interview_result_kcl ?? 'approved') == 'approved' ? 'checked' : '' }}
                    {{ $isReadonlyKCL ? 'disabled' : '' }}>
                <label class="form-check-label" for="approved_kcl">Sokong</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="interview_result_kcl" id="rejected_kcl"
                    value="rejected"
                    {{ old('interview_result_kcl', $interview?->interview_result_kcl) == 'rejected' ? 'checked' : '' }}
                    {{ $isReadonlyKCL ? 'disabled' : '' }}>
                <label class="form-check-label" for="rejected_kcl">Tidak Sokong</label>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ulasan</label>
        <textarea name="interview_result_kcl_remarks" class="form-control" rows="5"
            placeholder="Sila tulis ulasan anda di sini..." {{ $isReadonlyKCL ? 'readonly' : '' }} required>{{ old('interview_result_kcl_remarks', $interview?->interview_result_kcl_remarks) }}</textarea>
    </div>
@endif
@if (in_array($application->status, [17, 18]))
    <div class="mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
        <small class="text-muted">
            Pilih hasil semakan dan nyatakan ulasan. Keputasan hanya diperlukan jika semakan adalah lengkap.
        </small>
    </div>
    <hr class="mb-3">
    <div class="mb-3">
        <label class="form-label fw-bold">Jana & Cetak Surat Beserta Laporan:</label>
        <br>

        <a href="{{ route('permohonanLesenSampan.internal.boat.letter.download', $application->id) }}" class="btn btn-success btn-sm"
            style="font-weight: 600;" title="Jana & Cetak PDF" target="_blank">
            <i class="fas fa-file-pdf"></i> Jana & Cetak Surat Beserta Laporan
        </a>
    </div>
    <div class="mb-3">
        <label class="form-label">Keputusan Akhir:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="final_result" id="approved_final" value="approved"
                {{ old('final_result', $interview?->final_result) == 'approved' ? 'checked' : '' }}
                {{ $isReadonlyFinal ? 'disabled' : '' }}>
            <label class="form-check-label" for="approved_final">Diluluskan</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="final_result" id="rejected_final" value="rejected"
                {{ old('final_result', $interview?->final_result) == 'rejected' ? 'checked' : '' }}
                {{ $isReadonlyFinal ? 'disabled' : '' }}>
            <label class="form-check-label" for="rejected_final">Tidak Diluluskan</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="final_result" id="reserved_final" value="reserved"
                {{ old('final_result', $interview?->final_result) == 'reserved' ? 'checked' : '' }}
                {{ $isReadonlyFinal ? 'disabled' : '' }}>
            <label class="form-check-label" for="reserved_final">Diluluskan (Simpanan)</label>
        </div>
    </div>

    <div class="mb-3" style="max-width: 40%;">
        <label class="form-label">No. Rujukan Surat Kelulusan:</label>
        <input type="text" name="app_ref_no" class="form-control"
            value="{{ old('app_ref_no', $interview?->app_ref_no) }}"
            placeholder="Sila masukkan no. rujukan surat kelulusan" {{ $isReadonlyFinal ? 'readonly' : '' }}>
    </div>

    <div class="mb-3">
        <label class="form-label">Surat Kelulusan:</label>
        <div>
            @if (!empty($interview?->approval_letter))
                <div class="d-flex align-items-center mb-2" style="max-width: 40%;">
                    <input type="text" class="form-control me-2"
                        value="{{ basename($interview?->approval_letter) }}" readonly
                        style="background-color: #e9ecef;">
                    <a href="{{ Storage::url($interview?->approval_letter) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm" title="Lihat / Muat Turun">
                        <i class="fas fa-search"></i>
                    </a>
                </div>
            @endif
            @if (!$isReadonlyFinal && empty($interview?->approval_letter))
                <input type="file" id="approval_letter" name="approval_letter" class="form-control mb-2"
                    accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="max-width: 40%;">
            @endif
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Senarai Keputusan Permohonan:</label>
        <div>
            @if (!empty($interview?->application_list))
                <div class="d-flex align-items-center mb-2" style="max-width: 40%;">
                    <input type="text" class="form-control me-2"
                        value="{{ basename($interview?->application_list) }}" readonly
                        style="background-color: #e9ecef;">
                    <a href="{{ Storage::url($interview?->application_list) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm" title="Lihat / Muat Turun">
                        <i class="fas fa-search"></i>
                    </a>
                </div>
            @endif
            @if (!$isReadonlyFinal && empty($interview?->application_list))
                <input type="file" id="application_list" name="application_list" class="form-control mb-2"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.csv" style="max-width: 40%;">
            @endif
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ulasan</label>
        <textarea name="final_remarks" class="form-control" rows="5" placeholder="Sila tulis ulasan anda di sini..."
            {{ $isReadonlyFinal ? 'readonly' : '' }} required>{{ old('final_remarks', $interview?->final_remarks) }}</textarea>
    </div>
@endif
