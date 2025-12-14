<div wire:ignore.self class="modal fade" id="addParticipant" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addParticipant">Tambah Senarai Peserta</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Peserta*</label>
                            <input type="text" wire:model="name" class="form-control" id="name" required>
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3">
                            <label for="noKp" class="form-label">No KP*</label>
                            <input type="text" class="form-control" id="noKp" wire:model="identificationNo" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="noSijil" class="form-label">No Siri Sijil*</label>
                            <input type="text" class="form-control" id="noSijil" wire:model="certNo" required>
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Kursus</label>
                            <input type="text" class="form-control" id="lokasi" wire:model="courseLocation" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="tarikh" class="form-label">Tarikh Kursus*</label>
                            <input type="date" class="form-control" id="tarikh" wire:model="courseDate" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" wire:click="submit" class="btn btn-primary">Tambah</button>
            </div>
        </div>
    </div>
</div>
