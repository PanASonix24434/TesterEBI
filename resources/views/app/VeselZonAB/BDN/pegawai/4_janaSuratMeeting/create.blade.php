@extends('layouts.app')

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-body pb-2 pt-2">
                    <div class="mb-5">
                            <h3 class="mb-0">Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
                        </div>
                    <div class="row">
                        <div class="col-md-3">
                            <b>Nama Pemohon/ Syarikat:</b><br>
                            <input class="form-control" id="nama" type="text" value="{{ $applications->user->name ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>No KP/ No Syarikat:</b><br>
                            <input class="form-control" id="no_ic" type="text" value="{{ $applications->user->username ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>No Vesel:</b><br>
                            <input class="form-control" id="no_telefon" type="text" value="{{ $applications->user->mobile_contact_number ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>Zon Tangkapan:</b><br>
                            <textarea class="form-control" id="zon_tangkapan" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <b>No Kelulusan Perolehan:</b><br>
                            <textarea class="form-control" id="no_perolehan" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Surat Jemputan Mesyuarat <span style="font-style:italic;">Kick-off</span> </h4>
                </div>
                
                
                <div class="card-body" style="margin-left:10px; margin-right:10px;">
                    
                    <!-- GA Document Link -->
                    <div class="mb-4">
                        <a href="{{ Storage::url($application->general_arrangement_path) }}" target="_blank" style="color:#0896f8; text-decoration: none; font-size: 1.05rem;">
                            <i class="fas fa-file-alt"></i>
                            <span style="font-style: italic;">Dokumen Pelan Lakaran Vesel Pemohon</span>
                        </a>
                    </div>
                    
                    <!-- Kick-off meeting date (readonly) -->
                    <div class="form-group">
                        <label for="meeting_date" class="form-label">
                            Tarikh Mesyuarat <span style="font-style:italic;">kick-off</span>
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="meeting_date" name="meeting_date"
                                   value="{{ $meeting_date ?? '-' }}" readonly>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div>
                            <h4>Pemilihan Jemputan</h4>
                        </div>

                        <div class="form-group">
                            <label>PK(SPT) (Pengerusi)</label>
                            <select name="pengerusi_id" id="pengerusi_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user) {{-- Changed $nama to $user for clarity --}}
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>PK(KEJ)</label>
                            <select name="pk_kej_id" id="pk_kej_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                 <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>KC(KEJ)/ P(KEJ)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>KCLD/KCL</label>
                            <select name="kcld_kcl_id" id="kcld_kcl_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>PPLD/PPL (Urusetia)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>PPN (Pangkalan)</label>
                            <select name="ppn_id" id="ppn_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>PPN (Limbungan)</label>
                            <select name="kc_kej_p_kej_id" id="kc_kej_p_kej_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>KDP/ FA (Daerah) (Pangkalan)</label>
                            <select name="kdp_fa_id" id="kdp_fa_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>                       
                        </div>

                        <div class="form-group">
                            <label>KDP/ FA (Daerah) (Limbungan)</label>
                            <select name="kdp_fa_id" id="kdp_fa_select" class="form-control user-select-dropdown">
                                <option value="">Pilihan Nama</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>                       
                        </div>
                    </div>

                    <!-- Cetak Surat button centered -->
                    <div class="text-center mt-4">
                        <button type="preview" class="btn btn-primary">Previu</button>
                        <form action="{{ route('vessel-application-veselzonab-bic.letter-meeting-generation.submit', $id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Hantar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FontAwesome for icons if not already included -->
@section('scripts') {{-- This is the Blade section opening directive --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectElements = document.querySelectorAll('.user-select-dropdown');
        const originalOptions = {}; // To store the full list of options for each dropdown

        // Initialize originalOptions object by storing all options for each select element
        selectElements.forEach(select => {
            originalOptions[select.id] = Array.from(select.options).map(option => ({
                value: option.value,
                text: option.text,
                // Optionally store other attributes if needed
            }));
        });

        function updateDropdowns() {
    const selectedValues = new Set();
    selectElements.forEach(select => {
        console.log(`Dropdown ID: ${select.id}, Current Selected VALUE: "${select.value}"`); // <<< ADD THIS
        if (select.value !== "") {
            selectedValues.add(select.value);
        }
    });
    console.log('All collected selected IDs:', Array.from(selectedValues)); // <<< ADD THIS

    selectElements.forEach(currentSelect => {
        const currentSelectedValue = currentSelect.value;
        // ... (rest of your logic)

        originalOptions[currentSelect.id].forEach(optionData => {
            // console.log(`  Option: ${optionData.text} (Value: ${optionData.value})`); // <<< ADD THIS FOR DETAILED DEBUGGING
            const shouldAdd = (optionData.value !== "" && (!selectedValues.has(optionData.value) || optionData.value === currentSelectedValue));
            // console.log(`    SelectedValues has ${optionData.value}? ${selectedValues.has(optionData.value)}. Should add: ${shouldAdd}`); // <<< ADD THIS FOR DETAILED DEBUGGING

            if (shouldAdd) {
                const option = document.createElement('option');
                option.value = optionData.value;
                option.textContent = optionData.text;
                currentSelect.appendChild(option);
            }
        });
        currentSelect.value = currentSelectedValue;
    });
}

        // Attach the updateDropdowns function to the 'change' event of each select
        selectElements.forEach(select => {
            select.addEventListener('change', updateDropdowns);
        });

        // Run on initial page load to handle any pre-selected values (e.g., from old() or database)
        updateDropdowns();
    });
</script>
@endsection {{-- And this is the Blade section closing directive --}}
