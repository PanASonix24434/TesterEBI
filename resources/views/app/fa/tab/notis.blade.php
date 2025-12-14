<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="notis" role="tabpanel" aria-labelledby="notis-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Laporan Pensampelan Benih Kerang Semulajadi</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <form id="notisform">
            <div class="row">
                <div class="col-4">
                    <div class="mb-6">
                        <label for="negeri" class="form-label">1. Negeri<span class="text-danger">*</span></label>
                        <select class="form-select select2bs5" name="negeri" id="negeri" autocomplete="off" required height="100%">
                            <option value="">{{ __('app.please_select')}}</option>
                            @foreach ($negeri as $id => $n)
                                <option value="{{$id}}">{{$n['nama']}}</option>      
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-4">
                    <div class="mb-3">
                        <label for="daerah" class="form-label">2. Daerah<span class="text-danger">*</span></label>
                        <select class="form-select select2bs5" name="daerah" id="daerah" autocomplete="off" required height="100%">
                            <option value="">{{ __('app.please_select')}}</option>
                        </select>      
                    </div>
                </div>
                <div class="col-4">
                    <div class="mb-3">
                        <label for="pengkalan" class="form-label">3. Pengkalan<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="pengkalan" id="pengkalan" autocomplete="off" required value="{{ $form?->hub?->name }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="tempohbenih)display" class="form-label">4. Tempoh Pengutipan Benih<span class="text-danger">*</span></label>
                        <input type="text" id="tempohbenih_display" class="form-control" autocomplete="off"
                            @if ($form?->start_date && $form?->end_date)
                                value="{{ $form->start_date?->format('d/m/Y') }} - {{ $form->end_date?->format('d/m/Y') }}"
                            @endif
                        />
                        <input type="hidden" id="startdate" name="startdate" value="{{$form?->start_date?->format('Y-m-d')}}"/>
                        <input type="hidden" id="enddate" name="enddate" value="{{$form?->end_date?->format('Y-m-d')}}"/>

                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <label for="tarikhlesen" class="form-label">5. Tarikh Pengeluaran Lesen<span class="text-danger">*</span></label>
                        <input type="date" name="tarikhlesen" class="form-control " id="tarikhlesen" value="{{$form?->issued_date?->format('Y-m-d')}}">        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="peralatan" class="form-label mb-0">
                                6. Lokasi Pengambilan Benih Kerang Semulajadi
                                <span class="text-danger">*</span>
                            </label>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addRow('lokasi', 'lokasitable')">Tambah</button>
                        </div>   
                        <table id="lokasitable" class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lokasi</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @foreach ($form->area_location ?? [] as  $area_location)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td><input type="text" class="form-control" name="lokasi[]" value="{{$area_location->name}}"></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove(); updateRowNumbers('lokasitable')">
                                                Padam
                                            </button> 
                                        </td>                                   
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="peralatan" class="form-label mb-0">
                                7. Peralatan Dibenarkan Untuk Pengambilan Benih
                                <span class="text-danger">*</span>
                            </label>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addRow('peralatan', 'peralatantable')">Tambah</button>
                        </div>                        
                        <table id="peralatantable" class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>No </th>
                                    <th>Nama Peralatan</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($form->items ?? [] as  $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td><input type="text" class="form-control" name="peralatan[]" value="{{$item->name}}"></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove(); updateRowNumbers('peralatantable')">
                                                Padam
                                            </button>     
                                        </td>                               
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>

        <hr>                  
    </div>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-secondary btn-sm" onclick="nextTab('laporan-tab','notisform')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>

        {!! $save ?? '' !!}
        {!! $savesubmit ?? '' !!}


    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const negeriData = @json($negeri);

        $('#negeri').on('change', function () {
            const negeriId = $(this).val();
            const daerahSelect = $('#daerah');
            const pengkalanSelect = $('#pengkalan');

            daerahSelect.empty().append('<option value="">Sila Pilih</option>');
            pengkalanSelect.empty().append('<option value="">Sila Pilih</option>');

            if (negeriId && negeriData[negeriId]) {
                const daerahList = negeriData[negeriId]['daerah'];

                daerahList.forEach(daerah => {
                    daerahSelect.append(
                        $('<option>', {
                            value: daerah.id,
                            text: daerah.name,
                            'data-pengkalan': JSON.stringify(daerah.pengkalan || [])
                        })
                    );
                });
            }

            if (!window.restoringForm) {
                daerahSelect.val(null).trigger('change');
                daerahSelect.trigger('change.select2');
                pengkalanSelect.trigger('change.select2');
            }
            
        });

       

        const selectedState = "{{ $form->state_id ?? '' }}";
        const selectedDistrict = "{{ $form->district_id ?? '' }}";
        const selectedHub = "{{ $form->hub_id ?? '' }}";

        if (selectedState) {
            $('#negeri').val(selectedState).trigger('change');
            console.log([selectedState,selectedDistrict,selectedHub]);
            const daerahList = negeriData[selectedState]?.daerah || [];

            const daerahSelect = $('#daerah');
            daerahSelect.empty().append('<option value="">Sila Pilih</option>');
            
            daerahList.forEach(daerah => {
                daerahSelect.append(
                    $('<option>', {
                        value: daerah.id,
                        text: daerah.name,
                        'data-pengkalan': JSON.stringify(daerah.pengkalan || [])
                    })
                );
            });

            daerahSelect.val(selectedDistrict).trigger('change');

            const selectedDaerah = daerahList.find(d => d.id == selectedDistrict);

        }
    });


</script>


@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tempohbenih_display').daterangepicker({
                locale: { format: 'DD/MM/YYYY' },
                autoUpdateInput: false,
                autoApply: true
            }).on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
                $('#startdate').val(picker.startDate.format('YYYY-MM-DD'));
                $("#enddate").val(picker.endDate.format('YYYY-MM-DD'));
            }).on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                $('#tempohbenih').val('');
            });
        });
    </script>

    <script>
    function addRow(type, tableId) {
        const tbody = document.querySelector(`#${tableId} tbody`);
        const rowCount = tbody.rows.length;

        const row = document.createElement('tr');

        // No (index)
        const cellNo = document.createElement('td');
        cellNo.textContent = rowCount + 1;
        row.appendChild(cellNo);

        // Input
        const cellInput = document.createElement('td');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = `${type}[]`; // simpler name (array)
        input.className = 'form-control';
        cellInput.appendChild(input);
        row.appendChild(cellInput);

        // Delete button
        const cellDelete = document.createElement('td');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-danger btn-sm';
        btn.textContent = 'Padam';
        btn.onclick = () => {
            row.remove();
            updateRowNumbers(tableId);
        };
        cellDelete.appendChild(btn);
        row.appendChild(cellDelete);

        tbody.appendChild(row);
    }

    function updateRowNumbers(tableId) {
        const rows = document.querySelectorAll(`#${tableId} tbody tr`);
        rows.forEach((row, idx) => {
            row.cells[0].textContent = idx + 1;
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const lokasiTableBody = document.querySelector('#lokasitable tbody');
        const peralatanTableBody = document.querySelector('#peralatantable tbody');

        if (lokasiTableBody && lokasiTableBody.rows.length === 0) {
            addRow('lokasi', 'lokasitable');
        }

        if (peralatanTableBody && peralatanTableBody.rows.length === 0) {
            addRow('peralatan', 'peralatantable');
        }
    });

</script>

@endpush