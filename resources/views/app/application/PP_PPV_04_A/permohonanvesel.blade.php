@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Your custom styles */
        .btn-custom {
            background-color: #0dac50;
            color: white;
        }

        .btn-custom:hover {
            background-color: #1dbc60;
        }

        /* Add any other specific styles here */
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C</h3>
                            <small>Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C (Bina Baru Dalam Negara) -
                                Pemohon</small>
                        </div>
                    </div>
                </div>

                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Permohonan Pendaftaran Vesel</h4>
                            </div>
                            <div class="card-body">

                                {{-- Display success or error messages (moved to top of card body for visibility) --}}
                                @if(session('success'))
                                    <div class="alert alert-success mt-3" role="alert">
                                        {{ session('success') }}
                                    </div>
                                @elseif(session('error'))
                                    <div class="alert alert-danger mt-3" role="alert">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger mt-3" role="alert">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                {{-- Form Start --}}
                                <form id="permohonanForm" action="{{ route('permohonan-vesel.permohonan.submit') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @if(!empty($application))
                                        <input type="hidden" name="application_id" value="{{ $application->id }}">
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label fw-normal" for="vessel_id">Vesel</label>
                                        <select name="vessel_id" id="vessel_id" class="form-select" required>
                                            <option value="">-- Pilih Vesel --</option>
                                            @foreach($vessels as $vessel)
                                                                                    <option value="{{ $vessel->id }}"
                                                                                        data-kelulusan="{{ $vessel->kelulusan_no ?? '' }}" {{ old(
                                                    'vessel_id',
                                                    $application->vessel_id ?? null
                                                ) == $vessel->id ? 'selected' : '' }}>
                                                                                        {{ $vessel->vessel_no ?? $vessel->no_pendaftaran ??
                                                    $vessel->no_pendaftaran_vesel ?? 'Tiada No Vesel' }}
                                                                                    </option>
                                            @endforeach
                                        </select>
                                        {{-- <select name="vessel_id" id="vessel_id" class="form-select" required>
                                            <option value="">-- Pilih Vesel 123 --</option>
                                            @foreach($vessels as $vessel)
                                            <option value="{{ $vessel->id }}"
                                                data-kelulusan="{{ $vessel->approval_no ?? '' }}" {{ old('vessel_id',
                                                $application->vessel_id ?? null) == $vessel->id ? 'selected' : '' }}>
                                                {{-- label: same idea as coworker, but with your fallback --}
                                                {{ $vessel->no_pendaftaran ?? $vessel->vessel_no ??
                                                $vessel->no_pendaftaran_vesel ?? 'Tiada No Vesel' }}
                                            </option>
                                            @endforeach
                                        </select> --}}
                                        {{-- <select name="vessel_id" id="vessel_id" class="form-select" required>
                                            <option value="">-- Pilih Vesel 123 --</option>

                                            @foreach($vessels as $vessel)
                                            <!-- DEBUG: {{ $vessel->id }} => {{ $vessel->approval_no }} -->
                                            <option value="{{ $vessel->id }}"
                                                data-kelulusan="{{ $vessel->approval_no ?? '' }}" {{ old('vessel_id',
                                                $application->vessel_id ?? null) == $vessel->id ? 'selected' : '' }}>
                                                {{ $vessel->no_pendaftaran ?? $vessel->vessel_no ??
                                                $vessel->no_pendaftaran_vesel ?? 'Tiada No Vesel' }}
                                            </option>
                                            @endforeach
                                        </select> --}}


                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-normal" for="kelulusan_no">Nombor Kelulusan
                                            Perolehan</label>
                                        <input name="kelulusan_no" class="form-control" id="kelulusan_no" readonly
                                            value="{{ old('kelulusan_no', $application->approval_no ?? '') }}">
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="shipyard_proposal">Cadangan Limbungan</label>
                                            <select class="form-control" id="shipyard_proposal" name="shipyard_proposal">
                                                <option value="">Pilih Limbungan</option>
                                                @foreach ($shipyardProposals as $proposal)
                                                    <option value="{{ $proposal->value }}" {{ old('shipyard_proposal', $application->shipyard ?? null) == $proposal->value ? 'selected' : '' }}>
                                                        {{ $proposal->label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('shipyard_proposal')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Geran Vesel --}}
                                    <div class="mb-3">
                                        <label for="geran_vesel_file" class="form-label">Dokumen Pelan Lakaran Vesel
                                            (SGA)<span class="text-danger">*</label>
                                        <input type="file"
                                            class="form-control @error('geran_vesel_file') is-invalid @enderror"
                                            id="geran_vesel_file" name="geran_vesel_file">
                                        @error('geran_vesel_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Surat Jual Beli / Akuan Sumpah --}}
                                    <div class="mb-3">
                                        <label for="surat_jual_beli_file" class="form-label">Dokumen Surat Tempahan
                                            Limbungan<span class="text-danger">*</label>
                                        <input type="file"
                                            class="form-control @error('surat_jual_beli_file') is-invalid @enderror"
                                            id="surat_jual_beli_file" name="surat_jual_beli_file">
                                        @error('surat_jual_beli_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- @php
                                    $docReviewLog = $reviewLogs->firstWhere('sequence_no', '132');
                                    $gaReviewLog = $reviewLogs->firstWhere('sequence_no', '133');
                                    @endphp

                                    @if(!empty($gaReviewLog?->remarks))
                                    <div class="mb-3">
                                        <label class="form-label fw-normal">Ulasan Pengesahan GA</label>
                                        <div class="alert alert-warning mb-0" role="alert">
                                            {!! nl2br(e($gaReviewLog->remarks)) !!}
                                        </div>
                                    </div>
                                    @endif

                                    @if(!empty($docReviewLog?->remarks))
                                    <div class="mb-3">
                                        <label class="form-label fw-normal">Ulasan Semakan Dokumen</label>
                                        <div class="alert alert-warning mb-0" role="alert">
                                            {!! nl2br(e($docReviewLog->remarks)) !!}
                                        </div>
                                    </div>
                                    @endif --}}

                                    @php
                                        $currentSequence = (string) ($application->sequence_no ?? '');
                                        $currentReviewLog = $reviewLogs->get($currentSequence);
                                        $reviewLabels = [
                                            '133' => 'Ulasan Pengesahan GA',
                                            '132' => 'Ulasan Semakan Dokumen',
                                        ];
                                        $currentReviewLabel = $reviewLabels[$currentSequence] ?? null;
                                    @endphp

                                    @if(!empty($currentReviewLabel) && !empty($currentReviewLog?->remarks))
                                        <div class="mb-3">
                                            <label class="form-label fw-normal">{{ $currentReviewLabel }}</label>
                                            <div class="alert alert-warning mb-0" role="alert">
                                                {!! nl2br(e($currentReviewLog->remarks)) !!}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Hantar button to submit the form -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">Hantar</button>
                                    </div>
                                </form>
                                {{-- Form End --}}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        // Force uppercase on all prefilled and typed values
        $(document).ready(function () {
            $("input[type=text], textarea").each(function () {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });
            $(document).on('input', "input[type=text], textarea", function () {
                $(this).val(function (_, val) {
                    return val.toUpperCase();
                });
            });
        });

        // Laravel success/error alerts
        var msgSuccess = '{{ Session::get('success') }}';
        var existSuccess = '{{ Session::has('success') }}';
        if (existSuccess) { alert(msgSuccess); }
        var msgError = '{{ Session::get('error') }}';
        var existError = '{{ Session::has('error') }}';
        if (existError) { alert(msgError); }

        // Tab logic: tabs are not clickable, must use navigation buttons
        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll('.nav-link');
            const tabPanes = document.querySelectorAll('.tab-pane');
            let currentTab = 0;

            function showTab(index) {
                if (index < 0 || index >= tabPanes.length) return;

                tabPanes.forEach(pane => pane.classList.remove('show', 'active'));
                tabPanes[index].classList.add('show', 'active');
                tabs.forEach(tab => tab.classList.remove('active'));
                tabs[index].classList.add('active');

                document.getElementById("prevBtn").style.display = index === 0 ? "none" : "inline-block";
                document.getElementById("nextBtn").style.display = index === tabPanes.length - 1 ? "none" : "inline-block";
                document.getElementById("submitBtn").classList.toggle("d-none", index !== tabPanes.length - 1);

                currentTab = index;
            }

            window.changeTab = function (step) {
                showTab(currentTab + step);
            };

            // Prevent default tab clicks (unclickable tabs)
            tabs.forEach(tab => {
                tab.addEventListener("click", function (e) {
                    e.preventDefault();
                });
            });
            showTab(currentTab);
        });

        // // Consolidated and corrected script for updating Nombor Kelulusan Perolehan
        // document.addEventListener('DOMContentLoaded', function () {
        //     const vesselSelect = document.getElementById('vessel_id');
        //     const approvalNoInput = document.getElementById('kelulusan_no'); // Correct ID!

        //     // Prepare data mapping Vessel ID to Approval Number
        //     const vesselApprovalData = {};
        //     @foreach($vessels as $vessel)
            //         vesselApprovalData['{{ $vessel->id }}'] = '{{ $vessel->kelulusan_no ?? $vessel->approval_no ?? '' }}';
        //     @endforeach

        //     // Function to update the approval number input
        //     function updateApprovalNumber() {
        //         const selectedVesselId = vesselSelect.value;
        //         // Check if a vessel is selected AND if data for that vessel exists
        //         if (selectedVesselId && vesselApprovalData.hasOwnProperty(selectedVesselId)) {
        //             approvalNoInput.value = vesselApprovalData[selectedVesselId];
        //         } else {
        //             // If no vessel is selected or data not found, clear the input
        //             approvalNoInput.value = '';
        //         }
        //     }

        //     // Attach event listener to the vessel dropdown
        //     if (vesselSelect) { // Defensive check: ensure element exists
        //         vesselSelect.addEventListener('change', updateApprovalNumber);
        //     }

        //     // Call on page load to set initial value if dropdown already has a selection
        //     updateApprovalNumber();
        // });
        //LAMA puyer
        document.addEventListener('DOMContentLoaded', function () {
            const vesselSelect = document.getElementById('vessel_id');
            const kelulusanInput = document.getElementById('kelulusan_no');

            function updateKelulusan() {
                if (!vesselSelect || !kelulusanInput) return;

                const selectedOption = vesselSelect.options[vesselSelect.selectedIndex];
                const kelulusan = selectedOption ? (selectedOption.getAttribute('data-kelulusan') || '') : '';

                kelulusanInput.value = kelulusan;
            }

            if (vesselSelect && kelulusanInput) {
                vesselSelect.addEventListener('change', updateKelulusan);
                // set initial value on page load (for edit / old input)
                updateKelulusan();
            }
        });
    </script>
@endpush