{{-- Tab Dokumen --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Dokumen Dimuat Naik</h6>
    </div>
    <div class="card-body">
        @php
            $hasDocuments = false;
        @endphp

        @if ($application->resit_pembelian_enjin)
            @php 
                $hasDocuments = true;
                // Remove 'public/' prefix if exists
                $enjinPath = str_replace('public/', '', $application->resit_pembelian_enjin);
            @endphp
            <div class="mb-3">
                <strong>Resit Pembelian Enjin:</strong><br>
                <a href="{{ asset('storage/' . $enjinPath) }}" target="_blank" class="btn btn-sm mt-2" style="background-color: #40e0d0; border-color: #40e0d0; color: white;">
                    <i class="fas fa-download"></i> Muat Turun
                </a>
            </div>
        @endif

        @if ($application->resit_pembelian_bot)
            @php 
                $hasDocuments = true;
                $botPath = str_replace('public/', '', $application->resit_pembelian_bot);
            @endphp
            <div class="mb-3">
                <strong>Resit Pembelian Bot:</strong><br>
                <a href="{{ asset('storage/' . $botPath) }}" target="_blank" class="btn btn-sm mt-2" style="background-color: #40e0d0; border-color: #40e0d0; color: white;">
                    <i class="fas fa-download"></i> Muat Turun
                </a>
            </div>
        @endif

        @if ($application->dokumen_jual_beli)
            @php 
                $hasDocuments = true;
                $jualBeliPath = str_replace('public/', '', $application->dokumen_jual_beli);
            @endphp
            <div class="mb-3">
                <strong>Dokumen Jual Beli:</strong><br>
                <a href="{{ asset('storage/' . $jualBeliPath) }}" target="_blank" class="btn btn-sm mt-2" style="background-color: #40e0d0; border-color: #40e0d0; color: white;">
                    <i class="fas fa-download"></i> Muat Turun
                </a>
            </div>
        @endif

        @if ($application->payment_receipt_path)
            @php 
                $hasDocuments = true;
                $receiptPath = str_replace('public/', '', $application->payment_receipt_path);
            @endphp
            <div class="mb-3">
                <strong>Resit Bayaran:</strong><br>
                <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn btn-sm mt-2" style="background-color: #40e0d0; border-color: #40e0d0; color: white;">
                    <i class="fas fa-download"></i> Muat Turun
                </a>
            </div>
        @endif

        @if (!$hasDocuments)
            <p class="text-muted">Tiada dokumen dimuat naik.</p>
        @endif
    </div>
</div>
