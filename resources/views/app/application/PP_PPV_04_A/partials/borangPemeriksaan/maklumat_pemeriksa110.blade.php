@php
    $inspectionDateValue = old('inspection_date', optional($pemantauan?->inspection_date)->format('Y-m-d'));
    $inspectionTimeStored = old('inspection_time', $pemantauan?->inspection_time);
    if (!empty($inspectionTimeStored) && strlen($inspectionTimeStored) === 8) {
        try {
            $inspectionTimeValue = \Carbon\Carbon::createFromFormat('H:i:s', $inspectionTimeStored)->format('H:i');
        } catch (\Exception $exception) {
            $inspectionTimeValue = $inspectionTimeStored;
        }
    } else {
        $inspectionTimeValue = $inspectionTimeStored;
    }
    $inspectionPlaceValue = old('inspection_place', $pemantauan->inspection_place ?? '');
    $baseIdValue = old('base_id', $pemantauan->base_id ?? '');
    $inspectorNameValue = old('inspector_name', $pemantauan->inspector_name ?? '');
    $inspectorWorkplaceValue = old('inspector_workplace', $pemantauan->inspector_workplace ?? '');
    $inspectorPositionValue = old('inspector_position', $pemantauan->inspector_position ?? '');
@endphp

<div class="mb-3">
    <h5 class="mb-0">Maklumat Pemeriksaan</h5>
    <small class="text-muted">Sila lengkapkan maklumat pemeriksaan vesel di bawah.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Tarikh <span class="text-danger">*</span></td>
                <td>
                    <input type="date"
                           name="inspection_date"
                           class="form-control"
                           min="1900-01-01"
                           value="{{ $inspectionDateValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Masa <span class="text-danger">*</span></td>
                <td>
                    <input type="time"
                           name="inspection_time"
                           class="form-control"
                           value="{{ $inspectionTimeValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tempat <span class="text-danger">*</span></td>
                <td>
                    <input type="text"
                           name="inspection_place"
                           class="form-control"
                           placeholder="Contoh: Limbungan ABC"
                           value="{{ $inspectionPlaceValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Pangkalan <span class="text-danger">*</span></td>
                <td>
                    <input type="text"
                           name="base_id"
                           class="form-control"
                           placeholder="Contoh: Pelabuhan Klang"
                           value="{{ $baseIdValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Nama Pegawai Pemeriksa <span class="text-danger">*</span></td>
                <td>
                    <input type="text"
                           name="inspector_name"
                           class="form-control"
                           placeholder="Contoh: Encik Ahmad"
                           value="{{ $inspectorNameValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tempat Bertugas <span class="text-danger">*</span></td>
                <td>
                    <input type="text"
                           name="inspector_workplace"
                           class="form-control"
                           placeholder="Contoh: Pejabat Perikanan Selangor"
                           value="{{ $inspectorWorkplaceValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Jawatan <span class="text-danger">*</span></td>
                <td>
                    <input type="text"
                           name="inspector_position"
                           class="form-control"
                           placeholder="Contoh: Pegawai Laut Kanan"
                           value="{{ $inspectorPositionValue }}">
                </td>
            </tr>
        </tbody>
    </table>
</div>
