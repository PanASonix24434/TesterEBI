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
                            <h3 class="mb-0">Senarai Pangkalan</h3>
                            <small class="text-muted">Maklumat pangkalan.</small>
                        </div>
                        <div>
                            <a href="{{ route('master-data.landing-bases.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('master-data.landing-bases.index') }}"
                                class="mb-4">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Nama Pangkalan</label>
                                        <input type="text" name="base_name" class="form-control"
                                            value="{{ request('base_name') }}"
                                            placeholder="Cari nama pangkalan...">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Negeri</label>
                                            <select name="state_id" id="state_id" class="form-select"
                                                data-district-url="{{ route('master-data.landing-bases.getDistricts', ['state_id' => ':state_id']) }}"
                                                data-parliament-url="{{ route('master-data.landing-bases.getParliaments', ['state_id' => ':state_id']) }}"
                                                data-entity-url="{{ route('master-data.landing-bases.getEntities', ['state_id' => ':state_id']) }}">
                                                <option value="">-- Semua Negeri --</option>
                                                @foreach($states as $id => $name)
                                                    <option value="{{ $id }}" {{ request('state_id')==$id ? 'selected'
                                                        : '' }}>
                                                        {{ strtoupper($name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Daerah</label>
                                            <select name="district_id" id="district_id" class="form-select">
                                                <option value="">-- Semua Daerah --</option>
                                                @if(request('state_id') && $districts)
                                                    @foreach($districts as $id => $name)
                                                    <option value="{{ $id }}" {{ request('district_id')==$id
                                                        ? 'selected' : '' }}>
                                                        {{ strtoupper($name) }}
                                                    </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Parlimen</label>
                                            <select name="parliament_id" id="parliament_id" class="form-select"
                                                data-url="{{ route('master-data.landing-bases.getDuns', ['parliament_id' => ':parliament_id']) }}">
                                                <option value="">-- Semua Parlimen --</option>
                                                @if(request('state_id') && $parliaments)
                                                    @foreach($parliaments as $id => $name)
                                                        <option value="{{ $id }}" {{ request('parliament_id')==$id
                                                            ? 'selected' : '' }}>
                                                            {{ strtoupper($name) }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">DUN</label>
                                            <select name="parliament_seat_id" id="parliament_seat_id" class="form-select">
                                                <option value="">-- Semua DUN --</option>
                                                @if(request('parliament_id'))
                                                    @foreach($duns as $id => $name)
                                                    <option value="{{ $id }}" {{ request('parliament_seat_id')==$id ? 'selected'
                                                        : '' }}>
                                                        {{ strtoupper($name) }}
                                                    </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="fishery_type">Jenis Perikanan</label>
                                            <select name="fishery_type" id="fishery_type" class="form-select">
                                                <option value="">-- Semua Jenis Perikanan --</option>
                                                <option value="marine" {{ request('fishery_type')=='marine'
                                                    ? 'selected' : '' }}>
                                                    MARIN
                                                </option>
                                                <option value="land" {{ request('fishery_type')=='land'
                                                    ? 'selected' : '' }}>
                                                    DARAT
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="entity_id">Pejabat Perikanan Daerah</label>
                                            <select name="entity_id" id="entity_id" class="form-select">
                                                <option value="">-- Semua Pejabat Perikanan Daerah --</option>
                                                @foreach($entities as $id => $name)
                                                    <option value="{{ $id }}" {{ request('entity_id')==$id
                                                        ? 'selected' : '' }}>
                                                        {{ strtoupper($name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row justify-content-center">
                                    <div class="col-auto d-flex gap-3 align-items-end">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fas fa-search me-1"></i> Cari
                                        </button>
                                        <a href="{{ route('master-data.landing-bases.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-sync-alt me-1"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                            
                            <hr/><br/>

                            <div class="table-responsive">
                                <table class="table table-borderless align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 1%;">Bil.</th>
                                            <th>Nama Pangkalan</th>
                                            <th>Daerah</th>
                                            <th>Negeri</th>
                                            <th>Parlimen</th>
                                            <th>DUN</th>
                                            <th>
                                                <div>Jenis</div> 
                                                <div>Perikanan</div>
                                            </th>
                                            <th>Pejabat Perikanan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($baseList as $index => $base)
                                            <tr>
                                                <td class="text-center">{{ $baseList->firstItem() + $loop->index }}</td>
                                                <td>{{ $base->name }}</td>
                                                <td>{{ $base->district->name ?? '-' }}</td>
                                                <td>{{ $base->state->name ?? '-' }}</td>
                                                <td>{{ $base->parliament->parliament_name ?? '-' }}</td>
                                                <td>{{ $base->dun->parliament_seat_name ?? '-' }}</td>
                                                <td>
                                                    @if ($base->fishery_type == 'land')
                                                        <span class="badge bg-success">DARAT</span>
                                                    @elseif ($base->fishery_type == 'marine')
                                                        <span class="badge bg-primary">MARIN</span>
                                                    @endif
                                                </td>
                                                <td>{{ $base->entity->entity_name ?? '-' }}</td>
                                                <td>
                                                    @if($base->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">Tiada data pangkalan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div
                            class="card-footer d-md-flex justify-content-between align-items-center">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    {!! $baseList->appends(Request::except('page'))->render() !!}
                                </div>
                            </div>
                            @if (!$baseList->isEmpty())
                                <div class="col-md-4">
                                    <span class="float-md-right">
                                        {{ __('app.table_info', [ 'first' => $baseList->firstItem(), 'last' => $baseList->lastItem(), 'total' => $baseList->total() ]) }}
                                    </span>
                                </div>
                            @endif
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const stateSelect = document.getElementById('state_id');
        const districtSelect = document.getElementById('district_id');
        const parliamentSelect = document.getElementById('parliament_id');
        const dunSelect = document.getElementById('parliament_seat_id');
        const entitySelect = document.getElementById('entity_id');

        stateSelect.addEventListener('change', function () {
            const state_id = this.value;
            const urlDistrictTemplate = this.getAttribute('data-district-url');
            const finalDistrictUrl = urlDistrictTemplate.replace(':state_id', state_id);

            districtSelect.innerHTML = '<option value="">-- Semua Daerah --</option>';
            parliamentSelect.innerHTML = '<option value="">-- Semua Parlimen --</option>';
            dunSelect.innerHTML = '<option value="">-- Semua DUN --</option>';
            entitySelect.innerHTML = '<option value="">-- Semua Pejabat Perikanan Daerah --</option>';

            if (state_id) {
                fetch(finalDistrictUrl)
                .then(response => response.json())
                .then(data => {
                    for (const [id, name] of Object.entries(data)) {
                        const option = new Option(name.toUpperCase(), id);
                        districtSelect.add(option);
                    }
                })
                .catch(error => console.error('Error loading districts:', error));
            }
            
            const urlParliamentTemplate = this.getAttribute('data-parliament-url');
            const finalParliamentUrl = urlParliamentTemplate.replace(':state_id', state_id);

            if (state_id) {
                fetch(finalParliamentUrl)
                .then(response => response.json())
                .then(data => {
                    for (const [id, name] of Object.entries(data)) {
                        const option = new Option(name.toUpperCase(), id);
                        parliamentSelect.add(option);
                    }
                })
                .catch(error => console.error('Error loading parliaments:', error));
            }
            
            const urlEntityTemplate = this.getAttribute('data-entity-url');
            const finalEntityUrl = urlEntityTemplate.replace(':state_id', state_id);

            if (state_id) {
                fetch(finalEntityUrl)
                .then(response => response.json())
                .then(data => {
                    for (const [id, name] of Object.entries(data)) {
                        const option = new Option(name.toUpperCase(), id);
                        entitySelect.add(option);
                    }
                })
                .catch(error => console.error('Error loading parliaments:', error));
            }
        });

        // Handle Negeri -> Daerah
        // stateSelect.addEventListener('change', function () {
        //     const state_id = this.value;
        //     const url = this.getAttribute('data-url').replace(':state_id', state_id);
        //     districtSelect.innerHTML = '<option value="">-- Sila Pilih Daerah --</option>';

        //     if (state_id) {
        //         fetch(url)
        //             .then(res => res.json())
        //             .then(data => {
        //                 for (const [id, name] of Object.entries(data)) {
        //                     districtSelect.add(new Option(name.toUpperCase(), id));
        //                 }
        //             })
        //             .catch(err => console.error('Error loading districts:', err));
        //     }
        // });

        // Handle Parlimen -> DUN
        parliamentSelect.addEventListener('change', function () {
            const parliament_id = this.value;
            const url = this.getAttribute('data-url').replace(':parliament_id', parliament_id);
            dunSelect.innerHTML = '<option value="">-- Semua DUN --</option>';

            if (parliament_id) {
                fetch(url)
                .then(res => res.json())
                .then(data => {
                    for (const [id, name] of Object.entries(data)) {
                        dunSelect.add(new Option(name.toUpperCase(), id));
                    }
                })
                .catch(err => console.error('Error loading DUN:', err));
            }
        });
    });

</script>

@endpush
