{{-- resources/views/partials/application_log_box.blade.php --}}
@php
  $rowKey = $rowKey ?? ('details_' . ($log->id ?? uniqid()));

  $badgeMap = [
    'review_flag'       => ['LENGKAP', 'TIDAK LENGKAP'],
    'support_flag'      => ['DISOKONG', 'TIDAK DISOKONG'],
    'decision_flag'     => ['LULUS', 'TIDAK LULUS'],
    'confirmation_flag' => ['DISAHKAN', 'TIDAK DISAHKAN'],
  ];
  $statusBadges = collect($badgeMap)->map(function($labels, $flag) use ($log) {
    if (!isset($log->$flag) || is_null($log->$flag)) return null;
    $ok = (bool) $log->$flag;
    return '<span class="badge badge-status '.($ok ? 'bg-success' : 'bg-danger').'">'
            .($ok ? $labels[0] : $labels[1]).'</span>';
  })->filter()->values();
  $hasRemarks = filled($log->remarks ?? null);
@endphp

<div class="logbox">
  <div class="logbox-header">
    <div class="logbox-title">
      {{ $log->applicationStatus->name_ms ?? 'Tidak Diketahui' }}
    </div>

    <div class="d-flex align-items-center gap-3">
      <button type="button" class="btn btn-link p-0"
              onclick="toggleDetailsRows('{{ $rowKey }}', this)">
        <i class="fas fa-angle-down"></i>
      </button>
      <div class="logbox-time">
        <i class="fas fa-clock"></i>
        {{ optional($log->created_at)->format('d/m/Y H:i') }}
      </div>
    </div>
  </div>

  <table class="logtable table mb-0">
    @if ($statusBadges->isNotEmpty())
      <tr>
        <td class="log-label">Status:</td>
        <td class="log-value">{!! $statusBadges->implode(' <span>/</span> ') !!}</td>
      </tr>
    @endif
    @if ($hasRemarks)
      <tr>
        <td class="log-label">Ulasan:</td>
        <td class="log-value"><span class="remarks-bubble">{{ $log->remarks }}</span></td>
      </tr>
    @endif
    <tr class="{{ $rowKey }}" style="display:none;">
      <td class="log-label">Pelaku:</td>
      <td class="log-value">{{ strtoupper($log->creator->name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
    <tr class="{{ $rowKey }}" style="display:none;">
      <td class="log-label">Peranan:</td>
      <td class="log-value">
        @if ($log->creator && $log->creator->userRoles->isNotEmpty())
          {{ $log->creator->userRoles->pluck('name')->join(', ') }}
        @else
          Tidak Diketahui
        @endif
      </td>
    </tr>
  </table>
</div>

{{-- Inline styles and scripts so no master layout is needed --}}
<style>
  .logbox{background:#f6f9fc;border:1px solid #e6eaf0;border-radius:10px;overflow:hidden;margin-bottom:1rem;}
  .logbox-header{background:#eef3f9;padding:12px 16px;display:flex;align-items:center;justify-content:space-between;}
  .logbox-title{font-weight:600;color:#233243;}
  .logbox-time{color:#6c757d;font-size:.95rem;display:inline-flex;align-items:center;gap:.5rem;}
  .logtable{width:100%;border-collapse:separate;border-spacing:0;background:#fff;}
  .logtable td{border:0!important;padding:12px 16px;vertical-align:top;color:#24364a;}
  .logtable tr+tr td{border-top:1px solid #e9edf3!important;}
  .log-label{width:200px;font-weight:700;color:#24364a;white-space:nowrap;}
  .remarks-bubble{display:inline-block;background:#eef4ff;border:1px solid #e1e8f5;border-radius:8px;padding:10px 12px;}
  .badge-status{padding:6px 12px;font-size:.85rem;border-radius:6px;font-weight:600;}
</style>

<script>
  function toggleDetailsRows(groupClass, btn){
    const rows=document.querySelectorAll('tr.'+groupClass);
    if(!rows.length) return;
    const isVisible=window.getComputedStyle(rows[0]).display!=='none';
    rows.forEach(r=>{ r.style.display=isVisible?'none':'table-row'; });
    const icon=btn.querySelector('i');
    if(icon){ icon.classList.toggle('fa-angle-down',isVisible); icon.classList.toggle('fa-angle-up',!isVisible); }
  }
</script>
