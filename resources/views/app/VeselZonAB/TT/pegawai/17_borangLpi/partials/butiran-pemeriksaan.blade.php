<div class="tab-pane fade" id="butiranpemeriksaan" role="tabpanel" aria-labelledby="butiranpemeriksaan-tab">
    <div class="card-body">
        <table class="table table-bordered mt-3">
            <tbody>
                <tr>
                    <td style="width: 25%;">Keadaan vesel<span class="text-danger">*</span></td>
                    <td>
                        <select name="keadaan_vesel" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="baik" {{ $lpiData && $lpiData->vessel_condition == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="sederhana" {{ $lpiData && $lpiData->vessel_condition == 'sederhana' ? 'selected' : '' }}>Sederhana</option>
                            <option value="buruk" {{ $lpiData && $lpiData->vessel_condition == 'buruk' ? 'selected' : '' }}>Buruk</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Ketulenan Vesel<span class="text-danger">*</span></td>
                    <td>
                        <select name="ketulinan_vesel" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="asal" {{ $lpiData && $lpiData->vessel_purity == 'asal' ? 'selected' : '' }}>Asal</option>
                            <option value="bukanasal" {{ $lpiData && $lpiData->vessel_purity == 'bukanasal' ? 'selected' : '' }}>Bukan Asal</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Jenis kulit<span class="text-danger">*</span></td>
                    <td>
                        <select name="jenis_kulit" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="kayu" {{ $lpiData && $lpiData->vessel_skin_type == 'kayu' ? 'selected' : '' }}>Kayu</option>
                            <option value="keluli" {{ $lpiData && $lpiData->vessel_skin_type == 'keluli' ? 'selected' : '' }}>Keluli</option>
                            <option value="gentiankaca" {{ $lpiData && $lpiData->vessel_skin_type == 'gentiankaca' ? 'selected' : '' }}>Gentian Kaca</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Status Kulit<span class="text-danger">*</span></td>
                    <td>
                        <select name="jenis_vesel" class="form-select">
                            <option value="">Sila Pilih</option>
                            <option value="binabarutempatan" {{ $lpiData && $lpiData->vessel_skin_status == 'binabarutempatan' ? 'selected' : '' }}>Terpakai Tempatan Tempatan</option>
                            <option value="binabaruluar" {{ $lpiData && $lpiData->vessel_skin_status == 'binabaruluar' ? 'selected' : '' }}>Terpakai Tempatan Luar Negara</option>
                            <option value="terpakaitempatan" {{ $lpiData && $lpiData->vessel_skin_status == 'terpakaitempatan' ? 'selected' : '' }}>Terpakai Tempatan</option>
                            <option value="terpakailuar" {{ $lpiData && $lpiData->vessel_skin_status == 'terpakailuar' ? 'selected' : '' }}>Terpakai Luar Negara</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Tarikh pemeriksaan<span class="text-danger">*</span></td>
                    <td>
                        <input type="date" name="tarikh_pemeriksaan" class="form-control" value="{{ $lpiData ? $lpiData->inspection_date : '' }}">
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Lokasi Pemeriksaan Vesel</td>
                    <td>
                        <input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pemeriksaan" value="{{ $lpiData ? $lpiData->inspection_location : '' }}">
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Borang kehadiran<span class="text-danger">*</span></td>
                    <td>
                        <input type="hidden" name="existing_files[borang_kehadiran]" value="{{ $lpiData->inspection_form_path ?? '' }}">
                        @php
                            $hasAttendanceDoc = !empty(optional($lpiData)->inspection_form_path);
                        @endphp
                        <input type="file"
                               name="borang_kehadiran"
                               class="form-control"
                               accept="image/*,application/pdf"
                               {{ $hasAttendanceDoc ? '' : 'required' }}
                               data-existing="{{ $hasAttendanceDoc ? 'true' : 'false' }}">
                        @if($hasAttendanceDoc)
                            <a href="{{ asset('storage/' . $lpiData->inspection_form_path) }}" class="ms-2" target="_blank" rel="noopener">Lihat Fail</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_vesel_semak]" value="{{ $lpiData->vessel_picture_during_path ?? '' }}">
                        @php
                            $hasDuringImage = !empty(optional($lpiData)->vessel_picture_during_path);
                        @endphp
                        <input type="file"
                               name="gambar_vesel_semak"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasDuringImage ? 'true' : 'false' }}"
                               {{ $hasDuringImage ? '' : 'required' }}>
                        @if($hasDuringImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_during_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Gambar Pemeriksa dan Pemilik</td>
                    <td>
                        <input type="hidden" name="existing_files[gambar_pemeriksa_pemilik]" value="{{ $lpiData->inspector_owner_picture_path ?? '' }}">
                        @php
                            $hasInspectorImage = !empty(optional($lpiData)->inspector_owner_picture_path);
                        @endphp
                        <input type="file"
                               name="gambar_pemeriksa_pemilik"
                               class="form-control"
                               accept="image/*"
                               data-existing="{{ $hasInspectorImage ? 'true' : 'false' }}"
                               {{ $hasInspectorImage ? '' : 'required' }}>
                        @if($hasInspectorImage)
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->inspector_owner_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <!-- Action Buttons for Butiran Pemeriksaan Tab -->
        <div class="d-flex justify-content-end gap-2 mt-8">
                <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                    <i class="fa fa-arrow-left"></i> Kembali
                </button>
            <button type="button" class="btn btn-primary" onclick="submitForm('save')">
                <i class="fa fa-save"></i> Simpan
            </button>
            <button type="button" class="btn btn-success" onclick="submitForm('submit')">
                <i class="fa fa-paper-plane"></i> Hantar
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Setup image modal links
    document.querySelectorAll('.image-modal-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const imageUrl = this.getAttribute('data-image-url');
            showImageModal(imageUrl);
        });
    });

    // Setup kembali button for this tab
    const kembaliBtn5 = document.getElementById('kembaliBtn5');
    if (kembaliBtn5) {
        kembaliBtn5.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to kelengkapan tab');
            const prevTabElement = document.getElementById('kelengkapan');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "kelengkapan" not found');
            }
        });
        console.log('Kembali button 5 initialized');
    } else {
        console.error('Button with ID "kembaliBtn5" not found');
    }
});
</script>
