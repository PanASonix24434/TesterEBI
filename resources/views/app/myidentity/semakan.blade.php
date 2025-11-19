@extends('layouts.app')

@push('styles')
    <style type="text/css">
      textarea { text-transform: uppercase; }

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
                <div class="col-md-9">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan MyIdentity</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                        </nav>
                    </div>
                </div>
            </div>
            <div>
                
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                      <!-- Card -->
                      <div class="card mb-10 row">
			<div class="card-body row">

			    <form method="POST" action="{{ route('semakan-myidentity.myidentity.search') }}">
				@csrf

                                <div class="row">
                                    <div class="col-lg-6 col-md-6 align-items-center">
                                        <div class="mb-6">
                                            <label for="ic_no" class="form-label" for="selectOne">No Kad Pengenalan : </label>
                                            <input type="text" id="ic_no" name="ic_no" value="{{ $ic_no }}" class="form-control" />
                                        </div>                             
                                    </div>

                                    <div class="col-lg-6 col-md-6" style="margin-top:10px;">
                                        <br/>
					<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
                                    </div>
                                </div>
                            </form>			
			    <br/>

			@if(isset($data))
			    
			    @if($status == 'error')

			    @elseif($data->getReplyIndicator() == '0')

				<div class="alert alert-danger d-flex align-items-center alert-dismissible" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </svg>
                                        <div>
					    Perhatian : <br/>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>

				<div id="divJPN" class="col-md-6 jpn-bg">
			            <div class="mb-6">
					<br/>
					<label for="txtICNo" class="form-label" for="selectOne"><b>No Kad Pengenalan : {{ $data->getICNumber() }}</b></label><br/>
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

				@if(!empty($data->getMessage()))
				    <div class="alert alert-danger d-flex align-items-center alert-dismissible" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </svg>
                                        <div>
					    Mesej : <br/>
                                            <b style="color:red;">{{ $data->getMessage() }}</b>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
				@else
				    <!-- Success alert -->
                                	    <div class="alert alert-success d-flex align-items-center alert-dismissible" role="alert">
                                    	    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16">
                                    	    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                            </svg>
                                    	<div>
					    Maklumat Individu : <br/>
                                            <b>{{ $data->getMessage() }}</b>
                                    	</div>
                                    	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                	    </div>
				@endif

			        <div id="divJPN" class="col-md-6 jpn-bg">

                                    <br/>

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
                </div>
                
            </div>
        </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script type="text/javascript"> 

    bsCustomFileInput.init();

    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });

</script>
@endpush
