{{-- Laporan LPI Tab Content - Reusable Partial --}}
{{-- Usage: @include('app.skl.terpakai._partials.laporan-lpi-tab', ['application' => $application, 'readOnly' => false]) --}}

@php
    $isReadOnly = $readOnly ?? false;  // Default to false (FA can edit), set to true for other roles
@endphp

<div class="info-section">
    <h6 class="info-section-title">Rekod Pemeriksaan Vesel</h6>
    <p class="info-section-subtitle">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</p>

    <div class="table-responsive mt-4">
        <table class="table table-bordered" style="border: 1px solid #dee2e6;">
            <thead style="background-color: #d4c5f9; color: #333;">
                <tr>
                    <th class="text-center" style="width: 50px; font-weight: 600;">Bil.</th>
                    <th style="font-weight: 600;">No. Pendaftaran Vesel</th>
                    <th class="text-center" style="font-weight: 600;">Tarikh Pemeriksaan</th>
                    <th class="text-center" style="font-weight: 600;">Tarikh Sah Pemeriksaan</th>
                    <th style="font-weight: 600;">Pegawai Pemeriksa</th>
                    <th class="text-center" style="width: 120px; font-weight: 600;">Status</th>
                    <th class="text-center" style="width: 120px; font-weight: 600;">Laporan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Get LPI record for this application
                    $lpiRecord = \App\Models\BorangLpiTerpakai::where('application_id', $application->id)->first();
                @endphp

                @if($lpiRecord)
                <tr style="background-color: #fff;">
                    <td class="text-center" style="vertical-align: middle;">1</td>
                    <td style="vertical-align: middle;">{{ $application->no_pendaftaran_vesel_1 ?? '-' }}</td>
                    <td class="text-center" style="vertical-align: middle;">
                        @if($application->lpi_1_inspection_date)
                            {{ \Carbon\Carbon::parse($application->lpi_1_inspection_date)->locale('ms')->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center" style="vertical-align: middle;">
                        @if($lpiRecord->verified_date)
                            {{ \Carbon\Carbon::parse($lpiRecord->verified_date)->locale('ms')->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($lpiRecord->inspector_id)
                            {{ $lpiRecord->inspector->name ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center" style="vertical-align: middle;">
                        @if($lpiRecord->status === 'completed' && $lpiRecord->inspection_result === 'lulus')
                            <span class="badge" style="background-color: #28a745; color: white; padding: 6px 18px; border-radius: 15px; font-weight: 500; font-size: 12px;">Lulus</span>
                        @elseif($lpiRecord->status === 'completed' && $lpiRecord->inspection_result === 'gagal')
                            <span class="badge" style="background-color: #dc3545; color: white; padding: 6px 18px; border-radius: 15px; font-weight: 500; font-size: 12px;">Gagal</span>
                        @else
                            <span class="badge" style="background-color: #ffc107; color: #000; padding: 6px 18px; border-radius: 15px; font-weight: 500; font-size: 12px;">Dalam Proses</span>
                        @endif
                    </td>
                    <td class="text-center" style="vertical-align: middle;">
                        {{-- Show view button if LPI record exists (FAD can view anytime) --}}
                        <a href="{{ route('permohonanperolehanveselskl.terpakai.fa.borang-lpi.show', $lpiRecord->id) }}"
                           class="btn btn-sm"
                           style="background-color: #5a4db8; color: white; padding: 8px 12px; margin-right: 5px; border-radius: 6px; border: none;"
                           title="Lihat Laporan">
                            <i class="fas fa-search"></i>
                        </a>

                        {{-- Show download button only if LPI is completed --}}
                        @if($lpiRecord->status === 'completed')
                        <a href="{{ route('permohonanperolehanveselskl.terpakai.fa.borang-lpi.print', $lpiRecord->id) }}"
                           target="_blank"
                           class="btn btn-sm"
                           style="background-color: #17a2b8; color: white; padding: 8px 12px; border-radius: 6px; border: none;"
                           title="Muat Turun Laporan">
                            <i class="fas fa-download"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @else
                <tr style="background-color: #fff;">
                    <td colspan="7" class="text-center text-muted" style="padding: 30px; vertical-align: middle;">
                        <i class="fas fa-info-circle me-2"></i>Tiada rekod pemeriksaan bagi vesel ini.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
