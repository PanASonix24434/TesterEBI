{{-- Kelulusan Perolehan Selection --}}
<h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Kelulusan Perolehan</h6>
<div class="form-group">
    <label class="font-weight-bold" for="kelulusan_perolehan_id">Pilih No. Rujukan Permohonan <span class="text-danger">*</span></label>
<<<<<<< HEAD
    <select class="form-control" id="kelulusan_perolehan_id" name="kelulusan_perolehan_id" required onchange="handleKelulusanChange(this.value)">
=======
    <select class="form-control" id="kelulusan_perolehan_id" name="kelulusan_perolehan_id" required>
>>>>>>> testerebi/pali_MS04&MS05_2
        <option value="" selected disabled>Pilih Kelulusan Perolehan</option>
        @foreach(\App\Models\KelulusanPerolehan::where('status', 'active')->get() as $kelulusan)
            <option value="{{ $kelulusan->id }}" data-type="{{ $kelulusan->jenis_permohonan }}">
                {{ $kelulusan->no_rujukan }} - {{ $kelulusan->jenis_permohonan === 'kvp07' ? 'Rayuan Pindaan Syarat' : 'Lanjut Tempoh' }}
            </option>
        @endforeach
    </select>
</div>

{{-- Permit Selection Section --}}
<div id="permit-selection-section" style="display:none;">
    <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Pilih Permit</h6>
    <div id="permit-checkboxes">
        {{-- Permits will be loaded here via JavaScript --}}
    </div>
</div>

<h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Pindaan Syarat</h6>
<div class="form-group">
    <label class="font-weight-bold" for="jenis_pindaan_syarat">Jenis Pindaan Syarat <span class="text-danger">*</span></label>
<<<<<<< HEAD
    <select class="form-control" id="jenis_pindaan_syarat" name="jenis_pindaan_syarat" onchange="handleJenisPindaanChange(this.value)">
=======
    <select class="form-control" id="jenis_pindaan_syarat" name="jenis_pindaan_syarat">
>>>>>>> testerebi/pali_MS04&MS05_2
        <option value="" selected disabled>Pilih Jenis Pindaan Syarat</option>
        <option value="Jenis bahan binaan vesel">Jenis Bahan Binaan Vesel</option>
        <option value="Jenis perolehan">Jenis Perolehan</option>
        <option value="Pangkalan">Pangkalan</option>
        <option value="Tukar Jenis Peralatan">Tukar Jenis Peralatan</option>
        <option value="Tukar Nama Pendaftaran Syarikat">Tukar Nama Pendaftaran Syarikat</option>
    </select>
</div>

<div id="section-bahan" style="display:none;">
    <div class="form-group">
        <label class="font-weight-bold" for="jenis_bahan_binaan_vesel">Jenis Bahan Binaan Vesel <span class="text-danger">*</span></label>
        <select class="form-control" id="jenis_bahan_binaan_vesel" name="jenis_bahan_binaan_vesel">
            <option value="" selected disabled>Pilih Jenis Bahan Binaan Vesel</option>
            <option value="Kayu">Kayu</option>
            <option value="Gentian Kaca (Fiber)">Gentian Kaca (Fiber)</option>
            <option value="Besi">Besi</option>
        </select>
    </div>
    <div class="form-group">
        <label class="font-weight-bold" for="nyatakan">Justifikasi Rayuan <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nyatakan" name="nyatakan">
    </div>
</div>
<div id="section-perolehan" style="display:none;">
    <div class="form-group">
        <label class="font-weight-bold" for="jenis_perolehan">Jenis Perolehan <span class="text-danger">*</span></label>
        <select class="form-control" id="jenis_perolehan" name="jenis_perolehan">
            <option value="" selected disabled>Pilih Jenis Perolehan</option>
            <option value="bina_baru_dalam_negara">Vesel Bina Baru Dalam Negara</option>
            <option value="bina_baru_luar_negara">Vesel Bina Baru Luar Negara</option>
            <option value="terpakai_tempatan">Vesel Terpakai Tempatan</option>
            <option value="terpakai_luar_negara">Vesel Terpakai Luar Negara</option>
        </select>
    </div>
    <div id="perolehan-bina-baru" style="display:none;">
        <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Vesel Bina Baru</h6>
        <div class="form-group">
            <label class="font-weight-bold" for="nama_limbungan_baru">Nama Limbungan <span class="text-danger">*</span></label>
            <select class="form-control" id="nama_limbungan_baru" name="nama_limbungan_baru">
                <option value="" selected disabled>Pilih Nama Limbungan</option>
                <option value="Limbungan A">Limbungan A</option>
                <option value="Limbungan B">Limbungan B</option>
                <option value="Limbungan C">Limbungan C</option>
                <option value="Limbungan D">Limbungan D</option>
            </select>
        </div>
        <div class="form-group">
            <label class="font-weight-bold" for="negeri_limbungan_baru">Negeri Limbungan <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="negeri_limbungan_baru" name="negeri_limbungan_baru" readonly>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="font-weight-bold" for="daerah_baru">Daerah <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="daerah_baru" name="daerah_baru" readonly>
            </div>
            <div class="form-group col-md-6">
                <label class="font-weight-bold" for="alamat_baru">Alamat Limbungan <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat_baru" name="alamat_baru" rows="3" readonly></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="font-weight-bold" for="poskod_baru">Poskod <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="poskod_baru" name="poskod_baru" readonly>
            </div>
        </div>
    </div>
    <div id="perolehan-terpakai-tempatan" style="display:none;">
        <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Vesel Terpakai</h6>
        <div class="form-group">
            <label class="font-weight-bold d-block">Vesel Pernah Berdaftar Dengan Jabatan Perikanan Malaysia/Jabatan Laut Malaysia? <span class="text-danger">*</span></label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pernah_berdaftar" id="berdaftar_ya" value="ya">
                <label class="form-check-label" for="berdaftar_ya">Ya</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pernah_berdaftar" id="berdaftar_tidak" value="tidak">
                <label class="form-check-label" for="berdaftar_tidak">Tidak</label>
            </div>
        </div>
<<<<<<< HEAD
        <div id="vessel-registration-fields" style="display:none;">
            <div class="form-group">
                <label class="font-weight-bold" for="no_pendaftaran_vesel">No Tetap Vesel/No. Pendaftaran Vesel <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="no_pendaftaran_vesel" name="no_pendaftaran_vesel">
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold" for="negeri_asal_vesel">Negeri Asal Vesel Didafarkan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="negeri_asal_vesel" name="negeri_asal_vesel">
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold" for="pelabuhan_pangkalan">Pelabuhan/Pangkalan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pelabuhan_pangkalan" name="pelabuhan_pangkalan">
                </div>
=======
        <div class="form-group">
            <label class="font-weight-bold" for="no_pendaftaran_vesel">No Tetap Vesel/No. Pendaftaran Vesel <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="no_pendaftaran_vesel" name="no_pendaftaran_vesel">
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="font-weight-bold" for="negeri_asal_vesel">Negeri Asal Vesel Didafarkan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="negeri_asal_vesel" name="negeri_asal_vesel">
            </div>
            <div class="form-group col-md-6">
                <label class="font-weight-bold" for="pelabuhan_pangkalan">Pelabuhan/Pangkalan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="pelabuhan_pangkalan" name="pelabuhan_pangkalan">
>>>>>>> testerebi/pali_MS04&MS05_2
            </div>
        </div>
    </div>
    <div id="perolehan-bina-baru-luar-negara" style="display:none;">
        <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Vesel Bina Baru Luar Negara</h6>
        <div class="form-group">
            <label class="font-weight-bold" for="alamat_limbungan_luar_negara">Alamat Limbungan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="alamat_limbungan_luar_negara" name="alamat_limbungan_luar_negara" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label class="font-weight-bold" for="negara_limbungan">Negara <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="negara_limbungan" name="negara_limbungan">
        </div>
    </div>
    <div class="form-group">
        <label class="font-weight-bold" for="justifikasi_perolehan">Justifikasi Rayuan <span class="text-danger">*</span></label>
        <textarea class="form-control" id="justifikasi_perolehan" name="justifikasi_perolehan" rows="3"></textarea>
    </div>
</div>

<div id="section-tukar-peralatan" style="display:none;">
    <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Tukar Jenis Peralatan</h6>
    <div class="form-group">
        <label class="font-weight-bold" for="no_permit_peralatan">No. Permit <span class="text-danger">*</span></label>
        <select class="form-control" id="no_permit_peralatan" name="no_permit_peralatan">
            <option value="" selected disabled>Pilih No. Permit</option>
            <option value="112341">112341</option>
            <option value="112342">112342</option>
            <option value="112343">112343</option>
            <option value="112344">112344</option>
            <option value="112345">112345</option>
        </select>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Bil</th>
                    <th>No. Permit</th>
                    <th>Jenis Peralatan Asal</th>
                    <th>Jenis Peralatan Baru</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td id="display_permit_no">-</td>
                    <td>
                        <select class="form-control" id="jenis_peralatan_asal" name="jenis_peralatan_asal">
                            <option value="" selected disabled>Pilih Jenis Peralatan Asal</option>
                            <option value="Pukat Hanyut">Pukat Hanyut</option>
                            <option value="Pukat Tunda">Pukat Tunda</option>
                            <option value="Rawai">Rawai</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" id="jenis_peralatan_baru" name="jenis_peralatan_baru">
                            <option value="" selected disabled>Pilih Jenis Peralatan Baru</option>
                            <option value="Pukat Hanyut">Pukat Hanyut</option>
                            <option value="Pukat Tunda">Pukat Tunda</option>
                            <option value="Rawai">Rawai</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="form-group">
        <label class="font-weight-bold" for="justifikasi_tukar_peralatan">Justifikasi Rayuan <span class="text-danger">*</span></label>
        <textarea class="form-control" id="justifikasi_tukar_peralatan" name="justifikasi_tukar_peralatan" rows="3"></textarea>
    </div>
</div>

<div id="section-tukar-nama-syarikat" style="display:none;">
    <h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Sijil Pendaftaran Perniagaan/Syarikat</h6>
    
    <div class="form-group">
        <label class="font-weight-bold" for="no_pendaftaran_perniagaan">No. Pendaftaran Perniagaan/Syarikat <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="no_pendaftaran_perniagaan" name="no_pendaftaran_perniagaan">
    </div>
    
    <div class="form-row">
        <div class="form-group col-md-6">
            <label class="font-weight-bold" for="tarikh_pendaftaran_syarikat">Tarikh Pendaftaran Syarikat <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="tarikh_pendaftaran_syarikat" name="tarikh_pendaftaran_syarikat">
        </div>
        <div class="form-group col-md-6">
            <label class="font-weight-bold" for="tarikh_luput_pendaftaran">Tarikh Luput Pendaftaran <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="tarikh_luput_pendaftaran" name="tarikh_luput_pendaftaran">
        </div>
    </div>
    
    <div class="form-group">
        <label class="font-weight-bold d-block">Status Perniagaan Semasa <span class="text-danger">*</span></label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status_perniagaan" id="status_aktif" value="Aktif">
            <label class="form-check-label" for="status_aktif">Aktif</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status_perniagaan" id="status_tidak_aktif" value="Tidak Aktif">
            <label class="form-check-label" for="status_tidak_aktif">Tidak Aktif</label>
        </div>
    </div>
    
    <div class="form-group">
        <label class="font-weight-bold" for="nama_syarikat_baru">Nama Syarikat Baru <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nama_syarikat_baru" name="nama_syarikat_baru">
    </div>
    
    <div class="form-group">
        <label class="font-weight-bold" for="justifikasi_tukar_nama">Justifikasi Rayuan <span class="text-danger">*</span></label>
        <textarea class="form-control" id="justifikasi_tukar_nama" name="justifikasi_tukar_nama" rows="3"></textarea>
    </div>
</div>

<div id="section-pangkalan" style="display:none;">
<div class="form-group">
        <label class="font-weight-bold" for="pangkalan_asal">Pangkalan Asal <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="pangkalan_asal" name="pangkalan_asal">
    </div>
    <div class="form-group">
        <label class="font-weight-bold" for="pangkalan_baru">Pangkalan Baru <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="pangkalan_baru" name="pangkalan_baru">
    </div>
    <div class="form-group">
        <label class="font-weight-bold" for="justifikasi_pindaan">Justifikasi Rayuan <span class="text-danger">*</span></label>
        <textarea class="form-control" id="justifikasi_pindaan" name="justifikasi_pindaan" rows="3"></textarea>
    </div>
</div>

<!-- Navigation Button -->
<div class="text-center mt-4">
<<<<<<< HEAD
    <button type="button" class="btn btn-sm" style="background-color: #F0F4F5; color: #000; border: 1px solid #F0F4F5; border-radius: 8px;" onclick="nextTab('dokumen-tab')">
        Seterusnya <i class="fas fa-arrow-right ms-2" style="color: #000;"></i>
    </button>
</div>

<script>
// Global function for handling jenis pindaan syarat change (inline event handler)
function handleJenisPindaanChange(value) {
    console.log('🎯 handleJenisPindaanChange called with:', value);
    
    // Get all section elements
    var sectionBahan = document.getElementById('section-bahan');
    var sectionPerolehan = document.getElementById('section-perolehan');
    var sectionPangkalan = document.getElementById('section-pangkalan');
    var sectionTukarPeralatan = document.getElementById('section-tukar-peralatan');
    var sectionTukarNamaSyarikat = document.getElementById('section-tukar-nama-syarikat');
    
    // Hide all sections first
    if (sectionBahan) sectionBahan.style.display = 'none';
    if (sectionPerolehan) sectionPerolehan.style.display = 'none';
    if (sectionPangkalan) sectionPangkalan.style.display = 'none';
    if (sectionTukarPeralatan) sectionTukarPeralatan.style.display = 'none';
    if (sectionTukarNamaSyarikat) sectionTukarNamaSyarikat.style.display = 'none';
    
    // Show the selected section
    if (value === 'Jenis bahan binaan vesel' && sectionBahan) {
        sectionBahan.style.display = 'block';
        console.log('✓ Showing section-bahan');
    } else if (value === 'Jenis perolehan' && sectionPerolehan) {
        sectionPerolehan.style.display = 'block';
        console.log('✓ Showing section-perolehan');
        const jenisPerolehanSelect = document.getElementById('jenis_perolehan');
        if (jenisPerolehanSelect) {
            jenisPerolehanSelect.dispatchEvent(new Event('change'));
        }
    } else if (value === 'Pangkalan' && sectionPangkalan) {
        sectionPangkalan.style.display = 'block';
        console.log('✓ Showing section-pangkalan');
    } else if (value === 'Tukar Jenis Peralatan' && sectionTukarPeralatan) {
        sectionTukarPeralatan.style.display = 'block';
        console.log('✓ Showing section-tukar-peralatan');
    } else if (value === 'Tukar Nama Pendaftaran Syarikat' && sectionTukarNamaSyarikat) {
        sectionTukarNamaSyarikat.style.display = 'block';
        console.log('✓ Showing section-tukar-nama-syarikat');
    }
    
    // Also update document section visibility for dokumen tab
    if (typeof updateDocumentSectionVisibility === 'function') {
        updateDocumentSectionVisibility(value);
    }
}

// Global function for handling kelulusan change (inline event handler)
function handleKelulusanChange(kelulusanId) {
    console.log('🎯 handleKelulusanChange called with:', kelulusanId);
    
    if (!kelulusanId) {
        var section = document.getElementById('permit-selection-section');
        if (section) section.style.display = 'none';
        
        const typeField = document.getElementById('application_type_field');
        if (typeField) {
            typeField.value = 'kvp07';
        }
        return;
    }
    
    var permitSection = document.getElementById('permit-selection-section');
    var permitCheckboxes = document.getElementById('permit-checkboxes');
    var kelulusanSelect = document.getElementById('kelulusan_perolehan_id');
    var typeField = document.getElementById('application_type_field');
    
    if (kelulusanSelect && typeField) {
        const selectedOption = kelulusanSelect.options[kelulusanSelect.selectedIndex];
        const permitType = (selectedOption?.dataset?.type || '').toLowerCase();
        if (permitType === 'kvp07' || permitType === 'kvp08') {
            typeField.value = permitType;
            console.log('✓ application_type_field updated to:', permitType);
        }
    }
    
    if (permitSection) {
        permitSection.style.display = 'block';
    }
    
    if (!permitCheckboxes) {
        console.error('permit-checkboxes element not found!');
        return;
    }
    
    permitCheckboxes.innerHTML = '<div class="alert alert-info">Loading permits...</div>';
    
    fetch('{{ url("/get-permits") }}/' + kelulusanId, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('Fetch response status:', response.status);
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Permits data received:', data);
        var permits = data.permits || [];
        permitCheckboxes.innerHTML = '';
        
        if (permits.length === 0) {
            permitCheckboxes.innerHTML = '<div class="alert alert-warning">Tiada permit dijumpai untuk kelulusan ini.</div>';
            return;
        }
        
        permits.forEach(function(permit) {
            var checkboxDiv = document.createElement('div');
            checkboxDiv.className = 'form-check mb-2';
            checkboxDiv.innerHTML = '<input class="form-check-input" type="checkbox" name="selected_permits[]" value="' + permit.id + '" id="permit_' + permit.id + '">' +
                '<label class="form-check-label" for="permit_' + permit.id + '">' +
                '<strong>' + permit.no_permit + '</strong> - ' + permit.jenis_peralatan +
                '<span class="badge bg-' + (permit.status === 'ada_kemajuan' ? 'success' : 'warning') + '">' +
                (permit.status === 'ada_kemajuan' ? 'Ada kemajuan' : 'Tiada kemajuan') +
                '</span>' +
                '</label>';
            permitCheckboxes.appendChild(checkboxDiv);
        });
        
        console.log('Successfully loaded ' + permits.length + ' permits');
    })
    .catch(error => {
        console.error('Error loading permits:', error);
        permitCheckboxes.innerHTML = '<div class="alert alert-danger">Ralat memuatkan permit. Sila cuba lagi.</div>';
    });
}
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== BUTIRAN PERMOHON SCRIPT STARTED ===');
    
=======
    <button type="button" class="btn btn-primary" onclick="nextTab('dokumen-tab')">
        Seterusnya <i class="fas fa-arrow-right ms-2"></i>
    </button>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
>>>>>>> testerebi/pali_MS04&MS05_2
    var selectJenisPindaan = document.getElementById('jenis_pindaan_syarat');
    var sectionBahan = document.getElementById('section-bahan');
    var sectionPerolehan = document.getElementById('section-perolehan');
    var sectionPangkalan = document.getElementById('section-pangkalan');
    var sectionTukarPeralatan = document.getElementById('section-tukar-peralatan');
    var sectionTukarNamaSyarikat = document.getElementById('section-tukar-nama-syarikat');

    function showSection() {
<<<<<<< HEAD
        if (!selectJenisPindaan) return;
        
        var value = selectJenisPindaan.value;
        console.log('showSection called with value:', value);
        
        // Hide all sections first
        if (sectionBahan) sectionBahan.style.display = 'none';
        if (sectionPerolehan) sectionPerolehan.style.display = 'none';
        if (sectionPangkalan) sectionPangkalan.style.display = 'none';
        if (sectionTukarPeralatan) sectionTukarPeralatan.style.display = 'none';
        if (sectionTukarNamaSyarikat) sectionTukarNamaSyarikat.style.display = 'none';
        
        // Show the selected section
        if (value === 'Jenis bahan binaan vesel' && sectionBahan) {
            sectionBahan.style.display = 'block';
            console.log('Showing section-bahan');
        } else if (value === 'Jenis perolehan' && sectionPerolehan) {
            sectionPerolehan.style.display = 'block';
            console.log('Showing section-perolehan');
        } else if (value === 'Pangkalan' && sectionPangkalan) {
            sectionPangkalan.style.display = 'block';
            console.log('Showing section-pangkalan');
        } else if (value === 'Tukar Jenis Peralatan' && sectionTukarPeralatan) {
            sectionTukarPeralatan.style.display = 'block';
            console.log('Showing section-tukar-peralatan');
        } else if (value === 'Tukar Nama Pendaftaran Syarikat' && sectionTukarNamaSyarikat) {
            sectionTukarNamaSyarikat.style.display = 'block';
            console.log('Showing section-tukar-nama-syarikat');
        }
    }

    if (selectJenisPindaan) {
        selectJenisPindaan.addEventListener('change', showSection);
        // Call showSection after a short delay to ensure DOM is ready
        setTimeout(showSection, 100);
    }
=======
        var value = selectJenisPindaan.value;
        sectionBahan.style.display = (value === 'Jenis bahan binaan vesel') ? '' : 'none';
        sectionPerolehan.style.display = (value === 'Jenis perolehan') ? '' : 'none';
        sectionPangkalan.style.display = (value === 'Pangkalan') ? '' : 'none';
        sectionTukarPeralatan.style.display = (value === 'Tukar Jenis Peralatan') ? '' : 'none';
        sectionTukarNamaSyarikat.style.display = (value === 'Tukar Nama Pendaftaran Syarikat') ? '' : 'none';
    }

    selectJenisPindaan.addEventListener('change', showSection);
    showSection();
>>>>>>> testerebi/pali_MS04&MS05_2

    var selectJenisPerolehan = document.getElementById('jenis_perolehan');
    var binaBaruDiv = document.getElementById('perolehan-bina-baru');
    var terpakaiDiv = document.getElementById('perolehan-terpakai-tempatan');
    var binaBaruLuarNegaraDiv = document.getElementById('perolehan-bina-baru-luar-negara');
    

    function showPerolehanSubSection() {
        if (!selectJenisPerolehan) return;
        var value = selectJenisPerolehan.value;
<<<<<<< HEAD
        if (binaBaruDiv) {
            binaBaruDiv.style.display = (value === 'bina_baru_dalam_negara') ? 'block' : 'none';
        }
        if (terpakaiDiv) {
            terpakaiDiv.style.display = (value === 'terpakai_tempatan' || value === 'terpakai_luar_negara') ? 'block' : 'none';
        }
        if (binaBaruLuarNegaraDiv) {
            binaBaruLuarNegaraDiv.style.display = (value === 'bina_baru_luar_negara') ? 'block' : 'none';
        }
=======
        binaBaruDiv.style.display = (value === 'bina_baru_dalam_negara') ? '' : 'none';
        terpakaiDiv.style.display = (value === 'terpakai_tempatan' || value === 'terpakai_luar_negara') ? '' : 'none';
        binaBaruLuarNegaraDiv.style.display = (value === 'bina_baru_luar_negara') ? '' : 'none';
>>>>>>> testerebi/pali_MS04&MS05_2
    }

    if (selectJenisPerolehan) {
        selectJenisPerolehan.addEventListener('change', showPerolehanSubSection);
        showPerolehanSubSection();
    }

<<<<<<< HEAD
    // Handle "Pernah Berdaftar" radio button changes
    var berdaftarYa = document.getElementById('berdaftar_ya');
    var berdaftarTidak = document.getElementById('berdaftar_tidak');
    var vesselRegistrationFields = document.getElementById('vessel-registration-fields');

    function toggleVesselRegistrationFields() {
        if (berdaftarYa && berdaftarYa.checked) {
            vesselRegistrationFields.style.display = '';
        } else {
            vesselRegistrationFields.style.display = 'none';
        }
    }

    if (berdaftarYa) {
        berdaftarYa.addEventListener('change', toggleVesselRegistrationFields);
    }
    if (berdaftarTidak) {
        berdaftarTidak.addEventListener('change', toggleVesselRegistrationFields);
    }

    // Handle kelulusan perolehan selection to load permits
    console.log('=== PERMIT LOADING SETUP ===');
    var kelulusanSelect = document.getElementById('kelulusan_perolehan_id');
    var permitSection = document.getElementById('permit-selection-section');
    var permitCheckboxes = document.getElementById('permit-checkboxes');
    console.log('kelulusanSelect found:', !!kelulusanSelect);
    console.log('permitSection found:', !!permitSection);
    console.log('permitCheckboxes found:', !!permitCheckboxes);
    
    if (kelulusanSelect) {
        console.log('kelulusanSelect current value:', kelulusanSelect.value);
    }
    
    console.log('kelulusanSelect found:', !!kelulusanSelect);
    console.log('permitSection found:', !!permitSection);
    console.log('permitCheckboxes found:', !!permitCheckboxes);
    
    if (kelulusanSelect) {
        console.log('kelulusanSelect current value:', kelulusanSelect.value);
    }
    
    function loadPermits(kelulusanId) {
        if (!kelulusanId) {
            if (permitSection) permitSection.style.display = 'none';
            return;
        }
        
        console.log('Loading permits for kelulusan:', kelulusanId);
        
        // Show permit section
        if (permitSection) {
            permitSection.style.display = 'block';
        }
        
        if (!permitCheckboxes) {
            console.error('permit-checkboxes element not found!');
            return;
        }
        
        // Show loading message
        permitCheckboxes.innerHTML = '<div class="alert alert-info">Loading permits...</div>';
        
        // Fetch permits for this kelulusan
        fetch(`{{ url('/get-permits') }}/${kelulusanId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            credentials: 'same-origin'
        })
            .then(response => {
                console.log('Fetch response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Permits data received:', data);
                const permits = data.permits || [];
                permitCheckboxes.innerHTML = '';
                
                if (permits.length === 0) {
                    permitCheckboxes.innerHTML = '<div class="alert alert-warning">Tiada permit dijumpai untuk kelulusan ini.</div>';
                    return;
                }
                
                permits.forEach(permit => {
                    const checkboxDiv = document.createElement('div');
                    checkboxDiv.className = 'form-check mb-2';
                    checkboxDiv.innerHTML = `
                        <input class="form-check-input" type="checkbox" name="selected_permits[]" value="${permit.id}" id="permit_${permit.id}">
                        <label class="form-check-label" for="permit_${permit.id}">
                            <strong>${permit.no_permit}</strong> - ${permit.jenis_peralatan}
                            <span class="badge bg-${permit.status === 'ada_kemajuan' ? 'success' : 'warning'}">
                                ${permit.status === 'ada_kemajuan' ? 'Ada kemajuan' : 'Tiada kemajuan'}
                            </span>
                        </label>
                    `;
                    permitCheckboxes.appendChild(checkboxDiv);
                });
                
                console.log(`Successfully loaded ${permits.length} permits`);
            })
            .catch(error => {
                console.error('Error loading permits:', error);
                permitCheckboxes.innerHTML = '<div class="alert alert-danger">Ralat memuatkan permit. Sila cuba lagi.</div>';
            });
    }
    
    console.log('About to attach change event listener...');
    
    if (kelulusanSelect) {
        console.log('Attaching change event listener to kelulusanSelect...');
        
        kelulusanSelect.addEventListener('change', function() {
            console.log('🔔 Kelulusan CHANGED! New value:', this.value);
            loadPermits(this.value);
        });
        
        console.log('✓ Change event listener attached successfully!');
        
        // If a value is already selected on page load, load permits
        if (kelulusanSelect.value) {
            // Ensure hidden application type reflects current selection
            const initialOption = kelulusanSelect.options[kelulusanSelect.selectedIndex];
            const initialType = (initialOption?.dataset?.type || '').toLowerCase();
            const typeField = document.getElementById('application_type_field');
            if (typeField && (initialType === 'kvp07' || initialType === 'kvp08')) {
                typeField.value = initialType;
            }
            console.log('Value already selected, loading permits...');
            setTimeout(function() {
                loadPermits(kelulusanSelect.value);
            }, 200);
        }
    } else {
        console.error('❌ kelulusanSelect element not found!');
    }
    
    console.log('=== PERMIT LOADING SETUP COMPLETE ===');

=======
>>>>>>> testerebi/pali_MS04&MS05_2
    // Handle permit number selection for equipment change
    var selectNoPermit = document.getElementById('no_permit_peralatan');
    if (selectNoPermit) {
        selectNoPermit.addEventListener('change', function() {
            var displayPermitNo = document.getElementById('display_permit_no');
            if (displayPermitNo) {
                displayPermitNo.textContent = this.value;
            }
        });
    }

    // Handle limbungan selection for auto-filling fields
    var selectLimbungan = document.getElementById('nama_limbungan_baru');
    if (selectLimbungan) {
        selectLimbungan.addEventListener('change', function() {
            // Mock data for limbungan - in real implementation, this would come from database
            var limbunganData = {
                'Limbungan A': {
                    negeri: 'Selangor',
                    daerah: 'Klang',
                    alamat: 'Jalan Limbungan A, Taman Limbungan, 42000 Klang, Selangor',
                    poskod: '42000'
                },
                'Limbungan B': {
                    negeri: 'Johor',
                    daerah: 'Johor Bahru',
                    alamat: 'Jalan Limbungan B, Taman Limbungan, 80000 Johor Bahru, Johor',
                    poskod: '80000'
                },
                'Limbungan C': {
                    negeri: 'Pulau Pinang',
                    daerah: 'Georgetown',
                    alamat: 'Jalan Limbungan C, Taman Limbungan, 10000 Georgetown, Pulau Pinang',
                    poskod: '10000'
                },
                'Limbungan D': {
                    negeri: 'Sabah',
                    daerah: 'Kota Kinabalu',
                    alamat: 'Jalan Limbungan D, Taman Limbungan, 88000 Kota Kinabalu, Sabah',
                    poskod: '88000'
                }
            };

            var selectedLimbungan = this.value;
            if (limbunganData[selectedLimbungan]) {
                var data = limbunganData[selectedLimbungan];
                document.getElementById('negeri_limbungan_baru').value = data.negeri;
                document.getElementById('daerah_baru').value = data.daerah;
                document.getElementById('alamat_baru').value = data.alamat;
                document.getElementById('poskod_baru').value = data.poskod;
            } else {
                // Clear fields if no limbungan selected
                document.getElementById('negeri_limbungan_baru').value = '';
                document.getElementById('daerah_baru').value = '';
                document.getElementById('alamat_baru').value = '';
                document.getElementById('poskod_baru').value = '';
            }
        });
    }

    // Load existing draft data if available
    @if(isset($existingDraft) && $existingDraft)
<<<<<<< HEAD
        console.log('Loading existing draft data...');
        
        // Populate form fields with draft data - only if values exist and are not empty
        if ('{{ $existingDraft->jenis_pindaan_syarat }}' && '{{ $existingDraft->jenis_pindaan_syarat }}'.trim() !== '') {
            document.getElementById('jenis_pindaan_syarat').value = '{{ $existingDraft->jenis_pindaan_syarat }}';
        }
        if ('{{ $existingDraft->jenis_bahan_binaan_vesel }}') {
            document.getElementById('jenis_bahan_binaan_vesel').value = '{{ $existingDraft->jenis_bahan_binaan_vesel }}';
        }
        if ('{{ $existingDraft->nyatakan }}') {
            document.getElementById('nyatakan').value = '{{ $existingDraft->nyatakan }}';
        }
        if ('{{ $existingDraft->jenis_perolehan }}') {
            document.getElementById('jenis_perolehan').value = '{{ $existingDraft->jenis_perolehan }}';
        }
        if ('{{ $existingDraft->nama_limbungan_baru }}') {
            document.getElementById('nama_limbungan_baru').value = '{{ $existingDraft->nama_limbungan_baru }}';
        }
        if ('{{ $existingDraft->negeri_limbungan_baru }}') {
            document.getElementById('negeri_limbungan_baru').value = '{{ $existingDraft->negeri_limbungan_baru }}';
        }
        if ('{{ $existingDraft->daerah_baru }}') {
            document.getElementById('daerah_baru').value = '{{ $existingDraft->daerah_baru }}';
        }
        if ('{{ $existingDraft->alamat_baru }}') {
            document.getElementById('alamat_baru').value = '{{ $existingDraft->alamat_baru }}';
        }
        if ('{{ $existingDraft->poskod_baru }}') {
            document.getElementById('poskod_baru').value = '{{ $existingDraft->poskod_baru }}';
        }
        if ('{{ $existingDraft->pernah_berdaftar }}') {
            var berdaftarValue = '{{ $existingDraft->pernah_berdaftar }}';
            if (berdaftarValue === 'ya') {
                document.getElementById('berdaftar_ya').checked = true;
            } else if (berdaftarValue === 'tidak') {
                document.getElementById('berdaftar_tidak').checked = true;
            }
            toggleVesselRegistrationFields(); // Show/hide fields based on selection
        }
        if ('{{ $existingDraft->no_pendaftaran_vesel }}') {
            document.getElementById('no_pendaftaran_vesel').value = '{{ $existingDraft->no_pendaftaran_vesel }}';
        }
        if ('{{ $existingDraft->negeri_asal_vesel }}') {
            document.getElementById('negeri_asal_vesel').value = '{{ $existingDraft->negeri_asal_vesel }}';
        }
        if ('{{ $existingDraft->pelabuhan_pangkalan }}') {
            document.getElementById('pelabuhan_pangkalan').value = '{{ $existingDraft->pelabuhan_pangkalan }}';
        }
        if ('{{ $existingDraft->pangkalan_asal }}') {
            document.getElementById('pangkalan_asal').value = '{{ $existingDraft->pangkalan_asal }}';
        }
        if ('{{ $existingDraft->pangkalan_baru }}') {
            document.getElementById('pangkalan_baru').value = '{{ $existingDraft->pangkalan_baru }}';
        }
        if ('{{ $existingDraft->justifikasi_pindaan }}') {
            document.getElementById('justifikasi_pindaan').value = '{{ $existingDraft->justifikasi_pindaan }}';
        }
        if ('{{ $existingDraft->justifikasi_perolehan }}') {
            document.getElementById('justifikasi_perolehan').value = '{{ $existingDraft->justifikasi_perolehan }}';
        }
        
        // New fields for Vesel Bina Baru Luar Negara
        if ('{{ $existingDraft->alamat_limbungan_luar_negara }}') {
            document.getElementById('alamat_limbungan_luar_negara').value = '{{ $existingDraft->alamat_limbungan_luar_negara }}';
        }
        if ('{{ $existingDraft->negara_limbungan }}') {
            document.getElementById('negara_limbungan').value = '{{ $existingDraft->negara_limbungan }}';
        }
        
        // New fields for equipment change
        if ('{{ $existingDraft->no_permit_peralatan }}') {
            document.getElementById('no_permit_peralatan').value = '{{ $existingDraft->no_permit_peralatan }}';
        }
        if ('{{ $existingDraft->jenis_peralatan_asal }}') {
            document.getElementById('jenis_peralatan_asal').value = '{{ $existingDraft->jenis_peralatan_asal }}';
        }
        if ('{{ $existingDraft->jenis_peralatan_baru }}') {
            document.getElementById('jenis_peralatan_baru').value = '{{ $existingDraft->jenis_peralatan_baru }}';
        }
        if ('{{ $existingDraft->justifikasi_tukar_peralatan }}') {
            document.getElementById('justifikasi_tukar_peralatan').value = '{{ $existingDraft->justifikasi_tukar_peralatan }}';
        }
        
        // New fields for company name change
        if ('{{ $existingDraft->no_pendaftaran_perniagaan }}') {
            document.getElementById('no_pendaftaran_perniagaan').value = '{{ $existingDraft->no_pendaftaran_perniagaan }}';
        }
        if ('{{ $existingDraft->tarikh_pendaftaran_syarikat }}') {
            document.getElementById('tarikh_pendaftaran_syarikat').value = '{{ $existingDraft->tarikh_pendaftaran_syarikat }}';
        }
        if ('{{ $existingDraft->tarikh_luput_pendaftaran }}') {
            document.getElementById('tarikh_luput_pendaftaran').value = '{{ $existingDraft->tarikh_luput_pendaftaran }}';
        }
        if ('{{ $existingDraft->status_perniagaan }}') {
            document.getElementById('status_perniagaan').value = '{{ $existingDraft->status_perniagaan }}';
        }
        if ('{{ $existingDraft->nama_syarikat_baru }}') {
            document.getElementById('nama_syarikat_baru').value = '{{ $existingDraft->nama_syarikat_baru }}';
        }
        if ('{{ $existingDraft->justifikasi_tukar_nama }}') {
            document.getElementById('justifikasi_tukar_nama').value = '{{ $existingDraft->justifikasi_tukar_nama }}';
        }
        
        // IMPORTANT: Trigger change events to properly show appropriate sections
        // This ensures the form behaves as if the user actually made the selections
        console.log('Triggering change events for draft data...');
        
        // Trigger jenis pindaan syarat change event
        if (selectJenisPindaan && selectJenisPindaan.value) {
            selectJenisPindaan.dispatchEvent(new Event('change'));
            console.log('Triggered jenis_pindaan_syarat change event');
        }
        
        // Trigger jenis perolehan change event if applicable
        if (selectJenisPerolehan && selectJenisPerolehan.value) {
            selectJenisPerolehan.dispatchEvent(new Event('change'));
            console.log('Triggered jenis_perolehan change event');
        }
        
        // Trigger other change events
        if (selectNoPermit && selectNoPermit.value) {
            selectNoPermit.dispatchEvent(new Event('change'));
        }
        if (selectLimbungan && selectLimbungan.value) {
=======
        // Populate form fields with draft data
        document.getElementById('jenis_pindaan_syarat').value = '{{ $existingDraft->jenis_pindaan_syarat }}';
        document.getElementById('jenis_bahan_binaan_vesel').value = '{{ $existingDraft->jenis_bahan_binaan_vesel }}';
        document.getElementById('nyatakan').value = '{{ $existingDraft->nyatakan }}';
        document.getElementById('jenis_perolehan').value = '{{ $existingDraft->jenis_perolehan }}';
        document.getElementById('nama_limbungan_baru').value = '{{ $existingDraft->nama_limbungan_baru }}';
        document.getElementById('negeri_limbungan_baru').value = '{{ $existingDraft->negeri_limbungan_baru }}';
        document.getElementById('daerah_baru').value = '{{ $existingDraft->daerah_baru }}';
        document.getElementById('alamat_baru').value = '{{ $existingDraft->alamat_baru }}';
        document.getElementById('poskod_baru').value = '{{ $existingDraft->poskod_baru }}';
        document.getElementById('pernah_berdaftar').value = '{{ $existingDraft->pernah_berdaftar }}';
        document.getElementById('no_pendaftaran_vesel').value = '{{ $existingDraft->no_pendaftaran_vesel }}';
        document.getElementById('negeri_asal_vesel').value = '{{ $existingDraft->negeri_asal_vesel }}';
        document.getElementById('pelabuhan_pangkalan').value = '{{ $existingDraft->pelabuhan_pangkalan }}';
        document.getElementById('pangkalan_asal').value = '{{ $existingDraft->pangkalan_asal }}';
        document.getElementById('pangkalan_baru').value = '{{ $existingDraft->pangkalan_baru }}';
        document.getElementById('justifikasi_pindaan').value = '{{ $existingDraft->justifikasi_pindaan }}';
        document.getElementById('justifikasi_perolehan').value = '{{ $existingDraft->justifikasi_perolehan }}';
        
        // New fields for Vesel Bina Baru Luar Negara
        document.getElementById('alamat_limbungan_luar_negara').value = '{{ $existingDraft->alamat_limbungan_luar_negara }}';
        document.getElementById('negara_limbungan').value = '{{ $existingDraft->negara_limbungan }}';
        
        // New fields for equipment change
        document.getElementById('no_permit_peralatan').value = '{{ $existingDraft->no_permit_peralatan }}';
        document.getElementById('jenis_peralatan_asal').value = '{{ $existingDraft->jenis_peralatan_asal }}';
        document.getElementById('jenis_peralatan_baru').value = '{{ $existingDraft->jenis_peralatan_baru }}';
        document.getElementById('justifikasi_tukar_peralatan').value = '{{ $existingDraft->justifikasi_tukar_peralatan }}';
        
        // New fields for company name change
        document.getElementById('no_pendaftaran_perniagaan').value = '{{ $existingDraft->no_pendaftaran_perniagaan }}';
        document.getElementById('tarikh_pendaftaran_syarikat').value = '{{ $existingDraft->tarikh_pendaftaran_syarikat }}';
        document.getElementById('tarikh_luput_pendaftaran').value = '{{ $existingDraft->tarikh_luput_pendaftaran }}';
        document.getElementById('status_perniagaan').value = '{{ $existingDraft->status_perniagaan }}';
        document.getElementById('nama_syarikat_baru').value = '{{ $existingDraft->nama_syarikat_baru }}';
        document.getElementById('justifikasi_tukar_nama').value = '{{ $existingDraft->justifikasi_tukar_nama }}';
        
        // Trigger change events to show appropriate sections
        selectJenisPindaan.dispatchEvent(new Event('change'));
        if (selectJenisPerolehan) {
            selectJenisPerolehan.dispatchEvent(new Event('change'));
        }
        if (selectNoPermit) {
            selectNoPermit.dispatchEvent(new Event('change'));
        }
        if (selectLimbungan) {
>>>>>>> testerebi/pali_MS04&MS05_2
            selectLimbungan.dispatchEvent(new Event('change'));
        }
        
        // Trigger document section update
<<<<<<< HEAD
        if (typeof updateDocumentSectionVisibility === 'function' && selectJenisPindaan && selectJenisPindaan.value) {
            updateDocumentSectionVisibility(selectJenisPindaan.value);
            console.log('Updated document section visibility');
        }
        
        // IMPORTANT: Also handle kelulusan perolehan selection if it exists in draft
        // This ensures the permit selection section appears when it should
        const kelulusanSelect = document.getElementById('kelulusan_perolehan_id');
        if (kelulusanSelect && '{{ $existingDraft->kelulusan_perolehan_id }}' && '{{ $existingDraft->kelulusan_perolehan_id }}'.trim() !== '') {
            kelulusanSelect.value = '{{ $existingDraft->kelulusan_perolehan_id }}';
            
            // Load permits and restore selected permits
            const kelulusanId = '{{ $existingDraft->kelulusan_perolehan_id }}';
            const selectedPermits = '{{ $existingDraft->selected_permits }}';
            
            // Load permits first
            loadPermits(kelulusanId);
            
            // Restore selected permits after a short delay to ensure permits are loaded
            setTimeout(() => {
                if (selectedPermits && selectedPermits !== 'null' && selectedPermits !== '') {
                    try {
                        const permitIds = JSON.parse(selectedPermits);
                        permitIds.forEach(permitId => {
                            const checkbox = document.querySelector(`input[name="selected_permits[]"][value="${permitId}"]`);
                            if (checkbox) {
                                checkbox.checked = true;
                            }
                        });
                    } catch (e) {
                        console.error('Error parsing selected permits:', e);
                    }
                }
            }, 500);
            
            console.log('Triggered kelulusan_perolehan_id change event');
        }
        
        console.log('Draft data loading completed');
=======
        if (typeof updateDocumentSectionVisibility === 'function') {
            updateDocumentSectionVisibility(selectJenisPindaan.value);
        }
>>>>>>> testerebi/pali_MS04&MS05_2
    @endif
});
</script>
@endpush
<<<<<<< HEAD
=======
 
>>>>>>> testerebi/pali_MS04&MS05_2
