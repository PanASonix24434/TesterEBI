<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="laporan_lpi" role="tabpanel" aria-labelledby="laporan_lpi-tab">

    <h5 class="fw-bold mb-0">Rekod Pemeriksaan Vesel</h5>
    <small class="text-muted">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</small>
    <hr>

    <div class="border rounded p-1">
    <table class="table  table-borderless">
    <thead class="table-primary ">
        <tr>
            <th scope="col">Bil.</th>
            <th scope="col">No. Rujukan </th>
            <th scope="col">Tarikh Pemeriksaan</th>
            <th scope="col">Tarikh Sah Pemeriksaan</th>

            <th scope="col">Pegawai Pemeriksa</th>
            <th scope="col">Status</th>
            <th scope="col">Laporan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($inspection as $index => $i)
            @php
                $expiry = $i->created_at->copy()->addMonths(6);
                $now = now();
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ 'ref'. $loop->iteration }}</td>
                <td>{{ $i->created_at->format("d M Y") }}</td>
                <td>{{ $expiry->format("d M Y") }}</td>
                <td>{{ $i->inspection_by->name }}</td>
                <td>
                    @if ($now->between($i->created_at, $expiry))
                        <span class="badge bg-success">Lulus</span>
                    @else
                        <span class="badge bg-danger">Tamat Tempoh</span>
                    @endif
                </td>
                <td>
                    <button class="btn btn-primary btn-sm" onclick="window.open('/inspection/1', '_blank')">
                    <i class="fa fa-search"></i>
                    </button>
                </td>
            </tr>
        @empty
        @endforelse
        
    </tbody>
    </table>
    </div>


    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-info btn-sm" onclick="nextTab('{{$prevtab}}')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
         <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')" > 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>