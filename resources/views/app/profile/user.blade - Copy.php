@extends('layouts.app')
@include('layouts.page_title', ['page_title' => __('module.profile')])

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/MagnificPopup/magnific-popup.css') }}">
    <style type="text/css">
        .processing {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .top-left {
            position: absolute;
            top: -14px;
            left: -3px;
        }
        .top-right {
            position: absolute;
            top: -14px;
            right: -3px;
        }
    </style>
@endpush

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header" style="margin-top:-20px;">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">{{ __('app.user_profile') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Profil Pengguna</h3>
                    <div class="card-tools text-sm">

                    </div>
                </div>
                <div class="card-body">
                   
                    <div class="row mt-2">
                        <div class="col-md-3 col-12">
                            <form id="form-profile-picture-upload" method="POST" action="{{ route('profile.picture.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <div class="col-xxl-8 offset-xxl-4 col-12 text-center">
                                        @if (empty(Auth::user()->profile_picture))
                                            <img class="profile-user-img img-fluid" src="{{ asset('/images/avatar.png') }}" />
                                        @else
                                            <a href="{{ asset('/storage/profile-picture/.original/'.Auth::user()->profile_picture) }}" class="profile-picture">
                                                <img class="profile-user-img img-fluid" src="{{ asset('/storage/profile-picture/'.Auth::user()->profile_picture) }}" />
                                            </a>
                                            <div id="profile-picture-btn-rotate" class="top-left">
                                                <a href="javascript:void(0);" onclick="event.preventDefault(); processAvatar(); document.getElementById('form-profile-picture-rotate').submit();">
                                                    <span class="fa-stack">
                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                        <i class="fas fa-redo fa-stack-1x fa-inverse"></i>
                                                    </span>
                                                </a>
                                            </div>
                                            <div id="profile-picture-btn-delete" class="top-right">
                                                <a href="javascript:void(0);" class="text-danger" onclick="if (confirm($('<span>{{ __('auth.are_you_sure_to_delete_profile_picture') }}</span>').text())) document.getElementById('form-profile-picture-delete').submit();">
                                                    <span class="fa-stack">
                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                        <i class="fas fa-times fa-stack-1x fa-inverse"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        @endif
                                        <div id="process-img" class="processing hidden">
                                            <h3>
                                                <span class="badge badge-light badge-outline">
                                                    <i class="fas fa-spinner fa-spin bigger-120"></i> 
                                                    {{ __('app.processing') }}...
                                                </span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div id="profile-picture-input" class="form-group row">
                                    <div class="col-xxl-8 offset-xxl-4 col-12">
                                        <div class="custom-file">
                                            <input id="profile-picture" type="file" class="custom-file-input" name="profile-picture">
                                            <label for="profile-picture" class="custom-file-label">{{ empty(Auth::user()->profile_picture) ? __('app.upload_photo') : __('app.upload_new_photo') }}</label>
                                        </div>
                                        @error('profile-picture')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </form>
                            <form id="form-profile-picture-rotate" class="hidden" method="POST" action="{{ route('profile.picture.rotate') }}">
                                @csrf
                            </form>
                            @if (strcmp(Auth::user()->profile_picture, 'avatar.png') !== 0)
                                <form id="form-profile-picture-delete" class="hidden" method="POST" action="{{ route('profile.picture.delete') }}">
                                    @method('DELETE')
                                    @csrf
                                </form>
                            @endif
                        </div>
                        <div class="col-xxl-8 col-md-9 col-12">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;"><b>Nama</b></td>
                                            <td style="width: 5%;">:</td>
                                            <td style="width: 80%;"><a class="ml-2">{{ strtoupper(Auth::user()->name) }}</a></td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;"><b>No. Kad Pengenalan</b></td>
                                            <td style="width: 5%;">:</td>
                                            <td style="width: 80%;"><a class="ml-2">{{ strtoupper(Auth::user()->username) }}</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Maklumat Pemohon -->
        
        <div class="col-lg-12">
            
            <div class="card card-primary" style="outline: 2px solid lightgray;">

                <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">Maklumat Pengguna</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-one-company-tab" data-toggle="pill" href="#custom-tabs-one-company" role="tab" aria-controls="custom-tabs-one-company" aria-selected="false">Maklumat Syarikat</a>
                      </li>
                    </ul>
                </div>
          
                <div class="card-body">
                    <div class="tab-content" id="custom-tabs-one-tabContent">
                        <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                            <form method="POST" action="{{ route('profile.userUpdate') }}">
                            @csrf
                            <div class="row">
                                <!-- First Column -->
                                <div class="col-12 col-sm-6">
        
                                    <div class="form-group">
                                        <label for="userType">Kumpulan Pengguna : </label>
                                        <select id="selUserType" name="selUserType" class="form-control select2" required style="width: 80%;">
                                            @foreach($userTypes as $ut)
                                                @if ($ut->code == Auth::user()->user_type)
                                                    <option value="{{$ut->code}}" selected>{{ (App::getLocale() == 'en') ? $ut->name : $ut->name_ms }}</option>
                                                @else
                                                    <option value="{{$ut->code}}">{{ (App::getLocale() == 'en') ? $ut->name : $ut->name_ms }}</option>
                                                @endif                                             
                                            @endforeach
                                        </select>
                                    </div>
        
                                    <div class="form-group">
                                        <label for="email">{{ __('app.email') }} : </label>
                                        <input type="email" name="email" class="form-control" id="email" value="{{ Auth::user()->email }}" required style="width: 80%;">
                                    </div>
                        
                                    <div class="form-group" style="display: flex; align-items: center;">
                                        <label for="bumiputera" style="margin-right: 55px;">{{ __('app.bumiputera') }} : <span style="color: red;">*</span></label>
                                        <div style="display: inline-block; padding-left: 50px;">
                                            
                                            @if (Auth::user()->bumiputera_type == 1)
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-yes" value="1" style="margin-right: 5px;" checked>
                                                <label for="radio-yes" style="margin-right: 30px;">{{ __('app.yes') }}</label>
        
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-no" value="2" style="margin-right: 5px;">
                                                <label for="radio-no">{{ __('app.no') }}</label>
        
                                            @elseif (Auth::user()->bumiputera_type == 2)
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-yes" value="1" style="margin-right: 5px;">
                                                <label for="radio-yes" style="margin-right: 30px;">{{ __('app.yes') }}</label>
        
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-no" value="2" style="margin-right: 5px;" checked>
                                                <label for="radio-no">{{ __('app.no') }}</label>
        
                                            @else
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-yes" value="1" style="margin-right: 5px;">
                                                <label for="radio-yes" style="margin-right: 30px;">{{ __('app.yes') }}</label>
        
                                                <input class="form-check-input" type="radio" name="bumiputera" id="radio-no" value="2" style="margin-right: 5px;">
                                                <label for="radio-no">{{ __('app.no') }}</label>
        
                                            @endif
        
                                            
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="form-group">
                                        <label for="mobilePhone">No. Telefon Bimbit : </label>
                                        <input type="text" name="mobilePhone" class="form-control" id="mobilePhone" value="{{ Auth::user()->mobile_contact_number }}" required style="width: 80%;">
                                    </div>
                        
                                    <div class="form-group">
                                        <label for="phoneNo">No. Telefon Rumah : </label>
                                        <input type="text" name="phoneNo" class="form-control" id="phoneNo" value="{{ Auth::user()->contact_number }}" style="width: 80%;">
                                    </div>
                        
                                    
                                </div>
                        
                                <!-- Second Column -->
                                <div class="col-12 col-sm-6">
                                    
                                    <div class="form-group">
                                        <label for="alamat">Alamat : </label>
                                        <input type="text" name="address1" class="form-control" id="address1" value="{{ Auth::user()->address1 }}" required style="width: 80%;">
                                        <input type="text" name="address2" class="form-control" id="address2" value="{{ Auth::user()->address2 }}" style="width: 80%;">
                                        <input type="text" name="address3" class="form-control" id="address3" value="{{ Auth::user()->address3 }}" style="width: 80%;">
                                    </div>
                        
                                    <div class="form-group">
                                        <label for="postcode">Poskod : </label>
                                        <input type="number" name="postcode" class="form-control" id="postcode" value="{{ Auth::user()->postcode }}" required style="width: 80%;" min="1" max="99999">
                                    </div>
                        
                                    <div class="form-group">
                                        <label for="district">Daerah : </label>
                                        <input type="text" name="district" class="form-control" id="district" value="{{ Auth::user()->district }}" required style="width: 80%;">
                                    </div>
                        
                                    <div class="form-group">
                                        <label for="negeri">Negeri : </label>
                                        <select id="selState" name="selState" class="form-control" required style="width: 80%;">
                                            
                                            <option value="">{{ __('app.please_select')}}</option>
                                            @foreach($states as $st)
        
                                                @if (Auth::user()->state_id == $st->id)
                                                    <option value="{{$st->id}}" selected>{{ (App::getLocale() == 'en') ? strtoupper($st->name) : strtoupper($st->name_ms) }}</option>
                                                @else
                                                    <option value="{{$st->id}}">{{ (App::getLocale() == 'en') ? strtoupper($st->name) : strtoupper($st->name_ms) }}</option>    
                                                @endif
        
                                            @endforeach
        
                                        </select>
                                    </div>
                        
                                </div>
                            </div>
                            
                            <!-- End of row -->
                            <div class="form-group">
                                <div class="profile-info w-100" style="margin-bottom: -30px;">
                                    <ul class="list-group list-group-unbordered mb-3 w-100" style="margin-top: 20px;">
                                        <li class="list-group-item w-100 d-flex justify-content-center align-items-center" style="border-bottom: none;">
                                            <div style="display: flex; gap: 10px;">
                                                <!--<button type="button" class="btn btn-dark" onclick="history.back();">
                                                    <i class="fas fa-arrow-left"></i><span class="hidden-xs"> {{ __('app.back') }}</span>
                                                </button>-->
                                                <button type="submit" class="btn btn-primary" onclick="return confirm($('<span>{{ __('auth.update_profile') }}</span>').text())">
                                                    <i class="fas fa-save"></i> {{ __('app.update') }}
                                                </button>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            </form>

                        </div>
                        <div class="tab-pane fade" id="custom-tabs-one-company" role="tabpanel" aria-labelledby="custom-tabs-one-company-tab">
                           
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card card-outline">
                                        <div class="card-header">
                                            <h3 class="card-title">@yield('page_title')</h3>
                                            <div class="card-tools">
                                                <a href="{{ route('profile.profileCompanyCreate') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i><span class="hidden-xs"> {{ __('app.create') }}</span></a>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">

                                                    <!--<form method="GET" action="{{ route('administration.users.index') }}">
                                                        <div class="input-group mb-3">
                                                            <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="{{ __('app.search') }}..." autocomplete="off">
                                                            <span class="input-group-append">
                                                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                                                            </span>
                                                        </div>
                                                    </form>-->

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-hover table-striped table-sm">
                                                            @if (!$companies->isEmpty())
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:1%;"></th>
                                                                        <th>{{ __('app.company_name') }}</th>
                                                                        <th>{{ __('app.company_reg_no') }}</th>
                                                                        <th>{{ __('app.company_reg_date') }}</th>
                                                                        <th>{{ __('app.state') }}</th>
                                                                        <th>{{ __('app.company_status') }}</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($companies as $a)
                                                                        <tr>
                                                                            <td class="text-nowrap">
                                                                                <a href="{{ route('administration.users.edit', $a->id) }}" class="btn btn-default btn-xs">
                                                                                    <i class="fas fa-search"></i>
                                                                                </a>
                                                                            </td>
                                                                            <td>{{ $a->company_name }}</td>
                                                                            <td>{{ $a->company_reg_no }}</td>
                                                                            <td>{{ $a->company_reg_date }}</td>
                                                                            <td></td>
                                                                            <td>{{ $a->company_status }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            @else
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:1%;"></th>
                                                                        <th>{{ __('app.company_name') }}</th>
                                                                        <th>{{ __('app.company_reg_no') }}</th>
                                                                        <th>{{ __('app.company_reg_date') }}</th>
                                                                        <th>{{ __('app.state') }}</th>
                                                                        <th>{{ __('app.company_status') }}</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr class="text-center">
                                                                        <td colspan="6">{{ __('app.no_record_found') }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="table-responsive">
                                                        {!! $companies->appends(\Request::except('page'))->render() !!}
                                                    </div>
                                                </div>
                                                @if (!$companies->isEmpty())
                                                    <div class="col-md-4">
                                                        <span class="float-md-right">
                                                            {{ __('app.table_info', [ 'first' => $companies->firstItem(), 'last' => $companies->lastItem(), 'total' => $companies->total() ]) }}
                                                        </span>
                                                    </div>
                                                @endif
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
    <script src="{{ asset('plugins/MagnificPopup/jquery.magnific-popup.min.js') }}"></script>
    <script type="text/javascript">
        jQuery(function ($) {
            $('.profile-picture').magnificPopup({
                type: 'image',
                mainClass: 'mfp-with-zoom', // this class is for CSS animation below
        
                zoom: {
                    enabled: true, // By default it's false, so don't forget to enable it
        
                    duration: 300, // duration of the effect, in milliseconds
                    easing: 'ease-in-out', // CSS transition easing function
        
                    // The "opener" function should return the element from which popup will be zoomed in
                    // and to which popup will be scaled down
                    // By defailt it looks for an image tag:
                    opener: function(openerElement) {
                        // openerElement is the element on which popup was initialized, in this case its <a> tag
                        // you don't need to add "opener" option if this code matches your needs, it's defailt one.
                        return openerElement.is('img') ? openerElement : openerElement.find('img');
                    }
                }
            });
        });

        document.getElementById("profile-picture").onchange = function () {
            document.getElementById("form-profile-picture-upload").submit();
            $("#process-img").removeClass('hidden');
            $("#profile-picture-input").addClass('hidden');
            $("#profile-picture-btn-rotate").addClass('hidden');
            $("#profile-picture-btn-delete").addClass('hidden');
        };

        function processAvatar() {
            $("#process-img").removeClass('hidden');
            $("#profile-picture-input").addClass('hidden');
            $("#profile-picture-btn-rotate").addClass('hidden');
            $("#profile-picture-btn-delete").addClass('hidden');
        }
		
		$(document).ready(function () {  
            $('#identification_card_number').keypress(function (e) { 
                var charCode = (e.which) ? e.which : event.keyCode    
                if (String.fromCharCode(charCode).match(/[^0-9]/g))    
                    return false;                        
            });    
        });

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });
    </script>
@endpush