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
                        <h3 class="mb-0">Tambah Sungai</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="{{ route('master-data.rivers.index') }}">Data Utama</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Tambah Sungai</li>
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
                        <form id="form-river-add" method="POST" action="{{ route('master-data.rivers.store') }}" autocomplete="off">
                            @csrf

                        <!-- Tab content -->
                        <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                          <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                            role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">

                                <!-- Nama Sungai -->
								<div class="mb-3">
									<label for="txtName" class="form-label">Nama Sungai : <span style="color:red;">*</span></label>
									<input type="text" id="txtName" name="txtName" class="form-control" required="Nama Sungai Diperlukan" />
								</div>

                                <!-- Kod Air -->
								<div class="mb-3">
									<label for="water_code" class="form-label">Kod Air : <span style="color:red;">*</span></label>
									<select id="selWaterCode" class="form-control @error('selWaterCode') is-invalid @enderror select2" name="selWaterCode" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                        <option value="BEKAS LOMBONG">BEKAS LOMBONG</option>
                                        <option value="EMPANGAN">EMPANGAN</option>
                                        <option value="LAIN-LAIN">LAIN-LAIN</option>
                                        <option value="SUNGAI">SUNGAI</option>
                                        <option value="TASIK">TASIK</option>
                                            
                                    </select>
								</div>

                                <!-- Negeri -->
								<div class="mb-3">
									<label for="state" class="form-label">Negeri : <span style="color:red;">*</span></label>
									<select id="selState" class="form-control @error('selState') is-invalid @enderror select2" name="selState" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                        @foreach ($states as $item)
                                            <option value="{{ $item->id }}">{{ strtoupper($item->name) }}</option>
                                        @endforeach
                                    </select>
								</div>

                                <!-- Daerah -->
								<div class="mb-3">
									<label for="district" class="form-label">Daerah : <span style="color:red;">*</span></label>
									<select id="selDistrict" class="form-control @error('selDistrict') is-invalid @enderror select2" name="selDistrict" required>
                                        <option value="">{{ __('app.please_select') }}</option>
                                    </select>
								</div>

                          </div>
                        </div>
                        </form>

                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                            <a href="{{ route('master-data.rivers.index') }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <a href="javascript:void(0);" class="btn btn-secondary btn-sm" onclick="event.preventDefault(); document.getElementById('form-river-add').submit();"><i class="fas fa-save"></i> Simpan</a>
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
