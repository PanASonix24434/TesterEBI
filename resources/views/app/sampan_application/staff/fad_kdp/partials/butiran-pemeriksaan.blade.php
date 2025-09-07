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
                            <option value="binabarutempatan" {{ $lpiData && $lpiData->vessel_skin_status == 'binabarutempatan' ? 'selected' : '' }}>Bina Baru Tempatan</option>
                            <option value="binabaruluar" {{ $lpiData && $lpiData->vessel_skin_status == 'binabaruluar' ? 'selected' : '' }}>Bina Baru Luar Negara</option>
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
                        <input type="file" name="borang_kehadiran" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->inspection_form_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->inspection_form_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                    <td>
                        <input type="file" name="gambar_vesel_semak" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->vessel_picture_during_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->vessel_picture_during_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%;">Gambar Pemeriksa dan Pemilik</td>
                    <td>
                        <input type="file" name="gambar_pemeriksa_pemilik" class="form-control" accept="image/*">
                        @if(!empty($lpiData) && !empty($lpiData->inspector_owner_picture_path))
                            <a href="#" class="ms-2 image-modal-link" data-image-url="{{ asset('storage/' . $lpiData->inspector_owner_picture_path) }}">Lihat Gambar</a>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Action Button-->
        <div class="d-flex justify-content-end gap-2 mt-8">
            <button type="button" class="btn btn-dark prevBtn" id="kembaliBtn5">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-custom" onclick="submitForm('save')">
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

    // Setup form submission functions
    window.submitForm = function(action) {
        if (action === 'submit') {
            if (confirm('Adakah anda pasti untuk menghantar borang ini?')) {
                console.log('Form submitted via AJAX');
                const formData = new FormData(document.getElementById('lpiForm'));
                
                fetch("{{ route('sampan-application.fad_kdp.lpi_form.store', $application->id) }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            throw new Error(data.message || 'HTTP error ' + response.status);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert('Borang LPI berjaya disimpan!');
                        // Redirect or show success message
                        window.location.href = "{{ route('sampan-application.fad_kdp.lpi_form.index') }}";
                    } else {
                        alert('Gagal menyimpan borang: ' + (data.message || 'Ralat tidak diketahui'));
                    }
                })
                .catch(error => {
                    console.error('Error submitting form:', error);
                    alert('Ralat teknikal: ' + (error.message || 'Ralat tidak diketahui'));
                });
            }
        } else if (action === 'save') {
            console.log('Form saved');
            alert('Fungsi simpan akan ditambah kemudian.');
        }
    };
});
</script>
