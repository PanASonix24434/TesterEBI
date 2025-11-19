@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-check-input:disabled {
            opacity: 1; /* Removes the faded effect */
            pointer-events: none; /* Prevents interaction */
        }

        .form-check-label {
            color: black !important; /* Ensures label remains black */
        }

        body.modal-open {
            overflow: auto !important;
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
            background-size: 40%;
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
            "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
            "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
            "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }} \A"
                "{{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}   {{ Auth::user()->username }}";
            white-space: pre;
            font-size: 18px;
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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="">Profil Pengguna</h3>
                    </div>
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">

                            <div class="card-body">
                            <div class="row">
        
        
                <!-- Single Column: Card with Form Inside -->
                <div class="col-lg-12">
                  <div class="card card-primary" style="outline: 2px solid lightgray;">
                    <div class="card-header" style="padding-bottom: 2px;">
                            <h6 style="color: white; font-size: 0.9rem;">PROFIL PENGGUNA</h6>
                        </div>
                
                        <div class="card-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <!--<li class="nav-item" role="presentation">
                                <a class="nav-link" id="overview-tab" data-bs-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="false">Maklumat Am</a>
                            </li>-->
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" href="{{ route('profile.showVerification', $profile) }}">
                                    Maklumat Am
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="verification-tab" data-bs-toggle="tab" href="#verification" role="tab" aria-controls="verification" aria-selected="true">Pengesahan</a>
                            </li>
                        </ul>

                        <div class="tab-pane fade show active" id="verification" role="tabpanel" aria-labelledby="verification-tab">

			            <h6 class="section-title" style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;  margin-top: 2%;">Semakan MyIdentity</h6>

                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-6" style="margin-top:50px;">
                                            <br/>
                                            <label for="txtName" class="form-label" for="selectOne">Nama : {{ $profile->name ?? '' }}</label><br/>
                                            <label for="txtICNo" class="form-label" for="selectOne">No Kad Pengenalan : {{ $profile->icno ?? '' }}</label><br/>   
                                            <label for="txtGender" class="form-label" for="selectOne">Jantina : {{ strtoupper(Helper::getCodeMasterNameMsById($profile->gender_id)) ?? '' }}</label><br/>
                                            <label for="txtAddress" class="form-label" for="selectOne">Alamat : {{ $profile->address1 ?? '' }} {{ $profile->address2 ?? '' }} {{ $profile->address3 ?? '' }} {{ $profile->poskod ?? '' }}, {{ strtoupper(Helper::getCodeMasterNameMsById($profile->district)) ?? '' }}, {{ strtoupper(Helper::getCodeMasterNameMsById($profile->state)) ?? '' }}</label><br/>                                 
                                        </div>           
                                    </div>

                                    <div class="col-md-6">
                                        <form method="GET" action="{{ route('profile.showVerificationMyidentity', $profile) }}">
                                            @csrf
                                            <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                <input type="hidden" name="myidentity_icno" class="form-control" value="{{ $profile->icno }}">
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Semakan MyIdentity</button>
                                            </div>
                                        </form>
                                        <br/>
                                    </div>

                                    <div class="col-md-6"></div>
                                    @if(!empty($data))

                                        @if($status == 'error')

			                            @elseif($data->getReplyIndicator() == '0')

                                            <div id="divJPN" class="col-md-6 jpn-bg" style="margin-top:-150px;">
                                                <div class="mb-6">
                                                    <label for="txtName" class="form-label" for="selectOne"><b>No Kad Pengenalan : {{ $data->getICNumber() }}</b></label><br/>
                                                    <label for="txtMsg" class="form-label" for="selectOne"><b style="color:red;">Mesej : {{ $data->getMessage() }}</b></label><br/>
                                                    <br/><br/><br/><br/><br/><br/>
                                                    <label for="txtSearchByName" class="form-label" for="selectOne"><b>Carian Oleh &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ strtoupper(Auth::user()->name) }}</b></label><br/> 
                                                        <label for="txtSearchByUsername" class="form-label" for="selectOne"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;( {{ strtoupper(Auth::user()->username) }} )</b></label><br/>
                                                        <label for="txtSearchDate" class="form-label" for="selectOne"><b>Tarikh Carian &nbsp;&nbsp;&nbsp;: {{ Carbon\Carbon::now()->format('d/m/Y') }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ Carbon\Carbon::now()->format('h:i:s A') }}</b></label><br/> 
                                                                    <label for="txtAgency" class="form-label" for="selectOne"><b>Agensi &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        : JABATAN PERIKANAN MALAYSIA</b></label><br/>
                                                </div>
                                            </div>

                                        @elseif($data->getReplyIndicator() == '1' || $data->getReplyIndicator() == '2')

                                            <div id="divJPN" class="col-md-6 jpn-bg" style="margin-top:-150px;">
                                                <div class="mb-6">
                                                    <label for="txtName" class="form-label" for="selectOne"><b>Nama : {{ $data->getName() }}</b></label><br/>
                            <label for="txtICNo" class="form-label" for="selectOne"><b>No Kad Pengenalan : {{ $data->getICNumber() }}</b></label><br/> 

                            @if($data->getGender() == 'L')  
                                                    <label for="txtGender" class="form-label" for="selectOne"><b>Jantina : LELAKI</b></label><br/>
                            @elseif($data->getGender() == 'P')
                                <label for="txtGender" class="form-label" for="selectOne"><b>Jantina : PEREMPUAN</b></label><br/>
                            @elseif($data->getGender() == 'R')
                                <label for="txtGender" class="form-label" for="selectOne"><b>Jantina : RAGU</b></label><br/>
                            @else
                                <label for="txtGender" class="form-label" for="selectOne"><b>Jantina : TIADA MAKLUMAT</b></label><br/>
                            @endif					

                            <label for="txtAddress" class="form-label" for="selectOne"><b>Alamat :  
				
                            @if(!empty($data->getPermanentAddress1()))
                                {{ strtoupper($data->getPermanentAddress1()) }},
                            @endif

                            @if(!empty($data->getPermanentAddress2()))
                                {{ strtoupper($data->getPermanentAddress2()) }},
                            @endif

                            @if(!empty($data->getPermanentAddress3()))
                                {{ strtoupper($data->getPermanentAddress3()) }},
                            @endif

                            @if(!empty($data->getPermanentAddressPostcode()))
                                {{ strtoupper($data->getPermanentAddressPostcode()) }},
                            @endif

                            @if(!empty($data->getPermanentAddressCityDesc()))
                                {{ strtoupper($data->getPermanentAddressCityDesc()) }},
                            @endif

						    @php

                                $negeri = '';

                                if( $data->getPermanentAddressStateCode() == '01' || 
                                   	$data->getPermanentAddressStateCode() == '21' ||
                                    $data->getPermanentAddressStateCode() == '22' ||
                                    $data->getPermanentAddressStateCode() == '23' ||
                                    $data->getPermanentAddressStateCode() == '24' ){

                                    	$negeri = 'JOHOR';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '02' || 
                                    $data->getPermanentAddressStateCode() == '25' ||
                                    $data->getPermanentAddressStateCode() == '26' ||
                                    $data->getPermanentAddressStateCode() == '27' ){

                                    $negeri = 'KEDAH';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '03' || 
                                    $data->getPermanentAddressStateCode() == '28' ||
                                    $data->getPermanentAddressStateCode() == '29' ){

                                    $negeri = 'KELANTAN';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '04' || 
                                    $data->getPermanentAddressStateCode() == '30' ){

                                    $negeri = 'MELAKA';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '05' || 
                                    $data->getPermanentAddressStateCode() == '31' ||
                                    $data->getPermanentAddressStateCode() == '59' ){

                                    $negeri = 'NEGERI SEMBILAN';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '06' || 
                                    $data->getPermanentAddressStateCode() == '32' ||
                                    $data->getPermanentAddressStateCode() == '33' ){

                                    $negeri = 'PAHANG';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '07' || 
                                    $data->getPermanentAddressStateCode() == '34' ||
                                    $data->getPermanentAddressStateCode() == '35' ){

                                    $negeri = 'PULAU PINANG';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '08' || 
                                    $data->getPermanentAddressStateCode() == '36' ||
                                    $data->getPermanentAddressStateCode() == '37' ||
                                    $data->getPermanentAddressStateCode() == '38' ||
                                    $data->getPermanentAddressStateCode() == '39' ){

                                    $negeri = 'PERAK';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '09' || 
                                    $data->getPermanentAddressStateCode() == '40' ){

                                    $negeri = 'PERLIS';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '10' || 
                                    $data->getPermanentAddressStateCode() == '41' || 
                                    $data->getPermanentAddressStateCode() == '42' || 
                                    $data->getPermanentAddressStateCode() == '43' ||
                                    $data->getPermanentAddressStateCode() == '44' ){

                                    $negeri = 'SELANGOR';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '11' || 
                                    $data->getPermanentAddressStateCode() == '45' ||
                                    $data->getPermanentAddressStateCode() == '46' ){

                                    $negeri = 'TERENGGANU';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '12' || 
                                    $data->getPermanentAddressStateCode() == '47' ||
                                    $data->getPermanentAddressStateCode() == '48' ||
                                    $data->getPermanentAddressStateCode() == '49' ){

                                    $negeri = 'SABAH';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '13' || 
                                    $data->getPermanentAddressStateCode() == '50' ||
                                    $data->getPermanentAddressStateCode() == '51' ||
                                    $data->getPermanentAddressStateCode() == '52' ||
                                    $data->getPermanentAddressStateCode() == '53' ){

                                    $negeri = 'SARAWAK';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '14' || 
                                    $data->getPermanentAddressStateCode() == '54' ||
                                    $data->getPermanentAddressStateCode() == '55' ||
                                    $data->getPermanentAddressStateCode() == '56' ||
                                    $data->getPermanentAddressStateCode() == '57' ){

                                    $negeri = 'WILAYAH PERSEKUTUAN KUALA LUMPUR';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '15' || 
                                    $data->getPermanentAddressStateCode() == '58' ){

                                    $negeri = 'WILAYAH PERSEKUTUAN LABUAN';
                                }
                                elseif( $data->getPermanentAddressStateCode() == '16' ){

                                    $negeri = 'WILAYAH PERSEKUTUAN PUTRAJAYA';
                                }
                                else{

                                    $negeri = $data->getPermanentAddressStateCode();
                                }

                            @endphp
					    {{ strtoupper($negeri) }}</b></label><br/> 


                        @if($data->getResidentialStatus() == 'B' || $data->getResidentialStatus() == 'C')
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : WARGANEGARA</b></label><br/> 
                        @elseif($data->getResidentialStatus() == 'H')
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : PEMASTAUTIN SEMENTARA</b></label><br/>
                        @elseif($data->getResidentialStatus() == 'M' || $data->getResidentialStatus() == 'P')
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : PEMASTAUTIN TETAP</b></label><br/>
                        @elseif($data->getResidentialStatus() == 'Q')
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : BELUM DITENTUKAN</b></label><br/>
                        @elseif($data->getResidentialStatus() == 'X')
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : BUKAN WARGANEGARA</b></label><br/>
                        @else
                            <label for="txtWarganegara" class="form-label" for="selectOne"><b>Taraf Penduduk : TIADA MAKLUMAT</b></label><br/>
                        @endif   

                        @if($data->getRecordStatus() == 'A' || $data->getRecordStatus() == 'F' || $data->getRecordStatus() == '1' || $data->getRecordStatus() == '5')
                            <label for="txtStatus" class="form-label" for="selectOne"><b>Status Rekod : HIDUP</b></label><br/> 
                        @elseif($data->getRecordStatus() == 'B' || $data->getRecordStatus() == 'H' || $data->getRecordStatus() == '2')
                            <label for="txtStatus" class="form-label" for="selectOne"><b>Status Rekod : MENINGGAL DUNIA</b></label><br/>
                        @else
                            <label for="txtStatus" class="form-label" for="selectOne"><b>Status Rekod : TIADA MAKLUMAT</b></label><br/>
                        @endif

                        @if(!empty($data->getMessage()))
                            <label for="txtMsg" class="form-label" for="selectOne"><b style="color:red;">Mesej : {{ $data->getMessage() }}</b></label><br/>
                        @endif

					    <br/><br/>
				    	<label for="txtSearchByName" class="form-label" for="selectOne"><b>Carian Oleh &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ strtoupper(Auth::user()->name) }}</b></label><br/> 
				    	<label for="txtSearchByUsername" class="form-label" for="selectOne"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;( {{ strtoupper(Auth::user()->username) }} )</b></label><br/>
				    	<label for="txtSearchDate" class="form-label" for="selectOne"><b>Tarikh Carian &nbsp;&nbsp;&nbsp;: {{ Carbon\Carbon::now()->format('d/m/Y') }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ Carbon\Carbon::now()->format('h:i:s A') }}</b></label><br/> 
                      		    	<label for="txtAgency" class="form-label" for="selectOne"><b>Agensi &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    : JABATAN PERIKANAN MALAYSIA</b></label><br/>                            
                                                </div>

                                            </div>
                                            

                                        @endif                                       

                                    @endif

                                </div>
                            </div>
                        </div>

                        <h6 class="section-title" style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;  margin-top: 2%;">Pengesahan Profil Pengguna</h6>
                            <form action="{{ route('profile.submitVerification', $profile->id) }}" method="POST">
                                @csrf
                                    <div>
                                        <h5>Segala maklumat tentang pengguna ini adalah :</h5>

                                        <div class="form-group">
                                        @if(!empty($data))
                                            @if($data->getReplyIndicator() == '0')
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="1" required disabled> Sah
                                                </label><br>
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="0" required checked disabled> Tidak Sah
                                                </label>
                                            @else
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="1" required> Sah
                                                </label><br>
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="0" required> Tidak Sah
                                                </label>
                                            @endif
                                        @else
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="1" required> Sah
                                                </label><br>
                                                <label style="font-weight: 400;">
                                                    <input type="radio" name="verify_status" value="0" required> Tidak Sah
                                                </label>
                                        @endif
                                        </div>

                                        <div class="form-group mt-3">
                                            <label for="ulasan">Ulasan</label>
                                            <textarea name="ulasan" class="form-control" rows="3" required></textarea>
                                        </div>


                                        <div class="form-group">
                                            <div class="profile-info w-100" style="margin-bottom: -30px;">
                                                <ul class="list-group list-group-unbordered mb-3 w-100" style="margin-top: 20px;">
                                                    <li class="list-group-item w-100 d-flex justify-content-center align-items-center" style="border-bottom: none;">
                                                        <div style="display: flex; gap: 10px;">
                                                            <!--<button type="button" class="btn btn-light" id="back-to-overview">
                                                                <span>Kembali</span>
                                                            </button>-->
                                                            <a class="btn btn-light" href="{{ route('profile.showVerification', $profile) }}">
                                                                Kembali
                                                            </a>
                                                            @if($is_check == 'Y')
                                                                <button type="submit" class="btn btn-success scalable save" name="submit" id="submit" onclick="alert('Hantar pengesahan profil ?');">
                                                                    <span>Hantar</span>
                                                                </button>
                                                            @else
                                                                <button type="submit" class="btn btn-success scalable save" name="submit" id="submit" onclick="alert('Hantar pengesahan profil ?');" disabled>
                                                                    <span>Hantar</span>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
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

    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $("#documentModal").draggable({
        handle: ".modal-header"
    });
});
</script>
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        //Display success message
        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }


</script>   
<script>
    function redirectToPage(url) {
        window.location.href = url; // Redirect to the specified URL
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('salinan_ic');
        const label = input?.nextElementSibling;

        if (input && label) {
            input.addEventListener('change', function (e) {
                const fileName = input.files[0] ? input.files[0].name : "No File Chosen";
                label.textContent = fileName;
            });
        }
    });
</script>



<script>
function showProcessingIndicator() {
    const processingDiv = document.getElementById('process-img');
    processingDiv.classList.remove('hidden'); // Show spinner
}

function hideProcessingIndicator() {
    const processingDiv = document.getElementById('process-img');
    processingDiv.classList.add('hidden'); // Hide spinner
}

</script>
<script>
document.querySelector('.custom-file-input').addEventListener('change', function (e) {
    let fileName = e.target.files[0].name; // Get the selected file name
    e.target.nextElementSibling.innerText = fileName; // Update the label text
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
        let tab = new bootstrap.Tab(document.getElementById('overview-tab'));
        tab.show();
    });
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
        document.addEventListener('DOMContentLoaded', function () {
            const viewDocBtn = document.querySelector('.view-doc-btn');
            const nextBtn = document.getElementById('go-to-verification');
            const verificationTab = document.getElementById('verification-tab');

            viewDocBtn.addEventListener('click', function () {
                // Enable the next button
                nextBtn.disabled = false;

                // Remove 'disabled' class from the tab
                verificationTab.classList.remove('disabled');

                // Optionally scroll to the newly enabled button or tab
                // nextBtn.scrollIntoView({ behavior: 'smooth' });
            });

            // Prevent clicking tab if still disabled
            verificationTab.addEventListener('click', function (e) {
                if (verificationTab.classList.contains('disabled')) {
                    e.preventDefault();
                    alert('Sila rujuk salinan kad pengenalan pengguna terlebih dahulu sebelum membuat pengesahan profil');
                }
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

@endpush
