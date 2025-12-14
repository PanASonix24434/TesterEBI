<!-- Container fluid -->
<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <!-- Page header -->
                <div class="mb-5">
                    <h3 class="mb-0">Surat Tunjuk Sebab</h3>
                </div>
            </div>
            <div class="col-md-6">

            </div>
        </div>
        <div>
            <!-- row -->
            <div class="row ustify-content-center">
                <div class="col-12">
                    <!-- card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Surat Tunjuk Sebab</h4>
                        </div>

                        <div class="card-body" style="display:flex;  flex-direction: column; align-items:center;">
                            <form id="search-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="txtNoLesen" class="form-label" for="selectOne">Nama Pemilik Vessel: </label>
                                        <input type="text" id="txtNoLesen" name="txtNoLesen" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">No. Kad Pengenalan : </label>
                                        <input type="text" id="txtName" name="txtName" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">Tarikh Permohonan : </label>
                                        <input type="text" id="txtName" name="txtName" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">No. Rujukan Permohonan : </label>
                                        <input type="text" id="txtName" name="txtName" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="txtName" class="form-label" for="selectOne">No. Pendaftaran Vessel : </label>
                                        <input type="text" id="txtName" name="txtName" class="form-control" />
                                    </div>
                                </div>
                            </form>

                            <div class="w-100 my-5">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    @if ($this->source == 'dalam')
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="answer-tab" data-bs-toggle="tab" data-bs-target="#answer" type="button" role="tab" aria-controls="answer" aria-selected="true">Maklumbalas STS</button>
                                        </li>
                                    @else
                                    @endif
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $this->source == 'luar' ? 'active' : '' }}" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Profil Vessel</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="uploadDocument-tab" data-bs-toggle="tab" data-bs-target="#uploadDocument" type="button" role="tab" aria-controls="uploadDocument" aria-selected="false">Dokumen Permohonan</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</button>
                                    </li>
                                    @if (in_array('PEMOHON', $roles))
                                    @elseif(array_intersect($roles, ['FAD(D)', 'KDP']))
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="semakan-tab" data-bs-toggle="tab" data-bs-target="#semakan" type="button" role="tab" aria-controls="semakan" aria-selected="false">Semakan</button>
                                        </li>
                                    @endif
                                </ul>

                                <div class="tab-content mt-3" id="myTabContent">
                                    <div class="tab-pane fade {{ $this->source == 'dalam' ? 'show active' : '' }}" id="answer" role="tabpanel" aria-labelledby="answer-tab">
                                        @livewire('support-document.cause-letter.applicant.answer-tab', ['causeLetter' => $causeLetter, 'source' => $this->source], key('answer-tab'))
                                    </div>
                                    <div class="tab-pane fade {{ $this->source == 'luar' ? 'show active' : '' }}" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        @livewire('support-document.cause-letter.applicant.profile-tab', ['causeLetter' => $causeLetter], key('profile-tab'))
                                    </div>
                                    <div class="tab-pane fade" id="uploadDocument" role="tabpanel" aria-labelledby="uploadDocument-tab">
                                        @livewire('support-document.cause-letter.applicant.upload-document-tab', ['causeLetter' => $causeLetter, 'roles' => $roles, 'source' => $this->source], key('upload-document-tab'))
                                    </div>
                                    <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                        @livewire('support-document.cause-letter.applicant.status-tab', ['causeLetter' => $causeLetter], key('status-tab'))
                                    </div>
                                    <div class="tab-pane fade" id="semakan" role="tabpanel" aria-labelledby="semakan-tab">
                                        @livewire('support-document.cause-letter.applicant.semakan-tab', ['causeLetter' => $causeLetter, 'roles' => $roles, 'source' => $this->source], key('semakan-tab'))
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
