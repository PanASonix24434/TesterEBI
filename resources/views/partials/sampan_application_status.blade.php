@php
    use App\Enums\SampanApplication\ApplicationStatus;
@endphp

@switch($application->status)
    @case(ApplicationStatus::DIBUAT_PEMOHON)
        {{ ApplicationStatus::toString($application->status) }}
        @break

    @case(ApplicationStatus::DISEMAK_FAD)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Dokumen {{ $application->fad_approval == 1 ? 'Lengkap' : 'Tidak Lengkap' }}</li>
            <li>Komen: <i>{{ $application->fad_comment }}</i></li>
            @if ($application->fad_approval == 1)
                <li>Menunggu tindakan pemohon (Borang Akujanji)</li>
            @endif
        </ul>
        @break

    @case(ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Borang Akujanji Diisi</li>
        </ul>
        @break

    @case(ApplicationStatus::TARIKH_LPI_DITETAPKAN)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Tarikh : {{ $application->lpi_set_date ?? '-' }}</li>
        </ul>
        @break

    @case(ApplicationStatus::TARIKH_LPI_DISAHKAN)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Tarikh LPI Disahkan: {{ $application->lpi_set_date ?? '-' }}</li>
            <li>FAD dipilih: {{ $application->assignedFad?->name ?? '-' }}</li>
        </ul>
        @break

    @case(ApplicationStatus::LAPORAN_LPI_DIISI)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Diisi Oleh FAD : {{ $application->assignedFad?->name ?? '-' }}</li>
        </ul>
        @break

    @case(ApplicationStatus::DISEMAK_KDP)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Dokumen {{ $application->kdp_review == 1 ? 'Lengkap' : 'Tidak Lengkap' }}</li>
            <li>Permohonan {{ $application->kdp_support == 1 ? 'Disokong' : 'Tidak Disokong' }}</li>
            <li>Komen: <i>{{ $application->kdp_comment }}</i></li>
            @if ($application->kdp_review == 1 && $application->kdp_support == 1)
                <li>Menunggu tindakan pemohon (Setuju No Vesel)</i></li>
            @endif
        </ul>
        @break

    @case(ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>No Vesel {{ !$application->applicant_agree_vessel_no ? 'Tidak' : '' }} Dipersetujui</li>
            <li>No Vesel : {{ $application->generated_vessel_no }}</li>

        </ul>
        @break

    @case(ApplicationStatus::KEPUTUSAN_PPN)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
                @switch($application->ppn_decision)
                    @case(1)
                        <li>Permohonan Lulus</li>
                    <li>No Pin Dihantar</li>
                        @break

                    @case(0)
                        <li>Permohonan Tidak Lulus</li>
                        @break

                    @case(-1)
                        <li>Permohonan Tidak Lengkap</li>
                        @break

                    @default
                        <li>-</li>
                @endswitch
        </ul>
        @break

    @case(ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
                @switch($application->ppn_decision)
                    @case(1)
                        <li>Permohonan Lulus</li>
                    <li>No Pin Dihantar</li>
                        @break

                    @case(0)
                        <li>Permohonan Tidak Lulus</li>
                        @break

                    @case(-1)
                        <li>Permohonan Tidak Lengkap</li>
                        @break

                    @default
                        <li>-</li>
                @endswitch
        </ul>
        @break

    @case(ApplicationStatus::NO_SSD_DISERAH_KDP)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
        </ul>
        @break

    @case(ApplicationStatus::RESIT_BAYARAN_FAD)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>
                No Resit Bayaran: {{ $application->payment_receipt_no }}
            </li>
            
            <li>
                Item Bayaran:
                <ul class="mb-0">
                    @forelse ($application->paymentReceiptItems as $item)
                        <li>{{ $item->item_name }} - RM {{ number_format($item->item_cost, 2) }}</li>
                    @empty
                        <li>Tiada item bayaran</li>
                    @endforelse
                </ul>
            </li>

        </ul>
        @break

    @case(ApplicationStatus::BAYARAN_DISAHKAN_KDP)
        {{ ApplicationStatus::toString($application->status) }}        
        <ul class="mb-0">
            <li>
                Nombor lesen SSD baru: {{ $application->new_ssd_license_no}}
            </li>

        </ul>
        @break

    @case(ApplicationStatus::KAD_DICETAK_KDP)
        {{ ApplicationStatus::toString($application->status) }}
        @break

    @case(ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP)
        {{ ApplicationStatus::toString($application->status) }}
        @break

    @case(ApplicationStatus::PERMOHONAN_SELESAI)
        {{ ApplicationStatus::toString($application->status) }}
        @break

    @case(ApplicationStatus::RAYUAN_DIBUAT_PEMOHON)
        {{ ApplicationStatus::toString($application->status) }}        
        <ul class="mb-0">
        @php
            $isLpiValid = $application->lpi_date && \Carbon\Carbon::parse($application->lpi_date)->greaterThanOrEqualTo(now()->subMonths(6));
        @endphp

        <li>
            LPI {{ $isLpiValid ? 'Sah' : 'Tidak Sah' }}
        </li>

        <li>
            Tarikh LPI Terakhir: ({{ $application->lpi_date }})
        </li>

        @if (!$isLpiValid)
            <li>Menunggu tindakan pemohon (Borang Akujanji)</li>
        @endif


        </ul>
        @break

    @case(ApplicationStatus::RAYUAN_DISEMAK_PPL)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Dokumen {{ $application->ppl_review == 1 ? 'Lengkap' : 'Tidak Lengkap' }}</li>
            <li>Permohonan {{ $application->ppl_support == 1 ? 'Disokong' : 'Tidak Disokong' }}</li>
            <li>Komen: <i>{{ $application->ppl_comment }}</i></li>
        </ul>
        @break

    @case(ApplicationStatus::RAYUAN_DISEMAK_KCL)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            <li>Dokumen {{ $application->kcl_review == 1 ? 'Lengkap' : 'Tidak Lengkap' }}</li>
            <li>Permohonan {{ $application->kcl_support == 1 ? 'Disokong' : 'Tidak Disokong' }}</li>
            <li>Komen: <i>{{ $application->kcl_comment }}</i></li>
        </ul>
        @break

        @case(ApplicationStatus::KEPUTUSAN_PKSPT)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            @switch($application->pkspt_decision)
                @case(1)
                    <li>Permohonan Lulus</li>
                    <li>No Pin Dihantar</li>
                    @break

                @case(0)
                    <li>Permohonan Tidak Lulus</li>
                    @break

                @case(-1)
                    <li>Permohonan Tidak Lengkap</li>
                    @break

                @default
                    <li>-</li>
            @endswitch
        </ul>
        @break


    @case(ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PKSPT)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">
            @switch($application->pkspt_decision)
                @case(1)
                        <li>Permohonan Lulus</li>
                    <li>No Pin Dihantar</li>
                        @break

                    @case(0)
                        <li>Permohonan Tidak Lulus</li>
                        @break

                    @case(-1)
                        <li>Permohonan Tidak Lengkap</li>
                        @break

                    @default
                        <li>-</li>
                @endswitch
        </ul>
        @break

    @case(ApplicationStatus::RAYUAN_DISEMAK_PPN)
        {{ ApplicationStatus::toString($application->status) }}
        <ul class="mb-0">

            <li>Dokumen {{ $application->ppn_review == 1 ? 'Lengkap' : 'Tidak Lengkap' }}</li>
            <li>Permohonan {{ $application->ppn_support == 1 ? 'Disokong' : 'Tidak Disokong' }}</li>
            <li>Komen: <i>{{ $application->ppn_comment }}</i></li>
        </ul>
        @break

    @default
        Status Tidak Diketahui
@endswitch
