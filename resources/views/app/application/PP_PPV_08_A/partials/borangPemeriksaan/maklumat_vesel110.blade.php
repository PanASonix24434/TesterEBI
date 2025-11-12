@php
    $udvLengthValue = old('udv_length', $pemantauan->udv_length ?? '');
    $udvWidthValue = old('udv_width', $pemantauan->udv_width ?? '');
    $udvDepthValue = old('udv_depth', $pemantauan->udv_depth ?? '');
    $udvTonnageValue = old('udv_tonnage', $pemantauan->udv_tonnage ?? '');
    $ugvAValue = old('ugv_a', $pemantauan->ugv_a ?? '');
    $ugvBValue = old('ugv_b', $pemantauan->ugv_b ?? '');
    $ugvCValue = old('ugv_c', $pemantauan->ugv_c ?? '');
    $ugvDValue = old('ugv_d', $pemantauan->ugv_d ?? '');
    $ugvEValue = old('ugv_e', $pemantauan->ugv_e ?? '');
    $ugvFValue = old('ugv_f', $pemantauan->ugv_f ?? '');
@endphp

<div class="mb-3">
    <h5 class="mb-0">Ukuran Dimensi Vesel (UDV)</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table-bordered muted mb-0 mt-3 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Panjang (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" min="0" name="udv_length" placeholder="Panjang" value="{{ $udvLengthValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" min="0" name="udv_width" placeholder="Lebar" value="{{ $udvWidthValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" min="0" name="udv_depth" placeholder="Dalam" value="{{ $udvDepthValue }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Muatan (GRT)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" min="0" name="udv_tonnage" placeholder="GRT" value="{{ $udvTonnageValue }}">
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5 class="mb-0">Ukuran Geometri Vesel (UGV)</h5>
    <small class="text-muted">Sila masukkan ukuran geometri vesel di bawah.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">A (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_a" placeholder="Ukuran A" value="{{ $ugvAValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_b" placeholder="Ukuran B" value="{{ $ugvBValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_c" placeholder="Ukuran C" value="{{ $ugvCValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_d" placeholder="Ukuran D" value="{{ $ugvDValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_e" placeholder="Ukuran E" value="{{ $ugvEValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td><input class="form-control" type="number" step="0.01" min="0" name="ugv_f" placeholder="Ukuran F" value="{{ $ugvFValue }}"></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="table-primary">Gambar Keseluruhan <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_1_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->vessel_picture_1_path))
                        @php $ext = pathinfo($pemantauan->vessel_picture_1_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_1_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Sisi Kiri <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_2_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->vessel_picture_2_path))
                        @php $ext = pathinfo($pemantauan->vessel_picture_2_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_2_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_3_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->vessel_picture_3_path))
                        @php $ext = pathinfo($pemantauan->vessel_picture_3_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_3_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Hadapan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_front_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->vessel_picture_front_path))
                        @php $ext = pathinfo($pemantauan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_front_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Belakang</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_back_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->vessel_picture_back_path))
                        @php $ext = pathinfo($pemantauan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>
