<h4 class="mb-4">Dokumen Permohonan</h4>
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
</div>
