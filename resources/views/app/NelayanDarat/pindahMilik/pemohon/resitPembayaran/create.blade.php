@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-primary {
        background-color: #007bff !important;
        border-color: #007bff !important;
        color: white !important;
    }
    .btn-primary:hover {
        background-color: #0056b3 !important;
        border-color: #0056b3 !important;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                        <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                    </div>
                </div>
                <div class="col-md-6 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="{{ route('pindahMilik.resitPembayaran-01.index') }}">{{
                                    \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary card-tabs">
                            <div class="card-header"></div>
                            <div class="card-body">
                               <div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Nama Pemohon</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ strtoupper($application->user->name ?? 'TIDAK DIKETAHUI') }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Kad Pengenalan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->user->icno ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Pendaftaran Vesel</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? 'TIADA NO. PENDAFTARAN' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Jenis Permohonan</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->applicationType->name_ms ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Rujukan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->no_rujukan ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Status</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->applicationStatus->name_ms ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <!-- Payment Form -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Maklumat Pembayaran
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pindahMilik.resitPembayaran-01.store', $application->id) }}" method="POST" enctype="multipart/form-data" id="payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>No. Resit <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="receipt_number"
                                                            value="{{ $receipt->receipt_number ?? '' }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tarikh Pembayaran <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ $receipt ? \Carbon\Carbon::parse($receipt->payment_date)->format('Y-m-d') : '' }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Jumlah Keseluruhan (RM) <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" class="form-control" name="total_amount" id="total_amount"
                                                            value="{{ $receipt->amount ?? '' }}" required readonly>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Muat Naik Resit (PDF/Gambar)</label>
                                                        <input type="file" class="form-control" name="receipt_file" accept=".pdf,.jpg,.jpeg,.png">
                                                        <small class="form-text text-muted">Maksimum 5MB</small>
                                                        @if($receipt && $receipt->uploaded_file_path)
                                                        <div class="mt-2">
                                                            <a href="{{ asset('storage/' . $receipt->uploaded_file_path) }}" target="_blank" class="btn btn-sm btn-info">
                                                                <i class="fa fa-eye"></i> Lihat Resit
                                                            </a>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>

                                            <h5 class="mb-3">Butiran Pembayaran</h5>
                                            <div id="payment-items">
                                                @if($receiptItems->count() > 0)
                                                    @foreach($receiptItems as $index => $item)
                                                    <div class="row payment-item mb-2">
                                                        <div class="col-md-6">
                                                            <input type="text" class="form-control" name="item_name[]" placeholder="Nama Item" value="{{ $item->item_name }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="number" step="0.01" class="form-control item-price" name="price[]" placeholder="Harga (RM)" value="{{ $item->price }}">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-danger btn-remove-item">Buang</button>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                @else
                                                    <div class="row payment-item mb-2">
                                                        <div class="col-md-6">
                                                            <input type="text" class="form-control" name="item_name[]" placeholder="Nama Item" value="Yuran Pindah Milik">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="number" step="0.01" class="form-control item-price" name="price[]" placeholder="Harga (RM)" value="50.00">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-danger btn-remove-item">Buang</button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <button type="button" class="btn btn-secondary" id="btn-add-item">
                                                        <i class="fa fa-plus"></i> Tambah Item
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="row mt-4">
                                                <div class="col-md-12 text-right">
                                                    <a href="{{ route('pindahMilik.resitPembayaran-01.index') }}" class="btn btn-secondary">KEMBALI</a>
                                                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                                                </div>
                                            </div>
                                        </form>

                                        @if($receipt && $receipt->is_active == false)
                                        <div class="row mt-3">
                                            <div class="col-md-12 text-right">
                                                <form action="{{ route('pindahMilik.resitPembayaran-01.submit', $application->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success" onclick="return confirm('Adakah anda pasti untuk menghantar resit pembayaran ini? Anda tidak boleh mengedit selepas penghantaran.')">
                                                        <i class="fa fa-paper-plane"></i> HANTAR RESIT
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <br>

                                <!-- Application History Log -->
                                <div class="card card-primary">
                                    <div class="card-header">
                                        Log Sejarah Permohonan
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tarikh</th>
                                                        <th>Status</th>
                                                        <th>Catatan</th>
                                                        <th>Diproses Oleh</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($applicationLogs as $log)
                                                    <tr>
                                                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                                        <td>{{ $log->applicationStatus->name_ms ?? 'N/A' }}</td>
                                                        <td>{{ $log->remarks }}</td>
                                                        <td>{{ $log->creator->name ?? 'SISTEM' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">TIADA REKOD</td>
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
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Calculate total amount
        function calculateTotal() {
            let total = 0;
            $('.item-price').each(function() {
                let price = parseFloat($(this).val()) || 0;
                total += price;
            });
            $('#total_amount').val(total.toFixed(2));
        }

        // Add new payment item
        $('#btn-add-item').on('click', function() {
            let newItem = `
                <div class="row payment-item mb-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="item_name[]" placeholder="Nama Item">
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.01" class="form-control item-price" name="price[]" placeholder="Harga (RM)">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-remove-item">Buang</button>
                    </div>
                </div>
            `;
            $('#payment-items').append(newItem);
        });

        // Remove payment item
        $(document).on('click', '.btn-remove-item', function() {
            if ($('.payment-item').length > 1) {
                $(this).closest('.payment-item').remove();
                calculateTotal();
            } else {
                alert('Sekurang-kurangnya satu item diperlukan');
            }
        });

        // Calculate total on price change
        $(document).on('input', '.item-price', function() {
            calculateTotal();
        });

        // Initial calculation
        calculateTotal();

        // Display messages
        var msgSuccess = @json(Session::get('success'));
        if (msgSuccess) { alert(msgSuccess); }
        var msgError = @json(Session::get('error'));
        if (msgError) { alert(msgError); }
    });
</script>
@endpush
