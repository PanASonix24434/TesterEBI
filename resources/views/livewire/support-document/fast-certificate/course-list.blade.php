<!-- Container fluid -->
<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <!-- Page header -->
                <div class="mb-5">
                    <h3 class="mb-0">Senarai Peserta Pantas</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-5 text-right">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addParticipant">
                        <i class="fas fa-plus"></i> Tambah Peserta
                    </button>
                </div>
                @livewire('support-document.fast-certificate.modal.add-participant-modal')
            </div>
        </div>
        <div>
            <!-- row -->
            <div class="row ustify-content-center">
                <div class="col-12">
                    <!-- card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Maklumat Siri Kursus</h4>
                        </div>


                        <div class="card-body" style="display:flex;  flex-direction: column; align-items:center;">
                            <form id="search-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="txtNoLesen" class="form-label" for="selectOne">Tahun Kursus: </label>
                                        <input type="text" id="txtNoLesen" name="txtNoLesen" wire:model.live.debounce.750ms="courseYear" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">Siri Kursus : </label>
                                        <input type="text" id="txtName" name="txtName" wire:model.live.debounce.750ms="courseSeries" class="form-control" />
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive table-card">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th><b>Bil</b></th>
                                            <th><b>Nama Peserta</b></th>
                                            <th><b>No KP</b></th>
                                            <th><b>No Siri Sijil</b></th>
                                            <th><b>Lokasi Kursus</b></th>
                                            <th><b>Tarikh Kursus</b></th>
                                            <th><b>Pengesahan</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($courseParticipants as $participant)
                                            <tr wire:key="'{{ $participant->id }}'">
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $participant->name }}</td>
                                                <td>{{ $participant->identification_no }}</td>
                                                <td>{{ $participant->cert_no }}</td>
                                                <td>{{ $participant->course_location }}</td>
                                                <td>{{ $participant->course_date }}</td>
                                                <td>
                                                    @if (!$participant->is_verified)
                                                        <button type="button" wire:confirm="Sahkan Peserta?" wire:click="approve('{{ $participant->id }}')" class="btn btn-outline-light text-green"><i class="fas fa-check"></i></button>
                                                        <button type="button" wire:confirm="Tidak Sahakan Peserta?" wire:click="reject('{{ $participant->id }}')" class="btn btn-outline-light text-red"><i class="fas fa-times"></i></button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>

                                {{ $courseParticipants->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
    <script>
        $wire.on('close-modal', () => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('addParticipant'));
            if (modal) {
                modal.hide();
            }
        });
    </script>
@endscript
