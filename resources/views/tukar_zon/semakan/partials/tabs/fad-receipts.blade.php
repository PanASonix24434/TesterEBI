@php
    use Illuminate\Support\Facades\Storage;

    $oldReceiptsInput = collect(old('receipts', []));
    $renderReceipts = [];

    if ($oldReceiptsInput->isNotEmpty()) {
        foreach ($oldReceiptsInput as $key => $receiptData) {
            if (! is_array($receiptData)) {
                continue;
            }

            $items = collect(data_get($receiptData, 'items', []))
                ->filter(fn ($item) => is_array($item))
                ->map(function ($item) {
                    return [
                        'description' => data_get($item, 'description', ''),
                        'amount' => number_format((float) data_get($item, 'amount', 0), 2, '.', ''),
                    ];
                })
                ->values()
                ->all();

            $existingPath = data_get($receiptData, 'existing_attachment');

            $renderReceipts[(string) $key] = [
                'id' => data_get($receiptData, 'id'),
                'receipt_no' => data_get($receiptData, 'receipt_no', ''),
                'receipt_date' => data_get($receiptData, 'receipt_date', ''),
                'total_amount' => number_format((float) data_get($receiptData, 'total_amount', 0), 2, '.', ''),
                'existing_attachment' => $existingPath,
                'existing_attachment_name' => data_get($receiptData, 'existing_attachment_name'),
                'attachment_url' => $existingPath ? Storage::url($existingPath) : null,
                'items' => $items,
            ];
        }
    } else {
        $renderReceipts = ($receipts ?? collect())->mapWithKeys(function ($receipt, $index) {
            return [
                $index => [
                    'id' => $receipt->id,
                    'receipt_no' => $receipt->receipt_no,
                    'receipt_date' => optional($receipt->receipt_date)->format('Y-m-d'),
                    'total_amount' => number_format((float) $receipt->total_amount, 2, '.', ''),
                    'existing_attachment' => $receipt->attachment_path,
                    'existing_attachment_name' => $receipt->attachment_name,
                    'attachment_url' => $receipt->attachment_path ? Storage::url($receipt->attachment_path) : null,
                    'items' => $receipt->items->map(function ($item) {
                        return [
                            'description' => $item->description,
                            'amount' => number_format((float) $item->amount, 2, '.', ''),
                        ];
                    })->values()->all(),
                ],
            ];
        })->toArray();
    }

    if (empty($renderReceipts)) {
        $renderReceipts[0] = [
            'id' => null,
            'receipt_no' => '',
            'receipt_date' => '',
            'total_amount' => '0.00',
            'existing_attachment' => null,
            'existing_attachment_name' => null,
            'attachment_url' => null,
            'items' => [],
        ];
    }

    $totalReceiptsAmount = collect($renderReceipts)->sum(function ($receipt) {
        return (float) ($receipt['total_amount'] ?? 0);
    });

    $nextReceiptKey = collect($renderReceipts)->keys()
        ->map(fn ($key) => (int) $key)
        ->max() + 1;
@endphp

<div class="d-flex align-items-end gap-3 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
        <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan lampiran pembayaran rasmi.</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">
        <i class="fa fa-plus me-2"></i>Tambah Resit
    </button>
</div>

<form
    id="tindakanForm"
    method="POST"
    action="{{ route('tukar_zon.semakan.tindakan', $permohonan) }}"
    data-role="{{ $roleSlug }}"
    data-payment-stage="receipts"
    data-next-index="{{ $nextReceiptKey }}"
    novalidate
    enctype="multipart/form-data"
>
    @csrf
    <input type="hidden" name="action" id="tindakanAction" value="">

    <div id="receiptCards">
        @foreach ($renderReceipts as $key => $receipt)
            @php
                $items = $receipt['items'] ?? [];
                $attachmentUrl = $receipt['attachment_url'] ?? null;
            @endphp
            <div class="receipt-card-wrapper mb-3" data-receipt-key="{{ $key }}" data-next-item-index="{{ count($items) }}">
                <input type="hidden" name="receipts[{{ $key }}][id]" value="{{ $receipt['id'] }}">
                <input type="hidden" name="receipts[{{ $key }}][existing_attachment]" value="{{ $receipt['existing_attachment'] }}">
                <input type="hidden" name="receipts[{{ $key }}][existing_attachment_name]" value="{{ $receipt['existing_attachment_name'] }}">

                <div class="card shadow-sm border">
                    <div class="card-header bg-white d-flex align-items-end">
                        <div class="fw-bold mb-0">Resit #<span class="receipt-number">{{ $loop->iteration }}</span></div>
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-add-item" data-receipt-key="{{ $key }}">
                                <i class="fa fa-plus me-1"></i> Item
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-receipt" @if ($loop->count === 1) disabled @endif>
                                <i class="fa fa-trash"></i>
                            </button>
                            @if ($attachmentUrl)
                                <a href="{{ $attachmentUrl }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa fa-download me-1"></i> Muat Turun Lampiran
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="border rounded p-2 mb-3">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0 semakan-detail-table receipt-table">
                                    <tbody>
                                        <tr>
                                            <td class="table-primary col-md-3">No. Resit <span class="text-danger">*</span></td>
                                            <td>
                                                <input type="text" name="receipts[{{ $key }}][receipt_no]" class="form-control" placeholder="Masukkan nombor resit bayaran" value="{{ $receipt['receipt_no'] }}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                                            <td>
                                                <input type="date" name="receipts[{{ $key }}][receipt_date]" class="form-control" value="{{ $receipt['receipt_date'] }}" max="{{ now()->toDateString() }}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                                            <td>
                                                <div class="d-flex flex-column flex-md-row gap-3">
                                                    <input type="file" name="receipts[{{ $key }}][file]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                                    @if (! empty($receipt['existing_attachment_name']))
                                                        <span class="align-self-center text-muted small">
                                                            Lampiran sedia ada: {{ $receipt['existing_attachment_name'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <small class="text-muted d-block mt-1">Format yang dibenarkan: PDF, JPG atau PNG (maksimum 5MB).</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                                            <td>
                                        <input type="number" name="receipts[{{ $key }}][total_amount]" class="form-control text-end receipt-total-input" min="0" step="0.01" value="{{ $receipt['total_amount'] }}" required readonly>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="border rounded p-2">
                            <table class="table table-borderless align-middle mb-0 receipt-items-table">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width:60px;">Bil.</th>
                                        <th>Item / Perihal</th>
                                        <th style="width:150px;" class="text-end">Amaun (RM)</th>
                                        <th style="width:70px;" class="text-end">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody data-items-wrapper>
                                    @forelse ($items as $itemIndex => $item)
                                        <tr data-item-key="{{ $itemIndex }}">
                                            <td class="text-center">{{ $itemIndex + 1 }}</td>
                                            <td>{{ $item['description'] }}</td>
                                            <td class="text-end">{{ number_format((float) $item['amount'], 2) }}</td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item"><i class="fa fa-trash"></i></button>
                                            </td>
                                            <td class="d-none">
                                                <input type="hidden" name="receipts[{{ $key }}][items][{{ $itemIndex }}][description]" value="{{ $item['description'] }}">
                                                <input type="hidden" name="receipts[{{ $key }}][items][{{ $itemIndex }}][amount]" value="{{ $item['amount'] }}">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="receipt-item-empty">
                                            <td colspan="4" class="text-center text-muted">Tiada item direkodkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="border-top pt-4 mt-4 d-flex justify-content-end">
        <div class="text-end">
            <div class="fw-bold text-muted">Jumlah Semua Resit (RM)</div>
            <input type="text" class="form-control text-end fw-semibold" id="receiptsGrandTotal" value="{{ number_format((float) $totalReceiptsAmount, 2) }}" readonly>
        </div>
    </div>
</form>

<template id="receiptCardTemplate">
    <div class="receipt-card-wrapper mb-3" data-receipt-key="__KEY__" data-next-item-index="0">
        <input type="hidden" name="receipts[__KEY__][id]" value="">
        <input type="hidden" name="receipts[__KEY__][existing_attachment]" value="">
        <input type="hidden" name="receipts[__KEY__][existing_attachment_name]" value="">

        <div class="card shadow-sm border">
            <div class="card-header bg-white d-flex align-items-end">
                <div class="fw-bold mb-0">Resit #<span class="receipt-number">__NUMBER__</span></div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-item" data-receipt-key="__KEY__">
                        <i class="fa fa-plus me-1"></i> Item
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-receipt">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="border rounded p-2 mb-3">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0 semakan-detail-table receipt-table">
                            <tbody>
                                <tr>
                                    <td class="table-primary col-md-3">No. Resit <span class="text-danger">*</span></td>
                                    <td>
                                        <input type="text" name="receipts[__KEY__][receipt_no]" class="form-control" placeholder="Masukkan nombor resit bayaran" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                                    <td>
                                        <input type="date" name="receipts[__KEY__][receipt_date]" class="form-control" max="{{ now()->toDateString() }}" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                                    <td>
                                        <input type="file" name="receipts[__KEY__][file]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted d-block mt-1">Format yang dibenarkan: PDF, JPG atau PNG (maksimum 5MB).</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                                    <td>
                                        <input type="number" name="receipts[__KEY__][total_amount]" class="form-control text-end receipt-total-input" min="0" step="0.01" value="0.00" required readonly>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="border rounded p-2">
                    <table class="table table-borderless align-middle mb-0 receipt-items-table">
                        <thead class="table-primary">
                            <tr>
                                <th style="width:60px;">Bil.</th>
                                <th>Item / Perihal</th>
                                <th style="width:150px;" class="text-end">Amaun (RM)</th>
                                <th style="width:70px;" class="text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody data-items-wrapper>
                            <tr class="receipt-item-empty">
                                <td colspan="4" class="text-center text-muted">Tiada item direkodkan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<div class="modal fade" id="receiptItemModal" tabindex="-1" aria-labelledby="receiptItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="receiptItemForm">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="receiptItemModalLabel">Tambah Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold mb-1">Item / Perihal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="receiptItemDescription" required>
                </div>
                <div>
                    <label class="form-label fw-bold mb-1">Amaun (RM) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="receiptItemAmount" min="0" step="0.01" placeholder="0.00" required>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-check me-1"></i> Masukkan
                </button>
            </div>
        </form>
    </div>
</div>
