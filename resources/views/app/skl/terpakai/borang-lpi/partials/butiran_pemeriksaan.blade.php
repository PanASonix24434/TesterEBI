<div class="card-body">
    <h5>Butiran Pemeriksaan</h5>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 25%;">Keadaan vesel</td>
                <td>
                    <select name="vessel_condition" class="form-select">
                        <option value="">Please choose</option>
                        <option value="baik" {{ old('vessel_condition', $lpiRecord->vessel_condition ?? '') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="sederhana" {{ old('vessel_condition', $lpiRecord->vessel_condition ?? '') == 'sederhana' ? 'selected' : '' }}>Sederhana</option>
                        <option value="rosak" {{ old('vessel_condition', $lpiRecord->vessel_condition ?? '') == 'rosak' ? 'selected' : '' }}>Rosak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Asal vesel</td>
                <td>
                    <select name="vessel_origin" class="form-select">
                        <option value="">Please choose</option>
                        <option value="tempatan" {{ old('vessel_origin', $lpiRecord->vessel_origin ?? '') == 'tempatan' ? 'selected' : '' }}>Tempatan</option>
                        <option value="import" {{ old('vessel_origin', $lpiRecord->vessel_origin ?? '') == 'import' ? 'selected' : '' }}>Import</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Jenis kulit</td>
                <td>
                    <select name="hull_material" class="form-select">
                        <option value="">Please choose</option>
                        <option value="kayu" {{ old('hull_material', $lpiRecord->hull_material ?? '') == 'kayu' ? 'selected' : '' }}>Kayu</option>
                        <option value="fiberglass" {{ old('hull_material', $lpiRecord->hull_material ?? '') == 'fiberglass' ? 'selected' : '' }}>Fiberglass</option>
                        <option value="besi" {{ old('hull_material', $lpiRecord->hull_material ?? '') == 'besi' ? 'selected' : '' }}>Besi</option>
                        <option value="aluminium" {{ old('hull_material', $lpiRecord->hull_material ?? '') == 'aluminium' ? 'selected' : '' }}>Aluminium</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Vesel (jenis vesel)</td>
                <td>
                    <select name="vessel_type" class="form-select">
                        <option value="">Please choose</option>
                        <option value="bot_nelayan" {{ old('vessel_type', $lpiRecord->vessel_type ?? '') == 'bot_nelayan' ? 'selected' : '' }}>Bot Nelayan</option>
                        <option value="kapal_nelayan" {{ old('vessel_type', $lpiRecord->vessel_type ?? '') == 'kapal_nelayan' ? 'selected' : '' }}>Kapal Nelayan</option>
                        <option value="pukat_tunda" {{ old('vessel_type', $lpiRecord->vessel_type ?? '') == 'pukat_tunda' ? 'selected' : '' }}>Pukat Tunda</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Tarikh pemeriksaan</td>
                <td>
                    <input type="date" name="inspection_date" class="form-control"
                           value="{{ old('inspection_date', $lpiRecord->inspection_date ?? '') }}">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Lokasi</td>
                <td>
                    <input type="text" name="inspection_location" class="form-control"
                           placeholder="Lokasi..."
                           value="{{ old('inspection_location', $lpiRecord->inspection_location ?? '') }}">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Borang kehadiran</td>
                <td>
                    @if($lpiRecord->attendance_form ?? false)
                        <div class="mb-2">
                            <small class="text-success">✓ File uploaded: {{ basename($lpiRecord->attendance_form) }}</small>
                            <a href="{{ asset('storage/' . $lpiRecord->attendance_form) }}" target="_blank" class="btn btn-sm btn-info ms-2">View</a>
                        </div>
                    @endif
                    <div class="input-group">
                        <input type="file" name="attendance_form" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <label class="input-group-text" for="attendance_form">Browse</label>
                    </div>
                    <small class="text-muted">{{ ($lpiRecord->attendance_form ?? false) ? 'Upload new file to replace existing' : 'Upload attendance form' }}</small>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                <td>
                    @if($lpiRecord->vessel_inspection_picture ?? false)
                        <div class="mb-2">
                            <small class="text-success">✓ File uploaded: {{ basename($lpiRecord->vessel_inspection_picture) }}</small>
                            <a href="{{ asset('storage/' . $lpiRecord->vessel_inspection_picture) }}" target="_blank" class="btn btn-sm btn-info ms-2">View</a>
                        </div>
                    @endif
                    <div class="input-group">
                        <input type="file" name="vessel_inspection_picture" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <label class="input-group-text" for="vessel_inspection_picture">Browse</label>
                    </div>
                    <small class="text-muted">{{ ($lpiRecord->vessel_inspection_picture ?? false) ? 'Upload new file to replace existing' : 'Upload inspection picture' }}</small>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Gambar Pemerkisa dan Pemilik</td>
                <td>
                    @if($lpiRecord->inspector_owner_picture ?? false)
                        <div class="mb-2">
                            <small class="text-success">✓ File uploaded: {{ basename($lpiRecord->inspector_owner_picture) }}</small>
                            <a href="{{ asset('storage/' . $lpiRecord->inspector_owner_picture) }}" target="_blank" class="btn btn-sm btn-info ms-2">View</a>
                        </div>
                    @endif
                    <div class="input-group">
                        <input type="file" name="inspector_owner_picture" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <label class="input-group-text" for="inspector_owner_picture">Browse</label>
                    </div>
                    <small class="text-muted">{{ ($lpiRecord->inspector_owner_picture ?? false) ? 'Upload new file to replace existing' : 'Upload inspector and owner picture' }}</small>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Keputusan Pemeriksaan</td>
                <td>
                    <select name="inspection_result" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="lulus" {{ old('inspection_result', $lpiRecord->inspection_result ?? '') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="tidak_lulus" {{ old('inspection_result', $lpiRecord->inspection_result ?? '') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 25%;">Nota Pemeriksa</td>
                <td>
                    <textarea name="inspector_notes" class="form-control" rows="4" placeholder="Nota pemeriksa...">{{ old('inspector_notes', $lpiRecord->inspector_notes ?? '') }}</textarea>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Cadangan Pemeriksa</td>
                <td>
                    <textarea name="inspector_recommendation" class="form-control" rows="4" placeholder="Cadangan pemeriksa...">{{ old('inspector_recommendation', $lpiRecord->inspector_recommendation ?? '') }}</textarea>
                </td>
            </tr>
        </tbody>
    </table>


    <!-- Action Button -->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn6">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="button" class="btn btn-custom" id="simpanBtn6">
            <i class="fa fa-save"></i> Simpan
        </button>
        <button type="submit" class="btn btn-success" onclick="this.form.final_submission.value='true'">
            <i class="fa fa-paper-plane"></i> Hantar
        </button>
    </div>

    <!-- Hidden field for final submission flag -->
    <input type="hidden" name="final_submission" value="false">
</div>