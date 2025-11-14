<!-- Container fluid -->
<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <!-- Page header -->
                <div class="mb-5">
                    <h3 class="mb-0">Maklumat Sokongan</h3>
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
                            <form id="search-form" wire:submit='submit'>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span>Jawapan STS</span>
                                    </div>
                                    <div>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" wire:model="ulasanSts" rows="3" required></textarea>
                                    </div>

                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                        <br />
                                        <button type="submit" wire:loading.attr="disabled" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
