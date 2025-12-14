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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Pengesahan Profil</h3>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card card-primary mb-4">
                            <div class="card-header">
				<h6 style="color: white; font-size: 0.9rem;"> SENARAI PENGESAHAN PROFIL (PEMOHON LESEN)</h6>
                            </div>
                            <div class="card-body">

				<br/>
				<form method="GET" action="{{ route('profile.verifyProfiles') }}">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 align-items-center">
                                        <div class="mb-6">
                                            <label for="txtName" class="form-label" for="selectOne">Nama : </label>
                                            <input type="text" id="txtName" name="txtName" value="{{ $filterName }}" class="form-control" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 align-items-center">
                                        <div class="mb-6">
                                            <label for="txtICNo" class="form-label" for="selectOne">No Kad Pengenalan : </label>
                                            <input type="text" id="txtICNo" name="txtICNo" value="{{ $filterICNo }}" class="form-control" />
                                        </div>                             
                                    </div>

                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
                                    </div>
                                </div>
                                </form>
				<br/><br/>


                                <div class="table-responsive table-card">
                                    <table class="table text-nowrap mb-0 table-centered table-hover">
				    <thead class="table-light">
                                            <tr>
                                                        <th style="width: 2%;">Bil</th>
                                                        <th style="width: 15%;">Jenis Pemohon</th>
                                                        <th>Nama</th>
                                                        <th>No Kad Pengenalan</th>
                                                        <th>Negeri</th>
                                                        <th>Daerah</th>
                                                        <th>Tarikh & Masa Kemaskini</th>
                                                        <th>Status</th>
                                                        <th style="text-align: center;">Tindakan</th>
                                            </tr>
                                        </thead>

					<tbody>
                                                    @if (!$profiles->isEmpty())
                                                    @php $i = 1; @endphp
                                                        @foreach($profiles as $profile)
                                                            <tr>
                                                                <td>{{ $i++ }}</td>
                                                                <td>{{ $profile->role_name }}</td>
                                                                <td>{{ $profile->name }}</td>
                                                                <td>{{ $profile->icno }}</td>
                                                                <td>{{ strtoupper($profile->negeri?->name_ms ?? '-') }}</td>
                                                                <td>{{ strtoupper($profile->daerah?->name_ms ?? '-') }}</td>
                                                                <td>{{ $profile->updated_at->format('d/m/Y h:i A') }}</td>
                                                                
                                                                <td>
                                                                    @if (is_null($profile->verify_status))
                                                                        <span class="badge bg-warning">Menunggu Pengesahan</span>
                                                                    @elseif ($profile->verify_status == 1)
                                                                        <span class="badge bg-success">Profil Disahkan</span>
                                                                    @elseif ($profile->verify_status == 0)
                                                                        <span class="badge bg-danger">Profil Tidak Disahkan</span>
                                                                    @endif

                                                                </td>
                                                                
                                                                <td class="text-center">
                                                                    <a href="{{ route('profile.showVerification', $profile->id) }}" class="btn btn-link p-0" style="color: #28a745;">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="6" class="text-center">No profiles found to verify.</td>
                                                        </tr>
                                                    @endif
                                                </tbody>

                                    </table>
                                </div>
                            </div>

			   <div
                                class="card-footer d-md-flex justify-content-between align-items-center">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        {!! $profiles->appends(Request::except('page'))->render() !!}
                                    </div>
                                </div>
                                @if (!$profiles->isEmpty())
                                    <div class="col-md-4">
                                        <span class="float-md-right">
                                            {{ __('app.table_info', [ 'first' => $profiles->firstItem(), 'last' => $profiles->lastItem(), 'total' => $profiles->total() ]) }}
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

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

</script>   
@endpush
