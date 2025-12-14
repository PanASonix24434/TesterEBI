@php
    /** @var \App\Models\PP_PPV_04_A\ppv04aVesselApplication $application */
    /** @var \Illuminate\Support\Collection|\App\Models\PP_PPV_04_A\ppv04aVesselExtraFile[]|null $extraFiles */

    // If the parent view/controller didn't pass $extraFiles,
    // derive it from the application relationship.
    if (!isset($extraFiles)) {
        if (method_exists($application, 'extraFiles')) {
            // If already eager-loaded, reuse it; otherwise lazy-load.
            if ($application->relationLoaded('extraFiles')) {
                $extraFiles = $application->getRelation('extraFiles');
            } else {
                $extraFiles = $application->extraFiles()->get();
            }
        } else {
            $extraFiles = collect();
        }
    }

    // Normalise to a collection
    $extraFiles   = $extraFiles ?? collect();
    $hasExtraFiles = $extraFiles->isNotEmpty();
@endphp


{{-- Dokumen Permohonan --}}
<h4 class="mb-4">Dokumen Permohonan</h4>

<div class="table-responsive">
    <table class="table table-borderless align-middle mb-0">
        <tbody>
            {{-- GA / SGA --}}
            <tr>
                <td class="fw-bold" style="width: 350px;">
                    Dokumen Pelan Lakaran Vesel (SGA)
                </td>
                <td>
                    @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                        <a href="{{ route('permohonan-vesel.semakan-dokumen.viewDocument', [
                                'uuid'  => $application->id,
                                'field' => 'general_arrangement_path',
                            ]) }}"
                           target="_blank"
                           class="btn btn-primary btn-sm">
                            Lihat Dokumen
                        </a>
                    @else
                        <span class="text-muted">Tiada fail dimuatnaik</span>
                    @endif
                </td>
            </tr>

            {{-- Surat Tempahan Limbungan --}}
            <tr>
                <td class="fw-bold">
                    Dokumen Surat Tempahan Limbungan
                </td>
                <td>
                    @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                        <a href="{{ route('permohonan-vesel.semakan-dokumen.viewDocument', [
                                'uuid'  => $application->id,
                                'field' => 'appointment_shipyard_letter_path',
                            ]) }}"
                           target="_blank"
                           class="btn btn-primary btn-sm">
                            Lihat Dokumen
                        </a>
                    @else
                        <span class="text-muted">Tiada fail dimuatnaik</span>
                    @endif
                </td>
            </tr>

            {{-- Cadangan Limbungan --}}
            <tr>
                <td class="fw-bold">
                    Cadangan Limbungan
                </td>
                <td>
                    <span>{{ $application->shipyard ?? '-' }}</span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

{{-- Dokumen Tambahan --}}
<h4 class="mb-4 mt-5">Dokumen Tambahan</h4>

<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th style="width: 60px;">Bil.</th>
                <th>Nama Fail</th>
                <th style="width: 160px;">Fail</th>
            </tr>
        </thead>
        <tbody>
            @if ($hasExtraFiles)
                @foreach ($extraFiles as $index => $file)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $file->file_name }}</td>
                        <td>
                            <a href="{{ route('permohonan-vesel.semakan-dokumen.viewExtraFile', ['path' => base64_encode($file->file_path)]) }}"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-primary btn-sm">
                                Lihat Dokumen
                            </a>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Tiada dokumen tambahan
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>





{{-- <h4 class="mb-4">Dokumen Permohonan</h4>
<div class="table-responsive">
    <table class="table table-borderless align-middle mb-0">
        <tbody>
            <tr>
                <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel (SGA)</td>
                <td>
                    @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                        <a href="{{ route('permohonan-vesel.semakan-dokumen.viewDocument', ['uuid' => $application->id, 'field' => 'general_arrangement_path']) }}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>
                    @else
                        <span class="text-muted">Tiada fail dimuatnaik</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                <td>
                    @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                        <a href="{{ route('permohonan-vesel.semakan-dokumen.viewDocument', ['uuid' => $application->id, 'field' => 'appointment_shipyard_letter_path']) }}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>
                    @else
                        <span class="text-muted">Tiada file dimuatnaik</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-bold">Cadangan Limbungan</td>
                <td>
                    <span>{{ $application->shipyard ?? '-' }}</span>
                </td>
            </tr>
        </tbody>
    </table>
</div> --}}
