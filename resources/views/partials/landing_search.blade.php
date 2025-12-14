{{-- resources/views/partials/landing_search.blade.php --}}
<section>
  <form id="landingSearchForm" method="POST">
    @csrf
    <input type="hidden" id="landingUserId" name="landingUserId" value="{{ $userId ?? '' }}">
    <input type="hidden" id="landingYearSearch" name="landingYearSearch" value="">

    <div class="row align-items-end">
      <div class="col-md-8">
        <label class="col-form-label" for="landingMonthSearch">Pendaratan :</label>
        <select class="form-select" id="landingMonthSearch" name="landingMonthSearch" autocomplete="off" required>
          <option value="">{{ __('app.please_select') }}</option>
          @foreach ($landings ?? [] as $landing)
            <option value="{{ $landing->month }}" data-year="{{ $landing->year }}">
              {{ $landing->year }} / {{ (int) $landing->month }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <button type="submit" id="btnlandingsearch" class="btn btn-primary w-100">
          <i class="fas fa-search"></i> Cari
        </button>
      </div>
    </div>
  </form>

  <!-- Warning for no data -->
  <div id="landingNoData" class="alert alert-warning d-none mt-3">
    Tiada rekod pendaratan ditemui untuk pilihan ini.
  </div>

  <!-- Search results -->
  <div id="landingSummary" class="d-none mt-3">
    <hr>
    <div class="row">
      <div class="col-md-3">
        <label class="form-label">Tahun</label>
        <input type="text" class="form-control" id="searchedYear" disabled>
      </div>
      <div class="col-md-3">
        <label class="form-label">Bulan</label>
        <input type="text" class="form-control" id="searchedMonth" disabled>
      </div>
      <div class="col-md-3">
        <label class="form-label">Hari Beroperasi</label>
        <input type="text" class="form-control" id="searchedOperatedDays" disabled>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah Pendaratan (KG)</label>
        <input type="text" class="form-control" id="searchedTotalLanding" disabled>
      </div>
    </div>
    <div id="searchedSpeciesList" class="mt-3"></div>
  </div>
</section>

@once
  @push('scripts')
    <script>
      $(function() {
        $('#landingMonthSearch').on('change', function() {
          const year = $(this).find(':selected').data('year') || '';
          $('#landingYearSearch').val(year);
          $('#landingSummary, #landingNoData').addClass('d-none');
          $('#searchedSpeciesList').empty();
        });

        $('#landingSearchForm').on('submit', function(e) {
          e.preventDefault();
          const form = $(this);

          $.ajax({
            url: '{{ $route ?? route('subsistenceallowancehelper.getLandingSummary') }}',
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
              const hasData = response && response.data && response.data.length > 0;

              if (!hasData) {
                $('#landingSummary').addClass('d-none');
                $('#landingNoData').removeClass('d-none').text('Tiada rekod pendaratan ditemui untuk pilihan ini.');
                return;
              }

              $('#searchedYear').val(response.year || '');
              $('#searchedMonth').val(response.month || '');
              $('#searchedOperatedDays').val(response.operatedDays || '');
              $('#searchedTotalLanding').val(response.totalLanding || '');

              const $list = $('#searchedSpeciesList').empty();
              $.each(response.data, function(i, block) {
                let html = `
                  <div class="row">
                    <div class="col-md-12">
                      <label class="col-form-label">
                        Senarai Spesies: <span class="text-uppercase">${block.location || '-'}, ${block.district || '-'}</span>
                      </label>
                    </div>
                    <div class="col-md-12 table-responsive">
                      <table class="table">
                        <thead class="table-light">
                          <tr>
                            <th>Spesies</th>
                            <th>Jumlah Berat (KG)</th>
                            <th>Jumlah Harga (RM)</th>
                          </tr>
                        </thead>
                        <tbody>`;

                if (block.species && block.species.length) {
                  $.each(block.species, function(j, s) {
                    html += `
                      <tr>
                        <td>${s.speciesName ?? '-'}</td>
                        <td>${s.totalWeight ?? '-'}</td>
                        <td>${s.totalPrice ?? '-'}</td>
                      </tr>`;
                  });
                } else {
                  html += `<tr><td colspan="3" class="text-center">Tiada spesies direkodkan</td></tr>`;
                }

                html += `
                        </tbody>
                      </table>
                    </div>
                  </div>`;
                $list.append(html);
              });

              $('#landingNoData').addClass('d-none');
              $('#landingSummary').removeClass('d-none');
            },
            error: function() {
              $('#landingSummary').addClass('d-none');
              $('#landingNoData').removeClass('d-none').text('Ralat berlaku. Sila cuba lagi.');
            }
          });
        });
      });
    </script>
  @endpush
@endonce
