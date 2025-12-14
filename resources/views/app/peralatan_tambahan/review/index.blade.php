@extends('layouts.app')

@section('content')

<div class="page-content">
  <div class="table-container-wrapper">
    <div class="form-card">
      <div class="form-header">
        <h5 class="header-title">
          Senarai Permohonan Peralatan Tambahan 
          @if(isset($roleDisplayName))
            - Semakan {{ $roleDisplayName }}
          @endif
        </h5>
      </div>

      <div class="form-body">
        {{-- Search Bar --}}
        <form method="GET" action="{{ route('peralatan-tambahan.semakan.index') }}" class="mb-3">
          <div class="row g-2">
            <div class="col-md-4">
              <input type="text" name="search" class="form-control" 
                     placeholder="Cari no rujukan, no vesel atau nama pemohon..." 
                     value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Cari
              </button>
            </div>
          </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>No. Rujukan</th>
                <th>No. Pendaftaran Vesel</th>
                <th>Nama Pemohon</th>
                <th>Jenis Peralatan</th>
                <th>Tarikh Mohon</th>
                <th>Status</th>
                <th>Tindakan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($apps as $index => $app)
                <tr>
                  <td>{{ $apps->firstItem() + $index }}</td>
                  <td>{{ $app->reference_no }}</td>
                  <td>{{ $app->vessel_no }}</td>
                  <td>{{ $app->pemohon ?? '-' }}</td>
                  <td>{{ $app->equipment_label }}</td>
                  <td>{{ $app->tarikh_mohon }}</td>
                  <td>
                    <span class="badge bg-warning">Menunggu Semakan</span>
                  </td>
                  <td>
                    <a href="{{ route('peralatan-tambahan.semakan.show', $app->id) }}" 
                       class="btn btn-sm btn-info">
                      <i class="fas fa-eye"></i> Semak
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">Tiada permohonan untuk disemak</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center">
          {{ $apps->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  /* ===== Layout variables ===== */
  :root{
    --header-h: 64px;   /* height of your fixed top bar/navbar */
    --sb-w: 260px;      /* expanded sidebar width */
    --sb-w-sm: 60px;    /* collapsed sidebar width */
  }

  /* Keep all content clear of the fixed top bar */
  body { 
    padding-top: var(--header-h); 
  }

  /* Page content wrapper - FULL WIDTH */
  .page-content {
    margin-left: var(--sb-w);
    min-height: calc(100vh - var(--header-h));
    background-color: #f5f7fa;
    padding: 0;  /* Remove ALL padding */
    transition: all 0.3s ease;
  }

  /* When sidebar is toggled (collapsed) */
  #main-wrapper.toggled .page-content,
  .main-wrapper.toggled .page-content {
    margin-left: var(--sb-w-sm);
  }

  /* Table container wrapper - FULL WIDTH */
  .table-container-wrapper {
    width: 100%;
    padding: 0;
    margin: 0;
  }

  /* Main table card - FULL WIDTH */
  .vessel-table-card {
    background: #ffffff;
    border-radius: 0;  /* Remove border radius for edge-to-edge */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    width: 100%;
    margin: 0;
  }

  /* Table header section - Blue gradient matching create page */
  .table-header {
    background: linear-gradient(135deg, #007bff 0%, #0062cc 100%);
    padding: 20px 30px;
    border-bottom: none;
    margin: 0;
  }

  .header-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    letter-spacing: 0.3px;
  }

  /* Table body wrapper */
  .table-body { 
    padding: 0;
    overflow: hidden;
    margin: 0;
  }

  /* Table responsive container */
  .table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin: 0;
    padding: 0;
  }

  /* Table styles - FULL WIDTH */
  .table {
    width: 100%;
    min-width: 1000px;  /* Ensure minimum width for all columns */
    table-layout: fixed;  /* Fixed layout for better control */
    margin-bottom: 0;
  }

  .table thead {
    background-color: #f8f9fa;
  }

  .table thead th {
    font-weight: 600;
    font-size: 0.85rem;
    color: #495057;
    padding: 15px 20px;
    border-bottom: 2px solid #dee2e6;
    border-top: none;
    white-space: nowrap;
  }

  .table tbody td {
    padding: 14px 20px;
    vertical-align: middle;
    font-size: 0.875rem;
    color: #212529;
    border-bottom: 1px solid #e9ecef;
    white-space: nowrap;
  }

  /* Optimize column widths for fixed layout - Review table specific */
  .table th:nth-child(1),
  .table td:nth-child(1) {
    width: 6%;  /* No. column */
  }
  
  .table th:nth-child(2),
  .table td:nth-child(2) {
    width: 15%;  /* No. Permohonan */
  }
  
  .table th:nth-child(3),
  .table td:nth-child(3) {
    width: 18%;  /* Pemohon */
  }
  
  .table th:nth-child(4),
  .table td:nth-child(4) {
    width: 15%;  /* No. Pendaftaran Vesel */
  }
  
  .table th:nth-child(5),
  .table td:nth-child(5) {
    width: 16%;  /* Jenis Peralatan */
  }

  .table th:nth-child(6),
  .table td:nth-child(6) {
    width: 12%;  /* Tarikh Mohon */
  }

  .table th:nth-child(7),
  .table td:nth-child(7) {
    width: 10%;  /* Status */
  }
  
  .table th:nth-child(8),
  .table td:nth-child(8) {
    width: 8%;  /* Tindakan */
    text-align: center;
  }

  /* First and last columns padding adjustment */
  .table thead th:first-child,
  .table tbody td:first-child {
    padding-left: 30px;
  }
  
  .table thead th:last-child,
  .table tbody td:last-child {
    padding-right: 30px;
  }

  .table tbody tr { 
    transition: background-color 0.15s ease; 
  }
  
  .table tbody tr:hover { 
    background-color: #f8f9fa; 
  }
  
  .table tbody tr:last-child td { 
    border-bottom: none; 
  }

  /* Badge & button */
  .badge { 
    font-size: 0.75rem; 
    padding: 0.35em 0.65em; 
    font-weight: 600;
    white-space: nowrap;
  }
  
  .btn-sm { 
    padding: 0.4rem 0.75rem; 
    font-size: 0.8125rem; 
  }

  /* Pagination wrapper */
  .pagination-wrapper {
    padding: 15px 30px;
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
  }

  .pagination-wrapper .pagination {
    margin-bottom: 0;
  }

  /* Custom scrollbar for horizontal scroll */
  .table-responsive::-webkit-scrollbar { 
    height: 10px; 
  }
  
  .table-responsive::-webkit-scrollbar-track { 
    background: #f1f1f1; 
    border-radius: 10px; 
  }
  
  .table-responsive::-webkit-scrollbar-thumb { 
    background: #c1c1c1; 
    border-radius: 10px; 
  }
  
  .table-responsive::-webkit-scrollbar-thumb:hover { 
    background: #a0a0a0; 
  }

  /* Large screens - add some breathing room */
  @media (min-width: 1600px) {
    .page-content {
      padding: 20px;
    }
    .vessel-table-card {
      border-radius: 10px;
    }
  }

  /* Responsive adjustments */
  @media (max-width: 1400px) {
    .page-content { 
      margin-left: var(--sb-w);
      padding: 0;
    }
    #main-wrapper.toggled .page-content { 
      margin-left: var(--sb-w-sm); 
    }
  }

  @media (max-width: 1200px) {
    .page-content { 
      margin-left: var(--sb-w);
      padding: 0;
    }
    #main-wrapper.toggled .page-content { 
      margin-left: var(--sb-w-sm); 
    }
    .table thead th,
    .table tbody td {
      padding: 12px 15px;
    }
    .table thead th:first-child,
    .table tbody td:first-child {
      padding-left: 20px;
    }
    .table thead th:last-child,
    .table tbody td:last-child {
      padding-right: 20px;
    }
  }

  @media (max-width: 991px) {
    /* mobile: no sidebar offset */
    .page-content,
    #main-wrapper.toggled .page-content {
      margin-left: 0;
      padding: 10px;
    }
    .vessel-table-card { 
      border-radius: 8px; 
    }
    .table-header { 
      padding: 18px 20px; 
    }
    .header-title { 
      font-size: 1rem; 
    }
  }

  @media (max-width: 768px) {
    .page-content { 
      padding: 8px; 
    }
    .vessel-table-card { 
      border: 1px solid #dee2e6; 
      box-shadow: none; 
      border-radius: 6px; 
    }
    .table thead th, 
    .table tbody td { 
      padding: 10px 12px; 
      font-size: 0.8125rem; 
    }
    .table thead th:first-child,
    .table tbody td:first-child {
      padding-left: 15px;
    }
    .table thead th:last-child,
    .table tbody td:last-child {
      padding-right: 15px;
    }
    .btn-sm { 
      padding: 0.25rem 0.5rem; 
      font-size: 0.75rem; 
    }
  }

  @media (max-width: 576px) {
    .page-content {
      padding: 5px;
    }
    .table-header { 
      padding: 15px; 
    }
    .header-title { 
      font-size: 0.95rem; 
    }
    .table thead th, 
    .table tbody td { 
      padding: 8px 10px; 
      font-size: 0.75rem; 
    }
    .badge { 
      font-size: 0.7rem; 
      padding: 0.25em 0.5em; 
    }
  }

  /* Scroll indicator gradient */
  .table-responsive.has-scroll { 
    position: relative; 
  }
  
  .table-responsive.has-scroll::after {
    content: '';
    position: absolute;
    top: 0; 
    right: 0; 
    bottom: 0;
    width: 30px;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.9));
    pointer-events: none;
    z-index: 10;
  }
</style>

@push('scripts')
<script>
$(function() {
  // Ensure width calc after sidebar animation
  $('#nav-toggle, #sidebar-toggle, .sidebar-toggle').on('click', function () {
    setTimeout(function () { 
      $(window).trigger('resize'); 
    }, 350);
  });

  // Add a subtle right fade when horizontal scroll exists
  let resizeTimer;
  $(window).on('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      const $tr = $('.table-responsive');
      const $t  = $('.table');
      if ($t.width() > $tr.width()) {
        $tr.addClass('has-scroll');
      } else {
        $tr.removeClass('has-scroll');
      }
    }, 250);
  }).trigger('resize');

  // Initialize on page load
  setTimeout(function() {
    $(window).trigger('resize');
  }, 100);
});
</script>
@endpush

@endsection