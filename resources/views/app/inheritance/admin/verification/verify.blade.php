@extends('layouts.app_new')
@push('styles')
    <style type="text/css">

        body.modal-open {
            overflow: auto !important;
        }

        .modal-content {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
        }

        .custom-close {
            background: none;
            border: none;
            color: #6c757d;          /* dark grey */
            font-size: 1.25rem;
            font-weight: bold;       /* make it bold */
            line-height: 1;
            padding: 0;
            margin: 0;
            cursor: pointer;
        }

        .custom-close:hover,
        .custom-close:focus {
            color: #343a40;          /* darker grey on hover */
            outline: none;
            box-shadow: none;
        }

        /* Main container */
        .jpn-bg {
            position: relative;
            overflow: hidden;
            padding: 5px;
            background-color: #fff;
        }

        /* Background image (static, not repeating) */
        .jpn-bg::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('images/jata_dof.jpg') }}');
            background-size: 35%;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.2;
            z-index: 0; /* bottom layer */
        }

        /* Watermark text repeated across 5 rows */
        .jpn-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1; /* above background, below text */
            pointer-events: none;

            display: flex;
            flex-direction: column;
            justify-content: space-evenly; /* evenly spaced 5 rows */
        }

        /* Use multiple lines with repeating text */
        .jpn-bg::after {
            content:
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}";
            white-space: pre;
            font-size: 1.3rem;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.07);
            line-height: 3rem;
            text-align: left;
        }

        /* Make labels visible on top */
        .jpn-bg > * {
            position: relative;
            z-index: 2;
        }

    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Pentadbir Harta / Pewaris</h3>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- row -->
                     @if (session('sa_success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('sa_success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-12">
                                <div class="card">
                                    <ul class="nav nav-line-bottom" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active" id="pills-card-info-tab" data-bs-toggle="pill" href="#pills-card-info" role="tab" aria-controls="pills-card-info" aria-selected="true">Maklumat Pentadbir Harta / Pewaris</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link disabled" id="pills-card-verify-tab" data-bs-toggle="pill" href="#pills-card-verify" role="tab" aria-controls="pills-card-verify" aria-selected="false">Pengesahan</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content p-4" id="pills-tabContent">
                                        <div class="tab-pane active show" id="pills-card-info" role="tabpanel" aria-labelledby="pills-card-info-tab">
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <label class="form-label text-info">Butiran Am Individu</label>
                                                    <hr class="mt-0 text-info" style="border-top: 2px solid;">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="name" class="form-label">Nama Individu</label>
                                                        <div class="text-muted">{{ $profile->name }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="icno" class="form-label">No. Kad Pengenalan</label>
                                                        <div class="text-muted">{{ $profile->icno }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="address" class="form-label">Alamat Semasa</label>
                                                        <div class="text-muted">{!! nl2br($profile->address) !!}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="phone" class="form-label">No. Telefon Bimbit</label>
                                                        <div class="text-muted">{{ $profile->phone }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="email" class="form-label">Alamat Emel</label>
                                                        <div class="text-muted">{{ $profile->email }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="vessel_owner" class="form-label">Nama Pemilik Vesel yang Terlibat</label>
                                                        <div class="text-muted">
                                                            {{ $profile->pemilik_vesel }}
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-12 mb-2 mt-5">
                                                    <label class="form-label text-info">Hubungkait Antara Pemilik Vesel</label>
                                                    <hr class="mt-0 text-info" style="border-top: 2px solid;">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="user_status" class="form-label">Status Pengguna</label>
                                                        <div class="text-muted">{{ Str::title(str_replace('_', ' ', $profile->status_pengguna)) }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="vessel" class="form-label">Vesel Yang Terlibat</label>
                                                        <div class="text-muted">{{ $profile->no_vesel }}</div>
                                                    </div>
                                                </div>
                                                <div id="div_relationship" class="col-lg-6">
                                                    <div class="mb-5">
                                                        <label for="relationship" class="form-label">Hubungan Bersama Pemilik Vesel</label>
                                                        <div class="text-muted">{{ Str::title(str_replace('_', ' ', $profile->hubungan)) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 mb-2 mt-5">
                                                    <label class="form-label text-info">Dokumen yang Perlu Dimuatnaik</label>
                                                    <hr class="mt-0 text-info" style="border-top: 2px solid;">
                                                </div>
                                            </div>

                                            <table class="table table-bordered" style="border: 1px solid #D3D3D3; border-collapse: collapse; width: 100%;">
                                                <thead class="table-light" style="border: 1px solid #ddd;">
                                                    <tr>
                                                        <th style="border: 1px solid #D3D3D3; width: 5%; text-align: center;">Bil</th>
                                                        <th style="border: 1px solid #D3D3D3; width: 35%; font-weight: bold;">Nama Dokumen</th>
                                                        <th style="border: 1px solid #D3D3D3; width: 60%;">Dokumen Dimuatnaik</th>
                                                        <th style="border: 1px solid #D3D3D3; width: 5%;">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">1</td>
                                                        <td><strong id="doc1-label">Surat Amanahraya (Pelantikan Pentadbir Pusaka / Keputusan Waris Pemilik)</strong></td>
                                                        <td>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" value="{{ basename($profile->dokumen_sokongan_1) }}" readonly
                                                                    style="border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-left: 1px solid #ced4da; border-right: none;">
                                                                <div class="input-group-append">
                                                                    <button type="button" class="btn btn-light" style="background-color: #e9ecef; border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-right: 1px solid #ced4da; border-left: none; color: rgb(4, 148, 4);">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-light view-doc-btn" data-toggle="modal" data-target="#documentModal"
                                                                data-file="{{ $profile->dokumen_sokongan_1 }}" data-backdrop="false">
                                                                <i class="fas fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">2</td>
                                                        <td><strong id="doc2-label">Surat Majistret</strong></td>
                                                        <td>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" value="{{ basename($profile->dokumen_sokongan_2) }}" readonly
                                                                    style="border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-left: 1px solid #ced4da; border-right: none;">
                                                                <div class="input-group-append">
                                                                    <button type="button" class="btn btn-light" style="background-color: #e9ecef; border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-right: 1px solid #ced4da; border-left: none; color: rgb(4, 148, 4);">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-light view-doc-btn" data-toggle="modal" data-target="#documentModal"
                                                                data-file="{{ $profile->dokumen_sokongan_2 }}" data-backdrop="false">
                                                                <i class="fas fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">3</td>
                                                        <td><strong id="doc3-label">Surat (Jabatan Ketua Pengarah Tanah & Galian Persekutuan)</strong></td>
                                                        <td>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" value="{{ basename($profile->dokumen_sokongan_3) }}" readonly
                                                                    style="border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-left: 1px solid #ced4da; border-right: none;">
                                                                <div class="input-group-append">
                                                                    <button type="button" class="btn btn-light" style="background-color: #e9ecef; border-top: 1px solid #ced4da; border-bottom: 1px solid #ced4da; border-right: 1px solid #ced4da; border-left: none; color: rgb(4, 148, 4);">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-light view-doc-btn" data-toggle="modal" data-target="#documentModal"
                                                                data-file="{{ $profile->dokumen_sokongan_3 }}" data-backdrop="false">
                                                                <i class="fas fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="documentModalLabel">Paparan Dokumen</h5>
                                                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Tutup"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <iframe id="documentViewer" src="" style="width: 100%; height: 500px;" frameborder="0"></iframe>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a id="enlargeBtn" target="_blank" class="btn btn-info">Paparan Skrin Penuh</a>
                                                            <a id="downloadBtn" class="btn btn-primary" download>Muat Turun</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="profile-info w-100" style="margin-bottom: -30px;">
                                                    <ul class="list-group list-group-unbordered mb-3 w-100" style="margin-top: 20px;">
                                                        <li class="list-group-item w-100 d-flex justify-content-center align-items-center" style="border-bottom: none;">
                                                            <div style="display: flex; gap: 10px;">
                                                                <button type="button" class="btn btn-light scalable back" onclick="history.back();">
                                                                    <span>Kembali</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary" id="go-to-verification" disabled>Seterusnya</button>

                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>
                    
                                        <div class="tab-pane" id="pills-card-verify" role="tabpanel" aria-labelledby="pills-card-verify-tab">
                                            
                                            <h6 class="section-title" style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;  margin-top: 2%;">Semakan MyIdentity</h6>

                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-6">
                                                                <br/>
                                                                <label for="txtName" class="form-label" for="selectOne">Nama : {{ $profile->name ?? '' }}</label><br/>
                                                                <label for="txtICNo" class="form-label" for="selectOne">No Kad Pengenalan : {{ $profile->icno ?? '' }}</label><br/>   
                                                                                                
                                                            </div>           
                                                        </div>
                                                        <div id="divJPN" class="col-md-6 jpn-bg">

                                                            <form method="GET" action="">
                                                                <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Semakan MyIdentity</button>
                                                                </div>
                                                            </form>
                                                            <br/>

                                                            <div class="mb-6">
                                                                <label for="txtName" class="form-label" for="selectOne"><b>Nama : {{ $profile->name ?? '' }}</b></label><br/>
                                                                <label for="txtICNo" class="form-label" for="selectOne"><b>No Kad Pengenalan : {{ $profile->icno ?? '' }}</b></label><br/>   
                                                                <label for="txtGender" class="form-label" for="selectOne"><b>Jantina : {{ strtoupper(Helper::getCodeMasterNameMsById($profile->gender_id)) ?? '' }}</b></label><br/>
                                                                <label for="txtAddress" class="form-label" for="selectOne"><b>Alamat : {{ $profile->address1 ?? '' }} {{ $profile->address2 ?? '' }} {{ $profile->address3 ?? '' }} {{ $profile->poskod ?? '' }}, {{ strtoupper(Helper::getCodeMasterNameMsById($profile->district)) ?? '' }}, {{ strtoupper(Helper::getCodeMasterNameMsById($profile->state)) ?? '' }}</b></label><br/> 
                                                                <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : </b></label><br/>    
                                                                <label for="txtStatus" class="form-label" for="selectOne"><b>Status Rekod : </b></label><br/> 
                                                                <label for="txtDeathDate" class="form-label" for="selectOne"><b>Tarikh Meninggal Dunia : </b></label><br/>                           
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <form method="POST" action="{{ route('profile_verification.inheritance.admin.update', $profile->id) }}" autocomplete="off">
                                                @csrf
                                                @method('PUT')

                                                <div class="row">
                                                    <div class="col-12 mb-2">
                                                        <label class="form-label text-info">Pengesahan Maklumat Pentadbir Harta / Pewaris</label>
                                                        <hr class="mt-0 text-info" style="border-top: 2px solid;">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="mb-5">
                                                            <label class="form-label">Maklumat yang diberikan berkenaan pentadbir harta / pewaris</label>
                                                            <div class="form-check">
                                                                <input id="approval_status1" class="form-check-input" type="radio" name="approval_status" value="verified" required {{ old('approval_status') == 'verified' ? ' checked' : '' }}>
                                                                <label for="approval_status1" class="form-check-label">Disahkan</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input id="approval_status2" class="form-check-input" type="radio" name="approval_status" value="unverified" required {{ old('approval_status') == 'unverified' ? ' checked' : '' }}>
                                                                <label for="approval_status2" class="form-check-label">Tidak Disahkan</label>
                                                            </div>
                                                            @error('approval_status')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="mb-5">
                                                            <label for="approval_remarks" class="form-label">Ulasan</label>
                                                            <textarea id="approval_remarks" class="form-control" name="approval_remarks" rows="5" required>{{ old('approval_remarks') }}</textarea>
                                                            @error('approval_remarks')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="profile-info w-100" style="margin-bottom: -30px;">
                                                        <ul class="list-group list-group-unbordered mb-3 w-100" style="margin-top: 20px;">
                                                            <li class="list-group-item w-100 d-flex justify-content-center align-items-center" style="border-bottom: none;">
                                                                <div style="display: flex; gap: 10px;">
                                                                    <button type="button" class="btn btn-light" id="back-to-overview">
                                                                        <span>Kembali</span>
                                                                    </button>
                                                                    <button type="submit" class="btn btn-success" onclick="return confirmSubmission()">Hantar</button>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </form>
                                        </div> <!-- END OF #pills-card-verify -->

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
    @include('inc.sweetalert')
    <script type="text/javascript">
        $(document).ready(function () {
            //$('a[data-bs-toggle="pill"]').on('show.bs.tab', function (e) {
            //    localStorage.setItem('activeTab', $(e.target).attr('href'));
            //});
            //var activeTab = localStorage.getItem('activeTab');
            //if (activeTab) {
            //  $('#pills-tab a[href="' + activeTab + '"]').tab('show');
            //}

            userStatusChange('#user_status');
            $('#user_status').on('change', function () {
                userStatusChange(this);
            });
        });

        function userStatusChange(user_status_id) {
            var user_status = '{{ $profile->status_pengguna }}';
            if (user_status == 'waris') {
                $('#div_relationship').removeClass('d-none');
                $('#doc1-label').text('Sijil Faraid (Mahkamah Syariah)');
                $('#doc2-label').text('Salinan Kad Pengenalan');
                $('#doc3-label').text('Dokumen Sokongan');
            } else if (user_status == 'pentadbir_harta') {
                $('#div_relationship').addClass('d-none');
                $('#doc1-label').text('Surat Pelantikan Pentadbir Harta (Mahkamah Majistret/Jabatan Ketua Pengarah Tanah & Galian Persekutuan/Amanahraya)');
                $('#doc2-label').text('Salinan Kad Pengenalan');
                $('#doc3-label').text('Dokumen Sokongan');
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const documentViewer = document.getElementById('documentViewer');
        const enlargeBtn = document.getElementById('enlargeBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const documentModalLabel = document.getElementById('documentModalLabel');

        document.querySelectorAll('.view-doc-btn').forEach(button => {
            button.addEventListener('click', function () {
            const fileName = this.getAttribute('data-file');

            // Check for a nearby <label> element
            let documentTitle = "Dokumen Tidak Dikenali";
            const labelElement = this.closest('tr').querySelector('label');

            if (labelElement) {
                documentTitle = labelElement.innerText.trim();
            } else {
                // Fallback: Use the second <td> text as the document title
                const titleElement = this.closest('tr').querySelector('td:nth-child(2)');
                if (titleElement) {
                documentTitle = titleElement.textContent.trim();
                }
            }

            const fileUrl = `{{ asset('storage') }}/${fileName}`;


            // Update modal title, iframe, enlarge, and download button links
            documentModalLabel.innerText = documentTitle;
            documentViewer.src = fileUrl;
            enlargeBtn.href = fileUrl;
            downloadBtn.href = fileUrl;
            downloadBtn.download = fileName;
            });
        });
        });

    </script>
    <script>
    $(document).ready(function () {
        $("#documentModal").draggable({
            handle: ".modal-header"
        });
    });
    </script>

    <script>
        // Handle Seterusnya button to jump to verification tab
        document.getElementById('go-to-verification').addEventListener('click', function () {
            let tab = new bootstrap.Tab(document.getElementById('verification-tab'));
            tab.show();
        });

        // Handle Kembali button to go back to overview tab
        document.getElementById('back-to-overview').addEventListener('click', function () {
            let tab = new bootstrap.Tab(document.getElementById('pills-card-info-tab'));
            tab.show();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const viewDocBtns = document.querySelectorAll('.view-doc-btn');
            const nextBtn = document.getElementById('go-to-verification');
            const verificationTab = document.getElementById('pills-card-verify-tab');

            let viewedDocs = new Set(); // ? Track unique buttons clicked
            const totalDocs = viewDocBtns.length;

            viewDocBtns.forEach(function (btn, index) {
                btn.addEventListener('click', function () {
                    viewedDocs.add(index); // ? Add index to set when clicked

                    // ? Enable button/tab only if ALL documents viewed
                    if (viewedDocs.size === totalDocs) {
                        nextBtn.disabled = false;
                        verificationTab.classList.remove('disabled');
                    }
                });
            });

            // ? Prevent direct tab click if not yet allowed
            verificationTab.addEventListener('click', function (e) {
                if (verificationTab.classList.contains('disabled')) {
                    e.preventDefault();
                    alert('Sila klik dan semak semua dokumen terlebih dahulu sebelum membuat pengesahan.');
                }
            });

            // ? Handle next button click to show tab when enabled
            nextBtn.addEventListener('click', function () {
                const tab = new bootstrap.Tab(verificationTab);
                tab.show();
            });
        });
    </script>
    <script>
        function confirmSubmission() {
            return confirm("Hantar butiran profil?");
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
