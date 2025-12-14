@extends('layouts.app')

@push('styles')
<style type="text/css">
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">

    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">

                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara</h3>
                    </div>

                </div>
                <div class="col-md-3 align-content-center">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="d-flex   justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a 
                                {{-- href="http://127.0.0.1:8000/lesenTahunan/permohonan-02" --}}
                                >Pembaharuan Lesen Tahunan</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li>
                            {{-- <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li> --}}

                        </ol>
                    </nav>
                </div>
            </div>
            <div>
                <!-- Content -->

                <div class="card">

                    <div class="card-header">
                        <div class="col-form-label m-0 p-0">Permohonan</div>
                    </div>

                    <div class="card-body">

                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link active" id="pills-maklumat-pemohon-tab" data-bs-toggle="pill"
                                    href="#pills-maklumat-pemohon" role="tab" aria-controls="pills-maklumat-pemohon"
                                    aria-selected="true">Maklumat
                                    Pemohon</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-maklumat-pangkalan-tab" data-bs-toggle="pill"
                                    href="#pills-maklumat-pangkalan" role="tab" aria-controls="pills-maklumat-pangkalan"
                                    aria-selected="false">Maklumat
                                    Pangkalan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="pills-maklumat-peralatan-tab" data-bs-toggle="pill"
                                    href="#pills-maklumat-peralatan" role="tab" aria-controls="pills-maklumat-peralatan"
                                    aria-selected="false">Maklumat
                                    Peralatan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="pills-maklumat-vesel-tab" data-bs-toggle="pill"
                                    href="#pills-maklumat-vesel" role="tab" aria-controls="pills-maklumat-vesel"
                                    aria-selected="false">Maklumat
                                    Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="pills-dokumen-sokongan-tab" data-bs-toggle="pill"
                                    href="#pills-dokumen-sokongan" role="tab" aria-controls="pills-dokumen-sokongan"
                                    aria-selected="false">Dokumen
                                    Sokongan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="pills-pejabat-urusan-tab" data-bs-toggle="pill"
                                    href="#pills-pejabat-urusan" role="tab" aria-controls="pills-pejabat-urusan"
                                    aria-selected="false">Pejabat Urusan </a>
                            </li>

                        </ul>
                        <hr>

                        <div class="tab-content p-4" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-maklumat-pemohon" role="tabpanel"
                                aria-labelledby="pills-maklumat-pemohon-tab">

                                <div class="card-header mb-3 pl-0">
                                    <h4>Maklumat Peribadi</h4>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="nama">Nama </label>
                                            <input class="form-control" id="nama" type="text" 
                                                disabled required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="no_ic">No. I/C</label>
                                            <input class="form-control" id="no_ic" type="text"
                                                
                                                disabled required>
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="no_telefon">No. Telefon </label>
                                            <input class="form-control" id="no_telefon" type="text"
                                                
                                                disabled required>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="card-header pl-0">
                                    <h4>Alamat Surat Menyurat</h4>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="alamat">Alamat </label>
                                            <textarea class="form-control mb-3" id="alamat" rows="8" disabled>
                                                
                                            </textarea>
                                        </div>

                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="poskod">Poskod</label>
                                            <input class="form-control" id="poskod" type="text"
                                          
                                                disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="daerah">Daerah</label>
                                            <input class="form-control" id="daerah" type="text"
                                             
                                                 disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="negeri">Negeri</label>
                                            <input class="form-control" id="negeri" type="text"
                                                
                                                disabled>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <!-- <div class="tab-pane fade" id="pills-maklumat-pangkalan" role="tabpanel"
                                aria-labelledby="pills-maklumat-pangkalan-tab">

                                <div class="card-header pl-0">
                                    <h4>Pangkalan Semasa</h4>
                                </div>
                                <br>

                                <div class="mb-3">
                                    <label class="form-label" for="negeri">Negeri</label>
                                    <input class="form-control" id="negeri" type="text"
                                        {{-- value="{{ $pangkalan ? $pangkalan->negeri : 'Tidak Diketahui' }}" --}}
                                         disabled required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="daerahPangkalan">Daerah</label>
                                    <input class="form-control" id="daerahPangkalan" type="text"
                                        {{-- value="{{ $pangkalan->daerah ?? 'Tidak Diketahui' }}"  --}}
                                        disabled required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="pangkalan">Pangkalan</label>
                                    <input class="form-control" id="pangkalan" type="text"
                                        {{-- value="{{ $pangkalan->pangkalan_jeti ?? 'Tidak Diketahui' }}"  --}}
                                        disabled required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="sungai_tasik">Nama Sungai/Tasik</label>
                                    <input class="form-control" id="sungai_tasik" type="text"
                                        {{-- value="{{ $pangkalan->sungai_tasik ?? 'Tidak Diketahui' }}" --}}
                                         disabled required>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="pills-maklumat-peralatan" role="tabpanel"
                                aria-labelledby="pills-maklumat-peralatan-tab">

                                <div class="card-header pl-0">
                                    <h4>Peralatan Semasa</h4>
                                </div>
                                <br>

                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="peralatanUtama">Peralatan Utama</label>
                                            <input class="form-control" id="peralatanUtama" type="text"
                                                {{-- value="{{ $peralatanUtama->codeMaster->name ?? 'Tidak Diketahui' }} " --}}
                                                disabled required>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="kuantitiUtama">Kuantiti</label>
                                            <input class="form-control" id="kuantitiUtama" type="text"
                                                {{-- value="{{ $peralatanUtama->quantity ?? 'Tidak Diketahui' }}" --}}
                                                 disabled required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="peralatanTambahan">Peralatan
                                                Tambahan</label>
                                            <input class="form-control" id="peralatanTambahan" type="text"
                                                {{-- value="{{ $peralatanTambahan->codeMaster->name ?? 'Tidak Diketahui' }}" --}}
                                                disabled required>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="kuantitiTambahan">Kuantiti</label>
                                            <input class="form-control" id="kuantitiTambahan" type="text"
                                                {{-- value="{{ $peralatanTambahan->quantity ?? 'Tidak Diketahui' }}"  --}}
                                                disabled required>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="pills-maklumat-vesel" role="tabpanel"
                                aria-labelledby="pills-maklumat-vesel-tab">

                                <div class="card-header mb-3 pl-0">
                                    <h4>Maklumat Vesel</h4>
                                </div>
                                <br>

                                <div class="row mb-3">
                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="milikiVesel">Memiliki Vesel</label>
                                            <input class="form-control" id="milikiVesel" type="text"
                                                {{-- value="{{ $vesel->miliki_vesel ? 'Ya' : 'Tidak' }}" --}}
                                                 disabled required>
                                        </div>
                                    </div>
                                </div>

                                {{-- @if (!$vesel->miliki_vesel) --}}
                                <div class="row mb-3">
                                    <div class="col-md mb-3">
                                        <div class="mb-3">
                                            <label class="form-label" for="pengangkutan">Pengangkutan (Tidak
                                                Memiliki
                                                Vesel)</label>
                                            <input class="form-control" id="pengangkutan" type="text"
                                                {{-- value="{{ $vesel->pengangkutan ?? 'Tidak Diketahui' }}"  --}}
                                                disabled>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- @if ($vesel->miliki_vesel) --}}
                                <div class="row mb-3">

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="noPendaftaranVesel">No. Pendaftaran
                                                Vesel</label>
                                            <input class="form-control" id="noPendaftaranVesel" type="text"
                                                {{-- value="{{ $vesel->no_pendaftaran_vesel ?? 'Tidak Diketahui' }}" --}}
                                                disabled>
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="jenisVesel">Jenis Vesel</label>
                                            <input class="form-control" id="jenisVesel" type="text"
                                                {{-- value="{{ $vesel->jenisBahanVesel->name ?? 'Tidak Diketahui' }}" --}}
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">

                                    <div class="col-md mb-3">
                                        <div class="mb-3">
                                            <label class="form-label" for="panjangVesel">Panjang Vesel
                                                (m)</label>
                                            <input class="form-control" id="panjangVesel" type="text"
                                                {{-- value="{{ $vesel->panjang_vesel ?? 'Tidak Diketahui' }}"  --}}
                                                disabled>
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="jenamaEnjin">Jenama Enjin</label>
                                            <input class="form-control" id="jenamaEnjin" type="text"
                                                {{-- value="{{ $vesel->jenama_enjin ?? 'Tidak Diketahui' }}" --}}
                                                 disabled>
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label class="form-label" for="kuasaKuda">Kuasa Kuda (kk)</label>
                                            <input class="form-control" id="kuasaKuda" type="text"
                                                {{-- value="{{ $vesel->kuasa_kuda ?? 'Tidak Diketahui' }}" --}}
                                                 disabled>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            </div>

                            <div class="tab-pane fade" id="pills-dokumen-sokongan" role="tabpanel"
                                aria-labelledby="pills-dokumen-sokongan-tab">

                                {{-- <form id="submitPermohonan" method="POST" enctype="multipart/form-data"
                                    action="{{ route('lesenTahunan.permohonan-02.store') }}">
                                    @csrf --}}

                                    <div class="card-header pl-0">
                                        <h4>Dokumen yang perlu dimuat naik:-</h4>
                                    </div>
                                    <br>

                                    <table class="table  " id="documentTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>

                                                <th>Fail</th>
                                                <th>Keterangan</th>
                                                <th class="text-center">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="row-counter">1</td>
                                                <td>
                                                    <input class="form-control" name="uploadFile[]" type="file"
                                                        accept=".pdf,.jpg,.png" required>
                                                    <small class="form-text text-muted">Format PDF, JPG, atau PNG
                                                        (maksimum 2MB).</small>
                                                </td>
                                                <td><input type="text" name="file_description[]" class="form-control"
                                                        required></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm removeRow"><i
                                                            class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            <tr></tr>
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-primary mt-2" id="addRow">Tambah
                                        Dokumen</button>

                            </div>

                            <div class="tab-pane fade" id="pills-pejabat-urusan" role="tabpanel"
                                aria-labelledby="pills-pejabat-urusan-tab">
                                <div class="card-header pl-0">
                                    <h4>Pejabat Urusan</h4>
                                </div>
                                <br>
                                <div class="form-group ">
                                    <select id="pejabat_urusan" class="form-select" name="entity" required>
                                        {{-- <option value="" selected disabled>Pilih Pejabat</option>
                                        @foreach ($entities as $entity)
                                        <option value="{{ $entity->id }}">{{ $entity->entity_name }}</option>
                                        @endforeach --}}
                                    </select>
                                    <small class="text-muted">
                                        Pilih pejabat urusan yang berdekatan untuk melakukan urusan.
                                    </small>
                                </div>
                            </div>
                            </form>
                        </div> -->
                    </div>

                    <div class="card-footer text-right">

                        <button class="btn btn-success" type="button"
                            onclick="document.getElementById('submitPermohonan').submit();">
                            Hantar
                        </button>

                    </div>
                </div>

                <!-- Content -->
            </div>
        </div>
        @endsection

        @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                    // Convert all prefilled input and textarea values to uppercase
                    $("input[type=text], textarea").each(function() {
                        const currentVal = $(this).val();
                        if (currentVal && typeof currentVal === "string") {
                            $(this).val(currentVal.toUpperCase());
                        }
                    });

                    // Dynamic input conversion as the user types
                    $(document).on('input', "input[type=text], textarea", function() {
                        $(this).val(function(_, val) {
                            return val.toUpperCase();
                        });
                    });
                });

                // Display success message from Laravel session
                var msgSuccess = '{{ Session::get('success') }}';
                var existSuccess = '{{ Session::has('success') }}';
                if (existSuccess) {
                    alert(msgSuccess);
                }

                // Display error message from Laravel session
                var msgError = '{{ Session::get('error') }}';
                var existError = '{{ Session::has('error') }}';
                if (existError) {
                    alert(msgError);
                }
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                    let tableBody = document.getElementById("documentTable").getElementsByTagName('tbody')[0];

                    function updateRowNumbers() {
                        let rows = tableBody.getElementsByTagName('tr');
                        for (let i = 0; i < rows.length; i++) {
                            rows[i].querySelector(".row-counter").textContent = i + 1;
                        }
                    }

                    document.getElementById("addRow").addEventListener("click", function() {
                        let newRow = tableBody.insertRow();
                        newRow.innerHTML = `
                <td class="row-counter"></td>
                <td>
                    <input class="form-control" name="uploadFile[]" type="file" accept=".pdf,.jpg,.png" required>
                    <small class="form-text text-muted">Format PDF, JPG, atau PNG (maksimum 2MB).</small>
                </td>
                <td><input type="text" name="file_description[]" class="form-control" required></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-trash"></i></button>
                </td>
            `;
                        updateRowNumbers();
                    });

                    tableBody.addEventListener("click", function(event) {
                        if (event.target.classList.contains("removeRow")) {
                            event.target.closest("tr").remove();
                            updateRowNumbers();
                        }
                    });

                    updateRowNumbers();
                });
        </script>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        @endpush