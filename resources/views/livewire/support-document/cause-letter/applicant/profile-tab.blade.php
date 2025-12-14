<div>
    <h4 class="mt-4">Butiran Profail Vesel</h4>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    No. Pendaftaran Vessel:
                </div>
                <div class="col">
                    {{ $vessel->no_pendaftaran }}
                </div>
            </div>
            <div class="row">
                <div class="col">
                    Negeri
                </div>
                <div class="col">
                    {{ $vessel->negeri }}
                </div>
            </div>
            <div class="row">
                <div class="col">
                    Daerah
                </div>
                <div class="col">
                    {{ $vessel->daerah }}
                </div>
            </div>
            <div class="row">
                <div class="col">
                    Pangkalan
                </div>
                <div class="col">
                    {{ $vessel->pangkalan }}
                </div>
            </div>
            <div class="row">
                <div class="col">
                    Zon
                </div>
                <div class="col">
                    {{ $vessel->zone }}
                </div>
            </div>
        </div>
    </div>
</div>
