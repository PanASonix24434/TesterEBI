<div class="tab-pane fade {{isset($active) && $active  ? 'show active' : ''}}" id="laporansampel" role="tabpanel" aria-labelledby="laporan-tab">
    <div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Laporan Pensampelan Benih Kerang / Kerang Dewasa Semulajadi</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        {{-- Supporting Document Viewer --}}
        @if(!empty($form->supporting_doc))
        <div class="row mb-3">
            <div class="col-12">
                <label class="form-label">Dokumen Sokongan:</label>
                <a href="{{ asset($form->supporting_doc) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    Lihat Dokumen Sokongan
                </a>
            </div>
        </div>
        @endif

        <div class="row align-items-center">
            <div class="col">
                <label class="form-label mb-0">Jadual Pensampelan</label>
            </div>
        </div>
        <br>
        <form id="laporansampelform">
            <div class="table-responsive">
                <table id="samplingTable" class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th> No </th>
                            <th rowspan="2">Saiz (mm) <br> (X)</th>
                            <th rowspan="2">Bilangan/Kekerapan <br> (F)</th>
                            <th>Bilangan/Kekerapan x Saiz <br> (F x X = FX)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_f = 0;
                            $total_fx = 0;
                        @endphp
                        @foreach ($form->reports as $index => $report)
                            @php
                                $fx = $report->size * $report->frequency;
                                $total_f += $report->frequency;
                                $total_fx += $fx;
                            @endphp
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$report->size}}</td>
                                <td>{{$report->frequency}}</td>
                                <td>{{$fx}}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2">Jumlah</td>
                            <td>{{ $total_f }}</td>
                            <td>{{ $total_fx }}</td>
                        </tr>
                        <tr>
                            <td colspan="2">Purata FX</td>
                            <td colspan="2">
                                {{ $total_f > 0 ? number_format($total_fx / $total_f, 2) : '0.00' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>

        <hr>                  
    </div>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-secondary btn-sm" onclick="nextTab('project-tab')"> 
            <i class="fas fa-arrow-left"></i> Kembali
        </button>

        {!! $save ?? '' !!}

        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
    </div>
</div>
