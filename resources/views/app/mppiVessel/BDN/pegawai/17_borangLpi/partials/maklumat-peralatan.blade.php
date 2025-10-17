<div class="tab-pane fade" id="maklumatperalatan" role="tabpanel" aria-labelledby="maklumatperalatan-tab">
    <div class="card-body">
        <h5>Maklumat Peralatan Menangkap Ikan</h5>
        
        <!-- Question about fishing equipment -->
        <div class="mt-4">
            <div class="form-group">
                <label class="form-label">Adakah peralatan menangkap ikan dijumpai? <span class="text-danger">*</span></label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tools_found" id="tools_found_yes" value="1" {{ $fishingEquipment && $fishingEquipment->count() > 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="tools_found_yes">
                        Ya
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tools_found" id="tools_found_no" value="0" {{ !$fishingEquipment || $fishingEquipment->count() == 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="tools_found_no">
                        Tidak
                    </label>
                </div>
            </div>
        </div>

        <!-- Equipment Table (shown only when "Ya" is selected) -->
        <div id="equipment_table_container" class="mt-4" style="display: {{ $fishingEquipment && $fishingEquipment->count() > 0 ? 'block' : 'none' }};">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Senarai Peralatan Menangkap Ikan</h6>
                </div>
                <div class="card-body">
                    <!-- Equipment Selection -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kumpulan Peralatan <span class="text-danger">*</span></label>
                            <select class="form-select" id="equipment_group_select">
                                <option value="">Sila Pilih</option>
                                <option value="Pukat Tunda">Pukat Tunda</option>
                                <option value="Pukat Hanyut">Pukat Hanyut</option>
                                <option value="Pukat Jerut">Pukat Jerut</option>
                                <option value="Pukat Tarik">Pukat Tarik</option>
                                <option value="Jala">Jala</option>
                                <option value="Bubu">Bubu</option>
                                <option value="Rawai">Rawai</option>
                                <option value="Pancing">Pancing</option>
                                <option value="Serok">Serok</option>
                                <option value="Tangguk">Tangguk</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nama Peralatan <span class="text-danger">*</span></label>
                            <select class="form-select" id="equipment_name_select">
                                <option value="">Sila Pilih Nama Peralatan</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Kuantiti <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="equipment_quantity" min="1" value="1">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Catatan</label>
                            <input type="text" class="form-control" id="equipment_notes" placeholder="Catatan (pilihan)">
                        </div>
                    </div>
                    
                    <!-- Add Equipment Button -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-success" id="add_equipment_btn">
                            <i class="fa fa-plus"></i> Tambah Peralatan
                        </button>
                        <button type="button" class="btn btn-info ms-2" onclick="testDropdown()">
                            <i class="fa fa-test"></i> Test Dropdown
                        </button>
                    </div>

                    <!-- Equipment Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="equipment_table">
                            <thead class="table-primary">
                                <tr>
                                    <th width="5%">No.</th>
                                    <th width="20%">Kumpulan Peralatan</th>
                                    <th width="20%">Nama Peralatan</th>
                                    <th width="10%">Kuantiti</th>
                                    <th width="20%">Catatan</th>
                                    <th width="10%">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="equipment_table_body">
                                @if($fishingEquipment && $fishingEquipment->count() > 0)
                                    @foreach($fishingEquipment as $index => $equipment)
                                        <tr data-equipment-id="{{ $equipment->id }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <input type="hidden" name="equipment_items[{{ $index }}][equipment_group]" value="{{ $equipment->equipment_group ?? '' }}">
                                                {{ $equipment->equipment_group ?? '' }}
                                            </td>
                                            <td>
                                                <input type="hidden" name="equipment_items[{{ $index }}][equipment_name]" value="{{ $equipment->equipment_name }}">
                                                {{ $equipment->equipment_name }}
                                            </td>
                                            <td>
                                                <input type="hidden" name="equipment_items[{{ $index }}][quantity]" value="{{ $equipment->quantity }}">
                                                {{ $equipment->quantity }}
                                            </td>
                                            <td>
                                                <input type="hidden" name="equipment_items[{{ $index }}][notes]" value="{{ $equipment->notes }}">
                                                {{ $equipment->notes }}
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-equipment">
                                                    <i class="fa fa-trash"></i> Padam
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr id="no_equipment_row">
                                        <td colspan="6" class="text-center text-muted">
                                            Tiada peralatan ditambah. Sila pilih peralatan di atas.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button-->
        <div class="d-flex justify-content-end gap-2 mt-8">
            <button type="button" class="btn btn-dark" id="kembaliBtnPeralatan">
                <i class="fa fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-custom">
                <i class="fa fa-save"></i> Simpan</button>
            <button type="button" class="btn btn-primary" id="seterusnyaBtnPeralatan">
                Seterusnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let equipmentCounter = {!! $fishingEquipment ? $fishingEquipment->count() : 0 !!};
    
    // Equipment data - dummy data for each group
    const equipmentData = {
        'Pukat Tunda': [
            'Pukat Tunda Dasar',
            'Pukat Tunda Pertengahan',
            'Pukat Tunda Permukaan',
            'Pukat Tunda Pelagik',
            'Pukat Tunda Demersal'
        ],
        'Pukat Hanyut': [
            'Pukat Hanyut Permukaan',
            'Pukat Hanyut Pertengahan',
            'Pukat Hanyut Dasar',
            'Pukat Hanyut Pelagik'
        ],
        'Pukat Jerut': [
            'Pukat Jerut Ikan',
            'Pukat Jerut Udang',
            'Pukat Jerut Campuran',
            'Pukat Jerut Kecil'
        ],
        'Pukat Tarik': [
            'Pukat Tarik Dasar',
            'Pukat Tarik Pertengahan',
            'Pukat Tarik Permukaan'
        ],
        'Jala': [
            'Jala Hempas',
            'Jala Tarik',
            'Jala Lingkar',
            'Jala Insang',
            'Jala Pukat'
        ],
        'Bubu': [
            'Bubu Ikan',
            'Bubu Udang',
            'Bubu Ketam',
            'Bubu Sotong'
        ],
        'Rawai': [
            'Rawai Dasar',
            'Rawai Permukaan',
            'Rawai Tenggiri',
            'Rawai Tuna',
            'Rawai Campuran'
        ],
        'Pancing': [
            'Pancing Tangan',
            'Pancing Joran',
            'Pancing Rawai',
            'Pancing Umpan'
        ],
        'Serok': [
            'Serok Ikan',
            'Serok Udang',
            'Serok Ketam',
            'Serok Siput'
        ],
        'Tangguk': [
            'Tangguk Ikan',
            'Tangguk Udang',
            'Tangguk Ketam'
        ],
        'Lain-lain': [
            'Alat Tangkap Lain',
            'Peralatan Tambahan',
            'Kelengkapan Khas'
        ]
    };
    
    // Show/hide equipment table based on radio button selection
    const toolsFoundRadios = document.querySelectorAll('input[name="tools_found"]');
    const equipmentContainer = document.getElementById('equipment_table_container');
    
    toolsFoundRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === '1') {
                equipmentContainer.style.display = 'block';
            } else {
                equipmentContainer.style.display = 'none';
                // Clear the table when "No" is selected
                clearEquipmentTable();
            }
        });
    });
    
    // Dynamic dropdown functionality
    const equipmentGroupSelect = document.getElementById('equipment_group_select');
    const equipmentNameSelect = document.getElementById('equipment_name_select');
    
    console.log('Equipment group select element:', equipmentGroupSelect);
    console.log('Equipment name select element:', equipmentNameSelect);
    console.log('Equipment data available:', equipmentData);
    
    if (equipmentGroupSelect && equipmentNameSelect) {
        console.log('Elements found, setting up event listeners...');
        
        // Try multiple event binding approaches
        equipmentGroupSelect.onchange = function() {
            console.log('onchange triggered');
            handleEquipmentGroupChange.call(this);
        };
        
        equipmentGroupSelect.addEventListener('change', function(e) {
            console.log('addEventListener change triggered');
            handleEquipmentGroupChange.call(this);
        });
        
        // Try jQuery if available
        if (typeof $ !== 'undefined') {
            $('#equipment_group_select').on('change', function() {
                console.log('jQuery change event triggered');
                handleEquipmentGroupChange.call(this);
            });
        }
        
        console.log('Event listeners attached successfully');
    } else {
        console.error('Could not find dropdown elements');
    }
    
    // Define the change handler function
    function handleEquipmentGroupChange() {
        const selectedGroup = this.value;
        console.log('Change event triggered - Selected group:', selectedGroup);
        equipmentNameSelect.innerHTML = '<option value="">Sila Pilih Nama Peralatan</option>';
        
        if (selectedGroup && equipmentData[selectedGroup]) {
            console.log('Equipment data for', selectedGroup, ':', equipmentData[selectedGroup]);
            equipmentData[selectedGroup].forEach(equipmentName => {
                const option = document.createElement('option');
                option.value = equipmentName;
                option.textContent = equipmentName;
                equipmentNameSelect.appendChild(option);
            });
            console.log('Options added to dropdown');
        } else {
            console.log('No equipment data found for:', selectedGroup);
        }
    }
    
    // Test function to manually populate dropdown
    window.testDropdown = function() {
        console.log('Testing dropdown population...');
        if (equipmentNameSelect) {
            equipmentNameSelect.innerHTML = '<option value="">Sila Pilih Nama Peralatan</option>';
            if (equipmentData['Pukat Tunda']) {
                equipmentData['Pukat Tunda'].forEach(equipmentName => {
                    const option = document.createElement('option');
                    option.value = equipmentName;
                    option.textContent = equipmentName;
                    equipmentNameSelect.appendChild(option);
                });
                console.log('Test: Pukat Tunda options added');
            }
        }
    };
    
    // Add equipment button functionality
    const addEquipmentBtn = document.getElementById('add_equipment_btn');
    const equipmentQuantity = document.getElementById('equipment_quantity');
    const equipmentNotes = document.getElementById('equipment_notes');
    const equipmentTableBody = document.getElementById('equipment_table_body');
    
    addEquipmentBtn.addEventListener('click', function() {
        const equipmentGroup = equipmentGroupSelect.value;
        const equipmentName = equipmentNameSelect.value;
        const quantity = equipmentQuantity.value;
        const notes = equipmentNotes.value;
        
        if (!equipmentGroup || !equipmentName || !quantity) {
            alert('Sila isi semua ruangan yang wajib diisi.');
            return;
        }
        
        // Remove "no equipment" row if it exists
        const noEquipmentRow = document.getElementById('no_equipment_row');
        if (noEquipmentRow) {
            noEquipmentRow.remove();
        }
        
        // Add new row
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>${equipmentCounter + 1}</td>
            <td>
                <input type="hidden" name="equipment_items[${equipmentCounter}][equipment_group]" value="${equipmentGroup}">
                ${equipmentGroup}
            </td>
            <td>
                <input type="hidden" name="equipment_items[${equipmentCounter}][equipment_name]" value="${equipmentName}">
                ${equipmentName}
            </td>
            <td>
                <input type="hidden" name="equipment_items[${equipmentCounter}][quantity]" value="${quantity}">
                ${quantity}
            </td>
            <td>
                <input type="hidden" name="equipment_items[${equipmentCounter}][notes]" value="${notes}">
                ${notes}
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-equipment">
                    <i class="fa fa-trash"></i> Padam
                </button>
            </td>
        `;
        
        equipmentTableBody.appendChild(newRow);
        equipmentCounter++;
        
        // Clear form
        equipmentGroupSelect.value = '';
        equipmentNameSelect.innerHTML = '<option value="">Sila Pilih Nama Peralatan</option>';
        equipmentQuantity.value = '1';
        equipmentNotes.value = '';
    });
    
    // Remove equipment functionality
    equipmentTableBody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-equipment')) {
            const row = e.target.closest('tr');
            row.remove();
            updateEquipmentNumbers();
            
            // If no equipment left, show "no equipment" message
            if (equipmentTableBody.children.length === 0) {
                const noEquipmentRow = document.createElement('tr');
                noEquipmentRow.id = 'no_equipment_row';
                noEquipmentRow.innerHTML = `
                    <td colspan="6" class="text-center text-muted">
                        Tiada peralatan ditambah. Sila pilih peralatan di atas.
                    </td>
                `;
                equipmentTableBody.appendChild(noEquipmentRow);
            }
        }
    });
    
    function updateEquipmentNumbers() {
        const rows = equipmentTableBody.querySelectorAll('tr:not(#no_equipment_row)');
        rows.forEach((row, index) => {
            const firstCell = row.querySelector('td:first-child');
            if (firstCell) {
                firstCell.textContent = index + 1;
            }
        });
    }
    
    function clearEquipmentTable() {
        equipmentTableBody.innerHTML = `
            <tr id="no_equipment_row">
                <td colspan="6" class="text-center text-muted">
                    Tiada peralatan ditambah. Sila pilih peralatan di atas.
                </td>
            </tr>
        `;
        equipmentCounter = 0;
    }

    // Setup seterusnya button for this tab
    const seterusnyaBtnPeralatan = document.getElementById('seterusnyaBtnPeralatan');
    if (seterusnyaBtnPeralatan) {
        seterusnyaBtnPeralatan.addEventListener('click', function () {
            console.log('Seterusnya button clicked - navigating to alat pelayaran tab');
            
            // Navigate to next tab
            const nextTabElement = document.getElementById('alatpelayaran');
            if (nextTabElement) {
                const nextTab = new bootstrap.Tab(nextTabElement);
                nextTab.show();
            } else {
                console.error('Tab element with ID "alatpelayaran" not found');
            }
        });
        console.log('Seterusnya button peralatan initialized');
    } else {
        console.error('Button with ID "seterusnyaBtnPeralatan" not found');
    }

    // Setup kembali button for this tab
    const kembaliBtnPeralatan = document.getElementById('kembaliBtnPeralatan');
    if (kembaliBtnPeralatan) {
        kembaliBtnPeralatan.addEventListener('click', function () {
            console.log('Kembali button clicked - navigating to maklumat enjin tab');
            const prevTabElement = document.getElementById('maklumatenjin');
            if (prevTabElement) {
                const prevTab = new bootstrap.Tab(prevTabElement);
                prevTab.show();
            } else {
                console.error('Tab element with ID "maklumatenjin" not found');
            }
        });
        console.log('Kembali button peralatan initialized');
    } else {
        console.error('Button with ID "kembaliBtnPeralatan" not found');
    }
});
</script>
