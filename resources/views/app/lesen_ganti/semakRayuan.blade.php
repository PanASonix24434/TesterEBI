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
                        <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Semakan Sokongan & Ulasan</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('licenseReplacement.hantarSemakanRayuan', ['id' => $replacement->id]) }}">
                            @csrf
                            <div class="form-row mb-4">
                                <!-- Pemilik Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="pemilikVesel" class="col-sm-3 col-form-label">Pemilik Vesel</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="pemilikVesel" value="{{ $replacement->vessel->owner->name ?? '-' }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- No. Vesel -->
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="noVesel" class="col-sm-2 col-form-label">No. Vesel:</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" name="noVesel" value="{{ $replacement->vessel->vessel_no }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="form-row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group row align-items-center">
                                        <label for="semakan" class="col-sm-3 col-form-label">Semakan</label>
                                        <div class="col-sm-7">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanLengkap" value="lengkap" required>
                                                <label class="form-check-label" for="semakanLengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="semakanTidakLengkap" value="tidak_lengkap">
                                                <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6" id="sokongan-field" style="display: none;">
                                    <div class="form-group row align-items-center">
                                        <label for="sokongan" class="col-sm-2 col-form-label">Sokongan:</label>
                                        <div class="col-sm-5">
                                            <select class="form-control" name="sokongan" id="sokongan" style="width: 100%">
                                                <option value="">Please Choose</option>
                                                <option value="sokong">Sokong</option>
                                                <option value="tidak_sokong">Tidak Sokong</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Jurutera Field - Initially Hidden -->
                            @if($replacement->status == 'kcl_kcld_kct_review' || $replacement->status == 'kcl_kcld_kct_exam_review')
                                <div class="form-row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group row align-items-center">
                                            <label class="col-sm-3 col-form-label">Perlukan Kejuruteraan?</label>
                                            <div class="col-sm-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="memerlukan_kejuruteraan" id="kejuruteraan_ya" value="ya">
                                                    <label class="form-check-label" for="kejuruteraan_ya">Ya</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="memerlukan_kejuruteraan" id="kejuruteraan_tidak" value="tidak">
                                                    <label class="form-check-label" for="kejuruteraan_tidak">Tidak</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="jurutera-field" style="display: none;">
                                        <div class="form-group row align-items-center">
                                            <label for="jurutera" class="col-sm-2 col-form-label">Jurutera:</label>
                                            <div class="col-sm-5">
                                                <select class="form-control" id="jurutera" name="jurutera" style="width: 100%;">
                                                    <option>Please Choose</option>
                                                    <option value="Ahmad Rahman">Ahmad Rahman</option>
                                                    <option value="Siti Aminah">Siti Aminah</option>
                                                    <option value="Mohamed Ali">Mohamed Ali</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group mb-4">
                                <label for="ulasan">Ulasan</label>
                                <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                            </div>

                            <div class="form-group text-center">
                                <a href="#" onclick="window.history.back();" class="btn btn-dark">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Aliran Kerja</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th><b>@sortablelink('name', 'Nama')</b></th>
                                        <th><b>@sortablelink('created_at', 'Tarikh')</b></th>
                                        <th><b>@sortablelink('reviewer_role', 'Jawatan')</b></th>
                                        <th><b>@sortablelink('review_status', 'Status')</b></th>
                                        <th><b>@sortablelink('comment', 'Ulasan')</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($replacement->reviews as $review)
                                    <tr>
                                        <td>{{ $review->reviewer->name }}</td>
                                        <td>{{ $review->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $review->reviewer_role }}</td>
                                        <td>{{ $review->review_status === 'lengkap'
                                                    ? 'Lengkap'
                                                    : 'Tidak Lengkap' }}
                                        </td>
                                        <td>{{ $review->comments }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                      <td colspan="8" class="text-center py-4">
                                          <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                          <p class="text-muted">Tiada aliran kerja dijumpai.</p>
                                      </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

        $(document).ready(function() {
            // Handle semakan radio button change to show/hide sokongan field
            $('input[name="semakan"]').on('change', function() {
                if ($(this).val() === 'lengkap') {
                    $('#sokongan-field').show();
                    $('#sokongan').prop('required', true);
                } else {
                    $('#sokongan-field').hide();
                    $('#sokongan').prop('required', false);
                    $('#sokongan').val(''); // Clear selection when hiding
                }
            });

            // Handle kejuruteraan radio button change
            $('input[name="memerlukan_kejuruteraan"]').on('change', function() {
                if ($(this).val() === 'ya') {
                    $('#jurutera-field').show();
                    $('#jurutera').prop('required', true);
                } else {
                    $('#jurutera-field').hide();
                    $('#jurutera').prop('required', false);
                    $('#jurutera').val(''); // Clear selection when hiding
                }
            });
        });

</script>   
@endpush
