{{-- Basic Info Partial --}}
<style>
.basic-info-field {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 8px 12px;
    color: #495057;
    font-weight: 500;
}
.basic-info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
    font-size: 14px;
}
</style>


    <div class="card-body bg-white">
        <div class="row">
            {{-- Left Column --}}
            <div class="col-md-6">
                {{-- No. Pendaftaran Vesel --}}
                <div class="mb-3">
                    <div class="basic-info-label">No. Pendaftaran Vesel</div>
                    <div class="basic-info-field">{{ $application->generated_vessel_no ?? '-' }}</div>
                </div>

                {{-- Nama Pemilik --}}
                <div class="mb-3">
                    <div class="basic-info-label">Nama Pemilik</div>
                    <div class="basic-info-field">{{ strtoupper($application->applicant->name ?? '-') }}</div>
                </div>

                {{-- No. Rujukan --}}
                <div class="mb-3">
                    <div class="basic-info-label">No. Rujukan</div>
                    <div class="basic-info-field">{{ $application->id ?? '-' }}</div>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="col-md-6">
                {{-- Di Mohon Oleh --}}
                <div class="mb-3">
                    <div class="basic-info-label">Di Mohon Oleh</div>
                    <div class="basic-info-field">PEMOHON : {{ strtoupper($application->applicant->name ?? '-') }}</div>
                </div>

                {{-- No. Kad Pengenalan / No. Pendaftaran Syarikat --}}
                <div class="mb-3">
                    <div class="basic-info-label">No. Kad Pengenalan / No. Pendaftaran Syarikat</div>
                    <div class="basic-info-field">{{ $application->applicant->ic_number ?? '-' }}</div>
                </div>

                {{-- Tarikh Permohonan --}}
                <div class="mb-3">
                    <div class="basic-info-label">Tarikh Permohonan</div>
                    <div class="basic-info-field">{{ $application->created_at ? $application->created_at->format('Y-m-d H:i:s') : '-' }}</div>
                </div>
            </div>
        </div>
    </div>
