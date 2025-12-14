<div class="row">
    <h4 class="mt-4">Semakan Permohonan</h4>
    <div class="card mb-4">
        <div class="card-header">

        </div>
        <!-- /.card-header -->
        <div class="card-body p-0">

            @if ($this->source == 'luar' && array_intersect($roles, ['FAD(D)']))
                <div class="row mb-3">
                    <div class="col">
                        <label for="exampleFormControlTextarea1" class="form-label">Dokumen Jawapan Dari Pemohon</label>
                        <input wire:loading.attr="disabled" {{ $this->hasDocument ? 'disabled' : '' }} class="form-control" type="file" wire:model="dokumenJawapan" id="formFile">
                    </div>
                    <div class="col">
                        <label for="exampleFormControlTextarea1" class="form-label">Dokumen Sokongan Dari Pemohon (*jika ada)</label>
                        <input wire:loading.attr="disabled" {{ $this->hasDocument ? 'disabled' : '' }} class="form-control" type="file" wire:model="dokumenSokongan" id="formFile">
                    </div>
                </div>
            @endif

            @if (array_intersect($roles, ['KDP', 'PPW', 'KCSPT(N)']))
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Maklumat dan Dokumen Permohonan</label>
                    <div class="form-check">
                        <input class="form-check-input" value="disokong" type="radio" wire:model="checklist" name="checklist" id="disokong">
                        <label class="form-check-label" for="disokong">
                            Disokong
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" wire:value="tidakDisokong" wire:model="checklist" type="radio" name="checklist" id="tidakDisokong">
                        <label class="form-check-label" for="tidakDisokong">
                            Tidak Disokong
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" wire:value="tidakLengkap" wire:model="checklist" type="radio" name="checklist" id="tidakLengkap">
                        <label class="form-check-label" for="tidakLengkap">
                            Tidak Lengkap
                        </label>
                    </div>
                </div>
            @elseif (array_intersect($roles, ['FAD(D)', 'FAD(N)']))
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Maklumat dan Dokumen Permohonan</label>
                    <div class="form-check">
                        <input class="form-check-input" value="lengkap" type="radio" wire:model="checklist" name="checklist" id="lengkap">
                        <label class="form-check-label" for="lengkap">
                            Lengkap
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" wire:value="tidakLengkap" wire:model="checklist" type="radio" name="checklist" id="tidakLengkap">
                        <label class="form-check-label" for="tidakLengkap">
                            Tidak Lengkap
                        </label>
                    </div>
                </div>
            @elseif (array_intersect($roles, ['PPN']))
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Maklumat dan Dokumen Permohonan</label>
                    <div class="form-check">
                        <input class="form-check-input" value="tidakDibatalkan" type="radio" wire:model="checklist" name="checklist" id="tidakDibatalkan">
                        <label class="form-check-label" for="tidakDibatalkan">
                            Lesen Tidak Dibatalkan (Beri Arahan Pembaharuan)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" wire:value="dibatalkan" wire:model="checklist" type="radio" name="checklist" id="dibatalkan">
                        <label class="form-check-label" for="dibatalkan">
                            Lesen Dibatalkan
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" wire:value="tidakLengkap" wire:model="checklist" type="radio" name="checklist" id="tidakLengkap">
                        <label class="form-check-label" for="tidakLengkap">
                            Tidak Lengkap
                        </label>
                    </div>
                </div>
            @endif

            @if (!array_intersect($roles, ['PPN']))
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Ulasan</label>
                    <textarea class="form-control" wire:model="notes" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
            @endif
        </div>
        <!-- /.card-body -->

        <div class="card-footer pl-0 pr-0">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <!-- Left: Print Button (if any) -->
                <div class="m-0 mb-2"></div>

                <!-- Right: Navigation Buttons -->
                <div class="d-flex justify-content-end mb-2 flex-wrap gap-2">
                    <button type="submit" wire:click="submit" wire:loading.attr="disabled" class="btn btn-warning" style="width: 120px;">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
