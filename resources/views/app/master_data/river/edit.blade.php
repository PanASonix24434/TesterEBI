@extends('layouts.app')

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
                        <h3 class="mb-0">Lihat / Kemaskini Sungai</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="{{ route('master-data.rivers.index') }}">Data Utama</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Lihat Data Utama</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div>
                
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                      <!-- Card -->
                      <div class="card mb-10">
                        <form id="form-river-update" method="POST" action="{{ route('master-data.rivers.update', $id) }}" autocomplete="off">
                            @csrf
                            @method('PUT')

                        <!-- Tab content -->
                        <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                          <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                            role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">

                                <!-- Nama Sungai -->
								<div class="mb-3">
									<label for="txtName" class="form-label">Nama Sungai : <span style="color:red;">*</span></label>
									<input type="text" id="txtName" name="txtName" class="form-control" value="{{ $river->name }}" required="Nama Sungai Diperlukan" />
								</div>

                                <!-- Kod Air -->
								<div class="mb-3">
									<label for="water_code" class="form-label">Kod Air : <span style="color:red;">*</span></label>
									<select id="selWaterCode" class="form-control @error('selWaterCode') is-invalid @enderror select2" name="selWaterCode" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                        <option value="BEKAS LOMBONG"  {{ $river->water_code == "BEKAS LOMBONG" ? 'selected' : '' }}>BEKAS LOMBONG</option>
                                        <option value="EMPANGAN" {{ $river->water_code == "EMPANGAN" ? 'selected' : '' }}>EMPANGAN</option>
                                        <option value="LAIN-LAIN" {{ $river->water_code == "LAIN-LAIN" ? 'selected' : '' }}>LAIN-LAIN</option>
                                        <option value="SUNGAI" {{ $river->water_code == "SUNGAI" ? 'selected' : '' }}>SUNGAI</option>
                                        <option value="TASIK" {{ $river->water_code == "TASIK" ? 'selected' : '' }}>TASIK</option>
                                            
                                    </select>
								</div>

                                <!-- Negeri -->
								<div class="mb-3">
									<label for="state" class="form-label">Negeri : <span style="color:red;">*</span></label>
									<select id="selState" class="form-control @error('selState') is-invalid @enderror select2" name="selState" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                        @foreach ($states as $item)
                                            <option value="{{ $item->id }}" {{ $river->state_id == $item->id ? 'selected' : '' }}>{{ strtoupper($item->name) }}</option>
                                        @endforeach
                                    </select>
								</div>

                                <!-- Daerah -->
								<div class="mb-3">
									<label for="district" class="form-label">Daerah : <span style="color:red;">*</span></label>
									<select id="selDistrict" class="form-control @error('selDistrict') is-invalid @enderror select2" name="selDistrict" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                        @foreach ($districts as $item)
                                            <option value="{{ $item->id }}" {{ $river->district_id == $item->id ? 'selected' : '' }}>{{ strtoupper($item->name) }}</option>
                                        @endforeach
                                    </select>
								</div>

                                <!-- Status Aktif -->
                                <div class="mb-3">
                                    <label for="active" class="form-check-label">
                                        <b>Aktif : <span style="color:red;">*</span></b>
                                    </label>
                                    @if ($river->status == 1)
                                        <input style="margin-left:20px;" id="chkStatus" name="chkStatus" value="true" class="form-check-input" type="checkbox" checked>
                                    @else
                                        <input style="margin-left:20px;" id="chkStatus" name="chkStatus" value="true" class="form-check-input" type="checkbox">
                                    @endif
                                                                       
                                </div>

                          </div>
                        </div>
                        </form>

                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                            <a href="{{ route('master-data.rivers.index') }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <a href="javascript:void(0);" class="btn btn-secondary btn-sm" onclick="event.preventDefault(); document.getElementById('form-river-update').submit();"><i class="fas fa-save"></i> Simpan</a>
                        </div><br/>

                      </div>
                    </div>
                </div>
                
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

    $(document).ready(function(){
			$(document).on('change', '#selState', function(){
				var state = $('#selState option:selected').val();
				var district = $('#selDistrict');
				district.empty();
				district.append("<option value=''>{{ __('app.please_select')}}</option>");
				
				if(state){
					$.get("{{ url('district') }}/"+state, function(data){
						$.each(data, function(key,value){
							district.append("<option value='"+value.id+"'>"+value.name.toUpperCase()+"</option>");
						});
					});
				}
			});
		});

</script>
@endpush
