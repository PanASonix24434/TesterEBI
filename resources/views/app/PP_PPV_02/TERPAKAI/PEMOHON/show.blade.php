@extends('layouts.app')

@push('styles')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <div class="d-flex justify-content-between align-items-center">
                                    Senarai Perolehan

                                    <div class="input-group" style="max-width:360px;">
                                        <span class="input-group-text"><i class="fa fa-search fa-sm"></i></span>
                                        <input id="searchInput" type="text" class="form-control form-control-sm"
                                            placeholder="Cari No. Perolehan / Jenis Perolehan">
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">

                                <div class="table-responsive rounded border">
                                    <table id="vesselTable" class="table-borderless table align-middle">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Bil.</th>
                                                <th>No. Perolehan</th>
                                                <th>Jenis Perolehan</th>
                                                <th>Tarik Permohonan</th>
                                                <th style="width:120px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($procurements as $i => $p)
                                                @php
                                                    // Prefer related name if you use procurement_type_id; fallback to string column.
                                                    $typeLabel = $p->procurementTypeCodemaster->name ?? '-';
                                                    $refNo = $p->procurement_reference_no ?? '-';
                                                    $appliedAt = optional($p->created_at)->format('d/m/Y');
                                                @endphp
                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ $refNo }}</td>
                                                    <td>{{ $typeLabel }}</td>
                                                    <td>{{ $appliedAt }}</td>
                                                    <td class="text-end">
                                                        <a href="{{ route('PP-PPV-02.PEMOHON.FORM', ['procurement_id' => $p->id]) }}"
                                                            class="btn btn-primary btn-sm col-md" title="Perbaharui">
                                                            <i class="fa fa-search"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-muted py-4 text-center">No procurement records.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                </div>

                            </div>

                        </div> <!-- /.card -->
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function() {
            // Client-side search
            $('#searchInput').on('keyup', function() {
                const term = $(this).val().toLowerCase();
                $('#vesselTable tbody tr').each(function() {
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.indexOf(term) > -1);
                });
            });

            // Uppercase text inputs/textarea
            $('input[type=text], textarea').each(function() {
                const v = $(this).val();
                if (typeof v === 'string') $(this).val(v.toUpperCase());
            });
            $(document).on('input', 'input[type=text], textarea', function() {
                this.value = this.value.toUpperCase();
            });

            // Optional session alerts
            const msgSuccess = @json(session('success'));
            if (msgSuccess) alert(msgSuccess);
            const msgError = @json(session('error'));
            if (msgError) alert(msgError);
        });
    </script>
@endpush
