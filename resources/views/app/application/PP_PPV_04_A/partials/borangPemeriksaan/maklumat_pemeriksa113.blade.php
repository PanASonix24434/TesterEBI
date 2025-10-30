@php
    $meetingDate = old('date_meeting', optional($laporan?->date_meeting)->format('Y-m-d'));
    $meetingTime = old('time_meeting', optional($laporan?->time_meeting)->format('H:i'));
@endphp

<div class="mb-3">
    <h5 class="mb-0">Maklumat Pemeriksaan</h5>
    <small class="text-muted">Sila lengkapkan maklumat pemeriksaan vesel di bawah.</small>
    <hr>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Tarikh <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="date"
                        name="date_meeting"
                        class="form-control"
                        value="{{ $meetingDate }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Masa <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="time"
                        name="time_meeting"
                        class="form-control"
                        value="{{ $meetingTime }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tempat <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="text"
                        name="location"
                        class="form-control"
                        placeholder="Lokasi"
                        value="{{ old('location', $laporan->location ?? '') }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Pangkalan <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="text"
                        name="base"
                        class="form-control"
                        placeholder="Pangkalan"
                        value="{{ old('base', $laporan->base ?? '') }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Nama Pegawai Pemeriksa <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="text"
                        name="officer_incharge"
                        class="form-control"
                        placeholder="Nama Pegawai"
                        value="{{ old('officer_incharge', $laporan->officer_incharge ?? '') }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tempat Bertugas <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="text"
                        name="place_incharge"
                        class="form-control"
                        placeholder="Tempat Bertugas"
                        value="{{ old('place_incharge', $laporan->place_incharge ?? '') }}"
                        required
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Jawatan <span class="text-danger">*</span></td>
                <td>
                    <input
                        type="text"
                        name="officer_position"
                        class="form-control"
                        placeholder="Jawatan"
                        value="{{ old('officer_position', $laporan->officer_position ?? '') }}"
                        required
                    >
                </td>
            </tr>
        </tbody>
    </table>
</div>
