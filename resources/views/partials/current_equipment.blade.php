{{-- Reusable: Peralatan Menangkap Ikan Semasa --}}
<section>
  <div class="mb-3">
    <h5>Peralatan Menangkap Ikan Semasa</h5>
    <small class="text-muted">
      Bahagian ini memaparkan senarai peralatan menangkap ikan yang digunakan oleh pemohon seperti yang dinyatakan dalam permohonan semasa.
    </small>
    <hr>
  </div>

  @if (!empty($latestEquipmentGroup) && $latestEquipmentGroup->isNotEmpty())
    <div class="table-responsive mb-4">
      <table class="table table-borderless mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th style="width: 5%;">Bil.</th>
            <th>Nama Peralatan</th>
            <th>Jenis</th>
            <th style="width: 15%;">Kuantiti</th>
            <th style="width: 15%;">Paparan</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($latestEquipmentGroup as $index => $equipment)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $equipment->name ?? '-' }}</td>
              <td>{{ $equipment->type ?? '-' }}</td>
              <td>{{ $equipment->quantity ?? 1 }}</td>
              <td>
                @if (!empty($equipment->file_path))
                  <a href="#"
                     class="btn btn-primary btn-sm"
                     onclick="window.open('{{ route($equipmentRoute ?? 'default.route.name', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                    <i class="fa fa-search"></i>
                  </a>
                @else
                  <span class="text-muted">TIADA FAIL</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <p class="text-muted">Tiada peralatan digunakan buat masa ini.</p>
  @endif
</section>
