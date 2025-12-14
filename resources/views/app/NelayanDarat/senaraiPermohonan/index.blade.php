@extends('layouts.app')

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="mb-0">Senarai Permohonan Nelayan Darat</h3>
                                <small class="text-muted">Permohonan nelayan darat</small>
                            </div>
                            <div>
                                {{-- <a href="{{ route('master-data.river-lake.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Tambah
                                </a> --}}

                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <!-- card -->
                            <div class="card mb-4">

                                <div class="card-body">

                                    <form method="GET" action="{{ route('rekodPermohonan.nd.index') }}" class="mb-4">
                                        <div class="row">
                                            <!-- No. Kad Pengenalan -->
                                            <div class="col-md mb-3">
                                                <label class="form-label">No. Kad Pengenalan</label>
                                                <input type="text" name="ic_number" class="form-control"
                                                    value="{{ request('ic_number') }}" placeholder="Contoh: 900101145678"
                                                    maxlength="12" pattern="\d{12}"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 12);">
                                            </div>

                                        </div>

                                        <div class="row">
                                            <!-- Jenis Permohonan -->
                                            <div class="col-md mb-3">
                                                <label class="form-label">Jenis Permohonan</label>
                                                <select name="application_type_id" class="form-select">
                                                    <option value="">Pilih Jenis Permohonan</option>
                                                    @foreach($applicationType as $id => $name)
                                                        <option value="{{ $id }}" {{ request('application_type_id') == $id ? 'selected' : '' }}>
                                                            {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- No. Rujukan -->
                                            <div class="col-md mb-3">
                                                <label class="form-label">No. Rujukan</label>
                                                <input type="text" name="reference_number" class="form-control"
                                                    value="{{ request('reference_number') }}"
                                                    placeholder="Masukkan No. Rujukan" maxlength="6" pattern="\d{6}"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                                            </div>

                                        </div>

                                        <div class="row mb-3 justify-content-center">
                                            <div class="col-auto d-flex gap-3 align-items-end">
                                                <button type="submit" class="btn btn-primary px-4">
                                                    <i class="fas fa-search me-1"></i> Cari
                                                </button>
                                                <a href="{{ route('rekodPermohonan.nd.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-sync-alt me-1"></i> Set Semula
                                                </a>
                                            </div>
                                        </div>
                                    </form>



                                    <hr><br>

                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center" style="width: 5%;">Bil.</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>No. Kad Pengenalan</th>
                                                    <th>Jenis Permohonan</th>
                                                    <th>Status</th>
                                                    <th>No. Rujukan</th>
                                                    <th>Pejabat Perikanan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($applications as $application)
                                                    <tr>
                                                        <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                                                        <td>{{ $application->created_at?->format('d/m/Y') ?? '-' }}</td>
                                                        <td>{{ $application->user->username ?? '-' }}</td>
                                                        <td>{{ $application->applicationType->name ?? 'TIDAK DIKETAHUI' }}</td>
                                                        <td>{{ $application->applicationStatus->name_ms ?? 'TIDAK DIKETAHUI' }}
                                                        </td>
                                                        <td>{{ $application->no_rujukan ?? '-' }}</td>
                                                        <td>{{ strtoupper($application->user->entity->entity_name ?? '-')  }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td class="text-center" colspan="6">TIADA PERMOHONAN DITEMUI.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>


                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stateSelect = document.getElementById('state_id');
            const districtSelect = document.getElementById('district_id');

            stateSelect.addEventListener('change', function () {
                const state_id = this.value;
                const urlTemplate = this.getAttribute('data-url');
                const finalUrl = urlTemplate.replace(':state_id', state_id);

                districtSelect.innerHTML = '<option value="">-- Semua Daerah --</option>';

                if (state_id) {
                    fetch(finalUrl)
                        .then(response => response.json())
                        .then(data => {
                            for (const [id, name] of Object.entries(data)) {
                                const option = new Option(name, id);
                                districtSelect.add(option);
                            }
                        })
                        .catch(error => console.error('Error loading districts:', error));
                }
            });
        });
    </script>

@endpush
