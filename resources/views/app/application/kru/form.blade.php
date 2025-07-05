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
                <div class="col-md-8">
                    <!-- Page header -->
                    <div class="mb-8">
                        <h3 class="mb-0">Permohonan Kad Pendaftaran Nelayan ( Tempatan / Pemastautin Tetap )</h3>
                    </div>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="custom-content-form-tab" data-toggle="pill" href="#custom-content-form" role="tab" aria-controls="custom-content-form" aria-selected="true">Maklumat Permohonan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-document-tab" href="#" role="tab" aria-controls="custom-content-document" aria-selected="false">Maklumat Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-declaration-tab" href="#" role="tab" aria-controls="custom-content-declaration" aria-selected="false">Perakuan</a>
                </li>
            </ul>
            <br />
            <div>
                <form method="POST" enctype="multipart/form-data" action="{{ route('application.storekru') }}">
                    @csrf
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
								<h4 class="mb-0" style="color:white;">Jenis Permohonan </h4>
                            </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <!-- Jenis Permohonan -->
                                            <div class="form-group">
                                                <label for="selAppType">Jenis Permohonan : <span style="color:red;">*</span></label>
                                                <select class="form-control select2" id="selAppType" name="selAppType" onchange="selAppTypeFunction()" required autocomplete="off">
                                                    <option value="">-- Sila Pilih --</option>
                                                    <option value="1">BARU</option>
                                                    <option value="2">GANTI KRU</option>	
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                        </div>

                                    </div>
                                </div>
                        </div>
                    </div>
                </div>

                <!-- row -->
                <div id="divRowBaru" class="row" style="visibility:hidden;">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
								<h4 class="mb-0" style="color:white;">Maklumat Permohonan </h4>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <!-- Jawatan -->
                                        <div class="form-group">
                                            <label for="selPositionBaru">Jawatan : <span style="color:red;">*</span></label>
                                            <select class="form-control select2" id="selPositionBaru" name="selPositionBaru" onchange="selJawatanBaruFunction()" autocomplete="off">
                                                <option value="">-- Sila Pilih --</option>
                                                @foreach($kru_jawatan as $kj)
                                                    <option value="{{$kj->id}}">{{ $kj->name_ms }}</option>                                               
                                                @endforeach		
                                            </select>
                                        </div>
                                        <!-- Warganegara -->
                                        <div class="form-group">
                                            <label for="selWarganegaraBaru">Jenis Warganegara : <span style="color:red;">*</span></label>
                                            <select class="form-control select2" id="selWarganegaraBaru" name="selWarganegaraBaru" autocomplete="off">
                                                <option value="">-- Sila Pilih --</option>
                                                <option value="1">WARGANEGARA</option>
                                                <option value="2">PEMASTAUTIN TETAP</option>	
                                            </select>
                                        </div>
                                        <!-- Vesel -->
                                        <div id="divVesselBaru" class="form-group" style="visibility:hidden;">
                                            <label for="selVesselBaru">Vesel : <span style="color:red;">*</span></label>
                                            <select class="form-control select2" id="selVesselBaru" name="selVesselBaru" autocomplete="off">
                                                <option value="">-- Sila Pilih --</option>
                                                <option value="SLS1234">SLS1234</option>
                                                <option value="SLS4023">SLS4023</option>	
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <!-- Nama -->
                                        <div id="divName1" class="mb-3" style="display:none;">
                                            <label for="txtName1" class="form-label">Nama Penuh <span style="color:red;">( Seperti dalam Kad Pengenalan )</span> : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtName1" name="txtName1" value="{{ strtoupper(Auth::user()->name) }}" class="form-control" readonly />
                                        </div>
                                        <div id="divName2" class="mb-3" style="display:none;">
                                            <label for="txtName2" class="form-label">Nama Penuh <span style="color:red;">( Seperti dalam Kad Pengenalan )</span> : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtName2" name="txtName2" class="form-control" />
                                        </div>
                                        <!-- No KP -->
                                        <div id="divICNo1" class="mb-3" style="display:none;">
                                            <label for="txtICNo1" class="form-label">No. Kad Pengenalan : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtICNo1" name="txtICNo1" value="{{ strtoupper(Auth::user()->username) }}" class="form-control" readonly />
                                        </div>
                                        <div id="divICNo2" class="mb-3" style="display:none;">
                                            <label for="txtICNo2" class="form-label">No. Kad Pengenalan : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtICNo2" name="txtICNo2" class="form-control" />
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label">Alamat : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtAddress1Baru" name="txtAddress1Baru" class="form-control" required />
                                            <input type="text" id="txtAddress2Baru" name="txtAddress2Baru" class="form-control" />
                                            <input type="text" id="txtAddress3Baru" name="txtAddress3Baru" class="form-control" />
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label for="txtPostcodeBaru" class="form-label">Poskod : <span style="color:red;">*</span></label>
                                            <input type="number" id="txtPostcodeBaru" name="txtPostcodeBaru" class="form-control" maxlength="5" minlength="5" />
                                        </div>
                                        <div class="mb-3">
                                            <label for="txtCityBaru" class="form-label">Bandar : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtCityBaru" name="txtCityBaru" class="form-control" />
                                        </div>
                                        <div class="mb-3">
                                            <label for="selStateBaru" class="form-label">Negeri : <span style="color:red;">*</span></label>
                                            <select class="form-control select2" id="selStateBaru" name="selStateBaru" autocomplete="off">
                                                <option value="">-- Sila Pilih --</option>
                                                @foreach($states as $st1)
                                                    <option value="{{$st1->id}}">{{ strtoupper($st1->name_ms) }}</option>                           
                                                @endforeach		
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label">No. Telefon Bimbit : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtMobileNoBaru" name="txtMobileNoBaru" class="form-control" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Emel : <span style="color:red;">*</span></label>
                                            <input type="text" id="txtEmailBaru" name="txtEmailBaru" class="form-control" />
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label">No. Telefon Rumah : </label>
                                            <input type="text" id="txtPhoneNoBaru" name="txtPhoneNoBaru" class="form-control" />
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <br />
                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                        <a href="{{ route('application.form') }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                        <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Permohonan Kad Pendaftaran Nelayan ?</span>').text())">
                                            <i class="fas fa-save"></i> {{ __('app.save') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
            </div>

        </div>
        </div>
    </div>

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        $(document).ready(function () {  

            //No Kad Pengenalan - Validation
            $('#txtPostcodeBaru').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 5)    
                    return false;                        
            }); 

            //No Telefon Bimbit - Validation
            $('#txtMobileNo').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 10)    
                    return false;                        
            }); 

            //No Telefon Pejabat - Validation
            $('#txtOfficePhoneNo').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 10)    
                    return false;                        
            }); 

        });

        function selAppTypeFunction() {
            var appTypeValue = document.getElementById("selAppType").value;

            if(appTypeValue == '1'){
                document.getElementById("divRowBaru").style.visibility = "visible";
                //$("#divRowBaru").show();
                //$("#divRowGanti").hide();
            }
            else{
                document.getElementById("divRowBaru").style.visibility = "hidden";
                // $("#divRowBaru").hide();
                // $("#divRowGanti").show();
            }
        }

        function selJawatanBaruFunction() {
            var e1 = document.getElementById("selPositionBaru");
            var eText1 = e1.options[e1.selectedIndex].text;

            if(eText1 == 'PEMILIK VESEL'){
                $("#divName1").show();
                $("#divICNo1").show();
                $("#divName2").hide();
                $("#divICNo2").hide();
                document.getElementById("divVesselBaru").style.visibility = "hidden";
                
            }
            else{
                $("#divName1").hide();
                $("#divICNo1").hide();
                $("#divName2").show();
                $("#divICNo2").show();
                document.getElementById("divVesselBaru").style.visibility = "visible";
                
            }
        }

</script>   
@endpush
