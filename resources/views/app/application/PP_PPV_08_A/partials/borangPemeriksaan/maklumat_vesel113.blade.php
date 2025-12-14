<div class="mb-4">
    <h5 class="mb-0">Ukuran Dimensi Vesel (UDV)</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Panjang (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_length"
                        placeholder="Panjang"
                        value="{{ old('udv_length', $laporan->udv_length ?? '') }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_width"
                        placeholder="Lebar"
                        value="{{ old('udv_width', $laporan->udv_width ?? '') }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_depth"
                        placeholder="Dalam"
                        value="{{ old('udv_depth', $laporan->udv_depth ?? '') }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Muatan (GRT)</td>
                <td>
                    <input
                        class="form-control"
                        type="text"
                        name="udv_tonnage"
                        placeholder="GRT"
                        value="{{ old('udv_tonnage', $laporan->udv_tonnage ?? '') }}"
                        readonly
                    >
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-4">
    <h5 class="mb-0">Ukuran Geometri Vesel (UGV)</h5>
    <small class="text-muted">Sila masukkan ukuran geometri vesel di bawah.</small>
    <hr>

    <div class="mb-3">
        <a href="{{ route('permohonan-vesel.kemajuan-100.view-pdf', ['file' => 'UGV.pdf']) }}" target="_blank">
            Panduan Ukuran UGV
        </a>
    </div>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">A (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_a" placeholder="Ukuran A" value="{{ old('ugv_a', $laporan->ugv_a ?? '') }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_b" placeholder="Ukuran B" value="{{ old('ugv_b', $laporan->ugv_b ?? '') }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_c" placeholder="Ukuran C" value="{{ old('ugv_c', $laporan->ugv_c ?? '') }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_d" placeholder="Ukuran D" value="{{ old('ugv_d', $laporan->ugv_d ?? '') }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_e" placeholder="Ukuran E" value="{{ old('ugv_e', $laporan->ugv_e ?? '') }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="ugv_f" placeholder="Ukuran F" value="{{ old('ugv_f', $laporan->ugv_f ?? '') }}">
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-4">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="table-primary">Gambar Keseluruhan <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_overall_path" accept="image/*">
                    @if($laporan && $laporan->vessel_picture_overall_path)
                        @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Sisi Kiri <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_left_path" accept="image/*">
                    @if($laporan && $laporan->vessel_picture_left_path)
                        @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_right_path" accept="image/*">
                    @if($laporan && $laporan->vessel_picture_right_path)
                        @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Hadapan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_front_path" accept="image/*">
                    @if($laporan && $laporan->vessel_picture_front_path)
                        @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_front_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Belakang</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_back_path" accept="image/*">
                    @if($laporan && $laporan->vessel_picture_back_path)
                        @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
