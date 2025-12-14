<!-- Maklumat Vesel -->
<section id="maklumat-vesel" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
    <small class="text-muted">Butiran vesel pemohon (nama, no. pendaftaran, dll.)</small>
    <hr class="mb-0 mt-2">
</section>

<!-- Paku Penanda Lebar -->
<h10>1. Paku Penanda Lebar</h10>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Paku Penanda Lebar</td>
            <td>
                <select id="width_marker_nail" name="width_marker_nail" class="form-select" required>
                    <option value="">Silih Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->width_marker_nail == 1) selected @endif>Ada</option>
                    <option value="0" @if (optional($lpiVessel)->width_marker_nail == 0) selected @endif>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea id="width_marker_nail_comment" name="width_marker_nail_comment" class="form-control" rows="3" placeholder="Ulasan...">{{optional($lpiVessel)->width_marker_nail_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Rumah Kemudi -->
<div class="mt-8">
    <h10>2. Rumah Kemudi</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat dengan betul <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_true" name="pilot_house_paint_true" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->pilot_house_paint_true == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->pilot_house_paint_true == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat dengan terang <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_bright" name="pilot_house_paint_bright" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->pilot_house_paint_bright == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->pilot_house_paint_bright == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Kod Zon <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_has_zone_code" name="pilot_house_has_zone_code" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->pilot_house_has_zone_code == 1) selected @endif>Ada</option>
                    <option value="0" @if (optional($lpiVessel)->pilot_house_has_zone_code == 0) selected @endif>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Huruf Kod Zon <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="pilot_house_alphabet" name="pilot_house_alphabet" class="form-control" placeholder="Huruf Kod Zon" value="{{optional($lpiVessel)->pilot_house_alphabet}}">
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Di atas bumbung <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_on_roof" name="pilot_house_on_roof" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->pilot_house_on_roof == 1) selected @endif>Ada</option>
                    <option value="0" @if (optional($lpiVessel)->pilot_house_on_roof == 0) selected @endif>Tiada</option>
                </select>
            </td>
        </tr>
         <tr>
            <td colspan="2" class="table-primary">
                <textarea id="pilot_house_comment" name="pilot_house_comment" class="form-control" placeholder="Ulasan...">{{optional($lpiVessel)->pilot_house_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Tanda Penukul Besi -->
<div class="mt-8">
    <h10>3. Tanda Penukul Besi</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Tanda di Bahagian Haluan <span class="text-danger">*</span></td>
            <td>
                <select id="iron_hammer_marker" name="iron_hammer_marker" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->iron_hammer_marker == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->iron_hammer_marker == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Huruf Kod Tanda <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="iron_hammer_alphabet" name="iron_hammer_alphabet" class="form-control" placeholder="Huruf Kod Tanda" value="{{optional($lpiVessel)->iron_hammer_alphabet}}">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea id="iron_hammer_comment" name="iron_hammer_comment" class="form-control" rows="3" placeholder="Ulasan...">{{optional($lpiVessel)->iron_hammer_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- No. Pendaftaran Vesel -->
<div class="mt-8">
    <h10>4. No. Pendaftaran Vesel</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Ditebuk <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_punch" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->registration_number_is_punch == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->registration_number_is_punch == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat Dengan Terang <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_paint" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->registration_number_is_paint == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->registration_number_is_paint == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
          <tr>
            <td colspan="2" class="table-primary">
                <textarea name="registration_number_comment" class="form-control" rows="3" placeholder="Ulasan...">{{optional($lpiVessel)->registration_number_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<div class="mt-8">
    <h10>5. Tinplate</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Tinplate <span class="text-danger">*</span></td>
            <td>
                <select id="tinplate" name="tinplate" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->tinplate == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->tinplate == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">No. Tinplate <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="tinplate_no" name="tinplate_no" class="form-control" placeholder="Nombor Tinplate" value="{{optional($lpiVessel)->tinplate_no}}">
            </td>
        </tr>
    </tbody>
</table>

<!-- Quick Response (QR) Code -->
<div class="mt-8">
    <h10>6. Quick Response(QR) Code</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Dipasang</td>
            <td>
                <select class="form-select" name="has_qr_code" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->has_qr_code == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->has_qr_code == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Imbasan</td>
            <td>
                <select class="form-select" name="qr_code_is_working" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->qr_code_is_working == 1) selected @endif>Berfungsi</option>
                    <option value="0" @if (optional($lpiVessel)->qr_code_is_working == 0) selected @endif>Tidak Berfungsi</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar QR<span class="text-danger">*</span></td>
            @if ($lpiVessel && !empty($lpiVessel->qr_picture_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->qr_picture_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_qr.{{pathinfo($lpiVessel->qr_picture_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="qr_picture_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
         <tr>
            <td colspan="2" class="table-primary">
                <textarea name="qr_picture_comment" class="form-control" rows="3" placeholder="Ulasan...">{{optional($lpiVessel)->qr_picture_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Untuk vesel pukat tunda berlesen sahaja -->
<div class="mt-8">
    <h10>7. (Untuk vesel pukat tunda berlesen sahaja)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Jalur Putih di rumah kemudi</td>
            <td>
                <select class="form-select" name="has_white_stripes" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->has_white_stripes == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->has_white_stripes == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat Dengan Terang</td>
            <td>
                <select class="form-select" name="white_stripes_is_bright" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @if (optional($lpiVessel)->white_stripes_is_bright == 1) selected @endif>Ya</option>
                    <option value="0" @if (optional($lpiVessel)->white_stripes_is_bright == 0) selected @endif>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Bilangan <em>Net Drum</em></td>
            <td>
                <input type="number" name="net_drum_quantity" class="form-control" placeholder="Bilangan Net Drum" step="1" value="{{optional($lpiVessel)->net_drum_quantity}}">
            </td>
        </tr>
         <tr>
            <td colspan="2" class="table-primary">
                <textarea name="pukat_tunda_comment" class="form-control" rows="3" placeholder="Ulasan...">{{optional($lpiVessel)->pukat_tunda_comment}}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Ukuran Dimensi Vesel (UDV) -->
<div class="mt-8">
    <h10>8. Ukuran Dimensi Vesel (UDV)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Saiz</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-primary"> Panjang (m)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" class="form-control" name="length_udv" placeholder="Panjang (m)" value="{{optional($lpiVessel)->length_udv}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> Lebar (m)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" class="form-control" name="width_udv" placeholder="Lebar (m)" value="{{optional($lpiVessel)->width_udv}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> Dalam (m)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" class="form-control" name="depth_udv" placeholder="Dalam (m)" value="{{optional($lpiVessel)->depth_udv}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> Muatan (GRT)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" class="form-control" name="grt_total" id="grt_total" placeholder="Muatan (GRT)" value="{{optional($lpiVessel)->grt_total}}" readonly>
            </td>
        </tr>
         <tr>
            <td class="table-primary"> Muatan (GT) <br> <small class="text-muted">Sila rujuk GA (General Arrangement)</small><span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" class="form-control" name="gt_total"  placeholder="Muatan (GT)" value="{{optional($lpiVessel)->gt_amount}}">
            </td>
        </tr>
    </tbody>
</table>
<!-- Ukuran Geometri Vesel (UGV) -->
<div class="mt-8">
    <h10>9. Ukuran Geometri Vesel (UGV)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;" class="table-primary">Saiz</td>
            <td class="table-primary">Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-primary"> A </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_a" placeholder="Ukuran A" value="{{optional($lpiVessel)->ugv_a}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> B </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_b" placeholder="Ukuran B" value="{{optional($lpiVessel)->ugv_b}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> C </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_c" placeholder="Ukuran C" value="{{optional($lpiVessel)->ugv_c}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> D </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_d" placeholder="Ukuran D" value="{{optional($lpiVessel)->ugv_d}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> E </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_e" placeholder="Ukuran E" value="{{optional($lpiVessel)->ugv_e}}"></td>
        </tr>
        <tr>
            <td class="table-primary"> F </td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_f" placeholder="Ukuran F" value="{{optional($lpiVessel)->ugv_f}}"></td>
        </tr>
    </tbody>
</table>
<!-- Gambar Vesel -->
<div class="mt-8">
    <h10>10. Gambar Vesel</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>

        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Tinplate<span class="text-danger">*</span></td>
            @if ($lpiVessel && !empty($lpiVessel->tinplate_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->tinplate_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_tinplate.{{pathinfo($lpiVessel->tinplate_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="tinplate_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>

        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Sisi Kiri<span class="text-danger">*</span></td>
            @if ($lpiVessel && !empty($lpiVessel->vessel_picture_left_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->vessel_picture_left_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_sisi_kiri.{{pathinfo($lpiVessel->vessel_picture_left_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="vessel_picture_left_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Sisi Kanan<span class="text-danger">*</span></td>
            @if ($lpiVessel && !empty($lpiVessel->vessel_picture_right_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->vessel_picture_right_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_sisi_kanan.{{pathinfo($lpiVessel->vessel_picture_right_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="vessel_picture_right_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Hadapan</td>
            @if ($lpiVessel && !empty($lpiVessel->vessel_picture_front_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->vessel_picture_front_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_hadapan.{{pathinfo($lpiVessel->vessel_picture_front_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="vessel_picture_front_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Belakang</td>
            @if ($lpiVessel && !empty($lpiVessel->vessel_picture_back_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->vessel_picture_back_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_belakang.{{pathinfo($lpiVessel->vessel_picture_back_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="vessel_picture_back_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Keseluruhan</td>
            @if ($lpiVessel && !empty($lpiVessel->vessel_picture_overall_path))
                @php
                    $lpifilename = pathinfo($lpiVessel->vessel_picture_overall_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_keseluruhan.{{pathinfo($lpiVessel->vessel_picture_overall_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="vessel_picture_overall_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
        </tr>
    </tbody>
</table>
<!-- Action Button-->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lengthInput = document.querySelector('input[name="length_udv"]');
        const widthInput = document.querySelector('input[name="width_udv"]');
        const depthInput = document.querySelector('input[name="depth_udv"]');
        const grtInput = document.querySelector('input[name="grt_total"]');

        function calculateGRT() {
            const length = parseFloat(lengthInput.value) || 0;
            const width = parseFloat(widthInput.value) || 0;
            const depth = parseFloat(depthInput.value) || 0;
            const volume = length * width * depth * 0.8;
            const grt = volume / 2.83;
            grtInput.value = grt ? grt.toFixed(2) : '';
        }

        if (lengthInput && widthInput && depthInput && grtInput) {
            lengthInput.addEventListener('input', calculateGRT);
            widthInput.addEventListener('input', calculateGRT);
            depthInput.addEventListener('input', calculateGRT);
        }
    });
</script>
