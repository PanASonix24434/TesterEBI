@extends('layouts.app')

@section('content')

<div class="page-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="decision-letter-card">
          {{-- Letter Header --}}
          <div class="letter-header text-center">
            <img src="{{ asset('images/logo_jata_dof.jpeg') }}" alt="DOF Logo" height="100">
            <h4 class="mt-3">JABATAN PERIKANAN MALAYSIA</h4>
            <h5>SURAT KEPUTUSAN PERMOHONAN LESEN PERALATAN MENANGKAP IKAN TAMBAHAN</h5>
            <hr class="my-3">
          </div>

          {{-- Letter Content --}}
          <div class="letter-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>{{ $app->applicant_name }}</strong><br>
                    <strong>{{ $app->applicant_address_1 }}, {{ $app->applicant_address_2 }}</strong><br>
                    <strong>{{ $app->applicant_address_3 }}</strong><br>
                </div>
              <div class="col-md-6 text-end">
                <strong>Ruj.Kami:</strong> {{ $app->reference_no }}<br>
                <strong>Tarikh:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}
              </div>
            </div>

            <p>Tuan,</p>

            <h6 class="mb-3">
              <strong>
                PERMOHONAN LESEN PERALATAN MENANGKAP IKAN TAMBAHAN
              </strong>
            </h6>

            <p>Dengan hormatnya perkara di atas adalah dirujuk.</p>
            <p>1. Keputusan permohonan adalah seperti berikut :-</p>

            <table class="table table-borderless">
                <tr>
                    <td style="width: 30%;">1.1 No. Permohonan</td>
                    <td>: {{ $app->reference_no }}</td>
                </tr>
                <tr>
                    <td>1.2 No. Kad Pendaftaran Nelayan</td>
                    <td>: Tidak berkenaan</td>
                </tr>
                <tr>
                    <td>1.3 No Tetap Vesel</td>
                    <td>: {{ $app->vessel_no }}</td>
                </tr>
                <tr>
                    <td>1.4 Keputusan</td>
                    @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
                        <td>: LULUS</td>
                    @else
                        <td>: TIDAK LULUS</td>
                    @endif
                </tr>
                @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
                    <tr>
                        <td>1.5 Syarat Kelulusan(jika ada)</td>
                        <td>: Sila rujuk pada lampiran yang disertakan</td>
                    </tr>
                    <tr>
                        <td>1.6 Sila hubungi Pejabat Perikanan Daerah KUALA TERENGGANU UTARA untuk tindakan selanjutnya.</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>1.7 No Pin</td>
                        <td>: {{ $app->pin_number }}</td>
                    </tr>
                @else
                    @if($latestReview && $latestReview->remarks)
                    <tr>
                        <td>1.5 Sebab Penolakan</td>
                        <td>: {{ $latestReview->remarks }}</td>
                    </tr>
                    @else
                    <tr>
                        <td>1.5 Sebab Penolakan</td>
                        <td>: Tiada ulasan diberikan.</td>
                    </tr>
                    @endif
                @endif
            </table>


            <p class="mt-4">Sekian, terima kasih.</p>

            <p class="mt-5">
              Saya yang menurut perintah,
            </p>

            <div class="mt-5">
              <p class="mb-0">(MOHD ZURAIDI BIN ZAKARIA)</p>
              <p class="mb-0"><strong>
                KETUA DAERAH PERIKANAN KUALA TERENGGANU
              </strong></p>
              <p>UTARA</p>
              <p>TERENGGANU</p>
            </div>

            <div class="mt-5">
                <p>s.k.</p>
                <p>Pengarah Perikanan Negeri - makluman</p>
            </div>

            <div class="mt-5 text-center">
                <p>Surat ini cetakan komputer dan tidak perlu ditandatangan</p>
                <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
            </div>

            @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
                <div style="page-break-before: always;"></div>

                <div class="letter-header text-center">
                    <h4 class="mt-3">LAMPIRAN</h4>
                    <hr class="my-3">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-6 text-end">
                      <strong>Ruj.Kami:</strong> {{ $app->reference_no }}<br>
                      <strong>Tarikh:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}
                    </div>
                  </div>

                <p>1. Syarat-syarat kelulusan</p>
                <p>1.1 Peralatan tambahan yang diluluskan ialah {{ $payload['equipment_type_label'] ?? '-' }}</p>
                <p>1.2 Kelulusan ini sah untuk tempoh satu (1) bulan dari tarikh surat ini dikeluarkan dan selepas tempoh tersebut kelulusan ini terbatal dengan sendirinya.</p>
                <p>1.3 Kelulusan ini sah setelah dicatat didalam buku lesen.</p>
                <p>1.4 Fi lesen dijelaskan.</p>
                <p>1.5 Mematuhi semua syarat kelulusan yang ditetapkan. Sebarang kegagalan untuk mematuhi syarat-syarat yang dikenakan akan membolehkan Jabatan menarik balik kelulusan yang dikeluarkan. Jabatan tidak akan bertanggungjawab ke atas sebarang masalah yang dihadapi.</p>

                <div class="mt-5 text-center">
                    <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
                </div>
            @else
                <div style="page-break-before: always;"></div>

                <div class="letter-header text-center">
                    <h4 class="mt-3">MAKLUMAT KEPUTUSAN TIDAK LULUS</h4>
                    <hr class="my-3">
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>No. Permohonan:</strong> {{ $app->reference_no }}<br>
                        <strong>No. Vesel:</strong> {{ $app->vessel_no ?? '-' }}
                    </div>
                    <div class="col-md-6 text-end">
                        <strong>Tarikh Keputusan:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}<br>
                        <strong>Status:</strong> <span class="badge bg-danger">Tidak Lulus</span>
                    </div>
                </div>

                @php
                    $rejectionReason = trim($latestReview->remarks ?? '') !== '' 
                        ? $latestReview->remarks 
                        : 'Tiada ulasan rasmi direkodkan.';
                @endphp

                <div class="alert alert-warning">
                    <h6 class="mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Sebab Penolakan
                    </h6>
                    <p class="mb-0">{{ $rejectionReason }}</p>
                </div>

                <p class="mt-4">
                    Permohonan lesen peralatan menangkap ikan tambahan tuan/puan tidak dapat diluluskan pada masa ini.
                    Keputusan ini dibuat setelah semakan terperinci oleh pihak Jabatan Perikanan Malaysia terhadap maklumat dan
                    dokumen yang dikemukakan.
                </p>

                <p>
                    Bagi memastikan proses seterusnya berjalan lancar, sila ambil perhatian terhadap langkah-langkah berikut:
                </p>
                <ol class="next-steps">
                    <li>Semak semula maklumat permohonan dan dokumen sokongan supaya memenuhi kriteria yang ditetapkan.</li>
                    <li>Kemaskini atau sediakan dokumen tambahan (jika perlu) sebelum membuat rayuan atau permohonan baharu.</li>
                    <li>Hubungi Pejabat Perikanan Daerah yang berkenaan untuk mendapatkan penerangan lanjut berhubung keputusan ini.</li>
                </ol>

                <p>
                    Jika tuan/puan tidak bersetuju dengan keputusan ini, rayuan boleh dikemukakan dalam tempoh 14 hari dari tarikh surat.
                    Klik butang <strong>Rayuan</strong> pada halaman ini untuk memulakan proses rayuan secara dalam talian.
                </p>

                <div class="alert alert-info mt-4">
                    <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Maklumat Sokongan</h6>
                    <p class="mb-1">Pejabat Perikanan Daerah KUALA TERENGGANU UTARA</p>
                    <p class="mb-1">Telefon: 09-000 0000</p>
                    <p class="mb-0">Emel: dof.ktu@example.gov.my</p>
                </div>

                <p class="mt-4">
                    Jabatan komited untuk membantu tuan/puan dalam memastikan permohonan seterusnya menepati syarat-syarat yang ditetapkan.
                </p>

                <div class="mt-5 text-center">
                    <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
                </div>
            @endif


          </div>

          {{-- Action Buttons --}}
          <div class="letter-footer mt-5 text-center">
            <button onclick="window.print()" class="btn btn-primary me-2">
              <i class="fas fa-print me-2"></i>Cetak Surat
            </button>
            @if($app->status === 'REJECTED')
              @if($rayuan && $rayuan->workflow_status === 'CANCELLED' && $rayuan->status === 'RETURNED_TO_USER')
                {{-- Show Edit Rayuan button when rayuan is returned to user --}}
                <a href="{{ route('peralatan-tambahan.rayuan.edit', ['rayuan' => $rayuan->id]) }}" class="btn btn-warning">
                  <i class="fas fa-edit me-2"></i>Kemaskini Rayuan
                </a>
              @elseif(!$rayuan)
                {{-- Show Rayuan button when no rayuan exists yet --}}
                <a href="{{ route('peralatan-tambahan.rayuan', ['application' => $app->id]) }}" class="btn btn-warning">
                  <i class="fas fa-file-signature me-2"></i>Rayuan
                </a>
              @endif
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
    .table-borderless tr td {
        border: none !important;
    }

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
    padding: 20px;  /* Add padding for breathing room */
    transition: all 0.3s ease;
  }

  /* When sidebar is toggled (collapsed) */
  #main-wrapper.toggled .page-content,
  .main-wrapper.toggled .page-content {
    margin-left: var(--sb-w-sm);
  }

  .decision-letter-card {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 40px;
    margin: 20px auto;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    width: 100%;
  }

  .letter-header h4 {
    color: #0056b3;
    font-weight: 600;
  }

  .letter-header h5 {
    color: #333;
    font-weight: 500;
  }

  .letter-body {
    margin-top: 30px;
    line-height: 1.8;
    color: #212529;
  }

  .letter-body p {
    margin-bottom: 15px;
    text-align: justify;
  }

  .next-steps {
    padding-left: 1.2rem;
  }

  .next-steps li {
    margin-bottom: 0.5rem;
    text-align: justify;
  }

  .alert h3 {
    margin: 0;
    font-weight: bold;
  }

  .alert h5 {
    margin: 0;
  }

  /* Print Styles */
  @media print {
    @page {
      size: A4;
      margin: 1cm;
    }
    body {
        padding-top: 0 !important;
        background-color: white !important;
    }
    .page-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .decision-letter-card {
        box-shadow: none !important;
        border: none !important;
        margin: 0 auto !important;
        padding: 0 !important;
        width: 180mm;
    }
    .letter-footer {
        display: none !important;
    }
    #main-wrapper > .navbar, #main-wrapper > .sidebar {
        display: none !important;
    }
  }

  /* Responsive */
  @media (max-width: 991px) {
    /* mobile: no sidebar offset */
    .page-content,
    #main-wrapper.toggled .page-content {
      margin-left: 0;
      padding: 10px;
    }
  }

  @media (max-width: 768px) {
    .decision-letter-card {
      padding: 20px;
    }
    
    .letter-header img {
      height: 80px;
    }
    
    .alert h3 {
      font-size: 1.5rem;
    }
  }
</style>

@endsection
