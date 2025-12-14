<!-- Maklumat Dokumen -->
<div class="row">
    <h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
    <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
    <hr>

    <div class="rounded border p-1">
        <div class="col-12 table-responsive p-0">
            <table class="table-borderless table">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">Jenis Dokumen</th>
                        <th scope="col">Nama Fail</th>
                        <th scope="col">Tarikh Muat Naik</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($docs as $doc)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{strtoupper($doc->description)}}</td>
                            <td>{{$doc->file_name}}</td>
                            <td>{{optional($doc->created_at)->format('d/m/Y h:i:s A')}}</td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="window.open('{{ route('basetransferhelper.previewDoc', $doc->id) }}',
                                    'documentPreview',
                                    'width=1000,height=800,scrollbars=yes,resizable=yes'); return false;">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a class="btn btn-success btn-sm" href="{{ route('basetransferhelper.previewDoc', $doc->id) }}" download>
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                        </tr>
                        
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">-Tiada Vesel-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
