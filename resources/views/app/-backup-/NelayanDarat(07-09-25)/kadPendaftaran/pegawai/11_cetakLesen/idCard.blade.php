<!-- resources/views/id-card.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kad Nelayan Darat — {{ $employee->name ?? 'Nama' }}</title>
  <style>
    @page { size: auto; margin: 0; }
    body { margin: 0; font-family: Arial, Helvetica, sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; background: #eef1f5; }

    .sheet { display: flex; justify-content: center; gap: 14mm; padding: 14mm; }
    .card { width: 86mm; height: 54mm; border: .4mm solid #0f172a; border-radius: 4mm; background: #fff; overflow: hidden; box-shadow: 0 2mm 6mm rgba(15,23,42,.15); display: flex; flex-direction: column; }

    .header { background: #0f172a; color: #fff; text-align: center; font-weight: 700; font-size: 3mm; padding: 1.6mm; letter-spacing: .2px; }
    .subheader { background: #1d4ed8; color: #fff; text-align: center; font-weight: 700; font-size: 2.6mm; padding: 1.2mm; }

    /* ===== FRONT TABLE LAYOUT ===== */
    .front-table { flex: 1; display: grid; grid-template-columns: 30mm 1fr; gap: 3mm; padding: 3mm; align-items: start; }

    .photo-frame { width: 28mm; height: 36mm; border: .3mm solid #0f172a; border-radius: 2mm; overflow: hidden; background: #f3f4f6; display: grid; place-items: center; }
    .photo-frame img { width: 100%; height: 100%; object-fit: cover; }

    .info-table { display: grid; grid-template-rows: repeat(5, 1fr); gap: 1mm; }
    .info-row { display: grid; grid-template-columns: 12mm 1fr; align-items: center;     overflow: hidden; }
    .info-row .k { background: #f9fafb; font-weight: 700; padding: 1mm; font-size: 1.8mm; border-right: .2mm solid #e5e7eb; }
    .info-row .v { padding: 1.4mm; font-size: 2mm; }

    /* ===== BACK (unchanged except for small tweaks) ===== */
    .rules-header { background: #0f172a; color: #fff; text-align: center; font-weight: 700; font-size: 2.6mm; padding: 1.6mm; }
    .rules { flex: 1; margin: 0; padding: 2mm 3mm 0 5mm; font-size: 2.1mm; line-height: 1.3; list-style-position: outside; }
    .rules li { margin: .4mm 0; padding-left: 1.5mm; text-align: justify; }

    .footer { display: flex; justify-content: space-between; align-items: flex-end; padding: 2mm 4mm; margin-top: auto; }
    .serial { font-size: 2mm; white-space: nowrap; align-self: flex-end; }

    .sign { width: 38mm; text-align: center; }
    .sign .line { border-top: .25mm solid #0f172a; margin: 0 auto 1mm auto; width: 100%; }
    .sign .labels { font-size: 1.8mm; line-height: 1.2; white-space: nowrap; }
    .sign img { max-height: 6mm; margin: 0 auto 1mm auto; display: block; }

    @media print {
      body { background: #fff; }
      .sheet { gap: 0; padding: 0; }
      .card { box-shadow: none; page-break-after: always; margin: 0 auto 8mm auto; }
    }
  </style>
</head>
<body>
  <div class="sheet">
    <!-- ===== FRONT ===== -->
    <section class="card" aria-label="Kad — Hadapan">
      <div class="header">JABATAN PERIKANAN MALAYSIA</div>
      <div class="subheader">KAD NELAYAN DARAT</div>
      <div class="front-table">
        <div class="photo-frame">
          <img src="{{ $employee->photo_url ?? asset('images/placeholder-photo.png') }}" alt="Foto" />
        </div>
        <div class="info-table">
          <div class="info-row"><div class="k">NAME</div><div class="v">{{ $employee->name ?? 'XXXXXXXXXX' }}</div></div>
          <div class="info-row"><div class="k">I/C NO.</div><div class="v">{{ $employee->id_number ?? 'XXXXXXXXXX' }}</div></div>
          <div class="info-row"><div class="k">STATUS</div><div class="v">{{ $employee->status ?? 'XXXXXXXXXX' }}</div></div>
          <div class="info-row"><div class="k">NEGERI</div><div class="v">{{ strtoupper($employee->state ?? '') }}</div></div>
          <div class="info-row"><div class="k">TARIKH SAH</div><div class="v">{{ $employee->valid_until ?? 'XXXXXXXXXX' }}</div></div>
        </div>
      </div>
    </section>

    <!-- ===== BACK ===== -->
    <section class="card" aria-label="Kad — Belakang">
      <div class="rules-header">SYARAT-SYARAT KAD NELAYAN DARAT</div>
      <ol class="rules">
        @foreach(($employee->rules ?? []) as $rule)
          <li>{{ $rule }}</li>
        @endforeach
      </ol>
      <div class="footer">
        <div class="serial">NO SIRI. {{ $employee->serial_no ?? 'XXXXXXX' }}</div>
        <div class="sign">
          @php $hasImage = isset($employee->signatures[0]['image']) && $employee->signatures[0]['image']; @endphp
          @if($hasImage)
            <img src="{{ $employee->signatures[0]['image'] }}" alt="Signature">
          @endif
          <div class="line"></div>
          <div class="labels">
            @if(!empty($employee->signatures))
              @foreach($employee->signatures as $s)
                @php $lbl = $s['label'] ?? ''; @endphp
                @if(stripos($lbl,'KETUA PENGARAH PERIKANAN NEGERI') !== false && !empty($employee->state))
                  <div>{{ $lbl }} {{ strtoupper($employee->state) }}</div>
                @elseif(!empty($lbl))
                  <div>{{ $lbl }}</div>
                @endif
              @endforeach
            @else
              <div>SIGNATURE</div>
              <div>KETUA PENGARAH PERIKANAN NEGERI {{ strtoupper($employee->state ?? '') }}</div>
            @endif
          </div>
        </div>
      </div>
    </section>
  </div>
</body>
</html>
