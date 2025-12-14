@extends('layouts.app')

@push('styles')

    @include('inc.style')
    @include('inc.datatables_css')

@endpush

@section('content')

@php
    $userRole = $userRole ?? (auth()->user()->roles->first()->name ?? '');
    $statusBadge = [
        'approved' => 'badge-success',
        'rejected' => 'badge-danger',
    ];
@endphp

    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                {{-- <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="">Senarai Permohonan Penamatan Lesen Vesel</h3>
                    </div>
                </div> --}}

                <div class="card card-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0 text-white">Senarai Permohonan Penamatan Lesen Vesel</h4>
                        @if($role === 'Pemohon')
                            <a href="{{ route('vessel-license-termination.create') }}"
                                class="btn btn-light text-dark ms-auto">
                                Mohon
                            </a>
                        @endif
                    </div>

                    <div class="card-body">
                        {{-- Flash --}}
                        @include('inc.alert')
                        {{-- Filter ringkas: Jenis Permohonan --}}
                        {{-- <form method="GET" action="{{ route('vessel-license-termination.index') }}" class="mb-3">
                            <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label">Jenis Permohonan</label>
                                <select name="application_type" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                <option value="baru" {{ request('application_type')=='baru' ? 'selected' : '' }}>Baru</option>
                                <option value="ditolak" {{ request('application_type')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <a href="{{ route('vessel-license-termination.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                            </div>
                    </form> --}}

                        <div class="col overflow-auto">
                            <table id="table-term" class="table table-striped table-hover w-100">
                                <thead>
                                    <tr>
                                    <th></th>
                                    <th>Jenis Permohonan</th>
                                    <th>No. Vesel</th>
                                    <th>Status</th>
                                    <th>Tarikh Mohon</th>
                                    <th>No. Rujukan</th>
                                    </tr>
                                </thead>
                            <tbody></tbody>
                            </table>
                        </div>


                        <!-- Modal with iframe -->
                        <div class="modal fade" id="inputPin"
                            tabindex="-1"
                            aria-labelledby="inputPin"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"
                                            id="">
                                            Penyerahan Lesen</h5>
                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('vessel-license-termination.serah.lesen') }}" method="post">
                                            @csrf
                                            <label for="">Pin No</label>
                                            <input type="text" name="pin_no" class="form-control" id="pin_no">
                                            <label for="">SSD No</label>
                                            <input type="text" name="ssd_no" class="form-control" id="ssd_no">

                                            <div class="d-flex gap-3 justify-content-center mt-5">
                                                <button data-bs-dismiss="modal" type="button" aria-label="Tutup" class="btn btn-secondary">
                                                    Kembali
                                                </button>
                                                <button class="btn btn-primary text-white" name="action" value="submit">
                                                    {{-- form="form-vlt-create"  --}}
                                                    Simpan
                                                </button>
                                            </div>
                                        </form>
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

{{-- @push('styles')
    <style type="text/css">
    </style>
@endpush

 --}}

@push('scripts')
    {{-- SweetAlert2 CDN --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
    {{-- @include('inc.script') --}}

    {{-- DataTables --}}
    @include('inc.datatables_js')

    {{-- Deactivate Confirmation --}}
    {{-- @include('inc.deactivate_confirmation') --}}

    {{-- SweetAlert Utility --}}
    @include('inc.sweetalert')

    <script type="text/javascript">

        let termination = {
            data: '',
            table: ''
        }

        $(document).ready(function () {
            createTable()

            // $(document).on('click', '.button-deactivate', function (e) {
            //     e.preventDefault();
            //     let url = $(this).data('url');
            //     let text = $(this).data('text') || 'Adakah anda pasti ingin menyahaktifkan?';

            //     Swal.fire({
            //         title: 'Adakah anda pasti?',
            //         text: text,
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonText: 'Nyahaktifkan',
            //         cancelButtonText: 'Batal'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $('#form-deactivate-item').attr('action', url).submit();
            //         }
            //     });
            // });
        });


        function createTable()
        {
            // termination.data = data

            termination.table = $('#table-term').DataTable({
                serverSide: true,
                ajax: '{{ route("vessel-license-termination.data") }}',
                data: termination.data,
                columns: [
                    {data: 'action', name: 'action', orderable: true, searchable: false},
                    {data: 'application_type', name: 'vessel_license_terminations.application_type', title: 'Jenis Permohonan'},
                    {data: 'vessels_no', name: 'vessels.vessel_no', title: 'No. Vesel' },
                    {data: 'status', name: 'vessel_license_terminations.status', title: 'Status' },
                    {data: 'application_date', name: 'vessel_license_terminations.application_date', title: 'Tarikh Mohon' },
                    {data: 'reference_no', name: 'vessel_license_terminations.reference_no', title: 'No. Rujukan' },

                ]
            });

        }
    </script>
@endpush
