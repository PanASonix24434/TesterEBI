<div class="tab-pane fade show active" id="maklumatveselLPI" role="tabpanel" aria-labelledby="maklumatveselLPI-tab">
    <div class="card-body">

        <!-- No. Pendaftaran Vesel -->
        <div class="mt-8">
            <h5>1. No. Pendaftaran Vesel</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Ditebuk <span class="text-danger">*</span></td>
                    <td>
                        <select class="form-select" name="ditebuk" required>
                            <option value="" {{ (!$lpiData || $lpiData->registration_number_is_punch === null || $lpiData->registration_number_is_punch === '' || $lpiData->registration_number_is_punch === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->registration_number_is_punch === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->registration_number_is_punch === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Dicat Dengan Terang <span class="text-danger">*</span></td>
                    <td>
                        <select class="form-select" name="dicat_terang_vesel" required>
                            <option value="" {{ (!$lpiData || $lpiData->registration_number_is_paint === null || $lpiData->registration_number_is_paint === '' || $lpiData->registration_number_is_paint === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->registration_number_is_paint === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->registration_number_is_paint === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea name="ulasan_vesel" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->registration_number_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

         <!-- Rumah Kemudi -->
         <div class="mt-8">
            <h5>2. Rumah Kemudi</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Dicat dengan betul <span class="text-danger">*</span></td>
                    <td>
                        <select id="dicat_betul" name="dicat_betul" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->pilot_house_paint_true === null || $lpiData->pilot_house_paint_true === '' || $lpiData->pilot_house_paint_true === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->pilot_house_paint_true === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->pilot_house_paint_true === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Dicat dengan terang <span class="text-danger">*</span></td>
                    <td>
                        <select id="dicat_terang" name="dicat_terang" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->pilot_house_paint_bright === null || $lpiData->pilot_house_paint_bright === '' || $lpiData->pilot_house_paint_bright === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->pilot_house_paint_bright === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->pilot_house_paint_bright === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Kod Zon <span class="text-danger">*</span></td>
                    <td>
                        <select id="kod_zon" name="kod_zon" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->pilot_house_has_zone_code === null || $lpiData->pilot_house_has_zone_code === '' || $lpiData->pilot_house_has_zone_code === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->pilot_house_has_zone_code === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->pilot_house_has_zone_code === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Huruf Kod Zon <span class="text-danger">*</span></td>
                    <td>
                        <select id="huruf_kod_zon" name="huruf_kod_zon" class="form-select" required>
                            <option value="">Sila Pilih</option>
                            <option value="A" {{ $lpiData && $lpiData->pilot_house_alphabet == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $lpiData && $lpiData->pilot_house_alphabet == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ $lpiData && $lpiData->pilot_house_alphabet == 'C' ? 'selected' : '' }}>C</option>
                            <option value="C2" {{ $lpiData && $lpiData->pilot_house_alphabet == 'C2' ? 'selected' : '' }}>C2</option>
                            <option value="C3" {{ $lpiData && $lpiData->pilot_house_alphabet == 'C3' ? 'selected' : '' }}>C3</option>
                            <option value="SKL" {{ $lpiData && $lpiData->pilot_house_alphabet == 'SKL' ? 'selected' : '' }}>S</option>
                            <option value="P" {{ $lpiData && $lpiData->pilot_house_alphabet == 'P' ? 'selected' : '' }}>P</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Di atas bumbung <span class="text-danger">*</span></td>
                    <td>
                        <select id="di_atas_bumbung" name="di_atas_bumbung" class="form-select"  required>
                            <option value="" {{ (!$lpiData || $lpiData->pilot_house_on_roof === null || $lpiData->pilot_house_on_roof === '' || $lpiData->pilot_house_on_roof === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->pilot_house_on_roof === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->pilot_house_on_roof === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea id="rumah_kemudi_ulasan" name="rumah_kemudi_ulasan" class="form-control" placeholder="Ulasan...">{{ $lpiData ? $lpiData->pilot_house_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Paku Penanda Lebar -->
        <div class="mt-8">
            <h5>3. Paku Penanda Lebar</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Paku Penanda Lebar <span class="text-danger">*</span></td>
                    <td>
                        <select id="paku_penanda_lebar" name="paku_penanda_lebar" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->width_marker_nail === null || $lpiData->width_marker_nail === '' || $lpiData->width_marker_nail === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->width_marker_nail === '1') ? 'selected' : '' }}>Ada</option>
                            <option value="0" {{ ($lpiData && $lpiData->width_marker_nail === '0') ? 'selected' : '' }}>Tiada</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea id="paku_penanda_lebar_ulasan" name="paku_penanda_lebar_ulasan" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->width_marker_nail_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tanda Penukul Besi -->
        <div class="mt-8">
            <h5>4. Tanda Penukul Besi</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Tanda di Bahagian Haluan <span class="text-danger">*</span></td>
                    <td>
                        <select id="tanda_di_bahagian_laluan" name="tanda_di_bahagian_laluan" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->iron_hammer_marker === null || $lpiData->iron_hammer_marker === '' || $lpiData->iron_hammer_marker === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->iron_hammer_marker === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->iron_hammer_marker === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Huruf Kod Tanda</td>
                    <td>
                        <input type="text" id="huruf_kod_tanda" name="huruf_kod_tanda" class="form-control" placeholder="Huruf Kod Tanda" value="{{ $lpiData ? $lpiData->iron_hammer_alphabet : '' }}">
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea id="tanda_penukul_besi_ulasan" name="tanda_penukul_besi_ulasan" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->iron_hammer_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tin Plate -->
        <div class="mt-8">
            <h5>5. Tin Plate</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Dipasang <span class="text-danger">*</span></td>
                    <td>
                        <select id="tin_plate_ada" name="tin_plate_ada" class="form-select" required>
                            <option value="" {{ (!$lpiData || $lpiData->has_tin_plate === null || $lpiData->has_tin_plate === '' || $lpiData->has_tin_plate === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_tin_plate === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_tin_plate === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">No Tin Plate</td>
                    <td>
                        <input type="text" id="no_tin_plate" name="no_tin_plate" class="form-control" placeholder="No Tin Plate" value="{{ $lpiData ? $lpiData->tin_plate_no : '' }}">
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea id="tin_plate_ulasan" name="tin_plate_ulasan" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->tin_plate_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Quick Response (QR) Code -->
        <div class="mt-8">
            <h5>6. Kod Quick Response (QR)</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Dipasang <span class="text-danger">*</span></td>
                    <td>
                        <select class="form-select" name="dipasang" id="dipasang" required>
                            <option value="" {{ (!$lpiData || $lpiData->has_qr_code === null || $lpiData->has_qr_code === '' || $lpiData->has_qr_code === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_qr_code === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_qr_code === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Imbasan</td>
                    <td>
                        <select class="form-select" name="imbasan" id="imbasan">
                            <option value="" {{ (!$lpiData || $lpiData->qr_code_is_working === null || $lpiData->qr_code_is_working === '' || $lpiData->qr_code_is_working === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->qr_code_is_working === '1') ? 'selected' : '' }}>Berfungsi</option>
                            <option value="0" {{ ($lpiData && $lpiData->qr_code_is_working === '0') ? 'selected' : '' }}>Tidak Berfungsi</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Gambar Kod QR</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_kod_qr]" value="{{ $lpiData->qr_picture_path ?? '' }}">
                        @php
                            $hasQrImage = !empty(optional($lpiData)->qr_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_kod_qr"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasQrImage ? 'true' : 'false' }}"
                               {{ $hasQrImage ? '' : 'required' }}>
                        @if($hasQrImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->qr_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea name="ulasan_qr" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->qr_picture_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Untuk vesel pukat tunda berlesen sahaja -->
        <div class="mt-8">
            <h5>7. (Untuk vesel pukat tunda berlesen sahaja)</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Jalur Putih di rumah kemudi</td>
                    <td>
                        <select class="form-select" name="jalur_putih" id="jalur_putih">
                            <option value="" {{ (!$lpiData || $lpiData->has_white_stripes === null || $lpiData->has_white_stripes === '' || $lpiData->has_white_stripes === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->has_white_stripes === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->has_white_stripes === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Dicat Dengan Terang</td>
                    <td>
                        <select class="form-select" name="dicat_terang_kemudi" id="dicat_terang_kemudi">
                            <option value="" {{ (!$lpiData || $lpiData->white_stripes_is_bright === null || $lpiData->white_stripes_is_bright === '' || $lpiData->white_stripes_is_bright === 'null') ? 'selected' : '' }}>Sila Pilih</option>
                            <option value="1" {{ ($lpiData && $lpiData->white_stripes_is_bright === '1') ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ ($lpiData && $lpiData->white_stripes_is_bright === '0') ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="width: 23%;">Bilangan <em>Net Drum</em></td>
                    <td>
                        <input type="text" name="bilangan_net_drum" class="form-control" placeholder="Bilangan Net Drum" value="{{ $lpiData ? $lpiData->net_drum_quantity : '' }}">
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td>
                        <textarea name="ulasan_kemudi" class="form-control" rows="3" placeholder="Ulasan...">{{ $lpiData ? $lpiData->pukat_tunda_comment : '' }}</textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Ukuran Dimensi Vesel (UDV) -->
        <div class="mt-8">
            <h5>8. Ukuran Dimensi Vesel (UDV)</h5>
        </div>

        <table class="table table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <td style="width: 23%;">Saiz</td>
                    <td>Semasa Diperiksa</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> Panjang (m)<span class="text-danger">*</span></td>
                    <td><input type="number" step="0.01" class="form-control" name="panjang" id="panjang" placeholder="Panjang (m)" onchange="calculateGRT()" required value="{{ $lpiData && $lpiData->length_udv ? number_format($lpiData->length_udv, 2, '.', '') : '' }}"></td>
                </tr>
                <tr>
                    <td> Lebar (m)<span class="text-danger">*</span> </td>
                    <td><input type="number" step="0.01" class="form-control" name="lebar" id="lebar" placeholder="Lebar (m)" onchange="calculateGRT()" required value="{{ $lpiData && $lpiData->width_udv ? number_format($lpiData->width_udv, 2, '.', '') : '' }}"></td>
                </tr>
                <tr>
                    <td> Dalam (m)<span class="text-danger">*</span> </td>
                    <td><input type="number" step="0.01" class="form-control" name="dalam" id="dalam" placeholder="Dalam (m)" onchange="calculateGRT()" required value="{{ $lpiData ? $lpiData->depth_udv : '' }}"></td>
                </tr>
                <tr>
                    <td> Muatan (GRT) </td>
                    <td><input type="number" step="0.01" class="form-control" name="muatan" id="muatan" placeholder="Muatan (GRT)" readonly value="{{ $lpiData ? $lpiData->grt_total : '' }}"></td>
                </tr>
            </tbody>
        </table>

        <!-- Ukuran Geometri Vesel (UGV) -->
        <div class="mt-8">
            <h5>9. Ukuran Geometri Vesel (UGV)</h5>
        </div>

        <table class="table table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <td style="width: 23%;">Saiz</td>
                    <td>Semasa Diperiksa</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> A <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_a" placeholder="Ukuran A" required value="{{ $lpiData ? $lpiData->ugv_a : '' }}"></td>
                </tr>
                <tr>
                    <td> B <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_b" placeholder="Ukuran B" required value="{{ $lpiData ? $lpiData->ugv_b : '' }}"></td>
                </tr>
                <tr>
                    <td> C <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_c" placeholder="Ukuran C" required value="{{ $lpiData ? $lpiData->ugv_c : '' }}"></td>
                </tr>
                <tr>
                    <td> D <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_d" placeholder="Ukuran D" required value="{{ $lpiData ? $lpiData->ugv_d : '' }}"></td>
                </tr>
                <tr>
                    <td> E <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_e" placeholder="Ukuran E" required value="{{ $lpiData ? $lpiData->ugv_e : '' }}"></td>
                </tr>
                <tr>
                    <td> F <span class="text-danger">*</span></td>
                    <td><input type="text" class="form-control" name="ukuran_f" placeholder="Ukuran F" required value="{{ $lpiData ? $lpiData->ugv_f : '' }}"></td>
                </tr>
            </tbody>
        </table>

        <!-- Gambar Vesel -->
        <div class="mt-8">
            <h5>10. Gambar Vesel</h5>
        </div>

        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 23%;">Gambar Keseluruhan<span class="text-danger">*</span></td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_keseluruhan]" value="{{ $lpiData->vessel_picture_overall_path ?? '' }}">
                        @php
                            $hasOverallImage = !empty(optional($lpiData)->vessel_picture_overall_path);
                        @endphp
                        <input type="file"
                               name="gambar_keseluruhan"
                               class="form-control"
                               accept="image/*"
                               {{ $hasOverallImage ? '' : 'required' }}
                               data-existing="{{ $hasOverallImage ? 'true' : 'false' }}">
                        @if($hasOverallImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_overall_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Sisi Kiri<span class="text-danger">*</span></td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_sisi_kiri]" value="{{ $lpiData->vessel_picture_left_path ?? '' }}">
                        @php
                            $hasLeftImage = !empty(optional($lpiData)->vessel_picture_left_path);
                        @endphp
                        <input type="file"
                               name="gambar_sisi_kiri"
                               class="form-control"
                               accept="image/*"
                               {{ $hasLeftImage ? '' : 'required' }}
                               data-existing="{{ $hasLeftImage ? 'true' : 'false' }}">
                        @if($hasLeftImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_left_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Sisi Kanan</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_sisi_kanan]" value="{{ $lpiData->vessel_picture_right_path ?? '' }}">
                        @php
                            $hasRightImage = !empty(optional($lpiData)->vessel_picture_right_path);
                        @endphp
                        <input type="file"
                               name="gambar_sisi_kanan"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasRightImage ? 'true' : 'false' }}"
                               {{ $hasRightImage ? '' : 'required' }}>
                        @if($hasRightImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_right_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Hadapan</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_hadapan]" value="{{ $lpiData->vessel_picture_front_path ?? '' }}">
                        @php
                            $hasFrontImage = !empty(optional($lpiData)->vessel_picture_front_path);
                        @endphp
                        <input type="file"
                               name="gambar_hadapan"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasFrontImage ? 'true' : 'false' }}"
                               {{ $hasFrontImage ? '' : 'required' }}>
                        @if($hasFrontImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_front_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 23%;">Gambar Belakang</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_belakang]" value="{{ $lpiData->vessel_picture_back_path ?? '' }}">
                        @php
                            $hasBackImage = !empty(optional($lpiData)->vessel_picture_back_path);
                        @endphp
                        <input type="file"
                               name="gambar_belakang"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasBackImage ? 'true' : 'false' }}"
                               {{ $hasBackImage ? '' : 'required' }}>
                        @if($hasBackImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_back_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <!-- Action Buttons for Maklumat Vesel Tab -->
        <div class="d-flex justify-content-end gap-2 mt-8">
            <button type="button" class="btn btn-primary" onclick="submitForm('save')">
                <i class="fa fa-save"></i> Simpan
            </button>
            <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                Seterusnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
    // --- CALCULATION FUNCTIONS ---
    function calculateGRT() {
        const panjang = parseFloat(document.getElementById('panjang').value) || 0;
        const lebar = parseFloat(document.getElementById('lebar').value) || 0;
        const dalam = parseFloat(document.getElementById('dalam').value) || 0;
        
        if (panjang > 0 && lebar > 0 && dalam > 0) {
            // GRT calculation formula: (L × B × D × 0.8) / 2.83
            // Where L = Length, B = Breadth, D = Depth
            const grt = (panjang * lebar * dalam * 0.8) / 2.83;
            document.getElementById('muatan').value = grt.toFixed(2);
            console.log(`GRT calculated: ${grt.toFixed(2)} (L:${panjang}, B:${lebar}, D:${dalam})`);
        } else {
            document.getElementById('muatan').value = '';
            console.log('GRT calculation skipped - missing dimensions');
        }
    }

document.addEventListener('DOMContentLoaded', function () {
    // Setup image modal links
    document.querySelectorAll('.image-modal-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const imageUrl = this.getAttribute('data-image-url');
            showImageModal(imageUrl);
        });
    });
});

if (typeof window.showImageModal !== 'function') {
    window.showImageModal = function(imageUrl) {
        const modalElement = document.getElementById('imagePreviewModal');
        const modalImg = document.getElementById('imagePreviewModalImg');

        if (!modalElement || !modalImg) {
            console.warn('Image preview modal elements are missing.');
            return;
        }

        modalImg.src = imageUrl || '';

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
            modalInstance.show();
        } else {
            console.error('Bootstrap Modal is not available.');
        }
    };
}
</script>
