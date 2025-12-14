<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Perakuan
</h6>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="form-check d-inline-block text-start">
            <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" value="1"
                @if (!empty($application->agree_terms)) checked disabled
                @else
                    required @endif>
            <label class="form-check-label fw-bold" for="agree_terms" style="display: inline;">
                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                undang-undang boleh dikenakan ke atas saya.
            </label>
            <div class="invalid-feedback d-block"></div>
        </div>
    </div>
</div>

@if (session('interview_no') && !empty($application))
    <div class="modal fade" id="interviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Notifikasi</h5>
                    <a href="{{ route('permohonanLesenSampan.index') }}" class="btn-close" aria-label="Close"></a>
                </div>
                <div class="modal-body">
                    <p><strong>Tahniah!</strong> Permohonan anda telah berjaya dihantar dan maklumat permohonan anda
                        telah dihantar ke e-mel berdaftar <strong>{{ $application->owner_email }}</strong>.</p>
                    <p>Nombor giliran anda sekarang adalah <strong>{{ session('interview_no') }}</strong>.</p>
                    <p>Mohon tuan/puan menunggu sehingga giliran nombor giliran tuan/puan dipanggil untuk sesi temuduga.
                    </p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('permohonanLesenSampan.index') }}" class="btn btn-primary">Tutup</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var interviewModal = new bootstrap.Modal(document.getElementById('interviewModal'));
            interviewModal.show();
        });
    </script>
@endif
