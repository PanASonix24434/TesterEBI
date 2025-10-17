@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header text-center" style="background:#0984f4;">
                    <h3 class="mb-0 text-white" style="font-size:2rem;">
                        Laporan Pemantauan Kemajuan 50%<br>Pembinaan Vesel
                    </h3>
                </div>
            <div class="card-body">
                <!-- Tabs Main -->
                <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="vessel-tab" data-bs-toggle="tab" data-bs-target="#vessel-pane" type="button" role="tab">Maklumat Vesel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="akuan-tab" data-bs-toggle="tab" data-bs-target="#akuan-pane" type="button" role="tab">Perakuan</button>
                    </li>
                </ul>
                <form method="POST" action="{{ route('vessel-application-bic.50-vessel-construction-report.submit', $applications->id) }}" enctype="multipart/form-data">
                    @csrf

                <div class="tab-content" id="mainTabContent">
                    <!-- TAB 1: Maklumat Vesel -->
                    <div class="tab-pane fade show active" id="vessel-pane" role="tabpanel">
                        <!-- Sub-tabs: Enjin/Gambar -->
                        <ul class="nav nav-tabs mb-3" id="subTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="engine-tab" data-bs-toggle="tab" data-bs-target="#engine-pane" type="button" role="tab">Enjin</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="gambar-tab" data-bs-toggle="tab" data-bs-target="#gambar-pane" type="button" role="tab">Gambar</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="subTabContent">
                            <!-- SUBTAB: ENJIN -->
                            <div class="tab-pane fade show active" id="engine-pane" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                <th colspan="2">Butiran Enjin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="width:30%"><label for="engine_brand">Jenama</label></td>
                                                <td>
                                                    <select name="engine_brand" class="form-control" placeholder="Jenama">
                                                    <option selected disabled>Sila pilih</option>
                                                    <option value='Honda'>Honda</option>
                                                    <option value='Yamaha'>Yamaha</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="engine_model">Model</label></td>
                                                <td><input name="engine_model" class="form-control" placeholder="Model"></td>
                                            </tr>
                                            <tr>
                                                <td><label for="horsepower">Kuasa Kuda</label></td>
                                                <td><input name="horsepower" class="form-control" placeholder="Kuasa Kuda"></td>
                                            </tr>
                                            <tr>
                                                <td><label for="engine_no">No. Enjin</label></td>
                                                <td><input name="engine_no" class="form-control" placeholder="No. Enjin"></td>
                                            </tr>
                                            <tr>
                                                <td><label for="turbo">Turbo</label></td>
                                                <td>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="has_turbo" value="1" id="turbo_ada">
                                                        <label class="form-check-label" for="turbo_ada">Ada</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="has_turbo" value="0" id="turbo_tiada">
                                                        <label class="form-check-label" for="turbo_tiada">Tiada</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="engine_pev">Penandaan Enjin Vesel (PEV)</label></td>
                                                <td>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="engine_pev" value="1" id="pev_ada">
                                                        <label class="form-check-label" for="pev_ada">Ada</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="engine_pev" value="0" id="pev_tiada">
                                                        <label class="form-check-label" for="pev_tiada">Tiada</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><label for="engine_pev_no">No. PEV</label></td>
                                                <td>
                                                    <input name="engine_pev_no" id="engine_pev_no" class="form-control" placeholder="No. PEV" disabled>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- SUBTAB: GAMBAR -->
                            <div class="tab-pane fade" id="gambar-pane" role="tabpanel">
                                <div class="table-responsive">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                            <tr class="bg-primary text-white">
                                                <th colspan="2">Gambar Vesel</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="width:40%"><label for="vessel_picture_1_path">Gambar Semasa Vesel (1)*</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_1_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="vessel_picture_2_path">Gambar Semasa Vesel (2)*</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_2_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="vessel_picture_3_path">Gambar Semasa Vesel (3)*</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_3_path" class="form-control">
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <thead>
                                                <tr class="bg-primary text-white">
                                                    <th colspan="2">Gambar Enjin</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><label for="engine_pic_path">Gambar Enjin</label></td>
                                                    <td>
                                                        <input type="file" name="engine_pic_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="engine_no_pic_path">Gambar No. Enjin</label></td>
                                                    <td>
                                                        <input type="file" name="engine_no_pic_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="engine_pev_no_pic_path">Gambar Penanda Enjin Vesel (PEV)</label></td>
                                                    <td>
                                                        <input type="file" name="engine_pev_no_pic_path" id="engine_pev_no_pic_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="engine_turbo_pic_path">Gambar Turbo</label></td>
                                                    <td>
                                                        <input type="file" name="engine_turbo_pic_path" id="engine_turbo_pic_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="engine_generator_pic_path">Gambar <i>Generator</i></label></td>
                                                    <td>
                                                    <input type="file" name="engine_generator_pic_path" class="form-control">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div> <!-- End of tab-pane "Gambar" -->
                            </div> <!-- End of subTabContent -->
                            <div class="text-center mt-3">
                            <button type="submit" class="btn btn-success px-4">Simpan</button>
                        </div>
                        </div> <!-- End of tab-pane "Maklumat Vesel" -->
                    </div>
                    <!-- TAB 2: Perakuan -->
                    <div class="tab-pane fade" id="akuan-pane" role="tabpanel">
                        <div class="card">
                            <div class="card-header">
                                Dokumen Pemeriksaan
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                    <textarea name="ulasan" id="ulasan" class="form-control" rows="4" placeholder="Ulasan..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-success px-4">Simpan</button>
                        </div>
                    </div>
                </div> <!-- End tab-content/mainTabContent -->
                </form>
            </div>
        </div>
    </div>
</div>
</div> 
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function togglePEVNo() {
        var isPEVAda = document.getElementById('pev_ada').checked;
        document.getElementById('engine_pev_no').disabled = !isPEVAda;
        document.getElementById('engine_pev_no_pic_path').disabled = !isPEVAda;
        if (!isPEVAda) {
            document.getElementById('engine_pev_no').value = "";
            document.getElementById('engine_pev_no_pic_path').value = "";
        }
        
        // Turbo logic
        var isTurboAda = document.getElementById('turbo_ada').checked;
        document.getElementById('engine_turbo_pic_path').disabled = !isTurboAda;
        if (!isTurboAda) {
            document.getElementById('engine_turbo_pic_path').value = "";
        }
    }

    // Initial run
    togglePEVNo();

    // Listen for changes
    document.getElementById('pev_ada').addEventListener('change', togglePEVNo);
    document.getElementById('pev_tiada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_ada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_tiada').addEventListener('change', togglePEVNo);
});

</script>
@endpush