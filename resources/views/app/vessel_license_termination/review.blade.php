@extends('layouts.app')

@section('content')
  <div id="app-content">
    <div class="app-content-area">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">

            <div class="card card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0 text-white">Semakan & Ulasan</h4>
                </div>

              <div class="card-body">
                <div class="mb-3 p-3 rounded bg-dark-50">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <label for="">Nama Pemilik Vesel</label>
                            <input type="text" name="" id="" class="form-control" readonly  value="{{ $pemilikVessel->name }}">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="">No. Kad Pengenalan</label>
                            <input type="text" name="" id="" class="form-control" readonly value="{{ $pemilikVessel->username }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <label for="">Nama Pemohonan</label>
                            <input type="text" name="" id="" class="form-control" readonly value="{{ $termination->creator->name }}" >
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="">No. Rujukan</label>
                            <input type="text" name="" id="" class="form-control" readonly value="{{ $termination->reference_no }}" >
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <label for="">Tarikh Permohonan</label>
                            <input type="text" name="" id="" class="form-control" readonly value="{{ $termination->created_at->format(' d-m-Y') }}">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="">No. Pendaftaran Vesel</label>
                            <input type="text" name="" id="" class="form-control" readonly value="{{ $termination->vessel->vessel_no }}">
                        </div>
                    </div>
                    <div class="mt-5">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" data-bs-target="#nav-one" type="button" role="tab" aria-controls="nav-one" aria-selected="true">Maklumat Permohonan</button>
                                <button class="nav-link" id="nav-two-tab" data-bs-toggle="tab" data-bs-target="#nav-two" type="button" role="tab" aria-controls="nav-two" aria-selected="false">Dokumen Permohonan</button>
                                <button class="nav-link" id="nav-three-tab" data-bs-toggle="tab" data-bs-target="#nav-three" type="button" role="tab" aria-controls="nav-three" aria-selected="false">Rekod Kesalahan</button>
                                <button class="nav-link" id="nav-four-tab" data-bs-toggle="tab" data-bs-target="#nav-four" type="button" role="tab" aria-controls="nav-four" aria-selected="false">Status</button>
                                <button class="nav-link" id="nav-five-tab" data-bs-toggle="tab" data-bs-target="#nav-five" type="button" role="tab" aria-controls="nav-five" aria-selected="false">Tindakan</button>

                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active p-2" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab" tabindex="0">
                                <p class=""><b>Maklumat Permohonan</b></p>

                                 <p class="">Ulasan : {{ $termination->applicant_comment }}</p>
                            </div>
                            <div class="tab-pane fade p-2" id="nav-two" role="tabpanel" aria-labelledby="nav-two-tab" tabindex="0">
                                <p class=""><b>Dokumen Permohonan</b></p>

                                <ul class="mb-4">
                                    @forelse($termination->documents as $doc)
                                        <li>
                                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank">
                                            {{ $doc->original_name ?? basename($doc->file_path) }}
                                        </a>
                                        <small class="text-muted">({{ strtoupper(str_replace('_',' ', $doc->doc_type)) }})</small>
                                        </li>
                                    @empty
                                        <li class="text-muted">Tiada dokumen.</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="tab-pane fade p-2" id="nav-three" role="tabpanel" aria-labelledby="nav-three-tab" tabindex="0">
                                <p class=""><b>Rekod Kesalahan</b></p>

                                <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                    <tr>
                                        <th>Peranan</th>
                                        <th>Semakan</th>
                                        <th>Sokongan</th>
                                        <th>Keputusan</th>
                                        <th>Ulasan</th>
                                        <th>Tarikh</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($termination->reviews as $rev)
                                        <tr>
                                        <td>{{ $rev->reviewer_role }}</td>
                                        <td>{{ $rev->review_status ?? '-' }}</td>
                                        <td>{{ $rev->support_status ?? '-' }}</td>
                                        <td>{{ $rev->decision ?? '-' }}</td>
                                        <td>{{ $rev->comments ?? '-' }}</td>
                                        <td>{{ $rev->created_at?->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                        <td colspan="6" class="text-muted text-center">Tiada rekod semakan.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                                </div>
                            </div>
                            <div class="tab-pane fade p-2" id="nav-four" role="tabpanel" aria-labelledby="nav-four-tab" tabindex="0">
                                <p class="">Status</p>

                                <p class="">{{ $termination->status ? ucfirst($termination->status) : '-' }}</p>

                            </div>
                            <div class="tab-pane fade p-2" id="nav-five" role="tabpanel" aria-labelledby="nav-five-tab" tabindex="0">
                                {{-- ====== FORM REVIEW: Pindahkan form sedia ada ke sini ====== --}}
                                <form method="post" action="{{ route('vessel-license-termination.review.submit', $termination->id) }}">
                                @csrf

                                {{-- Radio "Semakan" (lengkap/tidak_lengkap) --}}
                                @if(!in_array($role ?? '', ['PPN', 'PK(SPT)']))
                                    <div class="mb-3">
                                        <label class="form-label">Semakan</label>
                                        @php $rev = old('review_status', $draftData->review_status ?? ''); @endphp
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="rev_ok" value="lengkap" {{ $rev==='lengkap' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rev_ok">Lengkap</label>
                                        </div>
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="rev_nok" value="tidak_lengkap" {{ $rev==='tidak_lengkap' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rev_nok">Tidak Lengkap</label>
                                        </div>
                                    </div>
                                @endif

                                @if(in_array($role ?? '', ['PPW', 'FA (N)', 'KCSPT(N)', 'PPT', 'KCT']))
                                    <div class="mb-3">
                                        <label class="form-label">Sokongan</label>
                                        @php $sup = old('support_status', $draftData->support_status ?? ''); @endphp
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="support_status" id="sok_ok" value="sokong" {{ $sup==='sokong' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sok_ok">Sokong</label>
                                        </div>
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="support_status" id="sok_nok" value="tidak_sokong" {{ $sup==='tidak_sokong' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sok_nok">Tidak Sokong</label>
                                        </div>
                                    </div>
                                @endif

                                @if(in_array($role ?? '', ['PPN', 'PK(SPT)']))
                                    <div class="mb-3">
                                        <label class="form-label">Keputusan</label>
                                        @php $dec  = old('review_status', $draftData->decision ?? ''); @endphp
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="decision" id="kep_ok" value="lulus" {{ $dec ==='lulus' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kep_ok">Lulus</label>
                                        </div>
                                        <div class="form-check">
                                        <input class="form-check-input" type="radio" name="decision" id="kep_nok" value="tidak_lulus" {{ $dec ==='tidak_lulus' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kep_nok">Tidak Lulus</label>
                                        </div>
                                    </div>
                                @endif

                                {{-- Komen --}}
                                <div class="mb-3">
                                    <label class="form-label">Ulasan</label>
                                    <textarea name="comments" class="form-control" rows="4">{{ old('comments', $draftData->comments ?? '') }}</textarea>
                                </div>

                                {{-- <div class="d-flex gap-3 justify-content-center">
                                    <a href="{{ route('vessel-license-termination.index') }}" class="btn btn-secondary">
                                    Kembali
                                    </a>
                                    <button class="btn btn-light" form="form-vlt-create" name="action" value="draft">
                                    Simpan
                                    </button>
                                    <button class="btn btn-primary text-white" form="form-vlt-create" name="action" value="submitted">
                                    Hantar
                                    </button>
                                </div> --}}

                                {{-- State draft/submit --}}
                                <div class="d-flex gap-3 justify-content-center">
                                    <a href="{{ route('vessel-license-termination.index') }}" class="btn btn-secondary">
                                        Kembali
                                    </a>
                                    <button class="btn btn-light " name="state" value="draft">
                                        Simpan
                                    </button>
                                    <button class="btn btn-primary " name="state" value="submitted">
                                        Hantar
                                    </button>
                                </div>
                                </form>
                                {{-- ====== /FORM REVIEW ====== --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="d-flex flex-wrap gap-3">
                        <div><strong>No. Vesel:</strong> {{ optional($termination->vessel)->vessel_no ?? '-' }}</div>
                        <div><strong>Pemilik:</strong> {{ optional(optional($termination->vessel)->owner)->name ?? '-' }}</div>
                        <div><strong>Jenis Permohonan:</strong> {{ $termination->application_type_label ?? ucfirst($termination->application_type) }}</div>
                        <div>
                        <strong>Status Semasa:</strong>
                        <span class="badge bg-info">{{ $termination->status }}</span>
                        </div>
                    </div> --}}
                </div>

              </div> {{-- /card-body --}}
            </div> {{-- /card --}}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
